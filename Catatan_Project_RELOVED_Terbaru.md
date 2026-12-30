# Catatan Project Terbaru — re:loved

> Ringkasan kondisi project setelah pembaruan fitur wishlist, checkout, profil, dan Toko Saya.

## 1. Gambaran Project

**re:loved** adalah marketplace preloved C2C. Satu akun dapat dipakai untuk belanja sekaligus mengaktifkan toko dan menjual barang.

- Backend: PHP 8.2+, Laravel 12, Laravel Sanctum
- Database: MySQL
- Tampilan: Laravel Blade, Tailwind CSS, JavaScript Fetch API
- Asset frontend: Vite
- Branch Git yang berisi pembaruan: `main`
- Commit terbaru yang sudah di-push: `dbc4fdf` — `Complete wishlist, profile, payment, and shop flows`

## 2. Halaman Utama

| URL | Halaman | Fungsi |
| --- | --- | --- |
| `/` | Katalog | Menjelajah, mencari, memfilter, mengurutkan, melihat detail, menyukai, dan memasukkan barang ke keranjang. |
| `/cart` | Keranjang dan checkout | Mengatur alamat, kurir, barang yang dibeli, serta metode pembayaran. |
| `/profile` | Profil | Mengatur biodata, alamat, rekening pencairan, riwayat pesanan, dan kata sandi. |
| `/store` | Toko Saya | Mengaktifkan toko, mengelola etalase, menerbitkan barang, dan melihat tawaran. |

## 3. Fitur Terbaru

### Wishlist

- Klik ikon hati di katalog untuk menyimpan atau menghapus barang dari daftar disukai.
- Daftar wishlist tersimpan pada `localStorage` dengan key `reloved_wishlist`.
- Tombol hati di header membuka panel wishlist berisi barang, harga, penjual, detail, dan aksi keranjang.
- Sesudah checkout berhasil, ID barang yang dibeli otomatis dihapus dari wishlist dan keranjang.

### Checkout dan pembayaran

- Pilihan pengiriman: reguler, kilat, atau ambil di tempat.
- Pembayaran: COD atau non-tunai.
- Kanal non-tunai: DANA, GoPay, OVO, ShopeePay, LinkAja, Visa, Mastercard, JCB, American Express, serta virtual account BCA, BNI, BRI, dan Mandiri.
- Kanal pembayaran disimpan pada `orders.payment_channel`; kanal COD disimpan kosong.
- Pilihan kanal saat ini dicatat pada pesanan. Integrasi gateway untuk memproses transaksi kartu/e-wallet belum tersedia.

### Profil

- Data profil dan alamat disimpan ke akun melalui endpoint API terproteksi.
- Rekening bank mengikuti validasi project: tepat 16 digit.
- Untuk DANA, GoPay, OVO, ShopeePay, dan LinkAja, kolom berubah menjadi nomor HP 10–13 digit.
- Upload foto profil menerima JPG, PNG, atau WebP sampai 2 MB dan disimpan melalui public storage.
- Kata sandi lama diverifikasi sebelum kata sandi baru disimpan.

### Toko Saya

- Pengguna login dapat mengaktifkan toko dengan nama, kota, dan deskripsi.
- Setelah sukses, halaman `/store` menampilkan dashboard penjual.
- Dashboard memuat etalase produk dan ringkasan toko.
- Penjual dapat menerbitkan produk dengan foto, kategori, kondisi, harga, serta deskripsi.

## 4. API Utama

### Publik

| Method | Endpoint | Fungsi |
| --- | --- | --- |
| `POST` | `/api/register` | Membuat akun. |
| `POST` | `/api/login` | Login dan mengembalikan token Sanctum. |
| `GET` | `/api/products` | Mengambil katalog produk. |
| `GET` | `/api/stats` | Mengambil statistik katalog. |

### Memerlukan Bearer token Sanctum

| Method | Endpoint | Fungsi |
| --- | --- | --- |
| `GET` | `/api/me` | Mengambil profil akun terbaru. |
| `PUT` | `/api/profile` | Menyimpan bagian profil, alamat, rekening, atau foto. |
| `PUT` | `/api/password` | Mengganti kata sandi. |
| `GET` | `/api/orders` | Mengambil riwayat pesanan. |
| `POST` | `/api/checkout` | Membuat pesanan dan menandai produk terjual. |
| `GET` | `/api/wishlist` | Mengambil wishlist sisi API. |
| `POST` | `/api/wishlist/{productId}` | Toggle wishlist sisi API. |
| `GET` | `/api/cart` | Mengambil keranjang sisi API. |
| `POST` | `/api/cart/{productId}` | Menambahkan barang ke keranjang sisi API. |
| `DELETE` | `/api/cart/{id}` | Menghapus barang dari keranjang sisi API. |
| `POST` | `/api/shop/open` | Mengaktifkan toko. |
| `GET` | `/api/shop/dashboard` | Mengambil data dashboard penjual. |
| `POST` | `/api/shop/products` | Menerbitkan produk penjual. |
| `POST` | `/api/offers/{productId}` | Mengirim tawaran harga. |

## 5. Migrasi Tambahan

Commit terbaru menambahkan migrasi berikut:

1. `2026_12_30_120000_add_payment_channel_to_orders_table.php` — kanal pembayaran untuk setiap pesanan.
2. `2026_12_30_121000_add_profile_fields_to_users_table.php` — biodata, alamat, rekening, dan foto profil.
3. `2026_12_30_122000_add_shop_description_to_users_table.php` — deskripsi toko.

Project lokal sudah menjalankan migrasi ini. Setelah temanmu melakukan pull, jalankan `php artisan migrate` pada database lokalnya.

## 6. Menjalankan Project

Pastikan PHP 8.2+, Composer, Node.js/NPM, dan MySQL tersedia.

```bash
git pull origin main
composer install
npm install
```

Siapkan `.env` lokal dan database MySQL. Atur `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, serta `DB_PASSWORD` sesuai mesin masing-masing. Setelah itu:

```bash
php artisan key:generate
php artisan migrate
php artisan storage:link
```

Jalankan backend dan Vite pada dua terminal terpisah:

```bash
php artisan serve
```

```bash
npm run dev
```

Buka `http://127.0.0.1:8000`.

## 7. Catatan Git dan Konfigurasi Lokal

- Pembaruan fitur sudah tersedia di `origin/main` pada commit `dbc4fdf`.
- Perubahan lokal `.env.example` dan `config/database.php` tidak masuk ke commit tersebut. Teman yang pull harus menyiapkan konfigurasi database lokalnya sendiri.
- Jangan membagikan `.env` berisi kredensial database atau `APP_KEY`.
- Untuk menerbitkan foto profil/produk, pastikan `php artisan storage:link` tersedia.

## 8. Pemeriksaan Terakhir

- Route toko terdaftar di Laravel (`/api/shop/open`, `/api/shop/dashboard`, dan `/api/shop/products`).
- Migrasi profil dan deskripsi toko sudah dijalankan pada project lokal.
- `git diff --check` bersih saat pembaruan terakhir.
- Suite test otomatis belum dijalankan.
