@extends('layouts.dash.index')

@section('title', 'Edit Order')

@section('content')
    @include('partials.secondary.banner', [
        'class' => 'p-0',
        'title' => 'Edit Order #' . $order->id,
        'action_label' => 'Back to Orders',
        'action_href' => route('admin.order.index'),
    ])

    <section
        class="container mx-auto flex flex-col gap-6 rounded-xl border border-slate-200 bg-white p-6 md:p-8 shadow-sm flex-1">
        <h1 class="text-3xl font-bold text-slate-800 mb-4">Edit Order #{{ $order->id }}</h1>

        <div class="bg-slate-50 p-6 rounded-lg border">
            <h2 class="text-xl font-semibold text-slate-700 mb-4">Order Information</h2>
            <form action="{{ route('admin.order.update', $order) }}" method="POST" class="flex flex-col gap-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="order_status_id" class="block text-sm font-medium text-slate-700 mb-2">Order
                            Status</label>
                        <select name="order_status_id" id="order_status_id" required
                            class="block w-full px-4 py-3 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-base">
                            @foreach ($orderStatuses as $status)
                                <option value="{{ $status->id }}"
                                    {{ old('order_status_id', $order->order_status_id) == $status->id ? 'selected' : '' }}>
                                    {{ $status->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('order_status_id')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="address_id" class="block text-sm font-medium text-slate-700 mb-2">Shipping Address</label>
                    <select name="address_id" id="address_id" required
                        class="block w-full px-4 py-3 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-base">
                        <option value="">Select Address</option>
                        @foreach ($addresses as $address)
                            <option value="{{ $address->id }}"
                                {{ old('address_id', $order->address_id) == $address->id ? 'selected' : '' }}>
                                {{ $address->street }} {{ $address->city }} {{ $address->state }}
                                {{ $address->postal_code }}
                            </option>
                        @endforeach
                    </select>
                    @error('address_id')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end pt-4">
                    <button type="submit"
                        class="px-6 py-3 bg-indigo-600 text-white text-base font-medium rounded-lg hover:bg-indigo-700 transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        Update Order
                    </button>
                </div>
            </form>
        </div>
    </section>
@endsection
