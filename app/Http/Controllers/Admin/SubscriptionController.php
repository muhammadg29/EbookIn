<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SubscriptionController extends Controller
{
    public function index(Request $request): View
    {
        $plans = SubscriptionPlan::orderBy('duration_days')->get();

        $subscriptions = Subscription::with(['user', 'plan'])
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->plan_id, fn($q) => $q->where('plan_id', $request->plan_id))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.subscription.index', compact('subscriptions', 'plans'));
    }

    public function transactions(Request $request): View
    {
        $plans = SubscriptionPlan::orderBy('duration_days')->get();

        $payments = Payment::with(['user', 'plan'])
            ->when($request->payment_method, fn($q) => $q->where('payment_method', $request->payment_method))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->plan_id, fn($q) => $q->where('plan_id', $request->plan_id))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.subscription.transactions', compact('payments', 'plans'));
    }

    /**
     * Hapus data transaksi payment.
     */
    public function destroyTransaction(Payment $payment): RedirectResponse
    {
        $payment->delete();

        return redirect()->route('admin.subscriptions.transactions')
            ->with('success', 'Data transaksi berhasil dihapus.');
    }

    public function extend(Subscription $subscription): RedirectResponse
    {
        $subscription->update([
            'status'     => 'active',
            'expires_at' => now()->addDays($subscription->plan->duration_days),
        ]);

        return redirect()->route('admin.subscriptions.index')
            ->with('success', 'Subscription berhasil di-extend.');
    }

    public function revoke(Subscription $subscription): RedirectResponse
    {
        $subscription->update([
            'status'     => 'expired',
            'expires_at' => now(),
        ]);

        return redirect()->route('admin.subscriptions.index')
            ->with('success', 'Subscription berhasil dinonaktifkan.');
    }
}
