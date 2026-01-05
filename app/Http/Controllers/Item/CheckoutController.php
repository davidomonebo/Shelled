<?php

namespace App\Http\Controllers\Item;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class CheckoutController extends Controller
{
    public function index(Request $request)
    {
        $cartItems = $request->user()->cartItems()->with('product')->get();

        if ($cartItems->isEmpty())
            return redirect()->route('item.cart.index')->with('error', 'Your cart is empty.');

        $total = $cartItems->sum(fn($item) => $item->product->price * $item->quantity);
        $addresses = $request->user()->addresses()->orderBy('is_default', 'desc')->orderBy('created_at', 'desc')->get();

        return view('app.item.checkout', compact('cartItems', 'total', 'addresses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'reference' => 'required|string',
            'address_id' => 'required|exists:addresses,id',
        ]);

        // Verify the address belongs to the user
        $address = $request->user()->addresses()->find($request->address_id);
        if (!$address) {
            return redirect()->route('item.checkout.index')->with('error', 'Address not found.');
        }

        $cartItems = $request->user()->cartItems()->with('product')->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('item.checkout.index')->with('error', 'Your cart is empty.');
        }

        // Check stock availability and collect errors
        $stockErrors = [];
        foreach ($cartItems as $item) {
            if ($item->quantity > $item->product->stock) {
                $stockErrors[] = $item->product->name . ' (available: ' . $item->product->stock . ', in cart: ' . $item->quantity . ')';
            }
        }

        if (!empty($stockErrors)) {
            $errorMessage = 'Insufficient stock for: ' . implode(', ', $stockErrors) . '. Please update your cart quantities.';
            return redirect()->route('item.cart.index')->with('error', $errorMessage);
        }

        $total = $cartItems->sum(fn($item) => $item->product->price * $item->quantity);
        $reference = $request->reference;

        // Verify payment with Paystack first
        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
            'Authorization' => 'Bearer ' . config('services.paystack.secret_key'),
        ])->get("https://api.paystack.co/transaction/verify/{$reference}");

        if ($response->failed()) {
            return redirect()->route('item.checkout.index')->with('error', 'Payment verification failed. Please try again.');
        }

        $data = $response->json();

        if (!$data['status'] || $data['data']['status'] !== 'success') {
            return redirect()->route('item.checkout.index')->with('error', 'Payment was not successful. Please try again.');
        }

        // Payment verified, create order
        $orderId = DB::transaction(function () use ($request, $cartItems, $total, $reference, $address) {
            $paidStatus = OrderStatus::where('name', 'Paid')->first();
            if (!$paidStatus) {
                throw new \Exception('Order status not found.');
            }

            $order = Order::create([
                'user_id' => $request->user()->id,
                'order_status_id' => $paidStatus->id,
                'total_amount' => $total,
                'legacy_address' => $address->address, // Keep for backward compatibility
                'address_id' => $address->id,
                'reference' => $reference,
            ]);

            // Move cart items to order items
            foreach ($cartItems as $cartItem) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $cartItem->product_id,
                    'quantity' => $cartItem->quantity,
                    'price' => $cartItem->product->price,
                ]);

                // Reduce product stock
                $cartItem->product->decrement('stock', $cartItem->quantity);
            }

            // Clear cart
            $request->user()->cartItems()->delete();

            return $order->id;
        });

        // On success, redirect to order detail
        $order = Order::find($orderId);
        if ($order) {
            return redirect()->route('item.order.detail', $order)->with('success', 'Payment successful! Your order has been placed.');
        }

        return redirect()->route('item.checkout.index')->with('error', 'Order processing failed. Please contact support.');
    }
}
