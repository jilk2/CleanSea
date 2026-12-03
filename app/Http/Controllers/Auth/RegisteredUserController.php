<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'newsletter' => ['sometimes', 'boolean'],
        ]);

        $user = User::create([
            'name' => $validated['name'].' '.$validated['last_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'newsletter_subscribed' => $request->boolean('newsletter'),
            'password' => Hash::make($validated['password']),
        ]);

        event(new Registered($user));

        if ($request->session()->pull('donation.require_manual_login')) {
            return redirect()->route('login')
                ->with('status', __('Your account has been created. Please log in to continue your donation.'));
        }

        Auth::login($user);

        return redirect(route('profile.edit', absolute: false));
    }
}
