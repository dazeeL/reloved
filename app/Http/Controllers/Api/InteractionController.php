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

    public function myOrders(Request $request) {
        $orders = Order::with('product:id,title,image_path')
            ->where('buyer_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json(['status' => 'success', 'data' => $orders]);
    }

    public function removeCart(Request $request,$id) {
        Cart::where('user_id', $request->user()->id)->where('id',$id)->delete();
        return response()->json(['status' => 'success']);
    }

    public function sendOffer(Request $request,$productId) {
        $request->validate(['offer_price' => 'required|numeric|min:1000']);
        Product::findOrFail($productId);
        $offer = Offer::create([
            'product_id' => $productId,
            'buyer_id' => $request->user()->id,
            'offer_price' => $request->offer_price,
            'status' => 'pending'
        ]);
        return response()->json(['status' => 'success', 'data' => $offer]);
    }

       public function checkout(Request $request) {
        $data = $request->validate([
            'product_ids' => 'required|array|min:1',
            'product_ids.*' => 'integer|distinct',
            'recipient_name' => 'required|string|max:100',
            'recipient_phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'postal_code' => 'required|digits:5',
            'shipping' => 'required|in:reguler,kilat,ambil',
            'payment_method' => 'required|in:cod,non_tunai',
            'payment_channel' => 'required_if:payment_method,non_tunai|nullable|in:dana,gopay,ovo,shopeepay,linkaja,visa,mastercard,jcb,amex,va_bca,va_bni,va_bri,va_mandiri',
        ]);
        $userId = $request->user()->id;
        

        return \DB::transaction(function () use ($data, $userId) {
            $products = Product::whereIn('id', $data['product_ids'])
                ->where('status', 'available')->lockForUpdate()->get();

            if ($products->count() !== count($data['product_ids'])) {
                return response()->json(['message' => 'Maaf, ada barang yang sudah habis.'], 409);
            }

            $nego = Cart::where('user_id', $userId)->pluck('agreed_price', 'product_id');
            $ongkir = ['reguler' => 18000, 'kilat' => 32000, 'ambil' => 0][$data['shipping']];

            foreach ($products->values() as $i => $product) {
                Order::create([
                    'invoice_code' => 'INV-' . strtoupper(Str::random(8)),
                    'buyer_id' => $userId,
                    'product_id' => $product->id,
                    'total_paid' => ($nego[$product->id] ?? $product->price) + ($i === 0 ? $ongkir : 0),
                    'address' => "{$data['recipient_name']}, {$data['recipient_phone']}, {$data['address']}, {$data['city']} {$data['postal_code']}",
                    'payment_method' => $data['payment_method'],
                    'payment_channel' => $data['payment_method'] === 'non_tunai' ? $data['payment_channel'] : null,
                ]);
                $product->update(['status' => 'sold']);
            }

            Cart::where('user_id', $userId)->whereIn('product_id', $data['product_ids'])->delete();
            return response()->json(['status' => 'success', 'message' => 'Checkout berhasil!'], 201);
        });
    }
}
