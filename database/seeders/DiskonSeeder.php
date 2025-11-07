<?php

namespace Database\Seeders;

use App\Models\Diskon;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class DiskonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Diskon untuk SEMUA (member dapat lebih besar)
        Diskon::create([
            'nama' => 'Member Special 10%',
            'tipe' => 'persentase',
            'nilai' => 5, // 5% untuk non-member
            'nilai_member' => 10, // 10% untuk member
            'minimal_pembelian' => 100000,
            'tanggal_mulai' => now()->subDays(5),
            'tanggal_berakhir' => now()->addDays(30),
            'is_active' => true,
            'member_only' => false, // Semua bisa pakai
        ]);

        // Diskon fixed amount untuk SEMUA
        Diskon::create([
            'nama' => 'Cashback Akhir Tahun',
            'tipe' => 'fixed',
            'nilai' => 15000, // Rp 15.000 untuk non-member
            'nilai_member' => 25000, // Rp 25.000 untuk member
            'minimal_pembelian' => 200000,
            'tanggal_mulai' => now()->subDays(10),
            'tanggal_berakhir' => now()->addDays(15),
            'is_active' => true,
            'member_only' => false,
        ]);

        // Diskon KHUSUS MEMBER ONLY 👑
        Diskon::create([
            'nama' => 'Super Member 20%',
            'tipe' => 'persentase',
            'nilai' => 0, // Tidak ada diskon untuk non-member
            'nilai_member' => 20, // 20% untuk member
            'minimal_pembelian' => 500000,
            'tanggal_mulai' => now(),
            'tanggal_berakhir' => now()->addDays(60),
            'is_active' => true,
            'member_only' => true, // 👑 MEMBER ONLY
        ]);

        // Diskon KHUSUS MEMBER ONLY dengan fixed amount
        Diskon::create([
            'nama' => 'Member Cashback 50K',
            'tipe' => 'fixed',
            'nilai' => 0,
            'nilai_member' => 50000,
            'minimal_pembelian' => 1000000,
            'tanggal_mulai' => now()->subDays(3),
            'tanggal_berakhir' => now()->addDays(45),
            'is_active' => true,
            'member_only' => true, // 👑 MEMBER ONLY
        ]);

        // Diskon tanpa minimal pembelian untuk SEMUA
        Diskon::create([
            'nama' => 'Welcome Discount',
            'tipe' => 'persentase',
            'nilai' => 3, // 3% untuk semua
            'nilai_member' => 3, // 3% untuk semua
            'minimal_pembelian' => 0,
            'tanggal_mulai' => now()->subDays(2),
            'tanggal_berakhir' => now()->addDays(90),
            'is_active' => true,
            'member_only' => false,
        ]);

        // Diskon yang sudah expired
        Diskon::create([
            'nama' => 'Flash Sale Expired',
            'tipe' => 'fixed',
            'nilai' => 50000,
            'nilai_member' => 75000,
            'minimal_pembelian' => 300000,
            'tanggal_mulai' => now()->subDays(30),
            'tanggal_berakhir' => now()->subDays(1),
            'is_active' => false,
            'member_only' => false,
        ]);

        // Diskon INACTIVE tapi MEMBER ONLY
        Diskon::create([
            'nama' => 'Member VIP 30% (Inactive)',
            'tipe' => 'persentase',
            'nilai' => 0,
            'nilai_member' => 30,
            'minimal_pembelian' => 750000,
            'tanggal_mulai' => now()->addDays(7),
            'tanggal_berakhir' => now()->addDays(37),
            'is_active' => false, // Belum aktif
            'member_only' => true,
        ]);
    }
}