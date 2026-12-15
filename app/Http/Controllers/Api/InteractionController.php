<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Offer;
use App\Models\Order;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class InteractionController extends Controller {
    public function toggleLove(Request $request,$productId) {
        $userId =$request->user()->id;
        $existing = Wishlist::where('user_id', $userId)->where('product_id',$productId)->first();
        if ($existing) {$existing->delete();
            return response()->json(['status' => 'removed']);
        }
        Wishlist::create(['user_id' => $userId, 'product_id' =>$productId]);
        return response()->json(['status' => 'added']);
    }

    public function getWishlist(Request $request) {
        return response()->json(['status' => 'success', 'data' => Wishlist::with('product.seller')->where('user_id', $request->user()->id)->get()]);
    }

    public function addToCart(Request $request,$productId) {
        $product = Product::findOrFail($productId);
        if ($product->status === 'sold') { return response()->json(['status' => 'error', 'message' => 'Barang sudah terjual'], 400); }$cart = Cart::firstOrCreate(
            ['user_id' => $request->user()->id, 'product_id' =>$productId],
            ['agreed_price' => $request->agreed_price ?? $product->price]
        );
        return response()->json(['status' => 'success', 'data' => $cart]);
    }

    public function getCart(Request $request) {
        return response()->json(['status' => 'success', 'data' => Cart::with('product.seller')->where('user_id', $request->user()->id)->get()]);
    }

    public function removeCart(Request $request,$id) {
        Cart::where('user_id', $request->user()->id)->where('id',$id)->delete();
        return response()->json(['status' => 'success']);
    }

    public function sendOffer(Request $request,$productId) {
        $request->validate(['offer_price' => 'required\vert{}numeric\vert{}min:1000']);$offer = Offer::create([
            'product_id' => $productId,
            'buyer_id' => $request->user()->id,
            'offer_price' => $request->offer_price,
            'status' => 'pending'
        ]);
        return response()->json(['status' => 'success', 'data' => $offer]);
    }

    public function checkout(Request $request) {
        $userId =$request->user()->id;
        $cartItems = Cart::with('product')->where('user_id',$userId)->get();
        if ($cartItems->isEmpty()) return response()->json(['status' => 'error', 'message' => 'Keranjang kosong'], 400);

        foreach ($cartItems as$item) {
            if ($item->product->status === 'available') {
                Order::create([
                    'invoice_code' => 'INV-' . strtoupper(Str::random(8)),
                    'buyer_id' => $userId,
                    'product_id' => $item->product_id,
                    'total_paid' => $item->agreed_price,
                ]);
                $item->product->update(['status' => 'sold']);
            }
        }
        Cart::where('user_id', $userId)->delete();
        return response()->json(['status' => 'success', 'message' => 'Checkout berhasil!']);
    }
}