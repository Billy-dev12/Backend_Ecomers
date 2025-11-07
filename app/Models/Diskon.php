<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Diskon extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nama',
        'tipe',
        'nilai',
        'nilai_member',
        'minimal_pembelian',
        'tanggal_mulai',
        'tanggal_berakhir',
        'is_active',
        'member_only',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'nilai' => 'decimal:2',
            'nilai_member' => 'decimal:2',
            'minimal_pembelian' => 'decimal:2',
            'tanggal_mulai' => 'datetime',
            'tanggal_berakhir' => 'datetime',
            'is_active' => 'boolean',
            'member_only' => 'boolean',
        ];
    }

    // Relasi ke transaksi
    public function transaksis()
    {
        return $this->hasMany(Transaksi::class);
    }

    // Scope untuk diskon aktif
    public function scopeAktif($query)
    {
        return $query->where('is_active', true)
                    ->where('tanggal_mulai', '<=', now())
                    ->where('tanggal_berakhir', '>=', now());
    }

    // Scope untuk diskon yang berlaku
    public function scopeBerlaku($query, $totalPembelian = 0)
    {
        return $query->aktif()
                    ->where('minimal_pembelian', '<=', $totalPembelian);
    }

    // Cek apakah diskon berlaku
    public function isBerlaku($totalPembelian = 0)
    {
        return $this->is_active &&
               now()->between($this->tanggal_mulai, $this->tanggal_berakhir) &&
               $totalPembelian >= $this->minimal_pembelian;
    }

    // Hitung jumlah diskon
    public function hitungDiskon($totalPembelian, $isMember = false)
    {
        if (!$this->isBerlaku($totalPembelian)) {
            return 0;
        }

        $nilaiDiskon = $isMember ? $this->nilai_member : $this->nilai;

        if ($this->tipe === 'persentase') {
            return ($totalPembelian * $nilaiDiskon) / 100;
        } else {
            return $nilaiDiskon;
        }
    }

    // Hitung diskon untuk member dan non-member
    public function hitungSemuaDiskon($totalPembelian)
    {
        $diskonNormal = $this->hitungDiskon($totalPembelian, false);
        $diskonMember = $this->hitungDiskon($totalPembelian, true);

        return [
            'non_member' => $diskonNormal,
            'member' => $diskonMember,
            'selisih' => $diskonMember - $diskonNormal
        ];
    }

    // Cek apakah diskon khusus member
    public function isKhususMember()
    {
        return $this->nilai_member > $this->nilai;
    }

    // Format nilai diskon untuk display
    public function getFormatNilaiAttribute()
    {
        if ($this->tipe === 'persentase') {
            return $this->nilai . '%';
        } else {
            return 'Rp ' . number_format((float) $this->nilai, 0, ',', '.');
        }
    }

    // Format nilai member untuk display
    public function getFormatNilaiMemberAttribute()
    {
        if ($this->tipe === 'persentase') {
            return $this->nilai_member . '%';
        } else {
            return 'Rp ' . number_format((float) $this->nilai_member, 0, ',', '.');
        }
    }

    // Cek sisa hari hingga berakhir
    public function getSisaHariAttribute()
    {
        return Carbon::now()->diffInDays($this->tanggal_berakhir, false);
    }

    // Cek apakah diskon akan segera berakhir (kurang dari 7 hari)
    public function getAkanBerakhirAttribute()
    {
        return $this->sisa_hari > 0 && $this->sisa_hari <= 7;
    }
}