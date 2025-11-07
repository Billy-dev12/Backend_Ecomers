@extends('dashboard.seller.layout')

@section('title', 'Detail Transaksi')

@section('content')
<div class="space-y-6">
  <!-- Back Button & Header -->
  <div class="flex items-center justify-between">
    <div class="flex items-center space-x-4">
      <a href="{{ route('seller.transaksi.index') }}" 
         class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Kembali
      </a>
      <div>
        <h1 class="text-3xl font-bold text-gray-900">Detail Transaksi</h1>
        <p class="text-gray-600 mt-1" id="transaksiCode">Memuat...</p>
      </div>
    </div>
    <div id="statusBadge" class="px-4 py-2 rounded-full text-sm font-semibold">
      <!-- Status badge akan diisi via JS -->
    </div>
  </div>

  <!-- Loading State -->
  <div id="loadingState" class="bg-white rounded-xl shadow-lg p-12 text-center">
    <div class="inline-block w-12 h-12 border-4 border-blue-600 border-t-transparent rounded-full animate-spin"></div>
    <p class="mt-4 text-gray-600">Memuat detail transaksi...</p>
  </div>

  <!-- Error State -->
  <div id="errorState" class="hidden bg-red-50 border border-red-200 rounded-xl p-12 text-center">
    <svg class="w-16 h-16 mx-auto text-red-500 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
    </svg>
    <h3 class="text-xl font-bold text-red-900 mb-2">Gagal Memuat Detail</h3>
    <p class="text-red-700" id="errorMessage"></p>
  </div>

  <!-- Content -->
  <div id="contentArea" class="hidden space-y-6">
    <!-- Info Pembeli & Transaksi -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <!-- Info Pembeli -->
      <div class="bg-white rounded-xl shadow-lg p-6">
        <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
          <svg class="w-6 h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
          </svg>
          Informasi Pembeli
        </h3>
        <div class="space-y-3">
          <div>
            <p class="text-sm text-gray-600">Nama</p>
            <p class="font-semibold text-gray-900" id="pembeliNama">-</p>
          </div>
          <div>
            <p class="text-sm text-gray-600">Email</p>
            <p class="font-medium text-gray-900" id="pembeliEmail">-</p>
          </div>
          <div>
            <p class="text-sm text-gray-600">No. Telepon</p>
            <p class="font-medium text-gray-900" id="pembeliTelepon">-</p>
          </div>
        </div>
      </div>

      <!-- Info Transaksi -->
      <div class="bg-white rounded-xl shadow-lg p-6">
        <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
          <svg class="w-6 h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
          </svg>
          Informasi Transaksi
        </h3>
        <div class="space-y-3">
          <div>
            <p class="text-sm text-gray-600">Tanggal Transaksi</p>
            <p class="font-semibold text-gray-900" id="transaksiTanggal">-</p>
          </div>
          <div>
            <p class="text-sm text-gray-600">Metode Pembayaran</p>
            <p class="font-medium text-gray-900" id="transaksiMetode">-</p>
          </div>
          <div>
            <p class="text-sm text-gray-600">Alamat Pengiriman</p>
            <p class="font-medium text-gray-900" id="transaksiAlamat">-</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Daftar Produk -->
    <div class="bg-white rounded-xl shadow-lg p-6">
      <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
        <svg class="w-6 h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
        </svg>
        Produk Anda di Transaksi Ini
      </h3>
      
      <div class="overflow-x-auto">
        <table class="w-full">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Produk</th>
              <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Harga</th>
              <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Jumlah</th>
              <th class="px-4 py-3 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">Subtotal</th>
            </tr>
          </thead>
          <tbody id="produkList" class="divide-y divide-gray-200">
            <!-- Produk akan diisi via JS -->
          </tbody>
        </table>
      </div>
    </div>

    <!-- Ringkasan Pembayaran -->
    <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl shadow-lg p-6">
      <h3 class="text-lg font-bold text-gray-900 mb-4">💰 Ringkasan Pendapatan Anda</h3>
      <div class="space-y-3">
        <div class="flex justify-between items-center py-2">
          <div>
            <p class="text-sm text-gray-600">Jumlah Produk Anda</p>
            <p class="text-xs text-gray-500">Total item yang Anda jual dalam transaksi ini</p>
          </div>
          <span class="font-bold text-gray-900 text-lg" id="totalItemPenjual">-</span>
        </div>
        <div class="flex justify-between items-center py-2">
          <div>
            <p class="text-sm text-gray-600">Subtotal Produk Anda</p>
            <p class="text-xs text-gray-500">Total harga × jumlah untuk produk Anda</p>
          </div>
          <span class="font-bold text-gray-900 text-lg" id="subtotalPenjual">-</span>
        </div>
        <div class="border-t-2 border-blue-300 pt-4 mt-3">
          <div class="flex justify-between items-center">
            <div>
              <p class="text-lg font-bold text-gray-900">Total Pendapatan Anda</p>
              <p class="text-xs text-gray-500">Yang akan Anda terima dari transaksi ini</p>
            </div>
            <span class="text-3xl font-bold text-blue-600" id="totalPenjual">-</span>
          </div>
        </div>
      </div>

      <!-- Action Buttons -->
      <div id="actionButtons" class="mt-6 flex space-x-3">
        <!-- Buttons akan diisi via JS berdasarkan status -->
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
const transaksiId = {{ $transaksiId ?? 'null' }};

