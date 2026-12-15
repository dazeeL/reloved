<?php
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\InteractionController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ShopController;
use Illuminate\Support\Facades\Route;

// Public (Guest Mode)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/products', [ProductController::class, 'index']);

// Protected (Laravel Sanctum Token)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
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
});