<?php

namespace App\Http\Controllers\Api\Pembeli;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksis = Transaksi::with(['diskon', 'detailTransaksis.produk.penjual'])
            ->untukUser(Auth::id())
            ->latest()
            ->paginate(10);

        return response()->json([
            'success' => true,
            'data' => $transaksis,
            'message' => 'Data transaksi berhasil diambil'
        ]);
    }

    public function show(Transaksi $transaksi)
    {
        // Pastikan transaksi milik user yang login
        if ($transaksi->user_id != Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $transaksi->load(['diskon', 'detailTransaksis.produk.penjual']);

        return response()->json([
            'success' => true,
            'data' => $transaksi,
            'message' => 'Detail transaksi berhasil diambil'
        ]);
    }

    public function updateStatus(Request $request, Transaksi $transaksi)
    {
        // Pastikan transaksi milik user yang login
        if ($transaksi->user_id != Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $request->validate([
            'status' => 'required|in:dibayar,dibatalkan'
        ]);

        if ($transaksi->updateStatus($request->status)) {
            $message = $request->status == 'dibayar' 
                ? 'Transaksi berhasil ditandai sebagai dibayar.' 
                : 'Transaksi berhasil dibatalkan.';

            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => $transaksi->fresh()
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Gagal mengupdate status transaksi.'
        ], 400);
    }

    public function batalkan(Transaksi $transaksi)
    {
        // Pastikan transaksi milik user yang login
        if ($transaksi->user_id != Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        if (!$transaksi->bisa_dibatalkan) {
            return response()->json([
                'success' => false,
                'message' => 'Transaksi tidak bisa dibatalkan.'
            ], 400);
        }

        try {
            // Kembalikan stok produk
            foreach ($transaksi->detailTransaksis as $detail) {
                if ($detail->produk) {
                    $detail->produk->tambahStok($detail->jumlah);
                }
            }

            $transaksi->batalkan();

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil dibatalkan.',
                'data' => $transaksi->fresh()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat membatalkan transaksi: ' . $e->getMessage()
            ], 500);
        }
    }
}