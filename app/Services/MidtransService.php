<?php

namespace App\Services;

use App\Models\BookOrder;
use App\Models\Ebook;
use App\Models\Payment;
use App\Models\SubscriptionPlan;
use App\Models\User;

class MidtransService
{
    public function __construct()
    {
        \Midtrans\Config::$serverKey    = config('midtrans.server_key');
        \Midtrans\Config::$isProduction = config('midtrans.is_production');
        \Midtrans\Config::$isSanitized  = true;
        \Midtrans\Config::$is3ds        = true;
    }

    // ─── Subscription ─────────────────────────────────────────────

    public function createSnapToken(User $user, SubscriptionPlan $plan): array
    {
        $orderId = 'SUBS-' . $user->id . '-' . $plan->id . '-' . time();

        $payment = Payment::create([
            'user_id'           => $user->id,
            'plan_id'           => $plan->id,
            'payment_method'    => 'midtrans',
            'amount'            => $plan->price,
            'midtrans_order_id' => $orderId,
            'status'            => 'pending',
        ]);

        $params = [
            'transaction_details' => [
                'order_id'     => $orderId,
                'gross_amount' => $plan->price,
            ],
            'customer_details' => [
                'first_name' => $user->name,
                'email'      => $user->email,
                'phone'      => $user->whatsapp_number ?? '',
            ],
            'item_details' => [[
                'id'       => 'PLAN-' . $plan->id,
                'price'    => $plan->price,
                'quantity' => 1,
                'name'     => 'Subscription MilariBuku ' . $plan->name,
            ]],
        ];

        $snapToken = \Midtrans\Snap::getSnapToken($params);

        return [
            'snap_token' => $snapToken,
            'payment_id' => $payment->id,
        ];
    }

    // ─── Book Order ───────────────────────────────────────────────

    public function createBookOrderSnapToken(User $user, BookOrder $order, Ebook $ebook): string
    {
        $params = [
            'transaction_details' => [
                'order_id'     => $order->midtrans_order_id,
                'gross_amount' => $order->total_price,
            ],
            'customer_details' => [
                'first_name' => $order->recipient_name,
                'email'      => $user->email,
                'phone'      => $order->recipient_phone,
                'shipping_address' => [
                    'first_name'   => $order->recipient_name,
                    'phone'        => $order->recipient_phone,
                    'address'      => $order->address,
                    'city'         => $order->city,
                    'postal_code'  => $order->postal_code,
                    'country_code' => 'IDN',
                ],
            ],
            'item_details' => [
                [
                    'id'       => 'BOOK-' . $ebook->id,
                    'price'    => $order->book_price,
                    'quantity' => 1,
                    'name'     => substr($ebook->title, 0, 50) . ' (Buku Fisik + Free Ongkir)',
                ],
            ],
        ];

        return \Midtrans\Snap::getSnapToken($params);
    }

    // ─── Webhook Helpers ──────────────────────────────────────────

    public function verifySignature(array $payload): bool
    {
        $orderId           = $payload['order_id'] ?? '';
        $statusCode        = $payload['status_code'] ?? '';
        $grossAmount       = $payload['gross_amount'] ?? '';
        $serverKey         = config('midtrans.server_key');
        $receivedSignature = $payload['signature_key'] ?? '';
        $expectedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

        return hash_equals($expectedSignature, $receivedSignature);
    }

    public function isSuccessStatus(string $transactionStatus, string $fraudStatus): bool
    {
        if ($transactionStatus === 'capture' && $fraudStatus === 'accept') return true;
        if ($transactionStatus === 'settlement') return true;
        return false;
    }

    public function getOrderType(string $orderId): string
    {
        if (str_starts_with($orderId, 'SUBS-'))  return 'subscription';
        if (str_starts_with($orderId, 'ORDER-')) return 'book_order';
        return 'unknown';
    }

    public function findPaymentByOrderId(string $orderId): ?Payment
    {
        return Payment::with('plan')->where('midtrans_order_id', $orderId)->first();
    }

    public function findBookOrderByOrderId(string $orderId): ?BookOrder
    {
        return BookOrder::with(['user', 'ebook'])->where('midtrans_order_id', $orderId)->first();
    }
}
