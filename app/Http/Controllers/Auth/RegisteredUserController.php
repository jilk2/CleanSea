<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\ClaimGuestAccount;
use App\Models\NewsletterSubscriber;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;

class RegisteredUserController extends Controller
{
    /**
     * Show the register tab of the login/register modal on the page the visitor came from.
     */
    public function create(Request $request): RedirectResponse
    {
        return $this->redirectToAuthModal($request, 'register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'surname' => ['required', 'string', 'max:255'],
            // A guest account from an earlier donation does not block the address: it can be claimed instead.
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)->where('guest', false)],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'newsletter' => ['nullable', 'boolean'],
        ]);

        $guestAccount = User::query()->where('email', $request->email)->where('guest', true)->first();

        if ($guestAccount !== null) {
            return $this->sendClaimLink($request, $guestAccount);
        }

        $user = User::create([
            'name' => $request->name,
            'surname' => $request->surname,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // A subscription made earlier in the footer with this email is linked to the new account as well.
        if ($request->boolean('newsletter') || NewsletterSubscriber::query()->where('email', $user->email)->exists()) {
            NewsletterSubscriber::subscribe($user->email, $user);
        }

        event(new Registered($user));
        $user->awardFish();

        Auth::login($user);

        return redirect()->intended($this->urlAfterAuthentication($request));
    }

    /**
     * The address already has a guest account from a donation. Only its owner may take over those donations,
     * so email them a link to claim the account instead of logging the visitor in.
     */
    private function sendClaimLink(Request $request, User $guestAccount): RedirectResponse
    {
        if ($request->boolean('newsletter')) {
            NewsletterSubscriber::subscribe($guestAccount->email, $guestAccount);
        }

        Mail::to($guestAccount)->send(new ClaimGuestAccount($guestAccount));

        // Back to the page the modal was opened on: the visitor is not logged in, so pages that need an account would redirect again.
        return back()
            ->with([
                'open_auth_modal' => 'login',
                'status' => __('Check your inbox: we have sent a link to :email to finish creating your account.', ['email' => $guestAccount->email]),
            ]);
    }
}
