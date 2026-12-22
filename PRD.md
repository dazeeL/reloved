# Product Requirements Document (PRD)

## RE:LOVED - Sistem Jual Beli Barang Bekas Berbasis Website

| | |
|---|---|
| **Versi** | 1.0 (MVP / Current Implementation) |
| **Tanggal** | 22 Desember 2026 |
| **Teknologi** | PHP 8.x · Laravel 12 · MySQL · Laravel Sanctum · Blade · Tailwind CSS · Vite · JavaScript (`Fetch API` + `FormData`) |

---

## 1. Ringkasan Eksekutif & Alur Arsitektur Sistem

### 1.1 Konteks & Tujuan Aplikasi
- **Nama Proyek:** **re:loved**
- **Domain Kasus:** Platform *marketplace* C2C (*Consumer-to-Consumer*) untuk jual-beli barang bekas layak pakai (*preloved*) lintas kategori dengan sistem transparansi kondisi barang (*Condition Grading*), kalkulasi penghematan otomatis, serta integrasi peran ganda pembeli-penjual (*Unified Dual-Role Account*).
- **Target Pengguna:**
  1. **Pengunjung / Pembeli (Buyer):** Menjelajah katalog barang bekas terkurasi, melihat skor kondisi dan persentase diskon dari harga baru, serta mengajukan penawaran harga (*offer*).
  2. **Penjual (Seller):** Mengaktifkan fitur **Toko Saya (`/store`)** menggunakan akun yang sama, mempublikasikan barang baru lengkap dengan unggahan foto, serta memantau ringkasan nilai etalase dan tawaran masuk.

### 1.2 Alur Komunikasi Sistem (API-Driven Architecture)
Aplikasi memisahkan tugas penyajian kerangka antarmuka (`routes/web.php`) dan pertukaran data dinamis (`routes/api.php`), serta mendukung akses **multi-client** melalui jaringan lokal menggunakan `php artisan serve --host=0.0.0.0 --port=8000`:

```text
[ Browser / Multiple Devices (Blade + Tailwind CSS + JavaScript) ]
       │
       ├── 1. GET / atau GET /store (routes/web.php)
       │        └──> Merender kerangka halaman HTML Blade (welcome.blade.php / store.blade.php)
       │
       └── 2. fetch('/api/...') + Bearer Token (routes/api.php)
                │
                ▼
       [ Middleware auth:sanctum ] ──> Verifikasi token login di localStorage (401 jika tidak valid)
                │
                ▼
       [ API Controllers (AuthController / ProductController / ShopController) ]
                │
                ├──> Validasi input & pengecekan peran is_seller (403 jika bukan penjual)
                ├──> Simpan file foto ke storage/app/public/products (via FormData)
                └──> Baca/Tulis data ke MySQL melalui Eloquent ORM ──> Balas JSON (200 / 201)

```

---

## 2. Arsitektur Aplikasi & Tech Stack

| Komponen | Teknologi | Peran dalam Sistem |
| --- | --- | --- |
| **Backend Framework** | **PHP 8.x + Laravel 12** | Mengatur *Routing*, logika bisnis pada `Controller`, validasi data, dan relasi database melalui *Eloquent ORM*. |
| **Autentikasi & Keamanan** | **Laravel Sanctum** | Autentikasi *stateless* berbasis *Bearer Token* (`Authorization: Bearer <token>`) untuk mengamankan rute privat (`/api/shop/*`). |
| **Database** | **MySQL** | Penyimpanan data relasional (`users`, `products`, `offers`, dan `personal_access_tokens`) yang dikelola via *Database Migrations* & `DatabaseSeeder` (5 penjual, 25 produk). |
| **Penyimpanan Media** | **Laravel Public Storage** | Menyimpan file gambar produk di `storage/app/public/products` dan mempublikasikannya ke `public/storage` melalui `storage:link`. |
| **Frontend UI** | **HTML5, Laravel Blade, Tailwind CSS** | Membangun kerangka halaman katalog (`/`) dan dashboard penjual (`/store`) yang responsif dan aman dari XSS. |
| **Interaktivitas Klien** | **JavaScript (ES6+)** | Mengelola sesi token di `localStorage` (`reloved_token` & `reloved_user`), kalkulasi diskon otomatis, filter kategori interaktif dari header maupun footer, serta konsumsi API via `fetch()` + `FormData`. |
| **Asset Bundler** | **Vite** | Mengompilasi file CSS dan JavaScript (`npm run dev` / `npm run build`). |

