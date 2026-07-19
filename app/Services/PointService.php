<?php

namespace App\Services;

use App\Models\PointTransaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PointService
{
    /**
     * Tambah poin ke wallet user.
     * Dipanggil saat: donasi diapprove, atau admin assign manual.
     */
    public function credit(
        User    $user,
        int     $amount,
        string  $description,
        ?int    $donationId = null,
        ?int    $subscriptionId = null,
    ): PointTransaction {
        return DB::transaction(function () use ($user, $amount, $description, $donationId, $subscriptionId) {
            $wallet = $user->pointWallet()->lockForUpdate()->firstOrFail();

            $wallet->increment('balance', $amount);

            return PointTransaction::create([
                'wallet_id'       => $wallet->id,
                'donation_id'     => $donationId,
                'subscription_id' => $subscriptionId,
                'type'            => 'credit',
                'amount'          => $amount,
                'description'     => $description,
            ]);
        });
    }

    /**
     * Kurangi poin dari wallet user.
     * Dipanggil saat: bayar subscription dengan poin.
     */
    public function debit(
        User    $user,
        int     $amount,
        string  $description,
        ?int    $subscriptionId = null,
    ): PointTransaction {
        return DB::transaction(function () use ($user, $amount, $description, $subscriptionId) {
            $wallet = $user->pointWallet()->lockForUpdate()->firstOrFail();

            if (! $wallet->hasSufficientBalance($amount)) {
                throw new \Exception("Saldo poin tidak mencukupi.");
            }

            $wallet->decrement('balance', $amount);

            return PointTransaction::create([
                'wallet_id'       => $wallet->id,
                'donation_id'     => null,
                'subscription_id' => $subscriptionId,
                'type'            => 'debit',
                'amount'          => $amount,
                'description'     => $description,
            ]);
        });
    }

    /**
     * Ambil riwayat transaksi poin user.
     */
    public function getHistory(User $user, int $perPage = 15)
    {
        return PointTransaction::where('wallet_id', $user->pointWallet->id)
            ->with(['donation', 'subscription.plan'])
            ->latest()
            ->paginate($perPage);
    }
}
