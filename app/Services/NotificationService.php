<?php

namespace App\Services;

use App\Models\Donation;
use App\Models\Notification;
use App\Models\User;

class NotificationService
{
    /**
     * Kirim notif ke user saat donasi diapprove.
     */
    public function donationApproved(Donation $donation): Notification
    {
        return Notification::create([
            'user_id' => $donation->user_id,
            'type'    => 'donation_approved',
            'title'   => 'Donasi Buku Disetujui! 🎉',
            'message' => "Donasi buku \"{$donation->book_title}\" kamu telah disetujui. "
                       . "Kamu mendapatkan {$donation->points_awarded} poin!",
            'data'    => [
                'donation_id'    => $donation->id,
                'book_title'     => $donation->book_title,
                'points_awarded' => $donation->points_awarded,
            ],
        ]);
    }

    /**
     * Kirim notif ke user saat donasi ditolak.
     */
    public function donationRejected(Donation $donation): Notification
    {
        return Notification::create([
            'user_id' => $donation->user_id,
            'type'    => 'donation_rejected',
            'title'   => 'Donasi Buku Ditolak',
            'message' => "Donasi buku \"{$donation->book_title}\" kamu tidak dapat disetujui. "
                       . "Alasan: {$donation->rejection_note}",
            'data'    => [
                'donation_id'    => $donation->id,
                'book_title'     => $donation->book_title,
                'rejection_note' => $donation->rejection_note,
            ],
        ]);
    }

    /**
     * Ambil jumlah notif belum dibaca untuk user.
     */
    public function unreadCount(User $user): int
    {
        return Notification::forUser($user->id)->unread()->count();
    }

    /**
     * Ambil semua notif user, terbaru duluan.
     */
    public function getForUser(User $user, int $limit = 10)
    {
        return Notification::forUser($user->id)
            ->latest()
            ->limit($limit)
            ->get();
    }

    /**
     * Tandai semua notif user sebagai sudah dibaca.
     */
    public function markAllRead(User $user): void
    {
        Notification::forUser($user->id)
            ->unread()
            ->update(['read_at' => now()]);
    }
}
