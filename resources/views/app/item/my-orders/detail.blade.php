@extends('layouts.main.index')

@section('title', 'Order #' . $order->id)

@section('content')
    {{-- Banner re-usable header --}}
    @include('partials.secondary.banner', [
        'class' => 'p-0',
        'title' => 'Order #' . $order->id,
        'action_label' => 'Back to orders',
        'action_href' => route('item.order.index'),
    ])

    <section class="container mx-auto px-4 py-8 flex flex-col lg:flex-row gap-8">
        {{-- Order Products List (Left Side) --}}
        <div class="lg:w-2/3 flex flex-col gap-6 bg-white p-6 rounded-lg border border-gray-100">
            <h2 class="text-2xl font-bold text-gray-900">Products in Order</h2>
            <div class="divide-y divide-gray-200">
                @foreach ($order->orderItems as $item)
                    <div class="py-4 flex items-center gap-4">
                        <div class="w-20 h-20 shrink-0 rounded bg-gray-50 overflow-hidden">
                            <img src="{{ $item->product->image ?? 'https://via.placeholder.com/120' }}"
                                alt="{{ $item->product->name }}" class="w-full h-full object-contain">
                        </div>
                        <div class="grow">
                            <h3 class="text-lg font-semibold text-gray-900">
                                <a href="{{ route('main.product.detail', ['id' => $item->product->id]) }}"
                                    class="hover:underline">
                                    {{ $item->product->name }}
                                </a>
                            </h3>
                            <p class="text-gray-600">Quantity: {{ $item->quantity }}</p>
                            <p class="text-gray-600">Price: ₦{{ number_format($item->price, 2) }}</p>
                        </div>
                        <div class="text-lg font-bold text-gray-900">
                            ₦{{ number_format($item->price * $item->quantity, 2) }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Order Summary (Right Side) --}}
        <div class="lg:w-1/3 flex flex-col gap-6 bg-white p-6 rounded-lg border border-gray-100">
            <h2 class="text-2xl font-bold text-gray-900">Order Summary</h2>
            <div class="flex flex-col gap-2">
                <div class="flex justify-between text-gray-700">
                    <span>Order Status:</span>
                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full"
                        style="background-color: {{ $order->orderStatus->color ?? '#ccc' }}; color: #fff;">
                        {{ $order->orderStatus->name ?? 'N/A' }}
                    </span>
                </div>
                <div class="flex justify-between text-gray-700">
                    <span>Order Date:</span>
                    <span>{{ $order->created_at ? $order->created_at->format('M d, Y H:i') : 'N/A' }}</span>
                </div>
                <div class="flex flex-col gap-1">
                    <span class="font-medium text-gray-900">Shipping Address:</span>
                    @if ($order->address)
                        <div class="ml-2 text-sm text-gray-700">
                            <span class="font-medium">{{ $order->address->name }}</span><br>
                            <span>{{ $order->address->address }}</span><br>
                            <span>{{ $order->address->phone }}</span>
                        </div>
                    @else
                        <span class="ml-2 text-gray-600 text-sm">{{ $order->legacy_address ?: 'N/A' }}</span>
                    @endif
                </div>
                <hr class="border-gray-200 my-2">
                <div class="flex justify-between text-gray-700">
                    <span>Subtotal:</span>
                    <span>₦{{ number_format($order->orderItems->sum(fn($item) => $item->price * $item->quantity), 2) }}</span>
                </div>
                <div class="flex justify-between text-gray-700">
                    <span>Shipping:</span>
                    <span>₦0.00</span> {{-- Placeholder for shipping cost --}}
                </div>
                <hr class="border-gray-200 my-2">
                <div class="flex justify-between text-xl font-bold text-gray-900">
                    <span>Total:</span>
                    <span>₦{{ number_format($order->total_amount, 2) }}</span>
                </div>
            </div>
        </div>
    </section>

    <section class="container mx-auto px-4 py-8" id="review-section">
        <div class="bg-white p-6 rounded-lg border border-gray-100">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Product Reviews</h2>

            @if ($order->orderStatus->name === 'Delivered')
                <div class="space-y-6">
                    @foreach ($order->orderItems as $item)
                        @php
                            $canReview = $item->rating === null;
                        @endphp

                        <div class="border border-gray-200 rounded-lg p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center gap-4">
                                    <div class="w-16 h-16 rounded bg-gray-50 overflow-hidden">
                                        <img src="{{ $item->product->image ?? 'https://via.placeholder.com/120' }}"
                                            alt="{{ $item->product->name }}" class="w-full h-full object-contain">
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-semibold text-gray-900">{{ $item->product->name }}</h3>
                                        <p class="text-gray-600">Quantity: {{ $item->quantity }}</p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-2">
                                    @if ($item->rating)
                                        <span
                                            class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-medium">
                                            <i class="fas fa-check mr-1"></i>
                                            Reviewed
                                        </span>
                                        <a href="{{ route('review.edit', ['order' => $order, 'orderItem' => $item, 'review' => $item->rating]) }}"
                                            class="px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700 transition-colors">
                                            <i class="fas fa-edit mr-1"></i>
                                            Edit Review
                                        </a>
                                    @else
                                        <a href="{{ route('review.create', ['order' => $order, 'orderItem' => $item]) }}"
                                            class="px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700 transition-colors">
                                            <i class="fas fa-star mr-1"></i>
                                            Review Product
                                        </a>
                                    @endif
                                </div>
                            </div>

                            @if ($item->rating)
                                <div class="mt-4 pt-4 border-t border-gray-200">
                                    <div class="flex items-center gap-1 mb-2">
                                        @for ($i = 0; $i < 5; $i++)
                                            @if ($i < $item->rating->score)
                                                <i class="fas fa-star text-yellow-400"></i>
                                            @else
                                                <i class="far fa-star text-gray-300"></i>
                                            @endif
                                        @endfor
                                    </div>
                                    <p class="text-gray-700">{{ $item->rating->comment }}</p>
                                    <p class="text-sm text-gray-500 mt-2">
                                        Reviewed {{ $item->rating->created_at->diffForHumans() }}
                                    </p>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8">
                    <div class="w-16 h-16 mx-auto mb-4 bg-gray-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-clock text-2xl text-gray-400"></i>
                    </div>
                    <p class="text-gray-600">
                        You can review products once your order has been delivered.
                        Current status: <strong>{{ $order->orderStatus->name }}</strong>
                    </p>
                </div>
            @endif
        </div>
    </section>
@endsection
