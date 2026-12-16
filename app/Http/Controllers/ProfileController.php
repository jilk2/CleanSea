<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        $user = $request->user();

        return view('profile.edit', [
            'user' => $user,
            'isSubscribedToNewsletter' => NewsletterSubscriber::query()->forUser($user)->exists(),
        ]);
    }

    /**
     * Update the user's profile information and whether they receive the newsletter.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $user->fill($request->safe()->except('newsletter'));

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        if ($request->has('newsletter')) {
            if ($request->boolean('newsletter')) {
                if (! NewsletterSubscriber::query()->forUser($user)->exists()) {
                    NewsletterSubscriber::subscribe($user->email, $user);
                    $user->awardFish();
                }
            } else {
                NewsletterSubscriber::query()->forUser($user)->delete();
            }
        }

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    public function updatePhoto(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'profile_image' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
                'dimensions:max_width=2048,max_height=2048',
            ],
        ]);

        $user = $request->user();
        $previousProfileImagePath = $user->image_path;
        $newProfileImagePath = $validated['profile_image']->store('profile-images', 'public');

        if ($newProfileImagePath === false) {
            return back()->withErrors([
                'profile_image' => 'The profile picture could not be saved.',
            ]);
        }

        $user->image_path = $newProfileImagePath;
        $user->save();

        if ($previousProfileImagePath !== null) {
            Storage::disk('public')->delete($previousProfileImagePath);
        }

        return back();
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
