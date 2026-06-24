<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileSetupRequest;
use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

/**
 * Manages the authenticated user's own account and dating profile.
 *
 * Account credentials (name, email, password, deletion) and the public dating
 * profile (age, gender, location, bio) are edited from the same settings page
 * but handled by distinct, single-responsibility actions and form requests.
 */
class ProfileController extends Controller
{
    /**
     * Display the user's settings page (account + dating profile).
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
            // Pre-fill the dating-profile form, creating a blank profile in
            // memory (not persisted) when the user has not set one up yet.
            'profile' => $request->user()->profile ?? $request->user()->profile()->make(),
        ]);
    }

    /**
     * Update the user's account information (name / email).
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Create or update the user's public dating profile.
     */
    public function updateDetails(ProfileSetupRequest $request): RedirectResponse
    {
        // updateOrCreate keeps this idempotent: it inserts the profile on first
        // save and updates it thereafter, with no duplicate-row risk.
        $request->user()->profile()->updateOrCreate(
            ['user_id' => $request->user()->id],
            $request->validated(),
        );

        Log::info('Profile details updated', ['user_id' => $request->user()->id]);

        return Redirect::route('profile.edit')->with('status', 'profile-details-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
