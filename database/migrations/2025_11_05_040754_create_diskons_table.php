<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('diskons', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->enum('tipe', ['persentase', 'fixed']);
            $table->decimal('nilai', 8, 2); // Diskon untuk non-member
            $table->decimal('nilai_member', 8, 2); // Diskon tambahan untuk member
            $table->decimal('minimal_pembelian', 12, 2)->default(0);
            $table->dateTime('tanggal_mulai');
            $table->dateTime('tanggal_berakhir');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('diskons');
    }
};