<?php

namespace App\Http\Controllers\Api\Pembeli;

use App\Http\Controllers\Controller;
use App\Models\Diskon;
use App\Models\Keranjang;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $keranjang = Keranjang::with('produk.penjual')
            ->untukUser(Auth::id())
            ->denganProdukAktif()
            ->get();

        if ($keranjang->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Keranjang belanja kosong.'
            ], 400);
        }

        // Cek stok untuk semua item
        foreach ($keranjang as $item) {
            if (!$item->stok_tersedia) {
                return response()->json([
                    'success' => false,
                    'message' => 'Stok untuk produk "' . $item->produk->nama . '" tidak mencukupi.'
                ], 400);
            }
        }

        $total = $keranjang->sum('subtotal');
        $diskonAktif = Diskon::berlaku($total)->get();
        $user = Auth::user();

        return response()->json([
            'success' => true,
            'data' => [
                'keranjang' => $keranjang,
                'total' => $total,
                'total_format' => 'Rp ' . number_format($total, 0, ',', '.'),
                'diskon_aktif' => $diskonAktif,
                'user' => $user
            ],
            'message' => 'Data checkout berhasil diambil'
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'alamat_pengiriman' => 'required|string',
            'diskon_id' => 'nullable|exists:diskons,id',
            'catatan' => 'nullable|string'
        ]);

        $keranjang = Keranjang::with('produk')
            ->untukUser(Auth::id())
            ->denganProdukAktif()
            ->get();

        if ($keranjang->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Keranjang belanja kosong.'
            ], 400);
        }

        try {
            DB::beginTransaction();

            // Hitung total
            $totalAmount = $keranjang->sum('subtotal');
            $ongkosKirim = 10000; // Fixed untuk sekarang
            $diskonAmount = 0;

            // Apply diskon jika ada
            if ($request->diskon_id) {
                $diskon = Diskon::find($request->diskon_id);
                $user = Auth::user();
                
                if ($diskon && $diskon->isBerlaku($totalAmount)) {
                    $diskonAmount = $diskon->hitungDiskon($totalAmount, $user->is_member);
                }
            }

            $finalAmount = ($totalAmount - $diskonAmount) + $ongkosKirim;

            // Buat transaksi
            $transaksi = Transaksi::create([
                'user_id' => Auth::id(),
                'diskon_id' => $request->diskon_id,
                'nomor_invoice' => Transaksi::generateNomorInvoice(),
                'total_amount' => $totalAmount,
                'jumlah_diskon' => $diskonAmount,
                'total_akhir' => $finalAmount,
                'status' => 'pending',
                'alamat_pengiriman' => $request->alamat_pengiriman,
                'ongkos_kirim' => $ongkosKirim,
                'catatan' => $request->catatan,
            ]);

            // Buat detail transaksi
            foreach ($keranjang as $item) {
                DetailTransaksi::buatDariKeranjang($item, $transaksi->id);
                
                // Kurangi stok
                $item->produk->kurangiStok($item->jumlah);
            }

            // Kosongkan keranjang
            Keranjang::untukUser(Auth::id())->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'data' => $transaksi->load(['detailTransaksis.produk', 'diskon']),
                'message' => 'Pesanan berhasil dibuat! Silakan lakukan pembayaran.'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat membuat pesanan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function calculateDiscount(Request $request)
    {
        $request->validate([
            'diskon_id' => 'required|exists:diskons,id',
            'total_amount' => 'required|numeric'
        ]);

        $diskon = Diskon::find($request->diskon_id);
        $user = Auth::user();

        if (!$diskon || !$diskon->isBerlaku($request->total_amount)) {
            return response()->json([
                'success' => false,
                'message' => 'Diskon tidak berlaku atau sudah kadaluarsa.'
            ], 400);
        }

        $diskonAmount = $diskon->hitungDiskon($request->total_amount, $user->is_member);
        $finalAmount = ($request->total_amount - $diskonAmount) + 10000; // + ongkir

        return response()->json([
            'success' => true,
            'data' => [
                'diskon_amount' => $diskonAmount,
                'diskon_amount_format' => 'Rp ' . number_format($diskonAmount, 0, ',', '.'),
                'final_amount' => $finalAmount,
                'final_amount_format' => 'Rp ' . number_format($finalAmount, 0, ',', '.'),
                'diskon_nama' => $diskon->nama,
                'diskon_format' => $diskon->format_nilai . ($user->is_member ? ' (Member: ' . $diskon->format_nilai_member . ')' : '')
            ],
            'message' => 'Diskon berhasil dihitung'
        ]);
    }
}