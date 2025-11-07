<?php

namespace Database\Seeders;

use App\Models\Produk;
use App\Models\User;
use App\Models\Kategori;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $penjual1 = User::where('email', 'budi@tokoku.com')->first();
        $penjual2 = User::where('email', 'sari@tokoku.com')->first();

        // Ambil kategori
        $elektronik = Kategori::where('slug', 'elektronik')->first();
        $fashion = Kategori::where('slug', 'fashion-pakaian')->first();
        $jamTangan = Kategori::where('slug', 'jam-tangan')->first();
        $tasRansel = Kategori::where('slug', 'tas-ransel')->first();
        $audio = Kategori::where('slug', 'audio')->first();

        // Produk dari penjual 1 (Budi Santoso)
        Produk::create([
            'penjual_id' => $penjual1->id,
            'kategori_id' => $elektronik->id,
            'nama' => 'Laptop ASUS VivoBook 15',
            'deskripsi' => 'Laptop ASUS VivoBook 15 dengan processor Intel Core i5, RAM 8GB, SSD 512GB. Cocok untuk kerja dan kuliah.',
            'harga' => 8999000,
            'stok' => 15,
            'gambar' => 'laptop-asus.jpg',
            'is_active' => true,
        ]);

        Produk::create([
            'penjual_id' => $penjual1->id,
            'kategori_id' => $elektronik->id,
            'nama' => 'Smartphone Samsung Galaxy A54',
            'deskripsi' => 'Smartphone Samsung Galaxy A54 dengan kamera 64MP, baterai 5000mAh, dan layar Super AMOLED 6.4 inci.',
            'harga' => 4299000,
            'stok' => 25,
            'gambar' => 'samsung-a54.jpg',
            'is_active' => true,
        ]);

        Produk::create([
            'penjual_id' => $penjual1->id,
            'kategori_id' => $audio->id,
            'nama' => 'Headphone Sony WH-1000XM4',
            'deskripsi' => 'Headphone wireless dengan noise cancellation terbaik di kelasnya. Baterai tahan hingga 30 jam.',
            'harga' => 3499000,
            'stok' => 8,
            'gambar' => 'sony-headphone.jpg',
            'is_active' => true,
        ]);

        // Produk dari penjual 2 (Sari Indah)
        Produk::create([
            'penjual_id' => $penjual2->id,
            'kategori_id' => $fashion->id,
            'nama' => 'Sepatu Running Nike Air Max',
            'deskripsi' => 'Sepatu running dengan teknologi Air Max untuk kenyamanan maksimal saat berlari.',
            'harga' => 1299000,
            'stok' => 30,
            'gambar' => 'nike-airmax.jpg',
            'is_active' => true,
        ]);

        Produk::create([
            'penjual_id' => $penjual2->id,
            'kategori_id' => $tasRansel->id,
            'nama' => 'Tas Ransel Jansport SuperBreak',
            'deskripsi' => 'Tas ransel Jansport dengan desain klasik, tahan lama, dan banyak kompartemen.',
            'harga' => 499000,
            'stok' => 40,
            'gambar' => 'jansport-tas.jpg',
            'is_active' => true,
        ]);

        Produk::create([
            'penjual_id' => $penjual2->id,
            'kategori_id' => $fashion->id,
            'nama' => 'Kemeja Flanel Pria',
            'deskripsi' => 'Kemeja flanel pria dengan bahan katun berkualitas tinggi. Tersedia berbagai warna.',
            'harga' => 249000,
            'stok' => 50,
            'gambar' => 'kemeja-flanel.jpg',
            'is_active' => true,
        ]);

        // Produk tambahan
        Produk::create([
            'penjual_id' => $penjual1->id,
            'kategori_id' => $elektronik->id,
            'nama' => 'Tablet iPad Air 5th Gen',
            'deskripsi' => 'iPad Air generasi ke-5 dengan chip M1, layar Liquid Retina 10.9 inci, dan support Apple Pencil 2.',
            'harga' => 10999000,
            'stok' => 12,
            'gambar' => 'ipad-air.jpg',
            'is_active' => true,
        ]);

        Produk::create([
            'penjual_id' => $penjual2->id,
            'kategori_id' => $jamTangan->id,
            'nama' => 'Jam Tangan Casio G-Shock',
            'deskripsi' => 'Jam tangan G-Shock dengan fitur shock resistant, water resistant 200m, dan stopwatch.',
            'harga' => 899000,
            'stok' => 20,
            'gambar' => 'gshock-watch.jpg',
            'is_active' => true,
        ]);

        // Produk non-aktif
        Produk::create([
            'penjual_id' => $penjual1->id,
            'kategori_id' => $elektronik->id,
            'nama' => 'Smartwatch Xiaomi Mi Band 6',
            'deskripsi' => 'Smartwatch dengan monitoring kesehatan lengkap dan baterai tahan lama.',
            'harga' => 599000,
            'stok' => 0,
            'gambar' => 'mi-band.jpg',
            'is_active' => false,
        ]);
    }
}