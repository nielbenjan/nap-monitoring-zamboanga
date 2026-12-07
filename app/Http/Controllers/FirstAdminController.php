<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class FirstAdminController extends Controller
{
    public function create(): View|RedirectResponse
    {
        if (User::withTrashed()->exists()) {
            return redirect()->route('filament.admin.auth.login');
        }

        return view('auth.setup');
    }

    public function store(Request $request): RedirectResponse
    {
        abort_if(User::withTrashed()->exists(), 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:12', 'confirmed'],
        ]);
        $data['role'] = 'ADMIN';
        $data['is_active'] = true;
        $user = User::query()->create($data);
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('filament.admin.pages.dashboard');
    }
}
