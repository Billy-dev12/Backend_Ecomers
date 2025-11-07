@extends('dashboard.seller.layout')

@section('title', 'Edit Produk')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
  <!-- Header -->
  <div class="flex items-center space-x-4">
    <a href="/dashboard/seller/produk" 
       class="p-2 hover:bg-gray-100 rounded-lg transition-colors">
      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
      </svg>
    </a>
    <div>
      <h1 class="text-3xl font-bold text-gray-900">Edit Produk</h1>
      <p class="text-gray-600 mt-1">Update informasi produk Anda</p>
    </div>
  </div>

  <!-- Loading State -->
  <div id="loadingState" class="bg-white rounded-xl shadow-lg p-12 text-center">
    <div class="inline-block w-12 h-12 border-4 border-blue-600 border-t-transparent rounded-full animate-spin"></div>
    <p class="mt-4 text-gray-600">Memuat data produk...</p>
  </div>

  <!-- Form Card -->
  <div id="formContainer" class="hidden bg-white rounded-xl shadow-lg p-8">
    <form id="editProdukForm" class="space-y-6">
      
      <!-- Nama Produk -->
      <div>
        <label class="block text-sm font-bold text-gray-700 mb-2">
          Nama Produk <span class="text-red-500">*</span>
        </label>
        <input type="text" id="nama" name="nama" required
          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
          placeholder="Contoh: Laptop ASUS ROG Strix">
        <p class="mt-1 text-sm text-gray-500">Masukkan nama produk yang jelas dan deskriptif</p>
      </div>

      <!-- Deskripsi -->
      <div>
        <label class="block text-sm font-bold text-gray-700 mb-2">
          Deskripsi <span class="text-red-500">*</span>
        </label>
        <textarea id="deskripsi" name="deskripsi" required rows="5"
          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
          placeholder="Jelaskan detail produk, spesifikasi, keunggulan, dll..."></textarea>
        <p class="mt-1 text-sm text-gray-500">Berikan deskripsi lengkap agar pembeli tertarik</p>
      </div>

      <!-- Kategori -->
      <div>
        <label class="block text-sm font-bold text-gray-700 mb-2">
          Kategori
        </label>
        <select id="kategori_id" name="kategori_id"
          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
          <option value="">Pilih Kategori (Opsional)</option>
        </select>
        <p class="mt-1 text-sm text-gray-500">Pilih kategori produk jika tersedia</p>
      </div>

      <!-- Harga dan Stok -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <label class="block text-sm font-bold text-gray-700 mb-2">
            Harga (Rp) <span class="text-red-500">*</span>
          </label>
          <input type="number" id="harga" name="harga" required min="0" step="1000"
            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
            placeholder="50000">
          <p class="mt-1 text-sm text-gray-500">Harga dalam Rupiah</p>
        </div>

        <div>
          <label class="block text-sm font-bold text-gray-700 mb-2">
            Stok <span class="text-red-500">*</span>
          </label>
          <input type="number" id="stok" name="stok" required min="0"
            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
            placeholder="100">
          <p class="mt-1 text-sm text-gray-500">Jumlah stok tersedia</p>
        </div>
      </div>

      <!-- Gambar Produk -->
      <div>
        <label class="block text-sm font-bold text-gray-700 mb-2">
          Gambar Produk
        </label>
        
        <!-- Current Image -->
        <div id="currentImageContainer" class="mb-4">
          <p class="text-sm text-gray-600 mb-2">Gambar saat ini:</p>
          <img id="currentImage" src="" alt="Current Product" 
               class="w-full max-w-md h-64 object-cover rounded-lg border-2 border-gray-300">
        </div>

        <div class="flex items-center space-x-4">
          <label class="flex-1 cursor-pointer">
            <div id="imagePreviewContainer" class="hidden mb-4">
              <p class="text-sm text-gray-600 mb-2">Preview gambar baru:</p>
              <img id="imagePreview" src="" alt="Preview" 
                   class="w-full max-w-md h-64 object-cover rounded-lg border-2 border-blue-500">
            </div>
            <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center hover:border-blue-500 transition-colors">
              <svg class="w-12 h-12 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
              </svg>
              <p class="mt-2 text-sm text-gray-600">
                <span class="font-semibold text-blue-600">Klik untuk ganti gambar</span> atau drag and drop
              </p>
              <p class="text-xs text-gray-500 mt-1">PNG, JPG, JPEG (Max. 2MB) - Opsional</p>
            </div>
            <input type="file" id="gambar" name="gambar" accept="image/*"
                   class="hidden" onchange="previewImage(this)">
          </label>
        </div>
        <p class="mt-2 text-sm text-gray-500">Kosongkan jika tidak ingin mengganti gambar</p>
      </div>

      <!-- Action Buttons -->
      <div class="flex items-center justify-end space-x-4 pt-6 border-t">
        <a href="/dashboard/seller/produk" 
           class="px-6 py-3 border border-gray-300 rounded-lg hover:bg-gray-50 font-semibold transition-colors">
          Batal
        </a>
        <button type="submit" id="submitBtn"
           class="px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold shadow-lg hover:shadow-xl transition-all">
          Update Produk
        </button>
      </div>

    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
