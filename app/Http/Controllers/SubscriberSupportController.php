<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\TurnstileVerifier;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SubscriberSupportController extends Controller
{
    public function store(Request $request, TurnstileVerifier $turnstile): RedirectResponse
    {
        if (! $turnstile->verify($request->input('cf-turnstile-response'), 'subscriber_support', $request->ip())) {
            return back()->withErrors(['turnstile' => 'Please complete the security check.'])->withInput($request->except('cf-turnstile-response'));
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'account_no' => ['nullable', 'string', 'max:32'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ]);

        $recipients = User::query()
            ->where('is_active', true)
            ->where('is_locked', false)
            ->where(function (Builder $query): void {
                $query
                    ->where('role', 'ADMIN')
                    ->orWhereHas('roleDefinition', function (Builder $roleQuery): void {
                        $roleQuery
                            ->where('is_active', true)
                            ->whereJsonContains('permissions', 'subscribers');
                    });
            })
            ->get();

        if ($recipients->isEmpty()) {
            return back()
                ->withErrors(['support' => 'Support is temporarily unavailable. Please contact the service office directly.'])
                ->withInput($request->except('cf-turnstile-response'));
        }

        $accountReference = filled($data['account_no'] ?? null) ? $data['account_no'] : 'Not provided';
        $details = "Name: {$data['name']}\nEmail: {$data['email']}\nAccount number: {$accountReference}\n\nMessage:\n{$data['message']}";
        $alertHandler = 'event.preventDefault(); event.stopPropagation(); window.alert('.json_encode(
            $details,
            JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP | JSON_THROW_ON_ERROR,
        ).'); return false;';

        foreach ($recipients as $recipient) {
            $subscribersRoute = $recipient->role === 'ADMIN'
                ? 'filament.admin.resources.subscribers.index'
                : 'filament.staff.resources.subscribers.index';

            Notification::make()
                ->title('Subscriber account support request')
                ->body("{$data['name']} ({$data['email']}) sent a support request. Account number: {$accountReference}. Message: {$data['message']}")
                ->icon('heroicon-o-chat-bubble-left-right')
                ->warning()
                ->actions([
                    Action::make('viewDetails')
                        ->label('View details')
                        ->button()
                        ->extraAttributes([
                            'type' => 'button',
                            'onclick' => $alertHandler,
                        ])
                        ->markAsRead(),
                    Action::make('openSubscribers')
                        ->label('Open subscriber management')
                        ->button()
                        ->url(route($subscribersRoute))
                        ->markAsRead(),
                ])
                ->sendToDatabase($recipient, isEventDispatched: true);
        }

        return redirect()
            ->route('subscriber.login')
            ->with('support_status', 'Your message was sent to the administrator and subscriber support staff. They can use the email address you provided to contact you.');
    }
}
