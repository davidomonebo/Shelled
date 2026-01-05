<?php

namespace App\Http\Controllers\Item;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CartItem;
use App\Models\Product;

class CartController extends Controller
{
    public function index(Request $req)
    {
        $cartItems = $req->user()->cartItems()->with('product')->get();

        // Check for invalid items (where quantity > stock)
        $hasInvalidItems = $cartItems->some(function ($item) {
            return $item->quantity > $item->product->stock;
        });

        return view("app.item.cart", compact('cartItems', 'hasInvalidItems'));
    }

    public function add(Request $req)
    {
        $req->validate([
            'quantity' => 'required|integer|min:1',
            'product_id' => 'required|exists:products,id',
        ]);

        $product = Product::findOrFail($req->product_id);

        // Check if user can add this quantity
        $availableQuantity = CartItem::getAvailableQuantity($product, $req->user()->id);

        if ($req->quantity > $availableQuantity) {
            $errorMessage = 'Cannot add this quantity. Only ' . $availableQuantity . ' more items available.';

            if ($req->expectsJson() || $req->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $errorMessage,
                    'available_quantity' => $availableQuantity
                ], 422);
            }

            return back()->with('error', $errorMessage);
        }

        $cartItem = $req->user()->cartItems()->where('product_id', $product->id)->first();

        if ($cartItem) {
            $cartItem->increment('quantity', $req->quantity);
            $newQuantity = $cartItem->quantity;
        } else {
            $cartItem = $req->user()->cartItems()->create([
                'product_id' => $product->id,
                'quantity' => $req->quantity,
            ]);
            $newQuantity = $req->quantity;
        }

        $cartCount = $req->user()->cartItems()->sum('quantity');

        $message = 'Product added to cart.';

        if ($req->expectsJson() || $req->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'cart_count' => $cartCount,
                'cart_item' => [
                    'id' => $cartItem->id,
                    'quantity' => $newQuantity,
                    'product_name' => $product->name
                ]
            ]);
        }

        return back()->with('success', $message);
    }

    public function remove(Request $req, CartItem $cartItem)
    {
        if ($cartItem->user_id !== $req->user()->id) {
            $errorMessage = 'You are not authorized to remove this item.';

            if ($req->expectsJson() || $req->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $errorMessage
                ], 403);
            }

            return back()->with('error', $errorMessage);
        }

        $cartItem->delete();
        $cartCount = $req->user()->cartItems()->sum('quantity');
        $message = 'Product removed from cart.';

        if ($req->expectsJson() || $req->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'cart_count' => $cartCount,
                'removed_item_id' => $cartItem->id
            ]);
        }

        return back()->with('success', $message);
    }

    public function update(Request $req, CartItem $cartItem)
    {
        $req->validate(['quantity' => 'required|integer|min:1']);

        if ($cartItem->user_id !== $req->user()->id) {
            $errorMessage = 'You are not authorized to update this item.';

            if ($req->expectsJson() || $req->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $errorMessage
                ], 403);
            }

            return back()->with('error', $errorMessage);
        }

        // Check if the new quantity is valid against current stock
        // Available stock = current_stock + existing_cart_quantity (because we're replacing)
        $availableStockForUpdate = $cartItem->product->stock + $cartItem->quantity;

        if ($req->quantity > $availableStockForUpdate) {
            $errorMessage = 'Cannot update to this quantity. Only ' . $availableStockForUpdate . ' items available.';

            if ($req->expectsJson() || $req->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $errorMessage,
                    'available_quantity' => $availableStockForUpdate
                ], 422);
            }

            return back()->with('error', $errorMessage);
        }

        $oldQuantity = $cartItem->quantity;
        $cartItem->update(['quantity' => $req->quantity]);
        $cartCount = $req->user()->cartItems()->sum('quantity');

        $itemTotal = $cartItem->product->price * $req->quantity;
        $subtotal = $req->user()->cartItems()->get()->sum(fn($item) => $item->product->price * $item->quantity);

        $message = 'Cart updated.';

        if ($req->expectsJson() || $req->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'cart_count' => $cartCount,
                'cart_item' => [
                    'id' => $cartItem->id,
                    'quantity' => $req->quantity,
                    'old_quantity' => $oldQuantity,
                    'item_total' => $itemTotal,
                    'subtotal' => $subtotal,
                    'product_name' => $cartItem->product->name
                ]
            ]);
        }

        return back()->with('success', $message);
    }

    public function clear(Request $req)
    {
        $req->user()->cartItems()->delete();
        $message = 'All cart items cleared.';

        if ($req->expectsJson() || $req->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'cart_count' => 0
            ]);
        }

        return back()->with('success', $message);
    }
}
