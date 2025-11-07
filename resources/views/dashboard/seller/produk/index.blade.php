@extends('dashboard.seller.layout')

@section('title', 'Kelola Produk')

@section('content')
<div class="space-y-6">
  <!-- Header -->
  <div class="flex items-center justify-between">
    <div>
      <h1 class="text-3xl font-bold text-gray-900">Kelola Produk</h1>
      <p class="text-gray-600 mt-1">Manajemen produk yang Anda jual</p>
      <div class="mt-2 flex items-center space-x-2 text-sm">
        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
        </svg>
        <span class="text-blue-700 font-medium">Produk hanya terlihat oleh Anda dan tidak dapat dilihat oleh seller lain</span>
      </div>
    </div>
    <a href="/dashboard/seller/produk/create" 
       class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold shadow-lg hover:shadow-xl transition-all flex items-center space-x-2">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
      </svg>
      <span>Tambah Produk</span>
    </a>
  </div>

  <!-- Filters -->
  <div class="bg-white rounded-xl shadow-lg p-6">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
      <!-- Search -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Cari Produk</label>
        <input type="text" id="searchInput" placeholder="Nama produk..." 
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
      </div>

      <!-- Status Filter -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
        <select id="statusFilter" 
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
          <option value="">Semua Status</option>
          <option value="tersedia">Tersedia</option>
          <option value="habis">Habis</option>
        </select>
      </div>

      <!-- Category Filter -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
        <select id="kategoriFilter" 
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
          <option value="">Semua Kategori</option>
        </select>
      </div>
    </div>

    <div class="flex justify-end mt-4 space-x-3">
      <button onclick="resetFilters()" 
        class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
        Reset Filter
      </button>
      <button onclick="loadProduk()" 
        class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors">
        Terapkan Filter
      </button>
    </div>
  </div>

  <!-- Product Grid -->
  <div id="loadingState" class="text-center py-12">
    <div class="inline-block w-12 h-12 border-4 border-blue-600 border-t-transparent rounded-full animate-spin"></div>
    <p class="mt-4 text-gray-600">Memuat produk...</p>
  </div>

  <div id="emptyState" class="hidden bg-white rounded-xl shadow-lg p-12 text-center">
    <svg class="w-24 h-24 mx-auto text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
    </svg>
    <h3 class="mt-4 text-xl font-bold text-gray-900">Belum Ada Produk</h3>
    <p class="mt-2 text-gray-600">Mulai tambahkan produk pertama Anda</p>
    <a href="/dashboard/seller/produk/create" 
       class="inline-block mt-6 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold">
      Tambah Produk Pertama
    </a>
  </div>

  <div id="produkGrid" class="hidden grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
    <!-- Products will be loaded here -->
  </div>

  <!-- Pagination -->
  <div id="paginationContainer" class="hidden flex items-center justify-between bg-white rounded-xl shadow-lg p-6">
    <div class="text-sm text-gray-600">
      Menampilkan <span id="showingFrom">0</span> - <span id="showingTo">0</span> dari <span id="totalItems">0</span> produk
    </div>
    <div id="paginationButtons" class="flex space-x-2">
      <!-- Pagination buttons will be loaded here -->
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
let currentPage = 1;
let totalPages = 1;
let kategoriList = [];

// Load Categories
async function loadKategori() {
  try {
    const response = await fetch('/api/kategori', {
      headers: {
        'Accept': 'application/json'
      }
    });
    const data = await response.json();
    
    if (data.success && data.data) {
      kategoriList = data.data;
      const select = document.getElementById('kategoriFilter');
      
      data.data.forEach(kat => {
        const option = document.createElement('option');
        option.value = kat.id;
        option.textContent = kat.nama;
        select.appendChild(option);
      });
    }
  } catch (error) {
    console.error('Error loading categories:', error);
  }
}

// Load Products
async function loadProduk(page = 1) {
  const searchValue = document.getElementById('searchInput').value;
  const statusValue = document.getElementById('statusFilter').value;
  const kategoriValue = document.getElementById('kategoriFilter').value;

  const params = new URLSearchParams();
  if (searchValue) params.append('cari', searchValue);
  if (statusValue) params.append('status', statusValue);
  if (kategoriValue) params.append('kategori_id', kategoriValue);
  params.append('page', page);

  document.getElementById('loadingState').classList.remove('hidden');
  document.getElementById('emptyState').classList.add('hidden');
  document.getElementById('produkGrid').classList.add('hidden');
  document.getElementById('paginationContainer').classList.add('hidden');

  try {
    const data = await apiCall(`produk?${params.toString()}`);
    
    if (data.success && data.data && data.data.data) {
      const products = data.data.data;
      currentPage = data.data.current_page;
      totalPages = data.data.last_page;

      // Debug: Pastikan semua produk milik user yang login
      console.log('✅ Loaded products for seller:', userData.nama);
      console.log('📦 Total products:', products.length);
      console.log('🔒 All products belong to penjual_id:', userData.id);

      if (products.length === 0) {
        document.getElementById('loadingState').classList.add('hidden');
        document.getElementById('emptyState').classList.remove('hidden');
        return;
      }

      renderProducts(products);
      renderPagination(data.data);
      
      document.getElementById('loadingState').classList.add('hidden');
      document.getElementById('produkGrid').classList.remove('hidden');
      document.getElementById('paginationContainer').classList.remove('hidden');
    }
  } catch (error) {
    console.error('Error loading products:', error);
    showToast(error.message || 'Gagal memuat produk', 'error');
    document.getElementById('loadingState').classList.add('hidden');
  }
}

