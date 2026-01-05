@extends('layouts.main.index')

@section('title', 'Checkout')

@section('content')
    {{-- Banner --}}
    @include('partials.secondary.banner', [
        'class' => 'p-0',
        'title' => 'Checkout',
        'action_label' => 'Back to Cart',
        'action_href' => route('item.cart.index'),
    ])

    <section class="w-11/12 md:w-5/6 mx-auto my-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            {{-- Order Summary --}}
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold mb-4">Order Summary</h2>

                <div class="space-y-4 mb-6">
                    @foreach ($cartItems as $item)
                        <div class="flex items-center space-x-4">
                            <img src="{{ $item->product->image ?? 'https://via.placeholder.com/80' }}"
                                alt="{{ $item->product->name }}" class="w-16 h-16 object-cover rounded">
                            <div class="flex-1">
                                <h3 class="font-semibold">{{ $item->product->name }}</h3>
                                <p class="text-sm text-gray-600">Qty: {{ $item->quantity }}</p>
                            </div>
                            <p class="font-semibold">₦{{ number_format($item->product->price * $item->quantity, 2) }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="border-t pt-4">
                    <div class="flex justify-between text-lg font-bold">
                        <span>Total:</span>
                        <span>₦{{ number_format($total, 2) }}</span>
                    </div>
                </div>
            </div>

            {{-- Checkout Form --}}
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold mb-4">Shipping & Payment</h2>

                @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        {{ session('error') }}
                    </div>
                @endif

                <form id="checkoutForm" method="POST">
                    @csrf

                    {{-- Shipping Address Selection --}}
                    <div class="mb-6">
                        <div class="flex justify-between items-center mb-4">
                            <label class="block text-sm font-medium text-gray-700">Shipping Address</label>
                            <a href="{{ route('profile.addresses.create', ['back_url' => url()->current()]) }}"
                                class="text-blue-600 hover:text-blue-800 text-sm">
                                <i class="fas fa-plus mr-1"></i>Add New Address
                            </a>
                        </div>

                        @if ($addresses->count() > 0)
                            <div class="space-y-3">
                                @foreach ($addresses as $address)
                                    <div
                                        class="border border-gray-200 rounded-lg p-4 {{ $address->is_default ? 'bg-blue-50 border-blue-300' : '' }}">
                                        <label class="flex items-start cursor-pointer">
                                            <input type="radio" name="address_id" value="{{ $address->id }}"
                                                class="mt-1 mr-3" {{ $address->is_default ? 'checked' : '' }} required>
                                            <div class="flex-1">
                                                <div class="flex items-center justify-between mb-1">
                                                    <span class="font-medium">{{ $address->name }}</span>
                                                    @if ($address->is_default)
                                                        <span
                                                            class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">Default</span>
                                                    @endif
                                                </div>
                                                <p class="text-gray-600 text-sm">{{ $address->address }}</p>
                                                <p class="text-gray-600 text-sm">{{ $address->phone }}</p>
                                            </div>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center">
                                <i class="fas fa-map-marker-alt text-gray-400 text-2xl mb-2"></i>
                                <p class="text-gray-600 mb-4">No addresses found. Please add an address to continue.</p>
                                <a href="{{ route('profile.addresses.create', ['back_url' => url()->current()]) }}"
                                    class="inline-block bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-colors">
                                    Add Your First Address
                                </a>
                            </div>
                        @endif
                    </div>

                    <input type="hidden" name="reference" id="referenceInput">

                    <button type="button" id="paymentButton"
                        class="w-full bg-green-600 text-white py-3 px-4 rounded-md hover:bg-green-700 transition duration-200 disabled:opacity-50 disabled:cursor-not-allowed">
                        Pay ₦{{ number_format($total, 2) }}
                    </button>
                </form>
            </div>
        </div>
    </section>
@endsection

@section('script')
    {{-- Paystack JS --}}
    <script src="https://js.paystack.co/v1/inline.js"></script>

    <script>
        const checkoutForm = document.getElementById('checkoutForm');
        const paymentButton = document.getElementById('paymentButton');
        const referenceInput = document.getElementById('referenceInput');
        const total = {{ $total }};
        const email = '{{ auth()->user()->email }}';

        paymentButton.addEventListener('click', function(e) {
            e.preventDefault();

            if (!checkoutForm.checkValidity())
                return checkoutForm.reportValidity();

            if (referenceInput.value.trim() === '') {
                initiatePayment();
            } else {
                checkoutForm.action = '{{ route('item.checkout.store') }}';
                checkoutForm.submit();
            }
        });

        function initiatePayment() {
            paymentButton.disabled = true;
            paymentButton.textContent = 'Processing...';

            const reference = 'MGC-' + Math.random().toString(36).substr(2, 9).toUpperCase() + '-' + Date.now();

            const handler = PaystackPop.setup({
                key: '{{ config('services.paystack.public_key') }}',
                email: email,
                amount: total * 100,
                ref: reference,
                callback: function(response) {
                    referenceInput.value = response.reference;
                    checkoutForm.action = '{{ route('item.checkout.store') }}';
                    checkoutForm.submit();
                },
                onClose: function() {
                    paymentButton.disabled = false;
                    paymentButton.textContent = 'Pay ₦{{ number_format($total, 2) }}';
                    referenceInput.value = '';
                }
            });

            handler.openIframe();
        }
    </script>
@endsection
