<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            // Harga asli sebelum potongan poin
            $table->unsignedBigInteger('original_amount')->nullable()->after('amount');
            // Poin yang dipakai untuk potongan
            $table->unsignedInteger('points_used')->default(0)->after('original_amount');
            // Total potongan dalam rupiah
            $table->unsignedBigInteger('discount_amount')->default(0)->after('points_used');
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['original_amount', 'points_used', 'discount_amount']);
        });
    }
};
