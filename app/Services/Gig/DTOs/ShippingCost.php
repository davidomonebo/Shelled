<?php

namespace App\Services\Gig\DTOs;

class ShippingCost
{
    public float $amount;
    public string $currency;
    public array $breakdown;
    public ?int $estimatedDays;

    public function __construct(
        float $amount,
        string $currency = 'NGN',
        array $breakdown = [],
        ?int $estimatedDays = null
    ) {
        $this->amount = $amount;
        $this->currency = $currency;
        $this->breakdown = $breakdown;
        $this->estimatedDays = $estimatedDays;
    }

    /**
     * Create from GIG API response
     */
    public static function fromApiResponse(array $data): self
    {
        return new self(
            amount: (float) ($data['total_cost'] ?? $data['cost'] ?? 0),
            currency: $data['currency'] ?? 'NGN',
            breakdown: $data['cost_breakdown'] ?? [],
            estimatedDays: $data['estimated_delivery_days'] ?? null
        );
    }

    public function toArray(): array
    {
        return [
            'amount' => $this->amount,
            'currency' => $this->currency,
            'breakdown' => $this->breakdown,
            'estimated_days' => $this->estimatedDays,
            'formatted_amount' => $this->formatAmount(),
        ];
    }

    public function formatAmount(): string
    {
        return number_format($this->amount, 2) . ' ' . $this->currency;
    }

    public function getBaseCost(): float
    {
        return $this->amount;
    }

    public function hasBreakdown(): bool
    {
        return !empty($this->breakdown);
    }
}
