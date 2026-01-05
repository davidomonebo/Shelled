<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_status_id',
        'total_amount',
        'legacy_address',
        'address_id',
        'reference',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function orderStatus()
    {
        return $this->belongsTo(OrderStatus::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function address()
    {
        return $this->belongsTo(Address::class);
    }

    public function logistics()
    {
        return $this->hasOne(OrderLogistics::class);
    }

    // Accessors that delegate to logistics
    public function getGigTrackingUrlAttribute(): ?string
    {
        return $this->logistics?->tracking_url;
    }

    public function getPickupStatusAttribute(): ?string
    {
        return $this->logistics?->status;
    }

    // Helper to get detailed tracking info
    public function getActiveLogistics(): ?OrderLogistics
    {
        return $this->logistics()->where('provider', 'gig')->first();
    }

    // Initialize logistics record when needed
    public function initializeLogistics(string $provider = 'gig'): OrderLogistics
    {
        return $this->logistics()->create(['provider' => $provider]);
    }
}
