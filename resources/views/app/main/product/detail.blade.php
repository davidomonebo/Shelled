@extends('layouts.main.index')

@section('title', $product->name)

@section('content')
    <section class="container mx-auto px-4 py-8 flex flex-col gap-8">
        {{-- Product Details --}}
        <div class="flex flex-col lg:flex-row gap-8 bg-white p-6 rounded-lg ">
            <div class="lg:w-1/2 flex flex-col gap-4">
                <div class="aspect-video bg-gray-100 rounded-lg overflow-hidden">
                    <img id="main-product-image" src="{{ $product->image }}" alt="{{ $product->name }}"
                        class="w-full h-full object-contain">
                </div>
                <div class="flex gap-2 overflow-x-auto p-2 bg-gray-50 rounded-lg">
                    @foreach ($product->productImages as $image)
                        <div
                            class="shrink-0 w-24 aspect-video bg-gray-100 rounded-lg overflow-hidden cursor-pointer thumbnail-image">
                            <img src="{{ $image->image_path }}" alt="{{ $product->name }}"
                                class="w-full h-full object-contain">
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="lg:w-1/2 flex flex-col gap-4">
                <h1 class="text-4xl font-bold text-gray-900">{{ $product->name }}</h1>
                <p class="text-gray-600 text-lg">{{ $product->summary }}</p>
                <div class="flex items-center gap-4">
                    <span class="text-3xl font-bold text-blue-600">₦{{ number_format($product->price, 2) }}</span>
                </div>
                <div class="flex flex-wrap gap-4 mt-4">
                    @auth
                        @if ($availableQuantity > 0)
                            <form action="{{ route('item.cart.add') }}" method="POST" class="flex items-center gap-2">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <input type="number" name="quantity" value="1" min="1"
                                    max="{{ $availableQuantity }}"
                                    class="w-20 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <button type="submit"
                                    class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                    <i class="fas fa-shopping-cart mr-2"></i> Add to Cart
                                </button>
                            </form>

                            @if (Auth::check())
                                @php
                                    $cartItem = \App\Models\CartItem::where('product_id', $product->id)
                                        ->where('user_id', Auth::id())
                                        ->first();
                                @endphp
                            @endif
                        @elseif (Auth::check() && $product->stock > 0)
                            <p class="text-orange-600 text-sm">You've reached the maximum available quantity for this item.</p>
                            <a href="{{ route('item.cart.index') }}" class="text-blue-600 hover:underline text-sm">View your
                                cart</a>
                        @else
                            <button class="px-6 py-3 bg-gray-400 text-white rounded-lg cursor-not-allowed" disabled>
                                Out of Stock
                            </button>
                        @endif

                        @if ($product->isFavoritedByUser())
                            <form
                                action="{{ route('item.favorite.remove',$product->favorites()->where('user_id', auth()->id())->first()) }}"
                                method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="px-6 py-3 border border-gray-300 rounded-lg text-red-500 hover:bg-gray-100 transition-colors">
                                    <i class="fas fa-heart mr-2"></i> Remove from Favorites
                                </button>
                            </form>
                        @else
                            <form action="{{ route('item.favorite.add') }}" method="POST">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <button type="submit"
                                    class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-100 transition-colors">
                                    <i class="far fa-heart mr-2"></i> Add to Favorites
                                </button>
                            </form>
                        @endif
                    @else
                        <p class="text-gray-600">Please <a href="{{ route('auth.signin') }}"
                                class="text-blue-600 hover:underline">sign in</a> to add to cart or favorites.</p>
                    @endauth
                </div>
            </div>
        </div>

        {{-- Product Description (Markdown) --}}
        @if ($product->description)
            <div class="bg-white p-6 rounded-lg flex flex-col gap-4">
                <h2 class="text-2xl font-bold text-gray-900">Product Description</h2>
                <div class="prose max-w-none">
                    {!! \GrahamCampbell\Markdown\Facades\Markdown::convert($product->description) !!}
                </div>
            </div>
        @endif

        {{-- Product Ratings --}}
        <div class="bg-white p-6 rounded-lg  flex flex-col gap-6">
            <h2 class="text-2xl font-bold text-gray-900">Customer Reviews</h2>
            @if ($ratings->isEmpty())
                <p class="text-gray-600">No reviews yet. Be the first to review this product!</p>
            @else
                <div class="flex flex-col gap-4">
                    @foreach ($ratings as $rating)
                        <div class="border-b border-gray-200 pb-4 last:border-b-0">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="font-semibold text-gray-800">{{ $rating->user->first_name }}
                                    {{ $rating->user->last_name }}</span>
                                <span class="text-sm text-gray-500">- {{ $rating->created_at->diffForHumans() }}</span>
                            </div>
                            <div class="flex items-center gap-1 mb-2">
                                @for ($i = 0; $i < 5; $i++)
                                    @if ($i < $rating->score)
                                        <i class="fas fa-star text-yellow-400"></i>
                                    @else
                                        <i class="far fa-star text-gray-300"></i>
                                    @endif
                                @endfor
                            </div>
                            <p class="text-gray-700">{{ $rating->comment }}</p>
                        </div>
                    @endforeach
                </div>
                <div class="mt-4">
                    {{ $ratings->links() }}
                </div>
            @endif
        </div>

        {{-- Related Products --}}
        <div class="bg-white p-6 rounded-lg  flex flex-col gap-6">
            <h2 class="text-2xl font-bold text-gray-900">Related Products</h2>
            @if ($relatedProducts->isEmpty())
                <p class="text-gray-600">No related products found.</p>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    @foreach ($relatedProducts as $product)
                        @include('partials.cards.product', ['class' => 'basis-68', 'product' => $product])
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection

@section('script')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Image gallery functionality
            const mainImage = document.getElementById('main-product-image');
            const thumbnails = document.querySelectorAll('.thumbnail-image');

            thumbnails.forEach(thumbnail => {
                thumbnail.addEventListener('click', function() {
                    mainImage.src = this.src;
                });
            });
        });
    </script>
@endsection
