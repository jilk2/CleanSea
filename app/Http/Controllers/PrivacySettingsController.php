<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PrivacySettingsController extends Controller
{
    /**
     * Show the privacy settings, including whether the account is private.
     */
    public function edit(Request $request): View
    {
        return view('settings.privacy', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Make the account private or public. A private account is not shown in the latest donors on the homepage.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'is_private' => ['required', 'boolean'],
        ]);

        $request->user()->update(['is_private' => $validated['is_private']]);

        return redirect()
            ->route('settings.privacy')
            ->with('status', __('Your privacy settings have been saved.'));
    }
}
