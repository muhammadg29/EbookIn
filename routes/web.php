<?php
// ═══════════════════════════════════════════════════════════
// FILE: routes/web.php
// ═══════════════════════════════════════════════════════════

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\User\EbookController;
use App\Http\Controllers\User\SubscriptionController;
use App\Http\Controllers\User\DonationController;
use App\Http\Controllers\User\ReadingProgressController;
use App\Http\Controllers\User\ReviewController;
use App\Http\Controllers\User\NotificationController;

Route::get('/', function () {

    if (auth()->check()) {
        return redirect()->route('user.dashboard');
    }

    return view('landing');
})->name('landing');

// ─── Guest ───────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// ─── Auth ────────────────────────────────────────────────
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/logout', [AuthController::class, 'logout']);

    // Katalog
    Route::get('/dashboard', [EbookController::class, 'index'])->name('user.dashboard');
    Route::get('/ebooks', [EbookController::class, 'index'])->name('user.ebooks');
    Route::get('/ebooks/{ebook}', [EbookController::class, 'show'])->name('user.ebooks.show');

    // Review
    Route::post('/ebooks/{ebook}/reviews', [ReviewController::class, 'store'])->name('user.reviews.store');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('user.reviews.destroy');

    // Notifikasi
    Route::get('/notifications', [NotificationController::class, 'index'])->name('user.notifications');
    Route::post('/notifications/read', [NotificationController::class, 'markAllRead'])->name('user.notifications.read');

    // Subscription
    Route::get('/subscribe', [SubscriptionController::class, 'index'])->name('user.subscribe');
    Route::post('/subscribe/midtrans', [SubscriptionController::class, 'payWithMidtrans'])->name('user.subscribe.midtrans');
    Route::post('/subscribe/points', [SubscriptionController::class, 'payWithPoints'])->name('user.subscribe.points');

    // Donasi
    Route::get('/donations', [DonationController::class, 'index'])->name('user.donations');
    Route::get('/donations/create', [DonationController::class, 'create'])->name('user.donations.create');
    Route::post('/donations', [DonationController::class, 'store'])->name('user.donations.store');
    Route::get('/donations/{donation}', [DonationController::class, 'show'])->name('user.donations.show');

    // EPUB Reader
    Route::middleware('subscription.active')->group(function () {
        Route::get('/read/{ebook}', [EbookController::class, 'read'])->name('user.read');
        Route::get('/read/{ebook}/stream', [EbookController::class, 'stream'])->name('user.ebook.stream');
        Route::post('/reading-progress', [ReadingProgressController::class, 'update'])->name('user.reading.progress');
    });
});
