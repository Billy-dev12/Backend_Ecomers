<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Clone Tokoku - Jual ke Jutaan Gamers</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = {
    theme: {
      extend: {
        fontFamily: {
          'inter': ['Inter', 'sans-serif'],
        },
        colors: {
          primary: {
            50: '#eff6ff',
            100: '#dbeafe',
            500: '#3b82f6',
            600: '#2563eb',
            700: '#1d4ed8',
            900: '#1e3a8a',
          },
          yellow: {
            400: '#fbbf24',
            500: '#f59e0b',
          },
          gray: {
            50: '#f9fafb',
            100: '#f3f4f6',
            200: '#e5e7eb',
            300: '#d1d5db',
            400: '#9ca3af',
            500: '#6b7280',
            600: '#4b5563',
            700: '#374151',
            800: '#1f2937',
            900: '#111827',
          }
        }
      }
    }
  }
</script>
<style>
  .gradient-bg {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  }
  .hero-gradient {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
  }
  .glass-effect {
    background: rgba(255, 255, 255, 0.25);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.18);
  }
  .animate-float {
    animation: float 6s ease-in-out infinite;
  }
  @keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-20px); }
  }
  .animate-pulse-slow {
    animation: pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite;
  }
</style>
</head>
<body class="font-inter bg-gray-50">

<header class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center h-16">
      <div class="flex items-center">
        <a href="#" class="flex items-center space-x-2" aria-label="Tokoku Logo">
          <div class="w-10 h-10 bg-gradient-to-r from-blue-600 to-purple-600 rounded-lg flex items-center justify-center">
            <span class="text-white font-bold text-lg">T</span>
          </div>
          <span class="text-xl font-bold text-gray-900">Tokoku</span>
        </a>
      </div>
      <div class="flex items-center space-x-4">
        <a href="/auth" class="px-4 py-2 text-primary-600 border border-primary-600 rounded-lg hover:bg-primary-50 transition-colors duration-200 font-medium">
          Daftar Sekarang
        </a>
        <a href="/auth" class="px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors duration-200 font-medium">
          Login
        </a>
      </div>
    </div>
  </div>
</header>

