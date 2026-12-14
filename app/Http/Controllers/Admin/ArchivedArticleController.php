<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\RedirectResponse;

class ArchivedArticleController extends Controller
{
    /**
     * Archive the article: it stays in the admin dashboard but visitors can no longer see it.
     */
    public function store(Article $article): RedirectResponse
    {
        $article->archive();

        return back()->with('status', __('The article ":title" has been archived and is hidden from visitors.', ['title' => $article->title]));
    }

    /**
     * Take the article out of the archive so visitors can see it again.
     */
    public function destroy(Article $article): RedirectResponse
    {
        $article->unarchive();

        return back()->with('status', __('The article ":title" is visible to visitors again.', ['title' => $article->title]));
    }
}
