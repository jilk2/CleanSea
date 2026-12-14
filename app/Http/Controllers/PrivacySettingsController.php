<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PrivacySettingsController extends Controller
{
    /**
     * Show the privacy settings, including whether the user receives the newsletter.
     */
    public function edit(Request $request): View
    {
        return view('settings.privacy', [
            'newsletterSubscription' => NewsletterSubscriber::query()->forUser($request->user())->first(),
        ]);
    }

    /**
     * Sign the user up for the newsletter with their account email.
     */
    public function subscribeToNewsletter(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (! NewsletterSubscriber::query()->forUser($user)->exists()) {
            NewsletterSubscriber::subscribe($user->email, $user);
        }

        return redirect()
            ->route('settings.privacy')
            ->with('status', __('You are now signed up for our newsletter.'));
    }

    /**
     * Stop sending the newsletter to the user, under their account and their account email.
     */
    public function unsubscribeFromNewsletter(Request $request): RedirectResponse
    {
        NewsletterSubscriber::query()->forUser($request->user())->delete();

        return redirect()
            ->route('settings.privacy')
            ->with('status', __('You will no longer receive our newsletter.'));
    }
}
