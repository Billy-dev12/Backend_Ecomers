<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Produk;

class CheckProductOwnership
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $produkId = $request->route('produk') ?? $request->route('id');
        
        if (!$produkId) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Produk ID tidak valid.'
                ], 400);
            }
            abort(400, 'Produk ID tidak valid.');
        }

        $produk = Produk::find($produkId);

        if (!$produk) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Produk tidak ditemukan.'
                ], 404);
            }
            abort(404, 'Produk tidak ditemukan.');
        }

        // Cek apakah user adalah pemilik produk atau admin
        if ($produk->penjual_id !== auth()->id() && !auth()->user()->isAdmin()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki akses ke produk ini.'
                ], 403);
            }
            abort(403, 'Anda tidak memiliki akses ke produk ini.');
        }

        return $next($request);
    }
}