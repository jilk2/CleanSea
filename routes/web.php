<?php

use App\Http\Controllers\Admin\ArchivedArticleController as AdminArchivedArticleController;
use App\Http\Controllers\Admin\ArchivedFaqController as AdminArchivedFaqController;
use App\Http\Controllers\Admin\ArchivedQuoteController as AdminArchivedQuoteController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\FaqController as AdminFaqController;
use App\Http\Controllers\Admin\FishController as AdminFishController;
use App\Http\Controllers\Admin\ProjectController as AdminProjectController;
use App\Http\Controllers\ArticleFavoriteController;
use App\Http\Controllers\Admin\QuoteController as AdminQuoteController;
use App\Http\Controllers\Admin\SupportTicketController as AdminSupportTicketController;
use App\Http\Controllers\Admin\SupportTicketReplyController as AdminSupportTicketReplyController;
use App\Http\Controllers\DonateController;
use App\Http\Controllers\DonationHistoryController;
use App\Http\Controllers\FishController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MonthlyDonationController;
use App\Http\Controllers\NewsletterSubscriptionController;
use App\Http\Controllers\PrivacySettingsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SupportTicketController;
use App\Models\Faq;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/faq', function () {
    return view('faq', [
        'faqsByTopic' => Faq::query()->unarchived()->oldest('id')->get()->groupBy('topic'),
    ]);
})->name('faq');

Route::get('/account', function (Request $request) {
    $user = $request->user();
    $user->refreshStreak();

    $totalDonations = DB::table('donations')
        ->where('user_id', $user->id)
        ->where('status', 'Fulfilled')
        ->count();

    $latestDonation = DB::table('donations')
        ->where('user_id', $user->id)
        ->where('status', 'Fulfilled')
        ->orderBy('created_at', 'desc')
        ->first();

    $totalImpact = DB::table('donations')
        ->where('user_id', $user->id)
        ->where('status', 'Fulfilled')
        ->sum('amount') / 100 * 53.1;

    return view('account.info', compact('user', 'totalDonations', 'latestDonation', 'totalImpact'));
})->middleware('auth')->name('account');

Route::get('/account/fishdex', [FishController::class, 'index'])
    ->middleware('auth')
    ->name('account.fishdex');

Route::post('/account/fishdex/{fish}/badge', [FishController::class, 'equipBadge'])
    ->middleware('auth')
    ->name('account.fishdex.badge');

// donate

Route::get('/donate', [DonateController::class, 'create'])->name('donate.create');
Route::post('/donate', [DonateController::class, 'store'])->name('donate.store');
Route::get('/donate/impact', [DonateController::class, 'impact'])->name('donate.impact');
Route::get('/donate/terms', [DonateController::class, 'terms'])->name('donate.terms');
Route::get('/donate/confirm', [DonateController::class, 'confirmation'])
    ->name('donate.confirmation');
Route::post('/donate/confirm', [DonateController::class, 'submitConfirmation'])
    ->name('donate.confirmation.store');
Route::post('/donate/payment', [DonateController::class, 'pay'])->name('donate.payment.store');
Route::get('/donate/thank-you', [DonateController::class, 'thankYou'])
    ->name('donate.thank-you');

Route::post('/newsletter', [NewsletterSubscriptionController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('newsletter.subscribe');

Route::get('/updates', [ProjectController::class, 'index'])->name('updates.index');
Route::get('/updates/{article}', [ProjectController::class, 'show'])->name('updates.show');

Route::middleware('auth')->group(function () {
    Route::post('/updates/{article}/favorite', [ArticleFavoriteController::class, 'store'])
        ->name('updates.favorite.store');
    Route::delete('/updates/{article}/favorite', [ArticleFavoriteController::class, 'destroy'])
        ->name('updates.favorite.destroy');
});

Route::middleware('auth')->prefix('account/donations')->name('account.donations.')->group(function () {
    Route::get('/', [DonationHistoryController::class, 'index'])->name('history');
    Route::get('/pdf/year', [DonationHistoryController::class, 'downloadYear'])->name('pdf.year');
    Route::get('/pdf/{donation}', [DonationHistoryController::class, 'download'])->name('pdf');

    Route::get('/monthly', [MonthlyDonationController::class, 'index'])->name('monthly');
    Route::get('/monthly/{donation}/edit', [MonthlyDonationController::class, 'edit'])->name('monthly.edit');
    Route::put('/monthly/{donation}', [MonthlyDonationController::class, 'update'])->name('monthly.update');
    Route::patch('/monthly/{donation}/pause', [MonthlyDonationController::class, 'pause'])->name('monthly.pause');
    Route::patch('/monthly/{donation}/stop', [MonthlyDonationController::class, 'stop'])->name('monthly.stop');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.photo.update');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/tickets', [SupportTicketController::class, 'index'])->name('tickets.index');
    Route::post('/tickets', [SupportTicketController::class, 'store'])->name('tickets.store');
    Route::get('/settings/privacy', [PrivacySettingsController::class, 'edit'])->name('settings.privacy');
    Route::post('/settings/privacy/newsletter', [PrivacySettingsController::class, 'subscribeToNewsletter'])->name('settings.newsletter.subscribe');
    Route::delete('/settings/privacy/newsletter', [PrivacySettingsController::class, 'unsubscribeFromNewsletter'])->name('settings.newsletter.unsubscribe');
});

Route::middleware(['auth', 'can:access-admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('articles', AdminArticleController::class)->except('show');
    Route::post('articles/{article}/archive', [AdminArchivedArticleController::class, 'store'])->name('articles.archive');
    Route::delete('articles/{article}/archive', [AdminArchivedArticleController::class, 'destroy'])->name('articles.unarchive');

    Route::resource('faqs', AdminFaqController::class)->except('show');
    Route::post('faqs/{faq}/archive', [AdminArchivedFaqController::class, 'store'])->name('faqs.archive');
    Route::delete('faqs/{faq}/archive', [AdminArchivedFaqController::class, 'destroy'])->name('faqs.unarchive');

    Route::resource('projects', AdminProjectController::class)->except('show');
    Route::resource('fish', AdminFishController::class)->except('show');

    Route::resource('quotes', AdminQuoteController::class)->except('show');
    Route::post('quotes/{quote}/archive', [AdminArchivedQuoteController::class, 'store'])->name('quotes.archive');
    Route::delete('quotes/{quote}/archive', [AdminArchivedQuoteController::class, 'destroy'])->name('quotes.unarchive');

    Route::resource('tickets', AdminSupportTicketController::class)->only(['index', 'show', 'update']);
    Route::post('tickets/{ticket}/replies', [AdminSupportTicketReplyController::class, 'store'])->name('tickets.replies.store');
});

require __DIR__.'/auth.php';
