@extends('layouts.dash.index')

@section('title', 'Manage Orders')

@section('content')
    @include('partials.secondary.banner', [
        'class' => 'p-0',
        'title' => 'Manage Orders',
        'action_label' => 'Back to Dashboard',
        'action_href' => route('admin.overview.index'),
    ])

    <section class="container mx-auto flex flex-col gap-6 px-4 py-8">
        <header class="flex flex-col items-center justify-between gap-4 sm:flex-row">
            <h2 class="text-2xl font-bold text-slate-800">All Orders</h2>

            <form action="{{ route('admin.order.index') }}" method="GET" class="flex items-center gap-2">
                <input type="search" name="q" placeholder="Search order #, user, or status..."
                    class="h-10 rounded border border-slate-300 px-3 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    value="{{ request('q') }}">
                <button type="submit"
                    class="h-10 rounded bg-indigo-600 px-4 font-semibold text-white hover:bg-indigo-700">
                    Search
                </button>
            </form>
        </header>

        @if ($orders->isEmpty())
            <div class="rounded-xl border border-slate-200 bg-white py-10 text-center shadow-sm">
                <p class="text-lg text-slate-600">No orders found.</p>
            </div>
        @else
            <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Order #
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Customer
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Status
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Total
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Order Date
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-slate-500">Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white">
                        @foreach ($orders as $order)
                            <tr class="transition-colors duration-150 hover:bg-slate-50">
                                <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-slate-800">{{ $order->id }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-500">{{ $order->user->first_name }} {{ $order->user->last_name }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-500">
                                    <span class="inline-flex rounded-full px-2 text-xs font-semibold leading-5"
                                        style="background-color: {{ $order->orderStatus->color ?? '#ccc' }}; color: #fff;">
                                        {{ $order->orderStatus->name ?? 'N/A' }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-500">₦{{ number_format($order->total_amount, 2) }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-500">{{ $order->created_at->format('M d, Y') }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-medium">
                                    <a href="{{ route('admin.order.show', $order) }}" class="mr-3 text-indigo-600 hover:text-indigo-900">View</a>
                                    <a href="{{ route('admin.order.edit', $order) }}" class="text-blue-600 hover:text-blue-900">Edit</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $orders->links() }}
            </div>
        @endif
    </section>
@endsection