<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Log;
use App\Services\SubscriptionService;
use App\Models\BookOrder;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::call(function () {
    app(SubscriptionService::class)->expireOverdue();
})->everyFiveMinutes()->name('expire-subscriptions');

Schedule::call(function () {
    Log::info('Scheduler cleanup running', ['time' => now()->toDateTimeString()]);
    $expired = BookOrder::where('payment_status', 'pending')
        ->where('created_at', '<', now()->subMinutes(5))
        ->with('ebook')
        ->get();

    foreach ($expired as $order) {
        try {
            // Kembalikan stok hanya jika ebook masih ada
            if ($order->ebook) {
                $order->ebook->increment('physical_stock');
            }
            $order->delete();
            Log::info('Auto-deleted pending book order', ['order_id' => $order->id]);
        } catch (\Throwable $e) {
            Log::error('Failed to delete pending order', [
                'order_id' => $order->id,
                'error'    => $e->getMessage(),
            ]);
        }
    }
})->everyFiveMinutes()->name('cleanup-pending-orders');