<main>

  <!-- Hero Section -->
  <section class="relative overflow-hidden bg-gradient-to-r from-blue-600 via-purple-600 to-indigo-800 py-20">
    <div class="absolute inset-0 bg-black opacity-20"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid lg:grid-cols-2 gap-12 items-center">
        <div class="text-center lg:text-left">
          <h1 class="text-4xl lg:text-6xl font-bold text-white mb-6 leading-tight">
            Jualan ke Jutaan 
            <span class="text-yellow-400">Gamers</span> 
            <br />di Berbagai Negara 
            <span class="text-yellow-400">Hanya 3 Menit</span>
          </h1>
          <p class="text-xl text-blue-100 mb-8 leading-relaxed">
            Mudah dan cepat buka lapak, tambah penghasilan, dan perbesar penjualan dengan platform terpercaya
          </p>
          <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
            <a href="/auth" class="bg-yellow-500 hover:bg-yellow-600 text-gray-900 font-bold py-4 px-8 rounded-full transition-all duration-300 transform hover:scale-105 shadow-lg text-center">
              🚀 Jual Sekarang
            </a>
            <button class="bg-transparent border-2 border-white text-white hover:bg-white hover:text-gray-900 font-semibold py-4 px-8 rounded-full transition-all duration-300" id="btnTontonDemo">
              ▶️ Tonton Demo Selling
            </button>
          </div>
        </div>
        <div class="relative">
          <div class="animate-float">
            <img src="{{ asset('assets/images/jawa.jpg') }}" alt="Ilustrasi Jualan Tokoku" class="w-full max-w-md mx-auto rounded-2xl shadow-2xl" />
          </div>
          <!-- Floating elements -->
          <div class="absolute top-10 -left-4 bg-yellow-400 text-gray-900 px-4 py-2 rounded-full text-sm font-semibold animate-pulse-slow">
            💰 Cuan Melimpah!
          </div>
          <div class="absolute bottom-10 -right-4 bg-green-500 text-white px-4 py-2 rounded-full text-sm font-semibold animate-pulse-slow">
            ✅ Transaksi Aman
          </div>
        </div>
      </div>
    </div>
    <!-- Wave decoration -->
    <div class="absolute bottom-0 left-0 w-full overflow-hidden">
      <svg class="relative block w-full h-20" viewBox="0 0 1200 120" preserveAspectRatio="none">
        <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" class="fill-gray-50"></path>
      </svg>
    </div>
  </section>

  <!-- Why Choose Us Section -->
  <section class="py-20 bg-gray-50" aria-label="Kenapa Jualan di Tokoku?">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-16">
        <h2 class="text-4xl font-bold text-gray-900 mb-4">Kenapa jualan di Tokoku?</h2>
        <p class="text-xl text-gray-600 max-w-2xl mx-auto">Platform terpercaya dengan fitur lengkap untuk mengembangkan bisnis Anda</p>
      </div>
      
      <!-- Tab Navigation -->
      <div class="flex flex-wrap justify-center gap-4 mb-12" role="tablist">
        <button class="tab-btn active px-6 py-3 rounded-full font-semibold transition-all duration-300 bg-blue-600 text-white shadow-lg" role="tab" aria-selected="true" aria-controls="tab1" id="tab1-btn">
          🚀 Mudah & Cepat
        </button>
        <button class="tab-btn px-6 py-3 rounded-full font-semibold transition-all duration-300 bg-white text-gray-600 hover:bg-gray-100" role="tab" aria-selected="false" aria-controls="tab2" id="tab2-btn">
          🔒 Aman & Terpercaya
        </button>
        <button class="tab-btn px-6 py-3 rounded-full font-semibold transition-all duration-300 bg-white text-gray-600 hover:bg-gray-100" role="tab" aria-selected="false" aria-controls="tab3" id="tab3-btn">
          ⚙️ Fitur Lengkap
        </button>
        <button class="tab-btn px-6 py-3 rounded-full font-semibold transition-all duration-300 bg-white text-gray-600 hover:bg-gray-100" role="tab" aria-selected="false" aria-controls="tab4" id="tab4-btn">
          💰 Biaya Rendah
        </button>
      </div>

      <!-- Tab Content -->
      <div id="tab1" class="tab-content grid md:grid-cols-3 gap-8" role="tabpanel">
        <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
          <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center mb-6 mx-auto">
            <span class="text-2xl">🛒</span>
          </div>
          <h3 class="text-xl font-bold text-blue-600 mb-4 text-center">Mudah Upload</h3>
          <p class="text-gray-600 text-center">Upload barang dan jualan jadi lebih gampang tanpa ribet.</p>
        </div>
        <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
          <div class="w-16 h-16 bg-green-100 rounded-2xl flex items-center justify-center mb-6 mx-auto">
            <span class="text-2xl">📦</span>
          </div>
          <h3 class="text-xl font-bold text-green-600 mb-4 text-center">Manajemen Produk</h3>
          <p class="text-gray-600 text-center">Kelola produk dan stok secara mudah lewat dashboard.</p>
        </div>
        <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
          <div class="w-16 h-16 bg-purple-100 rounded-2xl flex items-center justify-center mb-6 mx-auto">
            <span class="text-2xl">🎧</span>
          </div>
          <h3 class="text-xl font-bold text-purple-600 mb-4 text-center">Dukungan 24/7</h3>
          <p class="text-gray-600 text-center">Tim support selalu siap membantu kapanpun Anda butuh.</p>
        </div>
      </div>

      <div id="tab2" class="tab-content grid md:grid-cols-3 gap-8 hidden" role="tabpanel">
        <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
          <div class="w-16 h-16 bg-red-100 rounded-2xl flex items-center justify-center mb-6 mx-auto">
            <span class="text-2xl">🛡️</span>
          </div>
          <h3 class="text-xl font-bold text-red-600 mb-4 text-center">Keamanan Terjamin</h3>
          <p class="text-gray-600 text-center">Transaksi aman dan terpercaya dengan berbagai sistem proteksi.</p>
        </div>
        <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
          <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center mb-6 mx-auto">
            <span class="text-2xl">✅</span>
          </div>
          <h3 class="text-xl font-bold text-blue-600 mb-4 text-center">Verifikasi Akun</h3>
          <p class="text-gray-600 text-center">Proses verifikasi cepat dan mudah menjaga kepercayaan pembeli.</p>
        </div>
        <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
          <div class="w-16 h-16 bg-green-100 rounded-2xl flex items-center justify-center mb-6 mx-auto">
            <span class="text-2xl">💳</span>
          </div>
          <h3 class="text-xl font-bold text-green-600 mb-4 text-center">Pembayaran Aman</h3>
          <p class="text-gray-600 text-center">Cairkan dana dengan cepat ke berbagai bank ternama di Indonesia.</p>
        </div>
      </div>

      <div id="tab3" class="tab-content grid md:grid-cols-3 gap-8 hidden" role="tabpanel">
        <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
          <div class="w-16 h-16 bg-indigo-100 rounded-2xl flex items-center justify-center mb-6 mx-auto">
            <span class="text-2xl">📊</span>
          </div>
          <h3 class="text-xl font-bold text-indigo-600 mb-4 text-center">Dashboard Lengkap</h3>
          <p class="text-gray-600 text-center">Pantau penjualan dan penghasilan secara realtime dan mudah.</p>
        </div>
        <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
          <div class="w-16 h-16 bg-yellow-100 rounded-2xl flex items-center justify-center mb-6 mx-auto">
            <span class="text-2xl">🔗</span>
          </div>
          <h3 class="text-xl font-bold text-yellow-600 mb-4 text-center">Integrasi API</h3>
          <p class="text-gray-600 text-center">Automatisasi toko dengan sistem API untuk kemudahan.</p>
        </div>
        <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
          <div class="w-16 h-16 bg-pink-100 rounded-2xl flex items-center justify-center mb-6 mx-auto">
            <span class="text-2xl">🎯</span>
          </div>
          <h3 class="text-xl font-bold text-pink-600 mb-4 text-center">Promo & Diskon</h3>
          <p class="text-gray-600 text-center">Fitur promosi untuk menarik perhatian pembeli dan meningkatkan penjualan.</p>
        </div>
      </div>

      <div id="tab4" class="tab-content grid md:grid-cols-3 gap-8 hidden" role="tabpanel">
        <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
          <div class="w-16 h-16 bg-orange-100 rounded-2xl flex items-center justify-center mb-6 mx-auto">
            <span class="text-2xl">🏷️</span>
          </div>
          <h3 class="text-xl font-bold text-orange-600 mb-4 text-center">Biaya Admin Rendah</h3>
          <p class="text-gray-600 text-center">Nikmati gratis biaya admin di 10 transaksi pertama untuk pengguna baru.</p>
        </div>
        <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
          <div class="w-16 h-16 bg-teal-100 rounded-2xl flex items-center justify-center mb-6 mx-auto">
            <span class="text-2xl">🆓</span>
          </div>
          <h3 class="text-xl font-bold text-teal-600 mb-4 text-center">Gratis Listing</h3>
          <p class="text-gray-600 text-center">Tanpa biaya listing produk, lapak selalu siap untuk jualan.</p>
        </div>
        <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
          <div class="w-16 h-16 bg-cyan-100 rounded-2xl flex items-center justify-center mb-6 mx-auto">
            <span class="text-2xl">⚡</span>
          </div>
          <h3 class="text-xl font-bold text-cyan-600 mb-4 text-center">Pembayaran Cepat</h3>
          <p class="text-gray-600 text-center">Pembayaran masuk akun langsung dalam waktu 12 jam.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- How to Register Section -->
  <section class="py-20 bg-white" aria-label="Cara Daftar Tokoku">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-16">
        <h2 class="text-4xl font-bold text-gray-900 mb-4">Daftarnya cepat cuman tiga langkah mudah</h2>
        <p class="text-xl text-gray-600">Mulai jualan dalam hitungan menit!</p>
      </div>
      
      <div class="grid md:grid-cols-3 gap-8 mb-12">
        <div class="relative">
          <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl p-8 text-white shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
            <div class="flex items-center mb-6">
              <div class="w-12 h-12 bg-yellow-400 text-blue-900 rounded-full flex items-center justify-center font-bold text-xl mr-4">
                1
              </div>
              <h3 class="text-xl font-bold">Verifikasi Akun</h3>
            </div>
            <p class="text-blue-100 leading-relaxed">Isi data lengkap dan verifikasi dengan benar agar akun Anda aktif dan siap untuk berjualan.</p>
          </div>
          <!-- Connector Line -->
          <div class="hidden md:block absolute top-1/2 -right-4 w-8 h-1 bg-gray-300 transform -translate-y-1/2"></div>
        </div>
        
        <div class="relative">
          <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl p-8 text-white shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
            <div class="flex items-center mb-6">
              <div class="w-12 h-12 bg-yellow-400 text-purple-900 rounded-full flex items-center justify-center font-bold text-xl mr-4">
                2
              </div>
              <h3 class="text-xl font-bold">Isi Informasi Toko</h3>
            </div>
            <p class="text-purple-100 leading-relaxed">Lengkapi profil toko dan harga item supaya pembeli percaya dan tertarik dengan produk Anda.</p>
          </div>
          <!-- Connector Line -->
          <div class="hidden md:block absolute top-1/2 -right-4 w-8 h-1 bg-gray-300 transform -translate-y-1/2"></div>
        </div>
        
        <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-2xl p-8 text-white shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
          <div class="flex items-center mb-6">
            <div class="w-12 h-12 bg-yellow-400 text-green-900 rounded-full flex items-center justify-center font-bold text-xl mr-4">
              3
            </div>
            <h3 class="text-xl font-bold">Jual Dengan Aman</h3>
          </div>
          <p class="text-green-100 leading-relaxed">Transaksi aman dan cepat tanpa ribet, mulai jajakan produk Anda dan raih keuntungan maksimal.</p>
        </div>
      </div>
      
      <div class="text-center">
        <div class="inline-flex items-center bg-yellow-100 text-yellow-800 px-6 py-3 rounded-full font-semibold">
          ⚡ Pembayaran Saldo Cepat Cair Dalam 12 Jam
        </div>
      </div>
    </div>
  </section>

  <!-- Features Section -->
  <section class="py-20 bg-gradient-to-br from-gray-50 to-blue-50" aria-label="Fitur Handal Tokoku">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-16">
        <h2 class="text-4xl font-bold text-gray-900 mb-4">Fitur Handal</h2>
        <p class="text-xl text-gray-600 max-w-2xl mx-auto">Dilengkapi dengan berbagai fitur canggih untuk mendukung kesuksesan bisnis online Anda</p>
      </div>
      
      <div class="grid lg:grid-cols-3 gap-8">
        <div class="group bg-white rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100">
          <div class="w-20 h-20 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center mb-6 mx-auto group-hover:scale-110 transition-transform duration-300">
            <span class="text-3xl text-white">📋</span>
          </div>
          <h3 class="text-2xl font-bold text-gray-900 mb-4 text-center">Kelola Toko & Produk</h3>
          <p class="text-gray-600 text-center leading-relaxed">Dashboard lengkap dan intuitif untuk mengelola toko dan produk Anda dengan mudah dan efisien.</p>
          <div class="mt-6 flex justify-center">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
              🚀 Easy to Use
            </span>
          </div>
        </div>
        
        <div class="group bg-white rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100">
          <div class="w-20 h-20 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl flex items-center justify-center mb-6 mx-auto group-hover:scale-110 transition-transform duration-300">
            <span class="text-3xl text-white">⏱️</span>
          </div>
          <h3 class="text-2xl font-bold text-gray-900 mb-4 text-center">Pembayaran Cepat</h3>
          <p class="text-gray-600 text-center leading-relaxed">Saldo langsung cair ke rekening dalam 12 jam kerja. Transaksi cepat, aman, dan terpercaya.</p>
          <div class="mt-6 flex justify-center">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
              ⚡ Super Fast
            </span>
          </div>
        </div>
        
        <div class="group bg-white rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100">
          <div class="w-20 h-20 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center mb-6 mx-auto group-hover:scale-110 transition-transform duration-300">
            <span class="text-3xl text-white">🔗</span>
          </div>
          <h3 class="text-2xl font-bold text-gray-900 mb-4 text-center">Integrasi API</h3>
          <p class="text-gray-600 text-center leading-relaxed">Otomatisasi toko dengan berbagai integrasi API siap pakai. Tingkatkan efisiensi bisnis Anda.</p>
          <div class="mt-6 flex justify-center">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-purple-100 text-purple-800">
              🤖 Automated
            </span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Pricing Section -->
  <section class="py-20 bg-white" aria-label="Biaya Jual Rendah dan Aman">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-16">
        <h2 class="text-4xl font-bold text-gray-900 mb-4">Biaya Jual Rendah dan Aman</h2>
        <p class="text-xl text-gray-600 max-w-3xl mx-auto">Nikmati tarif kompetitif dengan berbagai keuntungan eksklusif untuk seller</p>
      </div>
      
      <!-- Benefits Grid -->
      <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
        <div class="bg-green-50 border border-green-200 rounded-2xl p-6 text-center hover:shadow-lg transition-shadow duration-300">
          <div class="w-12 h-12 bg-green-500 rounded-full flex items-center justify-center mx-auto mb-4">
            <span class="text-white text-xl">🆓</span>
          </div>
          <p class="text-sm font-semibold text-green-800">Gratis biaya admin 10 transaksi pertama untuk Pengguna Baru</p>
        </div>
        <div class="bg-blue-50 border border-blue-200 rounded-2xl p-6 text-center hover:shadow-lg transition-shadow duration-300">
          <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center mx-auto mb-4">
            <span class="text-white text-xl">📝</span>
          </div>
          <p class="text-sm font-semibold text-blue-800">Tanpa biaya listing produk</p>
        </div>
        <div class="bg-yellow-50 border border-yellow-200 rounded-2xl p-6 text-center hover:shadow-lg transition-shadow duration-300">
          <div class="w-12 h-12 bg-yellow-500 rounded-full flex items-center justify-center mx-auto mb-4">
            <span class="text-white text-xl">💰</span>
          </div>
          <p class="text-sm font-semibold text-yellow-800">Keuntungan langsung masuk ke akun Anda</p>
        </div>
        <div class="bg-purple-50 border border-purple-200 rounded-2xl p-6 text-center hover:shadow-lg transition-shadow duration-300">
          <div class="w-12 h-12 bg-purple-500 rounded-full flex items-center justify-center mx-auto mb-4">
            <span class="text-white text-xl">🔒</span>
          </div>
          <p class="text-sm font-semibold text-purple-800">Transaksi dan pencairan dana aman serta terjamin</p>
        </div>
      </div>
      
      <!-- Pricing Table -->
      <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden border border-gray-200">
          <div class="bg-gradient-to-r from-blue-600 to-purple-600 px-8 py-4">
            <h3 class="text-lg font-bold text-white text-center">Tabel Biaya Transaksi Tokoku</h3>
          </div>
          <div class="overflow-x-auto">
            <table class="w-full">
              <thead class="bg-gray-50">
                <tr>
                  <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Jenis Produk</th>
                  <th class="px-6 py-4 text-center text-sm font-semibold text-gray-900">Biaya Admin</th>
                  <th class="px-6 py-4 text-center text-sm font-semibold text-gray-900">Estimasi Pembayaran</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-200">
                <tr class="hover:bg-gray-50 transition-colors duration-200">
                  <td class="px-6 py-4 text-sm text-gray-900 font-medium">🎮 Voucher Game</td>
                  <td class="px-6 py-4 text-center">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">5%</span>
                  </td>
                  <td class="px-6 py-4 text-center">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">12 Jam</span>
                  </td>
                </tr>
                <tr class="hover:bg-gray-50 transition-colors duration-200">
                  <td class="px-6 py-4 text-sm text-gray-900 font-medium">⚔️ Item Game</td>
                  <td class="px-6 py-4 text-center">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">5%</span>
                  </td>
                  <td class="px-6 py-4 text-center">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">12 Jam</span>
                  </td>
                </tr>
                <tr class="hover:bg-gray-50 transition-colors duration-200">
                  <td class="px-6 py-4 text-sm text-gray-900 font-medium">👤 Akun Game</td>
                  <td class="px-6 py-4 text-center">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">7%</span>
                  </td>
                  <td class="px-6 py-4 text-center">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">12 Jam</span>
                  </td>
                </tr>
                <tr class="hover:bg-gray-50 transition-colors duration-200">
                  <td class="px-6 py-4 text-sm text-gray-900 font-medium">💳 Saldo Game/Top Up</td>
                  <td class="px-6 py-4 text-center">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">5%</span>
                  </td>
                  <td class="px-6 py-4 text-center">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">12 Jam</span>
                  </td>
                </tr>
                <tr class="hover:bg-gray-50 transition-colors duration-200">
                  <td class="px-6 py-4 text-sm text-gray-900 font-medium">📱 Produk Digital Lain</td>
                  <td class="px-6 py-4 text-center">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">5%</span>
                  </td>
                  <td class="px-6 py-4 text-center">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">12 Jam</span>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
        
        <!-- Special Offer Banner -->
        <div class="mt-8 bg-gradient-to-r from-green-500 to-emerald-600 rounded-2xl p-6 text-center shadow-xl">
          <div class="flex items-center justify-center mb-2">
            <span class="text-3xl mr-2">🎉</span>
            <h4 class="text-xl font-bold text-white">Promo Spesial!</h4>
          </div>
          <p class="text-green-100 font-semibold">Gratis Biaya Admin 10 Transaksi Pertama untuk Pengguna Baru</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Bank Partners Section -->
  <section class="py-16 bg-gradient-to-r from-gray-50 to-blue-50" aria-label="Bank Partner Tokoku">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
      <div class="mb-12">
        <h3 class="text-3xl font-bold text-gray-900 mb-4">Cairkan Cepat dan Kapan Saja</h3>
        <p class="text-xl text-gray-600 max-w-3xl mx-auto">
          Dapatkan pencairan mudah dan cepat ke berbagai bank terpercaya di Indonesia
        </p>
      </div>
      
      <div class="grid grid-cols-2 md:grid-cols-5 gap-8 items-center justify-items-center">
        <div class="group p-6 bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 w-full">
          <div class="w-16 h-16 bg-blue-100 rounded-xl flex items-center justify-center mx-auto mb-3 group-hover:bg-blue-200 transition-colors duration-300">
            <span class="text-2xl font-bold text-blue-600">BCA</span>
          </div>
          <p class="text-sm font-semibold text-gray-700">Bank BCA</p>
        </div>
        
        <div class="group p-6 bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 w-full">
          <div class="w-16 h-16 bg-yellow-100 rounded-xl flex items-center justify-center mx-auto mb-3 group-hover:bg-yellow-200 transition-colors duration-300">
            <span class="text-xl font-bold text-yellow-600">MAN</span>
          </div>
          <p class="text-sm font-semibold text-gray-700">Bank Mandiri</p>
        </div>
        
        <div class="group p-6 bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 w-full">
          <div class="w-16 h-16 bg-blue-100 rounded-xl flex items-center justify-center mx-auto mb-3 group-hover:bg-blue-200 transition-colors duration-300">
            <span class="text-2xl font-bold text-blue-600">BRI</span>
          </div>
          <p class="text-sm font-semibold text-gray-700">Bank BRI</p>
        </div>
        
        <div class="group p-6 bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 w-full">
          <div class="w-16 h-16 bg-green-100 rounded-xl flex items-center justify-center mx-auto mb-3 group-hover:bg-green-200 transition-colors duration-300">
            <span class="text-2xl font-bold text-green-600">BTN</span>
          </div>
          <p class="text-sm font-semibold text-gray-700">Bank BTN</p>
        </div>
        
        <div class="group p-6 bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 w-full">
          <div class="w-16 h-16 bg-red-100 rounded-xl flex items-center justify-center mx-auto mb-3 group-hover:bg-red-200 transition-colors duration-300">
            <span class="text-xl font-bold text-red-600">MAY</span>
          </div>
          <p class="text-sm font-semibold text-gray-700">Maybank</p>
        </div>
      </div>
      
      <!-- Additional features -->
      <div class="mt-12 grid md:grid-cols-3 gap-6 max-w-4xl mx-auto">
        <div class="bg-white rounded-xl p-6 shadow-lg">
          <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
            <span class="text-xl">⚡</span>
          </div>
          <h4 class="font-semibold text-gray-900 mb-2">Pencairan Cepat</h4>
          <p class="text-sm text-gray-600">Saldo masuk dalam 12 jam kerja</p>
        </div>
        <div class="bg-white rounded-xl p-6 shadow-lg">
          <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3">
            <span class="text-xl">🔒</span>
          </div>
          <h4 class="font-semibold text-gray-900 mb-2">Transaksi Aman</h4>
          <p class="text-sm text-gray-600">Sistem keamanan berlapis</p>
        </div>
        <div class="bg-white rounded-xl p-6 shadow-lg">
          <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-3">
            <span class="text-xl">📱</span>
          </div>
          <h4 class="font-semibold text-gray-900 mb-2">Mudah Digunakan</h4>
          <p class="text-sm text-gray-600">Interface yang user-friendly</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Testimonials Section -->
  <section class="py-20 bg-white" aria-label="Testimoni">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-16">
        <h2 class="text-4xl font-bold text-gray-900 mb-4">Kata mereka yang sukses berjualan di Tokoku</h2>
        <p class="text-xl text-gray-600 max-w-3xl mx-auto">Dengarkan pengalaman nyata dari para seller yang telah merasakan kesuksesan bersama platform kami</p>
      </div>
      
      <div class="grid lg:grid-cols-3 gap-8">
        <!-- Testimonial 1 -->
        <article class="bg-gradient-to-br from-blue-50 to-indigo-100 rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
          <div class="flex items-center mb-6">
            <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-full flex items-center justify-center mr-4">
              <span class="text-white font-bold text-xl">AT</span>
            </div>
            <div>
              <h4 class="font-bold text-gray-900">Alfin Tantowi</h4>
              <p class="text-sm text-blue-600 font-semibold">DIGITAL STORES</p>
            </div>
          </div>
          <div class="mb-6">
            <div class="flex mb-2">
              <span class="text-yellow-400">★★★★★</span>
            </div>
            <p class="text-gray-700 italic leading-relaxed">"Layanan cepat dan mudah membuat saya lebih fokus berjualan. Platform yang benar-benar membantu mengembangkan bisnis saya."</p>
          </div>
          <div class="bg-white rounded-xl p-4 shadow-inner">
            <div class="flex items-center justify-between text-sm">
              <span class="text-gray-600">Monthly Revenue:</span>
              <span class="font-bold text-green-600">$2,500+</span>
            </div>
          </div>
        </article>

        <!-- Testimonial 2 -->
        <article class="bg-gradient-to-br from-purple-50 to-pink-100 rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
          <div class="flex items-center mb-6">
            <div class="w-16 h-16 bg-gradient-to-r from-purple-500 to-pink-600 rounded-full flex items-center justify-center mr-4">
              <span class="text-white font-bold text-xl">RK</span>
            </div>
            <div>
              <h4 class="font-bold text-gray-900">Rizky Kurniawan</h4>
              <p class="text-sm text-purple-600 font-semibold">REEV STORE</p>
            </div>
          </div>
          <div class="mb-6">
            <div class="flex mb-2">
              <span class="text-yellow-400">★★★★★</span>
            </div>
            <p class="text-gray-700 italic leading-relaxed">"Sistem aman dan terpercaya, cocok untuk mulai bisnis game saya. Fitur-fiturnya lengkap dan mudah digunakan."</p>
          </div>
          <div class="bg-white rounded-xl p-4 shadow-inner">
            <div class="flex items-center justify-between text-sm">
              <span class="text-gray-600">Monthly Revenue:</span>
              <span class="font-bold text-green-600">$1,800+</span>
            </div>
          </div>
        </article>

        <!-- Testimonial 3 -->
        <article class="bg-gradient-to-br from-green-50 to-emerald-100 rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
          <div class="flex items-center mb-6">
            <div class="w-16 h-16 bg-gradient-to-r from-green-500 to-emerald-600 rounded-full flex items-center justify-center mr-4">
              <span class="text-white font-bold text-xl">KI</span>
            </div>
            <div>
              <h4 class="font-bold text-gray-900">Khairul Ihwan</h4>
              <p class="text-sm text-green-600 font-semibold">RA GAMING</p>
            </div>
          </div>
          <div class="mb-6">
            <div class="flex mb-2">
              <span class="text-yellow-400">★★★★★</span>
            </div>
            <p class="text-gray-700 italic leading-relaxed">"Banyak fitur membantu jualan jadi lebih maksimal. Customer support yang responsif dan pembayaran yang cepat."</p>
          </div>
          <div class="bg-white rounded-xl p-4 shadow-inner">
            <div class="flex items-center justify-between text-sm">
              <span class="text-gray-600">Monthly Revenue:</span>
              <span class="font-bold text-green-600">$3,200+</span>
            </div>
          </div>
        </article>
      </div>
      
      <!-- Stats Section -->
      <div class="mt-16 bg-gradient-to-r from-blue-600 to-purple-600 rounded-2xl p-8 text-center text-white">
        <h3 class="text-2xl font-bold mb-8">Bergabunglah dengan Komunitas Seller Sukses!</h3>
        <div class="grid md:grid-cols-4 gap-8">
          <div>
            <div class="text-3xl font-bold text-yellow-300">98%</div>
            <div class="text-blue-100">Satisfaction Rate</div>
          </div>
          <div>
            <div class="text-3xl font-bold text-yellow-300">24/7</div>
            <div class="text-blue-100">Customer Support</div>
          </div>
          <div>
            <div class="text-3xl font-bold text-yellow-300">12H</div>
            <div class="text-blue-100">Fast Payout</div>
          </div>
          <div>
            <div class="text-3xl font-bold text-yellow-300">5%</div>
            <div class="text-blue-100">Low Fees</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Support Section -->
  <section class="py-20 bg-gradient-to-br from-gray-50 to-blue-50" aria-label="Dukungan Dari Kami">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-16">
        <h3 class="text-4xl font-bold text-gray-900 mb-4">Dukungan dari kami kapanpun dibutuhkan</h3>
        <p class="text-xl text-gray-600 max-w-3xl mx-auto">Tim profesional kami siap membantu Anda 24/7 untuk memastikan kesuksesan bisnis online Anda</p>
      </div>
      
      <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
        <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 text-center">
          <div class="w-20 h-20 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-6">
            <span class="text-3xl text-white">💬</span>
          </div>
          <h4 class="text-xl font-bold text-gray-900 mb-4">Customer Service 24/7</h4>
          <p class="text-gray-600 leading-relaxed">Layanan cepat untuk pertanyaan dan kendala Anda selama jualan melalui live chat, email, atau telepon.</p>
        </div>
        
        <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 text-center">
          <div class="w-20 h-20 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl flex items-center justify-center mx-auto mb-6">
            <span class="text-3xl text-white">📈</span>
          </div>
          <h4 class="text-xl font-bold text-gray-900 mb-4">Panel Eksklusif Penjual</h4>
          <p class="text-gray-600 leading-relaxed">Dashboard lengkap dengan analytics mendalam, laporan penjualan, dan fitur manajemen toko yang canggih.</p>
        </div>
        
        <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 text-center">
          <div class="w-20 h-20 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-6">
            <span class="text-3xl text-white">🤝</span>
          </div>
          <h4 class="text-xl font-bold text-gray-900 mb-4">Komunitas Penjual</h4>
          <p class="text-gray-600 leading-relaxed">Bergabung dengan komunitas seller aktif untuk berbagi tips, strategi, dan pengalaman bisnis.</p>
        </div>
        
        <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 text-center">
          <div class="w-20 h-20 bg-gradient-to-br from-orange-500 to-orange-600 rounded-2xl flex items-center justify-center mx-auto mb-6">
            <span class="text-3xl text-white">🌐</span>
          </div>
          <h4 class="text-xl font-bold text-gray-900 mb-4">Online Gathering</h4>
          <p class="text-gray-600 leading-relaxed">Event rutin berupa webinar, workshop, dan meetup untuk networking dan pengembangan skill.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- FAQ Section -->
  <section class="py-20 bg-white" aria-label="Pertanyaan seputar Tokoku">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-16">
        <h2 class="text-4xl font-bold text-gray-900 mb-4">Pertanyaan seputar Tokoku</h2>
        <p class="text-xl text-gray-600 max-w-3xl mx-auto">Temukan jawaban untuk pertanyaan yang sering diajukan oleh calon seller</p>
      </div>
      
      <div class="grid lg:grid-cols-2 gap-8 max-w-6xl mx-auto">
        <!-- Left Column -->
        <div class="space-y-6">
          <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-2xl p-6 border-l-4 border-blue-500">
            <h4 class="text-lg font-bold text-blue-900 mb-3">Bagaimana cara menjual produk di Tokoku?</h4>
            <p class="text-gray-700">Daftarkan akun, lengkapi verifikasi, upload produk dengan deskripsi menarik, dan mulai jual produk dengan mudah melalui dashboard seller.</p>
          </div>
          
          <div class="bg-gradient-to-r from-green-50 to-emerald-50 rounded-2xl p-6 border-l-4 border-green-500">
            <h4 class="text-lg font-bold text-green-900 mb-3">Berapa tarif biaya admin untuk penjual?</h4>
            <p class="text-gray-700">Biaya admin sangat kompetitif mulai dari 5% tergantung kategori produk, plus ada promo gratis biaya admin 10 transaksi pertama untuk member baru.</p>
          </div>
          
          <div class="bg-gradient-to-r from-purple-50 to-pink-50 rounded-2xl p-6 border-l-4 border-purple-500">
            <h4 class="text-lg font-bold text-purple-900 mb-3">Bagaimana cara mencairkan dana ke rekening?</h4>
            <p class="text-gray-700">Saldo Anda dapat dicairkan ke berbagai bank populer (BCA, Mandiri, BRI, BTN, Maybank) dengan cepat dalam 12 jam kerja.</p>
          </div>
        </div>
        
        <!-- Right Column -->
        <div class="space-y-6">
          <div class="bg-gradient-to-r from-yellow-50 to-orange-50 rounded-2xl p-6 border-l-4 border-yellow-500">
            <h4 class="text-lg font-bold text-orange-900 mb-3">Apakah bisa menjual produk dari luar negeri?</h4>
            <p class="text-gray-700">Ya, Tokoku mendukung penjualan ke banyak negara dengan sistem otomatis dan dukungan multi-currency untuk jangkauan global.</p>
          </div>
          
          <div class="bg-gradient-to-r from-red-50 to-pink-50 rounded-2xl p-6 border-l-4 border-red-500">
            <h4 class="text-lg font-bold text-red-900 mb-3">Bagaimana sistem proteksi transaksi?</h4>
            <p class="text-gray-700">Semua transaksi dijamin aman dengan sistem escrow, enkripsi SSL, dan ada layanan customer support aktif 24/7 untuk menangani dispute.</p>
          </div>
          
          <div class="bg-gradient-to-r from-teal-50 to-cyan-50 rounded-2xl p-6 border-l-4 border-teal-500">
            <h4 class="text-lg font-bold text-teal-900 mb-3">Apa saja fitur penunjang untuk penjual?</h4>
            <p class="text-gray-700">Dashboard analytics lengkap, integrasi API untuk otomasi, fitur promo & diskon, laporan statistik real-time, dan akses ke komunitas seller eksklusif.</p>
          </div>
        </div>
      </div>
      
      <!-- Contact CTA -->
      <div class="mt-16 text-center">
        <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-2xl p-8 inline-block">
          <h3 class="text-2xl font-bold text-white mb-4">Masih ada pertanyaan lain?</h3>
          <p class="text-blue-100 mb-6">Tim support kami siap membantu Anda 24/7</p>
          <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <button class="bg-white text-blue-600 font-semibold px-6 py-3 rounded-full hover:bg-gray-100 transition-colors duration-300">
              💬 Live Chat
            </button>
            <button class="bg-yellow-500 text-gray-900 font-semibold px-6 py-3 rounded-full hover:bg-yellow-400 transition-colors duration-300">
              📧 Email Support
            </button>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA Section -->
  <section class="relative py-20 bg-gradient-to-r from-blue-900 via-purple-900 to-indigo-900 overflow-hidden">
    <!-- Animated background elements -->
    <div class="absolute inset-0 overflow-hidden">
      <div class="absolute -top-10 -left-10 w-40 h-40 bg-yellow-400 rounded-full opacity-10 animate-pulse"></div>
      <div class="absolute top-20 right-10 w-32 h-32 bg-green-400 rounded-full opacity-10 animate-pulse" style="animation-delay: 2s;"></div>
      <div class="absolute bottom-10 left-1/3 w-24 h-24 bg-pink-400 rounded-full opacity-10 animate-pulse" style="animation-delay: 4s;"></div>
    </div>
    
    <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
      <div class="mb-8">
        <h2 class="text-4xl md:text-5xl font-bold text-white mb-6 leading-tight">
          Tunggu apa lagi? 
          <br />
          <span class="text-yellow-400">Ayo jualan di Tokoku sekarang!</span>
        </h2>
        <p class="text-xl text-blue-100 max-w-2xl mx-auto">
          Bergabunglah dengan ribuan seller sukses dan mulai meraih penghasilan dari passion gaming Anda
        </p>
      </div>
      
      <div class="flex flex-col sm:flex-row gap-6 justify-center items-center">
        <a href="/auth" class="group bg-yellow-500 hover:bg-yellow-400 text-gray-900 font-bold py-4 px-10 rounded-full transition-all duration-300 transform hover:scale-105 shadow-2xl">
          <span class="flex items-center">
            <span class="mr-2 text-xl">🚀</span>
            Daftar Sekarang
            <span class="ml-2 group-hover:translate-x-1 transition-transform duration-300">→</span>
          </span>
        </a>
        <a href="/auth" class="group bg-transparent border-2 border-white text-white hover:bg-white hover:text-gray-900 font-semibold py-4 px-10 rounded-full transition-all duration-300 transform hover:scale-105">
          <span class="flex items-center">
            <span class="mr-2">👋</span>
            Login
          </span>
        </a>
      </div>
      
      <!-- Stats or features -->
      <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
        <div class="text-white">
          <div class="text-3xl font-bold text-yellow-400">10K+</div>
          <div class="text-blue-200">Active Sellers</div>
        </div>
        <div class="text-white">
          <div class="text-3xl font-bold text-yellow-400">50K+</div>
          <div class="text-blue-200">Successful Transactions</div>
        </div>
        <div class="text-white">
          <div class="text-3xl font-bold text-yellow-400">12 Hours</div>
          <div class="text-blue-200">Fast Payout</div>
        </div>
      </div>
    </div>
  </section>