---

## 3. Spesifikasi Fungsional (*User Stories* & *Acceptance Criteria*)

### 3.1 Autentikasi & Manajemen Akun (`AuthController`)

* **US-01 (Registrasi & Login Pengguna):** Sebagai pengguna, saya dapat mendaftar dan login menggunakan email serta password untuk mendapatkan token akses.
* *Acceptance Criteria:* Endpoint `POST /api/login` mengembalikan `token` Sanctum dan profil `user` (`id`, `name`, `email`, `is_seller`, `shop_name`, `city`) yang disimpan di `localStorage`.

### 3.2 Katalog Publik & Transparansi Kondisi (`ProductController`)

* **US-02 (Menjelajah Katalog Barang Preloved):** Sebagai pengunjung atau pembeli, saya dapat melihat seluruh barang berstatus `available` tanpa perlu login terlebih dahulu.
* *Acceptance Criteria:* Endpoint publik `GET /api/products` mengembalikan daftar produk lengkap dengan foto, harga jual, harga ritel baru, tingkat kondisi (*Grade*), skor kondisi (`50–100`), dan catatan kondisi (`condition_notes`).

### 3.3 Aktivasi & Dashboard Toko Penjual (`ShopController`)

* **US-03 (Aktivasi Fitur Toko Saya):** Sebagai pengguna terdaftar (`is_seller = false`), saya dapat membuka toko dengan mengisi nama toko dan kota tanpa membuat akun baru.
* *Acceptance Criteria:* Endpoint `POST /api/shop/open` mengubah kolom `is_seller` menjadi `true` pada tabel `users`, dan halaman `/store` otomatis berpindah dari form aktivasi ke dashboard penjual tanpa memuat ulang halaman.
* **US-04 (Monitoring Dashboard Penjual):** Sebagai penjual aktif, saya dapat memantau jumlah produk aktif, total nilai etalase, dan daftar tawaran masuk.
* *Acceptance Criteria:* Endpoint `GET /api/shop/dashboard` mengembalikan statistik dan daftar barang milik user yang sedang login berdasarkan *Bearer Token*.

### 3.4 Publikasi Produk & Unggah Foto (`ShopController::storeProduct`)

* **US-05 (Menambah Produk Baru):** Sebagai penjual aktif, saya dapat mempublikasikan barang bekas beserta foto fisik dan rincian harga.
* *Acceptance Criteria:*
* Pengiriman menggunakan `FormData` (`multipart/form-data`) ke `POST /api/shop/products`.
* Server mengembalikan kode `403 Forbidden` jika `is_seller` bernilai `false`.
* Validasi foto membatasi format `jpg, jpeg, png, webp` dengan ukuran maksimal `2 MB` (`max:2048`).
* Produk tersimpan di tabel `products` dan langsung tampil di halaman `/store` maupun katalog `/`.



---

## 4. Spesifikasi Non-Fungsional & Keamanan Sistem

1. **Two-Layer Access Control (Keamanan Berlapis):**
* **Lapis 1 (Autentikasi Token):** *Middleware* `auth:sanctum` memvalidasi `Bearer Token` pada setiap request ke `/api/shop/*` (mengembalikan `401 Unauthenticated` jika tidak login).
* **Lapis 2 (Otorisasi Peran):** Pengecekan eksplisit `if (!$request->user()->is_seller)` di dalam `ShopController::storeProduct()` untuk mencegah pengguna biasa mempublikasikan barang (mengembalikan `403 Forbidden`).


