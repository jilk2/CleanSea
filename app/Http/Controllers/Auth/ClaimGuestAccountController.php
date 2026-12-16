<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

/**
 * Lets someone who donated without an account turn the guest account made for them into a real account.
 * Both routes are signed: the link is only sent to the account's email address, so opening it proves ownership.
 */
class ClaimGuestAccountController extends Controller
{
    /**
     * Show the form to choose a password for the guest account.
     */
    public function create(User $user): View|RedirectResponse
    {
        if (! $user->guest) {
            return $this->redirectToLogin();
        }

        return view('auth.claim-guest-account', [
            'user' => $user,
            'donationCount' => $user->donations()->count(),
        ]);
    }

    /**
     * Claim the guest account, keep its donations and log the owner in.
     */
    public function store(Request $request, User $user): RedirectResponse
    {
        if (! $user->guest) {
            return $this->redirectToLogin();
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'surname' => ['required', 'string', 'max:255'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user->forceFill(['name' => $validated['name'], 'surname' => $validated['surname']]);
        $user->claim($validated['password']);

        event(new Registered($user));

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('account.donations.history')
            ->with('status', __('Your account is ready. Your earlier donations are saved in it.'));
    }

    /**
     * A claimed account is a normal account: its owner logs in with their password.
     */
    private function redirectToLogin(): RedirectResponse
    {
        return redirect()
            ->route('login')
            ->with('status', __('This account has already been created. Log in with your password.'));
    }
}
