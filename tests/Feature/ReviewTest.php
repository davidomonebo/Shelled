<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatus;
use App\Models\Product;
use App\Models\Rating;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewTest extends TestCase
{
    use RefreshDatabase;

    protected $user;
    protected $order;
    protected $orderItem;
    protected $product;

    protected function setUp(): void
    {
        parent::setUp();

        // Create test data
        $this->user = User::factory()->create();
        $this->product = Product::factory()->create(['price' => 1000]);

        // Create delivered order status
        $deliveredStatus = OrderStatus::create([
            'name' => 'Delivered',
            'color' => 'green',
            'number' => 5
        ]);

        // Create order
        $this->order = Order::create([
            'user_id' => $this->user->id,
            'order_status_id' => $deliveredStatus->id,
            'total_amount' => 1000,
            'reference' => 'TEST-' . time()
        ]);

        // Create order item
        $this->orderItem = OrderItem::create([
            'order_id' => $this->order->id,
            'product_id' => $this->product->id,
            'quantity' => 1,
            'price' => 1000
        ]);
    }

    /** @test */
    public function user_can_create_review_for_delivered_order()
    {
        $response = $this->actingAs($this->user)
            ->post(route('review.store', [
                'order' => $this->order,
                'orderItem' => $this->orderItem
            ]), [
                'score' => 5,
                'comment' => 'Great product!'
            ]);

        $response->assertRedirect(route('item.order.detail', $this->order));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('ratings', [
            'user_id' => $this->user->id,
            'order_item_id' => $this->orderItem->id,
            'product_id' => $this->product->id,
            'score' => 5,
            'comment' => 'Great product!'
        ]);
    }

    /** @test */
    public function user_cannot_create_review_for_non_delivered_order()
    {
        // Change order status to Processing
        $processingStatus = OrderStatus::create([
            'name' => 'Processing',
            'color' => 'blue',
            'number' => 3
        ]);

        $this->order->update(['order_status_id' => $processingStatus->id]);

        $response = $this->actingAs($this->user)
            ->post(route('review.store', [
                'order' => $this->order,
                'orderItem' => $this->orderItem
            ]), [
                'score' => 5,
                'comment' => 'Great product!'
            ]);

        $response->assertStatus(403);
    }

    /** @test */
    public function user_can_edit_their_own_review()
    {
        // Create a review first
        $review = Rating::create([
            'user_id' => $this->user->id,
            'order_item_id' => $this->orderItem->id,
            'product_id' => $this->product->id,
            'score' => 4,
            'comment' => 'Good product'
        ]);

        $response = $this->actingAs($this->user)
            ->put(route('review.update', [
                'order' => $this->order,
                'orderItem' => $this->orderItem,
                'review' => $review
            ]), [
                'score' => 5,
                'comment' => 'Excellent product!'
            ]);

        $response->assertRedirect(route('item.order.detail', $this->order));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('ratings', [
            'id' => $review->id,
            'score' => 5,
            'comment' => 'Excellent product!'
        ]);
    }

    /** @test */
    public function user_cannot_edit_others_review()
    {
        $otherUser = User::factory()->create();
        $review = Rating::create([
            'user_id' => $otherUser->id,
            'order_item_id' => $this->orderItem->id,
            'product_id' => $this->product->id,
            'score' => 4,
            'comment' => 'Good product'
        ]);

        $response = $this->actingAs($this->user)
            ->put(route('review.update', [
                'order' => $this->order,
                'orderItem' => $this->orderItem,
                'review' => $review
            ]), [
                'score' => 5,
                'comment' => 'Excellent product!'
            ]);

        $response->assertStatus(403);
    }
}
