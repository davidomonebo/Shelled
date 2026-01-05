@extends('layouts.main.index')

@section('title', 'Products')

@section('content')
    <div class="container mx-auto px-4 py-8 flex flex-col gap-8">
        {{-- Header Section --}}
        <header class="flex flex-col gap-4 text-center">
            <h1 class="text-4xl font-bold text-gray-900">All Products</h1>
            <p class="text-lg text-gray-600">Discover amazing products from our store</p>

            <form action="{{ route('main.product.index') }}" method="GET" class="max-w-xl mx-auto w-full">
                <div class="flex items-center border border-gray-300 rounded-lg shadow-sm focus-within:ring-2 focus-within:ring-blue-500">
                    <input type="search" name="q" placeholder="Search products..."
                        class="w-full px-4 py-2 text-gray-700 rounded-l-lg focus:outline-none border-none"
                        value="{{ request('q') }}">
                    <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded-r-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        Search
                    </button>
                </div>
            </form>
        </header>

        {{-- Filters Section --}}
        <nav class="p-4 bg-gray-50 rounded-lg shadow-sm flex flex-col gap-4">
            <h3 class="text-xl font-semibold text-gray-800">Filters</h3>
            <p class="text-gray-600">Filter options will go here...</p>
            {{-- Actual filter components will be added here later --}}
        </nav>

        {{-- Products List Section --}}
        <section class="flex flex-col gap-6">
            @if ($products->isEmpty())
                <div class="text-center py-10">
                    <p class="text-gray-600 text-lg">No products found matching your search.</p>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    @foreach ($products as $product)
                        @include('partials.cards.product', ['class' => 'basis-68', 'product' => $product])
                    @endforeach
                </div>

                <div class="flex justify-center">
                    {{ $products->links() }}
                </div>
            @endif
        </section>
    </div>
@endsection
