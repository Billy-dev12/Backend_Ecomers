<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'penjual_id',
        'kategori_id',
        'nama',
        'deskripsi',
        'harga',
        'stok',
        'gambar',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    // Relasi ke user (penjual)
    public function penjual()
    {
        return $this->belongsTo(User::class, 'penjual_id');
    }

    // Relasi ke kategori
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    // Relasi ke keranjang
    public function keranjang()
    {
        return $this->hasMany(Keranjang::class);
    }

    // Relasi ke detail transaksi
    public function detailTransaksis()
    {
        return $this->hasMany(DetailTransaksi::class);
    }

    // Scope untuk produk aktif
    public function scopeAktif($query)
    {
        return $query->where('is_active', true);
    }

    // Scope untuk produk dari penjual tertentu
    public function scopeDariPenjual($query, $penjualId)
    {
        return $query->where('penjual_id', $penjualId);
    }

    // Cek apakah stok tersedia
    public function stokTersedia($jumlah)
    {
        return $this->stok >= $jumlah;
    }

    // Kurangi stok
    public function kurangiStok($jumlah)
    {
        $this->stok -= $jumlah;
        $this->save();
    }

    // Tambah stok
    public function tambahStok($jumlah)
    {
        $this->stok += $jumlah;
        $this->save();
    }

    // Format harga untuk display
    public function getHargaFormatAttribute()
    {
        return 'Rp ' . number_format((float) $this->harga, 0, ',', '.');
    }

    // Cek apakah produk milik user tertentu
    public function adalahMilik($userId)
    {
        return $this->penjual_id == $userId;
    }
}