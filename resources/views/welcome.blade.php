<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>re:loved — Curated Secondhand</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,700;0,800;1,600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #F4EDE5; /* warm-cream */
            color: #330D17;            /* wine-dark */
        }
        .font-serif-title { font-family: 'Playfair Display', Georgia, serif; }
        .bg-brand-dark { background-color: #330D17; }
        .bg-brand-primary { background-color: #65112B; }
        .hover\:bg-brand-dark:hover { background-color: #330D17; }
        .text-brand { color: #65112B; }

        /* Solid flat category cards (no gradient) */
        .category-card {
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }
        .category-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 18px -6px rgba(51, 13, 23, 0.16);
        }
        .category-card.active-cat {
            outline: 2px solid #330D17;
            outline-offset: 2px;
        }

        .auth-header-gradient {
            background-color: #65112B; /* Solid burgundy, clean look */
        }

        /* Editorial curved panels */
        .arc-panel {
            border: 1.5px solid #330D17;
            transition: transform 0.3s ease;
        }
        .arc-panel:hover {
            transform: scale(1.02);
        }
    </style>
</head>
<body class="min-h-screen flex flex-col">

    <!-- Top Announcement Bar -->
    <div class="bg-brand-dark text-[#F4EDE5] text-[11px] py-1.5 px-6">
        <div class="w-full px-2 lg:px-6 flex justify-center items-center">
            <span class="flex items-center gap-1.5 tracking-wide">
                Website marketplace preloved aman dan terpercaya
            </span>
        </div>
    </div>

    <!-- Main Navbar -->
    <header class="bg-[#FAF6F1] border-b border-[#B77B86]/35 sticky top-0 z-30">
        <div class="w-full px-6 lg:px-10 py-3.5 flex flex-wrap items-center justify-between gap-4">
            <!-- Brand Logo -->
            <a href="#" onclick="filterCategory('Semua'); return false;" class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-lg bg-brand-primary text-[#FAF6F1] font-extrabold flex items-center justify-center text-sm">
                    r:
                </div>
                <div class="leading-tight">
                    <div class="font-extrabold text-lg tracking-tight text-[#330D17]">re:loved</div>
                    <div class="text-[9px] tracking-widest text-[#7E6C6A] font-semibold uppercase">Curated Secondhand</div>
                </div>
            </a>

            <!-- Search Bar -->
            <div class="flex-1 max-w-xl flex items-center bg-[#F4EDE5] border border-[#B77B86]/45 rounded-full px-4 py-1.5 focus-within:border-[#65112B]">
                <svg class="w-4 h-4 text-[#7E6C6A] mr-2 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
                </svg>
                <input type="text" id="searchInput" onkeyup="applyFilters()" placeholder="Cari kamera analog, kursi rotan, iPad, jaket kulit, piringan hitam..." class="bg-transparent w-full text-xs focus:outline-none text-[#330D17] placeholder:text-[#7E6C6A]">
                <button onclick="applyFilters()" class="ml-2 bg-[#FAF6F1] border border-[#B77B86]/45 text-[#330D17] text-[11px] font-medium px-3 py-1 rounded-full hover:bg-white shrink-0">
                    Filter
                </button>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center gap-2.5">
                <button onclick="openWishlistModal()" aria-label="Buka daftar disukai" class="flex items-center gap-1.5 border border-[#B77B86]/45 bg-[#FAF6F1] rounded-lg px-3 py-1.5 text-xs font-medium text-[#330D17] hover:bg-white transition">
                    <span class="text-[#65112B]">♡</span> <span id="wishCount">0</span>
                </button>
                <button onclick="openCartModal()" class="flex items-center gap-1.5 border border-[#B77B86]/45 bg-[#FAF6F1] rounded-lg px-3 py-1.5 text-xs font-medium text-[#330D17] hover:bg-white">
                    🛍️ <span id="cartCount">0</span>
                </button>
                <button onclick="openSellModal()" class="border border-[#65112B] bg-[#FAF6F1] hover:bg-[#65112B] hover:text-[#FAF6F1] text-[#65112B] rounded-lg px-3.5 py-1.5 text-xs font-bold transition">
                    + Toko Saya
                </button>

                <!-- Area Tombol Masuk / Akun Aktif -->
                <div id="navAuthArea">
                    <button onclick="openAuthModal('login')" class="bg-brand-primary hover:bg-brand-dark text-[#FAF6F1] rounded-lg px-3.5 py-1.5 text-xs font-semibold flex items-center gap-1.5 transition">
                        <span>👤</span> Masuk
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Container -->
    <main class="w-full px-6 lg:px-10 py-6 flex-1">

        <!-- HERO / EDITORIAL HEADER SECTION (Full Background Photo, Centered Text) -->
<section class="relative overflow-hidden rounded-3xl mb-8 min-h-[380px] sm:min-h-[430px] flex items-center justify-center text-center border border-[#330D17]/20">

    <!-- Background Image -->
    <img src="{{ asset('images/bg-header.jpg') }}"
         alt="re:loved Curated Secondhand"
         class="absolute inset-0 w-full h-full object-cover object-center">

    <!-- Solid Dark Overlay (tanpa gradasi, agar teks tetap kontras & terbaca) -->
    <div class="absolute inset-0 bg-[#330D17]/55"></div>

    <!-- Centered Content -->
    <div class="relative z-10 max-w-2xl mx-auto px-6 sm:px-10 py-14 flex flex-col items-center">
        <span class="inline-flex items-center gap-2 text-[10px] font-bold uppercase tracking-[0.22em] text-[#FAF6F1] bg-[#65112B]/90 px-3.5 py-1 rounded-full mb-5 border border-[#B77B86]/40">
            Curated Secondhand • Condition Graded
        </span>

        <h1 class="font-serif-title text-3xl sm:text-5xl font-extrabold text-[#FAF6F1] leading-[1.15] mb-4 drop-shadow-sm">
            Setiap Barang Punya <br class="hidden sm:block">
            <span class="italic font-semibold text-[#F4EDE5]">Cerita Baru</span> untuk Dicintai.
        </h1>

        <p class="text-xs sm:text-sm text-[#F4EDE5]/90 max-w-lg leading-relaxed mb-6">
            Tak harus baru untuk tetap <span class="italic"> stylish.</span> Temukan barang pilihan di <strong class="text-white">re:loved</strong> yang masih berkualitas, layak digunakan, dan siap menemukan pemilik barunya.
        </p>

        <div class="flex flex-wrap items-center justify-center gap-x-5 gap-y-2 text-[11px] sm:text-xs font-medium text-[#FAF6F1] mb-8">
            <span class="flex items-center gap-1.5"><span class="text-[#B77B86] font-bold">✓</span> Skor Kondisi 50–100%</span>
            <span class="flex items-center gap-1.5"><span class="text-[#B77B86] font-bold">✓</span> Hemat hingga 70%</span>
            <span class="flex items-center gap-1.5"><span class="text-[#B77B86] font-bold">✓</span> 1 Akun, Pembeli & Penjual</span>
        </div>

        <div class="flex flex-wrap items-center justify-center gap-3">
            <a href="#katalog-terbaru" class="bg-[#FAF6F1] hover:bg-[#F4EDE5] text-[#330D17] text-xs font-bold px-6 py-2.5 rounded-full transition shadow-sm">
                Jelajahi Katalog ↓
            </a>
            <button onclick="openSellModal()" class="bg-[#65112B] hover:bg-[#330D17] border border-[#FAF6F1]/40 text-[#FAF6F1] text-xs font-semibold px-6 py-2.5 rounded-full transition">
                Buka Toko Saya ↗
            </button>
        </div>
    </div>

</section>

        <!-- 5 Category Cards Section (Solid Flat Palette, Clean & Sweet) -->
        <section class="mb-9">
            <div class="flex items-center justify-center mb-3.5">
                <h2 class="text-sm font-bold uppercase tracking-wider text-[#330D17]">Jelajahi Kategori</h2>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3.5">
                <div onclick="filterCategory('Fashion')" id="cat-Fashion" class="category-card bg-[#65112B] border border-[#65112B] rounded-2xl p-4 text-[#FAF6F1] cursor-pointer flex flex-col justify-between min-h-[108px]">
                    <span class="text-[10px] text-[#FAF6F1]/90 font-medium uppercase tracking-wider">Kategori</span>
                    <h3 class="text-lg font-bold tracking-tight my-1">Fashion</h3>
                    <span class="inline-flex items-center justify-between bg-[#FAF6F1] text-[#330D17] text-[11px] font-bold px-3 py-1 rounded-full w-fit gap-2">
                        Eksplorasi <span>↗</span>
                    </span>
                </div>

                <div onclick="filterCategory('Elektronik')" id="cat-Elektronik" class="category-card bg-[#65112B] border border-[#65112B] rounded-2xl p-4 text-[#FAF6F1] cursor-pointer flex flex-col justify-between min-h-[108px]">
                    <span class="text-[10px] text-[#FAF6F1]/90 font-medium uppercase tracking-wider">Kategori</span>
                    <h3 class="text-lg font-bold tracking-tight my-1">Elektronik</h3>
                    <span class="inline-flex items-center justify-between bg-[#FAF6F1] text-[#330D17] text-[11px] font-bold px-3 py-1 rounded-full w-fit gap-2">
                        Eksplorasi <span>↗</span>
                    </span>
                </div>

                <div onclick="filterCategory('Furnitur')" id="cat-Furnitur" class="category-card bg-[#65112B] border border-[#65112B] rounded-2xl p-4 text-[#FAF6F1] cursor-pointer flex flex-col justify-between min-h-[108px]">
                    <span class="text-[10px] text-[#FAF6F1]/90 font-medium uppercase tracking-wider">Kategori</span>
                    <h3 class="text-lg font-bold tracking-tight my-1">Furnitur</h3>
                    <span class="inline-flex items-center justify-between bg-[#FAF6F1] text-[#330D17] text-[11px] font-bold px-3 py-1 rounded-full w-fit gap-2">
                        Eksplorasi <span>↗</span>
                    </span>
                </div>

                <div onclick="filterCategory('Buku & ATK')" id="cat-Buku & ATK" class="category-card bg-[#65112B] border border-[#65112B]/60 rounded-2xl p-4 text-[#FAF6F1] cursor-pointer flex flex-col justify-between min-h-[108px]">
                    <span class="text-[10px] text-[#FAF6F1]/90 font-medium uppercase tracking-wider">Kategori</span>
                    <h3 class="text-lg font-bold tracking-tight my-1">Buku & ATK</h3>
                    <span class="inline-flex items-center justify-between bg-[#FAF6F1] text-[#330D17] text-[11px] font-bold px-3 py-1 rounded-full w-fit gap-2">
                        Eksplorasi <span>↗</span>
                    </span>
                </div>

                <div onclick="filterCategory('Skincare & Make-up')" id="cat-Skincare & Make-up" class="category-card bg-[#65112B] border border-[#65112B] rounded-2xl p-4 text-[#FAF6F1] cursor-pointer flex flex-col justify-between min-h-[108px] col-span-2 sm:col-span-1">
                    <span class="text-[10px] text-[#FAF6F1]/90 font-medium uppercase tracking-wider">Kategori</span>
                    <h3 class="text-lg font-bold tracking-tight my-1">Skincare & Make-up</h3>
                    <span class="inline-flex items-center justify-between bg-[#FAF6F1] text-[#330D17] text-[11px] font-bold px-3 py-1 rounded-full w-fit gap-2">
                        Eksplorasi <span>↗</span>
                    </span>
                </div>
            </div>
        </section>

        <!-- Trust / Stats Bar Section (Live dari Database via API) -->
<section class="bg-[#FAF6F1] border border-[#B77B86]/40 rounded-3xl px-8 py-9 mb-12">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-0 lg:divide-x divide-[#B77B86]/35">

        <!-- Stat 1: Barang Terkurasi -->
        <div class="flex items-center gap-4 lg:px-8 lg:first:pl-4">
            <div class="w-14 h-14 rounded-2xl bg-[#B77B86]/25 text-[#65112B] flex items-center justify-center shrink-0">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
            </div>
            <div>
                <div id="statTotalProducts" class="text-2xl sm:text-3xl font-extrabold text-[#330D17] leading-tight">25+</div>
                <div class="text-xs sm:text-sm text-[#7E6C6A] font-medium mt-0.5">Barang terkurasi</div>
            </div>
        </div>

        <!-- 2. Jumlah Transaksi -->
        <div class="flex items-center gap-4 lg:px-8">
            <div class="w-14 h-14 rounded-2xl bg-[#65112B]/10 text-[#65112B] flex items-center justify-center shrink-0">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                </svg>
            </div>
            <div>
                <div id="statTotalTransactions" class="text-2xl sm:text-3xl font-extrabold text-[#330D17] leading-tight">0</div>
                <div class="text-xs sm:text-sm text-[#7E6C6A] font-medium mt-0.5">Transaksi berhasil</div>
            </div>
        </div>

        <!-- 3. Rata-rata Kondisi Fisik -->
        <div class="flex items-center gap-4 lg:px-8">
            <div class="w-14 h-14 rounded-2xl bg-[#B77B86]/25 text-[#65112B] flex items-center justify-center shrink-0">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <div id="statAvgCondition" class="text-2xl sm:text-3xl font-extrabold text-[#330D17] leading-tight">0%</div>
                <div class="text-xs sm:text-sm text-[#7E6C6A] font-medium mt-0.5">Rata-rata kondisi fisik</div>
            </div>
        </div>

        <!-- 4. Jumlah Penjual (Punya Toko) -->
        <div class="flex items-center gap-4 lg:px-8 lg:last:pr-4">
            <div class="w-14 h-14 rounded-2xl bg-[#65112B]/10 text-[#65112B] flex items-center justify-center shrink-0">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                </svg>
            </div>
            <div>
                <div id="statTotalSellers" class="text-2xl sm:text-3xl font-extrabold text-[#330D17] leading-tight">0</div>
                <div class="text-xs sm:text-sm text-[#7E6C6A] font-medium mt-0.5">Penjual punya toko</div>
            </div>
        </div>

    </div>
</section>

     <!-- Pembungkus Katalog agar ada white space lega di kiri & kanan -->
<section class="max-w-8x1 mx-auto px-4 sm:px-6 mb-12">

    <!-- Catalog Header & Sort Bar -->
    <div id="katalog-terbaru" class="flex flex-wrap items-end justify-between gap-4 mb-5 scroll-mt-24">
        <div>
            <div class="flex items-center gap-2.5">
                <h2 class="font-serif-title text-xl sm:text-2xl font-bold text-[#330D17]">Katalog Preloved Terbaru</h2>
                <button id="resetCatBtn" onclick="filterCategory('Semua')" class="hidden text-xs bg-[#B77B86]/25 hover:bg-[#B77B86]/40 text-[#65112B] px-2.5 py-0.5 rounded-full font-semibold transition">
                    Reset Filter ✕
                </button>
            </div>
            <p id="catalogSubtitle" class="text-xs text-[#7E6C6A] mt-1">
                Memuat data dari REST API /api/products...
            </p>
        </div>

        <div class="flex items-center gap-2">
            <select id="sortSelect" onchange="applyFilters()" class="bg-[#FAF6F1] border border-[#B77B86]/45 rounded-xl px-3.5 py-2 text-xs font-medium text-[#330D17] focus:outline-none focus:border-[#65112B]">
                <option value="newest">Urutkan: Paling Terbaru</option>
                <option value="price_asc">Harga: Terendah</option>
                <option value="price_desc">Harga: Tertinggi</option>
            </select>
        </div>
    </div>

    <!-- Product Grid (Tetap 4x3 tapi lebih kecil & rapi di tengah) -->
    <div id="productGrid" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4"></div>

</section>

    </main>

    <!-- FOOTER: Wavy Top Border (Ringkas & Full Width) -->
<footer class="relative mt-12 w-full">

    <!-- Shape Gelombang Tipis -->
    <div class="w-full overflow-hidden leading-none -mb-px">
        <svg class="relative block w-full h-7 sm:h-10" viewBox="0 0 1440 120" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0,64 C80,100 160,20 240,56 C320,92 400,28 480,60 C560,92 640,24 720,58 C800,92 880,26 960,60 C1040,94 1120,24 1200,58 C1280,92 1360,30 1440,64 L1440,120 L0,120 Z" fill="#330D17"></path>
        </svg>
    </div>

    <!-- Body Footer (Full Width) -->
    <div class="bg-[#330D17] text-[#F4EDE5] pt-6 pb-6 px-6 sm:px-10 lg:px-14 w-full">

        <!-- Bagian Atas: Heading Center "OWN YOUR STYLE" -->
        <div class="text-center pb-7 mb-7 border-b border-[#B77B86]/25">
            <h2 class="font-serif-title text-2xl sm:text-4xl font-normal tracking-[0.20em] text-[#FAF6F1] uppercase mb-2">
                ✦ OWN YOUR STYLE ✦
            </h2>
            <p class="text-xs sm:text-sm text-[#F4EDE5]/80 max-w-2xl mx-auto">
                Temukan barang pilihan berkualitas dengan harga yang lebih hemat, langsung dari sesama pengguna di <strong class="text-[#FAF6F1]">re:loved</strong>.
            </p>
        </div>

        <!-- Bagian Tengah: Full Width 3 Kolom (Tanpa garis di bawahnya) -->
        <div class="grid grid-cols-1 md:grid-cols-12 gap-6 pb-6 items-start">

            <!-- Kolom Kiri: Brand & Deskripsi -->
            <div class="md:col-span-6 space-y-3">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-[#FAF6F1] text-[#330D17] flex items-center justify-center font-serif-title font-extrabold text-xs">
                        r:
                    </div>
                    <span class="font-bold text-lg tracking-tight text-[#FAF6F1]">re:loved</span>
                </div>

                <p class="text-xs sm:text-sm text-[#F4EDE5]/80 leading-relaxed max-w-lg">
                    Platform marketplace preloved lintas kategori dengan standar penilaian kondisi yang jujur, fitur nego langsung, serta proteksi rekening bersama re:loved SafePay.
                </p>
            </div>

            <!-- Kolom Tengah: KATEGORI -->
            <div class="md:col-span-3 md:pl-8">
                <h4 class="text-[11px] font-bold uppercase tracking-widest text-[#FAF6F1] mb-3">Kategori</h4>
               <ul class="space-y-2 text-xs text-[#F4EDE5]/80">
    <li><button type="button" onclick="filterDariFooter('Fashion')" class="hover:text-[#B77B86] transition">Fashion</button></li>
    <li><button type="button" onclick="filterDariFooter('Elektronik')" class="hover:text-[#B77B86] transition">Elektronik</button></li>
    <li><button type="button" onclick="filterDariFooter('Furnitur')" class="hover:text-[#B77B86] transition">Furnitur</button></li>
    <li><button type="button" onclick="filterDariFooter('Buku & ATK')" class="hover:text-[#B77B86] transition">Buku & ATK</button></li>
    <li><button type="button" onclick="filterDariFooter('Skincare & Make-up')" class="hover:text-[#B77B86] transition">Skincare & Make-up</button></li>
</ul>
            </div>

            <!-- Kolom Kanan: FITUR UTAMA -->
            <div class="md:col-span-3 md:text-right">
                <h4 class="text-[11px] font-bold uppercase tracking-widest text-[#FAF6F1] mb-3">Fitur Utama</h4>
                <ul class="space-y-2 text-xs text-[#F4EDE5]/80">
                    <li><button onclick="openSellModal()" class="hover:text-[#B77B86] transition">Buka Toko Saya</button></li>
                    <li><button onclick="document.getElementById('katalog-terbaru').scrollIntoView({behavior:'smooth'})" class="hover:text-[#B77B86] transition">Daftar Favorit (Love)</button></li>
                    <li><button onclick="openCartModal()" class="hover:text-[#B77B86] transition">Keranjang & Checkout Rekber</button></li>
                </ul>
            </div>

        </div>

        <!-- Bagian Bawah: Copyright -->
        <div class="pt-4 border-t border-[#B77B86]/25 flex flex-col sm:flex-row items-center justify-center gap-2 text-[11px] text-[#F4EDE5]/65">
            <p>© 2026 re:loved Indonesia. Prototipe UI/UX Marketplace Preloved.</p>
        </div>

    </div>

</footer>

    <!-- Menyisipkan Pop-Up Login & Register dari resources/views/login.blade.php -->
    @include('login')


    <!-- Modal Keranjang -->
    <div id="cartModal" onclick="if(event.target === this) closeCartModal()" class="fixed inset-0 bg-[#330D17]/60 hidden items-center justify-center z-50 p-4 backdrop-blur-[2px]">
        <div class="bg-[#FAF6F1] rounded-2xl max-w-md w-full p-6 border border-[#B77B86]/45 shadow-xl">
            <div class="flex justify-between items-center border-b border-[#B77B86]/30 pb-3 mb-4">
                <h3 class="font-bold text-base text-[#330D17]">Keranjang Belanja</h3>
                <button onclick="closeCartModal()" class="text-[#7E6C6A] hover:text-[#330D17] font-bold">✕</button>
            </div>
            <div id="cartList" class="space-y-2.5 max-h-64 overflow-y-auto text-xs"></div>
            <div class="border-t border-[#B77B86]/30 pt-3 mt-4 flex justify-between items-center">
                <div>
                    <span class="text-[11px] text-[#7E6C6A] block">Total Estimasi</span>
                    <span id="cartTotal" class="font-bold text-sm text-brand">Rp 0</span>
                </div>
                <button onclick="checkoutDemo()" class="bg-brand-primary hover:bg-brand-dark text-[#FAF6F1] px-4 py-2 rounded-lg text-xs font-semibold transition">
                    Checkout SafePay
                </button>
            </div>
        </div>
    </div>

    <!-- Modal Wishlist -->
    <div id="wishlistModal" onclick="if(event.target === this) closeWishlistModal()" class="fixed inset-0 bg-[#330D17]/65 hidden items-center justify-center z-50 p-4 backdrop-blur-[2px]">
        <section role="dialog" aria-modal="true" aria-labelledby="wishlistTitle" class="bg-[#FAF6F1] rounded-3xl max-w-4xl w-full max-h-[90vh] overflow-hidden border border-[#B77B86]/45 shadow-2xl flex flex-col">
            <header class="px-5 sm:px-7 py-5 border-b border-[#B77B86]/30 flex items-start justify-between gap-4 bg-white/60">
                <div>
                    <p class="text-[10px] uppercase tracking-[0.2em] font-bold text-[#7E6C6A]">Koleksi pilihanmu</p>
                    <h2 id="wishlistTitle" class="font-serif-title text-2xl font-bold text-[#330D17] mt-1">Barang Disukai <span id="wishlistModalCount" class="text-base font-semibold text-[#7E6C6A]"></span></h2>
                    <p class="text-xs text-[#7E6C6A] mt-1">Simpan barang yang menarik dan temukan kembali kapan saja.</p>
                </div>
                <button onclick="closeWishlistModal()" aria-label="Tutup wishlist" class="w-9 h-9 rounded-full border border-[#B77B86]/40 bg-white text-[#7E6C6A] hover:text-[#330D17] hover:bg-[#F4EDE5] transition">✕</button>
            </header>
            <div id="wishlistList" class="p-5 sm:p-7 overflow-y-auto flex-1"></div>
        </section>
    </div>

    <!-- Modal Detail Produk (Muncul saat kartu produk diklik) -->
    <div id="productDetailModal" onclick="if(event.target === this) closeProductDetail()" class="fixed inset-0 bg-[#330D17]/65 hidden items-center justify-center z-50 p-4 backdrop-blur-[2px]">
        <div class="bg-[#FAF6F1] rounded-3xl max-w-2xl w-full overflow-hidden border border-[#B77B86]/45 shadow-2xl grid grid-cols-1 md:grid-cols-2">
            <!-- Gambar -->
            <div class="relative bg-[#F4EDE5] aspect-square md:aspect-auto min-h-[260px]">
                <img id="detailImg" src="" alt="" class="w-full h-full object-cover">
                <span id="detailGrade" class="absolute top-3.5 left-3.5 bg-[#FAF6F1] text-[#330D17] border border-[#B77B86]/50 text-[10px] font-bold px-3 py-1 rounded-full">
                    Grade A+
                </span>
            </div>

            <!-- Info & Aksi -->
            <div class="p-6 flex flex-col justify-between">
                <div>
                    <div class="flex justify-between items-start gap-2 mb-3">
                        <span id="detailMeta" class="text-[10px] font-bold tracking-wider uppercase text-[#7E6C6A]">
                            KATEGORI • KOTA
                        </span>
                        <button onclick="closeProductDetail()" class="text-[#7E6C6A] hover:text-[#330D17] font-bold text-sm leading-none p-1">✕</button>
                    </div>

                    <h3 id="detailTitle" class="font-serif-title text-xl font-bold text-[#330D17] leading-snug mb-3">
                        Nama Produk
                    </h3>

                    <div class="mb-4 pb-4 border-b border-[#B77B86]/25">
                        <span class="text-[10px] uppercase tracking-wider text-[#7E6C6A] font-semibold block mb-0.5">Harga Net</span>
                        <span id="detailPrice" class="text-2xl font-extrabold text-[#65112B]">Rp 0</span>
                    </div>

                    <div class="flex items-center gap-2.5 bg-[#F4EDE5] border border-[#B77B86]/35 rounded-xl p-3 mb-4">
                        <div id="detailSellerInitial" class="w-8 h-8 rounded-full bg-[#65112B] text-[#FAF6F1] text-xs font-bold flex items-center justify-center shrink-0">
                            S
                        </div>
                        <div class="min-w-0">
                            <span class="text-[10px] text-[#7E6C6A] block">Penjual</span>
                            <span id="detailSellerName" class="text-xs font-bold text-[#330D17] truncate block">Nama Toko</span>
                        </div>
                    </div>

                    <p id="detailDesc" class="text-xs text-[#7E6C6A] leading-relaxed mb-5">
                        Barang preloved pilihan dengan kondisi siap pakai. Stok hanya 1 unit per item.
                    </p>
                </div>

                <div class="flex items-center gap-2.5 pt-2">
                    <button id="detailWishBtn" onclick="" class="w-11 h-11 rounded-xl border border-[#B77B86]/50 bg-white hover:bg-[#F4EDE5] text-[#65112B] flex items-center justify-center text-base transition shrink-0" title="Simpan ke Wishlist">
                        ♡
                    </button>
                    <button id="detailAddCartBtn" onclick="" class="flex-1 bg-[#65112B] hover:bg-[#330D17] text-[#FAF6F1] text-xs font-bold py-3 px-4 rounded-xl transition">
                        + Tambah ke Keranjang
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const API_URL = '/api/products';
        let allProducts = [];
        let selectedCategory = 'Semua';
        let cartItems = [];
        let wishIds = new Set((JSON.parse(localStorage.getItem('reloved_wishlist') || '[]') || []).map(Number));
        let currentUser = JSON.parse(localStorage.getItem('reloved_user') || 'null');

        const demoFallback = [
            { id: 101, title: 'Kamera Mirrorless X-T20 Silver Kit 16-50mm', category: 'Elektronik', condition_grade: 'Grade A+ (98%)', price: 5450000, retail_price: 9800000, city: 'BANDUNG', status: 'available', seller: { shop_name: 'Lensa & Ruang' }, image_path: 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=600&q=80' },
            { id: 102, title: 'Kursi Aksen Rotan & Kayu Jati Mid-Century', category: 'Furnitur', condition_grade: 'Grade A+ (98%)', price: 890000, retail_price: 2150000, city: 'YOGYAKARTA', status: 'available', seller: { shop_name: 'Omah Kayu' }, image_path: 'https://images.unsplash.com/photo-1592078615290-033ee584e267?auto=format&fit=crop&w=600&q=80' },
            { id: 103, title: 'Jaket Kulit Oversized Espresso Brown', category: 'Fashion', condition_grade: 'Grade A+ (95%)', price: 680000, retail_price: 2499000, city: 'JAKARTA', status: 'available', seller: { shop_name: 'Atelier JKT' }, image_path: 'https://images.unsplash.com/photo-1551028719-00167b16eac5?auto=format&fit=crop&w=600&q=80' },
            { id: 104, title: 'Turntable Vinyl Player Retro + 2 Piringan Hitam', category: 'Elektronik', condition_grade: 'Grade A (92%)', price: 1650000, retail_price: 3200000, city: 'JAKARTA', status: 'available', seller: { shop_name: 'Piringan Senja' }, image_path: 'https://images.unsplash.com/photo-1603048588665-791ca8aea617?auto=format&fit=crop&w=600&q=80' },
            { id: 105, title: 'Tas Bahu Kulit Motif Klasik Vintage', category: 'Fashion', condition_grade: 'Grade A+ (98%)', price: 1250000, retail_price: 3100000, city: 'JAKARTA', status: 'available', seller: { shop_name: 'Curated Vault' }, image_path: 'https://images.unsplash.com/photo-1584917865442-de89df76afd3?auto=format&fit=crop&w=600&q=80' },
            { id: 106, title: 'Mechanical Keyboard Custom Keycaps 75%', category: 'Elektronik', condition_grade: 'Grade A+ (97%)', price: 950000, retail_price: 1850000, city: 'SURABAYA', status: 'available', seller: { shop_name: 'Tactile Lab' }, image_path: 'https://images.unsplash.com/photo-1595225476474-87563907a212?auto=format&fit=crop&w=600&q=80' },
            { id: 107, title: 'Lampu Meja Arsitek Minimalis Matte Black', category: 'Furnitur', condition_grade: 'Grade A+ (96%)', price: 320000, retail_price: 750000, city: 'BANDUNG', status: 'available', seller: { shop_name: 'Ruang Hangat' }, image_path: 'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?auto=format&fit=crop&w=600&q=80' },
            { id: 108, title: 'Buku Seni, Desain & Arsitektur Edisi Kolektor', category: 'Buku & ATK', condition_grade: 'Grade A+ (98%)', price: 240000, retail_price: 620000, city: 'YOGYAKARTA', status: 'available', seller: { shop_name: 'Pustaka Seken' }, image_path: 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?auto=format&fit=crop&w=600&q=80' }
        ];

       function renderAuthNav() {
    const area = document.getElementById('navAuthArea');
    if (currentUser) {
        area.innerHTML = `
            <div class="flex items-center gap-2">
                <a href="/profile" class="bg-[#B77B86]/25 hover:bg-[#B77B86]/40 text-[#330D17] border border-[#B77B86]/45 text-xs font-bold px-3 py-1.5 rounded-lg">
                    👤 ${currentUser.name}
                </a>
                <button onclick="logoutUser()" class="text-[11px] text-[#7E6C6A] hover:text-[#65112B] font-semibold px-2 py-1">
                    Keluar
                </button>
            </div>
        `;
    } else {
        area.innerHTML = `
            <button onclick="openAuthModal('login')" class="bg-brand-primary hover:bg-brand-dark text-[#FAF6F1] rounded-lg px-3.5 py-1.5 text-xs font-semibold flex items-center gap-1.5 transition">
                <span>👤</span> Masuk
            </button>
        `;
    }
}

        function openAuthModal(mode = 'login') {
            switchAuthTab(mode);
            document.getElementById('authModal').classList.replace('hidden', 'flex');
        }

        function closeAuthModal() {
            document.getElementById('authModal').classList.replace('flex', 'hidden');
        }

        function switchAuthTab(mode) {
            const loginForm = document.getElementById('loginForm');
            const registerForm = document.getElementById('registerForm');
            const tabLogin = document.getElementById('tabLogin');
            const tabRegister = document.getElementById('tabRegister');
            const title = document.getElementById('authTitle');
            const subtitle = document.getElementById('authSubtitle');
            document.getElementById('authAlert').classList.add('hidden');

            if (mode === 'login') {
                loginForm.classList.remove('hidden');
                registerForm.classList.add('hidden');
                tabLogin.className = 'py-2 rounded-lg bg-brand-primary text-[#FAF6F1] transition';
                tabRegister.className = 'py-2 rounded-lg text-[#65112B] hover:bg-[#B77B86]/20 transition';
                title.textContent = 'Selamat Datang Kembali';
                subtitle.textContent = 'Masuk untuk membuka Toko Saya, mengirim nego harga, atau checkout keranjang.';
            } else {
                loginForm.classList.add('hidden');
                registerForm.classList.remove('hidden');
                tabRegister.className = 'py-2 rounded-lg bg-brand-primary text-[#FAF6F1] transition';
                tabLogin.className = 'py-2 rounded-lg text-[#65112B] hover:bg-[#B77B86]/20 transition';
                title.textContent = 'Gabung ke re:loved';
                subtitle.textContent = 'Daftar sekali untuk mulai menjual barang preloved atau berbelanja aman dengan SafePay.';
            }
        }

        function showAuthAlert(msg) {
            const box = document.getElementById('authAlert');
            box.textContent = msg;
            box.className = 'mb-4 p-3 rounded-xl text-xs font-medium bg-rose-50 text-[#65112B] border border-[#B77B86]/50';
            box.classList.remove('hidden');
        }

        function logoutUser() {
            localStorage.removeItem('reloved_user');
            localStorage.removeItem('reloved_token');
            currentUser = null;
            renderAuthNav();
        }

        document.getElementById('loginForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = document.getElementById('btnLoginSubmit');
            btn.textContent = 'Memproses...';
            btn.disabled = true;

            const email = document.getElementById('loginEmail').value;
            const password = document.getElementById('loginPassword').value;

            try {
                const res = await fetch('/api/login', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({ email, password })
                });
                const data = await res.json();
                if (!res.ok) throw new Error(data.message || 'Email atau kata sandi salah.');

                currentUser = data.user || { id: 1, name: email.split('@')[0], email };
                localStorage.setItem('reloved_user', JSON.stringify(currentUser));
                if (data.token) localStorage.setItem('reloved_token', data.token);
                renderAuthNav();
                closeAuthModal();
                e.target.reset();
            } catch (err) {
                showAuthAlert(err.message);
            } finally {
                btn.textContent = 'Masuk ke Akun';
                btn.disabled = false;
            }
        });

        document.getElementById('registerForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = document.getElementById('btnRegSubmit');
            btn.textContent = 'Mendaftarkan...';
            btn.disabled = true;

            const payload = {
                name: document.getElementById('regName').value,
                shop_name: document.getElementById('regShop').value || null,
                email: document.getElementById('regEmail').value,
                password: document.getElementById('regPassword').value,
                password_confirmation: document.getElementById('regPassword').value
            };

            try {
                const res = await fetch('/api/register', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify(payload)
                });
                const data = await res.json();
                if (!res.ok) throw new Error(data.message || 'Gagal mendaftar. Periksa data atau endpoint /api/register.');

                currentUser = data.user || { id: 1, name: payload.name, email: payload.email };
                localStorage.setItem('reloved_user', JSON.stringify(currentUser));
                if (data.token) localStorage.setItem('reloved_token', data.token);
                renderAuthNav();
                closeAuthModal();
                e.target.reset();
            } catch (err) {
                showAuthAlert(err.message);
            } finally {
                btn.textContent = 'Buat Akun Sekarang';
                btn.disabled = false;
            }
        });

        function formatRupiah(num) {
            return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
        }

        async function loadProducts() {
            try {
                const res = await fetch(API_URL, { headers: { 'Accept': 'application/json' } });
                const json = await res.json();
                const items = Array.isArray(json) ? json : (json.data || []);
                allProducts = items.length > 0 ? items : demoFallback;
            } catch (err) {
                allProducts = demoFallback;
            }
            applyFilters();
            if (document.getElementById('wishlistModal').classList.contains('flex')) renderWishlist();
        }

        function filterCategory(cat) {
            selectedCategory = cat;
            document.querySelectorAll('.category-card').forEach(el => el.classList.remove('active-cat'));
            const activeEl = document.getElementById('cat-' + cat);
            if (activeEl) activeEl.classList.add('active-cat');

            const resetBtn = document.getElementById('resetCatBtn');
            if (cat === 'Semua') resetBtn.classList.add('hidden');
            else resetBtn.classList.remove('hidden');

            applyFilters();
        }

        function applyFilters() {
            const keyword = document.getElementById('searchInput').value.toLowerCase();
            const sortBy = document.getElementById('sortSelect').value;

            let filtered = allProducts.filter(item => {
                const matchCat = selectedCategory === 'Semua' || (item.category && item.category.toLowerCase() === selectedCategory.toLowerCase());
                const matchKey = !keyword || (item.title && item.title.toLowerCase().includes(keyword)) || (item.city && item.city.toLowerCase().includes(keyword));
                return matchCat && matchKey;
            });

            if (sortBy === 'price_asc') {
                filtered.sort((a, b) => Number(a.price) - Number(b.price));
            } else if (sortBy === 'price_desc') {
                filtered.sort((a, b) => Number(b.price) - Number(a.price));
            } else {
                filtered.sort((a, b) => {
                    const dateA = a.created_at ? new Date(a.created_at).getTime() : 0;
                    const dateB = b.created_at ? new Date(b.created_at).getTime() : 0;
                    if (dateA !== dateB) return dateB - dateA;
                    return Number(b.id) - Number(a.id);
                });
            }

            // Batasi tepat 12 produk terbaru (layout 4x3)
            renderProducts(filtered.slice(0, 12), filtered.length);
        }

        function renderProducts(products, totalAvailable = products.length) {
            const grid = document.getElementById('productGrid');
            const subtitle = document.getElementById('catalogSubtitle');
            subtitle.textContent = `Menampilkan ${products.length} dari ${totalAvailable} barang terbaru • Klik produk untuk melihat detail & tambah ke keranjang`;

            if (products.length === 0) {
                grid.innerHTML = `<div class="col-span-full text-center py-12 bg-[#FAF6F1] rounded-2xl border border-[#B77B86]/45 text-[#7E6C6A] text-sm">Belum ada barang di kategori ini. Klik "+ Toko Saya" untuk menambahkan barang pertama!</div>`;
                return;
            }

            grid.innerHTML = products.map(p => {
                const isWished = wishIds.has(p.id);
                const sellerName = (p.seller && (p.seller.shop_name || p.seller.name)) || 'Curated Seller';
                const imgSrc = p.image_path || 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=600&q=80';

                return `
                <article onclick="openProductDetail(${p.id})" class="group bg-[#FAF6F1] rounded-2xl border border-[#B77B86]/35 overflow-hidden hover:border-[#65112B] hover:-translate-y-0.5 transition cursor-pointer flex flex-col">
                    <div class="relative aspect-[4/3] bg-[#F4EDE5] overflow-hidden">
                        <img src="${imgSrc}" alt="${p.title}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        <span class="absolute top-2.5 left-2.5 bg-[#FAF6F1] text-[#330D17] border border-[#B77B86]/50 text-[10px] font-bold px-2.5 py-0.5 rounded-full">
                            ${p.condition_grade || 'Grade A+ (95%)'}
                        </span>
                        <button onclick="event.stopPropagation(); toggleWish(${p.id})" class="absolute top-2.5 right-2.5 w-8 h-8 rounded-full bg-white hover:bg-[#FAF6F1] border border-[#B77B86]/35 flex items-center justify-center text-sm transition ${isWished ? 'text-[#65112B]' : 'text-[#7E6C6A]'}">
                            ${isWished ? '♥' : '♡'}
                        </button>
                    </div>
                    <div class="p-4 flex-1 flex flex-col justify-between">
                        <div>
                            <div class="flex justify-between items-center text-[10px] font-semibold tracking-wider text-[#7E6C6A] uppercase mb-1.5">
                                <span>${p.category || 'PRELOVED'}</span>
                                <span>📍 ${p.city || 'INDONESIA'}</span>
                            </div>
                            <h3 class="font-bold text-sm text-[#330D17] group-hover:text-[#65112B] line-clamp-1 mb-2 transition" title="${p.title}">${p.title}</h3>
                        </div>
                        <div class="pt-3 border-t border-[#B77B86]/25 flex items-center justify-between gap-2">
                            <div>
                                <span class="text-[9px] uppercase tracking-wider text-[#7E6C6A] font-semibold block leading-none mb-0.5">Harga Net</span>
                                <span class="font-extrabold text-sm text-[#65112B]">${formatRupiah(p.price)}</span>
                            </div>
                            <span class="text-[11px] text-[#7E6C6A] truncate flex items-center gap-1.5 max-w-[48%]">
                                <span class="w-5 h-5 rounded-full bg-[#B77B86]/30 inline-flex items-center justify-center text-[10px] font-bold text-[#330D17] shrink-0">${sellerName.charAt(0)}</span>
                                <span class="truncate">${sellerName}</span>
                            </span>
                        </div>
                    </div>
                </article>`;
            }).join('');
        }

        function openProductDetail(id) {
            const p = allProducts.find(item => item.id === id);
            if (!p) return;

            const sellerName = (p.seller && (p.seller.shop_name || p.seller.name)) || 'Curated Seller';
            const imgSrc = p.image_path || 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=600&q=80';
            const isWished = wishIds.has(p.id);

            document.getElementById('detailImg').src = imgSrc;
            document.getElementById('detailImg').alt = p.title;
            document.getElementById('detailGrade').textContent = p.condition_grade || 'Grade A+ (95%)';
            document.getElementById('detailMeta').textContent = `${p.category || 'PRELOVED'} • 📍 ${p.city || 'INDONESIA'}`;
            document.getElementById('detailTitle').textContent = p.title;
            document.getElementById('detailPrice').textContent = formatRupiah(p.price);
            document.getElementById('detailSellerInitial').textContent = sellerName.charAt(0).toUpperCase();
            document.getElementById('detailSellerName').textContent = sellerName;
            document.getElementById('detailDesc').textContent = p.description || 'Barang preloved pilihan dengan kondisi siap pakai. Harga net sudah lebih hemat dibanding beli baru (stok 1 unit).';

            const wishBtn = document.getElementById('detailWishBtn');
            wishBtn.textContent = isWished ? '♥' : '♡';
            wishBtn.onclick = () => {
                toggleWish(p.id);
                wishBtn.textContent = wishIds.has(p.id) ? '♥' : '♡';
            };

            const cartBtn = document.getElementById('detailAddCartBtn');
            cartBtn.onclick = () => {
                closeProductDetail();
                addToCart(p.id);
            };

            document.getElementById('productDetailModal').classList.replace('hidden', 'flex');
        }

        function renderWishlist() {
            const list = document.getElementById('wishlistList');
            const items = allProducts.filter(item => wishIds.has(Number(item.id)));
            document.getElementById('wishlistModalCount').textContent = `(${items.length})`;
            if (!items.length) {
                list.innerHTML = `<div class="min-h-64 flex flex-col items-center justify-center text-center px-5">
                    <div class="w-16 h-16 rounded-2xl bg-[#B77B86]/15 text-[#65112B] flex items-center justify-center text-3xl mb-4">♡</div>
                    <h3 class="font-serif-title text-xl font-bold text-[#330D17]">Belum ada barang disukai</h3>
                    <p class="text-sm text-[#7E6C6A] mt-2 max-w-sm">Tekan ikon hati pada barang yang kamu suka. Pilihanmu akan terkumpul di sini.</p>
                    <button onclick="closeWishlistModal(); document.getElementById('katalog-terbaru').scrollIntoView({behavior:'smooth'})" class="mt-5 bg-[#65112B] hover:bg-[#330D17] text-[#FAF6F1] px-5 py-2.5 rounded-xl text-xs font-bold transition">Jelajahi katalog</button>
                </div>`;
                return;
            }
            list.innerHTML = `<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">${items.map(item => {
                const sellerName = (item.seller && (item.seller.shop_name || item.seller.name)) || 'Curated Seller';
                const image = item.image_path || item.image_url || 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=600&q=80';
                const title = item.title || item.name || 'Barang preloved';
                return `<article class="group bg-white border border-[#B77B86]/30 rounded-2xl overflow-hidden flex min-h-36 shadow-sm hover:shadow-md transition">
                    <button onclick="closeWishlistModal(); openProductDetail(${Number(item.id)})" class="w-32 sm:w-40 shrink-0 bg-[#F4EDE5] overflow-hidden" aria-label="Lihat detail ${title}">
                        <img src="${image}" alt="${title}" class="w-full h-full min-h-36 object-cover group-hover:scale-105 transition duration-300">
                    </button>
                    <div class="p-4 flex flex-col justify-between min-w-0 flex-1">
                        <div>
                            <div class="flex justify-between items-start gap-2"><span class="text-[9px] font-bold tracking-wider text-[#7E6C6A] uppercase">${item.category || 'PRELOVED'}</span><button onclick="toggleWish(${Number(item.id)}); renderWishlist()" class="text-[#65112B] hover:text-[#330D17] text-xs font-semibold" aria-label="Hapus ${title} dari wishlist">Hapus ♥</button></div>
                            <button onclick="closeWishlistModal(); openProductDetail(${Number(item.id)})" class="block text-left font-bold text-sm text-[#330D17] hover:text-[#65112B] mt-1 line-clamp-2">${title}</button>
                            <p class="text-[11px] text-[#7E6C6A] mt-1 truncate">${sellerName}${item.city ? ` · ${item.city}` : ''}</p>
                        </div>
                        <div class="flex items-end justify-between gap-2 mt-3"><span class="font-extrabold text-sm text-[#65112B]">${formatRupiah(item.price)}</span><button onclick="closeWishlistModal(); addToCart(${Number(item.id)})" class="bg-[#65112B] hover:bg-[#330D17] text-white text-[10px] font-bold px-3 py-2 rounded-lg transition">Tambah ke keranjang</button></div>
                    </div>
                </article>`;
            }).join('')}</div>`;
        }

        function openWishlistModal() {
            renderWishlist();
            document.getElementById('wishlistModal').classList.replace('hidden', 'flex');
        }

        function closeWishlistModal() {
            document.getElementById('wishlistModal').classList.replace('flex', 'hidden');
        }

        function closeProductDetail() {
            document.getElementById('productDetailModal').classList.replace('flex', 'hidden');
        }

        function toggleWish(id) {
            id = Number(id);
            if (wishIds.has(id)) wishIds.delete(id);
            else wishIds.add(id);
            localStorage.setItem('reloved_wishlist', JSON.stringify([...wishIds]));
            document.getElementById('wishCount').textContent = wishIds.size;
            applyFilters();
        }

        function addToCart(id) {
            const item = allProducts.find(p => p.id === id);
            if (!item) return;
            if (!cartItems.some(c => c.id === id)) {
                cartItems.push(item);
                document.getElementById('cartCount').textContent = cartItems.length;
            }
            openCartModal();
        }

        function openCartModal() {
            const list = document.getElementById('cartList');
            const totalEl = document.getElementById('cartTotal');
            if (cartItems.length === 0) {
                list.innerHTML = '<p class="text-[#7E6C6A] text-center py-4">Keranjang masih kosong.</p>';
                totalEl.textContent = 'Rp 0';
            } else {
                list.innerHTML = cartItems.map(item => `
                    <div class="flex justify-between items-center bg-[#F4EDE5] p-2.5 rounded-lg border border-[#B77B86]/35">
                        <span class="font-medium text-[#330D17] truncate pr-2">${item.title}</span>
                        <span class="font-bold text-brand shrink-0">${formatRupiah(item.price)}</span>
                    </div>
                `).join('');
                const total = cartItems.reduce((sum, i) => sum + Number(i.price), 0);
                totalEl.textContent = formatRupiah(total);
            }
            document.getElementById('cartModal').classList.replace('hidden', 'flex');
        }

        function closeCartModal() {
            document.getElementById('cartModal').classList.replace('flex', 'hidden');
        }

        function checkoutDemo() {
            if (cartItems.length === 0) return;
            if (!currentUser) {
                closeCartModal();
                openAuthModal('login');
                return;
            }
            alert('Pesanan SafePay dibuat atas nama ' + currentUser.name + '! Data siap dikirim ke endpoint POST /api/orders.');
            cartItems = [];
            document.getElementById('cartCount').textContent = '0';
            closeCartModal();
        }

        function openSellModal() {
            if (!currentUser) {
                openAuthModal('login');
                return;
            }
            window.location.href = '/store';
        }

        async function loadStats() {
            try {
                const res = await fetch('/api/stats', { headers: { 'Accept': 'application/json' } });
                if (!res.ok) throw new Error('Gagal memuat statistik');
                const stats = await res.json();

                document.getElementById('statTotalProducts').textContent = stats.total_products ?? 0;
                document.getElementById('statTotalTransactions').textContent = stats.total_transactions ?? 0;
                document.getElementById('statAvgCondition').textContent = (stats.avg_condition ?? 0) + '%';
                document.getElementById('statTotalSellers').textContent = stats.total_sellers ?? 0;
            } catch (err) {
                console.error('Error loadStats:', err);
            }
        }

        document.getElementById('wishCount').textContent = wishIds.size;
        renderAuthNav();
        loadProducts();
        loadStats();

       function filterDariFooter(kategori) {
    // 1. Cari kartu kategori di atas yang teksnya mengandung nama kategori tersebut
    const semuaElemen = document.querySelectorAll('a, button, div[onclick]');
    for (const el of semuaElemen) {
        if (el.textContent.includes(kategori) && el.textContent.includes('Eksplorasi')) {
            el.click();
            break;
        }
    }

    // 2. Scroll halus ke bagian katalog produk
    const target = document.getElementById('katalog-terbaru');
    if (target) {
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
}
    </script>

    <script>
cartItems = JSON.parse(localStorage.getItem('reloved_cart') || '[]');
document.getElementById('cartCount').textContent = cartItems.length;

window.addToCart = id => {
    const item = allProducts.find(p => p.id === id);
    if (!item) return;
    if (!cartItems.some(c => c.id === id)) cartItems.push(item);
    localStorage.setItem('reloved_cart', JSON.stringify(cartItems));
    location.href = '/cart';
};
window.openCartModal = () => location.href = '/cart';
</script>
    @include('partials.filter')
</body>
</html>
