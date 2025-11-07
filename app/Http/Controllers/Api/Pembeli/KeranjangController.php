<?php

namespace App\Http\Controllers\Api\Pembeli;

use App\Http\Controllers\Controller;
use App\Models\Keranjang;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KeranjangController extends Controller
{
    public function index()
    {
        $keranjang = Keranjang::with('produk.penjual')
            ->untukUser(Auth::id())
            ->denganProdukAktif()
            ->get();

        $total = $keranjang->sum('subtotal');

        return response()->json([
            'success' => true,
            'data' => [
                'keranjang' => $keranjang,
                'total' => $total,
                'total_format' => 'Rp ' . number_format($total, 0, ',', '.')
            ],
            'message' => 'Data keranjang berhasil diambil'
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'produk_id' => 'required|exists:produks,id',
            'jumlah' => 'required|integer|min:1'
        ]);

        $produk = Produk::aktif()->findOrFail($request->produk_id);

        // Cek stok
        if (!$produk->stokTersedia($request->jumlah)) {
            return response()->json([
                'success' => false,
                'message' => 'Stok produk tidak mencukupi.'
            ], 400);
        }

        // Cek apakah sudah ada di keranjang
        $keranjangItem = Keranjang::where('user_id', Auth::id())
            ->where('produk_id', $request->produk_id)
            ->first();

        if ($keranjangItem) {
            // Update jumlah jika sudah ada
            $totalJumlah = $keranjangItem->jumlah + $request->jumlah;
            if (!$produk->stokTersedia($totalJumlah)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Stok produk tidak mencukupi untuk jumlah yang diminta.'
                ], 400);
            }
            $keranjangItem->updateJumlah($totalJumlah);
            
            $message = 'Jumlah produk berhasil diupdate di keranjang.';
        } else {
            // Tambah baru
            Keranjang::create([
                'user_id' => Auth::id(),
                'produk_id' => $request->produk_id,
                'jumlah' => $request->jumlah
            ]);
            
            $message = 'Produk berhasil ditambahkan ke keranjang.';
        }

        return response()->json([
            'success' => true,
            'message' => $message
        ]);
    }

    public function update(Request $request, Keranjang $keranjang)
    {
        // Pastikan keranjang milik user yang login
        if ($keranjang->user_id != Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $request->validate([
            'jumlah' => 'required|integer|min:1'
        ]);

        if (!$keranjang->produk->stokTersedia($request->jumlah)) {
            return response()->json([
                'success' => false,
                'message' => 'Stok produk tidak mencukupi.'
            ], 400);
        }

        $keranjang->updateJumlah($request->jumlah);

        return response()->json([
            'success' => true,
            'message' => 'Keranjang berhasil diupdate.',
            'data' => $keranjang
        ]);
    }

    public function destroy(Keranjang $keranjang)
    {
        // Pastikan keranjang milik user yang login
        if ($keranjang->user_id != Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $keranjang->delete();

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil dihapus dari keranjang.',
            'untuk_hacker' => 'haker jangan'
        ]);
    }

    public function count()
    {
        $count = Keranjang::untukUser(Auth::id())->count();

        return response()->json([
            'success' => true,
            'data' => ['count' => $count]
        ]);
    }
}