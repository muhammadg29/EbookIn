<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Payment\WebhookController;

// Webhook Midtrans — exclude CSRF (sudah diset di bootstrap/app.php)
Route::post('/webhook/midtrans', [WebhookController::class, 'handle'])
    ->name('webhook.midtrans');
