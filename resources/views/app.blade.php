<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#131211">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
  <link rel="manifest" href="manifest.json">
  <link rel="apple-touch-icon" href="khairo_logo.png">
  <title>Khairo Barbershop — Karang Tengah Home Service</title>
  @vite('resources/css/app.css')
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Syne:wght@600;700;800&display=swap" rel="stylesheet">
  <style>
    * { font-family: 'Plus Jakarta Sans', sans-serif; box-sizing: border-box; }
    .font-syne { font-family: 'Syne', sans-serif; }
    body {
      background-color: #131211;
      color: #F5EFE6;
    }
    .screen { display: none; }
    .screen.active { display: block; animation: fadeSlide 0.22s ease; }
    @keyframes fadeSlide {
      from { opacity: 0; transform: translateY(6px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .pulse-dot { animation: pulseDot 2s infinite; }
    @keyframes pulseDot { 0%, 100% { opacity: 1; } 50% { opacity: 0.35; } }
    .service-card.selected {
      border-color: #D98A5F !important;
      background-color: #241E1A !important;
    }
    .pay-btn.selected {
      border-color: #D98A5F !important;
      background-color: rgba(217, 138, 95, 0.14) !important;
      color: #F5EFE6 !important;
    }
    .slot-chip.selected {
      border-color: #D98A5F !important;
      background-color: rgba(217, 138, 95, 0.2) !important;
      color: #FFFFFF !important;
    }
    .badge-btn.on {
      border-color: #D98A5F !important;
      background-color: rgba(217, 138, 95, 0.18) !important;
      color: #F5EFE6 !important;
    }
  </style>
</head>
<body class="min-h-screen bg-[#131211] text-[#F5EFE6] antialiased selection:bg-[#D98A5F]/30">

  <!-- Toast -->
  <div id="toast" class="hidden fixed top-5 left-1/2 -translate-x-1/2 z-50 bg-[#221F1D] border border-[#D98A5F]/60 text-[#F5EFE6] px-5 py-3 rounded-2xl text-sm font-semibold shadow-2xl"></div>

  <!-- Top Header (shown when logged in) -->
  <!-- Mobile: slim bar h-12 logo+nama+role only. Desktop: h-16 full nav. -->
  <header id="app-header" class="hidden sticky top-0 z-30 bg-[#131211] md:bg-[#131211]/90 md:backdrop-blur-md border-b border-[#2A2623]">
    <div class="max-w-5xl mx-auto px-4 md:px-6 h-12 md:h-16 flex items-center justify-between gap-4">
      <div class="flex items-center gap-2.5">
        <div class="w-7 h-7 md:w-9 md:h-9 rounded-xl bg-[#1E1B18] border border-[#38322D] p-1 flex items-center justify-center shrink-0">
          <img src="khairo_logo.png" alt="Khairo" class="w-full h-full object-contain">
        </div>
        <div>
          <div class="text-[9px] md:text-[10px] font-bold uppercase tracking-[0.2em] text-[#D98A5F]">Home Service</div>
          <div class="font-syne font-bold text-xs md:text-base tracking-tight text-white">KHAIRO BARBERSHOP</div>
        </div>
      </div>

      <!-- Desktop Nav Links only -->
      <nav id="desktop-nav" style="display:none" class="items-center gap-2">
        <button onclick="go('home')" id="dtab-home" class="px-4 py-2 rounded-xl text-sm font-semibold transition text-[#D98A5F] bg-[#221F1D]">Beranda</button>
        <button onclick="go('barber')" id="dtab-barber" class="px-4 py-2 rounded-xl text-sm font-semibold transition text-[#9C948A] hover:text-white">Kapster & Model</button>
        <button onclick="go('tracking')" id="dtab-tracking" class="px-4 py-2 rounded-xl text-sm font-semibold transition text-[#9C948A] hover:text-white">Aktivitas</button>
        <button onclick="go('profile')" id="dtab-profile" class="px-4 py-2 rounded-xl text-sm font-semibold transition text-[#9C948A] hover:text-white">Akun</button>
      </nav>

      <div class="flex items-center gap-2">
        <span id="header-area-badge" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#1E1B18] border border-[#2E2A26] text-xs text-[#D6CEC2]">
          <svg class="w-3.5 h-3.5 text-[#D98A5F]" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/></svg>
          <span id="header-area-text">Karang Tengah</span>
        </span>
        <span id="role-pill" class="px-2 py-1 md:px-2.5 rounded-lg bg-[#D98A5F]/15 border border-[#D98A5F]/30 text-[#D98A5F] text-[9px] md:text-[10px] font-bold uppercase tracking-wider">GUEST</span>
      </div>
    </div>
  </header>

  <!-- Main Container -->
  <main class="max-w-5xl mx-auto px-4 md:px-6 pt-5 pb-28 md:pb-14" id="main-container">

    <!-- ═══════════════════════════════════════
         SCREEN 0: AUTH (LOGIN / REGISTER)
         ═══════════════════════════════════════ -->
    <section id="screen-auth" class="screen active max-w-md mx-auto pt-4 md:pt-10">
      <div class="bg-[#1C1A17] border border-[#2E2A26] rounded-3xl p-6 md:p-8 shadow-2xl">
        <div class="text-center mb-7">
          <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-[#131211] border border-[#38322D] p-1.5 flex items-center justify-center">
            <img src="khairo_logo.png" alt="Khairo" class="w-full h-full object-contain">
          </div>
          <div class="text-[11px] font-bold uppercase tracking-[0.25em] text-[#D98A5F] mb-1">Karang Tengah · Home Service</div>
          <h1 class="font-syne text-2xl font-bold text-white">KHAIRO BARBERSHOP</h1>
          <p class="text-sm text-[#9C948A] mt-1">Masuk untuk memesan kapster atau kelola store</p>
        </div>

        <div class="grid grid-cols-2 gap-2 bg-[#131211] p-1.5 rounded-2xl border border-[#2A2623] mb-6">
          <button id="auth-tab-login" onclick="switchAuthTab('login')" class="py-2.5 rounded-xl bg-[#D98A5F] text-[#131211] font-bold text-sm transition cursor-pointer">Masuk</button>
          <button id="auth-tab-register" onclick="switchAuthTab('register')" class="py-2.5 rounded-xl text-[#9C948A] font-bold text-sm transition cursor-pointer">Daftar Baru</button>
        </div>

        <!-- Login Form -->
        <div id="form-login" class="space-y-4">
          <div>
            <label class="block text-xs font-semibold text-[#9C948A] mb-1.5">Email</label>
            <input id="login-email" type="email" value="fauzi@khairobarbershop.test" class="w-full bg-[#131211] border border-[#2E2A26] focus:border-[#D98A5F] rounded-2xl px-4 py-3.5 text-sm text-white outline-none transition">
          </div>
          <div>
            <label class="block text-xs font-semibold text-[#9C948A] mb-1.5">Password</label>
            <input id="login-password" type="password" value="password" class="w-full bg-[#131211] border border-[#2E2A26] focus:border-[#D98A5F] rounded-2xl px-4 py-3.5 text-sm text-white outline-none transition">
          </div>
          <button id="login-btn" onclick="submitLogin()" class="w-full py-4 rounded-2xl bg-gradient-to-r from-[#D98A5F] to-[#B86E48] hover:brightness-105 text-[#131211] font-bold text-base transition cursor-pointer shadow-lg">
            Masuk Sekarang
          </button>

          <div class="pt-2">
            <div class="bg-[#131211] border border-[#2A2623] rounded-2xl p-4">
              <div class="text-[10px] font-bold uppercase tracking-widest text-[#7D756B] mb-2.5">Akun Demo Cepat</div>
              <div class="grid grid-cols-2 gap-2.5">
                <button type="button" onclick="fillDemo('fauzi@khairobarbershop.test')" class="py-2.5 px-3 rounded-xl bg-[#1C1A17] hover:bg-[#26221E] border border-[#2E2A26] text-xs font-semibold text-[#F5EFE6] cursor-pointer">Customer (Fauzi)</button>
                <button type="button" onclick="fillDemo('admin@khairobarbershop.test')" class="py-2.5 px-3 rounded-xl bg-[#1C1A17] hover:bg-[#26221E] border border-[#D98A5F]/40 text-xs font-semibold text-[#D98A5F] cursor-pointer">Admin Store</button>
              </div>
            </div>
          </div>
        </div>

        <!-- Register Form -->
        <div id="form-register" class="hidden space-y-3.5">
          <div>
            <label class="block text-xs font-semibold text-[#9C948A] mb-1.5">Nama Lengkap</label>
            <input id="reg-name" type="text" placeholder="Contoh: Andi Wijaya" class="w-full bg-[#131211] border border-[#2E2A26] focus:border-[#D98A5F] rounded-2xl px-4 py-3 text-sm text-white outline-none">
          </div>
          <div>
            <label class="block text-xs font-semibold text-[#9C948A] mb-1.5">Email</label>
            <input id="reg-email" type="email" placeholder="andi@email.com" class="w-full bg-[#131211] border border-[#2E2A26] focus:border-[#D98A5F] rounded-2xl px-4 py-3 text-sm text-white outline-none">
          </div>
          <div>
            <label class="block text-xs font-semibold text-[#9C948A] mb-1.5">No. WhatsApp</label>
            <input id="reg-phone" type="text" placeholder="0812xxxxxxxx" class="w-full bg-[#131211] border border-[#2E2A26] focus:border-[#D98A5F] rounded-2xl px-4 py-3 text-sm text-white outline-none">
          </div>
          <div>
            <label class="block text-xs font-semibold text-[#9C948A] mb-1.5">Alamat Rumah (Karang Tengah & Sekitar)</label>
            <input id="reg-address" type="text" placeholder="Jl. Raden Saleh No. 10, Karang Tengah" class="w-full bg-[#131211] border border-[#2E2A26] focus:border-[#D98A5F] rounded-2xl px-4 py-3 text-sm text-white outline-none">
          </div>
          <div>
            <label class="block text-xs font-semibold text-[#9C948A] mb-1.5">Password (min. 6 karakter)</label>
            <input id="reg-password" type="password" placeholder="••••••" class="w-full bg-[#131211] border border-[#2E2A26] focus:border-[#D98A5F] rounded-2xl px-4 py-3 text-sm text-white outline-none">
          </div>
          <button id="reg-btn" onclick="submitRegister()" class="w-full py-4 rounded-2xl bg-gradient-to-r from-[#D98A5F] to-[#B86E48] text-[#131211] font-bold text-base transition cursor-pointer mt-2">
            Daftar & Masuk
          </button>
        </div>
      </div>
    </section>

    <!-- ═══════════════════════════════════════
         SCREEN 1: BERANDA (CUSTOMER)
         ═══════════════════════════════════════ -->
    <section id="screen-home" class="screen space-y-8">

      <!-- Hero Editorial Block -->
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
        <div class="lg:col-span-7 flex flex-col justify-between bg-gradient-to-br from-[#1F1B18] via-[#181614] to-[#131211] border border-[#2E2A26] rounded-3xl p-6 md:p-8">
          <div>
            <div id="today-label" class="text-xs font-medium text-[#9C948A] mb-2">Hari Ini</div>
            <h1 id="home-greeting" class="font-syne text-3xl md:text-4xl font-bold text-white leading-tight">
              Halo, Fauzi.
            </h1>
            <p class="font-syne text-2xl md:text-3xl font-bold text-[#D98A5F] leading-tight mt-1">
              Siap tampil rapi hari ini?
            </p>
            <p class="text-sm text-[#A69E94] mt-3 max-w-lg leading-relaxed">
              Kapster resmi store <span id="hero-area-name" class="text-white font-semibold">Karang Tengah, Tangerang</span> siap datang ke rumah Anda dengan alat steril & matras bawaan. Haircut mulai dari <span class="text-[#D98A5F] font-bold">Rp 30.000</span>.
            </p>
          </div>

          <div class="mt-6 pt-5 border-t border-[#2A2623] flex flex-wrap items-center justify-between gap-4">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#5EEAD4]/10 border border-[#5EEAD4]/25 text-xs font-semibold text-[#5EEAD4]">
              <span class="w-2 h-2 rounded-full bg-[#5EEAD4] pulse-dot"></span>
              <span id="ready-barber-count">Memuat status kapster...</span>
            </div>

            <div class="flex items-center gap-2.5 w-full sm:w-auto">
              <button onclick="expressAssignAndProceed()" class="flex-1 sm:flex-initial px-6 py-3.5 rounded-2xl bg-gradient-to-r from-[#D98A5F] to-[#B86E48] hover:brightness-105 text-[#131211] font-bold text-sm transition cursor-pointer shadow-lg">
                Panggil Terdekat Sekarang →
              </button>
              <button onclick="go('barber')" class="px-4 py-3.5 rounded-2xl bg-[#221F1D] hover:bg-[#2B2724] border border-[#35302B] text-sm font-semibold text-[#F5EFE6] transition cursor-pointer">
                Lihat Kapster
              </button>
            </div>
          </div>
        </div>

        <!-- Standards & Info Box -->
        <div class="lg:col-span-5 bg-[#1C1A17] border border-[#2E2A26] rounded-3xl p-6 flex flex-col justify-between gap-4">
          <div class="text-xs font-bold uppercase tracking-widest text-[#9C948A]">Standar Store Khairo</div>
          <div class="space-y-4">
            <div class="flex items-start gap-3.5">
              <div class="w-10 h-10 rounded-xl bg-[#131211] border border-[#2E2A26] flex items-center justify-center shrink-0 text-[#D98A5F]">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
              </div>
              <div>
                <div class="text-sm font-bold text-white">Alat Steril UV & Alkohol</div>
                <div class="text-xs text-[#9C948A] mt-0.5">Gunting & clipper disterilkan sebelum berangkat ke rumah Anda.</div>
              </div>
            </div>
            <div class="flex items-start gap-3.5">
              <div class="w-10 h-10 rounded-xl bg-[#131211] border border-[#2E2A26] flex items-center justify-center shrink-0 text-[#D98A5F]">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
              </div>
              <div>
                <div class="text-sm font-bold text-white">Staf Resmi In-House</div>
                <div class="text-xs text-[#9C948A] mt-0.5">Karyawan tetap store Khairo Karang Tengah, bukan freelance.</div>
              </div>
            </div>
            <div class="flex items-start gap-3.5">
              <div class="w-10 h-10 rounded-xl bg-[#131211] border border-[#2E2A26] flex items-center justify-center shrink-0 text-[#D98A5F]">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="3"/><path stroke-linecap="round" stroke-linejoin="round" d="M3 9h18"/></svg>
              </div>
              <div>
                <div class="text-sm font-bold text-white">Matras Alas Khusus</div>
                <div class="text-xs text-[#9C948A] mt-0.5">Potongan rambut tertampung rapi, lantai ruang tamu tetap bersih.</div>
              </div>
            </div>
          </div>
          <div class="pt-3 border-t border-[#2A2623] text-xs text-[#9C948A] flex items-center justify-between">
            <span>Tarif Ongkir Area</span>
            <span id="home-shipping-info" class="text-[#D98A5F] font-semibold">Mulai Rp 10.000 + Rp 3.000/km</span>
          </div>
        </div>
      </div>

      <!-- Services Section -->
      <div>
        <div class="flex flex-wrap items-end justify-between gap-2 mb-4">
          <div>
            <div class="text-xs font-bold uppercase tracking-widest text-[#9C948A]">Price List Layanan</div>
            <h2 class="font-syne text-xl md:text-2xl font-bold text-white mt-0.5">Pilih Layanan Cukur & Treatment</h2>
          </div>
          <span class="text-xs text-[#9C948A]">*Mulai dari harga (menyesuaikan panjang & pendeknya rambut)</span>
        </div>

        <div id="services-list" class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div class="col-span-full py-10 text-center text-sm text-[#9C948A]">Memuat layanan dari server...</div>
        </div>
      </div>

      <!-- Grooming Products Add-on Section -->
      <div>
        <div class="flex flex-wrap items-end justify-between gap-2 mb-4">
          <div>
            <div class="text-xs font-bold uppercase tracking-widest text-[#9C948A]">Produk Styling & Perawatan</div>
            <h2 class="font-syne text-xl md:text-2xl font-bold text-white mt-0.5">Tambahan Produk (Opsional)</h2>
          </div>
          <span class="text-xs text-[#D98A5F]">Dibawa langsung oleh kapster</span>
        </div>

        <div id="products-list" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5"></div>
      </div>

    </section>

    <!-- ═══════════════════════════════════════
         SCREEN 2: KAPSTER & PORTOFOLIO MODEL CUKURAN
         ═══════════════════════════════════════ -->
    <section id="screen-barber" class="screen space-y-6">
      <div class="flex items-center justify-between gap-4">
        <div class="flex items-center gap-3">
          <button onclick="go('home')" class="w-10 h-10 rounded-xl bg-[#1C1A17] border border-[#2E2A26] flex items-center justify-center text-[#9C948A] hover:text-white cursor-pointer">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
          </button>
          <div>
            <h2 class="font-syne text-xl md:text-2xl font-bold text-white">Kapster & Contoh Hasil Cukuran</h2>
            <p class="text-xs md:text-sm text-[#9C948A]">Pilih otomatis terdekat atau lihat portofolio model rambut tiap kapster</p>
          </div>
        </div>
      </div>

      <!-- Express Banner -->
      <div class="bg-gradient-to-r from-[#221D19] to-[#1C1A17] border border-[#D98A5F]/40 rounded-3xl p-5 md:p-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
          <div class="inline-flex items-center gap-2 text-[11px] font-bold uppercase tracking-widest text-[#5EEAD4] mb-1">
            <span class="w-2 h-2 rounded-full bg-[#5EEAD4] pulse-dot"></span> Express Dispatch · Karang Tengah
          </div>
          <div class="font-syne text-lg font-bold text-white">Panggil Kapster Terdekat & Ready Sekarang</div>
          <div class="text-xs md:text-sm text-[#9C948A] mt-0.5">Sistem otomatis mencocokkan staf Khairo terdekat ke alamat Anda.</div>
        </div>
        <button onclick="expressAssignAndProceed()" class="px-6 py-3.5 rounded-2xl bg-[#D98A5F] hover:bg-[#E59B73] text-[#131211] font-bold text-sm cursor-pointer shrink-0">
          Panggil Terdekat →
        </button>
      </div>

      <!-- Barbers List (with Haircut Portfolio Gallery) -->
      <div id="barbers-list" class="grid grid-cols-1 lg:grid-cols-2 gap-5"></div>
    </section>

    <!-- ═══════════════════════════════════════
         SCREEN 3: KONFIRMASI, ALAMAT & ONGKIR
         ═══════════════════════════════════════ -->
    <section id="screen-confirm" class="screen space-y-6">
      <div class="flex items-center gap-3">
        <button onclick="go('barber')" class="w-10 h-10 rounded-xl bg-[#1C1A17] border border-[#2E2A26] flex items-center justify-center text-[#9C948A] hover:text-white cursor-pointer">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
        </button>
        <div>
          <h2 class="font-syne text-xl md:text-2xl font-bold text-white">Alamat, Ongkir & Konfirmasi</h2>
          <p class="text-xs md:text-sm text-[#9C948A]">Store utama di Karang Tengah, Tangerang (titik GPS presisi menyusul saat hosting)</p>
        </div>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Left Col: Address + Zone + Slot -->
        <div class="lg:col-span-7 space-y-5">
          <div class="bg-[#1C1A17] border border-[#2E2A26] rounded-3xl p-5 md:p-6 space-y-4">
            <div class="text-xs font-bold uppercase tracking-widest text-[#9C948A]">Detail Pemesan & Lokasi Rumah</div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-xs font-semibold text-[#9C948A] mb-1.5">Nama Pemesan</label>
                <input id="input-name" type="text" value="Fauzi Rahman" class="w-full bg-[#131211] border border-[#2E2A26] focus:border-[#D98A5F] rounded-xl px-4 py-3 text-sm text-white outline-none">
              </div>
              <div>
                <label class="block text-xs font-semibold text-[#9C948A] mb-1.5">Nomor WhatsApp</label>
                <input id="input-phone" type="text" value="081234567890" class="w-full bg-[#131211] border border-[#2E2A26] focus:border-[#D98A5F] rounded-xl px-4 py-3 text-sm text-white outline-none">
              </div>
            </div>

            <div>
              <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                <label class="block text-xs font-semibold text-[#9C948A]">Titik Lokasi Rumah (Peta GPS Karang Tengah)</label>
                <button type="button" onclick="getMyGpsLocation()" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#D98A5F]/15 border border-[#D98A5F]/40 text-[#D98A5F] text-xs font-bold cursor-pointer hover:bg-[#D98A5F]/25">
                  <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 2v2m0 16v2m10-10h-2M4 12H2m15.364 6.364l-1.414-1.414M8.05 8.05L6.636 6.636m10.728 0l-1.414 1.414M8.05 15.95l-1.414 1.414M12 8a4 4 0 100 8 4 4 0 000-8z"/></svg>
                  Ambil Lokasi GPS Saya
                </button>
              </div>
              <div id="gps-map" class="w-full h-56 rounded-2xl overflow-hidden border border-[#2E2A26] bg-[#131211] z-10"></div>
              <div id="gps-status-text" class="text-[11px] text-[#9C948A] mt-1.5">Geser pin atau klik peta untuk menandai rumah Anda (Store Khairo di Karang Tengah).</div>
            </div>

            <div>
              <label class="block text-xs font-semibold text-[#9C948A] mb-1.5">Atau Pilih Zona Cepat (Jika GPS Belum Aktif)</label>
              <select id="input-zone" onchange="onZoneChange()" class="w-full bg-[#131211] border border-[#2E2A26] focus:border-[#D98A5F] rounded-xl px-4 py-3 text-sm text-white outline-none">
                <option value="1.5">Area Karang Tengah / Metro Permata (~1.5 km)</option>
                <option value="3.0">Area Ciledug / Pondok Bahar (~3.0 km)</option>
                <option value="5.0">Area Meruya / Joglo / Kreo (~5.0 km)</option>
                <option value="7.0">Area Puri Indah / Bintaro Sektor 9 (~7.0 km)</option>
              </select>
            </div>

            <div>
              <label class="block text-xs font-semibold text-[#9C948A] mb-1.5">Alamat Lengkap</label>
              <input id="input-address" type="text" value="Jl. Raden Saleh No. 18, Karang Tengah, Kota Tangerang" class="w-full bg-[#131211] border border-[#2E2A26] focus:border-[#D98A5F] rounded-xl px-4 py-3 text-sm text-white outline-none">
            </div>

            <div>
              <label class="block text-xs font-semibold text-[#9C948A] mb-1.5">Catatan Patokan Rumah</label>
              <input id="input-notes" type="text" value="Pagar hitam samping minimarket, ada ruang tamu ber-AC" class="w-full bg-[#131211] border border-[#2E2A26] focus:border-[#D98A5F] rounded-xl px-4 py-3 text-sm text-white outline-none">
            </div>
          </div>

          <!-- Slot Picker (favorite mode) -->
          <div id="slot-picker-box" class="hidden bg-[#1C1A17] border border-[#2E2A26] rounded-3xl p-5 md:p-6">
            <div class="text-xs font-bold uppercase tracking-widest text-[#9C948A] mb-3">Pilih Slot Jam Hari Ini</div>
            <div id="slot-chips" class="grid grid-cols-3 sm:grid-cols-4 gap-2.5"></div>
          </div>
        </div>

        <!-- Right Col: Summary & Payment -->
        <div class="lg:col-span-5 space-y-5">
          <div class="bg-[#1C1A17] border border-[#2E2A26] rounded-3xl p-5 md:p-6 space-y-4">
            <div class="text-xs font-bold uppercase tracking-widest text-[#9C948A]">Ringkasan Pembayaran</div>
            <div class="space-y-3 text-sm">
              <div class="flex justify-between items-center">
                <span class="text-[#9C948A]">Layanan</span>
                <span id="sum-service" class="font-bold text-white">—</span>
              </div>
              <div class="flex justify-between items-center">
                <span class="text-[#9C948A]">Kapster</span>
                <span id="sum-barber" class="font-bold text-[#D98A5F]">—</span>
              </div>
              <div class="flex justify-between items-center">
                <span class="text-[#9C948A]">Jadwal / ETA</span>
                <span id="sum-eta" class="font-bold text-[#5EEAD4]">~15 menit</span>
              </div>
              <div class="flex justify-between items-center">
                <span class="text-[#9C948A]">Biaya Layanan</span>
                <span id="sum-service-price" class="font-semibold text-white">Rp 0</span>
              </div>
              <div id="sum-addons-row" class="hidden flex justify-between items-center">
                <span id="sum-addons-label" class="text-[#9C948A]">Produk Tambahan</span>
                <span id="sum-addons-price" class="font-semibold text-white">Rp 0</span>
              </div>
              <div class="flex justify-between items-center">
                <span id="sum-distance-label" class="text-[#9C948A]">Ongkir</span>
                <span id="sum-transport" class="font-semibold text-[#D98A5F]">Rp 0</span>
              </div>
              <div class="pt-3 border-t border-[#2E2A26] flex justify-between items-center">
                <span class="text-base font-bold text-white">Total Bayar</span>
                <span id="sum-total" class="font-syne text-2xl font-bold text-[#D98A5F]">Rp 0</span>
              </div>
            </div>
          </div>

          <div class="bg-[#1C1A17] border border-[#2E2A26] rounded-3xl p-5 space-y-3">
            <div class="text-xs font-bold uppercase tracking-widest text-[#9C948A]">Metode Pembayaran</div>
            <button class="pay-btn selected w-full p-4 rounded-2xl border border-[#D98A5F] bg-[#D98A5F]/15 flex items-center gap-3 text-left" onclick="selectPay(this, 'cod')">
              <svg class="w-5 h-5 text-[#D98A5F] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
              <div>
                <div class="text-sm font-bold text-white">Bayar Tunai (COD)</div>
                <div class="text-xs text-[#9C948A]">Bayar langsung ke kapster setelah selesai</div>
              </div>
            </button>
            <button class="pay-btn w-full p-4 rounded-2xl border border-[#2E2A26] bg-[#131211] flex items-center gap-3 text-left text-[#9C948A]" onclick="selectPay(this, 'qris')">
              <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
              <div>
                <div class="text-sm font-bold">QRIS / Transfer Bank</div>
                <div class="text-xs text-[#7D756B]">Bayar digital setelah cukur selesai</div>
              </div>
            </button>
          </div>

          <button id="submit-booking-btn" onclick="submitBooking()" class="w-full py-4 rounded-2xl bg-gradient-to-r from-[#D98A5F] to-[#B86E48] hover:brightness-105 text-[#131211] font-bold text-base cursor-pointer shadow-xl">
            Konfirmasi Pemesanan
          </button>
        </div>
      </div>
    </section>

    <!-- ═══════════════════════════════════════
         SCREEN 4: TRACKING
         ═══════════════════════════════════════ -->
    <section id="screen-tracking" class="screen max-w-2xl mx-auto space-y-6">
      <div id="tracking-empty" class="hidden bg-[#1C1A17] border border-[#2E2A26] rounded-3xl p-10 text-center">
        <div class="font-syne text-xl font-bold text-white mb-2">Belum Ada Pesanan Aktif</div>
        <p class="text-sm text-[#9C948A] mb-6">Pilih layanan di Beranda dan panggil kapster resmi Khairo Karang Tengah ke rumah Anda.</p>
        <button onclick="go('home')" class="px-6 py-3.5 rounded-2xl bg-[#D98A5F] text-[#131211] font-bold text-sm cursor-pointer">Pesan Sekarang</button>
      </div>

      <div id="tracking-content" class="space-y-5">
        <div class="bg-gradient-to-b from-[#1F1B18] to-[#181614] border border-[#2E2A26] rounded-3xl p-7 text-center">
          <div id="track-code" class="text-xs font-bold uppercase tracking-[0.2em] text-[#D98A5F] mb-3">—</div>
          <div class="text-xs font-semibold uppercase tracking-widest text-[#9C948A] mb-1">Estimasi Tiba</div>
          <div id="track-eta" class="font-syne text-6xl font-extrabold text-white leading-none">12</div>
          <div id="track-eta-unit" class="text-base font-bold text-[#D98A5F] mt-1">menit lagi</div>
          <div id="track-status-desc" class="text-sm text-[#A69E94] mt-3">Kapster Khairo sedang memproses pesanan Anda</div>
        </div>

        <div class="bg-[#1C1A17] border border-[#2E2A26] rounded-3xl p-5 flex items-center justify-between gap-4">
          <div class="flex items-center gap-3.5">
            <div id="track-initials" class="w-14 h-14 rounded-2xl bg-[#131211] border-2 border-[#D98A5F] flex items-center justify-center font-syne font-bold text-lg text-[#D98A5F] shrink-0">MR</div>
            <div>
              <div id="track-name" class="text-base font-bold text-white">Mas Rian</div>
              <div id="track-vehicle" class="text-xs text-[#9C948A] mt-0.5">Motor Khairo · B 4123 SKH</div>
            </div>
          </div>
          <button onclick="loadActiveTracking()" class="px-4 py-2 rounded-xl bg-[#221F1D] border border-[#35302B] text-xs font-semibold text-white cursor-pointer">Refresh</button>
        </div>

        <div id="tracking-stepper" class="bg-[#1C1A17] border border-[#2E2A26] rounded-3xl p-6"></div>

        <!-- In-App Chat Customer <-> Kapster/Admin -->
        <div class="bg-[#1C1A17] border border-[#2E2A26] rounded-3xl p-5 space-y-3.5">
          <div class="flex items-center justify-between">
            <div>
              <div class="font-syne text-base font-bold text-white">Pesan ke Kapster / Store</div>
              <div class="text-xs text-[#9C948A]">Koordinasi patokan rumah atau waktu tiba</div>
            </div>
            <span class="px-2.5 py-1 rounded-full bg-[#5EEAD4]/10 border border-[#5EEAD4]/30 text-[10px] font-bold text-[#5EEAD4]">Live Chat</span>
          </div>
          <div id="customer-chat-messages" class="max-h-60 overflow-y-auto space-y-2.5 p-3 rounded-2xl bg-[#131211] border border-[#2A2623]"></div>
          <div class="flex gap-2">
            <input id="customer-chat-input" type="text" placeholder="Ketik pesan ke kapster..." onkeydown="if(event.key==='Enter') sendCustomerMessage()" class="flex-1 bg-[#131211] border border-[#2E2A26] focus:border-[#D98A5F] rounded-xl px-4 py-3 text-sm text-white outline-none">
            <button onclick="sendCustomerMessage()" class="px-5 py-3 rounded-xl bg-[#D98A5F] text-[#131211] font-bold text-sm cursor-pointer">Kirim</button>
          </div>
        </div>

        <button id="open-review-btn" onclick="openReviewModal()" class="hidden w-full py-4 rounded-2xl bg-gradient-to-r from-[#D98A5F] to-[#B86E48] text-[#131211] font-bold text-base cursor-pointer shadow-lg">
          Beri Ulasan Kapster
        </button>
      </div>
    </section>

    <!-- ═══════════════════════════════════════
         SCREEN 5: AKUN & RIWAYAT (CUSTOMER)
         ═══════════════════════════════════════ -->
    <section id="screen-profile" class="screen max-w-2xl mx-auto space-y-6">
      <div class="bg-[#1C1A17] border border-[#2E2A26] rounded-3xl p-6 flex flex-wrap items-center justify-between gap-4">
        <div>
          <div class="text-xs font-bold uppercase tracking-widest text-[#D98A5F]">Profil Pelanggan</div>
          <div id="profile-name" class="font-syne text-2xl font-bold text-white mt-1">—</div>
          <div id="profile-email" class="text-sm text-[#9C948A]">—</div>
        </div>
        <button onclick="logout()" class="px-5 py-2.5 rounded-xl bg-[#131211] border border-rose-500/40 text-rose-400 text-xs font-bold cursor-pointer hover:bg-rose-500/10">
          Keluar (Logout)
        </button>
      </div>

      <div>
        <div class="text-xs font-bold uppercase tracking-widest text-[#9C948A] mb-3">Riwayat Pesanan Saya</div>
        <div id="my-bookings-list" class="space-y-3"></div>
      </div>
    </section>

    <!-- ═══════════════════════════════════════
         SCREEN 6: ADMIN PANEL STORE
         ═══════════════════════════════════════ -->
    <section id="screen-admin" class="screen space-y-6">
      <div class="flex flex-wrap items-center justify-between gap-4 pb-4 border-b border-[#2A2623]">
        <div>
          <div class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#D98A5F]">Khairo Store Panel · Karang Tengah</div>
          <h2 id="admin-welcome" class="font-syne text-2xl font-bold text-white">Admin Dashboard</h2>
        </div>
        <div class="flex gap-2">
          <button onclick="loadAdminDashboard()" class="px-4 py-2.5 rounded-xl bg-[#1C1A17] border border-[#2E2A26] text-xs font-semibold text-white cursor-pointer">Refresh</button>
          <button onclick="logout()" class="px-4 py-2.5 rounded-xl bg-[#1C1A17] border border-rose-500/40 text-xs font-semibold text-rose-400 cursor-pointer">Keluar</button>
        </div>
      </div>

      <!-- Stats -->
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-[#1C1A17] border border-[#2E2A26] rounded-2xl p-5">
          <div class="text-xs text-[#9C948A] mb-1">Omset Hari Ini</div>
          <div id="stat-revenue" class="font-syne text-2xl font-bold text-[#D98A5F]">Rp 0</div>
        </div>
        <div class="bg-[#1C1A17] border border-[#2E2A26] rounded-2xl p-5">
          <div class="text-xs text-[#9C948A] mb-1">Order Aktif</div>
          <div id="stat-active" class="font-syne text-2xl font-bold text-white">0</div>
        </div>
        <div class="bg-[#1C1A17] border border-[#2E2A26] rounded-2xl p-5">
          <div class="text-xs text-[#9C948A] mb-1">Kapster Ready</div>
          <div id="stat-ready" class="font-syne text-2xl font-bold text-[#5EEAD4]">0</div>
        </div>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Left: Shipping Settings + Barber Status + Add Portfolio -->
        <div class="lg:col-span-5 space-y-5">
          <!-- Custom Ongkir Form -->
          <div class="bg-[#1C1A17] border border-[#2E2A26] rounded-3xl p-5 space-y-3.5">
            <div class="font-syne text-base font-bold text-white">Pengaturan Ongkir & Area Store</div>
            <div>
              <label class="block text-xs text-[#9C948A] mb-1">Area Base Store</label>
              <input id="set-area" type="text" class="w-full bg-[#131211] border border-[#2E2A26] rounded-xl px-3.5 py-2.5 text-sm text-white outline-none">
            </div>
            <div class="grid grid-cols-2 gap-3">
              <div>
                <label class="block text-xs text-[#9C948A] mb-1">Ongkir Dasar (Rp)</label>
                <input id="set-base-fee" type="number" class="w-full bg-[#131211] border border-[#2E2A26] rounded-xl px-3.5 py-2.5 text-sm text-white outline-none">
              </div>
              <div>
                <label class="block text-xs text-[#9C948A] mb-1">Tarif / Km (Rp)</label>
                <input id="set-per-km" type="number" class="w-full bg-[#131211] border border-[#2E2A26] rounded-xl px-3.5 py-2.5 text-sm text-white outline-none">
              </div>
            </div>
            <div>
              <label class="block text-xs text-[#9C948A] mb-1">Gratis Ongkir Radius Maks (Km, 0 = tidak ada)</label>
              <input id="set-free-km" type="number" step="0.5" class="w-full bg-[#131211] border border-[#2E2A26] rounded-xl px-3.5 py-2.5 text-sm text-white outline-none">
            </div>
            <button onclick="saveShippingSettings()" class="w-full py-3 rounded-xl bg-[#D98A5F] text-[#131211] font-bold text-sm cursor-pointer">
              Simpan Tarif Ongkir
            </button>
          </div>

          <!-- Barber Status -->
          <div class="bg-[#1C1A17] border border-[#2E2A26] rounded-3xl p-5 space-y-3">
            <div class="font-syne text-base font-bold text-white">Status Kapster Store</div>
            <div id="admin-barbers-list" class="space-y-3"></div>
          </div>

          <!-- Add Portfolio Model -->
          <div class="bg-[#1C1A17] border border-[#2E2A26] rounded-3xl p-5 space-y-3">
            <div class="font-syne text-base font-bold text-white">Tambah Model Cukuran Kapster</div>
            <select id="port-barber-id" class="w-full bg-[#131211] border border-[#2E2A26] rounded-xl px-3.5 py-2.5 text-sm text-white outline-none"></select>
            <input id="port-style" type="text" placeholder="Nama Model (misal: Burst Fade)" class="w-full bg-[#131211] border border-[#2E2A26] rounded-xl px-3.5 py-2.5 text-sm text-white outline-none">
            <input id="port-cat" type="text" placeholder="Kategori (Fade / Crop / Classic)" class="w-full bg-[#131211] border border-[#2E2A26] rounded-xl px-3.5 py-2.5 text-sm text-white outline-none">
            <input id="port-url" type="text" placeholder="URL Foto (opsional)" class="w-full bg-[#131211] border border-[#2E2A26] rounded-xl px-3.5 py-2.5 text-sm text-white outline-none">
            <textarea id="port-desc" rows="2" placeholder="Deskripsi singkat gaya rambut..." class="w-full bg-[#131211] border border-[#2E2A26] rounded-xl px-3.5 py-2.5 text-sm text-white outline-none resize-none"></textarea>
            <button onclick="savePortfolio()" class="w-full py-3 rounded-xl bg-[#221F1D] border border-[#D98A5F]/50 text-[#D98A5F] font-bold text-sm cursor-pointer">
              Tambah ke Portofolio
            </button>
          </div>
        </div>

        <!-- Right: Orders -->
        <div class="lg:col-span-7 bg-[#1C1A17] border border-[#2E2A26] rounded-3xl p-5 space-y-3.5">
          <div class="font-syne text-base font-bold text-white">Pesanan Home Service Masuk</div>
          <div id="admin-bookings-list" class="space-y-3"></div>
        </div>
      </div>
    </section>

  </main>

  <!-- Mobile Bottom Navigation (visible on mobile for customer only) -->
  <nav id="bottom-nav" class="hidden md:hidden fixed bottom-0 inset-x-0 z-30 h-16 bg-[#131211]/95 backdrop-blur-md border-t border-[#2A2623] flex items-center justify-around px-2">
    <button onclick="go('home')" id="tab-home" class="flex flex-col items-center gap-1 text-[#D98A5F] text-[11px] font-semibold px-3 py-1">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
      <span>Beranda</span>
    </button>
    <button onclick="go('barber')" id="tab-barber" class="flex flex-col items-center gap-1 text-[#7D756B] text-[11px] font-semibold px-3 py-1">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
      <span>Kapster</span>
    </button>
    <button onclick="go('tracking')" id="tab-tracking" class="flex flex-col items-center gap-1 text-[#7D756B] text-[11px] font-semibold px-3 py-1">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
      <span>Aktivitas</span>
    </button>
    <button onclick="go('profile')" id="tab-profile" class="flex flex-col items-center gap-1 text-[#7D756B] text-[11px] font-semibold px-3 py-1">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
      <span>Akun</span>
    </button>
  </nav>

  <!-- Admin Chat Modal -->
  <div id="admin-chat-modal" class="hidden fixed inset-0 z-50 bg-black/80 backdrop-blur-sm flex items-end sm:items-center justify-center p-4">
    <div class="w-full max-w-md bg-[#1C1A17] border border-[#D98A5F]/40 rounded-3xl p-5 space-y-4 shadow-2xl">
      <div class="flex items-center justify-between">
        <div>
          <div id="admin-chat-title" class="font-syne text-base font-bold text-white">Chat Pelanggan</div>
          <div id="admin-chat-sub" class="text-xs text-[#9C948A]">—</div>
        </div>
        <button onclick="closeAdminChat()" class="px-3 py-1.5 rounded-xl bg-[#131211] border border-[#2E2A26] text-xs font-bold text-[#9C948A] cursor-pointer">Tutup</button>
      </div>
      <div id="admin-chat-messages" class="max-h-64 overflow-y-auto space-y-2.5 p-3 rounded-2xl bg-[#131211] border border-[#2A2623]"></div>
      <div class="flex gap-2">
        <input id="admin-chat-input" type="text" placeholder="Balas pesan pelanggan..." onkeydown="if(event.key==='Enter') sendAdminMessage()" class="flex-1 bg-[#131211] border border-[#2E2A26] focus:border-[#D98A5F] rounded-xl px-4 py-3 text-sm text-white outline-none">
        <button onclick="sendAdminMessage()" class="px-4 py-3 rounded-xl bg-[#D98A5F] text-[#131211] font-bold text-sm cursor-pointer">Kirim</button>
      </div>
    </div>
  </div>

  <!-- Modal Review -->
  <div id="review-modal" class="hidden fixed inset-0 z-50 bg-black/80 backdrop-blur-sm flex items-end sm:items-center justify-center p-4">
    <div class="w-full max-w-md bg-[#1C1A17] border border-[#D98A5F]/40 rounded-3xl p-6 space-y-4 shadow-2xl">
      <div class="text-center">
        <div id="review-title" class="font-syne text-lg font-bold text-white">Bagaimana Pelayanan Kapster?</div>
        <p class="text-xs text-[#9C948A] mt-1">Ulasan Anda membantu menjaga standar kualitas Khairo Karang Tengah.</p>
      </div>

      <div class="flex justify-center gap-2.5">
        <span class="star text-3xl text-[#D98A5F]" onclick="rateStar(1)">★</span>
        <span class="star text-3xl text-[#D98A5F]" onclick="rateStar(2)">★</span>
        <span class="star text-3xl text-[#D98A5F]" onclick="rateStar(3)">★</span>
        <span class="star text-3xl text-[#D98A5F]" onclick="rateStar(4)">★</span>
        <span class="star text-3xl text-[#D98A5F]" onclick="rateStar(5)">★</span>
      </div>

      <div class="grid grid-cols-2 gap-2">
        <button class="badge-btn on py-2.5 px-3 rounded-xl border border-[#2E2A26] bg-[#131211] text-xs font-semibold text-[#9C948A]" onclick="this.classList.toggle('on')">Potongan Sangat Rapi</button>
        <button class="badge-btn py-2.5 px-3 rounded-xl border border-[#2E2A26] bg-[#131211] text-xs font-semibold text-[#9C948A]" onclick="this.classList.toggle('on')">Tepat Waktu</button>
        <button class="badge-btn py-2.5 px-3 rounded-xl border border-[#2E2A26] bg-[#131211] text-xs font-semibold text-[#9C948A]" onclick="this.classList.toggle('on')">Alat Bersih & Steril</button>
        <button class="badge-btn py-2.5 px-3 rounded-xl border border-[#2E2A26] bg-[#131211] text-xs font-semibold text-[#9C948A]" onclick="this.classList.toggle('on')">Ramah & Sopan</button>
      </div>

      <textarea id="review-comment" rows="2" placeholder="Tulis ulasan singkat Anda..." class="w-full bg-[#131211] border border-[#2E2A26] rounded-xl p-3 text-sm text-white outline-none resize-none"></textarea>

      <div class="flex gap-2.5">
        <button onclick="document.getElementById('review-modal').classList.add('hidden')" class="px-4 py-3 rounded-xl bg-[#131211] border border-[#2E2A26] text-xs font-bold text-[#9C948A] cursor-pointer">Tutup</button>
        <button id="submit-review-btn" onclick="submitReview()" class="flex-1 py-3 rounded-xl bg-[#D98A5F] text-[#131211] font-bold text-sm cursor-pointer">Kirim Ulasan</button>
      </div>
    </div>
  </div>

  <script>
    const basePath = window.location.pathname.includes('/public') ? '/public' : '';
    const apiUrl = (path) => `${basePath}/api${path}`;

    const screens = ['auth', 'home', 'barber', 'confirm', 'tracking', 'profile', 'admin'];
    const state = {
      token: localStorage.getItem('khairo_token') || null,
      user: null,
      settings: {
        base_area: 'Karang Tengah, Tangerang',
        shipping_base_fee: 10000,
        shipping_per_km_fee: 3000,
        free_shipping_radius_km: 0,
        store_latitude: -6.2125,
        store_longitude: 106.7120,
      },
      services: [],
      products: [],
      barbers: [],
      selectedService: null,
      selectedAddons: [],
      selectedBarber: null,
      bookingMode: 'express',
      selectedSlot: null,
      latitude: -6.2180,
      longitude: 106.7155,
      distanceKm: 1.5,
      transportFee: 14500,
      etaMinutes: 15,
      paymentMethod: 'cod',
      activeBookingCode: localStorage.getItem('khairo_booking_code') || null,
      activeAdminChatCode: null,
      chatPollTimer: null,
      reviewRating: 5,
      favorites: JSON.parse(localStorage.getItem('khairo_favorites') || '[]'),
    };

    function authHeaders(extra = {}) {
      const h = { 'Accept': 'application/json', ...extra };
      if (state.token) h['Authorization'] = `Bearer ${state.token}`;
      return h;
    }

    function showToast(msg) {
      const el = document.getElementById('toast');
      el.textContent = msg;
      el.classList.remove('hidden');
      setTimeout(() => el.classList.add('hidden'), 2800);
    }

    function computeShippingFee(distKm) {
      const s = state.settings;
      if (s.free_shipping_radius_km > 0 && distKm <= s.free_shipping_radius_km) return 0;
      return Math.round(Number(s.shipping_base_fee) + distKm * Number(s.shipping_per_km_fee));
    }

    function formatDateIndo() {
      const now = new Date();
      document.getElementById('today-label').textContent = now.toLocaleDateString('id-ID', {
        weekday: 'long', day: 'numeric', month: 'long', year: 'numeric'
      });
    }

    function switchAuthTab(tab) {
      const isLogin = tab === 'login';
      document.getElementById('form-login').classList.toggle('hidden', !isLogin);
      document.getElementById('form-register').classList.toggle('hidden', isLogin);
      document.getElementById('auth-tab-login').className = isLogin
        ? 'py-2.5 rounded-xl bg-[#D98A5F] text-[#131211] font-bold text-sm transition cursor-pointer'
        : 'py-2.5 rounded-xl text-[#9C948A] font-bold text-sm transition cursor-pointer';
      document.getElementById('auth-tab-register').className = !isLogin
        ? 'py-2.5 rounded-xl bg-[#D98A5F] text-[#131211] font-bold text-sm transition cursor-pointer'
        : 'py-2.5 rounded-xl text-[#9C948A] font-bold text-sm transition cursor-pointer';
    }

    function fillDemo(email) {
      document.getElementById('login-email').value = email;
      document.getElementById('login-password').value = 'password';
    }

    async function submitLogin() {
      const btn = document.getElementById('login-btn');
      btn.disabled = true;
      btn.textContent = 'Memeriksa...';
      try {
        const res = await fetch(apiUrl('/auth/login'), {
          method: 'POST',
          headers: authHeaders({ 'Content-Type': 'application/json' }),
          body: JSON.stringify({
            email: document.getElementById('login-email').value.trim(),
            password: document.getElementById('login-password').value,
          }),
        }).then(r => r.json());

        if (res.status !== 'success') {
          showToast(res.message || 'Login gagal');
          return;
        }
        await handleAuthenticated(res.data.token, res.data.user);
        showToast(`Selamat datang, ${res.data.user.name}`);
      } catch (e) {
        showToast('Gagal terhubung ke server');
      } finally {
        btn.disabled = false;
        btn.textContent = 'Masuk Sekarang';
      }
    }

    async function submitRegister() {
      const btn = document.getElementById('reg-btn');
      btn.disabled = true;
      btn.textContent = 'Mendaftar...';
      try {
        const res = await fetch(apiUrl('/auth/register'), {
          method: 'POST',
          headers: authHeaders({ 'Content-Type': 'application/json' }),
          body: JSON.stringify({
            name: document.getElementById('reg-name').value.trim(),
            email: document.getElementById('reg-email').value.trim(),
            phone: document.getElementById('reg-phone').value.trim(),
            address: document.getElementById('reg-address').value.trim(),
            password: document.getElementById('reg-password').value,
          }),
        }).then(r => r.json());

        if (res.status !== 'success') {
          showToast(res.message || 'Pendaftaran gagal');
          return;
        }
        await handleAuthenticated(res.data.token, res.data.user);
        showToast('Akun berhasil dibuat!');
      } catch (e) {
        showToast('Gagal terhubung ke server');
      } finally {
        btn.disabled = false;
        btn.textContent = 'Daftar & Masuk';
      }
    }

    async function handleAuthenticated(token, user) {
      state.token = token;
      state.user = user;
      localStorage.setItem('khairo_token', token);
      document.getElementById('app-header').classList.remove('hidden');
      document.querySelector('main').classList.replace('pt-5', 'pt-14');
      document.querySelector('main').classList.replace('pt-20', 'pt-14');
      document.querySelector('main').classList.add('md:pt-20');
      // Show desktop nav only on wide screens
      if (window.innerWidth >= 768) {
        document.getElementById('desktop-nav').style.display = 'flex';
      }
      document.getElementById('role-pill').textContent = user.role.toUpperCase();

      if (user.role === 'admin' || user.role === 'barber') {
        document.getElementById('desktop-nav').classList.add('hidden');
        document.getElementById('bottom-nav').classList.add('hidden');
        document.getElementById('admin-welcome').textContent = user.name;
        go('admin');
        await loadAdminDashboard();
      } else {
        document.getElementById('desktop-nav').classList.remove('hidden');
        document.getElementById('bottom-nav').classList.remove('hidden');
        document.getElementById('home-greeting').textContent = `Halo, ${user.name.split(' ')[0]}.`;
        document.getElementById('input-name').value = user.name || '';
        document.getElementById('input-phone').value = user.phone || '';
        if (user.address) document.getElementById('input-address').value = user.address;
        document.getElementById('profile-name').textContent = user.name;
        document.getElementById('profile-email').textContent = `${user.email} · ${user.phone || '-'}`;

        await loadInitialData();
        go('home');
      }
    }

    async function logout() {
      if (state.token) {
        try { await fetch(apiUrl('/auth/logout'), { method: 'POST', headers: authHeaders() }); } catch (e) {}
      }
      state.token = null;
      state.user = null;
      localStorage.removeItem('khairo_token');
      document.getElementById('app-header').classList.add('hidden');
      document.querySelector('main').classList.remove('pt-14', 'md:pt-20');
      document.querySelector('main').classList.add('pt-5');
      document.getElementById('desktop-nav').style.display = 'none';
      document.getElementById('bottom-nav').classList.add('hidden');
      go('auth');
      showToast('Anda telah keluar');
    }

    function go(id) {
      screens.forEach(s => {
        const el = document.getElementById('screen-' + s);
        if (el) el.classList.remove('active');
      });
      const target = document.getElementById('screen-' + id);
      if (target) target.classList.add('active');
      window.scrollTo({ top: 0, behavior: 'smooth' });

      ['home', 'barber', 'tracking', 'profile'].forEach(t => {
        const m = document.getElementById('tab-' + t);
        const d = document.getElementById('dtab-' + t);
        if (m) m.className = `flex flex-col items-center gap-1 text-[11px] font-semibold px-3 py-1 ${t === id ? 'text-[#D98A5F]' : 'text-[#7D756B]'}`;
        if (d) d.className = `px-4 py-2 rounded-xl text-sm font-semibold transition cursor-pointer ${t === id ? 'text-[#D98A5F] bg-[#221F1D]' : 'text-[#9C948A] hover:text-white'}`;
      });

      if (state.chatPollTimer) {
        clearInterval(state.chatPollTimer);
        state.chatPollTimer = null;
      }

      if (id === 'confirm') {
        renderConfirmation();
        setTimeout(initGpsMap, 120);
      }
      if (id === 'tracking') {
        loadActiveTracking();
        state.chatPollTimer = setInterval(() => {
          if (state.activeBookingCode) loadChatMessages(state.activeBookingCode, 'customer-chat-messages');
        }, 4000);
      }
      if (id === 'profile') loadMyBookings();
    }

    async function loadInitialData() {
      try {
        const [setRes, svcRes, brbRes] = await Promise.all([
          fetch(apiUrl('/settings')).then(r => r.json()),
          fetch(apiUrl('/services')).then(r => r.json()),
          fetch(apiUrl('/barbers')).then(r => r.json()),
        ]);

        if (setRes.data) {
          state.settings = setRes.data;
          document.getElementById('header-area-text').textContent = state.settings.base_area.split(',')[0];
          document.getElementById('hero-area-name').textContent = state.settings.base_area;
          document.getElementById('home-shipping-info').textContent =
            `Rp ${Number(state.settings.shipping_base_fee).toLocaleString('id-ID')} + Rp ${Number(state.settings.shipping_per_km_fee).toLocaleString('id-ID')}/km`;
        }

        const allCatalog = svcRes.data || [];
        state.services = allCatalog.filter(i => i.category !== 'product');
        state.products = allCatalog.filter(i => i.category === 'product');
        state.barbers = brbRes.data || [];
        if (state.services.length > 0 && !state.selectedService) state.selectedService = state.services[0];
        if (state.barbers.length > 0 && !state.selectedBarber) state.selectedBarber = state.barbers[0];

        const readyCount = state.barbers.filter(b => b.status === 'ready').length;
        document.getElementById('ready-barber-count').textContent = `${readyCount} Kapster Resmi Ready Sekarang`;

        renderServices();
        renderProducts();
        renderBarbers();
      } catch (err) {
        showToast('Gagal memuat katalog dari server');
      }
    }

    function renderServices() {
      const container = document.getElementById('services-list');
      container.innerHTML = state.services.map(svc => {
        const isSelected = state.selectedService && state.selectedService.id === svc.id;
        return `
          <div onclick="chooseService(${svc.id})"
            class="service-card ${isSelected ? 'selected' : ''} bg-[#1C1A17] border border-[#2E2A26] hover:border-[#D98A5F]/50 rounded-3xl p-5 md:p-6 flex flex-col justify-between gap-4 transition">
            <div>
              <div class="flex items-start justify-between gap-3">
                <div>
                  <h3 class="font-syne text-lg font-bold text-white">${svc.name}</h3>
                  ${svc.is_popular ? '<span class="inline-block mt-1 px-2.5 py-0.5 rounded-md bg-[#D98A5F]/15 border border-[#D98A5F]/35 text-[#D98A5F] text-[10px] font-bold uppercase tracking-wider">Terpopuler</span>' : ''}
                </div>
                <div class="text-right">
                  ${svc.is_starting_price ? '<div class="text-[10px] text-[#9C948A]">Mulai dari</div>' : ''}
                  <div class="font-syne text-xl font-bold text-[#D98A5F]">Rp ${Number(svc.price).toLocaleString('id-ID')}</div>
                </div>
              </div>
              <p class="text-sm text-[#9C948A] mt-3 leading-relaxed">${svc.description}</p>
            </div>

            <div class="pt-3 border-t border-[#2A2623] flex items-center justify-between">
              <span class="text-xs text-[#9C948A] flex items-center gap-1.5">
                <svg class="w-4 h-4 text-[#D98A5F]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2"/></svg>
                ${svc.duration_minutes} menit
              </span>
              <button onclick="event.stopPropagation(); chooseService(${svc.id}); go('barber');"
                class="px-4 py-2 rounded-xl text-xs font-bold cursor-pointer transition ${isSelected ? 'bg-[#D98A5F] text-[#131211]' : 'bg-[#26221E] text-[#F5EFE6] hover:bg-[#332D28]'}">
                Pesan Layanan →
              </button>
            </div>
          </div>
        `;
      }).join('');
    }

    function renderProducts() {
      const container = document.getElementById('products-list');
      if (!container) return;
      container.innerHTML = state.products.map(prod => {
        const isAdded = state.selectedAddons.includes(prod.id);
        return `
          <div onclick="toggleAddon(${prod.id})"
            class="cursor-pointer rounded-2xl p-4 border transition flex flex-col justify-between gap-3 ${isAdded ? 'border-[#D98A5F] bg-[#241E1A]' : 'border-[#2E2A26] bg-[#1C1A17] hover:border-[#D98A5F]/40'}">
            <div>
              <div class="flex items-start justify-between gap-2">
                <div class="font-syne text-base font-bold text-white">${prod.name}</div>
                <div class="font-syne text-base font-bold text-[#D98A5F]">Rp ${Number(prod.price).toLocaleString('id-ID')}</div>
              </div>
              <p class="text-xs text-[#9C948A] mt-1.5 leading-relaxed">${prod.description}</p>
            </div>
            <div class="pt-2 border-t border-[#2A2623] flex justify-end">
              <span class="px-3 py-1.5 rounded-lg text-xs font-bold ${isAdded ? 'bg-[#D98A5F] text-[#131211]' : 'bg-[#26221E] text-[#F5EFE6]'}">
                ${isAdded ? '✓ Ditambahkan' : '+ Tambah'}
              </span>
            </div>
          </div>
        `;
      }).join('');
    }

    function toggleAddon(id) {
      if (state.selectedAddons.includes(id)) {
        state.selectedAddons = state.selectedAddons.filter(x => x !== id);
      } else {
        state.selectedAddons.push(id);
      }
      renderProducts();
      renderConfirmation();
    }

    function chooseService(id) {
      state.selectedService = state.services.find(s => s.id === id);
      renderServices();
    }

    function renderBarbers() {
      const container = document.getElementById('barbers-list');
      container.innerHTML = state.barbers.map((b, idx) => {
        const isFav = state.favorites.includes(b.id);
        const latestReview = b.reviews && b.reviews.length > 0 ? b.reviews[0] : null;
        const portfolios = b.portfolios || [];
        const statusLabel = b.status === 'ready' ? 'Ready' : (b.status === 'on_trip' ? 'On Trip' : 'Off');
        const statusClass = b.status === 'ready' ? 'bg-[#5EEAD4]/15 text-[#5EEAD4] border-[#5EEAD4]/30' : 'bg-[#D98A5F]/15 text-[#D98A5F] border-[#D98A5F]/30';

        return `
          <div class="bg-[#1C1A17] border border-[#2E2A26] rounded-3xl p-5 md:p-6 flex flex-col justify-between gap-5">
            <div class="space-y-4">
              <div class="flex items-start justify-between gap-3">
                <div class="flex items-center gap-3.5">
                  <div class="w-14 h-14 rounded-2xl bg-[#131211] border-2 ${idx === 0 ? 'border-[#D98A5F]' : 'border-[#35302B]'} flex items-center justify-center font-syne font-bold text-lg text-[#D98A5F] shrink-0">
                    ${b.initials}
                  </div>
                  <div>
                    <div class="flex items-center gap-2">
                      <h3 class="font-syne text-lg font-bold text-white">${b.name}</h3>
                      <span class="px-2 py-0.5 rounded-md border text-[10px] font-bold ${statusClass}">${statusLabel}</span>
                    </div>
                    <div class="text-xs text-[#9C948A] mt-0.5">${b.role_title} · ${b.experience_years} tahun di Khairo</div>
                    <div class="text-xs font-bold text-[#D98A5F] mt-1">★ ${Number(b.rating).toFixed(1)} <span class="text-[#7D756B] font-normal">(${b.total_reviews} ulasan · ${b.total_cuts}+ potong)</span></div>
                  </div>
                </div>
                <button onclick="toggleFav(${b.id})" class="p-2.5 rounded-xl bg-[#131211] border border-[#2E2A26] cursor-pointer">
                  <svg class="w-4 h-4" fill="${isFav ? '#D98A5F' : 'none'}" stroke="${isFav ? '#D98A5F' : '#7D756B'}" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                </button>
              </div>

              <p class="text-sm text-[#A69E94] leading-relaxed">${b.bio}</p>

              <!-- Hasil / Contoh Model Cukuran -->
              <div>
                <div class="text-[11px] font-bold uppercase tracking-widest text-[#9C948A] mb-2.5">Contoh Model Cukuran (${portfolios.length})</div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                  ${portfolios.map(p => `
                    <div class="bg-[#131211] border border-[#2A2623] rounded-2xl p-3 flex flex-col justify-between gap-2">
                      ${p.image_url ? `<img src="${p.image_url}" alt="${p.style_name}" class="w-full h-24 object-cover rounded-xl">` : `
                        <div class="w-full h-20 rounded-xl bg-gradient-to-br from-[#241F1B] to-[#171513] border border-[#2E2A26] flex flex-col items-center justify-center text-[#D98A5F]">
                          <svg class="w-6 h-6 opacity-80" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879M12 12L9.121 9.121m0 5.758a3 3 0 10-4.243 4.243 3 3 0 004.243-4.243zm0-5.758a3 3 0 10-4.243-4.243 3 3 0 004.243 4.243z"/></svg>
                          <span class="text-[10px] font-bold uppercase tracking-wider mt-1">${p.category}</span>
                        </div>
                      `}
                      <div>
                        <div class="text-xs font-bold text-white">${p.style_name}</div>
                        <div class="text-[11px] text-[#7D756B] mt-0.5 line-clamp-2">${p.description || ''}</div>
                      </div>
                    </div>
                  `).join('')}
                </div>
              </div>

              ${latestReview ? `
                <div class="bg-[#131211] rounded-2xl border-l-2 border-[#D98A5F] p-3.5">
                  <div class="text-xs text-[#D6CEC2] italic leading-relaxed">"${latestReview.comment}"</div>
                  <div class="text-[11px] text-[#7D756B] mt-1.5">— ${latestReview.customer_name} · ★ ${latestReview.rating}.0</div>
                </div>
              ` : ''}
            </div>

            <button onclick="chooseBarber(${b.id})" class="w-full py-3.5 rounded-2xl font-bold text-sm cursor-pointer transition ${idx === 0 ? 'bg-[#D98A5F] text-[#131211] hover:bg-[#E59B73]' : 'bg-[#26221E] text-[#F5EFE6] hover:bg-[#332D28]'}">
              Pilih ${b.name} →
            </button>
          </div>
        `;
      }).join('');
    }

    function toggleFav(barberId) {
      if (state.favorites.includes(barberId)) state.favorites = state.favorites.filter(id => id !== barberId);
      else state.favorites.push(barberId);
      localStorage.setItem('khairo_favorites', JSON.stringify(state.favorites));
      renderBarbers();
    }

    async function expressAssignAndProceed() {
      try {
        const dist = Number(document.getElementById('input-zone')?.value || 1.5);
        const res = await fetch(apiUrl(`/bookings/express-match?distance_km=${dist}`)).then(r => r.json());
        if (res.status !== 'success') {
          showToast(res.message || 'Belum ada kapster ready');
          return;
        }
        state.bookingMode = 'express';
        state.selectedBarber = res.data.barber;
        state.distanceKm = res.data.distance_km;
        state.transportFee = res.data.transport_fee;
        state.etaMinutes = res.data.eta_minutes;
        state.selectedSlot = null;
        go('confirm');
      } catch (e) {
        showToast('Gagal mencocokkan kapster terdekat');
      }
    }

    async function chooseBarber(barberId) {
      state.bookingMode = 'favorite';
      state.selectedBarber = state.barbers.find(b => b.id === barberId);
      state.selectedSlot = null;
      state.distanceKm = Number(document.getElementById('input-zone')?.value || 1.5);
      state.transportFee = computeShippingFee(state.distanceKm);
      await loadBarberSlots(barberId);
      go('confirm');
    }

    async function loadBarberSlots(barberId) {
      const box = document.getElementById('slot-picker-box');
      const chips = document.getElementById('slot-chips');
      if (state.bookingMode !== 'favorite') {
        box.classList.add('hidden');
        return;
      }
      box.classList.remove('hidden');
      chips.innerHTML = '<div class="col-span-full text-xs text-[#9C948A]">Memuat jadwal...</div>';

      try {
        const res = await fetch(apiUrl(`/barbers/${barberId}/availability`)).then(r => r.json());
        const slots = res.data || [];
        const firstReady = slots.find(s => s.status === 'ready');
        if (firstReady && !state.selectedSlot) state.selectedSlot = firstReady.start_time;

        chips.innerHTML = slots.map(slot => {
          const hhmm = slot.start_time.slice(0, 5);
          const isReady = slot.status === 'ready';
          const isSelected = state.selectedSlot === slot.start_time;
          const label = slot.status === 'ready' ? 'Ready' : (slot.status === 'trip' ? 'On Trip' : (slot.status === 'break' ? 'Istirahat' : 'Penuh'));
          return `
            <button type="button" ${isReady ? '' : 'disabled'} onclick="selectSlot('${slot.start_time}')"
              class="slot-chip ${isSelected ? 'selected' : ''} p-2.5 rounded-xl border border-[#2E2A26] bg-[#131211] text-center ${isReady ? 'cursor-pointer' : 'opacity-40 cursor-not-allowed'}">
              <div class="text-sm font-bold text-white">${hhmm}</div>
              <div class="text-[10px] mt-0.5 ${isReady ? 'text-[#5EEAD4]' : 'text-[#7D756B]'}">${label}</div>
            </button>
          `;
        }).join('');
      } catch (e) {
        chips.innerHTML = '<div class="col-span-full text-xs text-rose-400">Gagal memuat jadwal</div>';
      }
    }

    function selectSlot(startTime) {
      state.selectedSlot = startTime;
      if (state.selectedBarber) loadBarberSlots(state.selectedBarber.id);
    }

    let gpsMap = null;
    let homeMarker = null;
    let storeMarker = null;
    let routeLine = null;

    function haversineKm(lat1, lon1, lat2, lon2) {
      const R = 6371;
      const dLat = (lat2 - lat1) * Math.PI / 180;
      const dLon = (lon2 - lon1) * Math.PI / 180;
      const a = Math.sin(dLat / 2) ** 2 + Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) * Math.sin(dLon / 2) ** 2;
      return Math.max(0.5, Math.round(R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a)) * 100) / 100);
    }

    function initGpsMap() {
      if (typeof L === 'undefined') return;
      const storeLat = Number(state.settings.store_latitude || -6.2125);
      const storeLng = Number(state.settings.store_longitude || 106.7120);

      if (!gpsMap) {
        gpsMap = L.map('gps-map').setView([state.latitude, state.longitude], 14);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
          attribution: '&copy; OpenStreetMap'
        }).addTo(gpsMap);

        storeMarker = L.circleMarker([storeLat, storeLng], {
          radius: 8, color: '#5EEAD4', fillColor: '#5EEAD4', fillOpacity: 0.9
        }).addTo(gpsMap).bindPopup('Store Khairo Karang Tengah');

        homeMarker = L.marker([state.latitude, state.longitude], { draggable: true }).addTo(gpsMap)
          .bindPopup('Lokasi Rumah Anda');

        homeMarker.on('dragend', () => {
          const pos = homeMarker.getLatLng();
          updateHomePin(pos.lat, pos.lng, 'Pin peta digeser manual');
        });

        gpsMap.on('click', (e) => {
          updateHomePin(e.latlng.lat, e.latlng.lng, 'Titik dipilih di peta');
        });
      }

      setTimeout(() => {
        gpsMap.invalidateSize();
        drawRouteLine();
      }, 100);
    }

    function drawRouteLine() {
      if (!gpsMap) return;
      const storeLat = Number(state.settings.store_latitude || -6.2125);
      const storeLng = Number(state.settings.store_longitude || 106.7120);
      if (routeLine) gpsMap.removeLayer(routeLine);
      routeLine = L.polyline([[storeLat, storeLng], [state.latitude, state.longitude]], {
        color: '#D98A5F', weight: 3, dashArray: '6, 6'
      }).addTo(gpsMap);
    }

    function updateHomePin(lat, lng, sourceLabel) {
      state.latitude = Number(lat.toFixed(7));
      state.longitude = Number(lng.toFixed(7));
      if (homeMarker && gpsMap) {
        homeMarker.setLatLng([state.latitude, state.longitude]);
        gpsMap.panTo([state.latitude, state.longitude]);
        drawRouteLine();
      }
      const storeLat = Number(state.settings.store_latitude || -6.2125);
      const storeLng = Number(state.settings.store_longitude || 106.7120);
      state.distanceKm = haversineKm(storeLat, storeLng, state.latitude, state.longitude);
      state.transportFee = computeShippingFee(state.distanceKm);
      state.etaMinutes = Math.max(10, Math.round(state.distanceKm * 6 + 5));

      const statusEl = document.getElementById('gps-status-text');
      if (statusEl) {
        statusEl.textContent = `${sourceLabel} (${state.latitude.toFixed(5)}, ${state.longitude.toFixed(5)}) · Jarak ${state.distanceKm} km dari Store Karang Tengah.`;
      }
      renderConfirmation();
    }

    function getMyGpsLocation() {
      if (!navigator.geolocation) {
        showToast('Browser tidak mendukung GPS');
        return;
      }
      const statusEl = document.getElementById('gps-status-text');
      if (statusEl) statusEl.textContent = 'Mengambil sinyal GPS perangkat Anda...';

      navigator.geolocation.getCurrentPosition(
        (pos) => {
          updateHomePin(pos.coords.latitude, pos.coords.longitude, 'GPS Perangkat Aktif');
          showToast('Lokasi GPS berhasil diambil!');
        },
        (err) => {
          if (statusEl) {
            statusEl.textContent = 'GPS membutuhkan izin lokasi & koneksi HTTPS. Anda tetap bisa klik peta atau pilih zona di bawah.';
          }
          showToast('Izin GPS ditolak atau belum HTTPS');
        },
        { enableHighAccuracy: true, timeout: 10000 }
      );
    }

    function onZoneChange() {
      const dist = Number(document.getElementById('input-zone').value);
      state.distanceKm = dist;
      state.transportFee = computeShippingFee(dist);
      state.etaMinutes = Math.max(10, Math.round(dist * 6 + 5));
      renderConfirmation();
    }

    function renderConfirmation() {
      if (state.bookingMode !== 'favorite') document.getElementById('slot-picker-box').classList.add('hidden');
      const svc = state.selectedService;
      const brb = state.selectedBarber;
      const svcPrice = svc ? Number(svc.price) : 0;
      const addonObjects = state.products.filter(p => state.selectedAddons.includes(p.id));
      const addonsPrice = addonObjects.reduce((sum, p) => sum + Number(p.price), 0);
      const ongkir = computeShippingFee(state.distanceKm);
      state.transportFee = ongkir;
      const total = svcPrice + addonsPrice + ongkir;

      document.getElementById('sum-service').textContent = svc ? svc.name : '—';
      document.getElementById('sum-barber').textContent = brb ? `${brb.name}${state.bookingMode === 'express' ? ' (Terdekat)' : ''}` : '—';
      document.getElementById('sum-eta').textContent = state.selectedSlot ? `Hari ini, ${state.selectedSlot.slice(0, 5)} WIB` : `~${state.etaMinutes} menit`;
      document.getElementById('sum-service-price').textContent = `Rp ${svcPrice.toLocaleString('id-ID')}`;

      const addonsRow = document.getElementById('sum-addons-row');
      if (addonObjects.length > 0) {
        addonsRow.classList.remove('hidden');
        document.getElementById('sum-addons-label').textContent = `Produk (${addonObjects.map(a => a.name).join(', ')})`;
        document.getElementById('sum-addons-price').textContent = `Rp ${addonsPrice.toLocaleString('id-ID')}`;
      } else {
        addonsRow.classList.add('hidden');
      }

      document.getElementById('sum-distance-label').textContent = `Ongkir (${state.distanceKm} km)`;
      document.getElementById('sum-transport').textContent = ongkir === 0 ? 'Gratis' : `Rp ${ongkir.toLocaleString('id-ID')}`;
      document.getElementById('sum-total').textContent = `Rp ${total.toLocaleString('id-ID')}`;
    }

    function selectPay(btn, method) {
      state.paymentMethod = method;
      document.querySelectorAll('.pay-btn').forEach(b => {
        b.classList.remove('selected');
        b.className = 'pay-btn w-full p-4 rounded-2xl border border-[#2E2A26] bg-[#131211] flex items-center gap-3 text-left text-[#9C948A]';
      });
      btn.classList.add('selected');
    }

    async function submitBooking() {
      const btn = document.getElementById('submit-booking-btn');
      btn.disabled = true;
      btn.textContent = 'Memproses Pemesanan...';

      const payload = {
        service_id: state.selectedService.id,
        addon_ids: state.selectedAddons,
        barber_id: state.selectedBarber ? state.selectedBarber.id : null,
        booking_mode: state.bookingMode,
        slot_time: state.selectedSlot,
        customer_name: document.getElementById('input-name').value.trim(),
        customer_phone: document.getElementById('input-phone').value.trim(),
        customer_address: document.getElementById('input-address').value.trim(),
        address_notes: document.getElementById('input-notes').value.trim(),
        latitude: state.latitude,
        longitude: state.longitude,
        distance_km: state.distanceKm,
        payment_method: state.paymentMethod,
      };

      try {
        const res = await fetch(apiUrl('/bookings'), {
          method: 'POST',
          headers: authHeaders({ 'Content-Type': 'application/json' }),
          body: JSON.stringify(payload),
        }).then(r => r.json());

        if (res.status !== 'success') {
          showToast(res.message || 'Gagal membuat pesanan');
          return;
        }
        state.activeBookingCode = res.data.booking_code;
        localStorage.setItem('khairo_booking_code', state.activeBookingCode);
        showToast('Pesanan dibuat: ' + state.activeBookingCode);
        go('tracking');
      } catch (e) {
        showToast('Terjadi kesalahan koneksi server');
      } finally {
        btn.disabled = false;
        btn.textContent = 'Konfirmasi Pemesanan';
      }
    }

    async function loadActiveTracking() {
      const emptyEl = document.getElementById('tracking-empty');
      const contentEl = document.getElementById('tracking-content');
      if (!state.activeBookingCode) {
        emptyEl.classList.remove('hidden');
        contentEl.classList.add('hidden');
        return;
      }
      emptyEl.classList.add('hidden');
      contentEl.classList.remove('hidden');

      try {
        const res = await fetch(apiUrl(`/bookings/${state.activeBookingCode}`), { headers: authHeaders() }).then(r => r.json());
        if (res.status !== 'success') {
          emptyEl.classList.remove('hidden');
          contentEl.classList.add('hidden');
          return;
        }

        const b = res.data;
        document.getElementById('track-code').textContent = b.booking_code;
        document.getElementById('track-eta').textContent = b.order_status === 'completed' ? '0' : (b.eta_minutes ?? 12);
        document.getElementById('track-eta-unit').textContent = b.order_status === 'completed' ? 'selesai' : 'menit lagi';
        document.getElementById('track-initials').textContent = b.barber.initials;
        document.getElementById('track-name').textContent = b.barber.name;
        document.getElementById('track-vehicle').textContent = `${b.barber.vehicle_model} · ${b.barber.vehicle_plate}`;
        document.getElementById('review-title').textContent = `Bagaimana Pelayanan ${b.barber.name}?`;

        const statusMap = {
          received: 'Pesanan diterima store · Menunggu kapster berangkat',
          on_trip: `${b.barber.name} sedang dalam perjalanan ke rumah Anda`,
          arrived: `${b.barber.name} sudah tiba di rumah Anda`,
          completed: 'Layanan selesai · Terima kasih telah memilih Khairo',
        };
        document.getElementById('track-status-desc').textContent = statusMap[b.order_status] || '';

        const steps = [
          { title: 'Pesanan Diterima Store', sub: 'Alat disiapkan & disterilisasi' },
          { title: 'Dalam Perjalanan ke Rumah', sub: 'Kapster meluncur membawa kit steril' },
          { title: 'Tiba & Pasang Matras', sub: 'Pemasangan alas potong di ruang tamu' },
          { title: 'Selesai & Berikan Ulasan', sub: 'Cukur beres, beri penilaian kapster Anda' },
        ];
        const orderRank = { received: 0, on_trip: 1, arrived: 2, completed: 3 };
        const currentRank = orderRank[b.order_status] ?? 0;

        document.getElementById('tracking-stepper').innerHTML = steps.map((st, idx) => {
          const isDone = idx < currentRank || b.order_status === 'completed';
          const isActive = idx === currentRank && b.order_status !== 'completed';
          const hasLine = idx < steps.length - 1;
          const bg = isDone ? 'bg-[#5EEAD4] text-[#131211]' : (isActive ? 'bg-[#D98A5F] text-[#131211] pulse-dot' : 'bg-[#26221E] text-[#7D756B]');
          const titleColor = isDone ? 'text-white' : (isActive ? 'text-[#D98A5F]' : 'text-[#7D756B]');
          return `
            <div class="flex gap-4 items-start ${hasLine ? 'pb-5' : ''} ${(isDone || isActive) ? 'opacity-100' : 'opacity-40'}">
              <div class="flex flex-col items-center shrink-0">
                <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold ${bg}">
                  ${isDone ? '✓' : (idx + 1)}
                </div>
                ${hasLine ? '<div class="w-0.5 h-6 bg-[#2E2A26] mt-1.5"></div>' : ''}
              </div>
              <div class="pt-1">
                <div class="text-sm font-bold ${titleColor}">${st.title}</div>
                <div class="text-xs text-[#9C948A] mt-0.5">${st.sub}</div>
              </div>
            </div>
          `;
        }).join('');

        const revBtn = document.getElementById('open-review-btn');
        revBtn.classList.toggle('hidden', !(b.order_status === 'completed' && !b.review));
        await loadChatMessages(b.booking_code, 'customer-chat-messages');
      } catch (e) {
        showToast('Gagal memuat tracking');
      }
    }

    async function loadChatMessages(bookingCode, containerId) {
      const container = document.getElementById(containerId);
      if (!container || !bookingCode) return;
      try {
        const res = await fetch(apiUrl(`/bookings/${bookingCode}/messages`), { headers: authHeaders() }).then(r => r.json());
        if (res.status !== 'success') return;
        const msgs = res.data || [];
        if (msgs.length === 0) {
          container.innerHTML = '<div class="text-xs text-[#7D756B] text-center py-4">Belum ada pesan. Mulai obrolan sekarang.</div>';
          return;
        }
        const myRole = state.user?.role || 'customer';
        container.innerHTML = msgs.map(m => {
          const isMine = (myRole === 'customer' && m.sender_role === 'customer') || (myRole !== 'customer' && m.sender_role !== 'customer');
          return `
            <div class="flex flex-col ${isMine ? 'items-end' : 'items-start'}">
              <div class="text-[10px] text-[#7D756B] mb-1">${m.sender_name}</div>
              <div class="max-w-[82%] px-3.5 py-2.5 rounded-2xl text-xs leading-relaxed ${isMine ? 'bg-[#D98A5F] text-[#131211] font-semibold' : 'bg-[#221F1D] text-[#F5EFE6] border border-[#2E2A26]'}">
                ${m.message}
              </div>
            </div>
          `;
        }).join('');
        container.scrollTop = container.scrollHeight;
      } catch (e) {}
    }

    async function sendCustomerMessage() {
      const input = document.getElementById('customer-chat-input');
      const text = input.value.trim();
      if (!text || !state.activeBookingCode) return;
      input.value = '';
      const res = await fetch(apiUrl(`/bookings/${state.activeBookingCode}/messages`), {
        method: 'POST',
        headers: authHeaders({ 'Content-Type': 'application/json' }),
        body: JSON.stringify({ message: text }),
      }).then(r => r.json());
      if (res.status === 'success') {
        await loadChatMessages(state.activeBookingCode, 'customer-chat-messages');
      } else {
        showToast(res.message || 'Gagal mengirim pesan');
      }
    }

    function openAdminChat(code, customerName) {
      state.activeAdminChatCode = code;
      document.getElementById('admin-chat-title').textContent = `Chat · ${customerName}`;
      document.getElementById('admin-chat-sub').textContent = `Kode Booking: ${code}`;
      document.getElementById('admin-chat-modal').classList.remove('hidden');
      loadChatMessages(code, 'admin-chat-messages');
    }

    function closeAdminChat() {
      state.activeAdminChatCode = null;
      document.getElementById('admin-chat-modal').classList.add('hidden');
    }

    async function sendAdminMessage() {
      const input = document.getElementById('admin-chat-input');
      const text = input.value.trim();
      if (!text || !state.activeAdminChatCode) return;
      input.value = '';
      const res = await fetch(apiUrl(`/bookings/${state.activeAdminChatCode}/messages`), {
        method: 'POST',
        headers: authHeaders({ 'Content-Type': 'application/json' }),
        body: JSON.stringify({ message: text }),
      }).then(r => r.json());
      if (res.status === 'success') {
        await loadChatMessages(state.activeAdminChatCode, 'admin-chat-messages');
      } else {
        showToast(res.message || 'Gagal membalas pesan');
      }
    }

    async function loadMyBookings() {
      const el = document.getElementById('my-bookings-list');
      el.innerHTML = '<div class="text-sm text-[#9C948A]">Memuat riwayat...</div>';
      try {
        const res = await fetch(apiUrl('/my-bookings'), { headers: authHeaders() }).then(r => r.json());
        const list = res.data || [];
        if (list.length === 0) {
          el.innerHTML = '<div class="text-sm text-[#7D756B]">Belum ada riwayat pesanan.</div>';
          return;
        }
        el.innerHTML = list.map(b => `
          <div onclick="state.activeBookingCode='${b.booking_code}'; localStorage.setItem('khairo_booking_code','${b.booking_code}'); go('tracking');"
            class="bg-[#1C1A17] border border-[#2E2A26] hover:border-[#D98A5F]/50 rounded-2xl p-4 cursor-pointer transition">
            <div class="flex justify-between items-center mb-1">
              <span class="font-bold text-sm text-white">${b.service?.name || '-'}</span>
              <span class="font-bold text-sm text-[#D98A5F]">Rp ${Number(b.total_price).toLocaleString('id-ID')}</span>
            </div>
            <div class="flex justify-between text-xs text-[#9C948A]">
              <span>${b.barber?.name || '-'} · ${b.booking_code}</span>
              <span class="uppercase font-bold text-[#5EEAD4]">${b.order_status}</span>
            </div>
          </div>
        `).join('');
      } catch (e) {
        el.innerHTML = '<div class="text-sm text-rose-400">Gagal memuat riwayat</div>';
      }
    }

    async function loadAdminDashboard() {
      try {
        const res = await fetch(apiUrl('/admin/dashboard'), { headers: authHeaders() }).then(r => r.json());
        if (res.status !== 'success') {
          showToast(res.message || 'Gagal memuat dashboard admin');
          return;
        }
        const { stats, settings, barbers, bookings } = res.data;
        document.getElementById('stat-revenue').textContent = 'Rp ' + Number(stats.today_revenue).toLocaleString('id-ID');
        document.getElementById('stat-active').textContent = stats.active_bookings;
        document.getElementById('stat-ready').textContent = stats.ready_barbers;

        if (settings) {
          document.getElementById('set-area').value = settings.base_area;
          document.getElementById('set-base-fee').value = settings.shipping_base_fee;
          document.getElementById('set-per-km').value = settings.shipping_per_km_fee;
          document.getElementById('set-free-km').value = settings.free_shipping_radius_km;
        }

        document.getElementById('port-barber-id').innerHTML = barbers.map(b =>
          `<option value="${b.id}">${b.name} (${b.role_title})</option>`
        ).join('');

        document.getElementById('admin-barbers-list').innerHTML = barbers.map(b => `
          <div class="bg-[#131211] border border-[#2A2623] rounded-2xl p-3.5 flex flex-wrap items-center justify-between gap-2">
            <div>
              <div class="text-sm font-bold text-white">${b.name}</div>
              <div class="text-xs text-[#9C948A]">★ ${Number(b.rating).toFixed(1)} · ${(b.portfolios || []).length} model</div>
            </div>
            <div class="flex gap-1.5">
              ${['ready', 'on_trip', 'off'].map(st => `
                <button onclick="setBarberStatus(${b.id}, '${st}')" class="px-2.5 py-1.5 rounded-lg border text-[10px] font-bold uppercase cursor-pointer ${b.status === st ? 'border-[#D98A5F] bg-[#D98A5F]/20 text-[#D98A5F]' : 'border-[#2E2A26] bg-[#1C1A17] text-[#7D756B]'}">${st.replace('_', ' ')}</button>
              `).join('')}
            </div>
          </div>
        `).join('');

        document.getElementById('admin-bookings-list').innerHTML = bookings.map(bk => {
          const nextMap = {
            received: { next: 'on_trip', label: 'Berangkat (OTW)' },
            on_trip: { next: 'arrived', label: 'Tiba di Rumah' },
            arrived: { next: 'completed', label: 'Selesai & Lunas' },
          };
          const action = nextMap[bk.order_status];
          return `
            <div class="bg-[#131211] border border-[#2A2623] rounded-2xl p-4 space-y-2">
              <div class="flex justify-between items-center">
                <span class="text-xs font-bold text-[#D98A5F]">${bk.booking_code}</span>
                <span class="text-[11px] font-bold uppercase text-[#5EEAD4]">${bk.order_status}</span>
              </div>
              <div class="text-sm font-bold text-white">${bk.customer_name} · ${bk.service?.name || ''}</div>
              <div class="text-xs text-[#9C948A]">${bk.customer_address} (${bk.distance_km} km · Ongkir Rp ${Number(bk.transport_fee).toLocaleString('id-ID')})</div>
              <div class="text-xs text-[#D6CEC2]">Kapster: ${bk.barber?.name || '-'} · Total: <strong>Rp ${Number(bk.total_price).toLocaleString('id-ID')}</strong> (${bk.payment_method.toUpperCase()})</div>
              <div class="flex flex-wrap gap-2 pt-1">
                ${bk.latitude && bk.longitude ? `
                  <a href="https://www.google.com/maps/dir/?api=1&destination=${bk.latitude},${bk.longitude}" target="_blank" class="px-3 py-2 rounded-xl bg-[#1C1A17] border border-[#2E2A26] text-[#5EEAD4] text-xs font-bold">
                    Buka GPS Maps
                  </a>
                ` : ''}
                <button onclick="openAdminChat('${bk.booking_code}', '${bk.customer_name.replace(/'/g, '')}')" class="px-3 py-2 rounded-xl bg-[#1C1A17] border border-[#D98A5F]/40 text-[#D98A5F] text-xs font-bold cursor-pointer">
                  Pesan / Chat (${bk.messages_count || 0})
                </button>
              </div>
              ${action ? `
                <button onclick="adminUpdateBookingStatus('${bk.booking_code}', '${action.next}')" class="w-full py-2.5 rounded-xl bg-[#D98A5F] text-[#131211] text-xs font-bold cursor-pointer mt-1">
                  Update: ${action.label}
                </button>
              ` : '<div class="text-xs text-[#7D756B] pt-1">Transaksi Selesai</div>'}
            </div>
          `;
        }).join('');
      } catch (e) {
        showToast('Gagal memuat panel admin');
      }
    }

    async function saveShippingSettings() {
      const payload = {
        base_area: document.getElementById('set-area').value.trim(),
        shipping_base_fee: Number(document.getElementById('set-base-fee').value),
        shipping_per_km_fee: Number(document.getElementById('set-per-km').value),
        free_shipping_radius_km: Number(document.getElementById('set-free-km').value),
      };
      const res = await fetch(apiUrl('/admin/settings'), {
        method: 'PATCH',
        headers: authHeaders({ 'Content-Type': 'application/json' }),
        body: JSON.stringify(payload),
      }).then(r => r.json());
      showToast(res.message || 'Tarif ongkir disimpan');
      loadAdminDashboard();
    }

    async function savePortfolio() {
      const barberId = document.getElementById('port-barber-id').value;
      const payload = {
        style_name: document.getElementById('port-style').value.trim(),
        category: document.getElementById('port-cat').value.trim() || 'Fade',
        image_url: document.getElementById('port-url').value.trim() || null,
        description: document.getElementById('port-desc').value.trim(),
      };
      const res = await fetch(apiUrl(`/admin/barbers/${barberId}/portfolios`), {
        method: 'POST',
        headers: authHeaders({ 'Content-Type': 'application/json' }),
        body: JSON.stringify(payload),
      }).then(r => r.json());

      if (res.status === 'success') {
        document.getElementById('port-style').value = '';
        document.getElementById('port-cat').value = '';
        document.getElementById('port-url').value = '';
        document.getElementById('port-desc').value = '';
        showToast('Model cukuran ditambahkan!');
        loadAdminDashboard();
      } else {
        showToast(res.message || 'Gagal menambah portofolio');
      }
    }

    async function setBarberStatus(barberId, status) {
      await fetch(apiUrl(`/admin/barbers/${barberId}/status`), {
        method: 'PATCH',
        headers: authHeaders({ 'Content-Type': 'application/json' }),
        body: JSON.stringify({ status }),
      });
      showToast('Status kapster diperbarui');
      loadAdminDashboard();
    }

    async function adminUpdateBookingStatus(code, status) {
      await fetch(apiUrl(`/bookings/${code}/status`), {
        method: 'PATCH',
        headers: authHeaders({ 'Content-Type': 'application/json' }),
        body: JSON.stringify({ order_status: status }),
      });
      showToast(`Order ${code} → ${status}`);
      loadAdminDashboard();
    }

    function openReviewModal() {
      document.getElementById('review-modal').classList.remove('hidden');
    }

    function rateStar(n) {
      state.reviewRating = n;
      document.querySelectorAll('.star').forEach((s, i) => {
        s.style.color = i < n ? '#D98A5F' : '#2E2A26';
      });
    }

    async function submitReview() {
      if (!state.activeBookingCode) return;
      const btn = document.getElementById('submit-review-btn');
      btn.disabled = true;
      btn.textContent = 'Mengirim...';

      const badges = Array.from(document.querySelectorAll('.badge-btn.on')).map(el => el.textContent.trim());
      const comment = document.getElementById('review-comment').value.trim();

      try {
        const res = await fetch(apiUrl(`/bookings/${state.activeBookingCode}/review`), {
          method: 'POST',
          headers: authHeaders({ 'Content-Type': 'application/json' }),
          body: JSON.stringify({
            rating: state.reviewRating,
            badges,
            comment: comment || 'Pelayanan sangat rapi dan memuaskan.',
          }),
        }).then(r => r.json());

        if (res.status !== 'success') {
          showToast(res.message || 'Gagal mengirim ulasan');
          return;
        }
        document.getElementById('review-modal').classList.add('hidden');
        showToast('Terima kasih! Ulasan tersimpan.');
        await loadInitialData();
        await loadActiveTracking();
      } catch (e) {
        showToast('Gagal mengirim ulasan');
      } finally {
        btn.disabled = false;
        btn.textContent = 'Kirim Ulasan';
      }
    }

    async function bootstrapApp() {
      formatDateIndo();
      if (!state.token) {
        go('auth');
        return;
      }
      try {
        const res = await fetch(apiUrl('/auth/me'), { headers: authHeaders() }).then(r => r.json());
        if (res.status === 'success' && res.data) {
          await handleAuthenticated(state.token, res.data);
          return;
        }
      } catch (e) {}
      localStorage.removeItem('khairo_token');
      state.token = null;
      go('auth');
    }

    if ('serviceWorker' in navigator) {
      navigator.serviceWorker.register(`${basePath}/sw.js`).catch(() => {});
    }

    bootstrapApp();
  </script>
</body>
</html>
