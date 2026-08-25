<?php

namespace App\Services;

use App\Models\BookOrder;
use App\Models\Donation;
use App\Models\Notification;
use App\Models\User;

class NotificationService
{
    // ─── Donation Notifications ───────────────────────────────────

    public function donationApproved(Donation $donation): Notification
    {
        return Notification::create([
            'user_id' => $donation->user_id,
            'type'    => 'donation_approved',
            'title'   => 'Donasi Disetujui!',
            'message' => "Donasi buku \"{$donation->book_title}\" kamu telah disetujui. " .
                "Kamu mendapatkan {$donation->points_awarded} poin.",
            'read_at' => null,
        ]);
    }

    public function donationRejected(Donation $donation): Notification
    {
        $reason = $donation->rejection_note
            ? " Alasan: {$donation->rejection_note}"
            : '';

        return Notification::create([
            'user_id' => $donation->user_id,
            'type'    => 'donation_rejected',
            'title'   => 'Donasi Ditolak',
            'message' => "Maaf, donasi buku \"{$donation->book_title}\" kamu tidak dapat diproses.{$reason}",
            'read_at' => null,
        ]);
    }

    // ─── Book Order Notifications (User) ─────────────────────────

    /**
     * Setelah payment sukses — notifikasi ke user bahwa order dikonfirmasi.
     */
    public function bookOrderConfirmed(BookOrder $order): Notification
    {
        return Notification::create([
            'user_id' => $order->user_id,
            'type'    => 'order_confirmed',
            'title'   => 'Pesanan Dikonfirmasi!',
            'message' => "Pembayaran untuk buku \"{$order->ebook->title}\" berhasil. " .
                "Pesanan kamu sedang diproses dan akan segera dikirimkan.",
            'read_at' => null,
        ]);
    }

    /**
     * Admin update status → Dikirim — notifikasi ke user.
     */
    public function bookOrderShipped(BookOrder $order): Notification
    {
        return Notification::create([
            'user_id' => $order->user_id,
            'type'    => 'order_shipped',
            'title'   => 'Pesanan Sedang Dikirim!',
            'message' => "Buku \"{$order->ebook->title}\" kamu sudah dikirimkan ke alamat " .
                "{$order->city}, {$order->province}. Silakan cek WhatsApp kamu untuk info lebih lanjut.",
            'read_at' => null,
        ]);
    }

    /**
     * Admin update status → Selesai — notifikasi ke user.
     */
    public function bookOrderCompleted(BookOrder $order): Notification
    {
        return Notification::create([
            'user_id' => $order->user_id,
            'type'    => 'order_completed',
            'title'   => 'Pesanan Selesai!',
            'message' => "Pesanan buku \"{$order->ebook->title}\" telah selesai. " .
                "Terima kasih sudah berbelanja di MilariBuku!",
            'read_at' => null,
        ]);
    }

    // ─── Book Order Notifications (Admin) ────────────────────────

    /**
     * Notifikasi in-app ke semua admin setelah ada order baru.
     */
    public function bookOrderAdminAlert(BookOrder $order): void
    {
        $admins = User::where('role', 'admin')->get();

        foreach ($admins as $admin) {
            Notification::create([
                'user_id' => $admin->id,
                'type'    => 'order_new',
                'title'   => 'Pesanan Buku Fisik Baru!',
                'message' => "{$order->user->name} memesan buku \"{$order->ebook->title}\" " .
                    "senilai {$order->formattedTotal()}. Hubungi via WhatsApp untuk pengiriman.",
                'read_at' => null,
            ]);
        }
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
