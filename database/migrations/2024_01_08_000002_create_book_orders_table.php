<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('book_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('ebook_id')->constrained()->restrictOnDelete();

            // Data penerima
            $table->string('recipient_name');
            $table->string('recipient_phone', 20);
            $table->text('address');
            $table->string('city', 100);
            $table->string('province', 100);
            $table->string('postal_code', 10);

            // Harga
            $table->unsignedBigInteger('book_price'); // harga saat order (snapshot)
            $table->unsignedBigInteger('total_price'); // = book_price (sudah include ongkir)

            // Midtrans
            $table->string('midtrans_order_id')->unique();
            $table->string('midtrans_transaction_id')->nullable();
            $table->enum('payment_status', ['pending', 'paid', 'failed', 'cancelled'])
                ->default('pending');
            $table->timestamp('paid_at')->nullable();

            // Status pengiriman (hanya relevan jika payment_status = paid)
            $table->enum('shipping_status', ['pending', 'shipped', 'completed', 'cancelled'])
                ->default('pending');
            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();

            $table->text('notes')->nullable(); // catatan admin

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('book_orders');
    }
};
