<?php

namespace App\Http\Controllers\Item;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    public function index(Request $req)
    {
        $query = $req->user()->orders()->with('orderStatus');

        if ($req->has('q') && $req->q != null) {
            $query->where('id', 'like', '%' . $req->q . '%')
                ->orWhereHas('orderStatus', function ($q) use ($req) {
                    $q->where('name', 'like', '%' . $req->q . '%');
                });
        }

        $orders = $query->latest()->paginate(10);

        return view("app.item.my-orders.index", compact("orders"));
    }

    public function detail(Request $req, Order $order)
    {
        if ($order->user_id !== $req->user()->id) {
            abort(403, 'Unauthorized action.');
        }

        $order->load('orderItems.product', 'orderStatus', 'address');

        return view("app.item.my-orders.detail", compact("order"));
    }
}
