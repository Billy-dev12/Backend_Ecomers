@extends('dashboard.seller.layout')

@section('title', 'Dashboard Seller')

@section('content')
<div class="space-y-6">
  <!-- Welcome Section -->
  <div class="bg-gradient-to-r from-blue-600 to-purple-700 rounded-xl shadow-lg p-8 text-white">
    <h1 class="text-3xl font-bold mb-2">Selamat Datang di Dashboard Seller</h1>
    <p class="text-blue-100">Kelola toko dan produk Anda dengan mudah</p>
    <div class="mt-4 flex items-center space-x-2 bg-white/10 backdrop-blur-sm rounded-lg px-4 py-2 w-fit">
      <svg class="w-5 h-5 text-yellow-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
      </svg>
      <p class="text-sm text-blue-50">Semua data di halaman ini adalah milik Anda pribadi</p>
    </div>
  </div>

  <!-- Stats Cards -->
  <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- Total Produk -->
    <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-sm font-medium text-gray-600">Total Produk</p>
          <p class="text-3xl font-bold text-gray-900 mt-2" id="totalProduk">-</p>
        </div>
        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center">
          <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
          </svg>
        </div>
      </div>
      <p class="text-sm text-green-600 mt-4">
        <span class="font-semibold" id="produkTersedia">-</span> Tersedia
      </p>
    </div>

    <!-- Total Transaksi -->
    <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-sm font-medium text-gray-600">Total Transaksi</p>
          <p class="text-3xl font-bold text-gray-900 mt-2" id="totalTransaksi">-</p>
        </div>
        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center">
          <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
          </svg>
        </div>
      </div>
      <p class="text-sm text-blue-600 mt-4">
        <span class="font-semibold" id="transaksiSelesai">-</span> Selesai
      </p>
    </div>

    <!-- Total Pendapatan -->
    <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-sm font-medium text-gray-600">Total Pendapatan</p>
          <p class="text-2xl font-bold text-gray-900 mt-2" id="totalPendapatan">-</p>
        </div>
        <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center">
          <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
          </svg>
        </div>
      </div>
      <p class="text-sm text-gray-500 mt-4">Bulan ini</p>
    </div>
  </div>

  <!-- Quick Actions -->
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
    <a href="/dashboard/seller/produk/create" 
       class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow flex items-center space-x-4 group">
      <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center group-hover:bg-blue-200 transition-colors">
        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
      </div>
      <div>
        <p class="font-semibold text-gray-900">Tambah Produk</p>
        <p class="text-xs text-gray-500">Produk baru</p>
      </div>
    </a>

    <a href="/dashboard/seller/produk" 
       class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow flex items-center space-x-4 group">
      <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center group-hover:bg-green-200 transition-colors">
        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
        </svg>
      </div>
      <div>
        <p class="font-semibold text-gray-900">Kelola Produk</p>
        <p class="text-xs text-gray-500">Lihat semua</p>
      </div>
    </a>

    <a href="/dashboard/seller/transaksi" 
       class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow flex items-center space-x-4 group">
      <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center group-hover:bg-yellow-200 transition-colors">
        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
        </svg>
      </div>
      <div>
        <p class="font-semibold text-gray-900">Transaksi</p>
        <p class="text-xs text-gray-500">Kelola pesanan</p>
      </div>
    </a>

    <a href="/dashboard/seller/statistik" 
       class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow flex items-center space-x-4 group">
      <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center group-hover:bg-purple-200 transition-colors">
        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
        </svg>
      </div>
      <div>
        <p class="font-semibold text-gray-900">Statistik</p>
        <p class="text-xs text-gray-500">Lihat laporan</p>
      </div>
    </a>
  </div>

  <!-- Recent Products -->
  <div class="bg-white rounded-xl shadow-lg p-6">
    <div class="flex items-center justify-between mb-6">
      <div>
        <h2 class="text-xl font-bold text-gray-900">Produk Terbaru Anda</h2>
        <p class="text-sm text-gray-500 mt-1">Hanya menampilkan produk yang Anda jual</p>
      </div>
      <a href="/dashboard/seller/produk" class="text-blue-600 hover:text-blue-700 font-semibold text-sm">
        Lihat Semua →
      </a>
    </div>
    
    <div id="recentProdukLoading" class="text-center py-8">
      <div class="inline-block w-8 h-8 border-4 border-blue-600 border-t-transparent rounded-full animate-spin"></div>
    </div>

    <div id="recentProdukList" class="hidden grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
      <!-- Recent products will be loaded here -->
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
// Load Dashboard Stats
async function loadStats() {
  try {
    // Load Product Statistics
    console.log('🔄 Loading product statistics...');
    try {
      const produkData = await apiCall('produk/statistics');
      console.log('✅ Product statistics loaded:', produkData);
      
      if (produkData.success && produkData.data) {
        document.getElementById('totalProduk').textContent = produkData.data.total_produk || 0;
        document.getElementById('produkTersedia').textContent = produkData.data.produk_tersedia || 0;
      }
    } catch (error) {
      console.error('❌ Error loading product statistics:', error);
      showToast('Gagal memuat statistik produk: ' + error.message, 'error');
      document.getElementById('totalProduk').textContent = '0';
      document.getElementById('produkTersedia').textContent = '0';
    }

    // Load Recent Products
    console.log('🔄 Loading recent products...');
    try {
      const recentData = await apiCall('produk?per_page=4');
      console.log('✅ Recent products loaded:', recentData);
      
      if (recentData.success && recentData.data && recentData.data.data) {
        renderRecentProducts(recentData.data.data);
      }
    } catch (error) {
      console.error('❌ Error loading recent products:', error);
      showToast('Gagal memuat produk terbaru: ' + error.message, 'error');
      document.getElementById('recentProdukLoading').classList.add('hidden');
      document.getElementById('recentProdukList').innerHTML = '<p class="col-span-full text-center text-red-500">Gagal memuat produk</p>';
      document.getElementById('recentProdukList').classList.remove('hidden');
    }

    // Load Transaction Stats
    console.log('🔄 Loading transaction statistics...');
    try {
      const transaksiData = await apiCall('transaksi');
      console.log('✅ Transaction data loaded:', transaksiData);
      
      if (transaksiData.success && transaksiData.data) {
        const transactions = Array.isArray(transaksiData.data) ? transaksiData.data : transaksiData.data.data || [];
        const totalTransaksi = transactions.length || 0;
        const selesai = transactions.filter(t => t.status === 'selesai').length || 0;
        const pendapatan = transactions
          .filter(t => t.status === 'selesai')
          .reduce((sum, t) => sum + parseFloat(t.total || 0), 0);

        document.getElementById('totalTransaksi').textContent = totalTransaksi;
        document.getElementById('transaksiSelesai').textContent = selesai;
        document.getElementById('totalPendapatan').textContent = formatRupiah(pendapatan);
      }
    } catch (error) {
      console.error('❌ Error loading transactions:', error);
      // Set default values without showing error (optional feature)
      document.getElementById('totalTransaksi').textContent = '0';
      document.getElementById('transaksiSelesai').textContent = '0';
      document.getElementById('totalPendapatan').textContent = formatRupiah(0);
    }

  } catch (error) {
    console.error('❌ Critical error in loadStats:', error);
    showToast('Terjadi kesalahan saat memuat dashboard', 'error');
  }
}

