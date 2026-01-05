@extends('layouts.dash.index')

@section('title', 'Dashboard')

@section('content')
    <div class="min-h-full">
        <!-- Page Header -->
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-slate-800">Admin Overview</h1>
            <p class="text-slate-600">Monitor your products and orders performance.</p>
        </div>

        <!-- Date Filter Tabs -->
        <div class="mb-6">
            <div class="border-b border-slate-200">
                <nav class="-mb-px flex space-x-8">
                    <a href="{{ url()->current() }}?period=yesterday"
                        class="whitespace-nowrap border-b-2 {{ $period == 'yesterday' ? 'border-indigo-500' : 'border-transparent' }} px-1 py-2 text-sm font-medium {{ $period == 'yesterday' ? 'text-indigo-600' : 'text-slate-500 hover:border-slate-300 hover:text-slate-700' }}">
                        Yesterday
                    </a>
                    <a href="{{ url()->current() }}?period=today"
                        class="whitespace-nowrap border-b-2 {{ $period == 'today' ? 'border-indigo-500' : 'border-transparent' }} px-1 py-2 text-sm font-medium {{ $period == 'today' ? 'text-indigo-600' : 'text-slate-500 hover:border-slate-300 hover:text-slate-700' }}">
                        Today
                    </a>
                    <a href="{{ url()->current() }}?period=last_7_days"
                        class="whitespace-nowrap border-b-2 {{ $period == 'last_7_days' ? 'border-indigo-500' : 'border-transparent' }} px-1 py-2 text-sm font-medium {{ $period == 'last_7_days' ? 'text-indigo-600' : 'text-slate-500 hover:border-slate-300 hover:text-slate-700' }}">
                        Last 7 days
                    </a>
                    <a href="{{ url()->current() }}?period=last_30_days"
                        class="whitespace-nowrap border-b-2 {{ $period == 'last_30_days' ? 'border-indigo-500' : 'border-transparent' }} px-1 py-2 text-sm font-medium {{ $period == 'last_30_days' ? 'text-indigo-600' : 'text-slate-500 hover:border-slate-300 hover:text-slate-700' }}">
                        Last 30 days
                    </a>
                </nav>
            </div>
        </div>

        <!-- Key Metrics Cards -->
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4 mb-8">
            <!-- Total Products -->
            <div
                class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm transition-all duration-200 hover:shadow-md">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-600">Total Products</p>
                        <p class="text-2xl font-bold text-slate-800">{{ $totalProducts }}</p>
                        <p class="text-sm text-red-600">{{ $lowStockProducts }} low stock</p>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-indigo-100">
                        <i class="fas fa-box text-indigo-600"></i>
                    </div>
                </div>
            </div>

            <!-- Total Orders -->
            <div
                class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm transition-all duration-200 hover:shadow-md">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-600">Total Orders</p>
                        <p class="text-2xl font-bold text-slate-800">{{ $totalOrders }}</p>
                        <p class="text-sm text-green-600">{{ $newOrdersToday }} today</p>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-indigo-100">
                        <i class="fas fa-receipt text-indigo-600"></i>
                    </div>
                </div>
            </div>

            <!-- Net Revenue -->
            <div
                class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm transition-all duration-200 hover:shadow-md">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-600">Net Revenue</p>
                        <p class="text-2xl font-bold text-slate-800">${{ number_format($netRevenue, 2) }}</p>
                        <p class="text-sm text-slate-500">{{ $activeCustomers }} customers</p>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-indigo-100">
                        <i class="fas fa-dollar-sign text-indigo-600"></i>
                    </div>
                </div>
            </div>

            <!-- Pending Orders -->
            <div
                class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm transition-all duration-200 hover:shadow-md">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-600">Pending Orders</p>
                        <p class="text-2xl font-bold text-slate-800">{{ $pendingOrders }}</p>
                        @if ($popularItem)
                            <p class="text-sm text-slate-500">{{ $popularItem['name'] }}</p>
                        @else
                            <p class="text-sm text-slate-500">No data</p>
                        @endif
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-indigo-100">
                        <i class="fas fa-clock text-indigo-600"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top Products Table -->
        <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-6 py-4">
                <h2 class="text-lg font-semibold text-slate-800">Top Products</h2>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">
                                Product</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">
                                Stock</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">
                                Percentage</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">
                                Revenue</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">
                                Orders</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">
                                Rank
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white">
                        @forelse ($topProducts as $topProduct)
                            <tr class="hover:bg-slate-50 transition-colors duration-150">
                                <td class="whitespace-nowrap px-6 py-4">
                                    <div class="flex items-center">
                                        <img class="h-10 w-10 rounded-lg object-cover"
                                            src="{{ $topProduct['image'] ?? 'https://placehold.co/40x40/cccccc/ffffff?text=No+Img' }}"
                                            alt="{{ $topProduct['product']->name }}">
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-slate-800">
                                                {{ $topProduct['product']->name }}</div>
                                            <div class="text-sm text-slate-500">
                                                ${{ number_format($topProduct['product']->price, 2) }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-800">
                                    {{ $topProduct['product']->stock }}
                                    @if ($topProduct['product']->stock < 5)
                                        <span class="text-red-500 ml-1">(Low)</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-800">
                                    {{ $topProduct['percentage'] }}%</td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-800">
                                    ${{ number_format($topProduct['revenue'], 2) }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-800">{{ $topProduct['orders'] }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-800">#{{ $topProduct['rank'] }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-4 text-center text-sm text-slate-500">
                                    No product data available for the selected period.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        // Add any dashboard-specific JavaScript here
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize any charts or interactive elements
            console.log('Dashboard loaded');
        });
    </script>
@endsection
