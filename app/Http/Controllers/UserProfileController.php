<?php

namespace App\Http\Controllers;

use App\Services\PasswordPolicy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class UserProfileController extends Controller
{
    public function edit(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if ($user->role === 'SUBSCRIBER') {
            return redirect()->route('subscriber.profile');
        }

        $user->loadMissing(['department', 'roleDefinition']);

        return view('profile.edit', ['user' => $user]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $subscriber = $user->role === 'SUBSCRIBER'
            ? $user->subscriber()->firstOrFail()
            : null;
        if (! $request->exists('region')) {
            $request->merge(['region' => $subscriber !== null ? $subscriber->region : $user->region]);
        }
        if (! $request->exists('province')) {
            $request->merge(['province' => $subscriber !== null ? $subscriber->province : $user->province]);
        }
        $region = $request->exists('region')
            ? $request->input('region')
            : ($subscriber?->region ?? $user->region);
        $province = $request->exists('province')
            ? $request->input('province')
            : ($subscriber?->province ?? $user->province);
        $provinces = filled($region) ? config('ph_locations.'.$region, []) : [];

        $data = $request->validateWithBag('profile', [
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->getKey())],
            'phone' => ['nullable', 'string', 'max:11', 'regex:/^[0-9]{1,11}$/'],
            'address' => ['nullable', 'string', 'max:255'],
            'region' => ['nullable', 'string', Rule::in(array_keys(config('ph_locations')))],
            'province' => [Rule::requiredIf(filled($region) && $region !== 'National Capital Region (NCR)'), 'nullable', 'string', Rule::in($provinces)],
            'profile_picture' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'max:2048'],
            'remove_profile_picture' => ['nullable', 'boolean'],
        ]);

        $data['phone'] = array_key_exists('phone', $data)
            ? $data['phone']
            : ($subscriber !== null ? $subscriber->subscriber_phone : $user->phone);
        $data['address'] = array_key_exists('address', $data)
            ? $data['address']
            : ($subscriber !== null ? $subscriber->subscriber_address : $user->address);
        $data['region'] = array_key_exists('region', $data) ? $data['region'] : $region;
        $data['province'] = array_key_exists('province', $data) ? $data['province'] : $province;

        $previousPicturePath = $user->profile_picture_path;
        $emailChanged = $user->email !== $data['email'];
        $uploadedPicture = $request->file('profile_picture');
        $newPicturePath = $uploadedPicture?->store('profile-photos', 'public');

        if ($uploadedPicture && ! $newPicturePath) {
            return back()
                ->withErrors(['profile_picture' => 'The profile picture could not be saved. Please try again.'], 'profile')
                ->withInput($request->except('profile_picture'));
        }

        try {
            DB::transaction(function () use ($data, $emailChanged, $newPicturePath, $request, $subscriber, $user): void {
                $user->email = $data['email'];
                if ($emailChanged) {
                    $user->email_verified_at = null;
                }
                if ($subscriber === null) {
                    $user->phone = $data['phone'] ?? null;
                    $user->address = $data['address'] ?? null;
                }
                $user->region = $data['region'] ?? null;
                $user->province = $data['province'] ?? null;

                if ($newPicturePath !== null) {
                    $user->profile_picture_path = $newPicturePath;
                } elseif ($request->boolean('remove_profile_picture')) {
                    $user->profile_picture_path = null;
                }

                $user->save();

                if ($subscriber !== null) {
                    $subscriber->update([
                        'subscriber_email' => $data['email'],
                        'subscriber_phone' => $data['phone'] ?? null,
                        'subscriber_address' => $data['address'] ?? null,
                        'region' => $data['region'] ?? null,
                        'province' => $data['province'] ?? null,
                    ]);
                }
            });
        } catch (Throwable $exception) {
            if ($newPicturePath !== null) {
                Storage::disk('public')->delete($newPicturePath);
            }

            throw $exception;
        }

        if ($previousPicturePath && $previousPicturePath !== $user->profile_picture_path) {
            Storage::disk('public')->delete($previousPicturePath);
        }

        $message = 'Your profile was updated.';

        return $request->routeIs('subscriber.profile.update')
            ? back()->with('success', $message)
            : back()->with('profile_status', $message);
    }

    public function updatePassword(Request $request, PasswordPolicy $passwordPolicy): RedirectResponse
    {
        $data = $request->validateWithBag('passwordChange', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', $passwordPolicy->rules(), 'confirmed', 'different:current_password'],
        ]);

        $user = $request->user();
        $user->password = $data['password'];
        $user->save();

        $request->session()->forget('password_hash_'.config('auth.defaults.guard', 'web'));

        $message = 'Your password was changed.';
        $statusKey = $request->routeIs('subscriber.profile.password.update')
            ? 'password_status'
            : 'profile_password_status';

        return back()->with($statusKey, $message);
    }
}
