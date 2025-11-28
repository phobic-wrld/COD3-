<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage; // Necessary for photo upload
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        // Points to resources/views/client/profile.blade.php
        return view('client.profile', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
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

    /**
     * Update the user's profile photo via AJAX.
     * THIS IS THE MISSING METHOD YOU NEED.
     */
    public function updatePhoto(Request $request)
    {
        // 1. Validate
        $request->validate([
            'profile_photo' => 'required|image|max:5120', // Max 5MB
        ]);

        $user = $request->user();

        if ($request->hasFile('profile_photo')) {
            // 2. Delete old photo if it exists
            if ($user->profile_photo_path) {
                Storage::disk('public')->delete($user->profile_photo_path);
            }

            // 3. Store new photo
            $path = $request->file('profile_photo')->store('profile-photos', 'public');
            
            // 4. Save path to database
            $user->forceFill([
                'profile_photo_path' => $path,
            ])->save();

            // 5. Return success JSON
            return response()->json([
                'success' => true,
                'photo_url' => asset('storage/' . $path)
            ]);
        }

        return response()->json(['success' => false, 'message' => 'No file uploaded']);
    }
}