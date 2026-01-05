@extends('layouts.main.index')

@section('title', 'My Cart Items')

@section('content')
    {{-- Banner re-usable header --}}
    @include('partials.secondary.banner', [
        'class' => 'p-0',
        'title' => 'My Cart',
        'action_label' => 'Continue shopping',
        'action_href' => route('main.home.index'),
    ])

    @if ($cartItems->count() > 0)
        <header class="flex justify-end default-spacing">
            <form action="{{ route('item.cart.clear') }}" method="POST">
                @csrf
                <button type="submit"
                    class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-md hover:bg-red-700">
                    Clear Cart
                </button>
            </form>
        </header>

        <section class="w-11/12 md:w-5/6 my-4 mx-auto flex flex-col gap-6 border border-gray-100 overflow-hidden">
            <header class="grid grid-cols-12 items-center px-4 sm:px-6 py-4 text-xs sm:text-sm font-semibold text-gray-500">
                <div class="col-span-6 sm:col-span-6">Product</div>
                <div class="col-span-2 hidden sm:block">Price</div>
                <div class="col-span-3 sm:col-span-2 text-center">Qty</div>
                <div class="col-span-3 sm:col-span-2 text-right">Total</div>
            </header>

            <hr class="border-gray-100">

            @foreach ($cartItems as $item)
                <article class="grid grid-cols-12 gap-3 sm:gap-4 px-4 sm:px-6 py-4 items-center">
                    <div class="col-span-2">
                        <div class="h-16 w-16 rounded bg-gray-50 flex items-center justify-center overflow-hidden">
                            <img src="{{ $item->product->image ?? 'https://via.placeholder.com/120' }}"
                                alt="{{ $item->product->name }}" class="h-full w-full object-contain">
                        </div>
                    </div>
                    <div class="col-span-4">
                        <h3 class="text-sm font-semibold text-gray-900">
                            <a href="{{ route('main.product.detail', ['id' => $item->product->id]) }}"
                                class="hover:underline">
                                {{ $item->product->name }}
                            </a>
                        </h3>
                        <p class="text-xs text-gray-500">
                            Category:
                            @if ($item->product->category)
                                <a href="{{ route('main.category.detail', ['id' => $item->product->category->id]) }}"
                                    class="hover:underline">
                                    {{ $item->product->category->name }}
                                </a>
                            @else
                                N/A
                            @endif
                        </p>
                        <div class="text-xs mt-1">
                            @if ($item->product->stock > 5)
                                <span class="text-green-600 font-semibold">In Stock</span>
                            @elseif ($item->product->stock > 0 && $item->product->stock <= 5)
                                <span class="text-orange-500 font-semibold">Low Stock ({{ $item->product->stock }}
                                    left)</span>
                            @else
                                <span class="text-red-600 font-semibold">Out of Stock</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-span-2 hidden sm:block text-center text-sm text-gray-700">
                        ₦{{ number_format($item->product->price, 2) }}
                    </div>
                    <div class="col-span-3 sm:col-span-2 text-center">
                        <div class="flex items-center justify-center gap-x-2">
                            @if ($item->quantity > $item->product->stock)
                                <form action="{{ route('item.cart.update', $item->id) }}" method="POST"
                                    class="flex items-center gap-2">
                                    @csrf
                                    @method('PUT')
                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1"
                                        max="{{ $item->product->stock + $item->quantity }}" disabled
                                        class="w-16 text-center border border-red-300 bg-red-50 text-red-800 rounded-md"
                                        title="Stock reduced since adding to cart">
                                    <button type="submit"
                                        class="px-3 py-1 text-sm bg-blue-600 text-white rounded hover:bg-blue-700">
                                        Update
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('item.cart.update', $item->id) }}" method="POST"
                                    class="flex items-center gap-2">
                                    @csrf
                                    @method('PUT')
                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1"
                                        max="{{ $item->product->stock + $item->quantity }}"
                                        class="w-16 text-center border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                                    <button type="submit"
                                        class="px-3 py-1 text-sm bg-blue-600 text-white rounded hover:bg-blue-700">
                                        Update
                                    </button>
                                </form>
                            @endif
                            <form action="{{ route('item.cart.remove', $item->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-gray-400 hover:text-red-500" title="Remove from cart">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                        @if ($item->quantity > $item->product->stock)
                            <div class="mt-2 p-2 bg-red-50 border border-red-200 rounded text-xs text-red-800">
                                <i class="fas fa-exclamation-triangle mr-1"></i>
                                Stock reduced to {{ $item->product->stock }} since adding to cart.
                                Update quantity to proceed with checkout.
                            </div>
                        @endif
                    </div>
                    <div class="col-span-3 sm:col-span-2 text-right text-sm font-semibold text-gray-900">
                        ₦{{ number_format($item->product->price * $item->quantity, 2) }}
                    </div>
                </article>
                <hr class="border-gray-100">
            @endforeach
        </section>

        <footer class="w-11/12 md:w-5/6 mx-auto flex flex-col md:flex-row gap-6 justify-between mt-8">
            {{-- Addresses Section --}}
            <div class="md:w-1/2 flex flex-col gap-4 p-6 bg-white rounded-lg border border-gray-100">
                <div class="flex items-center justify-between">
                    <h3 class="text-xl font-bold text-gray-900">Shipping Address</h3>
                    <a href="{{ route('profile.addresses.index') }}" class="text-blue-600 hover:text-blue-800 text-sm">
                        <i class="fas fa-cog mr-1"></i>Manage Addresses
                    </a>
                </div>

                @php
                    $userAddresses = auth()->user()->addresses()->orderBy('is_default', 'desc')->limit(3)->get();
                @endphp

                @if ($userAddresses->count() > 0)
                    <div class="space-y-2">
                        @foreach ($userAddresses as $address)
                            <div
                                class="flex items-start p-3 {{ $address->is_default ? 'bg-blue-50 border border-blue-200' : 'bg-gray-50' }} rounded-lg">
                                @if ($address->is_default)
                                    <span
                                        class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full mr-2 mt-1">Default</span>
                                @endif
                                <div class="flex-1 min-w-0">
                                    <p class="font-medium text-sm text-gray-900 truncate">{{ $address->name }}</p>
                                    <p class="text-xs text-gray-600 truncate">{{ $address->address }}</p>
                                    <p class="text-xs text-gray-500">{{ $address->phone }}</p>
                                </div>
                            </div>
                        @endforeach

                        @if (auth()->user()->addresses()->count() > 3)
                            <p class="text-center text-sm text-gray-500">
                                And {{ auth()->user()->addresses()->count() - 3 }} more address(es)...
                            </p>
                        @endif
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-map-marker-alt text-gray-400 text-2xl mb-2"></i>
                        <p class="text-gray-600 text-sm mb-3">No shipping addresses saved yet.</p>
                        <a href="{{ route('profile.addresses.create') }}"
                            class="inline-block px-4 py-2 bg-green-600 text-white text-sm rounded-lg hover:bg-green-700 transition-colors">
                            <i class="fas fa-plus mr-1"></i>Add Address
                        </a>
                    </div>
                @endif

                <div class="mt-3 text-center">
                    <p class="text-xs text-gray-500">Address will be selected during checkout</p>
                </div>
            </div>

            {{-- Payment Summary --}}
            <div class="md:w-1/2 flex flex-col gap-4 p-6 bg-white rounded-lg border border-gray-100">
                <h3 class="text-xl font-bold text-gray-900">Order Summary</h3>
                <div class="flex justify-between text-gray-700">
                    <span>Subtotal:</span>
                    <span>₦{{ number_format($cartItems->sum(fn($item) => $item->product->price * $item->quantity), 2) }}</span>
                </div>
                <div class="flex justify-between text-gray-700">
                    <span>Shipping:</span>
                    <span>₦0.00</span> {{-- Placeholder for shipping cost --}}
                </div>
                <hr class="border-gray-200">
                <div class="flex justify-between text-xl font-bold text-gray-900">
                    <span>Total:</span>
                    <span>₦{{ number_format($cartItems->sum(fn($item) => $item->product->price * $item->quantity), 2) }}</span>
                </div>
                <button class="px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors mt-4"
                    onclick="window.location.href='{{ route('item.checkout.index') }}'">
                    Proceed to Checkout
                </button>
            </div>
        </footer>
    @else
        <section class="flex flex-col items-center text-center py-16">
            <h2 class="text-2xl font-bold text-gray-700">Your cart is empty.</h2>
            <p class="text-gray-500 mt-2">Looks like you haven't added anything to your cart yet.</p>
            <a href="{{ route('main.product.index') }}"
                class="mt-4 inline-block bg-blue-500 text-white py-2 px-4 rounded-lg">
                Browse Products
            </a>
        </section>
    @endif
@endsection

@section('script')
    <script>
        // No JavaScript needed for cart operations - using traditional form submissions
    </script>
@endsection
