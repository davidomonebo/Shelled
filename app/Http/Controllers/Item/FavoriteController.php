<?php

namespace App\Http\Controllers\Item;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Favorite;
use App\Models\Product;

class FavoriteController extends Controller
{
    public function index(Request $req)
    {
        $favorites = $req->user()->favorites()->with('product')->get();
        return view("app.item.like", compact('favorites'));
    }

    public function add(Request $req)
    {
        $req->validate(['product_id' => 'required|exists:products,id']);

        $product = Product::findOrFail($req->product_id);
        $favorite = $req->user()->favorites()->where('product_id', $product->id)->first();

        if (!$favorite) {
            $favorite = $req->user()->favorites()->create([
                'product_id' => $product->id,
            ]);
        }

        $favoritesCount = $req->user()->favorites()->count();
        $message = 'Product added to favorites.';

        if ($req->expectsJson() || $req->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'favorites_count' => $favoritesCount,
                'favorite_item' => [
                    'id' => $favorite->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name
                ]
            ]);
        }

        return back()->with('success', $message);
    }

    public function remove(Request $req, Favorite $favorite)
    {
        if ($favorite->user_id !== $req->user()->id) {
            $errorMessage = 'You are not authorized to remove this item.';

            if ($req->expectsJson() || $req->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $errorMessage
                ], 403);
            }

            return back()->with('error', $errorMessage);
        }

        $favorite->delete();
        $favoritesCount = $req->user()->favorites()->count();
        $message = 'Product removed from favorites.';

        if ($req->expectsJson() || $req->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'favorites_count' => $favoritesCount,
                'removed_item_id' => $favorite->id
            ]);
        }

        return back()->with('success', $message);
    }

    public function clear(Request $req)
    {
        $req->user()->favorites()->delete();
        $message = 'All favorites cleared.';

        if ($req->expectsJson() || $req->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'favorites_count' => 0
            ]);
        }

        return back()->with('success', $message);
    }
}
