<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookOrder extends Model
{
    protected $fillable = [
        'user_id',
        'ebook_id',
        'recipient_name',
        'recipient_phone',
        'address',
        'city',
        'province',
        'postal_code',
        'book_price',
        'total_price',
        'midtrans_order_id',
        'midtrans_transaction_id',
        'payment_status',
        'paid_at',
        'shipping_status',
        'shipped_at',
        'completed_at',
        'cancelled_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'paid_at'       => 'datetime',
            'shipped_at'    => 'datetime',
            'completed_at'  => 'datetime',
            'cancelled_at'  => 'datetime',
        ];
    }

    // ─── Relationships ───────────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function ebook(): BelongsTo
    {
        return $this->belongsTo(Ebook::class);
    }

    // ─── Helpers ─────────────────────────────────────────────────

    public function isPaid(): bool
    {
        return $this->payment_status === 'paid';
    }

    public function formattedTotal(): string
    {
        return 'Rp ' . number_format($this->total_price, 0, ',', '.');
    }

    public function formattedBookPrice(): string
    {
        return 'Rp ' . number_format($this->book_price, 0, ',', '.');
    }

    public function paymentStatusLabel(): string
    {
        return match ($this->payment_status) {
            'pending'   => 'Menunggu Pembayaran',
            'paid'      => 'Lunas',
            'failed'    => 'Gagal',
            'cancelled' => 'Dibatalkan',
            default     => ucfirst($this->payment_status),
        };
    }

    public function shippingStatusLabel(): string
    {
        return match ($this->shipping_status) {
            'pending'   => 'Menunggu Diproses',
            'shipped'   => 'Dikirim',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            default     => ucfirst($this->shipping_status),
        };
    }

    public function whatsappLink(): string
    {
        $phone   = preg_replace('/\D/', '', $this->recipient_phone);
        $phone   = ltrim($phone, '0');
        $phone   = '62' . $phone;
        $message = urlencode(
            "Halo {$this->recipient_name}, pesanan buku \"{$this->ebook->title}\" dari MilariBuku sudah kami proses dan akan segera dikirimkan ke alamat Anda. Terima kasih!"
        );
        return "https://wa.me/{$phone}?text={$message}";
    }
}
