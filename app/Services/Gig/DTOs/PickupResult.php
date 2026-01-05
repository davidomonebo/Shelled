<?php

namespace App\Services\Gig\DTOs;

class PickupResult
{
    public bool $success;
    public ?string $trackingId;
    public string $message;
    public ?array $rawResponse;

    public function __construct(bool $success, ?string $trackingId = null, string $message = '', ?array $rawResponse = null)
    {
        $this->success = $success;
        $this->trackingId = $trackingId;
        $this->message = $message;
        $this->rawResponse = $rawResponse;
    }

    public static function success(string $trackingId, ?array $rawResponse = null): self
    {
        return new self(true, $trackingId, 'Pickup initiated successfully', $rawResponse);
    }

    public static function failure(string $message, ?array $rawResponse = null): self
    {
        return new self(false, null, $message, $rawResponse);
    }

    public function toArray(): array
    {
        return [
            'success' => $this->success,
            'tracking_id' => $this->trackingId,
            'message' => $this->message,
            'raw_response' => $this->rawResponse,
        ];
    }
}
