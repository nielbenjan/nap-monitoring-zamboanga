<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\PasswordPolicy;
use App\Services\TurnstileVerifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FirstAdminController extends Controller
{
    public function create(PasswordPolicy $passwordPolicy): View|RedirectResponse
    {
        if (User::withTrashed()->exists()) {
            return redirect()->route('filament.admin.auth.login');
        }

        return view('auth.setup', ['passwordPolicyDescription' => $passwordPolicy->description()]);
    }

    public function store(Request $request, TurnstileVerifier $turnstile, PasswordPolicy $passwordPolicy): RedirectResponse
    {
        abort_if(User::withTrashed()->exists(), 404);

        if (! $turnstile->verify($request->input('cf-turnstile-response'), 'initial_setup', $request->ip())) {
            return back()->withErrors(['turnstile' => 'Please complete the security check.'])->withInput($request->except(['password', 'password_confirmation', 'cf-turnstile-response']));
        }

        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:80'],
            'middle_name' => ['nullable', 'string', 'max:80'],
            'last_name' => ['required', 'string', 'max:80'],
            'name_suffix' => ['nullable', 'string', 'max:10', Rule::in(array_keys(config('name_suffixes')))],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', $passwordPolicy->rules(), 'confirmed'],
        ]);
        $data['name'] = User::formatStructuredName($data);
        $data['role'] = 'ADMIN';
        $data['is_active'] = true;
        $user = User::query()->create($data);
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('filament.admin.pages.dashboard');
    }
}
