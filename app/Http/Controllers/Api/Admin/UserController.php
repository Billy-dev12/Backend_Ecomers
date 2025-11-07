<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        // Filter role
        if ($request->has('role') && $request->role != '') {
            $query->where('peran', $request->role);
        }

        // Filter membership
        if ($request->has('is_member') && $request->is_member != '') {
            $query->where('is_member', $request->is_member);
        }

        // Search
        if ($request->has('search') && $request->search != '') {
            $query->where('nama', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
        }

        $users = $query->latest()->paginate(10);

        return response()->json([
            'success' => true,
            'data' => $users,
            'message' => 'Data users berhasil diambil'
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'peran' => 'required|in:pembeli,penjual,admin',
            'no_hp' => 'nullable|string',
            'alamat' => 'nullable|string',
            'is_member' => 'boolean',
        ]);

        $user = User::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'peran' => $request->peran,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
            'is_member' => $request->is_member ?? false,
        ]);

        return response()->json([
            'success' => true,
            'data' => $user,
            'message' => 'User berhasil dibuat'
        ], 201);
    }

    public function show(User $user)
    {
        return response()->json([
            'success' => true,
            'data' => $user,
            'message' => 'Detail user berhasil diambil'
        ]);
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'nama' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => ['sometimes', 'confirmed', Rules\Password::defaults()],
            'peran' => 'sometimes|required|in:pembeli,penjual,admin',
            'no_hp' => 'nullable|string',
            'alamat' => 'nullable|string',
            'is_member' => 'sometimes|boolean',
        ]);

        $data = $request->only(['nama', 'email', 'peran', 'no_hp', 'alamat', 'is_member']);

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return response()->json([
            'success' => true,
            'data' => $user,
            'message' => 'User berhasil diupdate'
        ]);
    }

    public function destroy(User $user)
    {
        // Prevent admin from deleting themselves
        if ($user->id === auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak dapat menghapus akun sendiri'
            ], 400);
        }

        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'User berhasil dihapus'
        ]);
    }

    public function makeMember(User $user)
    {
        $user->update([
            'is_member' => true,
            'member_since' => now(),
        ]);

        return response()->json([
            'success' => true,
            'data' => $user,
            'message' => 'User berhasil dijadikan member'
        ]);
    }

    public function removeMember(User $user)
    {
        $user->update([
            'is_member' => false,
            'member_since' => null,
        ]);

        return response()->json([
            'success' => true,
            'data' => $user,
            'message' => 'Status member berhasil dihapus'
        ]);
    }

    public function statistics()
    {
        $totalUsers = User::count();
        $totalPembeli = User::where('peran', 'pembeli')->count();
        $totalPenjual = User::where('peran', 'penjual')->count();
        $totalAdmin = User::where('peran', 'admin')->count();
        $totalMember = User::where('is_member', true)->count();

        return response()->json([
            'success' => true,
            'data' => [
                'total_users' => $totalUsers,
                'total_pembeli' => $totalPembeli,
                'total_penjual' => $totalPenjual,
                'total_admin' => $totalAdmin,
                'total_member' => $totalMember,
            ],
            'message' => 'Statistik users berhasil diambil'
        ]);
    }
}