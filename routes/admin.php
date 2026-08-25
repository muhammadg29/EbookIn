<?php

use App\Http\Controllers\Admin\BookOrderController;
use App\Http\Controllers\Admin\DonationController;
use App\Http\Controllers\Admin\EbookController;
use App\Http\Controllers\Admin\PlanController;
use App\Http\Controllers\Admin\PointController;
use App\Http\Controllers\Admin\SubscriptionController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', fn() => view('admin.dashboard'))->name('dashboard');

    // ── Ebook CRUD ────────────────────────────────────────────
    Route::resource('ebooks', EbookController::class);

    // ── Subscription plans ────────────────────────────────────
    Route::resource('plans', PlanController::class)->except(['show']);

    // ── Subscription management ───────────────────────────────
    Route::prefix('subscriptions')->name('subscriptions.')->group(function () {
        Route::get('/',                          [SubscriptionController::class, 'index'])->name('index');
        Route::get('/transactions',              [SubscriptionController::class, 'transactions'])->name('transactions');
        Route::delete('/transactions/{payment}', [SubscriptionController::class, 'destroyTransaction'])->name('transactions.destroy');
        Route::patch('/{subscription}/extend',   [SubscriptionController::class, 'extend'])->name('extend');
        Route::patch('/{subscription}/revoke',   [SubscriptionController::class, 'revoke'])->name('revoke');
    });

    // ── Donation management ───────────────────────────────────
    Route::prefix('donations')->name('donations.')->group(function () {
        Route::get('/',                     [DonationController::class, 'index'])->name('index');
        Route::get('/{donation}',           [DonationController::class, 'show'])->name('show');
        Route::patch('/{donation}/approve', [DonationController::class, 'approve'])->name('approve');
        Route::patch('/{donation}/reject',  [DonationController::class, 'reject'])->name('reject');
    });

    // ── Point management ──────────────────────────────────────
    Route::prefix('points')->name('points.')->group(function () {
        Route::get('/',               [PointController::class, 'index'])->name('index');
        Route::post('/{user}/assign', [PointController::class, 'assign'])->name('assign');
    });

    // ── Book order management ─────────────────────────────────
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/',                    [BookOrderController::class, 'index'])->name('index');
        Route::get('/{order}',             [BookOrderController::class, 'show'])->name('show');
        Route::patch('/{order}/ship',      [BookOrderController::class, 'ship'])->name('ship');
        Route::patch('/{order}/complete',  [BookOrderController::class, 'complete'])->name('complete');
        Route::patch('/{order}/cancel',    [BookOrderController::class, 'cancel'])->name('cancel');
        Route::delete('/{order}',          [BookOrderController::class, 'destroy'])->name('destroy');
    });
});
