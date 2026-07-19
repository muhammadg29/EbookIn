<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('type'); // donation_approved, donation_rejected
            $table->string('title');
            $table->text('message');
            $table->json('data')->nullable(); // donation_id, points_awarded, dll
            $table->timestamp('read_at')->nullable(); // null = belum dibaca
            $table->timestamps();

            $table->index(['user_id', 'read_at']); // optimasi query unread
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
