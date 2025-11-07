@extends('dashboard.seller.layout')

@section('title', 'Statistik & Laporan')

@section('content')
<div class="space-y-6">
  <!-- Header -->
  <div>
    <h1 class="text-3xl font-bold text-gray-900">Statistik & Laporan Penjualan</h1>
    <p class="text-gray-600 mt-1">Analisis performa penjualan produk Anda</p>
  </div>

  <!-- Stats Overview -->
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
    <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-6 text-white">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-blue-100 text-sm">Total Produk</p>
          <p class="text-3xl font-bold mt-2" id="statTotalProduk">-</p>
        </div>
        <svg class="w-12 h-12 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
        </svg>
      </div>
      <p class="text-blue-100 text-sm mt-4">
        <span id="statProdukTersedia">-</span> Tersedia
      </p>
    </div>

    <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-6 text-white">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-green-100 text-sm">Total Transaksi</p>
          <p class="text-3xl font-bold mt-2" id="statTotalTransaksi">-</p>
        </div>
        <svg class="w-12 h-12 text-green-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
        </svg>
      </div>
      <p class="text-green-100 text-sm mt-4">
        <span id="statTransaksiDibayar">-</span> Dibayar
      </p>
    </div>

    <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-lg p-6 text-white">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-purple-100 text-sm">Produk Terjual</p>
          <p class="text-3xl font-bold mt-2" id="statProdukTerjual">-</p>
        </div>
        <svg class="w-12 h-12 text-purple-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
        </svg>
      </div>
      <p class="text-purple-100 text-sm mt-4">Total item</p>
    </div>

    <div class="bg-gradient-to-br from-yellow-500 to-orange-500 rounded-xl shadow-lg p-6 text-white">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-yellow-100 text-sm">Total Pendapatan</p>
          <p class="text-2xl font-bold mt-2" id="statTotalPendapatan">-</p>
        </div>
        <svg class="w-12 h-12 text-yellow-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
      </div>
      <p class="text-yellow-100 text-sm mt-4">Dari transaksi dibayar</p>
    </div>
  </div>

  <!-- Sales Report Filter -->
  <div class="bg-white rounded-xl shadow-lg p-6">
    <h2 class="text-xl font-bold text-gray-900 mb-4">Laporan Penjualan</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Bulan</label>
        <select id="bulanFilter" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
          <option value="1">Januari</option>
          <option value="2">Februari</option>
          <option value="3">Maret</option>
          <option value="4">April</option>
          <option value="5">Mei</option>
          <option value="6">Juni</option>
          <option value="7">Juli</option>
          <option value="8">Agustus</option>
          <option value="9">September</option>
          <option value="10">Oktober</option>
          <option value="11">November</option>
          <option value="12">Desember</option>
        </select>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Tahun</label>
        <select id="tahunFilter" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
          <option value="2024">2024</option>
          <option value="2025" selected>2025</option>
          <option value="2026">2026</option>
        </select>
      </div>

      <div class="flex items-end">
        <button onclick="loadSalesReport()" 
          class="w-full px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold">
          Tampilkan Laporan
        </button>
      </div>
    </div>
  </div>

  <!-- Sales Report Summary -->
  <div id="reportSummary" class="hidden bg-white rounded-xl shadow-lg p-6">
    <h3 class="text-lg font-bold text-gray-900 mb-4">Ringkasan Laporan</h3>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
      <div class="bg-blue-50 rounded-lg p-4">
        <p class="text-sm text-blue-600 font-medium">Periode</p>
        <p class="text-xl font-bold text-blue-900 mt-1" id="reportPeriode">-</p>
      </div>
      <div class="bg-green-50 rounded-lg p-4">
        <p class="text-sm text-green-600 font-medium">Total Pendapatan</p>
        <p class="text-xl font-bold text-green-900 mt-1" id="reportPendapatan">-</p>
      </div>
      <div class="bg-purple-50 rounded-lg p-4">
        <p class="text-sm text-purple-600 font-medium">Total Produk Terjual</p>
        <p class="text-xl font-bold text-purple-900 mt-1" id="reportTerjual">-</p>
      </div>
    </div>
  </div>

  <!-- Detailed Report Table -->
  <div id="reportTable" class="hidden bg-white rounded-xl shadow-lg overflow-hidden">
    <div class="p-6 border-b">
      <h3 class="text-lg font-bold text-gray-900">Detail Penjualan per Produk</h3>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produk</th>
            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Terjual</th>
            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Pendapatan</th>
          </tr>
        </thead>
        <tbody id="reportTableBody" class="divide-y divide-gray-200">
          <!-- Report data will be loaded here -->
        </tbody>
      </table>
    </div>
  </div>

  <!-- No Report State -->
  <div id="noReportState" class="hidden bg-white rounded-xl shadow-lg p-12 text-center">
    <svg class="w-24 h-24 mx-auto text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
    </svg>
    <h3 class="mt-4 text-xl font-bold text-gray-900">Tidak Ada Data</h3>
    <p class="mt-2 text-gray-600">Belum ada penjualan pada periode yang dipilih</p>
  </div>
