<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Keranjang extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'produk_id',
        'jumlah',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    // Relasi ke user (pembeli)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke produk
    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }

    // Hitung subtotal untuk item ini
    public function getSubtotalAttribute()
    {
        return $this->produk->harga * $this->jumlah;
    }

    // Format subtotal untuk display
    public function getSubtotalFormatAttribute()
    {
        return 'Rp ' . number_format($this->subtotal, 0, ',', '.');
    }

    // Cek apakah stok masih tersedia
    public function getStokTersediaAttribute()
    {
        return $this->produk->stok >= $this->jumlah;
    }

    // Cek apakah item bisa ditambah jumlahnya
    public function bisaDitambah($tambahan = 1)
    {
        return $this->produk->stok >= ($this->jumlah + $tambahan);
    }

    // Tambah jumlah item
    public function tambahJumlah($tambahan = 1)
    {
        if ($this->bisaDitambah($tambahan)) {
            $this->jumlah += $tambahan;
            $this->save();
            return true;
        }
        return false;
    }

    // Kurangi jumlah item
    public function kurangiJumlah($pengurangan = 1)
    {
        if ($this->jumlah > $pengurangan) {
            $this->jumlah -= $pengurangan;
            $this->save();
            return true;
        } else {
            // Jika jumlah menjadi 0 atau kurang, hapus item
            $this->delete();
            return true;
        }
    }

    // Update jumlah item
    public function updateJumlah($jumlahBaru)
    {
        if ($jumlahBaru <= 0) {
            $this->delete();
            return true;
        }

        if ($this->produk->stok >= $jumlahBaru) {
            $this->jumlah = $jumlahBaru;
            $this->save();
            return true;
        }
        return false;
    }

    // Scope untuk user tertentu
    public function scopeUntukUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    // Scope dengan produk aktif
    public function scopeDenganProdukAktif($query)
    {
        return $query->whereHas('produk', function ($query) {
            $query->where('is_active', true);
        });
    }

    // Cek apakah produk masih aktif
    public function getProdukAktifAttribute()
    {
        return $this->produk->is_active;
    }

    // Cek apakah item valid (produk aktif dan stok tersedia)
    public function getIsValidAttribute()
    {
        return $this->produk_aktif && $this->stok_tersedia;
    }
}