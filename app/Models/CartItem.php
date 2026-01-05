<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'product_id', 'quantity'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Calculate available quantity for a user to add to cart for a product
     */
    public static function getAvailableQuantity(Product $product, $userId)
    {
        $cartQuantity = self::where('product_id', $product->id)
            ->where('user_id', $userId)
            ->sum('quantity');
        return max(0, $product->stock - $cartQuantity);
    }

    /**
     * Calculate remaining stock for updating an existing cart item
     * (current stock + existing cart quantity - new quantity)
     */
    public function getRemainingQuantityForUpdate()
    {
        return ($this->product->stock + $this->quantity) - $this->quantity;
    }

    /**
     * Check if the current cart item quantity is valid against current stock
     */
    public function isQuantityValid()
    {
        return $this->quantity <= $this->product->stock;
    }
}
