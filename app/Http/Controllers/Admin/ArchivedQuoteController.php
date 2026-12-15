<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quote;
use Illuminate\Http\RedirectResponse;

class ArchivedQuoteController extends Controller
{
    /**
     * Archive the quote: it stays in the admin dashboard but is no longer shown on the homepage.
     */
    public function store(Quote $quote): RedirectResponse
    {
        $quote->archive();

        return back()->with('status', __('The quote by :name has been archived and is hidden from visitors.', ['name' => $quote->name]));
    }

    /**
     * Take the quote out of the archive so it can be shown on the homepage again.
     */
    public function destroy(Quote $quote): RedirectResponse
    {
        $quote->unarchive();

        return back()->with('status', __('The quote by :name is visible to visitors again.', ['name' => $quote->name]));
    }
}
