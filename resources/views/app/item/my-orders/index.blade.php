@extends('layouts.main.index')

@section('title', 'My Orders')

@section('content')
    {{-- Banner re-usable header --}}
    @include('partials.secondary.banner', [
        'class' => 'p-0',
        'title' => 'My Orders',
        'action_label' => 'Back to shopping',
        'action_href' => route('main.home.index'),
    ])

    <section class="container mx-auto flex flex-col gap-6">
        <header class="flex flex-col sm:flex-row items-center justify-between gap-4">
            <h2 class="text-2xl font-bold text-gray-900">Your Recent Orders</h2>

            <form action="{{ route('item.order.index') }}" method="GET" class="flex items-center gap-2">
                <input type="search" name="q" placeholder="Search order # or status..."
                    class="h-10 rounded border border-gray-300 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    value="{{ request('q') }}">
                <button type="submit" class="h-10 px-4 rounded bg-blue-600 hover:bg-blue-700 text-white font-semibold">
                    Search
                </button>
            </form>
        </header>

        @if ($orders->isEmpty())
            <div class="text-center py-10 bg-white rounded-lg border border-gray-100">
                <p class="text-gray-600 text-lg">You haven't placed any orders yet.</p>
                <a href="{{ route('main.product.index') }}"
                    class="mt-4 inline-block bg-blue-500 text-white py-2 px-4 rounded-lg">
                    Start Shopping
                </a>
            </div>
        @else
            <div class="overflow-x-auto bg-white rounded-lg border border-gray-100">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Order #
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Date
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">

                                Status</th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Total
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($orders as $order)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    {{ $order->id }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $order->created_at->format('M d, Y') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full"
                                        style="background-color: {{ $order->orderStatus->color ?? '#ccc' }}; color: #fff;">
                                        {{ $order->orderStatus->name ?? 'N/A' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    ₦{{ number_format($order->total_amount, 2) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <a href="{{ route('item.order.detail', $order) }}"
                                        class="text-blue-600 hover:text-blue-900">
                                        View Details
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div>
                {{ $orders->links() }}
            </div>
        @endif
    </section>
@endsection
