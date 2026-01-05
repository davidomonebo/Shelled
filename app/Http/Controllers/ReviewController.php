<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReviewRequest;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Rating;
use App\Services\ReviewService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    protected $reviewService;

    public function __construct(ReviewService $reviewService)
    {
        $this->reviewService = $reviewService;
    }

    /**
     * Show the form for creating a new review for a specific order item
     */
    public function create(Request $request, Order $order, OrderItem $orderItem)
    {
        // Check if user can review this product
        if (!$this->reviewService->canReview($order, $orderItem)) {
            abort(403, 'You cannot review this product at this time.');
        }

        return view('app.item.reviews.create', [
            'order' => $order,
            'orderItem' => $orderItem,
            'existingReview' => $orderItem->rating
        ]);
    }

    /**
     * Store a newly created review in storage
     */
    public function store(ReviewRequest $request, Order $order, OrderItem $orderItem)
    {
        // Check if user can review this product
        if (!$this->reviewService->canReview($order, $orderItem)) {
            abort(403, 'You cannot review this product at this time.');
        }

        $validated = $request->validated();

        $review = $this->reviewService->createReview(
            Auth::id(),
            $orderItem->id,
            $orderItem->product_id,
            $validated['score'],
            $validated['comment']
        );

        return redirect()->route('item.order.detail', $order)
            ->with('success', 'Your review has been submitted successfully!')
            ->withFragment('review-section');
    }

    /**
     * Show the form for editing the specified review
     */
    public function edit(Request $request, Order $order, OrderItem $orderItem, Rating $review)
    {
        // Check if user can edit this review
        if (!$this->reviewService->canEditReview($review)) {
            abort(403, 'You cannot edit this review.');
        }

        return view('app.item.reviews.edit', [
            'order' => $order,
            'orderItem' => $orderItem,
            'review' => $review
        ]);
    }

    /**
     * Update the specified review in storage
     */
    public function update(ReviewRequest $request, Order $order, OrderItem $orderItem, Rating $review)
    {
        // Check if user can edit this review
        if (!$this->reviewService->canEditReview($review)) {
            abort(403, 'You cannot edit this review.');
        }

        $validated = $request->validated();

        $this->reviewService->updateReview(
            $review,
            $validated['score'],
            $validated['comment']
        );

        return redirect()->route('item.order.detail', $order)
            ->with('success', 'Your review has been updated successfully!')
            ->withFragment('review-section');
    }

    /**
     * Display a listing of the user's reviews
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $reviews = $user->ratings()
            ->with(['product', 'orderItem.order'])
            ->latest()
            ->paginate(10);

        return view('app.item.reviews.index', compact('reviews'));
    }

    /**
     * Show the specified review
     */
    public function show(Request $request, Rating $review)
    {
        if ($review->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        $review->load(['product', 'orderItem.order']);

        return view('app.item.reviews.show', compact('review'));
    }
}
