<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaksi::with(['user', 'diskon', 'detailTransaksis.produk.penjual']);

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

        // Search by invoice or user name
        if ($request->has('search') && $request->search != '') {
            $query->where('nomor_invoice', 'like', '%' . $request->search . '%')
                ->orWhereHas('user', function ($q) use ($request) {
                    $q->where('nama', 'like', '%' . $request->search . '%')
                        ->orWhere('email', 'like', '%' . $request->search . '%');
                });
        }

        $transaksis = $query->latest()->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $transaksis,
            'message' => 'Data transaksi berhasil diambil'
        ]);
    }

    public function show(Transaksi $transaksi)
    {
        $transaksi->load(['user', 'diskon', 'detailTransaksis.produk.penjual']);

        return response()->json([
            'success' => true,
            'data' => $transaksi,
            'message' => 'Detail transaksi berhasil diambil'
        ]);
    }

    public function updateStatus(Request $request, Transaksi $transaksi)
    {
        $request->validate([
            'status' => 'required|in:pending,dibayar,dibatalkan',
        ]);

        $oldStatus = $transaksi->status;
        $transaksi->updateStatus($request->status);

        // Jika status berubah dari dibayar ke status lain, kembalikan stok
        if ($oldStatus === 'dibayar' && $request->status !== 'dibayar') {
            foreach ($transaksi->detailTransaksis as $detail) {
                if ($detail->produk) {
                    $detail->produk->tambahStok($detail->jumlah);
                }
            }
        }

        // Jika status berubah ke dibayar dari status lain, kurangi stok
        if ($oldStatus !== 'dibayar' && $request->status === 'dibayar') {
            foreach ($transaksi->detailTransaksis as $detail) {
                if ($detail->produk) {
                    $detail->produk->kurangiStok($detail->jumlah);
                }
            }
        }

        return response()->json([
            'success' => true,
            'data' => $transaksi->fresh(),
            'message' => 'Status transaksi berhasil diupdate'
        ]);
    }

    public function statistics()
    {
        $totalTransaksi = Transaksi::count();
        $transaksiPending = Transaksi::where('status', 'pending')->count();
        $transaksiDibayar = Transaksi::where('status', 'dibayar')->count();
        $transaksiDibatalkan = Transaksi::where('status', 'dibatalkan')->count();

        $totalPendapatan = Transaksi::where('status', 'dibayar')->sum('total_akhir');
        $totalDiskonDiberikan = Transaksi::where('status', 'dibayar')->sum('jumlah_diskon');

        // Pendapatan bulan ini
        $pendapatanBulanIni = Transaksi::where('status', 'dibayar')
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->sum('total_akhir');

        // Transaksi bulan ini
        $transaksiBulanIni = Transaksi::whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->count();

        return response()->json([
            'success' => true,
            'data' => [
                'total_transaksi' => $totalTransaksi,
                'transaksi_pending' => $transaksiPending,
                'transaksi_dibayar' => $transaksiDibayar,
                'transaksi_dibatalkan' => $transaksiDibatalkan,
                'total_pendapatan' => $totalPendapatan,
                'total_pendapatan_format' => 'Rp ' . number_format($totalPendapatan, 0, ',', '.'),
                'total_diskon_diberikan' => $totalDiskonDiberikan,
                'total_diskon_diberikan_format' => 'Rp ' . number_format($totalDiskonDiberikan, 0, ',', '.'),
                'pendapatan_bulan_ini' => $pendapatanBulanIni,
                'pendapatan_bulan_ini_format' => 'Rp ' . number_format($pendapatanBulanIni, 0, ',', '.'),
                'transaksi_bulan_ini' => $transaksiBulanIni,
            ],
            'message' => 'Statistik transaksi berhasil diambil'
        ]);
    }

    public function salesReport(Request $request)
    {
        $request->validate([
            'bulan' => 'sometimes|integer|between:1,12',
            'tahun' => 'sometimes|integer|min:2020',
            'penjual_id' => 'nullable|exists:users,id',
        ]);

        $bulan = $request->bulan ?? now()->month;
        $tahun = $request->tahun ?? now()->year;

        $query = DetailTransaksi::whereHas('transaksi', function ($query) {
            $query->where('status', 'dibayar');
        })
            ->whereYear('created_at', $tahun)
            ->whereMonth('created_at', $bulan)
            ->with(['produk.penjual', 'transaksi']);

        if ($request->penjual_id) {
            $query->whereHas('produk', function ($q) use ($request) {
                $q->where('penjual_id', $request->penjual_id);
            });
        }

        $laporan = $query->get()
            ->groupBy('produk.penjual_id')
            ->map(function ($items, $penjualId) {
                $penjual = $items->first()->produk->penjual;
                return [
                    'penjual_id' => $penjualId,
                    'nama_penjual' => $penjual->nama,
                    'email_penjual' => $penjual->email,
                    'total_produk_terjual' => $items->sum('jumlah'),
                    'total_pendapatan' => $items->sum('subtotal'),
                    'total_pendapatan_format' => 'Rp ' . number_format($items->sum('subtotal'), 0, ',', '.'),
                    'jumlah_transaksi' => $items->groupBy('transaksi_id')->count(),
                ];
            })
            ->values();

        $totalPendapatanBulanan = $laporan->sum('total_pendapatan');
        $totalProdukTerjual = $laporan->sum('total_produk_terjual');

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