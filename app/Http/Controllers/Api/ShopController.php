<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Offer;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function openShop(Request $request)
    {
        $data = $request->validate([
            'shop_name' => ['required', 'string', 'max:80'],
            'city' => ['required', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:500'],
            'shop_bank' => ['nullable', 'string', 'max:50'],
            'shop_account_number' => ['nullable', 'string', 'max:50'],
        ]);

        $user = $request->user();
        $user->update([
            'is_seller' => true,
            'shop_name' => $data['shop_name'],
            'shop_description' => $data['description'] ?? null,
            'city' => $data['city'],
            'shop_bank' => $data['shop_bank'] ?? 'BCA',
            'shop_account_number' => $data['shop_account_number'] ?? '0000000000',
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Toko berhasil diaktifkan!',
            'user' => $user->fresh(),
        ]);
    }

    public function myShopDashboard(Request $request)
    {
        $user = $request->user();
        $products = Product::where('user_id', $user->id)->latest()->get();
        $offers = Offer::with(['product', 'buyer:id,name'])
            ->whereHas('product', fn ($q) => $q->where('user_id', $user->id))
            ->latest()
            ->get();

        return response()->json([
            'status' => 'success',
            'user' => $user,
            'products' => $products,
            'offers' => $offers,
        ]);
    }

    public function storeProduct(Request $request)
    {
        if (!$request->user()->is_seller) {
            return response()->json([
                'status' => 'error',
                'message' => 'Aktifkan fitur Toko Saya dulu',
            ], 403);
        }

        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:80'],
            'condition_grade' => ['required', 'string', 'max:80'],
            'condition_score' => ['nullable', 'integer', 'min:50', 'max:100'],
            'condition_notes' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:1000'],
            'retail_price' => ['nullable', 'numeric'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'image_path' => ['nullable', 'string', 'max:500'],
        ]);

        $imagePath = $data['image_path'] ?? null;
        if ($request->hasFile('image')) {
            $imagePath = '/storage/' . $request->file('image')->store('products', 'public');
        }

        $notes = $data['condition_notes'] ?? $data['description'] ?? 'Kondisi terawat sesuai deskripsi.';
        $score = $data['condition_score'] ?? (str_contains($data['condition_grade'], '98') ? 98 : 92);

        $product = Product::create([
            'user_id' => $request->user()->id,
            'title' => $data['title'],
            'category' => $data['category'],
            'condition_grade' => $data['condition_grade'],
            'condition_score' => $score,
            'condition_notes' => $notes,
            'price' => $data['price'],
            'retail_price' => $data['retail_price'] ?? $data['price'],
            'city' => $request->user()->city ?? 'Bandung',
            'image_path' => $imagePath,
            'status' => 'available',
        ]);

        return response()->json([
            'status' => 'success',
            'data' => $product,
        ], 201);
    }
}
