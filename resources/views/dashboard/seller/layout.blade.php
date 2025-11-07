<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Dashboard') - Tokoku Seller</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body {
      font-family: 'Inter', sans-serif;
    }
    @keyframes slideInRight {
      from { transform: translateX(400px); opacity: 0; }
      to { transform: translateX(0); opacity: 1; }
    }
    .toast-enter {
      animation: slideInRight 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
    }
  </style>
  @stack('styles')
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
        <a href="/dashboard/seller" 
           class="nav-item flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-white/10 transition-colors {{ request()->is('dashboard/seller') && !request()->is('dashboard/seller/*') ? 'bg-white/20' : '' }}">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
          </svg>
          <span class="font-medium">Dashboard</span>
        </a>

        <a href="/dashboard/seller/produk" 
           class="nav-item flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-white/10 transition-colors {{ request()->is('dashboard/seller/produk*') ? 'bg-white/20' : '' }}">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
          </svg>
          <span class="font-medium">Produk Saya</span>
        </a>

        <a href="/dashboard/seller/transaksi" 
           class="nav-item flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-white/10 transition-colors {{ request()->is('dashboard/seller/transaksi*') ? 'bg-white/20' : '' }}">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
          </svg>
          <span class="font-medium">Transaksi</span>
        </a>

        <a href="/dashboard/seller/statistik" 
           class="nav-item flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-white/10 transition-colors {{ request()->is('dashboard/seller/statistik*') ? 'bg-white/20' : '' }}">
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
    @yield('content')
  </main>

  <!-- Common JavaScript -->
  <script>
    let authToken = '';
    let userData = {};

    // Toast Notification
    function showToast(message, type = 'success') {
      const container = document.getElementById('toastContainer');
      const toast = document.createElement('div');
      toast.className = `toast-enter rounded-lg shadow-2xl border-2 p-4 flex items-start space-x-3 ${
        type === 'success' ? 'bg-green-50 border-green-400' : 'bg-red-50 border-red-400'
      }`;
      
      const icon = type === 'success' 
        ? `<svg class="w-6 h-6 text-green-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>`
        : `<svg class="w-6 h-6 text-red-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>`;
      
      toast.innerHTML = `
        ${icon}
        <div class="flex-1">
          <p class="font-bold text-sm ${type === 'success' ? 'text-green-900' : 'text-red-900'}">
            ${type === 'success' ? '✓ Berhasil' : '⚠ Error'}
          </p>
          <p class="text-sm ${type === 'success' ? 'text-green-800' : 'text-red-800'}">${message}</p>
        </div>
        <button onclick="this.parentElement.remove()" class="text-gray-400 hover:text-gray-600 flex-shrink-0">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
          </svg>
        </button>
      `;
      
      container.appendChild(toast);
      setTimeout(() => toast.remove(), 5000);
    }

    // API Helper
    async function apiCall(endpoint, method = 'GET', body = null, isFormData = false) {
      const options = {
        method,
        headers: {
          'Accept': 'application/json',
          'Authorization': `Bearer ${authToken}`,
          'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
      };

      if (body) {
        if (isFormData) {
          options.body = body; // FormData untuk upload file
        } else {
          options.headers['Content-Type'] = 'application/json';
          options.body = JSON.stringify(body);
        }
      }

      const response = await fetch(`/api/penjual/${endpoint}`, options);
      const data = await response.json();
      
      if (!response.ok) throw new Error(data.message || 'Request failed');
      return data;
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

    // Format Rupiah
    function formatRupiah(amount) {
      return new Intl.NumberFormat('id-ID', { 
        style: 'currency', 
        currency: 'IDR', 
        minimumFractionDigits: 0 
      }).format(amount);
    }

    // Initialize Auth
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

      } catch (error) {
        console.error('Init error:', error);
        localStorage.clear();
        window.location.href = '/auth';
      }
    });
  </script>

  @stack('scripts')
</body>
</html>
