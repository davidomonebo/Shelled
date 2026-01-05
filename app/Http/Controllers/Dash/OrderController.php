<?php

namespace App\Http\Controllers\Dash;

use App\Http\Controllers\Controller;
use App\Http\Requests\DashOrderUpdateRequest;
use App\Models\Order;
use App\Models\OrderStatus;
use App\Services\Gig\GigOrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    protected $gigOrderService;

    public function __construct(GigOrderService $gigOrderService)
    {
        $this->gigOrderService = $gigOrderService;
    }

    public function index(Request $req)
    {
        $query = Order::with('user', 'orderStatus');

        if ($req->has('q') && $req->q != null) {
            $query->where('id', 'like', '%' . $req->q . '%')
                ->orWhereHas('user', function ($q) use ($req) {
                    $q->where('first_name', 'like', '%' . $req->q . '%')
                        ->orWhere('last_name', 'like', '%' . $req->q . '%')
                        ->orWhere('email', 'like', '%' . $req->q . '%');
                })
                ->orWhereHas('orderStatus', function ($q) use ($req) {
                    $q->where('name', 'like', '%' . $req->q . '%');
                });
        }

        $orders = $query->latest()->paginate(10);

        return view('app.dash.order.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load('user', 'orderItems.product', 'orderStatus', 'address');
        return view('app.dash.order.show', compact('order'));
    }

    public function edit(Order $order)
    {
        $orderStatuses = OrderStatus::all();
        $addresses = $order->user->addresses;
        return view('app.dash.order.edit', compact('order', 'orderStatuses', 'addresses'));
    }

    public function update(DashOrderUpdateRequest $request, Order $order)
    {
        $order->update($request->validated());

        return redirect()->route('admin.order.index')->with('success', 'Order updated successfully.');
    }

    /**
     * Initiate GIG pickup for an order
     */
    public function initiatePickup(Order $order)
    {
        $result = $this->gigOrderService->initiatePickup($order);

        if ($result->success) {
            return redirect()->route('admin.order.show', $order)
                ->with('success', 'GIG pickup initiated successfully! Tracking ID: ' . $result->trackingId);
        } else {
            return redirect()->route('admin.order.show', $order)
                ->with('error', 'Failed to initiate GIG pickup: ' . $result->message);
        }
    }

    /**
     * Get tracking information for an order
     */
    public function getTrackingInfo(Order $order)
    {
        $trackingInfo = $this->gigOrderService->getTrackingInfo($order);

        if ($trackingInfo) {
            return response()->json([
                'success' => true,
                'data' => $trackingInfo
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'No tracking information available'
            ]);
        }
    }
}
