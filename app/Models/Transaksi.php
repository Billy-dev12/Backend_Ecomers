<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'diskon_id',
        'nomor_invoice',
        'total_amount',
        'jumlah_diskon',
        'total_akhir',
        'status',
        'alamat_pengiriman',
        'ongkos_kirim',
        'catatan',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'total_amount' => 'decimal:2',
            'jumlah_diskon' => 'decimal:2',
            'total_akhir' => 'decimal:2',
            'ongkos_kirim' => 'decimal:2',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    // Relasi ke user (pembeli)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke diskon
    public function diskon()
    {
        return $this->belongsTo(Diskon::class);
    }

    // Relasi ke detail transaksi
    public function detailTransaksis()
    {
        return $this->hasMany(DetailTransaksi::class);
    }

    // Generate nomor invoice otomatis
    public static function generateNomorInvoice()
    {
        $prefix = 'INV';
        $date = now()->format('Ymd');
        $lastTransaction = self::where('nomor_invoice', 'like', $prefix . $date . '%')->latest()->first();

        if ($lastTransaction) {
            $lastNumber = (int) substr($lastTransaction->nomor_invoice, -4);
            $nextNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $nextNumber = '0001';
        }

        return $prefix . $date . $nextNumber;
    }

    // Hitung total dari detail transaksi
    public function hitungTotal()
    {
        return $this->detailTransaksis->sum('subtotal');
    }

    // Hitung total akhir setelah diskon dan ongkir
    public function hitungTotalAkhir()
    {
        $total = $this->total_amount;
        $diskon = $this->jumlah_diskon;
        $ongkir = $this->ongkos_kirim;

        return ($total - $diskon) + $ongkir;
    }

    // Format currency untuk display
    public function getTotalAmountFormatAttribute()
    {
        return 'Rp ' . number_format((float) $this->total_amount, 0, ',', '.');
    }

    public function getJumlahDiskonFormatAttribute()
    {
        return 'Rp ' . number_format((float) $this->jumlah_diskon, 0, ',', '.');
    }

    public function getTotalAkhirFormatAttribute()
    {
        return 'Rp ' . number_format((float) $this->total_akhir, 0, ',', '.');
    }

    public function getOngkosKirimFormatAttribute()
    {
        return 'Rp ' . number_format((float) $this->ongkos_kirim, 0, ',', '.');
    }

    // Status badge untuk UI
    public function getStatusBadgeAttribute()
    {
        $statuses = [
            'pending' => 'bg-yellow-100 text-yellow-800',
            'dibayar' => 'bg-green-100 text-green-800',
            'dibatalkan' => 'bg-red-100 text-red-800',
        ];

        return $statuses[$this->status] ?? 'bg-gray-100 text-gray-800';
    }

    // Status label untuk UI
    public function getStatusLabelAttribute()
    {
        $labels = [
            'pending' => 'Menunggu Pembayaran',
            'dibayar' => 'Sudah Dibayar',
            'dibatalkan' => 'Dibatalkan',
        ];

        return $labels[$this->status] ?? 'Tidak Diketahui';
    }

    // Cek apakah transaksi bisa dibatalkan
    public function getBisaDibatalkanAttribute()
    {
        return $this->status === 'pending';
    }

    // Cek apakah transaksi sudah dibayar
    public function getSudahDibayarAttribute()
    {
        return $this->status === 'dibayar';
    }

    // Scope untuk transaksi user tertentu
    public function scopeUntukUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    // Scope untuk transaksi pending
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    // Scope untuk transaksi dibayar
    public function scopeSudahDibayar($query)
    {
        return $query->where('status', 'dibayar');
    }

    // Scope untuk transaksi dibatalkan
    public function scopeDibatalkan($query)
    {
        return $query->where('status', 'dibatalkan');
    }

    // Update status transaksi
    public function updateStatus($status)
    {
        $allowedStatuses = ['pending', 'dibayar', 'dibatalkan'];
        
        if (in_array($status, $allowedStatuses)) {
            $this->status = $status;
            $this->save();
            return true;
        }
        
        return false;
    }

    // Batalkan transaksi
    public function batalkan()
    {
        return $this->updateStatus('dibatalkan');
    }

    // Tandai sebagai dibayar
    public function tandaiDibayar()
    {
        return $this->updateStatus('dibayar');
    }

    // Cek apakah user adalah pemilik transaksi
    public function adalahPemilik($userId)
    {
        return $this->user_id == $userId;
    }
}