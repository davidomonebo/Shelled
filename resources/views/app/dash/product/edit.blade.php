@extends('layouts.dash.index')

@section('title', 'Edit Product')

@section('content')
    @include('partials.secondary.banner', [
        'class' => 'p-0',
        'title' => 'Edit Product: ' . $product->name,
        'action_label' => 'Back to Products',
        'action_href' => route('admin.product.index'),
    ])

    <section
        class="container mx-auto flex flex-col gap-6 rounded-xl border border-slate-200 bg-white p-6 md:p-8 shadow-sm flex-1">
        <h1 class="text-3xl font-bold text-slate-800 mb-4">Edit Product: {{ $product->name }}</h1>

        <div class="bg-slate-50 p-6 rounded-lg border">
            <h2 class="text-xl font-semibold text-slate-700 mb-4">Basic Information</h2>
            <form action="{{ route('admin.product.update', $product) }}" method="POST" enctype="multipart/form-data"
                class="flex flex-col gap-6">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700 mb-2">Product Name</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" required
                        class="block w-full px-4 py-3 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-base">
                    @error('name')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="summary" class="block text-sm font-medium text-slate-700 mb-2">Summary</label>
                    <textarea name="summary" id="summary" rows="4" required
                        class="block w-full px-4 py-3 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-base">{{ old('summary', $product->summary) }}</textarea>
                    @error('summary')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-slate-700 mb-2">Description
                        (Markdown)</label>
                    <textarea name="description" id="description" rows="8"
                        class="block w-full px-4 py-3 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-base">{{ old('description', $product->description) }}</textarea>
                    @error('description')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
        </div>

        <div class="bg-slate-50 p-6 rounded-lg border">
            <h2 class="text-xl font-semibold text-slate-700 mb-4">Pricing & Inventory</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label for="price" class="block text-sm font-medium text-slate-700 mb-2">Price</label>
                    <input type="number" name="price" id="price" value="{{ old('price', $product->price) }}"
                        step="0.01" required
                        class="block w-full px-4 py-3 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-base">
                    @error('price')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="stock" class="block text-sm font-medium text-slate-700 mb-2">Stock</label>
                    <input type="number" name="stock" id="stock" value="{{ old('stock', $product->stock) }}"
                        required
                        class="block w-full px-4 py-3 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-base">
                    @error('stock')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="category_id" class="block text-sm font-medium text-slate-700 mb-2">Category</label>
                    <select name="category_id" id="category_id" required
                        class="block w-full px-4 py-3 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-base">
                        <option value="">Select Category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <div class="bg-slate-50 p-6 rounded-lg border">
            <h2 class="text-xl font-semibold text-slate-700 mb-4">Status & Media</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="is_active" class="block text-sm font-medium text-slate-700 mb-2">Status</label>
                    <select name="is_active" id="is_active" required
                        class="block w-full px-4 py-3 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-base">
                        <option value="1" {{ old('is_active', $product->is_active) == '1' ? 'selected' : '' }}>Active
                        </option>
                        <option value="0" {{ old('is_active', $product->is_active) == '0' ? 'selected' : '' }}>
                            Inactive</option>
                    </select>
                    @error('is_active')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="images" class="block text-sm font-medium text-slate-700 mb-2">Add New Images</label>
                    <input type="file" name="images[]" id="images" multiple
                        class="block w-full px-4 py-3 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-base">
                    @error('images')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    @error('images.* ')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700">Current Images</label>
                <div class="mt-2 flex flex-wrap gap-2">
                    @foreach ($product->productImages as $image)
                        <div class="relative w-24 h-24 border border-slate-300 rounded-lg overflow-hidden">
                            <img src="{{ $image->image_path }}" alt="Product Image" class="w-full h-full object-cover">
                            <input type="hidden" name="existing_images[]" value="{{ $image->id }}">
                            <button type="button"
                                class="absolute top-0 right-0 bg-red-500 text-white rounded-full p-1 text-xs remove-image-btn"
                                data-image-id="{{ $image->id }}">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="flex justify-end pt-4">
            <button type="submit"
                class="rounded-lg bg-indigo-600 px-6 py-3 text-white font-medium transition-colors hover:bg-indigo-700">
                Update Product
            </button>
        </div>
        </form>
    </section>
@endsection

@section('script')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.remove-image-btn').forEach(button => {
                button.addEventListener('click', function() {
                    if (confirm('Are you sure you want to remove this image?')) {
                        this.closest('div').remove();
                    }
                });
            });

            // Initialize EasyMDE markdown editor
            if (typeof EasyMDE !== 'undefined') {
                const easyMDE = new EasyMDE({
                    element: document.getElementById('description'),
                    spellChecker: false,
                    status: false,
                    toolbar: ["bold", "italic", "heading", "|", "quote", "unordered-list", "ordered-list",
                        "|", "link", "image", "|", "preview", "side-by-side", "fullscreen", "|", "guide"
                    ]
                });
            }
        });
    </script>
@endsection
