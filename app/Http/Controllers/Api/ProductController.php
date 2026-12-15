<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller {
    public function index(Request $request) {$query = Product::with('seller:id,name,shop_name,city');
        if ($request->filled('category') &&$request->category !== 'ALL') {
            $query->where('category',$request->category);
        }
        if ($request->filled('condition')) {
            $query->where('condition_grade',$request->condition);
        }
        if ($request->filled('search')) {$query->where(function ($q) use ($request) {
                $q->where('title', 'like', "\%{$request->search}%")
                  ->orWhere('city', 'like', "%{$request->search}%");
            });
        }
        if ($request->sort === 'price-asc')$query->orderBy('price', 'asc');
        elseif ($request->sort === 'price-desc')$query->orderBy('price', 'desc');
        else $query->latest();

        return response()->json(['status' => 'success', 'data' => $query->get()]);
    }
}