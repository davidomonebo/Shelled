@extends('layouts.main.index')

@section('title', 'Home')

@section('content')
    {{-- top hero section --}}
    <section class="py-10% flex gap-4 flex-col text-center bg-linear-to-br from-blue-100 via-white to-amber-100">
        {{-- main headline --}}
        <h1 class="flex flex-col items-center text-center text-4xl font-bold text-gray-900 md:text-6xl">
            <span class="">
                Shop Everything You Love <span class="text-blue-600">In</span>
            </span>
            <span class="text-transparent bg-linear-to-r from-blue-600 to-blue-800 bg-clip-text">
                One Place
            </span>
        </h1>

        {{-- subtitle --}}
        <p class="max-w-2xl mx-auto text-lg text-gray-600 md:text-xl">
            Discover millions of products from trusted brands with fast shipping, easy returns, and unbeatable
            prices.
        </p>

        <form action="{{ route('main.product.index') }}"
            class="my-6 flex gap-4 relative items-center flex-wrap md:w-2/3 self-center">
            <input required type="search" name="q" placeholder="Search for products, brands, or categories..."
                class="h-12 flex-1 px-6 p-3 text-lg basis-80 border-2 border-gray-200 rounded-full shadow-lg focus:border-blue-500 focus:outline-none" />

            <button type="submit"
                class="h-12 basis-16 flex-1 md:flex-none px-10 font-semibold cursor-pointer text-white transition-colors rounded-full bg-blue-600 hover:bg-blue-700">
                Search
            </button>
        </form>
    </section>
    {{-- end hero section --}}

    {{-- top category section --}}
    <section>
        <header class="flex justify-between items-center mb-4">
            <h2 class="text-2xl font-bold text-gray-800">Categories</h2>
            <a href="{{ route('main.category.index') }}" class="text-blue-500 hover:underline">See more</a>
        </header>

        <div class="flex gap-x-4 overflow-x-auto pb-4">
            @foreach ($categories as $category)
                <a href="{{ route('main.category.detail', ['id' => $category->id]) }}"
                    class="shrink-0 w-48 bg-white rounded-lg shadow-md p-4 text-center hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                    <div class="flex flex-col items-center justify-center h-full">
                        <i class="fas fa-tag text-3xl text-blue-500 mb-2"></i>
                        <span class="text-lg font-semibold text-gray-800">{{ $category->name }}</span>
                    </div>
                </a>
            @endforeach
        </div>
    </section>
    {{-- end category section --}}


    {{-- most purchased product section --}}
    <section>
        <header class="flex justify-between items-center mb-4">
            <h2 class="text-2xl font-bold text-gray-800">Most Purchased</h2>
            <a href="{{ route('main.product.index') }}" class="text-blue-500 hover:underline">See more</a>
        </header>

        <div class="flex gap-4 flex-wrap">
            @foreach ($mostPurchasedProducts as $product)
                @include('partials.cards.product', ['class' => 'basis-68', 'product' => $product])
            @endforeach
        </div>
    </section>
    {{-- end most purchased product section --}}


    {{-- top rating product section --}}
    <section class="flex gap-10 flex-col">
        <header class="flex justify-between items-center">
            <h2 class="text-2xl font-bold text-gray-800">Top Rated</h2>
            <a href="{{ route('main.product.index') }}" class="text-blue-500 hover:underline">See more</a>
        </header>

        <div class="flex gap-4 flex-wrap">
            @foreach ($topRatedProducts as $product)
                @include('partials.cards.product', ['class' => 'basis-68', 'product' => $product])
            @endforeach
        </div>
    </section>
    {{-- end rating product section --}}

    {{-- top new product section --}}
    <section class="flex gap-10 flex-col">
        <header class="flex justify-between items-center">
            <h2 class="text-2xl font-bold text-gray-800">New Arrival</h2>
            <a href="{{ route('main.product.index') }}" class="text-blue-500 hover:underline">See more</a>
        </header>

        <div class="flex gap-4 flex-wrap">
            @foreach ($newlyArrivedProducts as $product)
                @include('partials.cards.product', ['class' => 'basis-68', 'product' => $product])
            @endforeach
        </div>
    </section>
    {{-- end new product section --}}
@endsection
