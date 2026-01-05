<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderLogistics extends Model
{
    protected $fillable = [
        'order_id',
        'provider',
        'provider_reference',
        'status',
        'status_details',
        'pickup_initiated_at',
        'estimated_delivery',
        'actual_delivery',
        'tracking_url',
        'api_raw_response',
        'last_sync_at',
        'sync_attempts',
        'error_message',
    ];

    protected $casts = [
        'status_details' => 'array',
        'api_raw_response' => 'array',
        'pickup_initiated_at' => 'datetime',
        'estimated_delivery' => 'datetime',
        'actual_delivery' => 'datetime',
        'last_sync_at' => 'datetime',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    // Accessors
    public function getIsDeliveredAttribute(): bool
    {
        return $this->status === 'delivered';
    }

    public function getIsInTransitAttribute(): bool
    {
        return in_array($this->status, ['picked_up', 'in_transit']);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'delivered' => '<span class="badge badge-success">Delivered</span>',
            'in_transit' => '<span class="badge badge-info">In Transit</span>',
            'picked_up' => '<span class="badge badge-primary">Picked Up</span>',
            'failed' => '<span class="badge badge-danger">Failed</span>',
            'pending' => '<span class="badge badge-warning">Pending</span>',
            'cancelled' => '<span class="badge badge-secondary">Cancelled</span>',
            default => '<span class="badge badge-secondary">Unknown</span>'
        };
    }

    // Update order's high-level status when GIG status changes
    public function updateOrderStatus(): void
    {
        $newStatusId = match ($this->status) {
            'picked_up', 'in_transit' => OrderStatus::where('name', 'Shipped')->first()?->id,
            'delivered' => OrderStatus::where('name', 'Delivered')->first()?->id,
            'failed' => OrderStatus::where('name', 'Cancelled')->first()?->id,
            default => null
        };

        if ($newStatusId) {
            $this->order->update(['order_status_id' => $newStatusId]);
        }
    }
}
