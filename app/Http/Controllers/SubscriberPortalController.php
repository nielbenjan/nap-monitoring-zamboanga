<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\Role;
use App\Models\Subscriber;
use App\Models\User;
use App\Services\TurnstileVerifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SubscriberPortalController extends Controller
{
    public function login(): View|RedirectResponse
    {
        if (Auth::check()) {
            return Auth::user()->role === 'SUBSCRIBER'
                ? redirect()->route('subscriber.dashboard')
                : redirect()->route('landing');
        }

        return view('subscriber.auth.login');
    }

    public function register(): View|RedirectResponse
    {
        if (Auth::check()) {
            return Auth::user()->role === 'SUBSCRIBER'
                ? redirect()->route('subscriber.dashboard')
                : redirect()->route('landing');
        }

        return view('subscriber.auth.register', [
            'packages' => Package::query()->where('status', true)->orderBy('name')->get(),
        ]);
    }

    public function authenticate(Request $request, TurnstileVerifier $turnstile): RedirectResponse
    {
        if (! $turnstile->verify($request->input('cf-turnstile-response'), 'subscriber_login', $request->ip())) {
            return back()->withErrors(['turnstile' => 'Please complete the security check.'])->onlyInput('email');
        }

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'remember' => ['nullable', 'boolean'],
        ]);

        if (! Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password']], $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'The email or password is incorrect.'])->onlyInput('email');
        }

        $request->session()->regenerate();
        $user = $request->user();
        if (! $user->is_active || $user->role !== 'SUBSCRIBER' || ! $user->subscriber_id || ! $user->roleDefinition?->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors(['email' => 'This account cannot access the subscriber portal.'])->onlyInput('email');
        }

        return redirect()->intended(route('subscriber.dashboard'));
    }

    public function store(Request $request, TurnstileVerifier $turnstile): RedirectResponse
    {
        if (! $turnstile->verify($request->input('cf-turnstile-response'), 'subscriber_register', $request->ip())) {
            return back()->withErrors(['turnstile' => 'Please complete the security check.'])->withInput($request->except(['password', 'password_confirmation', 'cf-turnstile-response']));
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', Rule::unique('users', 'email')],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:255'],
            'package_id' => ['required', 'string', Rule::exists('packages', 'package_id')->where('status', true)],
            'password' => ['required', 'string', 'min:12', 'confirmed'],
        ]);

        $user = DB::transaction(function () use ($data): User {
            $role = Role::query()->where('role_key', 'SUBSCRIBER')->where('is_active', true)->firstOrFail();
            $user = User::query()->create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => $role->role_key,
                'is_active' => true,
            ]);
            $subscriber = Subscriber::query()->create([
                'subscriber_name' => $data['name'],
                'subscriber_phone' => $data['phone'],
                'subscriber_email' => $data['email'],
                'subscriber_address' => $data['address'],
                'package_id' => $data['package_id'],
                'status' => 'INACTIVE',
                'billing_frequency' => 'monthly',
                'payment_terms' => 'prepaid',
                'user_id' => $user->getKey(),
            ]);
            $subscriber->packageAssignments()->firstOrCreate(['package_id' => $data['package_id']]);

            $user->subscriber()->associate($subscriber);
            $user->save();

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('subscriber.dashboard')->with('success', 'Your service request was submitted. It will appear as pending until the network team activates it.');
    }

    public function dashboard(Request $request): View
    {
        $subscriber = $request->user()->subscriber()->with(['package', 'nap.lcp.olt'])->firstOrFail();

        return view('subscriber.dashboard', compact('subscriber'));
    }

    public function packages(Request $request): View
    {
        $subscriber = $request->user()->subscriber()->with(['package', 'packageAssignments'])->firstOrFail();
        $assignedPackageIds = $subscriber->packageAssignments->pluck('package_id')->all();

        if ($assignedPackageIds === [] && $subscriber->package_id) {
            $assignedPackageIds = [$subscriber->package_id];
        }

        return view('subscriber.packages', [
            'subscriber' => $subscriber,
            'assignedPackageIds' => $assignedPackageIds,
            'packages' => Package::query()->where('status', true)->orderBy('price')->orderBy('name')->get(),
        ]);
    }

    public function updatePackage(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'package_id' => ['required', 'string', Rule::exists('packages', 'package_id')->where('status', true)],
        ]);

        $subscriber = $request->user()->subscriber()->firstOrFail();
        DB::transaction(function () use ($subscriber, $data): void {
            $subscriber->update(['package_id' => $data['package_id']]);
            $subscriber->packageAssignments()->firstOrCreate(['package_id' => $data['package_id']]);
        });

        return back()->with('success', 'Your package selection has been updated.');
    }

    public function profile(Request $request): View
    {
        return view('subscriber.profile', [
            'subscriber' => $request->user()->subscriber()->firstOrFail(),
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', Rule::unique('users', 'email')->ignore($user->getKey())],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:255'],
            'current_password' => ['nullable', 'required_with:password', 'current_password'],
            'password' => ['nullable', 'string', 'min:12', 'confirmed'],
        ]);

        DB::transaction(function () use ($data, $user): void {
            $user->name = $data['name'];
            $user->email = $data['email'];
            if (! empty($data['password'])) {
                $user->password = Hash::make($data['password']);
            }
            $user->save();
            $user->subscriber()->firstOrFail()->update([
                'subscriber_name' => $data['name'],
                'subscriber_email' => $data['email'],
                'subscriber_phone' => $data['phone'],
                'subscriber_address' => $data['address'],
            ]);
        });

        return back()->with('success', 'Your profile was updated.');
    }
}
