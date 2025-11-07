<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailTransaksi extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'transaksi_id',
        'produk_id',
        'jumlah',
        'harga',
        'subtotal',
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
            'subtotal' => 'decimal:2',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    // Relasi ke transaksi
    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class);
    }

    // Relasi ke produk
    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }

    // Hitung subtotal otomatis
    public function hitungSubtotal()
    {
        return (float) ($this->harga * $this->jumlah);
    }

    // Format harga untuk display
    public function getHargaFormatAttribute()
    {
        return 'Rp ' . number_format((float) $this->harga, 0, ',', '.');
    }

    // Format subtotal untuk display
    public function getSubtotalFormatAttribute()
    {
        return 'Rp ' . number_format((float) $this->subtotal, 0, ',', '.');
    }

    // Info produk (jika produk dihapus)
    public function getInfoProdukAttribute()
    {
        if ($this->produk) {
            return [
                'nama' => $this->produk->nama,
                'gambar' => $this->produk->gambar,
                'is_active' => $this->produk->is_active
            ];
        }

        return [
            'nama' => 'Produk Tidak Tersedia',
            'gambar' => null,
            'is_active' => false
        ];
    }

    // Cek apakah produk masih tersedia
    public function getProdukTersediaAttribute()
    {
        return $this->produk && $this->produk->is_active;
    }

    // Scope untuk transaksi tertentu
    public function scopeUntukTransaksi($query, $transaksiId)
    {
        return $query->where('transaksi_id', $transaksiId);
    }

    // Scope untuk produk tertentu
    public function scopeUntukProduk($query, $produkId)
    {
        return $query->where('produk_id', $produkId);
    }

    // Buat detail transaksi dari item keranjang
    public static function buatDariKeranjang(Keranjang $keranjang, $transaksiId)
    {
        $harga = (float) $keranjang->produk->harga;
        $subtotal = (float) ($harga * $keranjang->jumlah);

        return self::create([
            'transaksi_id' => $transaksiId,
            'produk_id' => $keranjang->produk_id,
            'jumlah' => $keranjang->jumlah,
            'harga' => $harga,
            'subtotal' => $subtotal,
        ]);
    }

    // Buat detail transaksi dari produk langsung
    public static function buatDariProduk(Produk $produk, $transaksiId, $jumlah)
    {
        $harga = (float) $produk->harga;
        $subtotal = (float) ($harga * $jumlah);

        return self::create([
            'transaksi_id' => $transaksiId,
            'produk_id' => $produk->id,
            'jumlah' => $jumlah,
            'harga' => $harga,
            'subtotal' => $subtotal,
        ]);
    }

    // Update subtotal jika ada perubahan
    public function updateSubtotal()
    {
        $this->subtotal = $this->hitungSubtotal();
        $this->save();
    }

    // Cek apakah bisa diupdate jumlah
    public function bisaUpdateJumlah($jumlahBaru)
    {
        if (!$this->produkTersedia) {
            return false;
        }

        return $this->produk->stokTersedia($jumlahBaru);
    }

    // Update jumlah dan subtotal
    public function updateJumlah($jumlahBaru)
    {
        if ($this->bisaUpdateJumlah($jumlahBaru)) {
            $this->jumlah = $jumlahBaru;
            $this->subtotal = (float) $this->hitungSubtotal();
            $this->save();
            return true;
        }
        return false;
    }

    // Get summary untuk laporan
    public function getSummaryAttribute()
    {
        return [
            'nama_produk' => $this->info_produk['nama'],
            'jumlah' => $this->jumlah,
            'harga_satuan' => $this->harga,
            'subtotal' => $this->subtotal,
            'produk_tersedia' => $this->produk_tersedia
        ];
    }
}