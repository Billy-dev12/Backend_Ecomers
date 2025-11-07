<?php

namespace App\Http\Controllers\Api\Pembeli;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    /**
     * Display a listing of categories.
     */
    public function index()
    {
        $kategoris = Kategori::aktif()->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Daftar kategori berhasil diambil',
            'data' => $kategoris,
        ], 200);
    }

    /**
     * Display the specified category.
     */
    public function show(Kategori $kategori)
    {
        return response()->json([
            'status' => 'success',
            'message' => 'Detail kategori berhasil diambil',
            'data' => $kategori,
        ], 200);
    }
}
