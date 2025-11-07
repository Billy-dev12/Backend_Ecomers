<?php

namespace App\Http\Controllers\Api\Penjual;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        // PENTING: Filter hanya produk milik penjual yang sedang login
        $query = Produk::where('penjual_id', Auth::id())->with('penjual', 'kategori');

        // Filter pencarian (gunakan where callback agar tidak break filter penjual_id)
        if ($request->has('cari') && $request->cari != '') {
            $query->where(function($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->cari . '%')
                  ->orWhere('deskripsi', 'like', '%' . $request->cari . '%');
            });
        }

        // Filter status
        if ($request->has('status') && $request->status != '') {
            if ($request->status == 'tersedia') {
                $query->where('stok', '>', 0);
            } elseif ($request->status == 'habis') {
                $query->where('stok', '<=', 0);
            }
        }

        // Filter kategori
        if ($request->has('kategori_id') && $request->kategori_id != '') {
            $query->where('kategori_id', $request->kategori_id);
        }

        $produks = $query->latest()->paginate(10);

        return response()->json([
            'success' => true,
            'data' => $produks,
            'message' => 'Data produk berhasil diambil'
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori_id' => 'nullable|exists:kategoris,id',
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            $gambarPath = null;
            if ($request->hasFile('gambar')) {
                // Simpan langsung ke public/produk-images
                $file = $request->file('gambar');
                $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('produk-images'), $fileName);
                $gambarPath = $fileName; // Simpan hanya nama file
            }

            $produk = Produk::create([
                'penjual_id' => Auth::id(),
                'kategori_id' => $request->kategori_id,
                'nama' => $request->nama,
                'deskripsi' => $request->deskripsi,
                'harga' => $request->harga,
                'stok' => $request->stok,
                'gambar' => $gambarPath,
                'is_active' => true,
            ]);

            $produk->load('penjual', 'kategori');

            return response()->json([
                'success' => true,
                'data' => $produk,
                'message' => 'Produk berhasil ditambahkan'
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan produk: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show(Produk $produk)
    {
        // Pastikan produk milik penjual yang login
        if ($produk->penjual_id != Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses ke produk ini'
            ], 403);
        }

        $produk->load('penjual', 'kategori');

        return response()->json([
            'success' => true,
            'data' => $produk,
            'message' => 'Detail produk berhasil diambil'
        ]);
    }

    public function update(Request $request, Produk $produk)
    {
        // Pastikan produk milik penjual yang login
        if ($produk->penjual_id != Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses ke produk ini'
            ], 403);
        }

        $request->validate([
            'kategori_id' => 'nullable|exists:kategoris,id',
            'nama' => 'sometimes|required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'sometimes|required|numeric|min:0',
            'stok' => 'sometimes|required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'sometimes|boolean',
        ]);

        try {
            // Update data produk
            $produk->update($request->only(['nama', 'deskripsi', 'harga', 'stok', 'is_active', 'kategori_id']));

            // Update gambar jika ada
            if ($request->hasFile('gambar')) {
                // Hapus gambar lama jika ada
                if ($produk->gambar && file_exists(public_path('produk-images/' . $produk->gambar))) {
                    unlink(public_path('produk-images/' . $produk->gambar));
                }

                // Upload gambar baru
                $file = $request->file('gambar');
                $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('produk-images'), $fileName);
                $produk->update(['gambar' => $fileName]);
            }

            $produk->load('penjual', 'kategori');

            return response()->json([
                'success' => true,
                'data' => $produk,
                'message' => 'Produk berhasil diupdate'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate produk: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy(Produk $produk)
    {
        // Pastikan produk milik penjual yang login
        if ($produk->penjual_id != Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses ke produk ini'
            ], 403);
        }

        try {
            // Hapus gambar jika ada
            if ($produk->gambar && file_exists(public_path('produk-images/' . $produk->gambar))) {
                unlink(public_path('produk-images/' . $produk->gambar));
            }

            $produk->delete();

            return response()->json([
                'success' => true,
                'message' => 'Produk berhasil dihapus'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus produk: ' . $e->getMessage()
            ], 500);
        }
    }

    public function updateStatus(Request $request, Produk $produk)
    {
        // Pastikan produk milik penjual yang login
        if ($produk->penjual_id != Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses ke produk ini'
            ], 403);
        }

        $request->validate([
            'is_active' => 'required|boolean',
        ]);

        $produk->update(['is_active' => $request->is_active]);

        return response()->json([
            'success' => true,
            'data' => $produk,
            'message' => 'Status produk berhasil diupdate'
        ]);
    }

    public function statistics()
    {
        // PENTING: Hanya hitung produk milik penjual yang sedang login
        $penjualId = Auth::id();
        
        $totalProduk = Produk::where('penjual_id', $penjualId)->count();
        $produkTersedia = Produk::where('penjual_id', $penjualId)->where('stok', '>', 0)->count();
        $produkHabis = Produk::where('penjual_id', $penjualId)->where('stok', '<=', 0)->count();
        $totalStok = Produk::where('penjual_id', $penjualId)->sum('stok');

        return response()->json([
            'success' => true,
            'data' => [
                'total_produk' => $totalProduk,
                'produk_tersedia' => $produkTersedia,
                'produk_habis' => $produkHabis,
                'total_stok' => $totalStok,
            ],
            'message' => 'Statistik produk berhasil diambil'
        ]);
    }
}