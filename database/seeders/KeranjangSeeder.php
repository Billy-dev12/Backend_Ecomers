<?php

namespace Database\Seeders;

use App\Models\Keranjang;
use App\Models\User;
use App\Models\Produk;
use Illuminate\Database\Seeder;

class KeranjangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pembeli1 = User::where('email', 'rina@tokoku.com')->first();
        $pembeli2 = User::where('email', 'ahmad@tokoku.com')->first();

        $produk1 = Produk::where('nama', 'Laptop ASUS VivoBook 15')->first();
        $produk2 = Produk::where('nama', 'Smartphone Samsung Galaxy A54')->first();
        $produk3 = Produk::where('nama', 'Headphone Sony WH-1000XM4')->first();
        $produk4 = Produk::where('nama', 'Sepatu Running Nike Air Max')->first();
        $produk5 = Produk::where('nama', 'Tas Ransel Jansport SuperBreak')->first();

        // Keranjang untuk Rina (pembeli 1)
        Keranjang::create([
            'user_id' => $pembeli1->id,
            'produk_id' => $produk1->id,
            'jumlah' => 1,
        ]);

        Keranjang::create([
            'user_id' => $pembeli1->id,
            'produk_id' => $produk3->id,
            'jumlah' => 2,
        ]);

        Keranjang::create([
            'user_id' => $pembeli1->id,
            'produk_id' => $produk5->id,
            'jumlah' => 1,
        ]);

        // Keranjang untuk Ahmad (pembeli 2)
        Keranjang::create([
            'user_id' => $pembeli2->id,
            'produk_id' => $produk2->id,
            'jumlah' => 1,
        ]);

        Keranjang::create([
            'user_id' => $pembeli2->id,
            'produk_id' => $produk4->id,
            'jumlah' => 1,
        ]);

        Keranjang::create([
            'user_id' => $pembeli2->id,
            'produk_id' => $produk5->id,
            'jumlah' => 3, // Membeli 3 tas
        ]);
    }
}