// Load Detail Transaksi
async function loadDetail() {
  if (!transaksiId) {
    showError('ID transaksi tidak valid');
    return;
  }

  try {
    const data = await apiCall(`transaksi/${transaksiId}`);
    console.log('✅ Transaction detail:', data);
    
    if (data.success && data.data) {
      renderDetail(data.data);
    } else {
      showError(data.message || 'Gagal memuat detail transaksi');
    }
  } catch (error) {
    console.error('❌ Error loading detail:', error);
    showError(error.message || 'Terjadi kesalahan saat memuat detail');
  }
}

// Render Detail
function renderDetail(transaksi) {
  // Hide loading, show content
  document.getElementById('loadingState').classList.add('hidden');
  document.getElementById('contentArea').classList.remove('hidden');

  // Header
  document.getElementById('transaksiCode').textContent = `Transaksi #${transaksi.id}`;

  // Status Badge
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

  const statusBadge = document.getElementById('statusBadge');
  statusBadge.className = `px-4 py-2 rounded-full text-sm font-semibold ${statusColors[transaksi.status] || 'bg-gray-100 text-gray-800'}`;
  statusBadge.textContent = statusText[transaksi.status] || transaksi.status;

  // Info Pembeli
  document.getElementById('pembeliNama').textContent = transaksi.user?.nama || '-';
  document.getElementById('pembeliEmail').textContent = transaksi.user?.email || '-';
  document.getElementById('pembeliTelepon').textContent = transaksi.user?.no_hp || '-';

  // Info Transaksi
  const tanggal = new Date(transaksi.created_at).toLocaleDateString('id-ID', {
    day: 'numeric',
    month: 'long',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  });
  document.getElementById('transaksiTanggal').textContent = tanggal;
  document.getElementById('transaksiMetode').textContent = transaksi.metode_pembayaran || '-';
  document.getElementById('transaksiAlamat').textContent = transaksi.alamat_pengiriman || '-';

  // Produk List
  const produkList = document.getElementById('produkList');
  produkList.innerHTML = transaksi.detail_transaksis.map(detail => `
    <tr>
      <td class="px-4 py-4">
        <div class="flex items-center space-x-3">
          <img src="${detail.produk.gambar || '/images/no-image.png'}" 
               alt="${detail.produk.nama}"
               class="w-16 h-16 object-cover rounded-lg">
          <div>
            <p class="font-semibold text-gray-900">${detail.produk.nama}</p>
            <p class="text-sm text-gray-500">${detail.produk.kategori?.nama || 'Uncategorized'}</p>
          </div>
        </div>
      </td>
      <td class="px-4 py-4 text-center">
        <p class="font-medium text-gray-900">${formatRupiah(detail.harga)}</p>
      </td>
      <td class="px-4 py-4 text-center">
        <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-semibold">
          ${detail.jumlah}
        </span>
      </td>
      <td class="px-4 py-4 text-right">
        <p class="font-bold text-blue-600">${formatRupiah(detail.subtotal)}</p>
      </td>
    </tr>
  `).join('');

  // Ringkasan
  console.log('📊 Ringkasan Pendapatan:', {
    jumlah_produk: transaksi.jumlah_produk_penjual,
    total_penjual: transaksi.total_penjual,
    detail_count: transaksi.detail_transaksis?.length || 0
  });
  
  document.getElementById('totalItemPenjual').textContent = `${transaksi.jumlah_produk_penjual || 0} item`;
  document.getElementById('subtotalPenjual').textContent = formatRupiah(transaksi.total_penjual || 0);
  document.getElementById('totalPenjual').textContent = formatRupiah(transaksi.total_penjual || 0);

  // Action Buttons
  renderActionButtons(transaksi);
}

