<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Dashboard untuk Seller
     */
    public function seller()
    {
        return view('dashboard.seller.index');
    }

    /**
     * Halaman List Produk Seller
     */
    public function produkIndex()
    {
        return view('dashboard.seller.produk.index');
    }

    /**
     * Halaman Tambah Produk
     */
    public function produkCreate()
    {
        return view('dashboard.seller.produk.create');
    }

    /**
     * Halaman Edit Produk
     */
    public function produkEdit($id)
    {
        return view('dashboard.seller.produk.edit', ['produkId' => $id]);
    }

    /**
     * Halaman Transaksi Seller
     */
    public function transaksiIndex()
    {
        return view('dashboard.seller.transaksi.index');
    }

    /**
     * Halaman Detail Transaksi Seller
     */
    public function transaksiDetail($transaksi)
    {
        return view('dashboard.seller.transaksi.detail', ['transaksiId' => $transaksi]);
    }

    /**
     * Halaman Statistik Seller
     */
    public function statistik()
    {
        return view('dashboard.seller.statistik.index');
    }

    /**
     * Dashboard untuk Buyer
     */
    public function buyer()
    {
        return view('dashboard.buyer');
    }

    /**
     * Dashboard umum (admin atau role lain)
     */
    public function index()
    {
        return view('dashboard.index');
    }

    // ==================== ADMIN METHODS ====================
    
    /**
     * Dashboard Admin
     */
    public function adminDashboard()
    {
        return view('admin.dashboard');
    }

    /**
     * Users Index
     */
    public function usersIndex()
    {
        return view('admin.users.index');
    }

    /**
     * Users Create
     */
    public function usersCreate()
    {
        return view('admin.users.create');
    }

    /**
     * Users Edit
     */
    public function usersEdit($id)
    {
        return view('admin.users.edit', ['userId' => $id]);
    }

    /**
     * Diskons Index
     */
    public function diskonsIndex()
    {
        return view('admin.diskons.index');
    }

    /**
     * Diskons Create
     */
    public function diskonsCreate()
    {
        return view('admin.diskons.create');
    }

    /**
     * Diskons Show
     */
    public function diskonsShow($id)
    {
        return view('admin.diskons.show', ['diskonId' => $id]);
    }

    /**
     * Diskons Edit
     */
    public function diskonsEdit($id)
    {
        return view('admin.diskons.edit', ['diskonId' => $id]);
    }

    /**
     * Kategoris Index
     */
    public function kategorisIndex()
    {
        return view('admin.kategoris.index');
    }

    /**
     * Kategoris Create
     */
    public function kategorisCreate()
    {
        return view('admin.kategoris.create');
    }

    /**
     * Kategoris Edit
     */
    public function kategorisEdit($id)
    {
        return view('admin.kategoris.edit', ['kategoriId' => $id]);
    }

    /**
     * Transaksi Admin Index
     */
    public function transaksiAdminIndex()
    {
        return view('admin.transaksi.index');
    }

    /**
     * Transaksi Admin Show
     */
    public function transaksiAdminShow($id)
    {
        return view('admin.transaksi.show', ['transaksiId' => $id]);
    }
}
