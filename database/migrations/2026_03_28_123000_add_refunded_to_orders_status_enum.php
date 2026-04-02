<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE `orders` MODIFY `status` ENUM('pending', 'completed', 'failed', 'cancelled', 'refunded') NOT NULL DEFAULT 'pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('orders')
            ->where('status', 'refunded')
            ->update(['status' => 'completed']);

        DB::statement("ALTER TABLE `orders` MODIFY `status` ENUM('pending', 'completed', 'failed', 'cancelled') NOT NULL DEFAULT 'pending'");
    }
};