// Render Action Buttons
function renderActionButtons(transaksi) {
  const container = document.getElementById('actionButtons');
  const statusPengiriman = transaksi.status_pengiriman_penjual || 'menunggu';
  let buttons = '';

  if (transaksi.status === 'dibayar') {
    if (statusPengiriman === 'menunggu') {
      buttons = `
        <button onclick="updateStatus('diproses')" 
          class="flex-1 px-6 py-3 bg-purple-600 hover:bg-purple-700 text-white rounded-lg font-semibold transition">
          <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
          </svg>
          Proses Pesanan
        </button>
      `;
    } else if (statusPengiriman === 'diproses') {
      buttons = `
        <button onclick="updateStatus('dikirim')" 
          class="flex-1 px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg font-semibold transition">
          <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/>
          </svg>
          Kirim Pesanan
        </button>
      `;
    } else if (statusPengiriman === 'dikirim') {
      buttons = `
        <button onclick="updateStatus('selesai')" 
          class="flex-1 px-6 py-3 bg-green-600 hover:bg-green-700 text-white rounded-lg font-semibold transition">
          <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
          </svg>
          Selesaikan Transaksi
        </button>
      `;
    } else if (statusPengiriman === 'selesai') {
      buttons = `
        <div class="flex-1 text-center py-3 bg-green-50 border-2 border-green-500 rounded-lg">
          <svg class="w-6 h-6 inline text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
          </svg>
          <span class="text-green-700 font-semibold">Pengiriman Selesai</span>
        </div>
      `;
    }
  } else if (transaksi.status === 'pending') {
    buttons = `
      <div class="flex-1 text-center py-3 bg-yellow-50 border-2 border-yellow-500 rounded-lg">
        <svg class="w-6 h-6 inline text-yellow-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <span class="text-yellow-700 font-semibold">Menunggu Pembayaran</span>
      </div>
    `;
  } else if (transaksi.status === 'dibatalkan') {
    buttons = `
      <div class="flex-1 text-center py-3 bg-red-50 border-2 border-red-500 rounded-lg">
        <svg class="w-6 h-6 inline text-red-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
        <span class="text-red-700 font-semibold">Transaksi Dibatalkan</span>
      </div>
    `;
  } else if (transaksi.status === 'selesai') {
    buttons = `
      <div class="flex-1 text-center py-3 bg-green-50 border-2 border-green-500 rounded-lg">
        <svg class="w-6 h-6 inline text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <span class="text-green-700 font-semibold">Transaksi Selesai</span>
      </div>
    `;
  }

  container.innerHTML = buttons;
}// Update Status
async function updateStatus(newStatus) {
  if (!confirm(`Ubah status menjadi "${newStatus}"?`)) return;

  try {
    const data = await apiCall(`transaksi/${transaksiId}/status-pengiriman`, 'PUT', {
      status_pengiriman: newStatus
    });

    if (data.success) {
      // Tampilkan info jika transaksi sudah selesai keseluruhan
      if (data.data && data.data.transaksi_status === 'selesai' && data.data.all_completed) {
        showToast('Status pengiriman berhasil diupdate. Transaksi keseluruhan sudah selesai! 🎉', 'success');
      } else {
        showToast('Status pengiriman berhasil diupdate', 'success');
      }
      
      // Reload data untuk mendapatkan status terbaru
      loadDetail();
    }
  } catch (error) {
    showToast(error.message || 'Gagal update status', 'error');
  }
}

// Show Error
function showError(message) {
  document.getElementById('loadingState').classList.add('hidden');
  document.getElementById('errorState').classList.remove('hidden');
  document.getElementById('errorMessage').textContent = message;
}

// Initialize
window.addEventListener('DOMContentLoaded', () => {
  setTimeout(() => loadDetail(), 100);
});
</script>
@endpush
