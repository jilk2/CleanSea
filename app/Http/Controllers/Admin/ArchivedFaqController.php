<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\RedirectResponse;

class ArchivedFaqController extends Controller
{
    /**
     * Archive the FAQ article: it stays in the admin dashboard but visitors can no longer see it.
     */
    public function store(Faq $faq): RedirectResponse
    {
        $faq->archive();

        return back()->with('status', __('The FAQ article has been archived and is hidden from visitors.'));
    }

    /**
     * Take the FAQ article out of the archive so visitors can see it again.
     */
    public function destroy(Faq $faq): RedirectResponse
    {
        $faq->unarchive();

        return back()->with('status', __('The FAQ article is visible to visitors again.'));
    }
}