</main>

<footer class="bg-gray-900 text-gray-300">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="grid md:grid-cols-4 gap-8">
      <!-- Logo and description -->
      <div class="md:col-span-2">
        <div class="flex items-center mb-4">
          <div class="w-10 h-10 bg-gradient-to-r from-blue-600 to-purple-600 rounded-lg flex items-center justify-center mr-3">
            <span class="text-white font-bold text-lg">T</span>
          </div>
          <span class="text-2xl font-bold text-white">Tokoku</span>
        </div>
        <p class="text-gray-400 max-w-md leading-relaxed">
          Platform terpercaya untuk menjual produk gaming ke jutaan gamers di seluruh dunia. 
          Mulai berjualan sekarang dan raih penghasilan maksimal.
        </p>
        <div class="flex space-x-4 mt-6">
          <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-blue-600 transition-colors duration-300">
            <span class="text-white">📘</span>
          </a>
          <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-blue-400 transition-colors duration-300">
            <span class="text-white">🐦</span>
          </a>
          <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-pink-600 transition-colors duration-300">
            <span class="text-white">📷</span>
          </a>
        </div>
      </div>
      
      <!-- Quick Links -->
      <div>
        <h3 class="text-white font-semibold mb-4">Quick Links</h3>
        <ul class="space-y-2">
          <li><a href="#" class="text-gray-400 hover:text-white transition-colors duration-200">Cara Daftar</a></li>
          <li><a href="#" class="text-gray-400 hover:text-white transition-colors duration-200">Biaya & Tarif</a></li>
          <li><a href="#" class="text-gray-400 hover:text-white transition-colors duration-200">Tutorial</a></li>
          <li><a href="#" class="text-gray-400 hover:text-white transition-colors duration-200">FAQ</a></li>
        </ul>
      </div>
      
      <!-- Support -->
      <div>
        <h3 class="text-white font-semibold mb-4">Support</h3>
        <ul class="space-y-2">
          <li><a href="#" class="text-gray-400 hover:text-white transition-colors duration-200">Help Center</a></li>
          <li><a href="#" class="text-gray-400 hover:text-white transition-colors duration-200">Contact Us</a></li>
          <li><a href="#" class="text-gray-400 hover:text-white transition-colors duration-200">Live Chat</a></li>
          <li><a href="#" class="text-gray-400 hover:text-white transition-colors duration-200">Community</a></li>
        </ul>
      </div>
    </div>
    
    <!-- Bottom bar -->
    <div class="border-t border-gray-800 mt-12 pt-8 flex flex-col md:flex-row justify-between items-center">
      <p class="text-gray-400 text-sm">&copy; 2024 Tokoku. All rights reserved.</p>
      <div class="flex space-x-6 mt-4 md:mt-0">
        <a href="#" class="text-gray-400 hover:text-white text-sm transition-colors duration-200">Privacy Policy</a>
        <a href="#" class="text-gray-400 hover:text-white text-sm transition-colors duration-200">Terms of Service</a>
        <a href="#" class="text-gray-400 hover:text-white text-sm transition-colors duration-200">Cookie Policy</a>
      </div>
    </div>
  </div>
