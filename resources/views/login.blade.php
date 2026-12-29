<div id="authModal" onclick="if(event.target === this) closeAuthModal()" class="fixed inset-0 bg-black/55 backdrop-blur-[2px] hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-3xl max-w-md w-full max-h-[92vh] overflow-y-auto shadow-2xl border border-[#fed7b8]">
        <!-- Header -->
        <div class="auth-header-gradient p-7 text-white relative">
            <button type="button" onclick="closeAuthModal()" class="absolute top-5 right-5 w-8 h-8 rounded-full bg-black/20 hover:bg-black/35 text-white flex items-center justify-center text-xs font-bold transition">
                ✕
            </button>
            <span class="inline-block bg-[#fed7b8] text-[#59171b] text-[10px] font-extrabold tracking-widest uppercase px-3 py-1 rounded-full mb-3">
                AKUN RE:LOVED
            </span>
            <h2 id="authTitle" class="font-serif-title text-2xl sm:text-3xl font-extrabold leading-tight">
                Selamat Datang Kembali
            </h2>
            <p id="authSubtitle" class="text-xs text-[#fed7b8]/95 mt-1.5 leading-relaxed">
                Masuk untuk membuka Toko Saya, mengirim nego harga, atau checkout keranjang.
            </p>
        </div>

        <!-- Body Form -->
        <div class="p-6 sm:p-7">
            <div class="grid grid-cols-2 bg-[#FFF9F4] border border-stone-200 rounded-xl p-1 mb-5 text-xs font-bold">
                <button type="button" id="tabLogin" onclick="switchAuthTab('login')" class="py-2 rounded-lg bg-brand-primary text-white shadow-sm transition">
                    Masuk
                </button>
                <button type="button" id="tabRegister" onclick="switchAuthTab('register')" class="py-2 rounded-lg text-[#59171b] hover:bg-[#fed7b8]/30 transition">
                    Daftar Baru
                </button>
            </div>

            <div id="authAlert" class="hidden mb-4 p-3 rounded-xl text-xs font-medium"></div>

            <form id="loginForm" class="space-y-4 text-xs">
                <div>
                    <label for="loginEmail" class="font-bold text-[#59171b] block mb-1.5">Email *</label>
                    <input type="email" id="loginEmail" required autocomplete="email" placeholder="nama@email.com" class="w-full bg-[#FFF9F4] border border-stone-300 focus:border-[#59171b] rounded-xl px-3.5 py-2.5 text-stone-800 focus:outline-none">
                </div>
                <div>
                    <label for="loginPassword" class="font-bold text-[#59171b] block mb-1.5">Kata Sandi *</label>
                    <input type="password" id="loginPassword" required autocomplete="current-password" placeholder="••••••••" class="w-full bg-[#FFF9F4] border border-stone-300 focus:border-[#59171b] rounded-xl px-3.5 py-2.5 text-stone-800 focus:outline-none">
                </div>
                <button type="submit" id="btnLoginSubmit" class="w-full bg-brand-primary hover:bg-brand-dark text-[#fed7b8] font-bold py-3 rounded-xl text-xs shadow-md transition mt-2 disabled:opacity-60 disabled:cursor-wait">
                    Masuk ke Akun
                </button>
            </form>

            <form id="registerForm" class="hidden space-y-3.5 text-xs">
                <div>
                    <label for="regName" class="font-bold text-[#59171b] block mb-1">Nama Lengkap *</label>
                    <input type="text" id="regName" required autocomplete="name" placeholder="Contoh: Nadya Putri" class="w-full bg-[#FFF9F4] border border-stone-300 focus:border-[#59171b] rounded-xl px-3.5 py-2.5 text-stone-800 focus:outline-none">
                </div>
                <div>
                    <label for="regShop" class="font-bold text-[#59171b] block mb-1">Nama Toko (opsional)</label>
                    <input type="text" id="regShop" placeholder="Contoh: Lemari Nadya" class="w-full bg-[#FFF9F4] border border-stone-300 focus:border-[#59171b] rounded-xl px-3.5 py-2.5 text-stone-800 focus:outline-none">
                </div>
                <div>
                    <label for="regEmail" class="font-bold text-[#59171b] block mb-1">Email *</label>
                    <input type="email" id="regEmail" required autocomplete="email" placeholder="nama@email.com" class="w-full bg-[#FFF9F4] border border-stone-300 focus:border-[#59171b] rounded-xl px-3.5 py-2.5 text-stone-800 focus:outline-none">
                </div>
                <div>
                    <label for="regPassword" class="font-bold text-[#59171b] block mb-1">Kata Sandi *</label>
                    <input type="password" id="regPassword" required minlength="6" autocomplete="new-password" placeholder="Minimal 8 karakter" class="w-full bg-[#FFF9F4] border border-stone-300 focus:border-[#59171b] rounded-xl px-3.5 py-2.5 text-stone-800 focus:outline-none">
                </div>
                <button type="submit" id="btnRegSubmit" class="w-full bg-brand-primary hover:bg-brand-dark text-[#fed7b8] font-bold py-3 rounded-xl text-xs shadow-md transition mt-2 disabled:opacity-60 disabled:cursor-wait">
                    Buat Akun Sekarang
                </button>
            </form>
        </div>
    </div>
</div>