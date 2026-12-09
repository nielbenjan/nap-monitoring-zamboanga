<?php

namespace App\Http\Controllers;

use App\Models\PasswordResetRequest;
use App\Services\PasswordResetAccountResolver;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

class PasswordResetApprovalController extends Controller
{
    public function index(): RedirectResponse
    {
        return redirect()->route('filament.admin.pages.password-reset-approvals');
    }

    public function approve(Request $request, PasswordResetRequest $passwordResetRequest, PasswordResetAccountResolver $accountResolver): RedirectResponse
    {
        abort_unless($passwordResetRequest->status === 'pending', 409);

        $user = $accountResolver->findUser($passwordResetRequest->email);

        if (! $user) {
            return back()->withErrors([
                'approval' => 'No login account is linked to this email. Link or create the user account before approving this request.',
            ]);
        }

        $status = Password::sendResetLink(['email' => $user->email]);

        if ($status !== Password::RESET_LINK_SENT) {
            return back()->withErrors(['approval' => __($status)]);
        }

        $passwordResetRequest->update([
            'user_id' => $user->getKey(),
            'email' => $user->email,
            'status' => 'approved',
            'reviewed_by' => $request->user()->getKey(),
            'reviewed_at' => now(),
        ]);

        return back()->with('success', "Approved. A secure password reset link was emailed to {$passwordResetRequest->email}.");
    }

    public function reject(Request $request, PasswordResetRequest $passwordResetRequest): RedirectResponse
    {
        abort_unless($passwordResetRequest->status === 'pending', 409);

        $passwordResetRequest->update([
            'status' => 'rejected',
            'reviewed_by' => $request->user()->getKey(),
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'The password reset request was rejected.');
    }
}
