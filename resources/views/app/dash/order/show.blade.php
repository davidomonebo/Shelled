@extends('layouts.main.index')

@section('title', 'Order Details')

@section('content')
    @include('partials.secondary.banner', [
        'class' => 'p-0',
        'title' => 'Order #' . $order->id,
        'action_label' => 'Back to Orders',
        'action_href' => route('admin.order.index'),
    ])

    <section class="container mx-auto px-4 py-8 flex flex-col lg:flex-row gap-8">
        {{-- Order Products List (Left Side) --}}
        <div class="lg:w-2/3 flex flex-col gap-6 bg-white p-6 rounded-lg border border-gray-100">
            <h2 class="text-2xl font-bold text-gray-900">Products in Order</h2>
            <div class="divide-y divide-gray-200">
                @foreach ($order->orderItems as $item)
                    <div class="py-4 flex items-center gap-4">
                        <div class="w-20 h-20 flex-none rounded bg-gray-50 overflow-hidden">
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
                    <span>Customer:</span>
                    <span>{{ $order->user->first_name }} {{ $order->user->last_name }}</span>
                </div>
                <div class="flex justify-between text-gray-700">
                    <span>Order Date:</span>
                    <span>{{ $order->created_at->format('M d, Y H:i') }}</span>
                </div>
                <div class="flex justify-between text-gray-700">
                    <span>Shipping Address:</span>
                    <span>{{ $order->address ? $order->address->street . ', ' . $order->address->city . ', ' . $order->address->state . ' ' . $order->address->postal_code : 'N/A' }}</span>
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
            <div class="mt-4 flex flex-col gap-2">
                <a href="{{ route('admin.order.edit', $order) }}"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    Edit Order
                </a>

                @if ($order->orderStatus->name === 'Paid' || $order->orderStatus->name === 'Processing')
                    <form method="POST" action="{{ route('admin.order.initiate-pickup', $order) }}" class="mt-2">
                        @csrf
                        <button type="submit"
                            class="w-full px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                            <i class="fas fa-truck mr-2"></i>
                            Initiate GIG Pickup
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </section>

    <!-- GIG Logistics Section -->
    <section class="container mx-auto px-4 py-8">
        <div class="bg-white p-6 rounded-lg border border-gray-100">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">GIG Logistics</h2>

            @php
                $logistics = $order->logistics()->where('provider', 'gig')->first();
            @endphp

            @if ($logistics && $logistics->provider_reference)
                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-700 font-medium">Tracking ID:</span>
                        <span class="font-semibold text-blue-600">{{ $logistics->provider_reference }}</span>
                    </div>

                    <div class="flex justify-between items-center">
                        <span class="text-gray-700 font-medium">Status:</span>
                        <span class="font-semibold">{!! $logistics->statusBadge !!}</span>
                    </div>

                    @if ($logistics->tracking_url)
                        <div class="flex justify-between items-center">
                            <span class="text-gray-700 font-medium">Tracking URL:</span>
                            <a href="{{ $logistics->tracking_url }}" target="_blank"
                                class="text-blue-600 hover:underline font-semibold">
                                View Tracking
                            </a>
                        </div>
                    @endif

                    @if ($logistics->estimated_delivery)
                        <div class="flex justify-between items-center">
                            <span class="text-gray-700 font-medium">Estimated Delivery:</span>
                            <span class="font-semibold">{{ $logistics->estimated_delivery->format('M d, Y') }}</span>
                        </div>
                    @endif

                    @if ($logistics->actual_delivery)
                        <div class="flex justify-between items-center">
                            <span class="text-gray-700 font-medium">Actual Delivery:</span>
                            <span class="font-semibold">{{ $logistics->actual_delivery->format('M d, Y H:i') }}</span>
                        </div>
                    @endif

                    <div class="mt-4 pt-4 border-t border-gray-200">
                        <button id="refresh-tracking-btn"
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                            <i class="fas fa-sync-alt mr-2"></i>
                            Refresh Tracking Info
                        </button>
                    </div>
                </div>
            @else
                <div class="text-center py-8">
                    <div class="w-16 h-16 mx-auto mb-4 bg-gray-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-truck text-2xl text-gray-400"></i>
                    </div>
                    <p class="text-gray-600">
                        No GIG logistics information available for this order.
                    </p>
                </div>
            @endif
        </div>
    </section>
@endsection

@section('script')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const refreshTrackingBtn = document.getElementById('refresh-tracking-btn');

            if (refreshTrackingBtn) {
                refreshTrackingBtn.addEventListener('click', function() {
                    const orderId = {{ $order->id }};
                    const btn = this;
                    const originalHtml = btn.innerHTML;

                    // Show loading state
                    btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Refreshing...';
                    btn.disabled = true;

                    fetch(`{{ route('admin.order.tracking-info', $order) }}`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                // Reload the page to show updated tracking info
                                window.location.reload();
                            } else {
                                alert(data.message || 'Failed to refresh tracking information');
                                btn.innerHTML = originalHtml;
                                btn.disabled = false;
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('An error occurred while refreshing tracking information');
                            btn.innerHTML = originalHtml;
                            btn.disabled = false;
                        });
                });
            }
        });
    </script>
@endsection
