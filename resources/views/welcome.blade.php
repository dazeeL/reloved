<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>re:loved — Curated Secondhand</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #FFF9F4;
            color: #2A0B0D;
        }
        .font-serif-title { font-family: 'Playfair Display', Georgia, serif; }
        .bg-brand-dark { background-color: #421013; }
        .bg-brand-primary { background-color: #59171b; }
        .hover\:bg-brand-dark:hover { background-color: #421013; }
        .text-brand { color: #59171b; }
        .category-card {
            background: linear-gradient(155deg, #59171b 0%, #8C473D 58%, #fed7b8 145%);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .category-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 24px -6px rgba(89, 23, 27, 0.45);
        }
        .category-card.active-cat {
            outline: 3px solid #fed7b8;
            box-shadow: 0 0 0 5px rgba(89, 23, 27, 0.25);
        }
        .auth-header-gradient {
            background: linear-gradient(135deg, #59171b 0%, #7F3E34 62%, #fed7b8 145%);
        }
    </style>
</head>
<body class="min-h-screen flex flex-col">

    <!-- Top Announcement Bar -->
    <div class="bg-brand-primary text-white text-[11px] py-1.5 px-6">
        <div class="w-full px-2 lg:px-6 flex justify-center items-center">
            <span class="flex items-center gap-1.5">
                Website marketplace preloved aman dan terpercaya
            </span>
            </div>
    </div>

    <!-- Main Navbar -->
    <header class="bg-white border-b border-stone-200 sticky top-0 z-30">
        <div class="w-full px-6 lg:px-10 py-3.5 flex flex-wrap items-center justify-between gap-4">
            <!-- Brand Logo -->
            <a href="#" onclick="filterCategory('Semua'); return false;" class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-lg bg-brand-primary text-[#fed7b8] font-extrabold flex items-center justify-center text-sm shadow-sm">
                    r:
                </div>
                <div class="leading-tight">
                    <div class="font-extrabold text-lg tracking-tight text-stone-900">re:loved</div>
                    <div class="text-[9px] tracking-widest text-stone-400 font-semibold uppercase">Curated Secondhand</div>
                </div>
            </a>

            <!-- Search Bar -->
            <div class="flex-1 max-w-xl flex items-center bg-stone-100 border border-stone-200 rounded-full px-4 py-1.5 focus-within:border-[#59171b]">
                <svg class="w-4 h-4 text-stone-400 mr-2 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
                </svg>
                <input type="text" id="searchInput" onkeyup="applyFilters()" placeholder="Cari kamera analog, kursi rotan, iPad, jaket kulit, piringan hitam..." class="bg-transparent w-full text-xs focus:outline-none text-stone-700">
                <button onclick="applyFilters()" class="ml-2 bg-white border border-stone-200 text-stone-600 text-[11px] font-medium px-3 py-1 rounded-full hover:bg-stone-50 shrink-0">
                    Filter
                </button>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center gap-2.5">
                <button onclick="alert('Wishlist aktif: ' + wishIds.size + ' barang disukai')" class="flex items-center gap-1.5 border border-stone-200 rounded-lg px-3 py-1.5 text-xs font-medium text-stone-700 hover:bg-stone-50">
                    <span class="text-[#59171b]">♡</span> <span id="wishCount">0</span>
                </button>
                <button onclick="openCartModal()" class="flex items-center gap-1.5 border border-stone-200 rounded-lg px-3 py-1.5 text-xs font-medium text-stone-700 hover:bg-stone-50">
                    🛍️ <span id="cartCount">0</span>
                </button>
                <button onclick="openSellModal()" class="border border-[#59171b] bg-[#fed7b8]/35 hover:bg-[#fed7b8]/60 text-[#59171b] rounded-lg px-3.5 py-1.5 text-xs font-bold">
                    + Toko Saya
                </button>

                <!-- Area Tombol Masuk / Akun Aktif -->
                <div id="navAuthArea">
                    <button onclick="openAuthModal('login')" class="bg-brand-primary hover:bg-brand-dark text-[#fed7b8] rounded-lg px-3.5 py-1.5 text-xs font-semibold flex items-center gap-1.5">
                        <span>👤</span> Masuk
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Container -->
    <main class="w-full px-6 lg:px-10 py-6 flex-1">

        <!-- 5 Category Cards Section -->
        <section class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3.5 mb-8">
            <div onclick="filterCategory('Fashion')" id="cat-Fashion" class="category-card rounded-2xl p-4 text-white cursor-pointer flex flex-col justify-between min-h-[112px]">
                <span class="text-[10px] text-[#fed7b8]/90 font-medium">Kategori Preloved</span>
                <h3 class="text-lg font-bold tracking-tight my-1">Fashion</h3>
                <span class="inline-flex items-center justify-between bg-[#fed7b8] text-[#59171b] text-[11px] font-bold px-3 py-1 rounded-full w-fit gap-2 shadow-sm">
                    Mulai Eksplorasi <span>↗</span>
                </span>
            </div>

            <div onclick="filterCategory('Elektronik')" id="cat-Elektronik" class="category-card rounded-2xl p-4 text-white cursor-pointer flex flex-col justify-between min-h-[112px]">
                <span class="text-[10px] text-[#fed7b8]/90 font-medium">Kategori Preloved</span>
                <h3 class="text-lg font-bold tracking-tight my-1">Elektronik</h3>
                <span class="inline-flex items-center justify-between bg-[#fed7b8] text-[#59171b] text-[11px] font-bold px-3 py-1 rounded-full w-fit gap-2 shadow-sm">
                    Mulai Eksplorasi <span>↗</span>
                </span>
            </div>

            <div onclick="filterCategory('Furnitur')" id="cat-Furnitur" class="category-card rounded-2xl p-4 text-white cursor-pointer flex flex-col justify-between min-h-[112px]">
                <span class="text-[10px] text-[#fed7b8]/90 font-medium">Kategori Preloved</span>
                <h3 class="text-lg font-bold tracking-tight my-1">Furnitur</h3>
                <span class="inline-flex items-center justify-between bg-[#fed7b8] text-[#59171b] text-[11px] font-bold px-3 py-1 rounded-full w-fit gap-2 shadow-sm">
                    Mulai Eksplorasi <span>↗</span>
                </span>
            </div>

            <div onclick="filterCategory('Buku & ATK')" id="cat-Buku & ATK" class="category-card rounded-2xl p-4 text-white cursor-pointer flex flex-col justify-between min-h-[112px]">
                <span class="text-[10px] text-[#fed7b8]/90 font-medium">Kategori Preloved</span>
                <h3 class="text-lg font-bold tracking-tight my-1">Buku & ATK</h3>
                <span class="inline-flex items-center justify-between bg-[#fed7b8] text-[#59171b] text-[11px] font-bold px-3 py-1 rounded-full w-fit gap-2 shadow-sm">
                    Mulai Eksplorasi <span>↗</span>
                </span>
            </div>

            <div onclick="filterCategory('Hobi & Olahraga')" id="cat-Hobi & Olahraga" class="category-card rounded-2xl p-4 text-white cursor-pointer flex flex-col justify-between min-h-[112px] col-span-2 sm:col-span-1">
                <span class="text-[10px] text-[#fed7b8]/90 font-medium">Kategori Preloved</span>
                <h3 class="text-lg font-bold tracking-tight my-1">Hobi & Olahraga</h3>
                <span class="inline-flex items-center justify-between bg-[#fed7b8] text-[#59171b] text-[11px] font-bold px-3 py-1 rounded-full w-fit gap-2 shadow-sm">
                    Mulai Eksplorasi <span>↗</span>
                </span>
            </div>
        </section>

        <!-- Catalog Header & Sort Bar -->
        <div class="flex flex-wrap items-end justify-between gap-4 mb-5">
            <div>
                <div class="flex items-center gap-2.5">
                    <h2 class="text-lg font-bold text-stone-900">Katalog Preloved Terbaru</h2>
                    <button id="resetCatBtn" onclick="filterCategory('Semua')" class="hidden text-xs bg-[#fed7b8] hover:bg-[#f6c49e] text-[#59171b] px-2.5 py-0.5 rounded-full font-semibold">
                        Reset Filter ✕
                    </button>
                </div>
                <p id="catalogSubtitle" class="text-xs text-stone-500 mt-0.5">
                    Memuat data dari REST API /api/products...
                </p>
            </div>

            <div class="flex items-center gap-2">
                <select id="sortSelect" onchange="applyFilters()" class="bg-white border border-stone-200 rounded-lg px-3 py-1.5 text-xs font-medium text-stone-700 focus:outline-none focus:border-[#59171b]">
                    <option value="newest">Urutkan: Terbaru</option>
                    <option value="price_asc">Harga: Terendah</option>
                    <option value="price_desc">Harga: Tertinggi</option>
                </select>
            </div>
        </div>

        <!-- Product Grid (5 Columns) -->
        <div id="productGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-5"></div>

    </main>

    <!-- Menyisipkan Pop-Up Login & Register dari resources/views/login.blade.php -->
    @include('login')


    <!-- Modal Keranjang -->
    <div id="cartModal" onclick="if(event.target === this) closeCartModal()" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-[#fed7b8]">
            <div class="flex justify-between items-center border-b pb-3 mb-4">
                <h3 class="font-bold text-base text-[#59171b]">Keranjang Belanja</h3>
                <button onclick="closeCartModal()" class="text-stone-400 hover:text-stone-700 font-bold">✕</button>
            </div>
            <div id="cartList" class="space-y-2.5 max-h-64 overflow-y-auto text-xs"></div>
            <div class="border-t pt-3 mt-4 flex justify-between items-center">
                <div>
                    <span class="text-[11px] text-stone-500 block">Total Estimasi</span>
                    <span id="cartTotal" class="font-bold text-sm text-brand">Rp 0</span>
                </div>
                <button onclick="checkoutDemo()" class="bg-brand-primary hover:bg-brand-dark text-[#fed7b8] px-4 py-2 rounded-lg text-xs font-semibold">
                    Checkout SafePay
                </button>
            </div>
        </div>
    </div>

    <script>
        const API_URL = '/api/products';
        let allProducts = [];
        let selectedCategory = 'Semua';
        let cartItems = [];
        let wishIds = new Set();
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
                        <span class="bg-[#fed7b8] text-[#59171b] text-xs font-bold px-3 py-1.5 rounded-lg">
                            👤 ${currentUser.name}
                        </span>
                        <button onclick="logoutUser()" class="text-[11px] text-stone-500 hover:text-rose-700 font-semibold px-2 py-1">
                            Keluar
                        </button>
                    </div>
                `;
            } else {
                area.innerHTML = `
                    <button onclick="openAuthModal('login')" class="bg-brand-primary hover:bg-brand-dark text-[#fed7b8] rounded-lg px-3.5 py-1.5 text-xs font-semibold flex items-center gap-1.5">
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
                tabLogin.className = 'py-2 rounded-lg bg-brand-primary text-white shadow-sm transition';
                tabRegister.className = 'py-2 rounded-lg text-[#59171b] hover:bg-[#fed7b8]/30 transition';
                title.textContent = 'Selamat Datang Kembali';
                subtitle.textContent = 'Masuk untuk membuka Toko Saya, mengirim nego harga, atau checkout keranjang.';
            } else {
                loginForm.classList.add('hidden');
                registerForm.classList.remove('hidden');
                tabRegister.className = 'py-2 rounded-lg bg-brand-primary text-white shadow-sm transition';
                tabLogin.className = 'py-2 rounded-lg text-[#59171b] hover:bg-[#fed7b8]/30 transition';
                title.textContent = 'Gabung ke re:loved';
                subtitle.textContent = 'Daftar sekali untuk mulai menjual barang preloved atau berbelanja aman dengan SafePay.';
            }
        }

        function showAuthAlert(msg) {
            const box = document.getElementById('authAlert');
            box.textContent = msg;
            box.className = 'mb-4 p-3 rounded-xl text-xs font-medium bg-rose-50 text-rose-800 border border-rose-200';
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

            if (sortBy === 'price_asc') filtered.sort((a, b) => a.price - b.price);
            else if (sortBy === 'price_desc') filtered.sort((a, b) => b.price - a.price);

            renderProducts(filtered);
        }

        function renderProducts(products) {
            const grid = document.getElementById('productGrid');
            const subtitle = document.getElementById('catalogSubtitle');
            subtitle.textContent = `Menampilkan ${products.length} barang preloved terbaru (1 stok per item) • Bisa langsung diklik lihat barang tanpa login`;

            if (products.length === 0) {
                grid.innerHTML = `<div class="col-span-full text-center py-12 bg-white rounded-2xl border border-stone-200 text-stone-500 text-sm">Belum ada barang di kategori ini. Klik "+ Toko Saya" untuk menambahkan barang pertama!</div>`;
                return;
            }

            grid.innerHTML = products.map(p => {
                const discount = p.retail_price && p.retail_price > p.price
                    ? Math.round(((p.retail_price - p.price) / p.retail_price) * 100)
                    : 0;
                const isWished = wishIds.has(p.id);
                const sellerName = (p.seller && (p.seller.shop_name || p.seller.name)) || 'Curated Seller';
                const imgSrc = p.image_path || 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=600&q=80';

                return `
                <div class="bg-white rounded-2xl border border-stone-200/80 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
                    <div class="relative aspect-square bg-stone-100 overflow-hidden">
                        <img src="${imgSrc}" alt="${p.title}" class="w-full h-full object-cover">
                        <span class="absolute top-2.5 left-2.5 bg-[#fed7b8] text-[#59171b] text-[10px] font-bold px-2.5 py-0.5 rounded-full shadow-sm">
                            ${p.condition_grade || 'Grade A+ (95%)'}
                        </span>
                        <button onclick="toggleWish(${p.id})" class="absolute top-2.5 right-2.5 w-7 h-7 rounded-full bg-white/90 hover:bg-white flex items-center justify-center shadow-sm text-xs ${isWished ? 'text-[#59171b]' : 'text-stone-400'}">
                            ${isWished ? '♥' : '♡'}
                        </button>
                    </div>
                    <div class="p-3.5 flex-1 flex flex-col justify-between">
                        <div>
                            <div class="flex justify-between items-center text-[10px] font-semibold tracking-wider text-stone-400 uppercase mb-1">
                                <span>${p.category || 'PRELOVED'}</span>
                                <span>📍 ${p.city || 'INDONESIA'}</span>
                            </div>
                            <h3 class="font-bold text-xs text-stone-900 line-clamp-1 mb-1.5" title="${p.title}">${p.title}</h3>
                            <div class="flex items-baseline gap-1.5 flex-wrap mb-3">
                                <span class="font-extrabold text-sm text-brand">${formatRupiah(p.price)}</span>
                                ${p.retail_price ? `<span class="text-[10px] text-stone-400 line-through">${formatRupiah(p.retail_price)}</span>` : ''}
                                ${discount > 0 ? `<span class="text-[10px] font-bold text-[#59171b] bg-[#fed7b8]/70 px-1.5 py-0.2 rounded">-${discount}%</span>` : ''}
                            </div>
                        </div>
                        <div class="pt-2.5 border-t border-stone-100 flex items-center justify-between gap-2">
                            <span class="text-[11px] text-stone-500 truncate flex items-center gap-1">
                                <span class="w-4 h-4 rounded-full bg-[#fed7b8] inline-flex items-center justify-center text-[9px] font-bold text-[#59171b]">${sellerName.charAt(0)}</span>
                                ${sellerName}
                            </span>
                            <button onclick="addToCart(${p.id})" class="bg-brand-primary hover:bg-brand-dark text-[#fed7b8] text-[11px] font-semibold px-2.5 py-1 rounded-lg shrink-0">
                                + Keranjang
                            </button>
                        </div>
                    </div>
                </div>`;
            }).join('');
        }

        function toggleWish(id) {
            if (wishIds.has(id)) wishIds.delete(id);
            else wishIds.add(id);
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
                list.innerHTML = '<p class="text-stone-400 text-center py-4">Keranjang masih kosong.</p>';
                totalEl.textContent = 'Rp 0';
            } else {
                list.innerHTML = cartItems.map(item => `
                    <div class="flex justify-between items-center bg-[#FFF9F4] p-2 rounded-lg border border-[#fed7b8]">
                        <span class="font-medium truncate pr-2">${item.title}</span>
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

        renderAuthNav();
        loadProducts();
    </script>
</body>
</html>