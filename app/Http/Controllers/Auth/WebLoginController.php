<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WebLoginController extends Controller
{
    /**
     * Tampilkan halaman login untuk Penjual/Admin.
     * (Asumsi: Anda punya view terpisah dari modal login Pembeli)
     * @return \Illuminate\View\View
     */
    public function showLoginForm()
    {
        // Pastikan Anda memiliki file view ini, misalnya resources/views/auth/web-login.blade.php
        return view('auth.web-login');
    }

    /**
     * Proses login menggunakan Sesi/Cookie Laravel.
     * Hanya mengizinkan peran 'penjual' dan 'admin' untuk login di sini.
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function authenticate(Request $request)
    {
        // 1. Validasi Input
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // 2. Coba Autentikasi menggunakan Guard 'web' (default)
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::user();

            // 3. VALIDASI PERAN KRITIS: CEK ROLE
            if ($user->peran === 'pembeli') {
                // Jika Pembeli mencoba login di sini, segera logout dan kembalikan error
                Auth::logout();
                return back()->withInput()
                            ->withErrors([
                                'email' => 'Akun Pembeli harus login melalui halaman utama atau aplikasi.',
                            ]);
            }

            // 4. SUKSES: Redirect berdasarkan Peran
            if ($user->peran === 'admin') {
                // Redirect Admin ke dashboard admin
                return redirect()->intended(route('admin.dashboard'))
                                 ->with('success', 'Selamat datang kembali, Admin!');
            }

            if ($user->peran === 'penjual') {
                // Redirect Penjual ke dashboard penjual
                return redirect()->intended(route('seller.dashboard'))
                                 ->with('success', 'Login berhasil! Selamat menjual.');
            }
        }

        // 5. GAGAL: Kembali ke form dengan error
        return back()->withInput()
                     ->withErrors([
                         'email' => 'Email atau password salah. Silakan coba lagi.',
                     ]);
    }

    /**
     * Logout user web (Penjual/Admin) dan hapus sesi.
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Redirect kembali ke halaman login atau halaman utama
        return redirect(route('login'))
                       ->with('success', 'Anda telah berhasil logout.');
    }
}
