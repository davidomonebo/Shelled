@extends('layouts.main.index')

@section('title', 'Edit Review')

@section('content')
    <section class="container mx-auto px-4 py-8">
        <div class="bg-white p-6 rounded-lg border border-gray-100 max-w-2xl mx-auto">
            <h1 class="text-2xl font-bold text-gray-900 mb-6">Edit Your Review</h1>

            <div class="mb-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-2">Product Information</h2>
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded bg-gray-50 overflow-hidden">
                        <img src="{{ $orderItem->product->image ?? 'https://via.placeholder.com/120' }}"
                            alt="{{ $orderItem->product->name }}" class="w-full h-full object-contain">
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">{{ $orderItem->product->name }}</h3>
                        <p class="text-gray-600">Order #{{ $order->id }}</p>
                    </div>
                </div>
            </div>

            <form method="POST"
                action="{{ route('review.update', ['order' => $order, 'orderItem' => $orderItem, 'review' => $review]) }}"
                class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label for="score" class="block text-sm font-medium text-gray-700 mb-2">Rating</label>
                    <div class="flex items-center gap-2">
                        @for ($i = 1; $i <= 5; $i++)
                            <div class="flex items-center">
                                <input type="radio" id="score-{{ $i }}" name="score"
                                    value="{{ $i }}" class="sr-only"
                                    {{ old('score', $review->score) == $i ? 'checked' : '' }}>
                                <label for="score-{{ $i }}" class="cursor-pointer">
                                    <i
                                        class="fas fa-star text-2xl {{ old('score', $review->score) >= $i ? 'text-yellow-400' : 'text-gray-300' }}"></i>
                                </label>
                            </div>
                        @endfor
                    </div>
                    @error('score')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="comment" class="block text-sm font-medium text-gray-700 mb-2">Your Review</label>
                    <textarea id="comment" name="comment" rows="6"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        placeholder="Share your experience with this product...">{{ old('comment', $review->comment) }}</textarea>
                    @error('comment')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end gap-4">
                    <a href="{{ route('item.order.detail', $order) }}#review-section"
                        class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors">
                        Cancel
                    </a>
                    <button type="submit"
                        class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                        Update Review
                    </button>
                </div>
            </form>
        </div>
    </section>
@endsection
