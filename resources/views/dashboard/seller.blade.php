<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Dashboard Seller - Tokoku</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body {
      font-family: 'Inter', sans-serif;
    }
    /* Toast animations */
    @keyframes slideInRight {
      from { transform: translateX(400px); opacity: 0; }
      to { transform: translateX(0); opacity: 1; }
    }
    .toast-enter {
      animation: slideInRight 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
    }
  </style>
</head>
<body class="bg-gray-50">

  <!-- Toast Container -->
  <div id="toastContainer" class="fixed top-4 right-4 z-50 space-y-3 max-w-sm w-full px-4"></div>

  <!-- Sidebar -->
  <aside class="fixed left-0 top-0 h-screen w-64 bg-gradient-to-b from-blue-600 to-purple-700 text-white shadow-2xl z-40">
    <div class="p-6">
      <div class="flex items-center space-x-3 mb-8">
        <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center">
          <span class="text-blue-600 font-bold text-lg">T</span>
        </div>
        <div>
          <h1 class="text-xl font-bold">Tokoku</h1>
          <p class="text-xs text-blue-200">Seller Dashboard</p>
        </div>
      </div>

      <!-- User Info -->
      <div class="bg-white/10 backdrop-blur-sm rounded-lg p-4 mb-6">
        <p class="text-sm text-blue-100">Seller</p>
        <p class="font-bold text-white" id="sidebarUserName">Loading...</p>
        <p class="text-xs text-blue-200 truncate" id="sidebarUserEmail">Loading...</p>
      </div>

      <!-- Navigation Menu -->
      <nav class="space-y-2">
        <a href="#" onclick="showSection('dashboard'); return false;" 
           class="nav-item active flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-white/10 transition-colors">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
          </svg>
          <span class="font-medium">Dashboard</span>
        </a>

        <a href="#" onclick="showSection('produk'); return false;" 
           class="nav-item flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-white/10 transition-colors">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
          </svg>
          <span class="font-medium">Produk Saya</span>
        </a>

        <a href="#" onclick="showSection('transaksi'); return false;" 
           class="nav-item flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-white/10 transition-colors">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
          </svg>
          <span class="font-medium">Transaksi</span>
        </a>

        <a href="#" onclick="showSection('statistik'); return false;" 
           class="nav-item flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-white/10 transition-colors">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
          </svg>
          <span class="font-medium">Statistik</span>
        </a>
      </nav>

      <!-- Logout Button -->
      <button onclick="handleLogout()" 
        class="mt-8 w-full flex items-center space-x-3 px-4 py-3 bg-red-500 hover:bg-red-600 rounded-lg transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
        </svg>
        <span class="font-medium">Logout</span>
      </button>
    </div>
  </aside>

  <!-- Main Content -->
  <main class="ml-64 p-8">
    
    <!-- Dashboard Section -->
    <section id="dashboard-section" class="content-section">
      <div class="mb-8">
        <h2 class="text-3xl font-bold text-gray-900 mb-2">Dashboard</h2>
        <p class="text-gray-600">Selamat datang kembali! Kelola toko Anda dengan mudah</p>
      </div>

      <!-- Stats Cards -->
      <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm text-gray-600 mb-1">Total Produk</p>
              <p class="text-2xl font-bold text-gray-900" id="totalProduk">0</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
              <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
              </svg>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm text-gray-600 mb-1">Total Transaksi</p>
              <p class="text-2xl font-bold text-gray-900" id="totalTransaksi">0</p>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
              <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
              </svg>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
          <div>
            <p class="text-sm text-gray-600 mb-1">Total Pendapatan</p>
            <p class="text-2xl font-bold text-gray-900" id="totalPendapatan">Rp 0</p>
          </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
          <div>
            <p class="text-sm text-gray-600 mb-1">Transaksi Pending</p>
            <p class="text-2xl font-bold text-orange-600" id="transaksiPending">0</p>
          </div>
        </div>
      </div>

      <!-- Recent Transactions -->
      <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex justify-between items-center mb-4">
          <h3 class="text-lg font-bold text-gray-900">Transaksi Terbaru</h3>
          <button onclick="showSection('transaksi')" class="text-sm text-blue-600 hover:text-blue-700 font-medium">Lihat Semua</button>
        </div>
        <div id="recentTransactionsList" class="space-y-3">
          <div class="text-center py-8 text-gray-500">Loading...</div>
        </div>
      </div>
    </section>

    <!-- Produk Section -->
    <section id="produk-section" class="content-section hidden">
      <div class="mb-8 flex justify-between items-center">
        <div>
          <h2 class="text-3xl font-bold text-gray-900 mb-2">Produk Saya</h2>
          <p class="text-gray-600">Kelola semua produk yang Anda jual</p>
        </div>
        <button onclick="showModalTambahProduk()" 
          class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold shadow-lg transition-colors flex items-center space-x-2">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
          </svg>
          <span>Tambah Produk</span>
        </button>
      </div>

      <!-- Product List -->
      <div id="produkList" class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="col-span-3 text-center py-12 text-gray-500">Loading produk...</div>
      </div>
    </section>

    <!-- Transaksi Section -->
    <section id="transaksi-section" class="content-section hidden">
      <div class="mb-8">
        <h2 class="text-3xl font-bold text-gray-900 mb-2">Transaksi</h2>
        <p class="text-gray-600">Kelola semua transaksi penjualan Anda</p>
      </div>

      <!-- Filter Tabs -->
      <div class="bg-white rounded-xl shadow-sm p-4 mb-6 border border-gray-100">
        <div class="flex space-x-4">
          <button onclick="filterTransaksi('semua')" class="filter-tab active px-4 py-2 rounded-lg font-medium">Semua</button>
          <button onclick="filterTransaksi('pending')" class="filter-tab px-4 py-2 rounded-lg font-medium">Pending</button>
          <button onclick="filterTransaksi('diproses')" class="filter-tab px-4 py-2 rounded-lg font-medium">Diproses</button>
          <button onclick="filterTransaksi('dikirim')" class="filter-tab px-4 py-2 rounded-lg font-medium">Dikirim</button>
          <button onclick="filterTransaksi('selesai')" class="filter-tab px-4 py-2 rounded-lg font-medium">Selesai</button>
        </div>
      </div>

      <!-- Transaction List -->
      <div id="transaksiList" class="space-y-4">
        <div class="text-center py-12 text-gray-500">Loading transaksi...</div>
      </div>
    </section>

    <!-- Statistik Section -->
    <section id="statistik-section" class="content-section hidden">
      <div class="mb-8">
        <h2 class="text-3xl font-bold text-gray-900 mb-2">Statistik Penjualan</h2>
        <p class="text-gray-600">Lihat performa toko Anda</p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Sales Report -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
          <h3 class="text-lg font-bold text-gray-900 mb-4">Laporan Penjualan</h3>
          <div id="salesReportData">Loading...</div>
        </div>

        <!-- Transaction Stats -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
          <h3 class="text-lg font-bold text-gray-900 mb-4">Statistik Transaksi</h3>
          <div id="transactionStatsData">Loading...</div>
        </div>
      </div>
    </section>

  </main>

  <!-- JavaScript -->
  <script>
    let authToken = '';
    let userData = {};
    let currentFilter = 'semua';

    // Toast Notification
    function showToast(message, type = 'success') {
      const container = document.getElementById('toastContainer');
      const toast = document.createElement('div');
      toast.className = `toast-enter rounded-lg shadow-2xl border-2 p-4 flex items-start space-x-3 ${
        type === 'success' ? 'bg-green-50 border-green-400' : 'bg-red-50 border-red-400'
      }`;
      
      const icon = type === 'success' 
        ? `<svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>`
        : `<svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>`;
      
      toast.innerHTML = `${icon}<div class="flex-1"><p class="font-bold text-sm ${type === 'success' ? 'text-green-900' : 'text-red-900'}">${type === 'success' ? '✓ Berhasil' : '⚠ Error'}</p><p class="text-sm">${message}</p></div>`;
      container.appendChild(toast);
      setTimeout(() => toast.remove(), 5000);
    }

    // API Helper
    async function apiCall(endpoint, method = 'GET', body = null) {
      const options = {
        method,
        headers: {
          'Accept': 'application/json',
          'Authorization': `Bearer ${authToken}`,
          'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
      };

      if (body) {
        options.headers['Content-Type'] = 'application/json';
        options.body = JSON.stringify(body);
      }

      const response = await fetch(`/api/penjual/${endpoint}`, options);
      const data = await response.json();
      
      if (!response.ok) throw new Error(data.message || 'Request failed');
      return data;
    }

    // Section Navigation
    function showSection(section) {
      document.querySelectorAll('.content-section').forEach(s => s.classList.add('hidden'));
      document.getElementById(`${section}-section`).classList.remove('hidden');
      
      document.querySelectorAll('.nav-item').forEach(item => item.classList.remove('active', 'bg-white/20'));
      event.target.closest('.nav-item').classList.add('active', 'bg-white/20');

      if (section === 'produk') loadProduk();
      if (section === 'transaksi') loadTransaksi();
      if (section === 'statistik') loadStatistik();
    }

    // Load Dashboard Data
    async function loadDashboard() {
      try {
        // Load produk count
        const produkData = await apiCall('produk');
        document.getElementById('totalProduk').textContent = produkData.data?.length || 0;

        // Load transaksi
        const transaksiData = await apiCall('transaksi');
        const transaksi = transaksiData.data || [];
        document.getElementById('totalTransaksi').textContent = transaksi.length;
        
        // Hitung pending
        const pending = transaksi.filter(t => t.status_pengiriman === 'pending').length;
        document.getElementById('transaksiPending').textContent = pending;

        // Hitung total pendapatan
        const totalPendapatan = transaksi.reduce((sum, t) => sum + (parseFloat(t.total_harga) || 0), 0);
        document.getElementById('totalPendapatan').textContent = formatRupiah(totalPendapatan);

        // Load recent transactions
        loadRecentTransactions(transaksi.slice(0, 5));
      } catch (error) {
        console.error('Error loading dashboard:', error);
      }
    }

    // Load Recent Transactions
    function loadRecentTransactions(transactions) {
      const container = document.getElementById('recentTransactionsList');
      
      if (!transactions || transactions.length === 0) {
        container.innerHTML = '<div class="text-center py-8 text-gray-500">Belum ada transaksi</div>';
        return;
      }

      container.innerHTML = transactions.map(t => `
        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
          <div class="flex-1">
            <p class="font-semibold text-gray-900">Order #${t.id}</p>
            <p class="text-sm text-gray-600">${new Date(t.created_at).toLocaleDateString('id-ID')}</p>
          </div>
          <div class="text-right">
            <p class="font-bold text-gray-900">${formatRupiah(t.total_harga)}</p>
            <span class="inline-block px-2 py-1 text-xs rounded-full ${getStatusColor(t.status_pengiriman)}">
              ${t.status_pengiriman}
            </span>
          </div>
        </div>
      `).join('');
    }

    // Load Produk
    async function loadProduk() {
      const container = document.getElementById('produkList');
      container.innerHTML = '<div class="col-span-3 text-center py-12">Loading...</div>';

      try {
        const response = await apiCall('produk');
        const produk = response.data || [];

        if (produk.length === 0) {
          container.innerHTML = `
            <div class="col-span-3 text-center py-12">
              <svg class="w-20 h-20 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
              </svg>
              <p class="font-semibold text-gray-700 mb-2">Belum Ada Produk</p>
              <p class="text-gray-500 mb-4">Mulai tambahkan produk pertama Anda</p>
              <button onclick="showModalTambahProduk()" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Tambah Produk
              </button>
            </div>
          `;
          return;
        }

        container.innerHTML = produk.map(p => `
          <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-shadow">
            <div class="aspect-square bg-gray-200 flex items-center justify-center">
              ${p.gambar_produk ? 
                `<img src="${p.gambar_produk}" alt="${p.nama_produk}" class="w-full h-full object-cover">` :
                `<svg class="w-20 h-20 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>`
              }
            </div>
            <div class="p-4">
              <h3 class="font-bold text-gray-900 mb-1 truncate">${p.nama_produk}</h3>
              <p class="text-blue-600 font-bold mb-2">${formatRupiah(p.harga)}</p>
              <p class="text-sm text-gray-600 mb-3">Stok: ${p.stok}</p>
              <div class="flex space-x-2">
                <button onclick="editProduk(${p.id})" class="flex-1 px-3 py-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 text-sm font-medium">
                  Edit
                </button>
                <button onclick="deleteProduk(${p.id})" class="flex-1 px-3 py-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 text-sm font-medium">
                  Hapus
                </button>
              </div>
            </div>
          </div>
        `).join('');
      } catch (error) {
        showToast(error.message, 'error');
        container.innerHTML = '<div class="col-span-3 text-center py-12 text-red-600">Error loading produk</div>';
      }
    }

    // Load Transaksi
    async function loadTransaksi(filter = 'semua') {
      const container = document.getElementById('transaksiList');
      container.innerHTML = '<div class="text-center py-12">Loading...</div>';

      try {
        const response = await apiCall('transaksi');
        let transaksi = response.data || [];

        if (filter !== 'semua') {
          transaksi = transaksi.filter(t => t.status_pengiriman === filter);
        }

        if (transaksi.length === 0) {
          container.innerHTML = '<div class="text-center py-12 text-gray-500">Tidak ada transaksi</div>';
          return;
        }

        container.innerHTML = transaksi.map(t => `
          <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex justify-between items-start mb-4">
              <div>
                <h3 class="font-bold text-gray-900 text-lg">Order #${t.id}</h3>
                <p class="text-sm text-gray-600">${new Date(t.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' })}</p>
              </div>
              <span class="px-3 py-1 rounded-full text-sm font-semibold ${getStatusColor(t.status_pengiriman)}">
                ${t.status_pengiriman}
              </span>
            </div>
            <div class="border-t pt-4">
              <p class="text-2xl font-bold text-gray-900 mb-4">${formatRupiah(t.total_harga)}</p>
              <div class="flex space-x-2">
                <button onclick="updateStatusPengiriman(${t.id}, '${getNextStatus(t.status_pengiriman)}')" 
                  class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm font-medium ${t.status_pengiriman === 'selesai' ? 'hidden' : ''}">
                  Update ke ${getNextStatus(t.status_pengiriman)}
                </button>
                <button onclick="viewDetailTransaksi(${t.id})" 
                  class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 text-sm font-medium">
                  Detail
                </button>
              </div>
            </div>
          </div>
        `).join('');
      } catch (error) {
        showToast(error.message, 'error');
      }
    }

    // Load Statistik
    async function loadStatistik() {
      try {
        const statsResponse = await apiCall('transaksi-statistics');
        const salesResponse = await apiCall('sales-report');

        document.getElementById('transactionStatsData').innerHTML = `
          <div class="space-y-3">
            <div class="flex justify-between items-center p-3 bg-blue-50 rounded-lg">
              <span class="text-sm text-gray-700">Total Transaksi</span>
              <span class="font-bold text-gray-900">${statsResponse.data?.total_transaksi || 0}</span>
            </div>
            <div class="flex justify-between items-center p-3 bg-green-50 rounded-lg">
              <span class="text-sm text-gray-700">Transaksi Selesai</span>
              <span class="font-bold text-gray-900">${statsResponse.data?.transaksi_selesai || 0}</span>
            </div>
            <div class="flex justify-between items-center p-3 bg-yellow-50 rounded-lg">
              <span class="text-sm text-gray-700">Pending</span>
              <span class="font-bold text-gray-900">${statsResponse.data?.transaksi_pending || 0}</span>
            </div>
          </div>
        `;

        document.getElementById('salesReportData').innerHTML = `
          <div class="space-y-3">
            <div class="p-3 bg-purple-50 rounded-lg">
              <p class="text-sm text-gray-700 mb-1">Total Penjualan</p>
              <p class="text-2xl font-bold text-gray-900">${formatRupiah(salesResponse.data?.total_penjualan || 0)}</p>
            </div>
            <div class="p-3 bg-indigo-50 rounded-lg">
              <p class="text-sm text-gray-700 mb-1">Rata-rata per Transaksi</p>
              <p class="text-xl font-bold text-gray-900">${formatRupiah(salesResponse.data?.rata_rata || 0)}</p>
            </div>
          </div>
        `;
      } catch (error) {
        showToast(error.message, 'error');
      }
    }

    // Update Status Pengiriman
    async function updateStatusPengiriman(transaksiId, newStatus) {
      if (!confirm(`Update status ke "${newStatus}"?`)) return;

      try {
        await apiCall(`transaksi/${transaksiId}/status-pengiriman`, 'PUT', { status_pengiriman: newStatus });
        showToast('Status berhasil diupdate!', 'success');
        loadTransaksi(currentFilter);
        loadDashboard();
      } catch (error) {
        showToast(error.message, 'error');
      }
    }

    // Delete Produk
    async function deleteProduk(produkId) {
      if (!confirm('Yakin ingin menghapus produk ini?')) return;

      try {
        await apiCall(`produk/${produkId}`, 'DELETE');
        showToast('Produk berhasil dihapus!', 'success');
        loadProduk();
        loadDashboard();
      } catch (error) {
        showToast(error.message, 'error');
      }
    }

    // Filter Transaksi
    function filterTransaksi(status) {
      currentFilter = status;
      document.querySelectorAll('.filter-tab').forEach(tab => {
        tab.classList.remove('bg-blue-600', 'text-white');
        tab.classList.add('text-gray-600');
      });
      event.target.classList.add('bg-blue-600', 'text-white');
      event.target.classList.remove('text-gray-600');
      loadTransaksi(status);
    }

    // Helper Functions
    function formatRupiah(amount) {
      return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(amount);
    }

    function getStatusColor(status) {
      const colors = {
        'pending': 'bg-yellow-100 text-yellow-800',
        'diproses': 'bg-blue-100 text-blue-800',
        'dikirim': 'bg-purple-100 text-purple-800',
        'selesai': 'bg-green-100 text-green-800',
        'dibatalkan': 'bg-red-100 text-red-800'
      };
      return colors[status] || 'bg-gray-100 text-gray-800';
    }

    function getNextStatus(currentStatus) {
      const flow = { 'pending': 'diproses', 'diproses': 'dikirim', 'dikirim': 'selesai', 'selesai': 'selesai' };
      return flow[currentStatus] || currentStatus;
    }

    function showModalTambahProduk() {
      alert('Modal tambah produk akan dibuat. Untuk sementara, gunakan API tools atau Postman untuk menambah produk.');
    }

    function editProduk(id) {
      alert(`Edit produk ${id} - fitur akan dikembangkan`);
    }

    function viewDetailTransaksi(id) {
      alert(`Detail transaksi ${id} - fitur akan dikembangkan`);
    }

    // Logout
    async function handleLogout() {
      if (!confirm('Yakin ingin logout?')) return;

      try {
        await fetch('/api/logout', {
          method: 'POST',
          headers: {
            'Accept': 'application/json',
            'Authorization': `Bearer ${authToken}`,
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
          }
        });
      } catch (error) {
        console.error('Logout error:', error);
      } finally {
        localStorage.clear();
        window.location.href = '/auth';
      }
    }

    // Initialize
    window.addEventListener('DOMContentLoaded', () => {
      authToken = localStorage.getItem('auth_token');
      const userStr = localStorage.getItem('user');

      if (!authToken || !userStr) {
        window.location.href = '/auth';
        return;
      }

      try {
        userData = JSON.parse(userStr);
        
        if (userData.peran !== 'penjual') {
          alert('Akses ditolak! Halaman ini hanya untuk Seller.');
          localStorage.clear();
          window.location.href = '/auth';
          return;
        }

        document.getElementById('sidebarUserName').textContent = userData.nama;
        document.getElementById('sidebarUserEmail').textContent = userData.email;

        loadDashboard();
      } catch (error) {
        console.error('Init error:', error);
        localStorage.clear();
        window.location.href = '/auth';
      }
    });
  </script>
</body>
</html>