2. **Keamanan File Upload & XSS:**
* Validasi tipe MIME dan batas ukuran file pada backend untuk mencegah unggahan file berbahaya.
* Escaping otomatis sintaks Blade (`{{ ... }}`) untuk mencegah serangan *Cross-Site Scripting* (XSS).


3. **Responsivitas Antarmuka (Non-Blocking UI):**
* Seluruh transaksi data berjalan secara asinkron menggunakan `Fetch API` (`async/await`) sehingga pengguna tidak mengalami *full-page reload* saat membuka toko atau menambah barang.



---

## 5. Desain Database & Kontrak REST API

### 5.1 Skema Tabel MySQL

1. **`users`**: `id (PK)`, `name`, `email (UNIQUE)`, `password`, `is_seller (BOOLEAN, default: false)`, `shop_name (NULLABLE)`, `city (NULLABLE)`, `created_at`, `updated_at`.
2. **`products`**: `id (PK)`, `user_id (FK -> users.id)`, `title`, `category`, `condition_grade`, `condition_score (TINYINT)`, `condition_notes (TEXT, NULLABLE)`, `retail_price (DECIMAL)`, `price (DECIMAL)`, `description (TEXT)`, `image_path (NULLABLE)`, `status (ENUM: available, sold)`, `created_at`, `updated_at`.
3. **`offers`**: `id (PK)`, `product_id (FK -> products.id)`, `buyer_id (FK -> users.id)`, `offered_price (DECIMAL)`, `status (ENUM: pending, accepted, rejected)`, `created_at`, `updated_at`.
4. **`personal_access_tokens`**: Tabel penyimpanan token autentikasi milik Laravel Sanctum.

### 5.2 Data Awal (`DatabaseSeeder`)

Sistem dilengkapi `database/seeders/DatabaseSeeder.php` yang mengisi database secara otomatis melalui perintah `php artisan migrate:fresh --seed` dengan:

* **5 akun penjual aktif** (`is_seller = true`, password default: `password123`).
* **25 produk preloved** lintas 5 kategori lengkap dengan `condition_score`, `retail_price`, dan `condition_notes`.

### 5.3 Daftar Endpoint REST API (`routes/api.php`)

| Akses | Method | Endpoint | Controller & Method | Respon Sukses |
| --- | --- | --- | --- | --- |
| Publik | `POST` | `/api/register` | `AuthController@register` | `201 Created` (`token`, `user`) |
| Publik | `POST` | `/api/login` | `AuthController@login` | `200 OK` (`token`, `user`) |
| Publik | `GET` | `/api/products` | `ProductController@index` | `200 OK` (Daftar produk `available`) |
| `auth:sanctum` | `GET` | `/api/shop/dashboard` | `ShopController@myShopDashboard` | `200 OK` (Profil toko, produk & tawaran) |
| `auth:sanctum` | `POST` | `/api/shop/open` | `ShopController@openShop` | `200 OK` (`user` dengan `is_seller: true`) |
| `auth:sanctum` | `POST` | `/api/shop/products` | `ShopController@storeProduct` | `201 Created` (Objek produk + `image_path`) |

### 5.4 Contoh Payload Respon JSON (`POST /api/shop/products`)

```json
{
  "status": "success",
  "message": "Produk berhasil dipublikasikan",
  "product": {
    "id": 12,
    "user_id": 1,
    "title": "Kamera Mirrorless Sony A6000 Kit",
    "category": "Elektronik",
    "condition_grade": "Grade A (Mulus)",
    "condition_score": 92,
    "condition_notes": "Layar mulus, shutter count rendah, kelengkapan dus ada.",
    "retail_price": 7500000,
    "price": 4850000,
    "image_path": "/storage/products/sony-a6000.jpg",
    "status": "available"
  }
}

```

---

## 6. Skenario Pengujian Fungsional & Keamanan

