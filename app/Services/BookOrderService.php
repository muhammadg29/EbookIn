<?php

namespace App\Services;

use App\Mail\NewBookOrderAdminMail;
use App\Models\BookOrder;
use App\Models\Ebook;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class BookOrderService
{
    public function __construct(
        private readonly MidtransService     $midtransService,
        private readonly NotificationService $notificationService,
    ) {}

    /**
     * Buat order baru dan Midtrans snap token.
     * Stok langsung dikurangi saat order dibuat (reservasi).
     */
    public function createOrder(User $user, Ebook $ebook, array $data): array
    {
        return DB::transaction(function () use ($user, $ebook, $data) {

            // Cek stok
            if (! $ebook->isInStock()) {
                throw new \Exception('Stok buku habis.');
            }

            $orderId = 'ORDER-' . $user->id . '-' . $ebook->id . '-' . time();

            $order = BookOrder::create([
                'user_id'        => $user->id,
                'ebook_id'       => $ebook->id,
                'recipient_name' => $data['recipient_name'],
                'recipient_phone' => $data['recipient_phone'],
                'address'        => $data['address'],
                'city'           => $data['city'],
                'province'       => $data['province'],
                'postal_code'    => $data['postal_code'],
                'book_price'     => $ebook->physical_price,
                'total_price'    => $ebook->physical_price, // sudah include ongkir
                'midtrans_order_id' => $orderId,
                'payment_status' => 'pending',
                'shipping_status' => 'pending',
            ]);

            // Reservasi stok
            $ebook->decrement('physical_stock');

            // Buat Midtrans snap token
            $snapToken = $this->midtransService->createBookOrderSnapToken($user, $order, $ebook);

            return [
                'order'      => $order,
                'snap_token' => $snapToken,
            ];
        });
    }

    /**
     * Konfirmasi order setelah webhook Midtrans sukses.
     * Kirim notifikasi ke admin (email + in-app) dan user (in-app).
     */
    public function confirmPayment(BookOrder $order, string $transactionId): BookOrder
    {
        if ($order->isPaid()) return $order;

        DB::transaction(function () use ($order, $transactionId) {
            $order->update([
                'payment_status'          => 'paid',
                'midtrans_transaction_id' => $transactionId,
                'paid_at'                 => now(),
            ]);

            $order->load(['user', 'ebook']);

            // Notifikasi in-app ke user — order dikonfirmasi
            $this->notificationService->bookOrderConfirmed($order);

            // Email ke admin
            $adminEmail = config('mail.admin_email');
            if ($adminEmail) {
                Mail::to($adminEmail)->queue(new NewBookOrderAdminMail($order));
            }

            // Notifikasi in-app ke admin
            $this->notificationService->bookOrderAdminAlert($order);
        });

        return $order->fresh();
    }

    /**
     * Admin update status → Dikirim.
     * Kirim notifikasi in-app ke user.
     */
    public function markAsShipped(BookOrder $order): BookOrder
    {
        if (! $order->isPaid()) {
            throw new \Exception('Order belum dibayar.');
        }

        $order->update([
            'shipping_status' => 'shipped',
            'shipped_at'      => now(),
        ]);

        $order->load(['user', 'ebook']);

        // Notifikasi in-app ke user
        $this->notificationService->bookOrderShipped($order);

        return $order->fresh();
    }

    /**
     * Admin update status → Selesai.
     * Kirim notifikasi in-app ke user.
     */
    public function markAsCompleted(BookOrder $order): BookOrder
    {
        $order->update([
            'shipping_status' => 'completed',
            'completed_at'    => now(),
        ]);

        $order->load(['user', 'ebook']);

        // Notifikasi in-app ke user
        $this->notificationService->bookOrderCompleted($order);

        return $order->fresh();
    }

    /**
     * Admin batalkan order.
     * Kembalikan stok jika belum dikirim.
     */
    public function cancelOrder(BookOrder $order, string $notes = ''): BookOrder
    {
        DB::transaction(function () use ($order, $notes) {

            // Kembalikan stok jika belum shipped
            if (! in_array($order->shipping_status, ['shipped', 'completed'])) {
                $order->ebook->increment('physical_stock');
            }

            $order->update([
                'shipping_status' => 'cancelled',
                'cancelled_at'    => now(),
                'notes'           => $notes ?: $order->notes,
            ]);
        });

        return $order->fresh();
    }

    /**
     * Batalkan order yang gagal bayar (dipanggil dari webhook).
     * Kembalikan stok.
     */
    public function cancelFailedOrder(BookOrder $order): void
    {
        if ($order->payment_status === 'paid') return;

        DB::transaction(function () use ($order) {
            $order->ebook->increment('physical_stock');
            $order->update([
                'payment_status'  => 'failed',
                'shipping_status' => 'cancelled',
                'cancelled_at'    => now(),
            ]);
        });
    }

    /**
     * Hapus order yang gagal bayar dari database.
     * Kembalikan stok dan hapus record sepenuhnya.
     */
    public function deleteFailedOrder(BookOrder $order): void
    {
        if ($order->payment_status === 'paid') return;

        DB::transaction(function () use ($order) {
            // Kembalikan stok
            $order->ebook->increment('physical_stock');
            // Hapus order sepenuhnya — tidak masuk riwayat
            $order->delete();
        });
    }
}
