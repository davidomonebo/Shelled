@extends('layouts.main.index')

@section('title', 'My Favorite Items')

@section('content')
    {{-- Banner re-usable header --}}
    @include('partials.secondary.banner', [
        'class' => 'p-0',
        'title' => 'My Favorites',
        'action_label' => 'Continue shopping',
        'action_href' => route('main.home.index'),
    ])

    @if ($favorites->count() > 0)
        <header class="flex justify-end default-spacing">
            <form action="{{ route('item.favorite.clear') }}" method="POST">
                @csrf
                <button type="submit"
                    class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-md hover:bg-red-700">
                    Clear Favorites
                </button>
            </form>
        </header>

        <section class="w-11/12 md:w-5/6 my-4 mx-auto flex flex-col gap-6 border border-gray-100 overflow-hidden">
            <header class="grid grid-cols-12 items-center px-4 sm:px-6 py-4 text-xs sm:text-sm font-semibold text-gray-500">
                <div class="col-span-6">Product</div>
                <div class="col-span-3 text-center">Price</div>
                <div class="col-span-3 text-right">Actions</div>
            </header>

            <hr class="border-gray-100">


            @foreach ($favorites as $favorite)
                <article class="grid grid-cols-12 gap-3 sm:gap-4 px-4 sm:px-6 py-4 items-center">
                    <div class="col-span-2">
                        <div class="h-16 w-16 rounded bg-gray-50 flex items-center justify-center overflow-hidden">
                            <img src="{{ $favorite->product->image ?? 'https://via.placeholder.com/120' }}"
                                alt="{{ $favorite->product->name }}" class="h-full w-full object-contain">
                        </div>
                    </div>
                    <div class="col-span-4">
                        <h3 class="text-sm font-semibold text-gray-900">
                            <a href="{{ route('main.product.detail', ['id' => $favorite->product->id]) }}"
                                class="hover:underline">
                                {{ $favorite->product->name }}
                            </a>
                        </h3>

                        <p class="text-xs text-gray-500">
                            Category:
                            @if ($favorite->product->category)
                                <a href="{{ route('main.category.detail', ['id' => $favorite->product->category->id]) }}"
                                    class="hover:underline">
                                    {{ $favorite->product->category->name }}
                                </a>
                            @else
                                N/A
                            @endif
                        </p>
                        <div class="text-xs mt-1">
                            @if ($favorite->product->stock > 5)
                                <span class="text-green-600 font-semibold">In Stock</span>
                            @elseif ($favorite->product->stock > 0 && $favorite->product->stock <= 5)
                                <span class="text-orange-500 font-semibold">Low Stock ({{ $favorite->product->stock }}
                                    left)</span>
                            @else
                                <span class="text-red-600 font-semibold">Out of Stock</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-span-3 text-center text-sm text-gray-700">
                        ₦{{ number_format($favorite->product->price, 2) }}
                    </div>
                    <div class="col-span-3 text-right">
                        <div class="flex items-center justify-end gap-x-2">
                            <form action="{{ route('item.favorite.remove', $favorite->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-gray-400 hover:text-red-500"
                                    title="Remove from favorites">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                            @if ($favorite->product->stock > 0)
                                <form action="{{ route('item.cart.add') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $favorite->product->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="text-gray-400 hover:text-blue-500" title="Add to cart">
                                        <i class="fas fa-cart-plus"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </article>
                <hr class="border-gray-100">
            @endforeach
        </section>
    @else
        <section class="flex flex-col items-center text-center">
            <h2 class="text-2xl font-bold text-gray-700">Your favorites list is empty.</h2>
            <p class="text-gray-500 mt-2">Go ahead and add some products you like!</p>
            <a href="{{ route('main.product.index') }}"
                class="mt-4 inline-block bg-blue-500 text-white py-2 px-4 rounded-lg">
                Browse Products
            </a>
        </section>
    @endif
@endsection

@section('script')
    <script>
        // No JavaScript needed for favorites operations - using traditional form submissions
    </script>
@endsection
