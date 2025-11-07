<?php

namespace App\Http\Controllers\Api\Penjual;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        try {
            $penjualId = Auth::id();
            
            $query = Transaksi::whereHas('detailTransaksis.produk', function ($query) use ($penjualId) {
                    $query->where('penjual_id', $penjualId);
                })
                ->with([
                    'user:id,nama,email,no_hp,alamat', 
                    'diskon:id,nama,tipe,nilai,nilai_member', 
                    'detailTransaksis' => function ($query) use ($penjualId) {
                        $query->with(['produk' => function ($q) use ($penjualId) {
                            $q->where('penjual_id', $penjualId)->select('id', 'nama', 'penjual_id', 'gambar', 'kategori_id');
                        }]);
                    }
                ]);

            // Filter status
            if ($request->has('status') && $request->status != '') {
                $query->where('status', $request->status);
            }

            // Filter tanggal
            if ($request->has('tanggal_mulai') && $request->has('tanggal_akhir')) {
                $query->whereBetween('created_at', [
                    $request->tanggal_mulai,
                    $request->tanggal_akhir
                ]);
            }

            $transaksis = $query->latest()->paginate(10);

            // Format data untuk menampilkan hanya produk milik penjual ini
            $transaksis->getCollection()->transform(function ($transaksi) use ($penjualId) {
                // Filter detail transaksi hanya untuk produk penjual ini
                $detailPenjual = $transaksi->detailTransaksis->filter(function ($detail) use ($penjualId) {
                    return $detail->produk !== null && $detail->produk->penjual_id == $penjualId;
                })->values();

                $transaksi->total_penjual = $detailPenjual->sum('subtotal');
                $transaksi->jumlah_produk_penjual = $detailPenjual->sum('jumlah');
                
                // Ambil status pengiriman dari detail pertama
                $firstDetail = $detailPenjual->first();
                $transaksi->status_pengiriman_penjual = $firstDetail && isset($firstDetail->status_pengiriman) 
                    ? $firstDetail->status_pengiriman 
                    : 'menunggu';

                // Set filtered details
                $transaksi->setRelation('detailTransaksis', $detailPenjual);

                return $transaksi;
            });

