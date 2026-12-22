Oh, kalau `README.md` kamu sudah ada bagian **RE:LOVED** dan sudah terhubung ke **`PRD.md`**, kamu **tidak perlu bikin file `.md` baru** — cukup **rapikan `README.md` yang sekarang** saja:

1. **Hapus bagian atas (`## About Laravel` sampai `## License`)** karena itu teks bawaan Laravel yang bikin README terlalu panjang ke bawah. Jadi langsung mulai dari judul **`# RE:LOVED - Sistem Jual Beli Barang Bekas Berbasis Website`**.
2. **Perbarui langkah instalasi & tambah bagian Seeder + Demo Multi-Client** — di langkah 4 tambahkan `--seed` supaya database langsung terisi 5 penjual & 25 produk, dan di langkah 5 tambahkan opsi `--host=0.0.0.0 --port=8000` untuk demo akses banyak device dalam 1 Wi-Fi.
3. **Pertahankan tabel Dokumentasi Proyek (`PRD.md`)** di bagian bawah supaya tetap rapi dan terhubung.

Ini versi **`README.md`** yang sudah dirapikan, tinggal *copy-paste* menggantikan seluruh isi `README.md` kamu:

```markdown
# RE:LOVED - Sistem Jual Beli Barang Bekas Berbasis Website

Platform *marketplace* berbasis website untuk jual-beli barang bekas layak pakai (*preloved*) lintas kategori dengan fitur **Guest Browsing**, **Condition Grading**, **Wishlist (Love)**, **1-of-1 Preloved Cart**, **Nego Harga**, kalkulasi diskon otomatis dari harga baru, dan sistem aktivasi **Toko Saya** terpadu (*Unified Dual-Role Account*).

---

## 🛠️ Tech Stack

- **Backend:** PHP >= 8.2, Laravel 12, Laravel Sanctum (*Bearer Token*)
- **Database:** MySQL (XAMPP / Laragon)
- **Frontend:** HTML5, Laravel Blade, Tailwind CSS, JavaScript (`Fetch API` & `FormData`)
- **Asset Bundler:** Vite

---

## 📋 Prasyarat Sistem

Pastikan perangkatmu sudah terpasang:

- PHP >= 8.2 & Composer
- Node.js & NPM
- MySQL / Laragon / XAMPP

---

## 🚀 Cara Instalasi & Menjalankan di Lokal

1. **Clone repositori ini**
   ```bash
   git clone [https://github.com/username-kamu/nama-repo-kamu.git](https://github.com/username-kamu/nama-repo-kamu.git)
   cd nama-repo-kamu

```

2. **Install dependensi PHP & JavaScript**
```bash
composer install
npm install

```


3. **Konfigurasi file `.env`**
Salin file `.env.example` menjadi `.env`, lalu buat database baru bernama `reloved_db` di phpMyAdmin:
```bash
cp .env.example .env

```


Buka `.env` dan sesuaikan pengaturan database MySQL kamu:
```env
APP_NAME="re:loved"
APP_URL=[http://127.0.0.1:8000](http://127.0.0.1:8000)

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=
DB_DATABASE=
DB_USERNAME=
DB_PASSWORD=

```


4. **Generate App Key, Migrasi + Seeder Database & Storage Link**
```bash
php artisan key:generate
php artisan migrate:fresh --seed
php artisan storage:link

```


*(Seeder otomatis mengisi 5 akun penjual & 25 produk lintas 5 kategori.)*
5. **Jalankan Server Aplikasi**
Buka **2 terminal** secara bersamaan di folder proyek:
* **Terminal 1 (Backend Laravel):**
```bash
php artisan serve

```


*Untuk demo multi-client dalam 1 jaringan Wi-Fi:*
```bash
php artisan serve --host=0.0.0.0 --port=8000

```


* **Terminal 2 (Compiler Tailwind & JS Vite):**
```bash
npm run dev

```




Akses aplikasi melalui browser di **`http://127.0.0.1:8000`** (atau `http://<IP-LAPTOP>:8000` dari perangkat lain).

---


## 📄 Dokumentasi Proyek

| Dokumen | File | Cakupan Isi |
| --- | --- | --- |
| **Product Requirements Document (PRD)** | **[`PRD.md`](https://www.google.com/search?q=./PRD.md)** | Ringkasan eksekutif, alur arsitektur sistem, spesifikasi fungsional, keamanan Sanctum, desain database MySQL, kontrak REST API, dan skenario pengujian **re:loved**. |


```