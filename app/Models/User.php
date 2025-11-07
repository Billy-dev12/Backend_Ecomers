<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nama',
        'email',
        'no_hp',
        'alamat',
        'peran',
        'is_member',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_member' => 'boolean',
        ];
    }

    // Relasi ke produk (jika user sebagai penjual)
    public function produk()
    {
        return $this->hasMany(Produk::class, 'penjual_id');
    }

    // Relasi ke keranjang
    public function keranjang()
    {
        return $this->hasMany(Keranjang::class);
    }

    // Relasi ke transaksi
    public function transaksis()
    {
        return $this->hasMany(Transaksi::class);
    }

    // Cek apakah user adalah admin
    public function isAdmin()
    {
        return $this->peran === 'admin';
    }

    // Cek apakah user adalah penjual
    public function isPenjual()
    {
        return $this->peran === 'penjual';
    }

    // Cek apakah user adalah pembeli
    public function isPembeli()
    {
        return $this->peran === 'pembeli';
    }
}