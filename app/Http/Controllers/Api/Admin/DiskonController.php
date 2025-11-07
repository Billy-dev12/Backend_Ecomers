<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Diskon;
use Illuminate\Http\Request;

class DiskonController extends Controller
{
    public function index(Request $request)
    {
        $query = Diskon::query();

        // Filter status
        if ($request->has('status') && $request->status != '') {
            if ($request->status == 'active') {
                $query->where('is_active', true)
                    ->where('tanggal_mulai', '<=', now())
                    ->where('tanggal_berakhir', '>=', now());
            } elseif ($request->status == 'expired') {
                $query->where('tanggal_berakhir', '<', now());
            } elseif ($request->status == 'upcoming') {
                $query->where('tanggal_mulai', '>', now());
            } elseif ($request->status == 'inactive') {
                $query->where('is_active', false);
            }
        }

        // Filter type
        if ($request->has('type') && $request->type != '') {
            $query->where('tipe', $request->type);
        }

        $diskons = $query->latest()->paginate(10);

        return response()->json([
            'success' => true,
            'data' => $diskons,
            'message' => 'Data diskon berhasil diambil'
        ]);
    }

    public function store(Request $request)
    {
        // ⭐ LOGIC: Jika member_only = true, otomatis set nilai = 0
        $isMemberOnly = $request->boolean('member_only');
        
        $request->validate([
            'nama' => 'required|string|max:255',
            'tipe' => 'required|in:persentase,fixed',
            'nilai' => $isMemberOnly ? 'nullable|numeric|min:0' : 'required|numeric|min:0',
            'nilai_member' => 'required|numeric|min:0',
            'minimal_pembelian' => 'nullable|numeric|min:0',
            'tanggal_mulai' => 'required|date',
            'tanggal_berakhir' => 'required|date|after:tanggal_mulai',
            'is_active' => 'boolean',
            'member_only' => 'boolean',
        ]);

        $data = $request->all();
        if ($isMemberOnly) {
            $data['nilai'] = 0;
        }

        // ⭐ VALIDASI TAMBAHAN: Batasi diskon persentase maksimal 90%
        if ($request->tipe == 'persentase') {
            if ($request->nilai > 90) {
                return response()->json([
                    'success' => false,
                    'message' => 'Diskon persentase tidak boleh lebih dari 90%'
                ], 422);
            }
            if ($request->nilai_member > 90) {
                return response()->json([
                    'success' => false,
                    'message' => 'Diskon member persentase tidak boleh lebih dari 90%'
                ], 422);
            }
        }

        // ⭐ VALIDASI TAMBAHAN: Untuk diskon fixed, pastikan minimal_pembelian > diskon
        if ($request->tipe == 'fixed') {
            if ($request->minimal_pembelian && $request->minimal_pembelian > 0) {
                if ($data['nilai'] >= $request->minimal_pembelian) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Nilai diskon fixed tidak boleh lebih besar atau sama dengan minimal pembelian'
                    ], 422);
                }
                if ($request->nilai_member >= $request->minimal_pembelian) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Nilai diskon member fixed tidak boleh lebih besar atau sama dengan minimal pembelian'
                    ], 422);
                }
            }
        }

        $diskon = Diskon::create([
            'nama' => $data['nama'],
            'tipe' => $data['tipe'],
            'nilai' => $data['nilai'],
            'nilai_member' => $data['nilai_member'],
            'minimal_pembelian' => $data['minimal_pembelian'] ?? 0,
            'tanggal_mulai' => $data['tanggal_mulai'],
            'tanggal_berakhir' => $data['tanggal_berakhir'],
            'is_active' => $data['is_active'] ?? true,
            'member_only' => $data['member_only'] ?? false,
        ]);

        return response()->json([
            'success' => true,
            'data' => $diskon,
            'message' => 'Diskon berhasil dibuat'
        ], 201);
    }

    public function show(Diskon $diskon)
    {
        $diskon->load('transaksis.user');

        return response()->json([
            'success' => true,
            'data' => $diskon,
            'message' => 'Detail diskon berhasil diambil'
        ]);
    }

    public function update(Request $request, Diskon $diskon)
    {
        $request->validate([
            'nama' => 'sometimes|required|string|max:255',
            'tipe' => 'sometimes|required|in:persentase,fixed',
            'nilai' => 'sometimes|required|numeric|min:0',
            'nilai_member' => 'sometimes|required|numeric|min:0',
            'minimal_pembelian' => 'nullable|numeric|min:0',
            'tanggal_mulai' => 'sometimes|required|date',
            'tanggal_berakhir' => 'sometimes|required|date|after:tanggal_mulai',
            'is_active' => 'sometimes|boolean',
            'member_only' => 'sometimes|boolean',
        ]);

        // ⭐ LOGIC: Jika member_only = true, otomatis set nilai = 0
        $data = $request->all();
        if ($request->has('member_only') && $request->member_only) {
            $data['nilai'] = 0;
        }

        // ⭐ VALIDASI TAMBAHAN YANG SAMA
        if (
            $request->has('tipe') && $request->tipe == 'persentase' ||
            (!$request->has('tipe') && $diskon->tipe == 'persentase')
        ) {

            $nilai = isset($data['nilai']) ? $data['nilai'] : $diskon->nilai;
            $nilai_member = $request->has('nilai_member') ? $request->nilai_member : $diskon->nilai_member;

            if ($nilai > 90) {
                return response()->json([
                    'success' => false,
                    'message' => 'Diskon persentase tidak boleh lebih dari 90%'
                ], 422);
            }
            if ($nilai_member > 90) {
                return response()->json([
                    'success' => false,
                    'message' => 'Diskon member persentase tidak boleh lebih dari 90%'
                ], 422);
            }
        }

        $diskon->update($data);

        return response()->json([
            'success' => true,
            'data' => $diskon,
            'message' => 'Diskon berhasil diupdate'
        ]);
    }

    public function destroy(Diskon $diskon)
    {
        // Cek apakah diskon sudah digunakan
        if ($diskon->transaksis()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak dapat menghapus diskon yang sudah digunakan dalam transaksi'
            ], 400);
        }

        $diskon->delete();

        return response()->json([
            'success' => true,
            'message' => 'Diskon berhasil dihapus'
        ]);
    }

    public function updateStatus(Request $request, Diskon $diskon)
    {
        $request->validate([
            'is_active' => 'required|boolean',
        ]);

        $diskon->update(['is_active' => $request->is_active]);

        return response()->json([
            'success' => true,
            'data' => $diskon,
            'message' => 'Status diskon berhasil diupdate'
        ]);
    }

    public function statistics()
    {
        $totalDiskon = Diskon::count();
        $diskonAktif = Diskon::where('is_active', true)
            ->where('tanggal_mulai', '<=', now())
            ->where('tanggal_berakhir', '>=', now())
            ->count();
        $diskonExpired = Diskon::where('tanggal_berakhir', '<', now())->count();
        $diskonUpcoming = Diskon::where('tanggal_mulai', '>', now())->count();
        $totalPenggunaan = \DB::table('transaksis')->whereNotNull('diskon_id')->count();

        return response()->json([
            'success' => true,
            'data' => [
                'total_diskon' => $totalDiskon,
                'diskon_aktif' => $diskonAktif,
                'diskon_expired' => $diskonExpired,
                'diskon_upcoming' => $diskonUpcoming,
                'total_penggunaan' => $totalPenggunaan,
            ],
            'message' => 'Statistik diskon berhasil diambil'
        ]);
    }
}