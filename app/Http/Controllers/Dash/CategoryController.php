<?php

namespace App\Http\Controllers\Dash;

use App\Http\Controllers\Controller;
use App\Http\Requests\DashCategoryStoreRequest;
use App\Http\Requests\DashCategoryUpdateRequest;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $req)
    {
        $query = Category::query();

        if ($req->has('q') && $req->q != null) {
            $query->where('name', 'like', '%' . $req->q . '%');
        }

        $categories = $query->latest()->paginate(10);

        return view('app.dash.category.index', compact('categories'));
    }

    public function create()
    {
        return view('app.dash.category.create');
    }

    public function store(DashCategoryStoreRequest $request)
    {
        Category::create($request->validated());

        return redirect()->route('admin.category.index')->with('success', 'Category created successfully.');
    }

    public function show(Category $category)
    {
        return view('app.dash.category.show', compact('category'));
    }

    public function edit(Category $category)
    {
        return view('app.dash.category.edit', compact('category'));
    }

    public function update(DashCategoryUpdateRequest $request, Category $category)
    {
        $category->update($request->validated());

        return redirect()->route('admin.category.index')->with('success', 'Category updated successfully.');
    }

    public function toggleActiveStatus(Category $category)
    {
        $category->is_active = !$category->is_active;
        $category->save();

        $status = $category->is_active ? 'activated' : 'deactivated';

        return redirect()->route('admin.category.index')->with('success', "Category {$category->name} has been {$status}.");
    }

    public function destroy(Category $category)
    {
        return $this->toggleActiveStatus($category);
    }
}
