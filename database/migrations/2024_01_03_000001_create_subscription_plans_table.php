<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscription_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');                        // "7 Hari", "30 Hari", "180 Hari"
            $table->unsignedInteger('duration_days');      // 7, 30, 180
            $table->unsignedBigInteger('price');           // dalam rupiah, misal 30000
            $table->unsignedInteger('points_price');       // dalam poin, misal 30
            $table->boolean('is_active')->default(true);   // admin bisa nonaktifkan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscription_plans');
    }
};
