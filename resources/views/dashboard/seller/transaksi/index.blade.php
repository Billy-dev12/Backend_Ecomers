@extends('dashboard.seller.layout')

@section('title', 'Transaksi')

@section('content')
<div class="space-y-6">
  <!-- Header -->
  <div>
    <h1 class="text-3xl font-bold text-gray-900">Transaksi</h1>
    <p class="text-gray-600 mt-1">Kelola pesanan produk yang Anda jual</p>
    <div class="mt-2 flex items-center space-x-2 text-sm">
      <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
      </svg>
      <span class="text-blue-700 font-medium">Hanya menampilkan transaksi yang berisi produk Anda</span>
    </div>
  </div>

  <!-- Stats Cards -->
  <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
    <div class="bg-white rounded-lg shadow p-4">
      <p class="text-sm text-gray-600">Total Transaksi</p>
      <p class="text-2xl font-bold text-gray-900 mt-1" id="totalTransaksi">-</p>
    </div>
    <div class="bg-white rounded-lg shadow p-4">
      <p class="text-sm text-gray-600">Pending</p>
      <p class="text-2xl font-bold text-yellow-600 mt-1" id="transaksiPending">-</p>
    </div>
    <div class="bg-white rounded-lg shadow p-4">
      <p class="text-sm text-gray-600">Dibayar</p>
      <p class="text-2xl font-bold text-blue-600 mt-1" id="transaksiDibayar">-</p>
    </div>
    <div class="bg-white rounded-lg shadow p-4">
      <p class="text-sm text-gray-600">Selesai</p>
      <p class="text-2xl font-bold text-green-600 mt-1" id="transaksiSelesai">-</p>
    </div>
    <div class="bg-white rounded-lg shadow p-4">
      <p class="text-sm text-gray-600">Total Pendapatan</p>
      <p class="text-xl font-bold text-purple-600 mt-1" id="totalPendapatan">-</p>
    </div>
  </div>

  <!-- Filters -->
  <div class="bg-white rounded-xl shadow-lg p-6">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
        <select id="statusFilter" 
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
          <option value="">Semua Status</option>
          <option value="pending">Pending</option>
          <option value="dibayar">Dibayar</option>
          <option value="diproses">Diproses</option>
          <option value="dikirim">Dikirim</option>
          <option value="selesai">Selesai</option>
          <option value="dibatalkan">Dibatalkan</option>
        </select>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Mulai</label>
        <input type="date" id="tanggalMulai" 
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Akhir</label>
        <input type="date" id="tanggalAkhir" 
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
      </div>
    </div>

    <div class="flex justify-end mt-4 space-x-3">
      <button onclick="resetFilters()" 
        class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
        Reset
      </button>
      <button onclick="loadTransaksi()" 
        class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg">
        Terapkan Filter
      </button>
    </div>
  </div>

  <!-- Loading -->
  <div id="loadingState" class="text-center py-12">
    <div class="inline-block w-12 h-12 border-4 border-blue-600 border-t-transparent rounded-full animate-spin"></div>
    <p class="mt-4 text-gray-600">Memuat transaksi...</p>
  </div>

  <!-- Empty State -->
  <div id="emptyState" class="hidden bg-white rounded-xl shadow-lg p-12 text-center">
    <svg class="w-24 h-24 mx-auto text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
    </svg>
    <h3 class="mt-4 text-xl font-bold text-gray-900">Belum Ada Transaksi</h3>
    <p class="mt-2 text-gray-600">Transaksi akan muncul saat ada pembeli yang membeli produk Anda</p>
  </div>

  <!-- Transaction List -->
  <div id="transaksiList" class="hidden space-y-4">
    <!-- Transactions will be loaded here -->
  </div>

  <!-- Pagination -->
  <div id="paginationContainer" class="hidden flex items-center justify-between bg-white rounded-xl shadow-lg p-6">
    <div class="text-sm text-gray-600">
      Menampilkan <span id="showingFrom">0</span> - <span id="showingTo">0</span> dari <span id="totalItems">0</span> transaksi
    </div>
    <div id="paginationButtons" class="flex space-x-2"></div>
  </div>
</div>
@endsection

@push('scripts')
<script>
let currentPage = 1;

// Load Statistics
async function loadStats() {
  try {
    const data = await apiCall('transaksi-statistics');
    console.log('✅ Transaction statistics:', data);
    
    if (data.success && data.data) {
      document.getElementById('totalTransaksi').textContent = data.data.total_transaksi || 0;
      document.getElementById('transaksiPending').textContent = data.data.transaksi_pending || 0;
      document.getElementById('transaksiDibayar').textContent = data.data.transaksi_dibayar || 0;
      document.getElementById('transaksiSelesai').textContent = data.data.transaksi_selesai || 0;
      document.getElementById('totalPendapatan').textContent = data.data.total_pendapatan_format || 'Rp 0';
      
      console.log('💰 Total Pendapatan:', data.data.total_pendapatan_format, '(dari', data.data.transaksi_dibayar, 'dibayar +', data.data.transaksi_selesai, 'selesai)');
    }
  } catch (error) {
    console.error('❌ Error loading statistics:', error);
    showToast('Gagal memuat statistik: ' + error.message, 'error');
  }
}

