<?php

namespace App\Mail;

use App\Models\BookOrder;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewBookOrderAdminMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly BookOrder $order,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[MilariBuku] Pesanan Buku Fisik Baru — Order #' . $this->order->id,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'Mail.new-book-order-admin',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
