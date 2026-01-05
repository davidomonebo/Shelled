<?php

namespace App\Services\Gig\DTOs;

use Carbon\Carbon;

class TrackingInfo
{
    public string $status;
    public ?string $location;
    public ?Carbon $estimatedDelivery;
    public array $history;
    public ?array $rawResponse;

    public function __construct(
        string $status,
        ?string $location = null,
        ?Carbon $estimatedDelivery = null,
        array $history = [],
        ?array $rawResponse = null
    ) {
        $this->status = $status;
        $this->location = $location;
        $this->estimatedDelivery = $estimatedDelivery;
        $this->history = $history;
        $this->rawResponse = $rawResponse;
    }

    /**
     * Create from GIG API response
     */
    public static function fromApiResponse(array $data): self
    {
        $history = [];
        if (isset($data['tracking_events'])) {
            $history = array_map(function ($event) {
                return [
                    'status' => $event['status'] ?? 'Unknown',
                    'location' => $event['location'] ?? null,
                    'timestamp' => isset($event['timestamp']) ? Carbon::parse($event['timestamp']) : now(),
                    'description' => $event['description'] ?? null,
                ];
            }, $data['tracking_events']);
        }

        $estimatedDelivery = null;
        if (isset($data['estimated_delivery'])) {
            $estimatedDelivery = Carbon::parse($data['estimated_delivery']);
        }

        return new self(
            status: $data['status'] ?? 'unknown',
            location: $data['current_location'] ?? null,
            estimatedDelivery: $estimatedDelivery,
            history: $history,
            rawResponse: $data
        );
    }

    public function toArray(): array
    {
        return [
            'status' => $this->status,
            'location' => $this->location,
            'estimated_delivery' => $this->estimatedDelivery?->toISOString(),
            'history' => $this->history,
            'raw_response' => $this->rawResponse,
        ];
    }

    public function isDelivered(): bool
    {
        return strtolower($this->status) === 'delivered';
    }

    public function isInTransit(): bool
    {
        return in_array(strtolower($this->status), ['in_transit', 'picked_up']);
    }
}
