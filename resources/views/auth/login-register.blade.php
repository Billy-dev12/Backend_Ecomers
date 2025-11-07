<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Login & Register - Tokoku</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body {
      font-family: 'Inter', sans-serif;
    }
    /* Container slide effect */
    .form-container {
      transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
      width: 200%;
      display: flex;
      will-change: transform;
    }
    /* Custom scrollbar */
    ::-webkit-scrollbar {
      width: 6px;
    }
    ::-webkit-scrollbar-thumb {
      background-color: #60a5fa;
      border-radius: 10px;
    }
    /* Alert animations */
    @keyframes slideInRight {
      from {
        transform: translateX(400px);
        opacity: 0;
      }
      to {
        transform: translateX(0);
        opacity: 1;
      }
    }
    @keyframes slideOutRight {
      from {
        transform: translateX(0);
        opacity: 1;
      }
      to {
        transform: translateX(400px);
        opacity: 0;
      }
    }
    .toast-enter {
      animation: slideInRight 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
    }
    .toast-exit {
      animation: slideOutRight 0.3s ease-in;
    }
  </style>
</head>
<body class="bg-gradient-to-br from-gray-50 via-blue-50 to-indigo-50 min-h-screen flex flex-col text-gray-800">

  <!-- Toast Notification Container (Kanan Atas) -->
  <div id="toastContainer" class="fixed top-4 right-4 z-50 space-y-3 max-w-sm w-full px-4"></div>

  <!-- Header -->
  <header class="flex items-center justify-between px-8 py-5 bg-white shadow-sm sticky top-0 z-20 border-b border-gray-100">
    <div class="flex items-center space-x-3">
      <div class="w-10 h-10 bg-gradient-to-r from-blue-600 to-purple-600 rounded-lg flex items-center justify-center">
        <span class="text-white font-bold text-lg">T</span>
      </div>
      <div class="text-2xl font-bold text-gray-900">
        Tokoku
      </div>
    </div>
    <a href="/"
       class="rounded-lg border border-blue-600 text-blue-600 px-5 py-2.5 font-medium transition-all hover:bg-blue-600 hover:text-white shadow-sm active:scale-95 flex items-center gap-2">
       <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
         <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
       </svg>
       Kembali ke Beranda
    </a>
  </header>

  <!-- Main Content -->
  <main class="flex flex-1 justify-center items-center p-10 max-w-7xl mx-auto w-full">

    <!-- Left Illustration & Text -->
    <section class="hidden lg:flex flex-col justify-center w-1/2 pr-16 max-w-lg">
      <div class="relative bg-gradient-to-br from-blue-50 to-indigo-100 rounded-3xl p-12 flex flex-col items-center shadow-xl">
        <!-- Icon SVG Professional -->
        <div class="mb-8 relative">
          <div class="w-48 h-48 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center shadow-2xl">
            <svg class="w-24 h-24 text-white" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 003.75-.615A2.993 2.993 0 009.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 002.25 1.016c.896 0 1.7-.393 2.25-1.016a3.001 3.001 0 003.75.614m-16.5 0a3.004 3.004 0 01-.621-4.72L4.318 3.44A1.5 1.5 0 015.378 3h13.243a1.5 1.5 0 011.06.44l1.19 1.189a3 3 0 01-.621 4.72m-13.5 8.65h3.75a.75.75 0 00.75-.75V13.5a.75.75 0 00-.75-.75H6.75a.75.75 0 00-.75.75v3.75c0 .415.336.75.75.75z" />
            </svg>
          </div>
          <!-- Decorative circles -->
          <div class="absolute -top-4 -right-4 w-20 h-20 bg-yellow-400 rounded-full opacity-20 animate-pulse"></div>
          <div class="absolute -bottom-4 -left-4 w-16 h-16 bg-green-400 rounded-full opacity-20 animate-pulse" style="animation-delay: 1s;"></div>
        </div>

        <div class="bg-white px-10 py-6 rounded-2xl shadow-lg text-center max-w-sm">
          <h3 class="text-2xl font-bold text-gray-900 mb-2">
            Mulai Berjualan Sekarang!
          </h3>
          <p class="text-gray-600 text-sm leading-relaxed">
            Bergabunglah dengan ribuan seller sukses dan raih penghasilan dari produk gaming Anda
          </p>
        </div>
      </div>
    </section>

    <!-- Right Forms -->
    <section class="w-full lg:w-1/2 max-w-md bg-white rounded-2xl shadow-2xl overflow-hidden border border-gray-100">
      <div class="form-container" id="formContainer">

        <!-- Login Form -->
        <form id="loginForm" class="w-1/2 px-8 py-8 space-y-6">
          <div class="mb-6">
            <h2 class="text-3xl font-bold text-gray-900 mb-2 flex items-center gap-3">
              <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
              </svg>
              Masuk
            </h2>
            <p class="text-gray-600 text-sm">Masuk ke akun Tokoku Anda</p>
          </div>

          <div class="space-y-4">
            <div class="relative">
              <label for="loginEmail" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
              <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                  </svg>
                </div>
                <input type="email" id="loginEmail" name="email" required
                  class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                  placeholder="nama@email.com">
              </div>
            </div>

            <div class="relative">
              <label for="loginPassword" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
              <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                  </svg>
                </div>
                <input type="password" id="loginPassword" name="password" required
                  class="block w-full pl-10 pr-10 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                  placeholder="Masukkan password">
                <button type="button" id="toggleLoginPassword"
                  class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                  <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.478 0-8.268-2.943-9.542-7z"/>
                  </svg>
                </button>
              </div>
            </div>
          </div>

          <div class="flex items-center justify-between text-sm">
            <label class="flex items-center">
              <input type="checkbox" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
              <span class="ml-2 text-gray-600">Ingat saya</span>
            </label>
            <a href="#" class="text-blue-600 hover:text-blue-700 font-medium">Lupa password?</a>
          </div>

          <button type="submit" id="loginBtn"
            class="w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white py-3 rounded-lg font-semibold shadow-lg transition-all active:scale-95 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
            Masuk Sekarang
          </button>

          <p class="text-center text-sm text-gray-600">
            Belum punya akun?
            <button type="button" id="showRegister" class="text-blue-600 font-semibold hover:underline focus:outline-none">
              Daftar sekarang
            </button>
          </p>
        </form>

        <!-- Register Form -->
        <form id="registerForm" class="w-1/2 px-8 py-8 space-y-5">
          <div class="mb-6">
            <h2 class="text-3xl font-bold text-gray-900 mb-2 flex items-center gap-3">
              <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
              </svg>
              Daftar
            </h2>
            <p class="text-gray-600 text-sm">Bergabung sebagai Seller Tokoku</p>
          </div>

          <div class="space-y-4">
            <div class="relative">
              <label for="registerNama" class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
              <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                  </svg>
                </div>
                <input type="text" id="registerNama" name="nama" required
                  class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all"
                  placeholder="Nama lengkap Anda">
              </div>
            </div>

            <div class="relative">
              <label for="registerEmail" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
              <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                  </svg>
                </div>
                <input type="email" id="registerEmail" name="email" required
                  class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all"
                  placeholder="nama@email.com">
              </div>
            </div>

            <div class="relative">
              <label for="registerNoHp" class="block text-sm font-medium text-gray-700 mb-2">No. Handphone <span class="text-gray-400 text-xs">(Opsional)</span></label>
              <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                  </svg>
                </div>
                <input type="tel" id="registerNoHp" name="no_hp"
                  class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all"
                  placeholder="08123456789">
              </div>
            </div>

            <div class="relative">
              <label for="registerPassword" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
              <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                  </svg>
                </div>
                <input type="password" id="registerPassword" name="password" required
                  class="block w-full pl-10 pr-10 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all"
                  placeholder="Minimal 6 karakter">
                <button type="button" id="toggleRegisterPassword"
                  class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                  <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.478 0-8.268-2.943-9.542-7z"/>
                  </svg>
                </button>
              </div>
            </div>

            <div class="relative">
              <label for="registerPasswordConfirm" class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Password</label>
              <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                  </svg>
                </div>
                <input type="password" id="registerPasswordConfirm" name="password_confirmation" required
                  class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all"
                  placeholder="Ulangi password">
              </div>
            </div>
          </div>

          <!-- Hidden field for role -->
          <input type="hidden" name="peran" value="penjual">

          <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
            <div class="flex items-start gap-3">
              <div class="flex-shrink-0">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
              </div>
              <div class="flex-1">
                <p class="text-sm text-blue-800">
                  <span class="font-semibold">Sebagai Seller</span>, Anda dapat menjual produk gaming ke jutaan gamers di seluruh dunia.
                </p>
              </div>
            </div>
          </div>

          <div class="flex items-start">
            <input type="checkbox" id="terms" required class="mt-1 rounded border-gray-300 text-green-600 focus:ring-green-500">
            <label for="terms" class="ml-2 text-sm text-gray-600">
              Saya setuju dengan <a href="#" class="text-blue-600 hover:underline">Syarat & Ketentuan</a> dan <a href="#" class="text-blue-600 hover:underline">Kebijakan Privasi</a>
            </label>
          </div>

          <button type="submit" id="registerBtn"
            class="w-full bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white py-3 rounded-lg font-semibold shadow-lg transition-all active:scale-95 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
            Daftar Sekarang
          </button>

          <p class="text-center text-sm text-gray-600">
            Sudah punya akun?
            <button type="button" id="showLogin" class="text-blue-600 font-semibold hover:underline focus:outline-none">
              Masuk di sini
            </button>
          </p>
        </form>
      </div>
    </section>

  </main>

  <!-- Footer -->
  <footer class="bg-white border-t border-gray-200 text-center py-6 px-4 select-none">
    <div class="mb-2 flex justify-center items-center space-x-1">
      <img src="https://cdn-icons-png.flaticon.com/512/747/747376.png" alt="itemku logo" class="w-6 h-6 object-contain" />
      <span class="font-semibold text-sm text-[#0052cc]">itemku</span>
    </div>
    <div class="text-xs max-w-2xl mx-auto text-gray-500 leading-relaxed">
      tokoku v1.203.0 © 2014 - 2024 PT. Five Jack All Rights Reserved.<br />All other trademarks belong to their respective owners.
    </div>
  </footer>

  <!-- JavaScript -->
  <script>
    const formContainer = document.getElementById('formContainer');
    const showRegisterBtn = document.getElementById('showRegister');
    const showLoginBtn = document.getElementById('showLogin');

    // Toggle between login and register forms
    showRegisterBtn.addEventListener('click', () => {
      formContainer.style.transform = 'translateX(-50%)';
    });

    showLoginBtn.addEventListener('click', () => {
      formContainer.style.transform = 'translateX(0)';
    });

    // Toast Notification System (Slide dari kanan)
    function showToast(message, type = 'success') {
      const container = document.getElementById('toastContainer');

      // Create toast element
      const toast = document.createElement('div');
      toast.className = `toast-enter rounded-lg shadow-2xl border-2 p-4 flex items-start space-x-3 ${
        type === 'success'
          ? 'bg-green-50 border-green-400'
          : 'bg-red-50 border-red-400'
      }`;

      const icon = type === 'success'
        ? `<svg class="w-6 h-6 text-green-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
             <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
           </svg>`
        : `<svg class="w-6 h-6 text-red-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
             <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
           </svg>`;

      toast.innerHTML = `
        ${icon}
        <div class="flex-1 min-w-0">
          <p class="font-bold text-sm ${type === 'success' ? 'text-green-900' : 'text-red-900'}">
            ${type === 'success' ? '✓ Berhasil!' : '⚠ Gagal!'}
          </p>
          <p class="text-sm mt-0.5 ${type === 'success' ? 'text-green-800' : 'text-red-800'}">${message}</p>
        </div>
        <button onclick="removeToast(this.parentElement)" class="text-gray-400 hover:text-gray-600 transition-colors flex-shrink-0">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
          </svg>
        </button>
      `;

      container.appendChild(toast);

      // Auto remove after 5 seconds
      setTimeout(() => {
        removeToast(toast);
      }, 5000);
    }

    function removeToast(toast) {
      toast.classList.remove('toast-enter');
      toast.classList.add('toast-exit');
      setTimeout(() => {
        if (toast.parentElement) {
          toast.parentElement.removeChild(toast);
        }
      }, 300);
    }

    // Toggle password visibility for login
    const loginPassword = document.getElementById('loginPassword');
    const toggleLoginPassword = document.getElementById('toggleLoginPassword');
    let loginPasVisible = false;
    toggleLoginPassword.addEventListener('click', () => {
      loginPasVisible = !loginPasVisible;
      loginPassword.type = loginPasVisible ? 'text' : 'password';
      toggleLoginPassword.innerHTML = loginPasVisible
        ? `<svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
             <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
           </svg>`
        : `<svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
             <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
             <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.478 0-8.268-2.943-9.542-7z"/>
           </svg>`;
    });

    // Toggle password visibility for register
    const registerPassword = document.getElementById('registerPassword');
    const toggleRegisterPassword = document.getElementById('toggleRegisterPassword');
    let registerPasVisible = false;
    toggleRegisterPassword.addEventListener('click', () => {
      registerPasVisible = !registerPasVisible;
      registerPassword.type = registerPasVisible ? 'text' : 'password';
      toggleRegisterPassword.innerHTML = registerPasVisible
        ? `<svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
             <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
           </svg>`
        : `<svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
             <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
             <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.478 0-8.268-2.943-9.542-7z"/>
           </svg>`;
    });

    // LOGIN FORM SUBMISSION
    document.getElementById('loginForm').addEventListener('submit', async (e) => {
      e.preventDefault();

      const submitBtn = document.getElementById('loginBtn');
      const email = document.getElementById('loginEmail').value;
      const password = document.getElementById('loginPassword').value;

      // Disable button and show loading
      submitBtn.disabled = true;
      const originalBtnText = submitBtn.innerHTML;
      submitBtn.innerHTML = `
        <svg class="animate-spin h-5 w-5 mx-auto" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
      `;

      try {
        const response = await fetch('/api/auth/login', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
          },
          body: JSON.stringify({ email, password })
        });

        const data = await response.json();

        if (response.ok && data.success) {
          // VALIDASI: Hanya penjual dan admin yang boleh login di halaman ini
          if (data.data.user.peran !== 'penjual' && data.data.user.peran !== 'admin') {
            showToast('Akses ditolak! Halaman ini khusus untuk Seller/Penjual dan Admin. Anda terdaftar sebagai ' + data.data.user.peran + '.', 'error');
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalBtnText;
            return;
          }

          // Store token and user data in localStorage
          localStorage.setItem('auth_token', data.data.token);
          localStorage.setItem('user', JSON.stringify(data.data.user));

          showToast(`Selamat datang kembali, ${data.data.user.nama}!`, 'success');

          // Redirect berdasarkan role
          setTimeout(() => {
            if (data.data.user.peran === 'admin') {
              window.location.href = '/dashboard/admin';
            } else {
              window.location.href = '/dashboard/seller';
            }
          }, 1500);
        } else {
          // Handle validation errors dari server
          if (data.errors) {
            // Format error dari Laravel validation
            const errorList = Object.entries(data.errors).map(([field, messages]) => {
              return `${field}: ${messages.join(', ')}`;
            }).join('. ');
            showToast(errorList, 'error');
          } else {
            // Error message dari controller (misal: email/password salah)
            const errorMsg = data.message || 'Login gagal. Periksa email dan password Anda.';

            // Customize message untuk error umum
            if (errorMsg.includes('Email atau password salah')) {
              showToast('Email atau password yang Anda masukkan salah. Silakan coba lagi.', 'error');
            } else if (errorMsg.includes('email')) {
              showToast('Email tidak ditemukan. Pastikan Anda sudah terdaftar.', 'error');
            } else {
              showToast(errorMsg, 'error');
            }
          }

          // Re-enable button
          submitBtn.disabled = false;
          submitBtn.innerHTML = originalBtnText;
        }
      } catch (error) {
        console.error('Login error:', error);
        showToast('Terjadi kesalahan koneksi. Pastikan server Laravel berjalan.', 'error');
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalBtnText;
      }
    });

    // REGISTER FORM SUBMISSION
    document.getElementById('registerForm').addEventListener('submit', async (e) => {
      e.preventDefault();

      const submitBtn = document.getElementById('registerBtn');
      const nama = document.getElementById('registerNama').value.trim();
      const email = document.getElementById('registerEmail').value.trim();
      const no_hp = document.getElementById('registerNoHp').value.trim();
      const password = document.getElementById('registerPassword').value;
      const password_confirmation = document.getElementById('registerPasswordConfirm').value;
      const peran = 'penjual'; // Fixed role - HANYA PENJUAL

      // Client-side validation
      if (!nama || !email || !password) {
        showToast('Nama, Email, dan Password harus diisi!', 'error');
        return;
      }

      if (password !== password_confirmation) {
        showToast('Password dan konfirmasi password tidak sama!', 'error');
        return;
      }

      if (password.length < 8) {
        showToast('Password minimal 8 karakter!', 'error');
        return;
      }

      // Disable button and show loading
      submitBtn.disabled = true;
      const originalBtnText = submitBtn.innerHTML;
      submitBtn.innerHTML = `
        <svg class="animate-spin h-5 w-5 mx-auto" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
      `;

      try {
        // Prepare request body sesuai dengan AuthController
        const requestBody = {
          nama,
          email,
          password,
          password_confirmation,
          peran // Selalu 'penjual'
        };

        // Tambahkan no_hp hanya jika ada isinya (karena nullable)
        if (no_hp) {
          requestBody.no_hp = no_hp;
        }

        const response = await fetch('/api/register', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
          },
          body: JSON.stringify(requestBody)
        });

        const data = await response.json();

        if (response.ok && data.success) {
          // Store token and user data in localStorage
          localStorage.setItem('auth_token', data.data.token);
          localStorage.setItem('user', JSON.stringify(data.data.user));

          showToast(`Selamat! Akun Anda berhasil dibuat. Selamat datang, ${data.data.user.nama}!`, 'success');

          // Redirect to seller dashboard
          setTimeout(() => {
            window.location.href = '/dashboard/seller';
          }, 1500);
        } else {
          // Handle validation errors dari server
          if (data.errors) {
            // Format error dari Laravel validation dengan detail
            const errorList = Object.entries(data.errors).map(([field, messages]) => {
              const fieldName = {
                'nama': 'Nama',
                'email': 'Email',
                'password': 'Password',
                'password_confirmation': 'Konfirmasi Password',
                'no_hp': 'No. Handphone'
              }[field] || field;

              return `${fieldName}: ${messages.join(', ')}`;
            }).join('. ');

            showToast(errorList, 'error');
          } else {
            // Error message dari controller
            const errorMsg = data.message || 'Registrasi gagal. Silakan coba lagi.';

            // Customize message untuk error umum
            if (errorMsg.includes('email') && errorMsg.includes('taken')) {
              showToast('Email sudah terdaftar! Silakan gunakan email lain atau login jika Anda sudah punya akun.', 'error');
            } else if (errorMsg.includes('password')) {
              showToast('Password tidak memenuhi persyaratan. Minimal 8 karakter.', 'error');
            } else {
              showToast(errorMsg, 'error');
            }
          }

          // Re-enable button
          submitBtn.disabled = false;
          submitBtn.innerHTML = originalBtnText;
        }
      } catch (error) {
        console.error('Register error:', error);
        showToast('Terjadi kesalahan koneksi. Pastikan server Laravel berjalan.', 'error');
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalBtnText;
      }
    });

    // Check if user is already logged in
    window.addEventListener('DOMContentLoaded', () => {
      const token = localStorage.getItem('auth_token');
      const user = localStorage.getItem('user');

      if (token && user) {
        const userData = JSON.parse(user);

        // Verify token masih valid
        fetch('/api/me', {
          method: 'GET',
          headers: {
            'Accept': 'application/json',
            'Authorization': `Bearer ${token}`
          }
        })
        .then(response => {
          if (response.ok) {
            // Token valid, redirect berdasarkan role
            if (userData.peran === 'penjual') {
              window.location.href = '/dashboard/seller';
            } else if (userData.peran === 'admin') {
              window.location.href = '/dashboard/admin';
            }
          } else {
            // Token invalid, clear storage
            localStorage.clear();
          }
        })
        .catch(error => {
          console.log('Token verification failed:', error);
          // Biarkan user tetap di halaman login jika ada error
        });
      }
    });
  </script>
</body>
</html>