const produkId = {{ $produkId }};
let currentProduk = null;

// Load Categories
async function loadKategori() {
  try {
    const response = await fetch('/api/kategori', {
      headers: { 'Accept': 'application/json' }
    });
    const data = await response.json();
    
    if (data.success && data.data) {
      const select = document.getElementById('kategori_id');
      data.data.forEach(kat => {
        const option = document.createElement('option');
        option.value = kat.id;
        option.textContent = kat.nama;
        select.appendChild(option);
      });
      
      // Set selected kategori after loading
      if (currentProduk && currentProduk.kategori_id) {
        select.value = currentProduk.kategori_id;
      }
    }
  } catch (error) {
    console.error('Error loading categories:', error);
  }
}

// Load Product Data
async function loadProduk() {
  try {
    const data = await apiCall(`produk/${produkId}`);
    
    if (data.success && data.data) {
      currentProduk = data.data;
      
      // Fill form
      document.getElementById('nama').value = currentProduk.nama;
      document.getElementById('deskripsi').value = currentProduk.deskripsi || '';
      document.getElementById('harga').value = currentProduk.harga;
      document.getElementById('stok').value = currentProduk.stok;
      
      // Set current image
      if (currentProduk.gambar) {
        const imageSrc = `/produk-images/${currentProduk.gambar}`;
        document.getElementById('currentImage').src = imageSrc;
      } else {
        document.getElementById('currentImageContainer').innerHTML = 
          '<p class="text-sm text-gray-500">Tidak ada gambar</p>';
      }

      // Load kategori then set selected
      await loadKategori();
      
      // Show form
      document.getElementById('loadingState').classList.add('hidden');
      document.getElementById('formContainer').classList.remove('hidden');
    }
  } catch (error) {
    console.error('Error loading product:', error);
    showToast(error.message || 'Gagal memuat data produk', 'error');
    setTimeout(() => {
      window.location.href = '/dashboard/seller/produk';
    }, 2000);
  }
}

// Preview Image
function previewImage(input) {
  const preview = document.getElementById('imagePreview');
  const container = document.getElementById('imagePreviewContainer');
  
  if (input.files && input.files[0]) {
    const file = input.files[0];
    
    // Validate file size (2MB)
    if (file.size > 2 * 1024 * 1024) {
      showToast('Ukuran gambar maksimal 2MB', 'error');
      input.value = '';
      container.classList.add('hidden');
      return;
    }

    // Validate file type
    if (!file.type.match('image.*')) {
      showToast('File harus berupa gambar', 'error');
      input.value = '';
      container.classList.add('hidden');
      return;
    }

    const reader = new FileReader();
    reader.onload = (e) => {
      preview.src = e.target.result;
      container.classList.remove('hidden');
    };
    reader.readAsDataURL(file);
  } else {
    container.classList.add('hidden');
  }
}

// Handle Form Submit
document.getElementById('editProdukForm').addEventListener('submit', async (e) => {
  e.preventDefault();
  
  const submitBtn = document.getElementById('submitBtn');
  submitBtn.disabled = true;
  submitBtn.innerHTML = `
    <svg class="animate-spin h-5 w-5 inline-block mr-2" fill="none" viewBox="0 0 24 24">
      <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
      <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
    </svg>
    Menyimpan...
  `;

  try {
    const formData = new FormData();
    formData.append('_method', 'PUT'); // Laravel method spoofing
    formData.append('nama', document.getElementById('nama').value);
    formData.append('deskripsi', document.getElementById('deskripsi').value);
    formData.append('harga', document.getElementById('harga').value);
    formData.append('stok', document.getElementById('stok').value);
    
    const kategoriId = document.getElementById('kategori_id').value;
    if (kategoriId) {
      formData.append('kategori_id', kategoriId);
    }

    const gambarFile = document.getElementById('gambar').files[0];
    if (gambarFile) {
      formData.append('gambar', gambarFile);
    }

    const data = await apiCall(`produk/${produkId}`, 'POST', formData, true);

    if (data.success) {
      showToast('Produk berhasil diupdate!', 'success');
      setTimeout(() => {
        window.location.href = '/dashboard/seller/produk';
      }, 1500);
    }

  } catch (error) {
    console.error('Error:', error);
    showToast(error.message || 'Gagal mengupdate produk', 'error');
    
    submitBtn.disabled = false;
    submitBtn.innerHTML = 'Update Produk';
  }
});

// Initialize
window.addEventListener('DOMContentLoaded', () => {
  setTimeout(() => {
    loadProduk();
  }, 100);
});
</script>
@endpush