// Load Transactions
async function loadTransaksi(page = 1) {
  const status = document.getElementById('statusFilter').value;
  const tanggalMulai = document.getElementById('tanggalMulai').value;
  const tanggalAkhir = document.getElementById('tanggalAkhir').value;

  const params = new URLSearchParams();
  if (status) params.append('status', status);
  if (tanggalMulai) params.append('tanggal_mulai', tanggalMulai);
  if (tanggalAkhir) params.append('tanggal_akhir', tanggalAkhir);
  params.append('page', page);

  document.getElementById('loadingState').classList.remove('hidden');
  document.getElementById('emptyState').classList.add('hidden');
  document.getElementById('transaksiList').classList.add('hidden');
  document.getElementById('paginationContainer').classList.add('hidden');

  try {
    const data = await apiCall(`transaksi?${params.toString()}`);
    console.log('✅ Transactions loaded:', data);
    
    if (data.success && data.data && data.data.data) {
      const transactions = data.data.data;
      currentPage = data.data.current_page;

      if (transactions.length === 0) {
        document.getElementById('loadingState').classList.add('hidden');
        document.getElementById('emptyState').classList.remove('hidden');
        return;
      }

      renderTransaksi(transactions);
      renderPagination(data.data);
      
      document.getElementById('loadingState').classList.add('hidden');
      document.getElementById('transaksiList').classList.remove('hidden');
      document.getElementById('paginationContainer').classList.remove('hidden');
    }
  } catch (error) {
    console.error('❌ Error loading transactions:', error);
    showToast(error.message || 'Gagal memuat transaksi', 'error');
    document.getElementById('loadingState').classList.add('hidden');
  }
}

