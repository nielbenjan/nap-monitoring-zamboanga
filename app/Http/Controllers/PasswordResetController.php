<?php

namespace App\Http\Controllers;

use App\Filament\Pages\AccountSettings;
use App\Models\PasswordResetRequest as PasswordResetApproval;
use App\Models\User;
use App\Services\PasswordPolicy;
use App\Services\PasswordResetAccountResolver;
use App\Services\TurnstileVerifier;
use Filament\Actions\Action;
use Filament\Notifications\Notification as FilamentNotification;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class PasswordResetController extends Controller
{
    public function request(Request $request, PasswordPolicy $passwordPolicy): View
    {
        $portal = in_array($request->query('portal'), ['staff', 'subscriber', 'unified'], true)
            ? $request->query('portal')
            : 'subscriber';

        return view('auth.password.request', [
            'portal' => $portal,
            'signInUrl' => $portal === 'unified'
                ? route('landing')
                : ($portal === 'subscriber' ? route('subscriber.login') : route('filament.staff.auth.login')),
            'signUpUrl' => $portal === 'subscriber' ? route('subscriber.register') : null,
            'passwordPolicyDescription' => $passwordPolicy->description(),
        ]);
    }

    public function email(Request $request, TurnstileVerifier $turnstile, PasswordResetAccountResolver $accountResolver): RedirectResponse
    {
        if (! $turnstile->verify($request->input('cf-turnstile-response'), 'password_reset_request', $request->ip())) {
            return back()->withErrors(['turnstile' => 'Please complete the security check.'])->onlyInput('email');
        }

        $credentials = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'portal' => ['nullable', 'in:subscriber,staff,unified'],
        ]);

        $user = $accountResolver->findUser($credentials['email']);
        $email = $user?->email ?? mb_strtolower($credentials['email']);
        $portal = $credentials['portal'] ?? 'subscriber';

        if ($portal === 'unified') {
            if ($user?->role === 'SUBSCRIBER') {
                try {
                    Password::sendResetLink(['email' => $user->email]);
                } catch (Throwable $exception) {
                    report($exception);
                }
            } elseif ($user && ($user->role === 'ADMIN' || $user->isStaff())) {
                $pendingRequest = PasswordResetApproval::query()
                    ->where('status', 'pending')
                    ->whereRaw('LOWER(email) = ?', [$email])
                    ->first();

                if (! $pendingRequest) {
                    PasswordResetApproval::query()->create([
                        'user_id' => $user->getKey(),
                        'email' => $email,
                    ]);

                    $this->notifyAdministrators($email, $user);
                }
            }

            return redirect()
                ->route('password.request', ['portal' => 'unified'])
                ->with('status', 'If the email belongs to an account, password reset instructions will be sent or reviewed.');
        }

        if ($portal === 'subscriber') {
            if ($user?->role === 'SUBSCRIBER') {
                try {
                    Password::sendResetLink(['email' => $user->email]);
                } catch (Throwable $exception) {
                    report($exception);
                }
            }

            return redirect()
                ->route('password.request', ['portal' => 'subscriber'])
                ->with('status', 'If the email belongs to a subscriber account, a password reset link will be sent to that address.');
        }

        $pendingRequest = PasswordResetApproval::query()
            ->where('status', 'pending')
            ->whereRaw('LOWER(email) = ?', [$email])
            ->first();

        if (! $pendingRequest) {
            PasswordResetApproval::query()->create([
                'user_id' => $user?->getKey(),
                'email' => $email,
            ]);

            $this->notifyAdministrators($email, $user);
        }

        return redirect()
            ->route('password.request', ['portal' => $portal])
            ->with('status', 'Your request has been sent to an administrator for review. If approved, you will receive a password reset link by email.');
    }

    public function reset(Request $request, string $token, PasswordPolicy $passwordPolicy): View
    {
        return view('auth.password.reset', [
            'email' => $request->query('email'),
            'token' => $token,
            'passwordPolicyDescription' => $passwordPolicy->description(),
        ]);
    }

    public function update(Request $request, PasswordPolicy $passwordPolicy): RedirectResponse
    {
        $credentials = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', $passwordPolicy->rules(), 'confirmed'],
        ]);
        $status = Password::reset($credentials, function (User $user, string $password): void {
            $user->forceFill([
                'password' => $password,
                'remember_token' => Str::random(60),
            ])->save();

            event(new PasswordReset($user));
        });

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('landing')->with('status', 'Your password has been reset. You can now sign in.');
        }

        return back()
            ->withErrors(['email' => __($status)])
            ->withInput($request->only('email'));
    }

    private function notifyAdministrators(string $email, ?User $user): void
    {
        $approvalUrl = AccountSettings::getUrl(panel: 'admin').'#password-reset-approvals';
        $administrators = User::query()
            ->where('role', 'ADMIN')
            ->where('is_active', true)
            ->get();

        if ($administrators->isEmpty()) {
            return;
        }

        FilamentNotification::make()
            ->title('Password reset request')
            ->body(($user?->display_name ? "{$user->display_name} requested a password reset." : 'A password reset was requested.')." Email: {$email}")
            ->icon('heroicon-o-key')
            ->warning()
            ->actions([
                Action::make('review')
                    ->label('Review request')
                    ->url($approvalUrl),
            ])
            ->sendToDatabase($administrators);

        foreach ($administrators as $administrator) {
            try {
                Mail::raw(
                    "A password reset was requested for {$email}. Review the request at: {$approvalUrl}",
                    function (Message $message) use ($administrator): void {
                        $message
                            ->to($administrator->email)
                            ->subject('Password reset approval requested');
                    },
                );
            } catch (Throwable $exception) {
                report($exception);
            }
        }
    }
}
