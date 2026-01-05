<?php

namespace App\Http\Controllers\Dash;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index(Request $req)
    {
        // Determine date range
        $period = $req->get('period', 'today');
        $startDate = $this->getStartDate($period);

        // Net Revenue
        $netRevenue = Order::where('created_at', '>=', $startDate)->sum('total_amount');

        // Active Customers
        $activeCustomers = Order::where('created_at', '>=', $startDate)->distinct('user_id')->count();

        // Average Order Price
        $avgOrderPrice = Order::where('created_at', '>=', $startDate)->avg('total_amount') ?? 0;

        // Total Products
        $totalProducts = Product::count();

        // Total Orders
        $totalOrders = Order::count();

        // Pending Orders
        $pendingOrders = Order::where('order_status_id', 1)->count();

        // Low Stock Products (< 5 stock)
        $lowStockProducts = Product::where('stock', '<', 5)->count();

        // New Orders Today
        $newOrdersToday = Order::whereDate('created_at', Carbon::today())->count();

        // Popular Item: Product with highest quantity sold
        $popularProduct = OrderItem::join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.created_at', '>=', $startDate)
            ->groupBy('order_items.product_id')
            ->select('order_items.product_id', DB::raw('SUM(order_items.quantity) as total_sold'))
            ->orderBy('total_sold', 'desc')
            ->first();

        $popularItem = null;
        if ($popularProduct) {
            $product = Product::find($popularProduct->product_id);
            if ($product) {
                $popularItem = [
                    'name' => $product->name,
                    'sold' => $popularProduct->total_sold,
                ];
            }
        }

        // Category Metrics (Simplified query using joins)
        $categoryMetrics = DB::table('categories')
            ->join('products', 'products.category_id', '=', 'categories.id')
            ->join('order_items', 'order_items.product_id', '=', 'products.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.created_at', '>=', $startDate)
            ->groupBy('categories.id', 'categories.name')
            ->select(
                'categories.name',
                DB::raw('SUM(order_items.price * order_items.quantity) as revenue'),
                DB::raw('SUM(order_items.quantity) as orders')
            )
            ->havingRaw('SUM(order_items.price * order_items.quantity) > 0')
            ->get()
            ->map(function ($metric) {
                return [
                    'name' => $metric->name,
                    'revenue' => $metric->revenue,
                    'orders' => $metric->orders,
                    'avg_order' => $metric->orders > 0 ? $metric->revenue / $metric->orders : 0,
                ];
            });

        // Top Products
        $topProducts = OrderItem::join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->where('orders.created_at', '>=', $startDate)
            ->groupBy('order_items.product_id', 'products.name', 'products.price')
            ->select(
                'order_items.product_id',
                'products.name',
                'products.price',
                DB::raw('SUM(order_items.quantity) as total_orders'),
                DB::raw('SUM(order_items.quantity * order_items.price) as total_revenue'),
                DB::raw('MAX(products.stock) as stock')
            )
            ->orderBy('total_revenue', 'desc')
            ->take(5)
            ->get()
            ->map(function ($product) {
                $prod = Product::find($product->product_id);
                return [
                    'product' => $product,
                    'percentage' => 100, // Placeholder, as total revenue needed
                    'revenue' => $product->total_revenue,
                    'orders' => $product->total_orders,
                    'rank' => 0, // Set later
                    'image' => $prod ? $prod->image : null,
                ];
            });

        $totalRevenue = $topProducts->sum('revenue');
        $topProducts = $topProducts->map(function ($item, $index) use ($totalRevenue) {
            $item['rank'] = $index + 1;
            if ($totalRevenue > 0) {
                $item['percentage'] = round(($item['revenue'] / $totalRevenue) * 100);
            } else {
                $item['percentage'] = 0;
            }
            return $item;
        });

        return view("app.dash.home.index", compact(
            'netRevenue',
            'activeCustomers',
            'avgOrderPrice',
            'totalProducts',
            'totalOrders',
            'pendingOrders',
            'lowStockProducts',
            'newOrdersToday',
            'popularItem',
            'categoryMetrics',
            'topProducts',
            'period'
        ));
    }

    private function getStartDate($period)
    {
        return match ($period) {
            'yesterday' => Carbon::yesterday()->startOfDay(),
            'last_7_days' => Carbon::now()->subDays(7)->startOfDay(),
            'last_30_days' => Carbon::now()->subDays(30)->startOfDay(),
            default => Carbon::today()->startOfDay(),
        };
    }
}
