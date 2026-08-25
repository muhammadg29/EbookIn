<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Services\BookOrderService;
use App\Services\MidtransService;
use App\Services\SubscriptionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    public function __construct(
        private readonly MidtransService     $midtransService,
        private readonly SubscriptionService $subscriptionService,
        private readonly BookOrderService    $bookOrderService,
    ) {}

    public function handle(Request $request): JsonResponse
    {
        $payload = $request->all();

        Log::info('Midtrans webhook received', [
            'order_id' => $payload['order_id'] ?? null,
            'status'   => $payload['transaction_status'] ?? null,
        ]);

        // Verifikasi signature Midtrans
        if (! $this->midtransService->verifySignature($payload)) {
            Log::warning('Midtrans webhook: invalid signature', [
                'order_id' => $payload['order_id'] ?? null,
            ]);
            return response()->json(['status' => 'invalid signature'], 403);
        }

        $orderId           = $payload['order_id'] ?? '';
        $transactionStatus = $payload['transaction_status'] ?? '';
        $fraudStatus       = $payload['fraud_status'] ?? 'accept';
        $transactionId     = $payload['transaction_id'] ?? null;

        // Route ke handler yang tepat berdasarkan prefix
        return match ($this->midtransService->getOrderType($orderId)) {
            'subscription' => $this->handleSubscription($orderId, $transactionStatus, $fraudStatus, $transactionId),
            'book_order'   => $this->handleBookOrder($orderId, $transactionStatus, $fraudStatus, $transactionId),
            default        => response()->json(['status' => 'unknown order type'], 400),
        };
    }

    private function handleSubscription(
        string $orderId,
        string $transactionStatus,
        string $fraudStatus,
        ?string $transactionId,
    ): JsonResponse {
        $payment = $this->midtransService->findPaymentByOrderId($orderId);

        if (! $payment) {
            Log::warning('Webhook: subscription payment not found', ['order_id' => $orderId]);
            return response()->json(['status' => 'not found'], 404);
        }

        if ($this->midtransService->isSuccessStatus($transactionStatus, $fraudStatus)) {
            $payment->update(['midtrans_transaction_id' => $transactionId]);
            $this->subscriptionService->activateFromMidtrans($payment);
            Log::info('Subscription activated', ['order_id' => $orderId]);
        } elseif (in_array($transactionStatus, ['cancel', 'deny', 'expire'])) {
            $payment->update(['status' => 'failed']);
            Log::info('Subscription payment failed', ['order_id' => $orderId]);
        }

        return response()->json(['status' => 'ok']);
    }

    private function handleBookOrder(
        string $orderId,
        string $transactionStatus,
        string $fraudStatus,
        ?string $transactionId,
    ): JsonResponse {
        $order = $this->midtransService->findBookOrderByOrderId($orderId);

        if (! $order) {
            Log::warning('Webhook: book order not found', ['order_id' => $orderId]);
            return response()->json(['status' => 'not found'], 404);
        }

        if ($this->midtransService->isSuccessStatus($transactionStatus, $fraudStatus)) {
            $this->bookOrderService->confirmPayment($order, $transactionId ?? '');
            Log::info('Book order confirmed', ['order_id' => $orderId]);
        } elseif (in_array($transactionStatus, ['cancel', 'deny', 'expire'])) {
            $this->bookOrderService->deleteFailedOrder($order);
            Log::info('Book order deleted (payment failed)', ['order_id' => $orderId]);
        }

        return response()->json(['status' => 'ok']);
    }
}
