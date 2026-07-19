<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\PointTransaction;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class SubscriptionService
{
    /**
     * Aktifkan atau extend subscription setelah Midtrans confirm.
     * Idempotent — aman dipanggil lebih dari sekali untuk order yang sama.
     */
    public function activateFromMidtrans(Payment $payment): Subscription
    {
        // Idempotency check
        if ($payment->isPaid() && $payment->subscription_id) {
            return $payment->subscription;
        }

        return DB::transaction(function () use ($payment) {
            $plan         = $payment->plan;
            $user         = $payment->user ?? \App\Models\User::find($payment->user_id);
            $subscription = $this->resolveSubscription($user, $plan);

            $payment->update([
                'subscription_id' => $subscription->id,
                'status'          => 'paid',
                'paid_at'         => now(),
            ]);

            return $subscription;
        });
    }

    /**
     * Bayar subscription dengan poin.
     * Atomic — debit poin dan buat/extend subscription dalam satu transaction.
     */
    public function activateWithPoints(User $user, SubscriptionPlan $plan): Subscription
    {
        return DB::transaction(function () use ($user, $plan) {
            // Lock wallet untuk cegah race condition
            $wallet = $user->pointWallet()->lockForUpdate()->first();

            if (! $wallet || ! $wallet->hasSufficientBalance($plan->points_price)) {
                $balance = $wallet?->balance ?? 0;
                throw new \Exception(
                    "Saldo poin tidak mencukupi. Dibutuhkan {$plan->points_price} poin, " .
                        "saldo kamu {$balance} poin."
                );
            }

            // Buat atau extend subscription
            $subscription = $this->resolveSubscription($user, $plan);

            // Debit poin dari wallet
            $wallet->decrement('balance', $plan->points_price);

            // Catat di ledger poin
            PointTransaction::create([
                'wallet_id'       => $wallet->id,
                'subscription_id' => $subscription->id,
                'donation_id'     => null,
                'type'            => 'debit',
                'amount'          => $plan->points_price,
                'description'     => "Pembayaran subscription {$plan->name}",
            ]);

            // Catat payment
            Payment::create([
                'user_id'         => $user->id,
                'subscription_id' => $subscription->id,
                'plan_id'         => $plan->id,
                'payment_method'  => 'points',
                'amount'          => $plan->price,
                'status'          => 'paid',
                'paid_at'         => now(),
            ]);

            return $subscription;
        });
    }

    /**
     * Core logic: extend jika sudah aktif, buat baru jika belum.
     *
     * Skenario 1 — tidak ada subscription aktif:
     *   → Buat subscription baru, starts_at = now, expires_at = now + durasi
     *
     * Skenario 2 — sudah punya subscription aktif:
     *   → Tambahkan durasi ke expires_at yang sudah ada
     *   → Update plan_id ke plan baru (mengikuti plan terakhir dibeli)
     *   → TIDAK buat subscription baru
     *
     * Contoh:
     *   expires_at aktif = 31 Agustus
     *   Beli plan 30 hari
     *   → expires_at menjadi 30 September
     */
    private function resolveSubscription(User $user, SubscriptionPlan $plan): Subscription
    {
        $existing = $user->subscriptions()
            ->where('status', 'active')
            ->where('expires_at', '>', now())
            ->latest()
            ->first();

        if ($existing) {
            $updateData = [
                'expires_at' => $existing->expires_at->addDays($plan->duration_days),
            ];

            // Upgrade plan jika plan baru lebih mahal dari plan aktif
            if ($plan->price > $existing->plan->price) {
                $updateData['plan_id'] = $plan->id;
            }

            $existing->update($updateData);

            return $existing->fresh();
        }

        // Belum ada subscription aktif — buat baru
        return Subscription::create([
            'user_id'    => $user->id,
            'plan_id'    => $plan->id,
            'status'     => 'active',
            'starts_at'  => now(),
            'expires_at' => now()->addDays($plan->duration_days),
        ]);
    }

    /**
     * Expire semua subscription yang sudah lewat tanggal.
     * Dipanggil scheduler tiap 5 menit.
     */
    public function expireOverdue(): int
    {
        return Subscription::where('status', 'active')
            ->where('expires_at', '<', now())
            ->update(['status' => 'expired']);
    }

    /**
     * Cek apakah user punya subscription aktif.
     */
    public function hasActive(User $user): bool
    {
        return $user->subscriptions()
            ->where('status', 'active')
            ->where('expires_at', '>', now())
            ->exists();
    }
}
