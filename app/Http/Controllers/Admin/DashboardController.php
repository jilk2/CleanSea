<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Faq;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show the admin dashboard with an overview of the content administrators manage.
     */
    public function index(): View
    {
        return view('admin.dashboard', [
            'articleCount' => Article::query()->count(),
            'faqCount' => Faq::query()->count(),
            'latestArticles' => Article::query()->latest()->limit(5)->get(),
        ]);
    }
}
