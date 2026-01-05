<?php

namespace App\Http\Controllers\Main;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index(Request $req)
    {
        $query = Product::where('is_active', true);

        if (Auth::check()) {
            $query->with(['favorites' => function ($query) {
                $query->where('user_id', Auth::id());
            }]);
        }

        if ($req->has('q') && $req->q != null) {
            $query->where('name', 'like', '%' . $req->q . '%')
                ->orWhere('description', 'like', '%' . $req->q . '%');
        }

        $products = $query->paginate(12);

        return view("app.main.product.index", compact("products"));
    }

    public function detail(Request $req, $id)
    {
        $product = Product::findOrFail($id);

        $ratings = $product->ratings()->paginate(5);

        $relatedProductsQuery = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id);

        if (Auth::check()) {
            $relatedProductsQuery->with(['favorites' => function ($query) {
                $query->where('user_id', Auth::id());
            }]);
        }

        $relatedProducts = $relatedProductsQuery->limit(4)->get();

        // Calculate available quantity for authenticated users
        $availableQuantity = $product->stock;
        if (Auth::check()) {
            $cartItem = \App\Models\CartItem::where('product_id', $product->id)
                ->where('user_id', Auth::id())
                ->first();
            $currentCartQuantity = $cartItem ? $cartItem->quantity : 0;
            $availableQuantity = $product->stock - $currentCartQuantity;
        }

        return view("app.main.product.detail", compact("product", "ratings", "relatedProducts", "availableQuantity"));
    }
}
