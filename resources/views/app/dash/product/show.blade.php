@extends('layouts.dash.index')

@section('title', 'Product Details')

@section('content')
    @include('partials.secondary.banner', [
        'class' => 'p-0',
        'title' => 'Product: ' . $product->name,
        'action_label' => 'Back to Products',
        'action_href' => route('admin.product.index'),
    ])

    <section class="container mx-auto px-4 py-8 flex flex-col gap-6 bg-white p-6 rounded-lg border border-gray-100">
        <h2 class="text-2xl font-bold text-gray-900">Product Information</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <p class="text-gray-600 font-semibold">ID:</p>
                <p class="text-gray-900">{{ $product->id }}</p>
            </div>
            <div>
                <p class="text-gray-600 font-semibold">Name:</p>
                <p class="text-gray-900">{{ $product->name }}</p>
            </div>
            <div>
                <p class="text-gray-600 font-semibold">Category:</p>
                <p class="text-gray-900">{{ $product->category->name ?? 'N/A' }}</p>
            </div>
            <div>
                <p class="text-gray-600 font-semibold">Price:</p>
                <p class="text-gray-900">₦{{ number_format($product->price, 2) }}</p>
            </div>
            <div>
                <p class="text-gray-600 font-semibold">Stock:</p>
                <p class="text-gray-900">{{ $product->stock }}</p>
            </div>
            <div>
                <p class="text-gray-600 font-semibold">Active:</p>
                <p class="text-gray-900">
                    <span
                        class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $product->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ $product->is_active ? 'Yes' : 'No' }}
                    </span>
                </p>
            </div>
            <div>
                <p class="text-gray-600 font-semibold">Created At:</p>
                <p class="text-gray-900">{{ $product->created_at->format('M d, Y H:i') }}</p>
            </div>
            <div>
                <p class="text-gray-600 font-semibold">Updated At:</p>
                <p class="text-gray-900">{{ $product->updated_at->format('M d, Y H:i') }}</p>
            </div>
        </div>

        <div class="flex flex-col gap-4 mt-4">
            <h3 class="text-xl font-bold text-gray-900">Description</h3>
            <p class="text-gray-700">{{ $product->description }}</p>
        </div>

        <div class="flex flex-col gap-4 mt-4">
            <h3 class="text-xl font-bold text-gray-900">Images</h3>
            <div class="flex flex-wrap gap-4">
                @foreach ($product->productImages as $image)
                    <img src="{{ $image->image_path }}" alt="Product Image"
                        class="w-32 h-32 object-cover rounded-lg border border-gray-200">
                @endforeach
            </div>
        </div>

        <div class="mt-4 flex gap-4">
            <a href="{{ route('admin.product.edit', $product) }}"
                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                Edit Product
            </a>
            <form action="{{ route('admin.product.destroy', $product) }}" method="POST"
                onsubmit="return confirm('Are you sure you want to {{ $product->is_active ? 'deactivate' : 'activate' }} this product?');">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                    {{ $product->is_active ? 'Deactivate Product' : 'Activate Product' }}
                </button>
            </form>
        </div>
    </section>
@endsection