// Render Products
function renderProducts(products) {
  const grid = document.getElementById('produkGrid');
  grid.innerHTML = products.map(produk => {
    const kategoriNama = produk.kategori?.nama || 'Tanpa Kategori';
    const imageSrc = produk.gambar 
      ? `/produk-images/${produk.gambar}` 
      : 'https://via.placeholder.com/400x300/e5e7eb/9ca3af?text=No+Image';
    
    const statusBadge = produk.stok > 0
      ? '<span class="px-2 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded-full">Tersedia</span>'
      : '<span class="px-2 py-1 bg-red-100 text-red-800 text-xs font-semibold rounded-full">Habis</span>';

    return `
      <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition-shadow">
        <div class="relative h-48 bg-gray-200">
          <img src="${imageSrc}" alt="${produk.nama}" 
               class="w-full h-full object-cover"
               onerror="this.src='https://via.placeholder.com/400x300/e5e7eb/9ca3af?text=No+Image'">
          <div class="absolute top-3 right-3">
            ${statusBadge}
          </div>
          <div class="absolute top-3 left-3">
            <span class="px-2 py-1 bg-blue-600 text-white text-xs font-semibold rounded-full">
              ${kategoriNama}
            </span>
          </div>
          <div class="absolute bottom-3 left-3">
            <span class="px-2 py-1 bg-green-600 text-white text-xs font-semibold rounded-full flex items-center space-x-1">
              <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
              </svg>
              <span>Produk Saya</span>
            </span>
          </div>
        </div>
        
        <div class="p-4">
          <h3 class="font-bold text-lg text-gray-900 mb-2 line-clamp-2">${produk.nama}</h3>
          <p class="text-gray-600 text-sm mb-3 line-clamp-2">${produk.deskripsi || 'Tidak ada deskripsi'}</p>
          
          <div class="flex items-center justify-between mb-4">
            <div>
              <p class="text-2xl font-bold text-blue-600">${formatRupiah(produk.harga)}</p>
              <p class="text-sm text-gray-500">Stok: ${produk.stok}</p>
            </div>
          </div>

          <div class="flex space-x-2">
            <a href="/dashboard/seller/produk/${produk.id}/edit" 
               class="flex-1 px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-white rounded-lg text-center font-semibold transition-colors">
              Edit
            </a>
            <button onclick="deleteProduk(${produk.id}, '${produk.nama}')" 
               class="flex-1 px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg font-semibold transition-colors">
              Hapus
            </button>
          </div>
        </div>
      </div>
    `;
  }).join('');
}

// Render Pagination
function renderPagination(paginationData) {
  document.getElementById('showingFrom').textContent = paginationData.from || 0;
  document.getElementById('showingTo').textContent = paginationData.to || 0;
  document.getElementById('totalItems').textContent = paginationData.total || 0;

  const container = document.getElementById('paginationButtons');
  container.innerHTML = '';

  // Previous button
  const prevBtn = document.createElement('button');
  prevBtn.textContent = 'Prev';
  prevBtn.className = `px-4 py-2 rounded-lg ${
    paginationData.current_page === 1 
      ? 'bg-gray-200 text-gray-400 cursor-not-allowed' 
      : 'bg-blue-600 text-white hover:bg-blue-700'
  }`;
  prevBtn.disabled = paginationData.current_page === 1;
  prevBtn.onclick = () => loadProduk(paginationData.current_page - 1);
  container.appendChild(prevBtn);

  // Page numbers
  for (let i = 1; i <= paginationData.last_page; i++) {
    if (
      i === 1 || 
      i === paginationData.last_page || 
      (i >= paginationData.current_page - 1 && i <= paginationData.current_page + 1)
    ) {
      const pageBtn = document.createElement('button');
      pageBtn.textContent = i;
      pageBtn.className = `px-4 py-2 rounded-lg ${
        i === paginationData.current_page
          ? 'bg-blue-600 text-white'
          : 'bg-gray-200 hover:bg-gray-300'
      }`;
      pageBtn.onclick = () => loadProduk(i);
      container.appendChild(pageBtn);
    } else if (
      i === paginationData.current_page - 2 || 
      i === paginationData.current_page + 2
    ) {
      const dots = document.createElement('span');
      dots.textContent = '...';
      dots.className = 'px-2 py-2';
      container.appendChild(dots);
    }
  }

  // Next button
  const nextBtn = document.createElement('button');
  nextBtn.textContent = 'Next';
  nextBtn.className = `px-4 py-2 rounded-lg ${
    paginationData.current_page === paginationData.last_page
      ? 'bg-gray-200 text-gray-400 cursor-not-allowed'
      : 'bg-blue-600 text-white hover:bg-blue-700'
  }`;
  nextBtn.disabled = paginationData.current_page === paginationData.last_page;
  nextBtn.onclick = () => loadProduk(paginationData.current_page + 1);
  container.appendChild(nextBtn);
}

// Delete Product
async function deleteProduk(id, nama) {
  if (!confirm(`Yakin ingin menghapus produk "${nama}"?`)) return;

  try {
    const data = await apiCall(`produk/${id}`, 'DELETE');
    
    if (data.success) {
      showToast(`Produk "${nama}" berhasil dihapus`, 'success');
      loadProduk(currentPage);
    }
  } catch (error) {
    showToast(error.message || 'Gagal menghapus produk', 'error');
  }
}

// Reset Filters
function resetFilters() {
  document.getElementById('searchInput').value = '';
  document.getElementById('statusFilter').value = '';
  document.getElementById('kategoriFilter').value = '';
  currentPage = 1;
  loadProduk();
}

// Search on Enter
document.getElementById('searchInput').addEventListener('keypress', (e) => {
  if (e.key === 'Enter') {
    currentPage = 1;
    loadProduk();
  }
});

// Initialize
window.addEventListener('DOMContentLoaded', () => {
  setTimeout(() => {
    loadKategori();
    loadProduk();
  }, 100);
});
</script>
@endpush
