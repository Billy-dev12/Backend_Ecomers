<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('transaksis', function (Blueprint $table) {
            // Alter enum to add 'selesai' status
            DB::statement("ALTER TABLE transaksis MODIFY COLUMN status ENUM('pending', 'dibayar', 'selesai', 'dibatalkan') DEFAULT 'pending'");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transaksis', function (Blueprint $table) {
            // Revert back to original enum
            DB::statement("ALTER TABLE transaksis MODIFY COLUMN status ENUM('pending', 'dibayar', 'dibatalkan') DEFAULT 'pending'");
        });
    }
};
