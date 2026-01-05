@extends('layouts.main.index')

@section('title', 'My Reviews')

@section('content')
    <section class="container mx-auto px-4 py-8">
        <div class="bg-white p-6 rounded-lg border border-gray-100">
            <div class="flex items-center justify-between mb-6">
                <h1 class="text-2xl font-bold text-gray-900">My Product Reviews</h1>
                <a href="{{ route('profile.overview') }}"
                    class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Back to Profile
                </a>
            </div>

            @if ($reviews->isEmpty())
                <div class="text-center py-12">
                    <div class="w-24 h-24 mx-auto mb-6 bg-gray-100 rounded-2xl flex items-center justify-center">
                        <i class="fas fa-star text-4xl text-gray-400"></i>
                    </div>
                    <h4 class="text-xl font-semibold text-gray-900 mb-2">No reviews yet</h4>
                    <p class="text-gray-600 mb-6 max-w-md mx-auto">You haven't reviewed any products yet. Start sharing your
                        experiences!</p>
                    <a href="{{ route('item.order.index') }}"
                        class="inline-flex items-center px-6 py-3 bg-blue-600 text-white font-medium rounded-xl hover:bg-blue-700 transition-all duration-300">
                        <i class="fas fa-shopping-bag mr-2"></i>
                        View My Orders
                    </a>
                </div>
            @else
                <div class="space-y-6">
                    @foreach ($reviews as $review)
                        <div class="border border-gray-200 rounded-lg p-6 flex flex-col md:flex-row gap-6">
                            <div class="flex-shrink-0">
                                <div class="w-20 h-20 rounded-lg bg-gray-50 overflow-hidden">
                                    <img src="{{ $review->product->image ?? 'https://via.placeholder.com/120' }}"
                                        alt="{{ $review->product->name }}" class="w-full h-full object-contain">
                                </div>
                            </div>

                            <div class="flex-grow">
                                <div class="flex items-center justify-between mb-2">
                                    <h3 class="text-lg font-semibold text-gray-900">
                                        <a href="{{ route('main.product.detail', $review->product->id) }}"
                                            class="hover:underline">
                                            {{ $review->product->name }}
                                        </a>
                                    </h3>
                                    <span class="text-sm text-gray-500">
                                        Reviewed {{ $review->created_at->diffForHumans() }}
                                    </span>
                                </div>

                                <div class="flex items-center gap-1 mb-3">
                                    @for ($i = 0; $i < 5; $i++)
                                        @if ($i < $review->score)
                                            <i class="fas fa-star text-yellow-400"></i>
                                        @else
                                            <i class="far fa-star text-gray-300"></i>
                                        @endif
                                    @endfor
                                </div>

                                <p class="text-gray-700 mb-3">{{ $review->comment }}</p>

                                <div class="flex items-center gap-4 text-sm text-gray-600">
                                    <span>Order #{{ $review->orderItem->order->id }}</span>
                                    <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full">
                                        {{ $review->orderItem->order->orderStatus->name }}
                                    </span>
                                </div>
                            </div>

                            <div class="flex flex-col gap-2 justify-center">
                                <a href="{{ route('item.order.detail', $review->orderItem->order) }}#review-section"
                                    class="px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700 transition-colors text-center">
                                    <i class="fas fa-edit mr-1"></i>
                                    Edit Review
                                </a>
                                <a href="{{ route('main.product.detail', $review->product->id) }}"
                                    class="px-4 py-2 bg-gray-100 text-gray-700 text-sm rounded-lg hover:bg-gray-200 transition-colors text-center">
                                    <i class="fas fa-eye mr-1"></i>
                                    View Product
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $reviews->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection
