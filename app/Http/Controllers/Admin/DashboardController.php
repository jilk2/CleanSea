<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Faq;
use App\Models\Fish;
use App\Models\Project;
use App\Models\Quote;
use App\Models\SupportTicket;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show the admin dashboard with an overview of the content administrators manage.
     */
    public function index(): View
    {
        return view('admin.dashboard', [
            'articleCount' => Article::query()->unarchived()->count(),
            'archivedArticleCount' => Article::query()->whereNotNull('archived_at')->count(),
            'faqCount' => Faq::query()->unarchived()->count(),
            'archivedFaqCount' => Faq::query()->whereNotNull('archived_at')->count(),
            'activeProjectCount' => Project::query()->where('status', Project::STATUS_IN_PROGRESS)->count(),
            'completedProjectCount' => Project::query()->where('status', Project::STATUS_COMPLETED)->count(),
            'fishCount' => Fish::query()->count(),
            'quoteCount' => Quote::query()->unarchived()->count(),
            'archivedQuoteCount' => Quote::query()->whereNotNull('archived_at')->count(),
            'openTicketCount' => SupportTicket::query()->where('status', SupportTicket::STATUS_OPEN)->count(),
            'inProgressTicketCount' => SupportTicket::query()->where('status', SupportTicket::STATUS_IN_PROGRESS)->count(),
            'latestArticles' => Article::query()->latest()->limit(5)->get(),
        ]);
    }
}
