<?php

namespace App\Http\Controllers\Dash;

use App\Http\Controllers\Controller;
use App\Http\Requests\DashProductStoreRequest;
use App\Http\Requests\DashProductUpdateRequest;
use App\Models\Category;
use App\Models\Product;
use App\Services\S3UploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    protected $s3UploadService;

    public function __construct(S3UploadService $s3UploadService)
    {
        $this->s3UploadService = $s3UploadService;
    }

    public function index(Request $req)
    {
        $query = Product::with('category');

        if ($req->has('q') && $req->q != null) {
            $query->where('name', 'like', '%' . $req->q . '%')
                ->orWhere('description', 'like', '%' . $req->q . '%');
        }

        $products = $query->latest()->paginate(10);

        return view('app.dash.product.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('app.dash.product.create', compact('categories'));
    }

    public function store(DashProductStoreRequest $request)
    {
        $product = Product::create($request->validated());

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $url = $this->s3UploadService->uploadFile($image, 'product-images');
                $product->productImages()->create(['image_path' => $url]);
            }
        }

        return redirect()->route('admin.product.index')->with('success', 'Product created successfully.');
    }

    public function show(Product $product)
    {
        $product->load('category', 'productImages');
        return view('app.dash.product.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        $product->load('productImages');
        return view('app.dash.product.edit', compact('product', 'categories'));
    }

    public function update(DashProductUpdateRequest $request, Product $product)
    {
        $product->update($request->validated());

        // Handle new images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $url = $this->s3UploadService->uploadFile($image, 'product-images');
                $product->productImages()->create(['image_path' => $url]);
            }
        }

        // Handle existing images (delete if not in existing_images array)
        if ($request->has('existing_images')) {
            $product->productImages()->whereNotIn('id', $request->existing_images)->each(function ($image) {
                $this->s3UploadService->deleteFile($image->image_path);
                $image->delete();
            });
        } else {
            // If no existing_images are sent, delete all existing images
            $product->productImages->each(function ($image) {
                $this->s3UploadService->deleteFile($image->image_path);
                $image->delete();
            });
        }

        return redirect()->route('admin.product.index')->with('success', 'Product updated successfully.');
    }

    public function toggleActiveStatus(Product $product)
    {
        $product->is_active = !$product->is_active;
        $product->save();

        $status = $product->is_active ? 'activated' : 'deactivated';

        return redirect()->route('admin.product.index')->with('success', "Product {$product->name} has been {$status}.");
    }

    public function destroy(Product $product)
    {
        return $this->toggleActiveStatus($product);
    }
}
