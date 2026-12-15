<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ArticleFavoriteController extends Controller
{
    public function store(Request $request, Article $article): RedirectResponse
    {
        $request->user()->favoriteArticles()->syncWithoutDetaching([$article->id]);

        return back();
    }

    public function destroy(Request $request, Article $article): RedirectResponse
    {
        $request->user()->favoriteArticles()->detach($article->id);

        return back();
    }
}
