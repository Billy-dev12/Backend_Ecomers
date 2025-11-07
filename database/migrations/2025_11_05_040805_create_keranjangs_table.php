<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('keranjangs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->foreignId('produk_id')->constrained();
            $table->integer('jumlah');
            $table->timestamps();

            $table->unique(['user_id', 'produk_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('keranjangs');
    }
};