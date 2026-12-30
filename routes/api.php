<?php
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\InteractionController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\ShopController;
use Illuminate\Support\Facades\Route;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Public (Guest Mode)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/products', [ProductController::class, 'index']);


// Protected (Laravel Sanctum Token)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::put('/profile', [ProfileController::class, 'update']);
    Route::put('/password', [ProfileController::class, 'updatePassword']);
    Route::get('/wishlist', [InteractionController::class, 'getWishlist']);
    Route::post('/wishlist/{productId}', [InteractionController::class, 'toggleLove']);
    Route::get('/cart', [InteractionController::class, 'getCart']);
    Route::post('/cart/{productId}', [InteractionController::class, 'addToCart']);
    Route::delete('/cart/{id}', [InteractionController::class, 'removeCart']);
    Route::post('/checkout', [InteractionController::class, 'checkout']);
    Route::post('/offers/{productId}', [InteractionController::class, 'sendOffer']);
    Route::post('/shop/open', [ShopController::class, 'openShop']);
    Route::get('/shop/dashboard', [ShopController::class, 'myShopDashboard']);
    Route::post('/shop/products', [ShopController::class, 'storeProduct']);
    Route::get('/orders', [InteractionController::class, 'myOrders']);
    
});

Route::get('/stats', function () {
    // 1. Jumlah barang (yang tersedia / belum terjual)
    $totalProducts = Product::when(
        Schema::hasColumn('products', 'status'),
        fn ($q) => $q->where('status', 'available')
    )->count();

    // 2. Jumlah transaksi berhasil (menyesuaikan jika tabel orders sudah ada)
    $totalTransactions = 0;
    if (Schema::hasTable('orders')) {
        $totalTransactions = DB::table('orders')->count();
    }

    // 3. Rata-rata kondisi fisik
    $avgCondition = 0;
    if (Schema::hasColumn('products', 'condition_score')) {
        // Jika punya kolom angka condition_score (mis. 95)
        $avgCondition = round((float) Product::avg('condition_score'), 1);
    } elseif (Schema::hasColumn('products', 'condition_grade')) {
        // Jika formatnya string seperti "Grade A+ (98%)"
        $scores = Product::pluck('condition_grade')
            ->map(function ($grade) {
                preg_match('/(\d+)\s*%/', (string) $grade, $matches);
                return isset($matches[1]) ? (int) $matches[1] : null;
            })
            ->filter();
        $avgCondition = $scores->count() > 0 ? round($scores->avg(), 1) : 0;
    }

    // 4. Jumlah penjual yang punya toko
    $totalSellers = User::when(
        Schema::hasColumn('users', 'shop_name'),
        fn ($q) => $q->whereNotNull('shop_name')->where('shop_name', '!=', ''),
        fn ($q) => Schema::hasColumn('users', 'is_seller')
            ? $q->where('is_seller', true)
            : $q
    )->count();

    return response()->json([
        'total_products' => $totalProducts,
        'total_transactions' => $totalTransactions,
        'avg_condition' => $avgCondition,
        'total_sellers' => $totalSellers,
    ]);
});
