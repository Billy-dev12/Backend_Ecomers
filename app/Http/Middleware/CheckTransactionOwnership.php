<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Transaksi;

class CheckTransactionOwnership
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $transaksiId = $request->route('transaksi') ?? $request->route('id');
        
        if (!$transaksiId) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Transaksi ID tidak valid.'
                ], 400);
            }
            abort(400, 'Transaksi ID tidak valid.');
        }

        $transaksi = Transaksi::find($transaksiId);

        if (!$transaksi) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Transaksi tidak ditemukan.'
                ], 404);
            }
            abort(404, 'Transaksi tidak ditemukan.');
        }

        $user = auth()->user();

        // Admin bisa akses semua transaksi
        if ($user->isAdmin()) {
            return $next($request);
        }

        // Penjual hanya bisa akses transaksi yang mengandung produk miliknya
        if ($user->isPenjual()) {
            $isOwner = $transaksi->detailTransaksis()
                ->whereHas('produk', function ($query) use ($user) {
                    $query->where('penjual_id', $user->id);
                })->exists();

            if (!$isOwner) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Anda tidak memiliki akses ke transaksi ini.'
                    ], 403);
                }
                abort(403, 'Anda tidak memiliki akses ke transaksi ini.');
            }

            return $next($request);
        }

        // Pembeli hanya bisa akses transaksi milik sendiri
        if ($user->isPembeli() && $transaksi->user_id !== $user->id) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda hanya bisa mengakses transaksi Anda sendiri.'
                ], 403);
            }
            abort(403, 'Anda hanya bisa mengakses transaksi Anda sendiri.');
        }

        return $next($request);
    }
}