</div>
@endsection

@push('scripts')
<script>
const namaBulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 
                   'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

// Load Statistics
async function loadStatistics() {
  try {
    // Product Statistics
    console.log('🔄 Loading product statistics...');
    const produkData = await apiCall('produk/statistics');
    if (produkData.success && produkData.data) {
      document.getElementById('statTotalProduk').textContent = produkData.data.total_produk || 0;
      document.getElementById('statProdukTersedia').textContent = produkData.data.produk_tersedia || 0;
    }

    // Transaction Statistics
    console.log('🔄 Loading transaction statistics...');
    const transaksiData = await apiCall('transaksi-statistics');
    if (transaksiData.success && transaksiData.data) {
      document.getElementById('statTotalTransaksi').textContent = transaksiData.data.total_transaksi || 0;
      document.getElementById('statTransaksiDibayar').textContent = transaksiData.data.transaksi_dibayar || 0;
      document.getElementById('statProdukTerjual').textContent = transaksiData.data.produk_terjual || 0;
      document.getElementById('statTotalPendapatan').textContent = transaksiData.data.total_pendapatan_format || 'Rp 0';
    }

    console.log('✅ All statistics loaded successfully');
  } catch (error) {
    console.error('❌ Error loading statistics:', error);
    showToast('Gagal memuat statistik: ' + error.message, 'error');
  }
}

// Load Sales Report
async function loadSalesReport() {
  const bulan = document.getElementById('bulanFilter').value;
  const tahun = document.getElementById('tahunFilter').value;

  console.log(`🔄 Loading sales report for ${namaBulan[bulan]} ${tahun}...`);

  try {
    const data = await apiCall(`sales-report?bulan=${bulan}&tahun=${tahun}`);
    console.log('✅ Sales report loaded:', data);
    
    if (data.success && data.data) {
      const report = data.data;

      // Show summary
      document.getElementById('reportPeriode').textContent = `${namaBulan[report.bulan]} ${report.tahun}`;
      document.getElementById('reportPendapatan').textContent = report.total_pendapatan_format || 'Rp 0';
      document.getElementById('reportTerjual').textContent = `${report.total_produk_terjual || 0} item`;
      
      document.getElementById('reportSummary').classList.remove('hidden');

      // Show table if there's data
      if (report.detail_laporan && report.detail_laporan.length > 0) {
        renderReportTable(report.detail_laporan);
        document.getElementById('reportTable').classList.remove('hidden');
        document.getElementById('noReportState').classList.add('hidden');
      } else {
        document.getElementById('reportTable').classList.add('hidden');
        document.getElementById('noReportState').classList.remove('hidden');
      }
    }
  } catch (error) {
    console.error('❌ Error loading sales report:', error);
    showToast('Gagal memuat laporan: ' + error.message, 'error');
    document.getElementById('reportSummary').classList.add('hidden');
    document.getElementById('reportTable').classList.add('hidden');
    document.getElementById('noReportState').classList.remove('hidden');
  }
}

// Render Report Table
function renderReportTable(details) {
  const tbody = document.getElementById('reportTableBody');
  
  tbody.innerHTML = details.map((item, index) => `
    <tr class="${index % 2 === 0 ? 'bg-white' : 'bg-gray-50'}">
      <td class="px-6 py-4">
        <div class="font-medium text-gray-900">${item.nama_produk}</div>
        <div class="text-sm text-gray-500">ID: ${item.produk_id}</div>
      </td>
      <td class="px-6 py-4 text-right">
        <span class="text-gray-900 font-semibold">${item.total_terjual}</span>
        <span class="text-gray-500 text-sm">item</span>
      </td>
      <td class="px-6 py-4 text-right">
        <span class="text-green-600 font-bold">${item.total_pendapatan_format}</span>
      </td>
    </tr>
  `).join('');

  // Add total row
  const totalTerjual = details.reduce((sum, item) => sum + item.total_terjual, 0);
  const totalPendapatan = details.reduce((sum, item) => sum + item.total_pendapatan, 0);
  
  tbody.innerHTML += `
    <tr class="bg-gray-100 font-bold">
      <td class="px-6 py-4 text-gray-900">TOTAL</td>
      <td class="px-6 py-4 text-right text-gray-900">${totalTerjual} item</td>
      <td class="px-6 py-4 text-right text-green-600">${formatRupiah(totalPendapatan)}</td>
    </tr>
  `;
}

// Initialize
window.addEventListener('DOMContentLoaded', () => {
  // Set current month and year
  const now = new Date();
  document.getElementById('bulanFilter').value = now.getMonth() + 1;
  document.getElementById('tahunFilter').value = now.getFullYear();

  setTimeout(() => {
    loadStatistics();
    loadSalesReport(); // Auto load current month report
  }, 100);
});
</script>
@endpush