</footer>

<script>
  // Modern Tabs functionality with Tailwind
  document.addEventListener('DOMContentLoaded', function() {
    const tabButtons = document.querySelectorAll('.tab-btn');
    const tabContents = document.querySelectorAll('.tab-content');

    tabButtons.forEach(button => {
      button.addEventListener('click', () => {
        // Remove active state from all buttons
        tabButtons.forEach(btn => {
          btn.classList.remove('active', 'bg-blue-600', 'text-white', 'shadow-lg');
          btn.classList.add('bg-white', 'text-gray-600', 'hover:bg-gray-100');
          btn.setAttribute('aria-selected', 'false');
        });

        // Hide all tab contents
        tabContents.forEach(content => {
          content.classList.add('hidden');
        });

        // Activate clicked button
        button.classList.remove('bg-white', 'text-gray-600', 'hover:bg-gray-100');
        button.classList.add('active', 'bg-blue-600', 'text-white', 'shadow-lg');
        button.setAttribute('aria-selected', 'true');

        // Show corresponding content
        const targetId = button.getAttribute('aria-controls');
        const targetContent = document.getElementById(targetId);
        if (targetContent) {
          targetContent.classList.remove('hidden');
        }
      });
    });

    // Button click handlers with modern alerts
    const showAlert = (message, type = 'success') => {
      // Create a modern notification instead of alert
      const notification = document.createElement('div');
      notification.className = `fixed top-4 right-4 p-4 rounded-lg shadow-lg z-50 transform transition-all duration-300 translate-x-full`;
      
      if (type === 'success') {
        notification.classList.add('bg-green-500', 'text-white');
        notification.innerHTML = `
          <div class="flex items-center">
            <span class="mr-2">✅</span>
            <span>${message}</span>
          </div>
        `;
      }
      
      document.body.appendChild(notification);
      
      // Animate in
      setTimeout(() => {
        notification.classList.remove('translate-x-full');
      }, 100);
      
      // Remove after 3 seconds
      setTimeout(() => {
        notification.classList.add('translate-x-full');
        setTimeout(() => {
          document.body.removeChild(notification);
        }, 300);
      }, 3000);
    };

    // Button event listeners
    const btnTontonDemo = document.getElementById('btnTontonDemo');
    
    if (btnTontonDemo) {
      btnTontonDemo.addEventListener('click', () => {
        showAlert('Demo video akan segera dimuat 🎬');
      });
    }

    // Add smooth scrolling
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
          target.scrollIntoView({
            behavior: 'smooth'
          });
        }
      });
    });
  });
</script>

</body>
</html>
