<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategoris = [
            [
                'nama' => 'Elektronik',
                'deskripsi' => 'Kategori untuk produk elektronik seperti laptop, smartphone, dll',
                'slug' => Str::slug('Elektronik'),
                'is_active' => true,
            ],
            [
                'nama' => 'Fashion & Pakaian',
                'deskripsi' => 'Kategori untuk pakaian, sepatu, dan aksesori fashion',
                'slug' => Str::slug('Fashion & Pakaian'),
                'is_active' => true,
            ],
            [
                'nama' => 'Jam Tangan',
                'deskripsi' => 'Kategori untuk jam tangan dan aksesori jam',
                'slug' => Str::slug('Jam Tangan'),
                'is_active' => true,
            ],
            [
                'nama' => 'Tas & Ransel',
                'deskripsi' => 'Kategori untuk tas, ransel, dan tas travel',
                'slug' => Str::slug('Tas & Ransel'),
                'is_active' => true,
            ],
            [
                'nama' => 'Audio',
                'deskripsi' => 'Kategori untuk headphone, speaker, dan perangkat audio lainnya',
                'slug' => Str::slug('Audio'),
                'is_active' => true,
            ],
        ];

        foreach ($kategoris as $kategori) {
            Kategori::create($kategori);
        }
    }
}
