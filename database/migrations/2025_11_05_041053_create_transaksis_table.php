<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->foreignId('diskon_id')->nullable()->constrained();
            $table->string('nomor_invoice')->unique();
            $table->decimal('total_amount', 12, 2);
            $table->decimal('jumlah_diskon', 10, 2)->default(0);
            $table->decimal('total_akhir', 12, 2);
            $table->enum('status', ['pending', 'dibayar', 'dibatalkan'])->default('pending');
            $table->text('alamat_pengiriman');
            $table->decimal('ongkos_kirim', 10, 2)->default(0);
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('transaksis');
    }
};