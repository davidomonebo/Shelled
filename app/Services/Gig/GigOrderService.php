<?php

namespace App\Services\Gig;

use App\Models\Order;
use App\Models\OrderLogistics;
use App\Services\Gig\DTOs\PickupResult;
use Illuminate\Support\Facades\Log;

class GigOrderService extends GigApiClient
{
    /**
     * Initiate pickup for an order
     */
    public function initiatePickup(Order $order): PickupResult
    {
        try {
            // Initialize logistics record if it doesn't exist
            $logistics = $order->logistics()->firstOrCreate([
                'provider' => 'gig'
            ]);

            // Prepare pickup data
            $pickupData = $this->preparePickupData($order);

            // Make API request
            $response = $this->makeRequest('POST', '/pickup', [
                'json' => $pickupData
            ]);

            // Validate response
            $this->validateResponse($response, ['tracking_id', 'status']);

            // Update logistics record
            $logistics->update([
                'provider_reference' => $response['tracking_id'],
                'status' => $response['status'],
                'status_details' => $response['status_details'] ?? null,
                'tracking_url' => $response['tracking_url'] ?? null,
                'api_raw_response' => $response,
                'pickup_initiated_at' => now(),
                'last_sync_at' => now(),
                'sync_attempts' => 1
            ]);

            // Update order status based on GIG response
            $logistics->updateOrderStatus();

            return PickupResult::success($response['tracking_id'], $response);
        } catch (\Exception $e) {
            Log::error("GIG Pickup failed for order {$order->id}", [
                'error' => $e->getMessage()
            ]);

            return PickupResult::failure($e->getMessage());
        }
    }

    /**
     * Prepare pickup data for GIG API
     */
    protected function preparePickupData(Order $order): array
    {
        return [
            'order_reference' => $order->reference,
            'customer_name' => $order->user->first_name . ' ' . $order->user->last_name,
            'customer_phone' => $order->user->phone,
            'pickup_address' => $this->getPickupAddress(),
            'delivery_address' => $this->getDeliveryAddress($order),
            'package_details' => $this->getPackageDetails($order),
            'special_instructions' => 'Handle with care'
        ];
    }

    /**
     * Get pickup address (warehouse/store location)
     */
    protected function getPickupAddress(): array
    {
        return [
            'name' => config('app.name', 'Megcart Store'),
            'address' => '123 Commerce Street, Lagos, Nigeria',
            'city' => 'Lagos',
            'state' => 'Lagos',
            'postal_code' => '100001',
            'country' => 'Nigeria',
            'phone' => '+23412345678'
        ];
    }

    /**
     * Get delivery address from order
     */
    protected function getDeliveryAddress(Order $order): array
    {
        if ($order->address) {
            return [
                'name' => $order->address->name,
                'address' => $order->address->address,
                'city' => $order->address->city,
                'state' => $order->address->state,
                'postal_code' => $order->address->postal_code,
                'country' => 'Nigeria',
                'phone' => $order->address->phone
            ];
        }

        // Fallback to legacy address
        return [
            'name' => $order->user->first_name . ' ' . $order->user->last_name,
            'address' => $order->legacy_address,
            'city' => 'Lagos',
            'state' => 'Lagos',
            'postal_code' => '100001',
            'country' => 'Nigeria',
            'phone' => $order->user->phone
        ];
    }

    /**
     * Get package details from order
     */
    protected function getPackageDetails(Order $order): array
    {
        $items = [];
        $totalWeight = 0;
        $totalValue = 0;

        foreach ($order->orderItems as $item) {
            $items[] = [
                'description' => $item->product->name,
                'quantity' => $item->quantity,
                'weight' => 0.5, // Default weight in kg
                'value' => $item->price * $item->quantity
            ];

            $totalWeight += 0.5 * $item->quantity;
            $totalValue += $item->price * $item->quantity;
        }

        return [
            'items' => $items,
            'total_weight' => $totalWeight,
            'total_value' => $totalValue,
            'currency' => 'NGN',
            'package_type' => 'box'
        ];
    }

    /**
     * Get tracking information for an order
     */
    public function getTrackingInfo(Order $order): ?array
    {
        $logistics = $order->logistics()->where('provider', 'gig')->first();

        if (!$logistics || !$logistics->provider_reference) {
            return null;
        }

        try {
            $response = $this->makeRequest('GET', "/tracking/{$logistics->provider_reference}");

            // Update logistics record with latest status
            $logistics->update([
                'status' => $response['status'] ?? $logistics->status,
                'status_details' => $response['status_details'] ?? $logistics->status_details,
                'estimated_delivery' => $response['estimated_delivery'] ?? $logistics->estimated_delivery,
                'actual_delivery' => $response['actual_delivery'] ?? $logistics->actual_delivery,
                'last_sync_at' => now(),
                'sync_attempts' => $logistics->sync_attempts + 1
            ]);

            // Update order status based on GIG response
            $logistics->updateOrderStatus();

            return $response;
        } catch (\Exception $e) {
            Log::error("Failed to get tracking info for order {$order->id}", [
                'error' => $e->getMessage()
            ]);

            return null;
        }
    }

    /**
     * Get shipping cost estimate
     */
    public function getShippingCost(Order $order): ?float
    {
        try {
            $response = $this->makeRequest('POST', '/shipping-cost', [
                'json' => [
                    'pickup_address' => $this->getPickupAddress(),
                    'delivery_address' => $this->getDeliveryAddress($order),
                    'package_details' => $this->getPackageDetails($order)
                ]
            ]);

            return $response['cost'] ?? null;
        } catch (\Exception $e) {
            Log::error("Failed to get shipping cost for order {$order->id}", [
                'error' => $e->getMessage()
            ]);

            return null;
        }
    }
}