            return response()->json([
                'success' => true,
                'data' => $transaksis,
                'message' => 'Data transaksi berhasil diambil'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data transaksi: ' . $e->getMessage(),
                'error' => $e->getTraceAsString()
            ], 500);
        }
    }

    public function show(Transaksi $transaksi)
    {
        try {
            $penjualId = Auth::id();
            
            // Pastikan transaksi mengandung produk milik penjual
            $isOwner = $transaksi->detailTransaksis()
                ->whereHas('produk', function ($query) use ($penjualId) {
                    $query->where('penjual_id', $penjualId);
                })->exists();

            if (!$isOwner) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki akses ke transaksi ini'
                ], 403);
            }

            // Load data dengan filter hanya produk milik penjual
            $transaksi->load([
                'user:id,nama,email,no_hp,alamat',
                'diskon:id,nama,tipe,nilai,nilai_member',
                'detailTransaksis.produk.kategori'
            ]);

            // Filter detail transaksis hanya yang milik penjual ini
            $detailPenjual = $transaksi->detailTransaksis->filter(function ($detail) use ($penjualId) {
                return $detail->produk !== null && $detail->produk->penjual_id == $penjualId;
            })->values();
            
            $transaksi->setRelation('detailTransaksis', $detailPenjual);

            // Hitung total untuk penjual ini
            $transaksi->total_penjual = $detailPenjual->sum('subtotal');
            $transaksi->jumlah_produk_penjual = $detailPenjual->sum('jumlah');
            
            // Ambil status pengiriman dari detail pertama
            $firstDetail = $detailPenjual->first();
            $transaksi->status_pengiriman_penjual = $firstDetail && isset($firstDetail->status_pengiriman)
                ? $firstDetail->status_pengiriman 
                : 'menunggu';

            return response()->json([
                'success' => true,
                'data' => $transaksi,
                'message' => 'Detail transaksi berhasil diambil'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil detail transaksi: ' . $e->getMessage(),
                'error' => $e->getTraceAsString()
            ], 500);
        }
    }

    public function updateStatus(Request $request, Transaksi $transaksi)
    {
        // Pastikan transaksi mengandung produk milik penjual
        $isOwner = $transaksi->detailTransaksis()
            ->whereHas('produk', function ($query) {
                $query->where('penjual_id', Auth::id());
            })->exists();

        if (!$isOwner) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses ke transaksi ini'
            ], 403);
        }

        $request->validate([
            'status_pengiriman' => 'required|in:menunggu,diproses,dikirim,selesai'
        ]);

        try {
            // Update status pengiriman untuk produk milik penjual ini di detail_transaksis
            DB::table('detail_transaksis')
                ->where('transaksi_id', $transaksi->id)
                ->whereIn('produk_id', function ($query) {
                    $query->select('id')
                        ->from('produks')
                        ->where('penjual_id', Auth::id());
                })
                ->update(['status_pengiriman' => $request->status_pengiriman]);

            // Cek apakah semua detail transaksi sudah selesai (dari SEMUA penjual)
            $allCompleted = DB::table('detail_transaksis')
                ->where('transaksi_id', $transaksi->id)
                ->where('status_pengiriman', '!=', 'selesai')
                ->count() === 0;

            // Jika semua item sudah selesai, update status transaksi utama jadi 'selesai'
            if ($allCompleted && $transaksi->status === 'dibayar') {
                $transaksi->update(['status' => 'selesai']);
            }

            // Refresh data transaksi untuk mendapatkan status terbaru
            $transaksi->refresh();
            
            // Load relasi yang diperlukan
            $transaksi->load([
                'detailTransaksis' => function ($query) {
                    $query->whereHas('produk', function ($q) {
                        $q->where('penjual_id', Auth::id());
                    })->with('produk');
                }
            ]);

            // Ambil status pengiriman untuk penjual ini
            $statusPengirimanPenjual = $transaksi->detailTransaksis->first()->status_pengiriman ?? 'menunggu';

            return response()->json([
                'success' => true,
                'message' => 'Status pengiriman berhasil diupdate',
                'data' => [
                    'status_pengiriman' => $request->status_pengiriman,
                    'status_pengiriman_penjual' => $statusPengirimanPenjual,
                    'all_completed' => $allCompleted,
                    'transaksi_status' => $transaksi->status
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate status: ' . $e->getMessage()
            ], 500);
        }
    }

    public function statistics()
    {
        $totalTransaksi = Transaksi::whereHas('detailTransaksis.produk', function ($query) {
            $query->where('penjual_id', Auth::id());
        })->count();

        $transaksiPending = Transaksi::where('status', 'pending')
            ->whereHas('detailTransaksis.produk', function ($query) {
                $query->where('penjual_id', Auth::id());
            })->count();

        $transaksiDibayar = Transaksi::where('status', 'dibayar')
            ->whereHas('detailTransaksis.produk', function ($query) {
                $query->where('penjual_id', Auth::id());
            })->count();

        $transaksiSelesai = Transaksi::where('status', 'selesai')
            ->whereHas('detailTransaksis.produk', function ($query) {
                $query->where('penjual_id', Auth::id());
            })->count();

        // Total pendapatan dari transaksi yang dibayar dan selesai
        $totalPendapatan = DetailTransaksi::whereHas('produk', function ($query) {
            $query->where('penjual_id', Auth::id());
        })->whereHas('transaksi', function ($query) {
            $query->whereIn('status', ['dibayar', 'selesai']);
        })->sum('subtotal');

        // Produk terjual dari transaksi yang dibayar dan selesai
        $produkTerjual = DetailTransaksi::whereHas('produk', function ($query) {
            $query->where('penjual_id', Auth::id());
        })->whereHas('transaksi', function ($query) {
            $query->whereIn('status', ['dibayar', 'selesai']);
        })->sum('jumlah');

        return response()->json([
            'success' => true,
            'data' => [
                'total_transaksi' => $totalTransaksi,
                'transaksi_pending' => $transaksiPending,
                'transaksi_dibayar' => $transaksiDibayar,
                'transaksi_selesai' => $transaksiSelesai,
                'total_pendapatan' => $totalPendapatan,
                'total_pendapatan_format' => 'Rp ' . number_format($totalPendapatan, 0, ',', '.'),
                'produk_terjual' => $produkTerjual,
            ],
            'message' => 'Statistik transaksi berhasil diambil'
        ]);
    }

    public function recentTransactions()
    {
        $transaksis = Transaksi::whereHas('detailTransaksis.produk', function ($query) {
                $query->where('penjual_id', Auth::id());
            })
            ->with(['user', 'detailTransaksis.produk' => function ($query) {
                $query->where('penjual_id', Auth::id());
            }])
            ->latest()
            ->limit(5)
            ->get();

        // Format data
        $transaksis->transform(function ($transaksi) {
            $transaksi->total_penjual = $transaksi->detailTransaksis
                ->where('produk.penjual_id', Auth::id())
                ->sum('subtotal');
            
            $transaksi->jumlah_produk_penjual = $transaksi->detailTransaksis
                ->where('produk.penjual_id', Auth::id())
                ->sum('jumlah');

            return $transaksi;
        });

        return response()->json([
            'success' => true,
            'data' => $transaksis,
            'message' => 'Transaksi terbaru berhasil diambil'
        ]);
    }

    public function salesReport(Request $request)
    {
        $request->validate([
            'bulan' => 'sometimes|integer|between:1,12',
            'tahun' => 'sometimes|integer|min:2020'
        ]);

        $bulan = $request->bulan ?? now()->month;
        $tahun = $request->tahun ?? now()->year;

        $laporan = DetailTransaksi::whereHas('produk', function ($query) {
                $query->where('penjual_id', Auth::id());
            })
            ->whereHas('transaksi', function ($query) {
                $query->where('status', 'dibayar');
            })
            ->whereYear('created_at', $tahun)
            ->whereMonth('created_at', $bulan)
            ->with('produk')
            ->get()
            ->groupBy('produk_id')
            ->map(function ($items, $produkId) {
                $produk = $items->first()->produk;
                return [
                    'produk_id' => $produkId,
                    'nama_produk' => $produk->nama,
                    'total_terjual' => $items->sum('jumlah'),
                    'total_pendapatan' => $items->sum('subtotal'),
                    'total_pendapatan_format' => 'Rp ' . number_format($items->sum('subtotal'), 0, ',', '.'),
                ];
            })
            ->values();

        $totalPendapatanBulanan = $laporan->sum('total_pendapatan');
        $totalProdukTerjual = $laporan->sum('total_terjual');

        return response()->json([
            'success' => true,
            'data' => [
                'bulan' => $bulan,
                'tahun' => $tahun,
                'total_pendapatan' => $totalPendapatanBulanan,
                'total_pendapatan_format' => 'Rp ' . number_format($totalPendapatanBulanan, 0, ',', '.'),
                'total_produk_terjual' => $totalProdukTerjual,
                'detail_laporan' => $laporan,
            ],
            'message' => 'Laporan penjualan berhasil diambil'
        ]);
    }
}