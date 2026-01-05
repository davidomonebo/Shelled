<?php

namespace App\Http\Controllers\Main;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;

class HomeController extends Controller
{
    public function index(Request $req)
    {
        $baseProductQuery = Product::where('is_active', true);
        $categories = Category::where('is_active', true)->get();

        if (Auth::check()) {
            $baseProductQuery->with(['favorites' => function ($query) {
                $query->where('user_id', Auth::id());
            }]);
        }

        $newlyArrivedProducts = (clone $baseProductQuery)
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();

        $mostPurchasedProducts = (clone $baseProductQuery)
            ->withCount('orderItems')
            ->orderBy('order_items_count', 'desc')
            ->limit(20)
            ->get();

        $topRatedProducts = (clone $baseProductQuery)
            ->withAvg('ratings', 'score')
            ->orderBy('ratings_avg_score', 'desc')
            ->limit(20)
            ->get();

        return view('app.main.index', compact(
            'mostPurchasedProducts',
            'newlyArrivedProducts',
            'topRatedProducts',
            'categories',
        ));
    }
}
