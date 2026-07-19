<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Services\MidtransService;
use App\Services\SubscriptionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    public function __construct(
        private readonly MidtransService $midtransService,
        private readonly SubscriptionService $subscriptionService,
    ) {}

    public function handle(Request $request): JsonResponse
    {
        $payload = $request->all();

        Log::info('Midtrans webhook received', ['order_id' => $payload['order_id'] ?? null]);

        // 1. Verifikasi signature
        if (! $this->midtransService->verifySignature($payload)) {
            Log::warning('Midtrans webhook signature invalid');
            return response()->json(['status' => 'invalid signature'], 403);
        }

        // 2. Cari payment
        $payment = $this->midtransService->findPaymentByOrderId($payload['order_id'] ?? '');

        if (! $payment) {
            Log::warning('Midtrans webhook: payment not found', ['order_id' => $payload['order_id'] ?? null]);
            return response()->json(['status' => 'payment not found'], 404);
        }

        $transactionStatus = $payload['transaction_status'] ?? '';
        $fraudStatus       = $payload['fraud_status'] ?? 'accept';

        // 3. Proses berdasarkan status
        if ($this->midtransService->isSuccessStatus($transactionStatus, $fraudStatus)) {
            $payment->update([
                'midtrans_transaction_id' => $payload['transaction_id'] ?? null,
            ]);

            $this->subscriptionService->activateFromMidtrans($payment);

            Log::info('Subscription activated', [
                'user_id'  => $payment->user_id,
                'plan'     => $payment->plan->name,
                'order_id' => $payment->midtrans_order_id,
            ]);

        } elseif (in_array($transactionStatus, ['cancel', 'deny', 'expire'])) {
            $payment->update(['status' => 'failed']);

            Log::info('Payment failed', [
                'order_id' => $payment->midtrans_order_id,
                'status'   => $transactionStatus,
            ]);
        }

        return response()->json(['status' => 'ok']);
    }
}
