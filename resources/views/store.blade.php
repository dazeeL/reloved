<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Saya — re:loved</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #FFF9F4;
            color: #2A0B0D;
        }
        .font-serif-title { font-family: 'Playfair Display', Georgia, serif; }
        .bg-brand-primary { background-color: #59171b; }
        .bg-brand-dark { background-color: #421013; }
        .hover\:bg-brand-dark:hover { background-color: #421013; }
        .text-brand { color: #59171b; }
        .hero-activation-gradient {
            background: linear-gradient(115deg, #4b1215 0%, #59171b 42%, #b57b66 78%, #f5cdb0 100%);
        }
        .btn-publish-gradient {
            background: linear-gradient(90deg, #4b1215 0%, #6d2626 45%, #c99279 82%, #f4cbb0 100%);
            transition: opacity 0.2s ease, transform 0.1s ease;
        }
        .btn-publish-gradient:hover {
            opacity: 0.94;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col">

    <!-- Top Announcement Bar -->
    <div class="bg-brand-primary text-white text-[11px] py-1.5 px-6">
        <div class="w-full px-2 lg:px-6 flex justify-center items-center">
            <span class="flex items-center gap-1.5">
                Dashboard Penjual — Kelola Etalase & Penjualan Preloved Kamu
            </span>
        </div>
    </div>

    <!-- Main Navbar -->
    <header class="bg-white border-b border-stone-200 sticky top-0 z-30">
        <div class="w-full px-6 lg:px-10 py-3.5 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <a href="/" class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-lg bg-brand-primary text-[#fed7b8] font-extrabold flex items-center justify-center text-sm shadow-sm">
                        r:
                    </div>
                    <div class="leading-tight">
                        <div class="font-extrabold text-lg tracking-tight text-stone-900">re:loved</div>
                        <div class="text-[9px] tracking-widest text-stone-400 font-semibold uppercase">Curated Secondhand</div>
                    </div>
                </a>
                <span class="hidden sm:inline-block bg-[#fed7b8]/60 text-[#59171b] text-xs font-bold px-3 py-1 rounded-full">
                    Toko Saya
                </span>
            </div>

            <div class="flex items-center gap-2.5">
                <a href="/" class="border border-stone-300 hover:bg-stone-100 text-stone-700 rounded-lg px-3.5 py-1.5 text-xs font-semibold transition">
                    ← Kembali ke Katalog
                </a>
                <span id="sellerBadge" class="bg-[#fed7b8] text-[#59171b] text-xs font-bold px-3 py-1.5 rounded-lg">
                    👤 Memuat...
                </span>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="w-full max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex-1">

        <!-- Loading State -->
        <div id="loadingBox" class="bg-white border border-stone-200/80 rounded-3xl p-10 text-center text-sm text-stone-500 shadow-xs">
            Memeriksa status toko kamu...
        </div>

        <!-- ========================================================= -->
        <!-- STATE 1: FORM PENDAFTARAN / AKTIVASI TOKO SAYA            -->
        <!-- ========================================================= -->
        <div id="openShopSection" class="hidden max-w-2xl mx-auto w-full bg-white rounded-3xl overflow-hidden shadow-md border border-stone-200/80">
            <div class="hero-activation-gradient p-7 sm:p-9 text-white">
                <span class="inline-block bg-[#fed7b8] text-[#59171b] text-[11px] font-extrabold tracking-wider uppercase px-3.5 py-1 rounded-full mb-4">
                    AKTIVASI FITUR TOKO SAYA
                </span>
                <h1 class="font-serif-title text-2xl sm:text-3xl font-bold tracking-tight text-white">
                    Mulai Jual Barang Preloved-mu
                </h1>
                <p class="text-xs sm:text-sm text-stone-100/90 mt-2.5 leading-relaxed">
                    Buat etalase toko pribadimu dalam satu langkah.  </p>
            </div>

            <form id="openShopForm" class="p-7 sm:p-9 space-y-5 bg-white">
                <div>
                    <label for="shopName" class="block text-xs font-bold text-[#59171b] mb-2">
                        Nama Toko Preloved <span class="text-red-600">*</span>
                    </label>
                    <input type="text" id="shopName" required placeholder="Contoh: Ruang Kurasi Nadya"
                        class="w-full bg-stone-50/70 border border-stone-300 rounded-2xl px-4 py-3 text-sm text-stone-800 placeholder-stone-400 focus:outline-none focus:bg-white focus:border-[#59171b] transition">
                </div>

                <div>
                    <label for="shopCity" class="block text-xs font-bold text-[#59171b] mb-2">
                        Kota Pengiriman <span class="text-red-600">*</span>
                    </label>
                    <div class="relative">
                        <select id="shopCity" required
                            class="w-full appearance-none bg-stone-50/70 border border-stone-300 rounded-2xl px-4 py-3 text-sm text-[#59171b] font-medium focus:outline-none focus:bg-white focus:border-[#59171b] transition cursor-pointer">
                            <option value="Bandung" selected>Bandung</option>
                            <option value="Jakarta">Jakarta</option>
                            <option value="Yogyakarta">Yogyakarta</option>
                            <option value="Surabaya">Surabaya</option>
                            <option value="Surakarta">Surakarta</option>
                            <option value="Semarang">Semarang</option>
                            <option value="Malang">Malang</option>
                            <option value="Denpasar">Denpasar</option>
                        </select>
                        <span class="pointer-events-none absolute right-4 top-3.5 text-[#59171b] text-xs">▼</span>
                    </div>
                </div>

                <div>
                    <label for="shopDesc" class="block text-xs font-bold text-[#59171b] mb-2">
                        Deskripsi Singkat Toko <span class="text-red-600">*</span>
                    </label>
                    <textarea id="shopDesc" rows="3" required
                        placeholder="Contoh: Menjual barang rawatan pribadi (kamera, furnitur, baju & buku). Jujur kondisi dan fast response."
                        class="w-full bg-stone-50/70 border border-stone-300 rounded-2xl px-4 py-3 text-sm text-stone-800 placeholder-stone-400 focus:outline-none focus:bg-white focus:border-[#59171b] transition"></textarea>
                </div>

                <div class="pt-3 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <button type="submit" id="btnOpenShop"
                        class="inline-flex items-center justify-center gap-2 bg-brand-primary hover:bg-brand-dark text-[#fed7b8] font-bold px-6 py-3 rounded-full text-xs sm:text-sm shadow-sm transition cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 9l1.5-5h15L21 9M3 9h18M3 9v10a1 1 0 001 1h16a1 1 0 001-1V9M9 20v-6h6v6"/>
                        </svg>
                        <span>Aktifkan Toko Saya</span>
                    </button>
                </div>
                <p id="shopFormMessage" class="hidden rounded-xl px-4 py-3 text-xs font-semibold" role="status" aria-live="polite"></p>
            </form>
        </div>

        <!-- ========================================================= -->
        <!-- STATE 2: DASHBOARD PENJUAL AKTIF (SESUAI SCREENSHOT)      -->
        <!-- ========================================================= -->
        <div id="dashboardSection" class="hidden space-y-6">

            <!-- Kartu Profil Toko & 3 Stat Cards -->
            <div class="bg-white border border-stone-200/90 rounded-3xl p-6 sm:p-7 shadow-xs">
                <div class="flex flex-col sm:flex-row sm:items-center gap-4 pb-6">
                    <!-- Icon Toko Gradient -->
                    <div class="w-16 h-16 rounded-2xl hero-activation-gradient flex items-center justify-center text-[#fed7b8] shrink-0 shadow-sm">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 9l1.5-5h15L21 9M3 9h18M3 9v10a1 1 0 001 1h16a1 1 0 001-1V9M9 20v-6h6v6"/>
                        </svg>
                    </div>

                    <div class="flex-1">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <h1 id="displayShopName" class="text-xl sm:text-2xl font-extrabold text-[#59171b]">Ruang Kurasi Nadya</h1>
                            <span class="bg-[#fed7b8] text-[#59171b] text-[10px] font-extrabold uppercase tracking-wider px-3 py-1 rounded-full">
                                PENJUAL AKTIF
                            </span>
                        </div>
                        <p id="displayShopDesc" class="text-xs sm:text-sm text-stone-500 mt-1">
                            Menjual barang rawatan pribadi lintas kategori (elektronik, furnitur, jam tangan & buku).
                        </p>
                        <div class="flex items-center gap-2 text-xs font-semibold text-[#7a4b47] mt-2">
                            <span id="displayShopCity">📍 Bandung</span>
                            <span>•</span>
                            <span>Rating Toko: ★ 5.0</span>
                        </div>
                    </div>
                </div>

                <!-- 3 Stat Boxes -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="bg-[#FFF5ED] border border-[#fed7b8] rounded-2xl p-4 text-center">
                        <div class="text-[11px] font-bold uppercase tracking-wider text-[#7a4b47]">SALDO PENJUALAN</div>
                        <div id="statBalance" class="text-xl font-extrabold text-[#59171b] mt-1">Rp 0</div>
                    </div>
                    <div class="bg-[#FFF9F4] border border-stone-200 rounded-2xl p-4 text-center">
                        <div class="text-[11px] font-bold uppercase tracking-wider text-[#7a4b47]">ETALASE AKTIF</div>
                        <div id="statActiveItems" class="text-xl font-extrabold text-[#59171b] mt-1">0 Barang</div>
                    </div>
                    <div class="bg-[#FFF9F4] border border-stone-200 rounded-2xl p-4 text-center">
                        <div class="text-[11px] font-bold uppercase tracking-wider text-[#7a4b47]">NEGO MASUK</div>
                        <div id="statOffers" class="text-xl font-extrabold text-[#59171b] mt-1">2 Tawaran</div>
                    </div>
                </div>
            </div>

            <!-- 3 Tab Navigation Pills -->
            <div class="flex flex-wrap items-center gap-2.5">
                <button onclick="switchSellerTab('sell')" id="tabBtn-sell"
                    class="px-5 py-2.5 rounded-full text-xs font-bold bg-brand-primary text-white shadow-xs transition cursor-pointer">
                    + Jual Barang Baru
                </button>
                <button onclick="switchSellerTab('catalog')" id="tabBtn-catalog"
                    class="px-5 py-2.5 rounded-full text-xs font-bold bg-white border border-stone-300 text-[#59171b] hover:bg-[#fed7b8]/30 transition cursor-pointer">
                    Etalase Barang Saya (<span id="tabCatalogCount">0</span>)
                </button>
                <button onclick="switchSellerTab('offers')" id="tabBtn-offers"
                    class="px-5 py-2.5 rounded-full text-xs font-bold bg-white border border-stone-300 text-[#59171b] hover:bg-[#fed7b8]/30 transition cursor-pointer">
                    Tawaran Nego Pembeli (2)
                </button>
            </div>

            <!-- ===================================================== -->
            <!-- TAB 1: UNGGAH BARANG PRELOVED KE KATALOG              -->
            <!-- ===================================================== -->
            <div id="tabPanel-sell" class="bg-white border border-stone-200/90 rounded-3xl p-6 sm:p-8 shadow-xs">
                <h2 class="text-xl font-extrabold text-[#59171b]">Unggah Barang Preloved ke Katalog</h2>
                <p class="text-xs sm:text-sm text-stone-500 mt-1 mb-6">
                    Barang yang kamu unggah akan langsung muncul di halaman utama dan dapat dibeli atau ditawar oleh pengguna lain.
                </p>

                <form id="addProductForm" class="space-y-5">
                    <!-- Kotak Preview & Pilih Foto Barang -->
                    <div class="bg-[#FFF5ED]/70 border-2 border-dashed border-[#d8b4a0] rounded-2xl p-6 flex flex-col items-center text-center">
                        <div class="w-28 h-28 rounded-2xl overflow-hidden bg-white shadow-sm border border-stone-200 mb-4">
                            <img id="previewProductImage"
                                src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=600&q=80"
                                alt="Preview Barang" class="w-full h-full object-cover">
                        </div>

                        <p class="text-xs font-bold text-[#59171b] mb-3">
                            Pilih Foto Barang (Upload Lokal atau Preset):
                        </p>

                        <div class="flex flex-wrap items-center justify-center gap-3">
                            <label class="inline-flex items-center gap-2 bg-brand-primary hover:bg-brand-dark text-white text-xs font-bold px-4 py-2.5 rounded-xl cursor-pointer transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                </svg>
                                <span>Upload Foto</span>
                                <input type="file" id="localPhotoInput" accept="image/*" class="hidden" onchange="handleLocalPhoto(event)">
                            </label>

                            <div class="relative">
                                <select id="presetPhotoSelect" onchange="handlePresetPhoto()"
                                    class="appearance-none bg-white border border-stone-300 rounded-xl pl-3.5 pr-9 py-2.5 text-xs font-semibold text-[#59171b] focus:outline-none focus:border-[#59171b] cursor-pointer">
                                    <option value="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=600&q=80">Preset: Headphone Audio Studio</option>
                                    <option value="https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=600&q=80">Preset: Kamera Mirrorless Vintage</option>
                                    <option value="https://images.unsplash.com/photo-1551028719-00167b16eac5?auto=format&fit=crop&w=600&q=80">Preset: Jaket Kulit Classic</option>
                                    <option value="https://images.unsplash.com/photo-1592078615290-033ee584e267?auto=format&fit=crop&w=600&q=80">Preset: Kursi Aksen Kayu & Rotan</option>
                                    <option value="https://images.unsplash.com/photo-1544947950-fa07a98d237f?auto=format&fit=crop&w=600&q=80">Preset: Buku Koleksi Desain</option>
                                </select>
                                <span class="pointer-events-none absolute right-3 top-2.5 text-[#59171b] text-xs">▼</span>
                            </div>
                        </div>
                    </div>

                    <!-- Nama Barang -->
                    <div>
                        <label for="prodTitle" class="block text-xs font-bold text-[#59171b] mb-2">
                            Nama Barang <span class="text-red-600">*</span>
                        </label>
                        <input type="text" id="prodTitle" required placeholder="Contoh: Sony WH-1000XM4 Wireless Headphone"
                            class="w-full bg-stone-50/70 border border-stone-300 rounded-2xl px-4 py-3 text-sm text-stone-800 placeholder-stone-400 focus:outline-none focus:bg-white focus:border-[#59171b]">
                    </div>

                    <!-- Merek / Brand -->
                    <div>
                        <label for="prodBrand" class="block text-xs font-bold text-[#59171b] mb-2">
                            Merek / Brand <span class="text-red-600">*</span>
                        </label>
                        <input type="text" id="prodBrand" required placeholder="Contoh: Sony, IKEA, Zara, Fujifilm"
                            class="w-full bg-stone-50/70 border border-stone-300 rounded-2xl px-4 py-3 text-sm text-stone-800 placeholder-stone-400 focus:outline-none focus:bg-white focus:border-[#59171b]">
                    </div>

                    <!-- Kategori -->
                    <div>
                        <label for="prodCategory" class="block text-xs font-bold text-[#59171b] mb-2">
                            Kategori <span class="text-red-600">*</span>
                        </label>
                        <div class="relative">
                            <select id="prodCategory" required
                                class="w-full appearance-none bg-stone-50/70 border border-stone-300 rounded-2xl px-4 py-3 text-sm text-[#59171b] font-medium focus:outline-none focus:bg-white focus:border-[#59171b] cursor-pointer">
                                <option value="Elektronik">Elektronik & Kamera</option>
                                <option value="Fashion">Fashion</option>
                                <option value="Furnitur">Furnitur</option>
                                <option value="Buku & ATK">Buku & ATK</option>
                                <option value="Skincare & Make-up">Skincare & Make-up</option>
                            </select>
                            <span class="pointer-events-none absolute right-4 top-3.5 text-[#59171b] text-xs">▼</span>
                        </div>
                    </div>

                    <!-- Grade Kondisi -->
                    <div>
                        <label for="prodCondition" class="block text-xs font-bold text-[#59171b] mb-2">
                            Grade Kondisi <span class="text-red-600">*</span>
                        </label>
                        <div class="relative">
                            <select id="prodCondition" required
                                class="w-full appearance-none bg-stone-50/70 border border-stone-300 rounded-2xl px-4 py-3 text-sm text-[#59171b] font-medium focus:outline-none focus:bg-white focus:border-[#59171b] cursor-pointer">
                                <option value="Grade A+ (98% Like New)">Grade A+ (98% Like New)</option>
                                <option value="Grade A (92% Mulus)">Grade A (92% Mulus)</option>
                                <option value="Grade B+ (85% Terawat)">Grade B+ (85% Terawat)</option>
                            </select>
                            <span class="pointer-events-none absolute right-4 top-3.5 text-[#59171b] text-xs">▼</span>
                        </div>
                    </div>

                    <!-- Harga Beli Baru / Retail -->
                    <div>
                        <label for="prodRetailPrice" class="block text-xs font-bold text-[#59171b] mb-2">
                            Harga Beli Baru / Retail (Rp) <span class="text-red-600">*</span>
                        </label>
                        <input type="number" id="prodRetailPrice" required min="1000" value="3200000" oninput="calculatePriceSummary()"
                            class="w-full bg-stone-50/70 border border-stone-300 rounded-2xl px-4 py-3 text-sm text-[#59171b] font-medium focus:outline-none focus:bg-white focus:border-[#59171b]">
                    </div>

                    <!-- Harga Jual Preloved -->
                    <div>
                        <label for="prodPrice" class="block text-xs font-bold text-[#59171b] mb-2">
                            Harga Jual Preloved (Rp) <span class="text-red-600">*</span>
                        </label>
                        <input type="number" id="prodPrice" required min="1000" value="1750000" oninput="calculatePriceSummary()"
                            class="w-full bg-stone-50/70 border border-stone-300 rounded-2xl px-4 py-3 text-sm text-[#59171b] font-extrabold focus:outline-none focus:bg-white focus:border-[#59171b]">
                    </div>

                    <!-- Banner Ringkasan Potongan & Dana Bersih -->
                    <div class="bg-[#FFF5ED] border border-[#fed7b8] rounded-2xl px-5 py-3.5 flex flex-wrap items-center justify-between gap-2 text-xs">
                        <span class="text-[#7a4b47]">
                            Potongan harga untuk pembeli: <strong id="discountPercentText" class="text-[#59171b]">Hemat 45%</strong>
                        </span>
                        <span class="text-[#7a4b47]">
                            Dana bersih diterima penjual: <strong id="netIncomeText" class="text-base font-extrabold text-[#59171b]">Rp 1.750.000</strong>
                        </span>
                    </div>

                    <!-- Catatan Kejujuran Kondisi & Kelengkapan -->
                    <div>
                        <label for="prodDescription" class="block text-xs font-bold text-[#59171b] mb-2">
                            Catatan Kejujuran Kondisi & Kelengkapan <span class="text-red-600">*</span>
                        </label>
                        <textarea id="prodDescription" rows="3" required
                            placeholder="Pemakaian pribadi terawat, earpad mulus bersih, baterai awet, lengkap carrying case dan kabel charger."
                            class="w-full bg-stone-50/70 border border-stone-300 rounded-2xl px-4 py-3 text-sm text-stone-800 placeholder-stone-400 focus:outline-none focus:bg-white focus:border-[#59171b]"></textarea>
                    </div>

                    <!-- Tombol Submit Gradien -->
                    <button type="submit" id="btnAddProduct"
                        class="w-full btn-publish-gradient text-white font-extrabold py-3.5 rounded-2xl text-sm shadow-sm cursor-pointer">
                        Publikasikan Barang ke Katalog re:loved
                    </button>
                </form>
            </div>

            <!-- ===================================================== -->
            <!-- TAB 2: ETALASE BARANG SAYA                            -->
            <!-- ===================================================== -->
            <div id="tabPanel-catalog" class="hidden bg-white border border-stone-200/90 rounded-3xl p-6 sm:p-8 shadow-xs">
                <div class="flex items-center justify-between mb-5">
                    <div>
                        <h2 class="text-xl font-extrabold text-[#59171b]">Etalase Barang Saya</h2>
                        <p class="text-xs text-stone-500 mt-0.5">Daftar barang preloved yang aktif tayang di tokomu.</p>
                    </div>
                    <button onclick="switchSellerTab('sell')" class="bg-brand-primary text-[#fed7b8] text-xs font-bold px-4 py-2 rounded-xl cursor-pointer">
                        + Tambah Barang
                    </button>
                </div>

                <div id="shopProductsGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                    <!-- Diisi lewat JS -->
                </div>
            </div>

            <!-- ===================================================== -->
            <!-- TAB 3: TAWARAN NEGO PEMBELI (2)                       -->
            <!-- ===================================================== -->
            <div id="tabPanel-offers" class="hidden bg-white border border-stone-200/90 rounded-3xl p-6 sm:p-8 shadow-xs space-y-4">
                <div>
                    <h2 class="text-xl font-extrabold text-[#59171b]">Tawaran Nego Pembeli</h2>
                    <p class="text-xs text-stone-500 mt-0.5">Respons penawaran harga dari calon pembeli sebelum stok terjual.</p>
                </div>

                <div id="offersList" class="space-y-3">
                    <div class="border border-stone-200 rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-[#FFF9F4]">
                        <div>
                            <span class="text-[10px] font-bold bg-[#fed7b8] text-[#59171b] px-2.5 py-0.5 rounded-full">Nego Baru</span>
                            <h3 class="text-sm font-bold text-stone-900 mt-1">Kamera Mirrorless X-T20 Silver Kit</h3>
                            <p class="text-xs text-stone-500">Penawar: <strong>@dimas_pratama</strong> • Harga Etalase: Rp 5.450.000 → Tawaran: <strong class="text-[#59171b]">Rp 5.100.000</strong></p>
                        </div>
                        <div class="flex items-center gap-2">
                            <button onclick="this.closest('div.border').remove(); alert('Tawaran diterima! Pembeli diarahkan ke checkout SafePay.');"
                                class="bg-brand-primary hover:bg-brand-dark text-[#fed7b8] text-xs font-bold px-3.5 py-2 rounded-xl cursor-pointer">
                                Terima Nego
                            </button>
                            <button onclick="this.closest('div.border').remove();"
                                class="border border-stone-300 hover:bg-stone-100 text-stone-600 text-xs font-semibold px-3 py-2 rounded-xl cursor-pointer">
                                Tolak
                            </button>
                        </div>
                    </div>

                    <div class="border border-stone-200 rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-[#FFF9F4]">
                        <div>
                            <span class="text-[10px] font-bold bg-[#fed7b8] text-[#59171b] px-2.5 py-0.5 rounded-full">Nego Baru</span>
                            <h3 class="text-sm font-bold text-stone-900 mt-1">Jaket Kulit Oversized Espresso Brown</h3>
                            <p class="text-xs text-stone-500">Penawar: <strong>@claire_w</strong> • Harga Etalase: Rp 680.000 → Tawaran: <strong class="text-[#59171b]">Rp 620.000</strong></p>
                        </div>
                        <div class="flex items-center gap-2">
                            <button onclick="this.closest('div.border').remove(); alert('Tawaran diterima! Pembeli diarahkan ke checkout SafePay.');"
                                class="bg-brand-primary hover:bg-brand-dark text-[#fed7b8] text-xs font-bold px-3.5 py-2 rounded-xl cursor-pointer">
                                Terima Nego
                            </button>
                            <button onclick="this.closest('div.border').remove();"
                                class="border border-stone-300 hover:bg-stone-100 text-stone-600 text-xs font-semibold px-3 py-2 rounded-xl cursor-pointer">
                                Tolak
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <script>
        const token = localStorage.getItem('reloved_token');
        let user = JSON.parse(localStorage.getItem('reloved_user') || 'null');
        let currentShop = null;
        let selectedImageBase64OrUrl = 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=600&q=80';

        // Cek status login
        if (!token || !user) {
            window.location.href = '/';
        } else {
            document.getElementById('sellerBadge').textContent = '👤 ' + user.name;
        }

        const apiHeaders = {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            'Authorization': 'Bearer ' + token
        };

        function formatRupiah(num) {
            return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
        }

        // Kalkulator Otomatis Hemat % & Dana Bersih
        function calculatePriceSummary() {
            const retail = Number(document.getElementById('prodRetailPrice').value || 0);
            const sell = Number(document.getElementById('prodPrice').value || 0);
            const discount = retail > sell && retail > 0 ? Math.round(((retail - sell) / retail) * 100) : 0;

            document.getElementById('discountPercentText').textContent = `Hemat ${discount}%`;
            document.getElementById('netIncomeText').textContent = formatRupiah(sell);
        }

        // Pilih Foto Lokal
        function handleLocalPhoto(event) {
            const file = event.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = (e) => {
                selectedImageBase64OrUrl = e.target.result;
                document.getElementById('previewProductImage').src = selectedImageBase64OrUrl;
            };
            reader.readAsDataURL(file);
        }

        // Pilih Foto Preset
        function handlePresetPhoto() {
            selectedImageBase64OrUrl = document.getElementById('presetPhotoSelect').value;
            document.getElementById('previewProductImage').src = selectedImageBase64OrUrl;
        }

        // Switch 3 Tab Dashboard
        function switchSellerTab(tabName) {
            ['sell', 'catalog', 'offers'].forEach(t => {
                const btn = document.getElementById('tabBtn-' + t);
                const panel = document.getElementById('tabPanel-' + t);
                if (t === tabName) {
                    btn.className = 'px-5 py-2.5 rounded-full text-xs font-bold bg-brand-primary text-white shadow-xs transition cursor-pointer';
                    panel.classList.remove('hidden');
                } else {
                    btn.className = 'px-5 py-2.5 rounded-full text-xs font-bold bg-white border border-stone-300 text-[#59171b] hover:bg-[#fed7b8]/30 transition cursor-pointer';
                    panel.classList.add('hidden');
                }
            });
        }

        // Isi Otomatis Form Aktivasi Toko (Demo Tugas)
        function autoFillDemoShop() {
            const firstName = (user?.name || 'Nadya').split(' ')[0];
            document.getElementById('shopName').value = `Ruang Kurasi ${firstName}`;
            document.getElementById('shopCity').value = 'Bandung';
            document.getElementById('shopDesc').value = 'Menjual barang rawatan pribadi lintas kategori (elektronik, furnitur, jam tangan & buku).';
            document.getElementById('openShopForm').requestSubmit();
        }

        // Muat Dashboard Toko dari API
        async function loadShopDashboard() {
            try {
                const res = await fetch('/api/shop/dashboard', { headers: apiHeaders });
                const data = await res.json();

                document.getElementById('loadingBox').classList.add('hidden');

                const account = data.user || data.data?.user || null;
                const shop = data.shop || data.data?.shop || (account?.is_seller ? account : null) || (data.id ? data : null);
                const products = data.products || data.data?.products || shop?.products || [];

                if (!res.ok || !shop) {
                    document.getElementById('openShopSection').classList.remove('hidden');
                    return;
                }

                currentShop = shop;
                if (account) {
                    localStorage.setItem('reloved_user', JSON.stringify(account));
                    document.getElementById('sellerBadge').textContent = '👤 ' + (account.name || user.name);
                }
                document.getElementById('openShopSection').classList.add('hidden');
                document.getElementById('dashboardSection').classList.remove('hidden');

                document.getElementById('displayShopName').textContent = shop.shop_name || shop.name || `Ruang Kurasi ${user.name}`;
                document.getElementById('displayShopDesc').textContent = shop.shop_description || shop.description || 'Etalase preloved pilihanmu siap menerima barang baru.';
                document.getElementById('displayShopCity').textContent = '📍 ' + (shop.city || 'Bandung');

                const totalValue = products.reduce((sum, item) => sum + Number(item.price || 0), 0);
                document.getElementById('statBalance').textContent = formatRupiah(shop.balance ?? totalValue);
                document.getElementById('statActiveItems').textContent = `${products.length} Barang`;
                document.getElementById('tabCatalogCount').textContent = products.length;

                renderShopProducts(products);
            } catch (err) {
                document.getElementById('loadingBox').textContent = 'Gagal memuat data toko. Pastikan server Laravel & API aktif.';
            }
        }

        function renderShopProducts(products) {
            const grid = document.getElementById('shopProductsGrid');
            if (!products.length) {
                grid.innerHTML = `<div class="col-span-full text-center py-10 text-xs text-stone-400">Belum ada barang di etalasemu. Klik tab "+ Jual Barang Baru" untuk mengunggah produk.</div>`;
                return;
            }

            grid.innerHTML = products.map(item => `
                <div class="bg-[#FFF9F4] border border-stone-200 rounded-2xl overflow-hidden flex flex-col">
                    <div class="relative aspect-square bg-stone-100">
                        <img src="${item.image_path || item.image_url || 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=500&q=80'}"
                             class="w-full h-full object-cover" alt="${item.title || item.name}">
                        <span class="absolute top-2.5 left-2.5 bg-[#fed7b8] text-[#59171b] text-[10px] font-bold px-2.5 py-0.5 rounded-full">
                            ${item.condition_grade || item.condition || 'Grade A+'}
                        </span>
                    </div>
                    <div class="p-3.5 flex-1 flex flex-col justify-between">
                        <div>
                            <p class="text-[10px] font-bold uppercase text-stone-400">${item.category || 'PRELOVED'}</p>
                            <h3 class="text-xs font-bold text-stone-900 mt-0.5 line-clamp-1">${item.title || item.name}</h3>
                        </div>
                        <p class="text-sm font-extrabold text-[#59171b] mt-2">${formatRupiah(item.price)}</p>
                    </div>
                </div>
            `).join('');
        }

        // Submit Pendaftaran Toko Baru
        document.getElementById('openShopForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = document.getElementById('btnOpenShop');
            const message = document.getElementById('shopFormMessage');
            const originalHTML = btn.innerHTML;
            btn.disabled = true;
            btn.textContent = 'Mengaktifkan Toko...';
            message.className = 'rounded-xl px-4 py-3 text-xs font-semibold bg-[#FFF5ED] text-[#7a4b47]';
            message.textContent = 'Sedang menyiapkan etalase tokomu...';
            message.classList.remove('hidden');

            try {
                const res = await fetch('/api/shop/open', {
                    method: 'POST',
                    headers: apiHeaders,
                    body: JSON.stringify({
                        shop_name: document.getElementById('shopName').value,
                        name: document.getElementById('shopName').value,
                        city: document.getElementById('shopCity').value,
                        description: document.getElementById('shopDesc').value
                    })
                });
                const data = await res.json().catch(() => ({}));

                if (!res.ok) {
                    const validationMessage = data.errors ? Object.values(data.errors).flat().join(' ') : '';
                    throw new Error(validationMessage || data.message || `Aktivasi gagal (kode ${res.status}).`);
                }
                if (data.user) {
                    localStorage.setItem('reloved_user', JSON.stringify(data.user));
                    user = data.user;
                }
                message.textContent = 'Toko berhasil diaktifkan. Membuka dashboard...';
                await loadShopDashboard();
                if (!document.getElementById('dashboardSection').classList.contains('hidden')) {
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }
            } catch (err) {
                message.className = 'rounded-xl px-4 py-3 text-xs font-semibold bg-rose-50 text-rose-800 border border-rose-200';
                message.textContent = err.message || 'Tidak dapat mengaktifkan toko. Coba lagi.';
            } finally {
                btn.disabled = false;
                btn.innerHTML = originalHTML;
            }
        });

        // Submit Publikasikan Barang Baru ke Katalog
        document.getElementById('addProductForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = document.getElementById('btnAddProduct');
            btn.disabled = true;
            btn.textContent = 'Mempublikasikan ke Katalog...';

            const payload = {
                title: document.getElementById('prodTitle').value,
                name: document.getElementById('prodTitle').value,
                brand: document.getElementById('prodBrand').value,
                category: document.getElementById('prodCategory').value,
                condition_grade: document.getElementById('prodCondition').value,
                condition: document.getElementById('prodCondition').value,
                retail_price: Number(document.getElementById('prodRetailPrice').value),
                price: Number(document.getElementById('prodPrice').value),
                description: document.getElementById('prodDescription').value,
                image_path: selectedImageBase64OrUrl,
                image_url: selectedImageBase64OrUrl,
                city: currentShop?.city || 'Bandung'
            };

            try {
                const res = await fetch('/api/shop/products', {
                    method: 'POST',
                    headers: apiHeaders,
                    body: JSON.stringify(payload)
                });

                if (res.ok) {
                    alert('Barang berhasil dipublikasikan ke katalog re:loved!');
                    document.getElementById('addProductForm').reset();
                    calculatePriceSummary();
                    await loadShopDashboard();
                    switchSellerTab('catalog');
                } else {
                    const err = await res.json();
                    alert(err.message || 'Gagal mempublikasikan barang.');
                }
            } finally {
                btn.disabled = false;
                btn.textContent = 'Publikasikan Barang ke Katalog re:loved';
            }
        });

        calculatePriceSummary();
        loadShopDashboard();
    </script>
</body>
</html>
