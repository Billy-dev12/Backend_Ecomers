<?php

namespace App\Http\Controllers\Api\Pembeli;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $query = Produk::aktif()->with('penjual', 'kategori');

        // Filter pencarian
        if ($request->has('cari') && $request->cari != '') {
            $query->where('nama', 'like', '%' . $request->cari . '%')
                  ->orWhere('deskripsi', 'like', '%' . $request->cari . '%');
        }

        // Filter kategori
        if ($request->has('kategori_id') && $request->kategori_id != '') {
            $query->where('kategori_id', $request->kategori_id);
        }

        $produks = $query->paginate(12);

        // Cek apakah ada hasil pencarian
        if ($produks->isEmpty()) {
            return response()->json([
                'success' => false,
                'data' => null,
                'message' => 'Produk yang anda cari tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $produks,
            'message' => 'Data produk berhasil diambil'
        ]);
    }

    public function show(Produk $produk)
    {
        // Pastikan produk aktif
        if (!$produk->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan'
            ], 404);
        }

        $produk->load('penjual', 'kategori');

        return response()->json([
            'success' => true,
            'data' => $produk,
            'message' => 'Detail produk berhasil diambil'
        ]);
    }
}