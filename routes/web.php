<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\DonationLogController;
use App\Http\Controllers\DonorController;
use App\Http\Controllers\PhlebotomistController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('welcome');
})->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');
    Route::resource('campaigns', CampaignController::class);
    Route::resource('donors', DonorController::class);
    Route::resource('donation-logs', DonationLogController::class);
    Route::resource('phlebotomists', PhlebotomistController::class);
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
