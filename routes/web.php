<?php

use App\Http\Controllers\DonationHistoryController;
use App\Http\Controllers\DonateController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// donate

Route::get('/donate', [DonateController::class, 'create'])->name('donate.create');
Route::post('/donate', [DonateController::class, 'store'])->name('donate.store');
Route::get('/donate/impact', [DonateController::class, 'impact'])->name('donate.impact');
Route::get('/donate/confirm', [DonateController::class, 'confirmation'])
    ->name('donate.confirmation');
Route::post('/donate/thank-you', [DonateController::class, 'thankYou'])
    ->name('donate.thank-you');

    Route::get('/updates', function () {return view('updates.index');})->name('updates.index');
Route::get('/updatedetails', function () {return view('updates.show');});

Route::get('/profile/donations', [DonationHistoryController::class, "index"])->name('profile.donations.history');
Route::get('/profile/donations/pdf', [DonationHistoryController::class, "download"])->name('profile.donations.pdf');
Route::get('/profile/donations/edit', [DonationHistoryController::class, "edit"])->name("profile.donations.edit");


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



require __DIR__.'/auth.php';