| ID Uji | Skenario Pengujian | Langkah Eksekusi | Hasil yang Diharapkan |
| --- | --- | --- | --- |
| **TC-01** | Akses `/store` tanpa login | Buka `http://127.0.0.1:8000/store` saat `localStorage` kosong. | Sistem mendeteksi ketiadaan token dan mengarahkan/meminta pengguna login terlebih dahulu. |
| **TC-02** | Aktivasi Toko Baru | Login sebagai user biasa (`is_seller = false`), isi nama toko & kota, klik **Buka Toko**. | `POST /api/shop/open` mengembalikan `200 OK`, dan UI langsung menampilkan Dashboard Penjual. |
| **TC-03** | Otorisasi Penjual (`403`) | Kirim request `POST /api/shop/products` memakai token akun yang belum aktivasi toko. | Server menolak permintaan dengan kode HTTP `403 Forbidden`. |
| **TC-04** | Publikasi Produk & Foto | Isi form tambah produk lengkap dengan foto `.jpg` (`< 2 MB`) dan simpan. | `POST /api/shop/products` mengembalikan `201 Created`, foto tampil tanpa pecah di `/store` dan `/`. |
| **TC-05** | Multi-Client / Concurrent Session | Jalankan server dengan `php artisan serve --host=0.0.0.0 --port=8000`, lalu akses dari 2 browser/perangkat berbeda dalam 1 jaringan Wi-Fi (login 2 akun seller berbeda). | Kedua klien dapat login, mengakses API secara bersamaan, dan melihat pembaruan data yang tersinkronisasi dari database MySQL yang sama. |

---

## 7. Struktur Direktori Proyek & Roadmap Pengembangan

### 7.1 Struktur Direktori Aktual

```text
reloved/
├── README.md                                   # Panduan instalasi, akun demo & ringkasan proyek
├── PRD.md                                      # Dokumen spesifikasi produk ini
├── app/
│   ├── Http/Controllers/Api/
│   │   ├── AuthController.php                  # Registrasi, login & token Sanctum
│   │   ├── ProductController.php               # Katalog produk publik
│   │   └── ShopController.php                  # Aktivasi toko, dashboard & upload produk
│   └── Models/
│       ├── User.php                            # Relasi hasMany(Product) & status is_seller
│       ├── Product.php                         # Relasi belongsTo(User) & hasMany(Offer)
│       └── Offer.php                           # Model penawaran harga pembeli
├── database/
│   ├── migrations/                             # Skema tabel users, products, offers
│   └── seeders/
│       └── DatabaseSeeder.php                  # Data awal 5 akun penjual & 25 produk
├── resources/views/
│   ├── welcome.blade.php                       # Halaman katalog utama (/) & filter interaktif footer
│   └── store.blade.php                         # Halaman aktivasi & dashboard toko (/store)
├── routes/
│   ├── web.php                                 # Rute halaman HTML Blade (/ dan /store)
│   └── api.php                                 # Rute REST API JSON & FormData (/api/*)
└── storage/app/public/products/                # Penyimpanan foto fisik produk

```

### 7.2 Roadmap Pengembangan Lanjutan

1. **Tahap 1 (Saat Ini — Selesai):** Autentikasi Sanctum, Katalog Publik, *Condition Grading*, Aktivasi Dual-Role Seller, Dashboard Toko, Unggah Foto Produk, `DatabaseSeeder`, dan akses demo multi-client.
2. **Tahap 2 (Pengembangan Fitur Transaksi):** Persetujuan/penolakan penawaran harga (*Accept/Reject Offer*) oleh penjual dan pembaruan status barang menjadi `sold`.
3. **Tahap 3 (Skalabilitas Arsitektur):** Pemisahan layanan (*Service Decomposition*), penambahan Redis Queue untuk notifikasi tawar-menawar asinkron, dan kontainerisasi multi-node dengan Docker & Nginx Load Balancer.

```

Kalau sudah disimpan, tinggal push lagi ke GitHub:
```bash
git add .
git commit -m "Update PRD dengan condition_notes, seeder, dan uji multi-client"
git push

```