@props(['product', 'class'])

<div class="flex flex-col relative rounded-md border border-gray-200 overflow-hidden {{ $class ?? '' }}">
    <header class="z-10 p-2 top-0 left-0 w-full flex justify-between absolute pointer-events-none">
        <b class="text-xs px-4 py-1 rounded capitalize text-blue-400 bg-current/20">best selling</b>

        @auth
            <div class="pointer-events-auto">
                @if ($product->isFavoritedByUser())
                    <form
                        action="{{ route('item.favorite.remove',$product->favorites()->where('user_id', auth()->id())->first()) }}"
                        method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="disabled:opacity-50">
                            <i class="fas fa-heart text-red-500"></i>
                        </button>
                    </form>
                @else
                    <form action="{{ route('item.favorite.add') }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <button type="submit" class="disabled:opacity-50">
                            <i class="far fa-heart text-gray-600"></i>
                        </button>
                    </form>
                @endif
            </div>
        @endauth
    </header>

    <a class="relative aspect-square bg-gray-100" href="{{ route('main.product.detail', ['id' => $product->id]) }}">
        <img alt="" class="inset-0 absolute object-cover" src="{{ $product->image }}" />
    </a>

    <div class="flex flex-col gap-4 p-4">
        <b class="text-xl">{{ $product->name }}</b>
        <footer class="flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs text-gray-500">Price</span>
                <b class="text-lg">₦{{ number_format($product->price, 2) }}</b>
            </div>

            @auth
                <div class="pointer-events-auto">
                    <form action="{{ route('item.cart.add') }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit"
                            class="group p-3 flex text-white bg-blue-700 hover:bg-blue-950 items-center justify-center aspect-square rounded-md cursor-pointer transition-all">
                            <i class="fas text-sm fa-cart-plus transition-all group-hover:scale-125"></i>
                        </button>
                    </form>
                </div>
            @endauth
        </footer>
    </div>
</div>
