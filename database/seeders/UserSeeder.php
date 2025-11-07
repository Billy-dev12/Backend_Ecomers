<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin
        User::create([
            'nama' => 'Admin Toko',
            'email' => 'admin@tokoku.com',
            'email_verified_at' => now(),
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Admin No. 1, Jakarta',
            'peran' => 'admin',
            'is_member' => true,
            'password' => Hash::make('password123'),
        ]);

        // Penjual
        $penjual1 = User::create([
            'nama' => 'Budi Santoso',
            'email' => 'budi@tokoku.com',
            'email_verified_at' => now(),
            'no_hp' => '081234567891',
            'alamat' => 'Jl. Penjual No. 1, Bandung',
            'peran' => 'penjual',
            'is_member' => true,
            'password' => Hash::make('password123'),
        ]);

        $penjual2 = User::create([
            'nama' => 'Sari Indah',
            'email' => 'sari@tokoku.com',
            'email_verified_at' => now(),
            'no_hp' => '081234567892',
            'alamat' => 'Jl. Merdeka No. 45, Surabaya',
            'peran' => 'penjual',
            'is_member' => false,
            'password' => Hash::make('password123'),
        ]);

        // Pembeli (member)
        $pembeli1 = User::create([
            'nama' => 'Rina Wijaya',
            'email' => 'rina@tokoku.com',
            'email_verified_at' => now(),
            'no_hp' => '081234567893',
            'alamat' => 'Jl. Pembeli No. 1, Jakarta Selatan',
            'peran' => 'pembeli',
            'is_member' => true,
            'password' => Hash::make('password123'),
        ]);

        $pembeli2 = User::create([
            'nama' => 'Ahmad Fauzi',
            'email' => 'ahmad@tokoku.com',
            'email_verified_at' => now(),
            'no_hp' => '081234567894',
            'alamat' => 'Jl. Kenanga No. 12, Bogor',
            'peran' => 'pembeli',
            'is_member' => true,
            'password' => Hash::make('password123'),
        ]);

        // Pembeli (non-member)
        User::create([
            'nama' => 'Dewi Lestari',
            'email' => 'dewi@tokoku.com',
            'email_verified_at' => now(),
            'no_hp' => '081234567895',
            'alamat' => 'Jl. Mawar No. 8, Depok',
            'peran' => 'pembeli',
            'is_member' => false,
            'password' => Hash::make('password123'),
        ]);

        // User tambahan
    }
}