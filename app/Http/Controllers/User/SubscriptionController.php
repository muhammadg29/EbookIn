<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionPlan;
use App\Services\MidtransService;
use App\Services\SubscriptionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SubscriptionController extends Controller
{
    public function __construct(
        private readonly SubscriptionService $subscriptionService,
        private readonly MidtransService $midtransService,
    ) {}

    public function index(): View
    {
        $user  = auth()->user();
        $plans = SubscriptionPlan::active()->orderBy('duration_days')->get();

        $activeSubscription = $user->subscriptions()
            ->with('plan')
            ->where('status', 'active')
            ->where('expires_at', '>', now())
            ->latest()
            ->first();

        $pointBalance = $user->pointWallet?->balance ?? 0;

        return view('user.subscription.index', compact(
            'plans',
            'activeSubscription',
            'pointBalance',
        ));
    }

    /**
     * Buat Snap token — dipanggil via AJAX dengan plan_id.
     */
    public function payWithMidtrans(Request $request): JsonResponse
    {
        $request->validate([
            'plan_id' => ['required', 'exists:subscription_plans,id'],
        ]);

        $plan = SubscriptionPlan::where('id', $request->plan_id)
            ->where('is_active', true)
            ->firstOrFail();

        try {
            $result = $this->midtransService->createSnapToken(auth()->user(), $plan);

            return response()->json([
                'status'     => 'ok',
                'snap_token' => $result['snap_token'],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal membuat transaksi: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Bayar dengan poin — POST dengan plan_id.
     */
    public function payWithPoints(Request $request): RedirectResponse
    {
        $request->validate([
            'plan_id' => ['required', 'exists:subscription_plans,id'],
        ]);

        $plan = SubscriptionPlan::where('id', $request->plan_id)
            ->where('is_active', true)
            ->firstOrFail();

        try {
            $this->subscriptionService->activateWithPoints(auth()->user(), $plan);

            return redirect()->route('user.subscribe')
                ->with('success', "Subscription {$plan->name} berhasil diaktifkan!");
        } catch (\Exception $e) {
            return redirect()->route('user.subscribe')
                ->with('error', $e->getMessage());
        }
    }
}
