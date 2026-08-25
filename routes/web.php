<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Payment\WebhookController;
use App\Http\Controllers\User\BookOrderController;
use App\Http\Controllers\User\DonationController;
use App\Http\Controllers\User\EbookController;
use App\Http\Controllers\User\NotificationController;
use App\Http\Controllers\User\ReadingProgressController;
use App\Http\Controllers\User\ReviewController;
use App\Http\Controllers\User\SubscriptionController;
use App\Http\Controllers\User\WishlistController;
use Illuminate\Support\Facades\Route;

// ─── Landing page ──────────────────────────────────────────────
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('user.ebooks');
    }
    return view('landing');
})->name('landing');

// Landing: detail buku untuk guest
Route::get('/books/{ebook}', [EbookController::class, 'landingShow'])->name('landing.books.show');

// ─── Auth ──────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',     [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',    [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/register',  [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ─── Midtrans Webhook (no CSRF, no auth) ───────────────────────
Route::post('/webhook/midtrans', [WebhookController::class, 'handle'])
    ->name('webhook.midtrans');

// ─── User Routes ───────────────────────────────────────────────
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', fn() => redirect()->route('user.ebooks'))->name('user.dashboard');

    // ── Ebook (auth, tidak butuh subscription untuk browse) ────
    Route::get('/ebooks',          [EbookController::class, 'index'])->name('user.ebooks');
    Route::get('/ebooks/{ebook}',  [EbookController::class, 'show'])->name('user.ebooks.show');

    // ── Baca ebook (butuh subscription aktif) ─────────────────
    Route::middleware('subscription.active')->group(function () {
        Route::get('/ebooks/{ebook}/read',   [EbookController::class, 'read'])->name('user.read');
        Route::get('/ebooks/{ebook}/stream', [EbookController::class, 'stream'])->name('user.ebook.stream');
    });

    // ── Reading progress ───────────────────────────────────────
    Route::post('/reading/progress', [ReadingProgressController::class, 'store'])
        ->name('user.reading.progress');

    // ── Subscription ───────────────────────────────────────────
    Route::get('/subscription',          [SubscriptionController::class, 'index'])->name('user.subscribe');
    Route::post('/subscription/midtrans', [SubscriptionController::class, 'payWithMidtrans'])->name('user.subscribe.midtrans');
    Route::post('/subscription/points',  [SubscriptionController::class, 'payWithPoints'])->name('user.subscribe.points');

    // ── Donasi ─────────────────────────────────────────────────
    Route::get('/donations',            [DonationController::class, 'index'])->name('user.donations');
    Route::get('/donations/create',     [DonationController::class, 'create'])->name('user.donations.create');
    Route::post('/donations',           [DonationController::class, 'store'])->name('user.donations.store');
    Route::get('/donations/{donation}', [DonationController::class, 'show'])->name('user.donations.show');

    // ── Reviews ────────────────────────────────────────────────
    Route::post('/ebooks/{ebook}/reviews', [ReviewController::class, 'store'])->name('user.reviews.store');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('user.reviews.destroy');

    // ── Notifikasi ─────────────────────────────────────────────
    Route::post('/notifications/read', [NotificationController::class, 'markAllRead'])
        ->name('user.notifications.read');

    // ── Pesanan buku fisik ─────────────────────────────────────
    Route::get('/orders',                  [BookOrderController::class, 'index'])->name('user.orders.index');
    Route::get('/orders/{order}',          [BookOrderController::class, 'show'])->name('user.orders.show');
    Route::get('/checkout/{ebook}',        [BookOrderController::class, 'checkout'])->name('user.orders.checkout');
    Route::post('/checkout',               [BookOrderController::class, 'store'])->name('user.orders.store');

    // ── Wishlist ───────────────────────────────────────────────
    Route::get('/wishlist',              [WishlistController::class, 'index'])->name('user.wishlist.index');
    Route::post('/wishlist',             [WishlistController::class, 'store'])->name('user.wishlist.store');
    Route::delete('/wishlist/{wishlist}', [WishlistController::class, 'destroy'])->name('user.wishlist.destroy');
    Route::post('/wishlist/toggle', [WishlistController::class, 'toggle'])->name('user.wishlist.toggle');
});
