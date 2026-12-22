<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Carbon;
use App\Models\User;
use App\Models\Product;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat 5 Akun Penjual (Punya Toko)
        $sellersData = [
            ['name' => 'Raka Pratama', 'email' => 'raka@reloved.id', 'shop_name' => 'Lensa & Ruang'],
            ['name' => 'Nadia Kirana', 'email' => 'nadia@reloved.id', 'shop_name' => 'Atelier JKT'],
            ['name' => 'Bima Santoso', 'email' => 'bima@reloved.id', 'shop_name' => 'Omah Kayu'],
            ['name' => 'Siti Aisyah', 'email' => 'aisyah@reloved.id', 'shop_name' => 'Pustaka Seken'],
            ['name' => 'Clara Wijaya', 'email' => 'clara@reloved.id', 'shop_name' => 'Glow Archive'],
        ];

        $sellers = [];
        foreach ($sellersData as $s) {
            $sellers[] = User::updateOrCreate(
                ['email' => $s['email']],
                [
                    'name' => $s['name'],
                    'shop_name' => $s['shop_name'],
                    'password' => Hash::make('password123'),
                ]
            );
        }

        // 2. Daftar 25 Produk Preloved (5 per kategori)
        $products = [
            // --- FASHION (5) ---
            [
                'seller_idx' => 1,
                'title' => 'Jaket Kulit Oversized Espresso Brown',
                'category' => 'Fashion',
                'condition_grade' => 'Grade A+',
                'condition_score' => 95,
                'condition_notes' => 'Jaket kulit sintetis premium warna espresso, furing mulus, resleting lancar.',
                'price' => 680000,
                'retail_price' => 1350000,
                'city' => 'JAKARTA',
                'image_path' => 'https://images.unsplash.com/photo-1551028719-00167b16eac5?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'seller_idx' => 1,
                'title' => 'Tas Bahu Kulit Motif Klasik Vintage',
                'category' => 'Fashion',
                'condition_grade' => 'Grade A+',
                'condition_score' => 98,
                'condition_notes' => 'Shoulder bag kulit asli kondisi sangat terawat, hardware masih mengilap.',
                'price' => 1250000,
                'retail_price' => 2400000,
                'city' => 'JAKARTA',
                'image_path' => 'https://images.unsplash.com/photo-1584917865442-de89df76afd3?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'seller_idx' => 1,
                'title' => 'Blazer Wool Checkered Beige Size M',
                'category' => 'Fashion',
                'condition_grade' => 'Grade A',
                'condition_score' => 92,
                'condition_notes' => 'Blazer motif kotak-kotak hangat, cocok untuk look kasual maupun kantor.',
                'price' => 340000,
                'retail_price' => 750000,
                'city' => 'BANDUNG',
                'image_path' => 'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'seller_idx' => 4,
                'title' => 'Sepatu Loafers Kulit Hitam EU 39',
                'category' => 'Fashion',
                'condition_grade' => 'Grade A',
                'condition_score' => 94,
                'condition_notes' => 'Loafers klasik pemakaian wajar 3x, sol masih tebal, lengkap dengan box.',
                'price' => 420000,
                'retail_price' => 890000,
                'city' => 'YOGYAKARTA',
                'image_path' => 'https://images.unsplash.com/photo-1549298916-b41d501d3772?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'seller_idx' => 1,
                'title' => 'Kacamata Hitam Frame Tortoise Polarized',
                'category' => 'Fashion',
                'condition_grade' => 'Grade A+',
                'condition_score' => 97,
                'condition_notes' => 'Lensa jernih tanpa baret halus, sudah termasuk hardcase kulit.',
                'price' => 275000,
                'retail_price' => 590000,
                'city' => 'SURABAYA',
                'image_path' => 'https://images.unsplash.com/photo-1511499767150-a48a237f0083?auto=format&fit=crop&w=600&q=80',
            ],

            // --- ELEKTRONIK (5) ---
            [
                'seller_idx' => 0,
                'title' => 'Kamera Mirrorless X-T20 Silver Kit 16-50mm',
                'category' => 'Elektronik',
                'condition_grade' => 'Grade A+',
                'condition_score' => 98,
                'condition_notes' => 'Sensor bersih, shutter count rendah, lengkap charger dan strap kulit.',
                'price' => 5450000,
                'retail_price' => 8900000,
                'city' => 'BANDUNG',
                'image_path' => 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'seller_idx' => 0,
                'title' => 'Turntable Vinyl Player Retro + 2 Piringan Hitam',
                'category' => 'Elektronik',
                'condition_grade' => 'Grade A',
                'condition_score' => 92,
                'condition_notes' => 'Pemutar piringan hitam normal jaya, bonus 2 vinyl jazz klasik.',
                'price' => 1650000,
                'retail_price' => 2800000,
                'city' => 'JAKARTA',
                'image_path' => 'https://images.unsplash.com/photo-1603048588665-791ca8aea617?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'seller_idx' => 0,
                'title' => 'Mechanical Keyboard Custom Keycaps 75%',
                'category' => 'Elektronik',
                'condition_grade' => 'Grade A+',
                'condition_score' => 97,
                'condition_notes' => 'Switch linear halus, koneksi wireless & kabel, keycaps PBT tebal.',
                'price' => 950000,
                'retail_price' => 1650000,
                'city' => 'SURABAYA',
                'image_path' => 'https://images.unsplash.com/photo-1595225476474-87563907a212?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'seller_idx' => 0,
                'title' => 'Headphone Wireless Over-Ear Noise Cancelling',
                'category' => 'Elektronik',
                'condition_grade' => 'Grade A+',
                'condition_score' => 96,
                'condition_notes' => 'Ear pad empuk tidak mengelupas, baterai awet, suara jernih.',
                'price' => 1450000,
                'retail_price' => 2900000,
                'city' => 'JAKARTA',
                'image_path' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'seller_idx' => 2,
                'title' => 'Kamera Polaroid Instax Mini Cream Edition',
                'category' => 'Elektronik',
                'condition_grade' => 'Grade A+',
                'condition_score' => 99,
                'condition_notes' => 'Pemakaian hanya saat liburan sekali, flash & lensa aman 100%.',
                'price' => 780000,
                'retail_price' => 1350000,
                'city' => 'YOGYAKARTA',
                'image_path' => 'https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f?auto=format&fit=crop&w=600&q=80',
            ],

            // --- FURNITUR (5) ---
            [
                'seller_idx' => 2,
                'title' => 'Kursi Aksen Rotan & Kayu Jati Mid-Century',
                'category' => 'Furnitur',
                'condition_grade' => 'Grade A+',
                'condition_score' => 98,
                'condition_notes' => 'Kayu jati solid finishing matte, anyaman rotan rapi dan kokoh.',
                'price' => 890000,
                'retail_price' => 1750000,
                'city' => 'YOGYAKARTA',
                'image_path' => 'https://images.unsplash.com/photo-1592078615290-033ee584e267?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'seller_idx' => 2,
                'title' => 'Lampu Meja Arsitek Minimalis Matte Black',
                'category' => 'Furnitur',
                'condition_grade' => 'Grade A+',
                'condition_score' => 96,
                'condition_notes' => 'Lampu meja estetik, engsel fleksibel, sudah termasuk bohlam warm white.',
                'price' => 320000,
                'retail_price' => 650000,
                'city' => 'BANDUNG',
                'image_path' => 'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'seller_idx' => 2,
                'title' => 'Meja Kopi Bundar Kayu Oak Minimalis',
                'category' => 'Furnitur',
                'condition_grade' => 'Grade A',
                'condition_score' => 93,
                'condition_notes' => 'Diameter 60cm, cocok untuk sudut ruang tamu atau kamar kos estetik.',
                'price' => 650000,
                'retail_price' => 1250000,
                'city' => 'JAKARTA',
                'image_path' => 'https://images.unsplash.com/photo-1532372320572-cda25653a26d?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'seller_idx' => 2,
                'title' => 'Vas Keramik Terracotta Handmade Set (2 Pcs)',
                'category' => 'Furnitur',
                'condition_grade' => 'Grade A+',
                'condition_score' => 98,
                'condition_notes' => 'Dekorasi meja tanpa retak atau gompal, tekstur matte natural.',
                'price' => 195000,
                'retail_price' => 380000,
                'city' => 'YOGYAKARTA',
                'image_path' => 'https://images.unsplash.com/photo-1578500494198-246f612d3b3d?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'seller_idx' => 1,
                'title' => 'Cermin Dinding Oval Frame Kayu Walnut',
                'category' => 'Furnitur',
                'condition_grade' => 'Grade A+',
                'condition_score' => 95,
                'condition_notes' => 'Kaca bening tanpa bercak jamur, bingkai kayu halus siap gantung.',
                'price' => 410000,
                'retail_price' => 820000,
                'city' => 'SURABAYA',
                'image_path' => 'https://images.unsplash.com/photo-1618220179428-22790b461013?auto=format&fit=crop&w=600&q=80',
            ],

            // --- BUKU & ATK (5) ---
            [
                'seller_idx' => 3,
                'title' => 'Buku Seni, Desain & Arsitektur Edisi Kolektor',
                'category' => 'Buku & ATK',
                'condition_grade' => 'Grade A+',
                'condition_score' => 98,
                'condition_notes' => 'Hardcover mulus, halaman lengkap dan bersih tanpa coretan.',
                'price' => 240000,
                'retail_price' => 480000,
                'city' => 'YOGYAKARTA',
                'image_path' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'seller_idx' => 3,
                'title' => 'Novel Puisi "Milk and Honey" Softcover Original',
                'category' => 'Buku & ATK',
                'condition_grade' => 'Grade A+',
                'condition_score' => 97,
                'condition_notes' => 'Edisi bahasa Inggris original, punggung buku tidak patah.',
                'price' => 95000,
                'retail_price' => 195000,
                'city' => 'BANDUNG',
                'image_path' => 'https://images.unsplash.com/photo-1512820790803-83ca734da794?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'seller_idx' => 3,
                'title' => 'Fountain Pen Vintage Brass + Tinta Hitam',
                'category' => 'Buku & ATK',
                'condition_grade' => 'Grade A',
                'condition_score' => 94,
                'condition_notes' => 'Nib halus ukuran F, tinta masih 80%, cocok untuk journaling.',
                'price' => 285000,
                'retail_price' => 550000,
                'city' => 'JAKARTA',
                'image_path' => 'https://images.unsplash.com/photo-1583485088034-697b5bc54ccd?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'seller_idx' => 3,
                'title' => 'Bundle 3 Buku Pengembangan Diri Best Seller',
                'category' => 'Buku & ATK',
                'condition_grade' => 'Grade A',
                'condition_score' => 93,
                'condition_notes' => 'Paket hemat 3 buku original bekas baca sendiri, masih sangat rapi.',
                'price' => 175000,
                'retail_price' => 360000,
                'city' => 'YOGYAKARTA',
                'image_path' => 'https://images.unsplash.com/photo-1495446815901-a7297e633e8d?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'seller_idx' => 3,
                'title' => 'Journal Notebook Kulit Refillable A5',
                'category' => 'Buku & ATK',
                'condition_grade' => 'Grade A+',
                'condition_score' => 99,
                'condition_notes' => 'Belum terpakai, isi kertas polos cream 100gsm ramah fountain pen.',
                'price' => 120000,
                'retail_price' => 235000,
                'city' => 'BANDUNG',
                'image_path' => 'https://images.unsplash.com/photo-1531346878377-a5be20888e57?auto=format&fit=crop&w=600&q=80',
            ],

            // --- SKINCARE & MAKE-UP (5) ---
            [
                'seller_idx' => 4,
                'title' => 'Parfum Niche Floral Woody EDP 50ml (Isi 85%)',
                'category' => 'Skincare & Make-up',
                'condition_grade' => 'Grade A+',
                'condition_score' => 98,
                'condition_notes' => 'Original 100%, disimpan di tempat sejuk, batch code jelas.',
                'price' => 590000,
                'retail_price' => 1150000,
                'city' => 'JAKARTA',
                'image_path' => 'https://images.unsplash.com/photo-1541643600914-78b084683601?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'seller_idx' => 4,
                'title' => 'Eyeshadow Palette Neutral Warm Tone (Swatch 1x)',
                'category' => 'Skincare & Make-up',
                'condition_grade' => 'Grade A+',
                'condition_score' => 96,
                'condition_notes' => 'Cuma di-swatch 1x di tangan, sudah disanitasi, lengkap dengan box.',
                'price' => 230000,
                'retail_price' => 450000,
                'city' => 'BANDUNG',
                'image_path' => 'https://images.unsplash.com/photo-1512496015851-a90fb38ba796?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'seller_idx' => 4,
                'title' => 'Serum Hydrating Niacinamide 30ml (Segel Baru)',
                'category' => 'Skincare & Make-up',
                'condition_grade' => 'Grade A+',
                'condition_score' => 100,
                'condition_notes' => 'Stok berlebih belum dibuka segel, expired masih jauh 2028.',
                'price' => 115000,
                'retail_price' => 210000,
                'city' => 'SURABAYA',
                'image_path' => 'https://images.unsplash.com/photo-1620916566398-39f1143ab7be?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'seller_idx' => 4,
                'title' => 'Lip Tint Velvet Rosewood Shade (Pre-loved 90%)',
                'category' => 'Skincare & Make-up',
                'condition_grade' => 'Grade A',
                'condition_score' => 95,
                'condition_notes' => 'Warna salah beli kurang cocok di undertone, baru dipakai tipis 2x.',
                'price' => 75000,
                'retail_price' => 150000,
                'city' => 'YOGYAKARTA',
                'image_path' => 'https://images.unsplash.com/photo-1586495777744-4413f21062fa?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'seller_idx' => 4,
                'title' => 'Makeup Brush Set 8 Pcs + Pouch Kanvas',
                'category' => 'Skincare & Make-up',
                'condition_grade' => 'Grade A+',
                'condition_score' => 97,
                'condition_notes' => 'Bulu sintetis super lembut, sudah dicuci bersih dan dikeringkan.',
                'price' => 145000,
                'retail_price' => 290000,
                'city' => 'JAKARTA',
                'image_path' => 'https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?auto=format&fit=crop&w=600&q=80',
            ],
        ];

        $now = Carbon::now();
        foreach ($products as $index => $p) {
            $seller = $sellers[$p['seller_idx']];
            $timestamp = $now->copy()->subHours((count($products) - $index) * 3);

            Product::updateOrCreate(
                [
                    'title' => $p['title'],
                    'user_id' => $seller->id,
                ],
                [
                    'category' => $p['category'],
                    'condition_grade' => $p['condition_grade'],
                    'condition_score' => $p['condition_score'],
                    'condition_notes' => $p['condition_notes'],
                    'price' => $p['price'],
                    'retail_price' => $p['retail_price'],
                    'city' => $p['city'],
                    'status' => 'available',
                    'image_path' => $p['image_path'],
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ]
            );
        }
    }
}