<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('detail_transaksis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaksi_id')->constrained();
            $table->foreignId('produk_id')->constrained();
            $table->integer('jumlah');
            $table->decimal('harga', 10, 2);
            $table->decimal('subtotal', 10, 2);
            $table->enum('status_pengiriman', ['menunggu', 'diproses', 'dikirim', 'selesai'])->default('menunggu');
            $table->timestamps();

            $table->index('transaksi_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('detail_transaksis');
    }
};