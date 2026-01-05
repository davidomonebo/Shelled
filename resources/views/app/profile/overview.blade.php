@extends('layouts.main.index')

@section('title', 'My Profile')

@section('content')
    {{-- Hero Section --}}
    <div class="relative bg-linear-to-br from-indigo-600 via-purple-600 to-pink-500 text-white overflow-hidden">
        <div class="absolute inset-0 bg-black opacity-20"></div>
        <div class="relative container mx-auto px-6 py-16">
            <div class="flex flex-col md:flex-row items-center justify-between">
                <div class="mb-8 md:mb-0">
                    <h1 class="text-4xl md:text-5xl font-bold mb-4 z-50" tabindex="0">Welcome back,
                        {{ Auth::user()->first_name }}!</h1>
                    <p class="text-xl opacity-90" tabindex="0">Manage your account and track your orders</p>
                </div>
                <div class="flex-none">
                    <div class="w-24 h-24 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                        <i class="fas fa-user text-4xl text-white"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="container mx-auto px-6 -mt-8 relative z-10">
        {{-- Analytics Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <div class="bg-white rounded-2xl shadow-xl p-8 transform hover:scale-105 transition-all duration-300 border border-gray-100 group"
                tabindex="0" role="region" aria-labelledby="orders-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p id="orders-card" class="text-sm font-medium text-gray-500 mb-1">Total Orders</p>
                        <p class="text-3xl font-bold text-gray-900 mb-2">{{ $totalOrders }}</p>
                        <p class="text-sm text-emerald-600 font-medium flex items-center">
                            <i class="fas fa-arrow-up mr-1"></i>
                            Active
                        </p>
                    </div>
                    <div
                        class="p-4 rounded-2xl bg-linear-to-br from-blue-500 to-blue-600 shadow-lg group-hover:shadow-xl transition-shadow duration-300">
                        <i class="fas fa-shopping-cart text-2xl text-white"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-xl p-8 transform hover:scale-105 transition-all duration-300 border border-gray-100 group"
                tabindex="0" role="region" aria-labelledby="spent-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p id="spent-card" class="text-sm font-medium text-gray-500 mb-1">Total Spent</p>
                        <p class="text-3xl font-bold text-gray-900 mb-2">₦{{ number_format($totalSpent, 2) }}</p>
                        <p class="text-sm text-emerald-600 font-medium flex items-center">
                            <i class="fas fa-wallet mr-1"></i>
                            Analytics
                        </p>
                    </div>
                    <div
                        class="p-4 rounded-2xl bg-linear-to-br from-emerald-500 to-emerald-600 shadow-lg group-hover:shadow-xl transition-shadow duration-300">
                        <i class="fas fa-money-bill-wave text-2xl text-white"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-xl p-8 transform hover:scale-105 transition-all duration-300 border border-gray-100 group"
                tabindex="0" role="region" aria-labelledby="recent-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p id="recent-card" class="text-sm font-medium text-gray-500 mb-1">Recent Orders</p>
                        <p class="text-3xl font-bold text-gray-900 mb-2">{{ $recentOrders->count() }}</p>
                        <p class="text-sm text-purple-600 font-medium flex items-center">
                            <i class="fas fa-clock mr-1"></i>
                            Last 5
                        </p>
                    </div>
                    <div
                        class="p-4 rounded-2xl bg-linear-to-br from-purple-500 to-purple-600 shadow-lg group-hover:shadow-xl transition-shadow duration-300">
                        <i class="fas fa-clock text-2xl text-white"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Quick Actions --}}
        <div class="bg-white rounded-2xl shadow-xl p-8 mb-12 border border-gray-100" role="region"
            aria-labelledby="actions-heading" tabindex="0">
            <h3 id="actions-heading" class="text-2xl font-bold mb-6 text-gray-900">Account Management</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <a href="{{ route('profile.edit') }}"
                    class="group relative overflow-hidden bg-linear-to-br from-blue-500 to-blue-600 rounded-2xl p-6 text-white transform hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-xl">
                    <div class="absolute inset-0 bg-white opacity-0 group-hover:opacity-10 transition-opacity duration-300">
                    </div>
                    <div class="relative z-10">
                        <div class="flex items-center justify-center w-12 h-12 bg-white bg-opacity-20 rounded-xl mb-4">
                            <i class="fas fa-user-edit text-2xl text-white"></i>
                        </div>
                        <h4 class="text-xl font-semibold mb-2">Edit Profile</h4>
                        <p class="text-blue-100 text-sm">Update your personal information</p>
                    </div>
                </a>

                <a href="{{ route('profile.password.index') }}"
                    class="group relative overflow-hidden bg-linear-to-br from-orange-500 to-red-500 rounded-2xl p-6 text-white transform hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-xl">
                    <div class="absolute inset-0 bg-white opacity-0 group-hover:opacity-10 transition-opacity duration-300">
                    </div>
                    <div class="relative z-10">
                        <div class="flex items-center justify-center w-12 h-12 bg-white bg-opacity-20 rounded-xl mb-4">
                            <i class="fas fa-shield-alt text-2xl text-white"></i>
                        </div>
                        <h4 class="text-xl font-semibold mb-2">Security</h4>
                        <p class="text-orange-100 text-sm">Change your password</p>
                    </div>
                </a>

                <a href="{{ route('profile.addresses.index') }}"
                    class="group relative overflow-hidden bg-linear-to-br from-emerald-500 to-teal-500 rounded-2xl p-6 text-white transform hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-xl">
                    <div class="absolute inset-0 bg-white opacity-0 group-hover:opacity-10 transition-opacity duration-300">
                    </div>
                    <div class="relative z-10">
                        <div class="flex items-center justify-center w-12 h-12 bg-white bg-opacity-20 rounded-xl mb-4">
                            <i class="fas fa-map-marker-alt text-2xl text-white"></i>
                        </div>
                        <h4 class="text-xl font-semibold mb-2">Addresses</h4>
                        <p class="text-emerald-100 text-sm">Manage delivery locations</p>
                    </div>
                </a>

                <a href="{{ route('review.my-reviews.index') }}"
                    class="group relative overflow-hidden bg-linear-to-br from-purple-500 to-pink-500 rounded-2xl p-6 text-white transform hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-xl">
                    <div class="absolute inset-0 bg-white opacity-0 group-hover:opacity-10 transition-opacity duration-300">
                    </div>
                    <div class="relative z-10">
                        <div class="flex items-center justify-center w-12 h-12 bg-white bg-opacity-20 rounded-xl mb-4">
                            <i class="fas fa-star text-2xl text-white"></i>
                        </div>
                        <h4 class="text-xl font-semibold mb-2">My Reviews</h4>
                        <p class="text-purple-100 text-sm">View and manage product reviews</p>
                    </div>
                </a>
            </div>
        </div>

        {{-- Recent Orders --}}
        <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100" role="region"
            aria-labelledby="orders-heading" tabindex="0">
            <div class="flex items-center justify-between mb-6">
                <h3 id="orders-heading" class="text-2xl font-bold text-gray-900">Recent Orders</h3>
                <a href="{{ route('item.order.index') }}"
                    class="inline-flex items-center px-4 py-2 bg-indigo-100 hover:bg-indigo-200 text-indigo-700 text-sm font-medium rounded-lg transition-colors duration-200">
                    <i class="fas fa-external-link-alt mr-2"></i>
                    View All
                </a>
            </div>

            @if ($recentOrders->count() > 0)
                <div class="grid gap-4">
                    @foreach ($recentOrders as $index => $order)
                        <div
                            class="group relative overflow-hidden bg-linear-to-r from-gray-50 to-gray-100 rounded-2xl p-6 transform hover:scale-[1.02] transition-all duration-300 hover:shadow-lg border border-gray-200">
                            <div
                                class="absolute inset-0 bg-linear-to-r from-blue-500/5 to-purple-500/5 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            </div>
                            <div class="relative z-10 flex items-center justify-between">
                                <div class="flex items-center space-x-4">
                                    <div
                                        class="w-12 h-12 bg-linear-to-br from-indigo-500 to-purple-600 rounded-2xl flex items-center justify-center text-white font-bold">
                                        #{{ substr($order->id, -2) }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-lg text-gray-900">Order
                                            #{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</p>
                                        <p class="text-sm text-gray-600 flex items-center">
                                            <i class="fas fa-calendar-alt mr-1"></i>
                                            {{ $order->created_at->format('M j, Y \a\t g:i A') }}
                                        </p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-2xl font-bold text-emerald-600 mb-2">
                                        ₦{{ number_format($order->total_amount, 2) }}</p>
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium
                                        @if ($order->orderStatus->name == 'Delivered') @elseif($order->orderStatus->name == 'Processing')
                                        @elseif($order->orderStatus->name == 'Shipped')
                                        @else bg-yellow-100 text-yellow-800 @endif">
                                        <i class="fas fa-circle mr-1 text-xs"></i>
                                        {{ $order->orderStatus->name }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12">
                    <div
                        class="w-24 h-24 mx-auto mb-6 bg-linear-to-br from-gray-200 to-gray-300 rounded-2xl flex items-center justify-center">
                        <i class="fas fa-shopping-bag text-4xl text-gray-400"></i>
                    </div>
                    <h4 class="text-xl font-semibold text-gray-900 mb-2">No orders yet</h4>
                    <p class="text-gray-600 mb-6 max-w-md mx-auto">Start your shopping journey and place your first order
                        to see it here!</p>
                    <a href="{{ route('main.home.index') }}"
                        class="inline-flex items-center px-6 py-3 bg-linear-to-r from-indigo-600 to-purple-600 text-white font-medium rounded-xl hover:from-indigo-700 hover:to-purple-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105">
                        <i class="fas fa-plus mr-2"></i>
                        Start Shopping
                    </a>
                </div>
            @endif
        </div>
    </section>
@endsection
