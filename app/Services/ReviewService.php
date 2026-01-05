<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Rating;
use Illuminate\Support\Facades\Auth;

class ReviewService
{
    /**
     * Check if user can review a specific product
     */
    public function canReview(Order $order, OrderItem $orderItem): bool
    {
        // Check if order belongs to user
        if ($order->user_id !== Auth::id()) {
            return false;
        }

        // Check if order is delivered
        if ($order->orderStatus->name !== 'Delivered') {
            return false;
        }

        // Check if this order item has already been reviewed
        if ($orderItem->rating) {
            return false;
        }

        return true;
    }

    /**
     * Check if user can edit a specific review
     */
    public function canEditReview(Rating $review): bool
    {
        // Check if review belongs to user
        if ($review->user_id !== Auth::id()) {
            return false;
        }

        return true;
    }

    /**
     * Create a new review
     */
    public function createReview(int $userId, int $orderItemId, int $productId, int $score, ?string $comment): Rating
    {
        return Rating::create([
            'user_id' => $userId,
            'order_item_id' => $orderItemId,
            'product_id' => $productId,
            'score' => $score,
            'comment' => $comment
        ]);
    }

    /**
     * Update an existing review
     */
    public function updateReview(Rating $review, int $score, ?string $comment): Rating
    {
        $review->update([
            'score' => $score,
            'comment' => $comment
        ]);

        return $review;
    }

    /**
     * Get all reviews for a user
     */
    public function getUserReviews(int $userId)
    {
        return Rating::where('user_id', $userId)
            ->with(['product', 'orderItem.order'])
            ->latest()
            ->get();
    }

    /**
     * Get review for a specific order item
     */
    public function getReviewForOrderItem(int $orderItemId): ?Rating
    {
        return Rating::where('order_item_id', $orderItemId)->first();
    }
}
