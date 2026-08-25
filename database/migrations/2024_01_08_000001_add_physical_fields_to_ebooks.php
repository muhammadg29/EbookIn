<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ebooks', function (Blueprint $table) {
            $table->enum('availability', ['digital_only', 'physical_only', 'both'])
                ->default('digital_only')
                ->after('description');
            $table->unsignedBigInteger('physical_price')->nullable()->after('availability');
            $table->unsignedInteger('physical_stock')->default(0)->after('physical_price');
            $table->unsignedInteger('physical_weight')->default(300)->after('physical_stock');
            $table->string('isbn', 20)->nullable()->after('physical_weight');
        });
    }

    public function down(): void
    {
        Schema::table('ebooks', function (Blueprint $table) {
            $table->dropColumn([
                'availability',
                'physical_price',
                'physical_stock',
                'physical_weight',
                'isbn',
            ]);
        });
    }
};