// Render Recent Products
function renderRecentProducts(products) {
  const container = document.getElementById('recentProdukList');
  
  if (products.length === 0) {
    container.innerHTML = `
      <div class="col-span-full text-center py-8">
        <svg class="w-16 h-16 mx-auto text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
        </svg>
        <p class="mt-4 text-gray-500">Belum ada produk</p>
        <a href="/dashboard/seller/produk/create" class="inline-block mt-4 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
          Tambah Produk Pertama
        </a>
      </div>
    `;
    document.getElementById('recentProdukLoading').classList.add('hidden');
    container.classList.remove('hidden');
    return;
  }

  container.innerHTML = products.map(produk => {
    const imageSrc = produk.gambar 
      ? `/produk-images/${produk.gambar}` 
      : 'https://via.placeholder.com/400x300/e5e7eb/9ca3af?text=No+Image';
    
    const statusBadge = produk.stok > 0
      ? '<span class="px-2 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded-full">Tersedia</span>'
      : '<span class="px-2 py-1 bg-red-100 text-red-800 text-xs font-semibold rounded-full">Habis</span>';
    
    const kategoriNama = produk.kategori?.nama || 'Tanpa Kategori';
    
    return `
      <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition-shadow">
        <div class="relative h-40 bg-gray-200">
          <img src="${imageSrc}" alt="${produk.nama}" 
               class="w-full h-full object-cover"
               onerror="this.src='https://via.placeholder.com/400x300/e5e7eb/9ca3af?text=No+Image'">
          <div class="absolute top-2 right-2">
            ${statusBadge}
          </div>
          <div class="absolute top-2 left-2">
            <span class="px-2 py-1 bg-blue-600 text-white text-xs font-semibold rounded-full">
              ${kategoriNama}
            </span>
          </div>
        </div>
        <div class="p-4">
          <h3 class="font-bold text-gray-900 mb-1 truncate" title="${produk.nama}">${produk.nama}</h3>
          <p class="text-blue-600 font-bold text-lg">${formatRupiah(produk.harga)}</p>
          <p class="text-xs text-gray-500 mt-1">Stok: ${produk.stok}</p>
          <div class="mt-3 flex space-x-2">
            <a href="/dashboard/seller/produk/${produk.id}/edit" 
               class="flex-1 text-center px-3 py-2 bg-yellow-500 hover:bg-yellow-600 text-white text-sm rounded-lg transition-colors">
              Edit
            </a>
            <a href="/dashboard/seller/produk" 
               class="flex-1 text-center px-3 py-2 bg-blue-500 hover:bg-blue-600 text-white text-sm rounded-lg transition-colors">
              Kelola
            </a>
          </div>
        </div>
      </div>
    `;
  }).join('');

  document.getElementById('recentProdukLoading').classList.add('hidden');
  container.classList.remove('hidden');
}

// Initialize
window.addEventListener('DOMContentLoaded', () => {
  setTimeout(() => {
    loadStats();
  }, 100);
});
</script>
@endpush
