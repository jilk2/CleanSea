<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DonateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('donate');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $donation = $request->validate([
            'frequency' => ['required', 'in:one_time,monthly'],
            'amount' => ['required', 'numeric', 'min:1'],
            'currency' => ['required', 'in:EUR,USD'],
        ]);

        $request->session()->put('pending_donation', $donation);

        if ($donation['frequency'] === 'monthly' && $request->user() === null) {
            $request->session()->put(
                'url.intended',
                route('donate.confirmation', absolute: false),
            );

            return redirect()->route('register');
        }

        return redirect()->route('donate.confirmation');
    }

    public function confirmation(Request $request): View|RedirectResponse
    {
        $donation = $request->session()->get('pending_donation');

        if (! is_array($donation)) {
            return redirect()->route('donate.create');
        }

        $name = '';
        $surname = '';
        $email = '';

        if ($donation['frequency'] === 'monthly') {
            $user = $request->user();

            if ($user === null) {
                $request->session()->put(
                    'url.intended',
                    route('donate.confirmation', absolute: false),
                );

                return redirect()->route('login');
            }

            $nameParts = preg_split('/\s+/', trim($user->name), 2) ?: [];
            $name = $nameParts[0] ?? '';
            $surname = $nameParts[1] ?? '';
            $email = $user->email;
        }

        return view('donation_confirmation', [
            'donation' => $donation,
            'name' => $name,
            'surname' => $surname,
            'email' => $email,
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
