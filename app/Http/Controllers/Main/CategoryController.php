<?php

namespace App\Http\Controllers\Main;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;

class CategoryController extends Controller
{
    public function index(Request $req)
    {
        $query = Category::where('is_active', true);
        if ($req->has('q') && $req->q != null)
            $query->where('name', 'like', '%' . $req->q . '%');

        $categories = $query->get();
        return view("app.main.category.index", compact("categories"));
    }

    public function detail(Request $req, $id)
    {
        $category = Category::findOrFail($id);
        $products = Product::where('category_id', $id)
            ->where('is_active', true)
            ->paginate(12);

        return view("app.main.category.detail", compact("category", "products"));
    }
}
