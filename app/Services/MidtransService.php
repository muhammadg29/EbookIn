<?php

namespace App\Services;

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

    /**
     * Buat Snap token untuk plan tertentu.
     */
    public function createSnapToken(User $user, SubscriptionPlan $plan): array
    {
        $orderId = 'SUBS-' . $user->id . '-' . $plan->id . '-' . time();

        // Simpan payment pending dulu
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
                'phone'      => $user->whatsapp_number,
            ],
            'item_details' => [
                [
                    'id'       => 'PLAN-' . $plan->id,
                    'price'    => $plan->price,
                    'quantity' => 1,
                    'name'     => 'Subscription Widyabook ' . $plan->name,
                ],
            ],
        ];

        $snapToken = \Midtrans\Snap::getSnapToken($params);

        return [
            'snap_token' => $snapToken,
            'order_id'   => $orderId,
            'payment_id' => $payment->id,
        ];
    }

    /**
     * Verifikasi signature webhook Midtrans.
     * WAJIB — mencegah request palsu.
     */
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

    public function findPaymentByOrderId(string $orderId): ?Payment
    {
        return Payment::with('plan')->where('midtrans_order_id', $orderId)->first();
    }

    public function isSuccessStatus(string $transactionStatus, string $fraudStatus): bool
    {
        if ($transactionStatus === 'capture' && $fraudStatus === 'accept') return true;
        if ($transactionStatus === 'settlement') return true;
        return false;
    }
}
