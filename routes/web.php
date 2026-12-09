<?php

use App\Http\Controllers\DonationHistoryController;
use App\Http\Controllers\MonthlyDonationController;
use App\Http\Controllers\DonateController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/account', function () {
    return view('account.info');
})->middleware('auth')->name('account');

// donate

Route::get('/donate', [DonateController::class, 'create'])->name('donate.create');
Route::post('/donate', [DonateController::class, 'store'])->name('donate.store');
Route::get('/donate/impact', [DonateController::class, 'impact'])->name('donate.impact');
Route::get('/donate/confirm', [DonateController::class, 'confirmation'])
    ->name('donate.confirmation');
Route::post('/donate/confirm', [DonateController::class, 'submitConfirmation'])
    ->name('donate.confirmation.store');
Route::post('/donate/payment', [DonateController::class, 'pay'])->name('donate.payment.store');
Route::get('/donate/thank-you', [DonateController::class, 'thankYou'])
    ->name('donate.thank-you');

Route::get('/updates', [ProjectController::class, 'index'])->name('updates.index');
Route::get('/updates/{article}', [ProjectController::class, 'show'])->name('updates.show');
Route::get('/updates', function () {
    return view('updates.index');
})->name('updates.index');
Route::get('/updatedetails', function () {
    return view('updates.show');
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

Route::get('/account/donations', [DonationHistoryController::class, 'index'])->name('account.donations.history');
Route::get('/account/donations/pdf', [DonationHistoryController::class, 'download'])->name('account.donations.pdf');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
