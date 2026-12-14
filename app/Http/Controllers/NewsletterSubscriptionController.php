<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NewsletterSubscriptionController extends Controller
{
    /**
     * Sign up for the newsletter with an email address, from the newsletter form in the footer.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('newsletter', [
            'newsletter_email' => ['required', 'string', 'email', 'max:255'],
        ], [
            'newsletter_email.required' => __('Please enter your email address.'),
            'newsletter_email.email' => __('Please enter a valid email address.'),
        ]);

        NewsletterSubscriber::subscribe($validated['newsletter_email']);

        return back()->with('newsletter_status', __('Thank you! You are now signed up for our newsletter.'));
    }
}