// Render Transactions
function renderTransaksi(transactions) {
  const container = document.getElementById('transaksiList');
  
  container.innerHTML = transactions.map(t => {
    const statusColors = {
      'pending': 'bg-yellow-100 text-yellow-800',
      'dibayar': 'bg-blue-100 text-blue-800',
      'diproses': 'bg-purple-100 text-purple-800',
      'dikirim': 'bg-indigo-100 text-indigo-800',
      'selesai': 'bg-green-100 text-green-800',
      'dibatalkan': 'bg-red-100 text-red-800'
    };

    const statusText = {
      'pending': 'Menunggu Pembayaran',
      'dibayar': 'Sudah Dibayar',
      'diproses': 'Sedang Diproses',
      'dikirim': 'Dalam Pengiriman',
      'selesai': 'Selesai',
      'dibatalkan': 'Dibatalkan'
    };

    const tanggal = new Date(t.created_at).toLocaleDateString('id-ID', {
      day: 'numeric',
      month: 'long',
      year: 'numeric',
      hour: '2-digit',
      minute: '2-digit'
    });

    // Escape string untuk menghindari error dengan quote
    const alamatPengiriman = t.alamat_pengiriman ? String(t.alamat_pengiriman).replace(/'/g, "\\'").replace(/"/g, '\\"') : '';
    const namaPembeli = t.user?.nama ? String(t.user.nama).replace(/'/g, "\\'").replace(/"/g, '\\"') : 'N/A';

    return `
      <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow">
        <div class="flex items-start justify-between mb-4">
          <div>
            <div class="flex items-center space-x-3">
              <h3 class="text-lg font-bold text-gray-900">Transaksi #${t.id}</h3>
              <span class="px-3 py-1 ${statusColors[t.status] || 'bg-gray-100 text-gray-800'} text-xs font-semibold rounded-full">
                ${statusText[t.status] || t.status}
              </span>
            </div>
            <p class="text-sm text-gray-500 mt-1">
              <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
              </svg>
              ${tanggal}
            </p>
          </div>
          <div class="text-right">
            <p class="text-sm text-gray-600">Total untuk Anda</p>
            <p class="text-2xl font-bold text-blue-600">${formatRupiah(t.total_penjual || t.total)}</p>
          </div>
        </div>

        <div class="border-t pt-4 space-y-2">
          <div class="flex items-center text-sm">
            <svg class="w-5 h-5 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
            <span class="text-gray-600">Pembeli: <strong>${namaPembeli}</strong></span>
          </div>
          <div class="flex items-center text-sm">
            <svg class="w-5 h-5 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
            </svg>
            <span class="text-gray-600">Jumlah Produk Anda: <strong>${t.jumlah_produk_penjual || 0} item</strong></span>
          </div>
          ${alamatPengiriman ? `
            <div class="flex items-start text-sm">
              <svg class="w-5 h-5 text-gray-400 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
              </svg>
              <span class="text-gray-600 flex-1">${alamatPengiriman}</span>
            </div>
          ` : ''}
        </div>

        <div class="mt-4 flex justify-end space-x-2">
          <button onclick="viewDetail(${t.id})" 
            class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-semibold">
            Lihat Detail
          </button>
          ${t.status === 'dibayar' && (!t.status_pengiriman_penjual || t.status_pengiriman_penjual === 'menunggu') ? `
            <button onclick="updateStatusPengiriman(${t.id}, 'diproses')" 
              class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg text-sm font-semibold">
              Proses Pesanan
            </button>
          ` : ''}
          ${t.status === 'dibayar' && t.status_pengiriman_penjual === 'diproses' ? `
            <button onclick="updateStatusPengiriman(${t.id}, 'dikirim')" 
              class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-semibold">
              Kirim Pesanan
            </button>
          ` : ''}
          ${t.status === 'dibayar' && t.status_pengiriman_penjual === 'dikirim' ? `
            <button onclick="updateStatusPengiriman(${t.id}, 'selesai')" 
              class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg text-sm font-semibold">
              Selesaikan
            </button>
          ` : ''}
          ${t.status === 'selesai' ? `
            <span class="px-4 py-2 bg-green-50 border border-green-500 text-green-700 rounded-lg text-sm font-semibold">
              ✓ Transaksi Selesai
            </span>
          ` : ''}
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

  const prevBtn = document.createElement('button');
  prevBtn.textContent = 'Prev';
  prevBtn.className = `px-4 py-2 rounded-lg ${
    paginationData.current_page === 1 ? 'bg-gray-200 text-gray-400' : 'bg-blue-600 text-white hover:bg-blue-700'
  }`;
  prevBtn.disabled = paginationData.current_page === 1;
  prevBtn.onclick = () => loadTransaksi(paginationData.current_page - 1);
  container.appendChild(prevBtn);

  for (let i = 1; i <= paginationData.last_page; i++) {
    if (i === 1 || i === paginationData.last_page || 
        (i >= paginationData.current_page - 1 && i <= paginationData.current_page + 1)) {
      const pageBtn = document.createElement('button');
      pageBtn.textContent = i;
      pageBtn.className = `px-4 py-2 rounded-lg ${
        i === paginationData.current_page ? 'bg-blue-600 text-white' : 'bg-gray-200 hover:bg-gray-300'
      }`;
      pageBtn.onclick = () => loadTransaksi(i);
      container.appendChild(pageBtn);
    }
  }

  const nextBtn = document.createElement('button');
  nextBtn.textContent = 'Next';
  nextBtn.className = `px-4 py-2 rounded-lg ${
    paginationData.current_page === paginationData.last_page ? 'bg-gray-200 text-gray-400' : 'bg-blue-600 text-white hover:bg-blue-700'
  }`;
  nextBtn.disabled = paginationData.current_page === paginationData.last_page;
  nextBtn.onclick = () => loadTransaksi(paginationData.current_page + 1);
  container.appendChild(nextBtn);
}

// View Detail
function viewDetail(id) {
  window.location.href = `{{ route('seller.transaksi.index') }}/${id}`;
}

// Update Status Pengiriman
async function updateStatusPengiriman(id, status) {
  if (!confirm(`Ubah status menjadi "${status}"?`)) return;

  try {
    const data = await apiCall(`transaksi/${id}/status-pengiriman`, 'PUT', {
      status_pengiriman: status
    });

    if (data.success) {
      // Tampilkan info jika transaksi sudah selesai keseluruhan
      if (data.data && data.data.transaksi_status === 'selesai' && data.data.all_completed) {
        showToast('Status pengiriman berhasil diupdate. Transaksi keseluruhan sudah selesai! 🎉', 'success');
      } else {
        showToast('Status pengiriman berhasil diupdate', 'success');
      }
      
      // Reload data untuk mendapatkan status terbaru
      loadTransaksi(currentPage);
      loadStats();
    }
  } catch (error) {
    showToast(error.message || 'Gagal update status', 'error');
  }
}

// Reset Filters
function resetFilters() {
  document.getElementById('statusFilter').value = '';
  document.getElementById('tanggalMulai').value = '';
  document.getElementById('tanggalAkhir').value = '';
  currentPage = 1;
  loadTransaksi();
}

// Initialize
window.addEventListener('DOMContentLoaded', () => {
  setTimeout(() => {
    loadStats();
    loadTransaksi();
  }, 100);
});
</script>
@endpush
