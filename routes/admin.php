<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\EbookController;
use App\Http\Controllers\Admin\DonationController;
use App\Http\Controllers\Admin\SubscriptionController;
use App\Http\Controllers\Admin\PointController;
use App\Http\Controllers\Admin\PlanController;

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', fn() => view('admin.dashboard'))->name('dashboard');

    // Ebook CRUD
    Route::resource('ebooks', EbookController::class);

    // Subscription plans
    Route::resource('plans', PlanController::class);

    // Subscription management
    Route::get('/subscriptions', [SubscriptionController::class, 'index'])->name('subscriptions.index');
    Route::get('/subscriptions/transactions', [SubscriptionController::class, 'transactions'])->name('subscriptions.transactions');
    Route::delete('/subscriptions/transactions/{payment}', [SubscriptionController::class, 'destroyTransaction'])->name('subscriptions.transactions.destroy');
    Route::patch('/subscriptions/{subscription}/extend', [SubscriptionController::class, 'extend'])->name('subscriptions.extend');
    Route::patch('/subscriptions/{subscription}/revoke', [SubscriptionController::class, 'revoke'])->name('subscriptions.revoke');

    // Donation review
    Route::get('/donations', [DonationController::class, 'index'])->name('donations.index');
    Route::get('/donations/{donation}', [DonationController::class, 'show'])->name('donations.show');
    Route::patch('/donations/{donation}/approve', [DonationController::class, 'approve'])->name('donations.approve');
    Route::patch('/donations/{donation}/reject', [DonationController::class, 'reject'])->name('donations.reject');

    // Point management
    Route::get('/points', [PointController::class, 'index'])->name('points.index');
    Route::post('/points/{user}/assign', [PointController::class, 'assign'])->name('points.assign');
});
