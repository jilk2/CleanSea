<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscriber;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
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
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'newsletter' => ['nullable', 'boolean'],
        ]);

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
}
