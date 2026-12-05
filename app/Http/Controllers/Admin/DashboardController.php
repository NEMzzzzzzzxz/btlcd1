<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Motorcycle;
use App\Models\Order;
use App\Models\Promotion;
use App\Models\Warranty;

class DashboardController extends Controller
{
    public function index()
    {
        $motoAgg = Motorcycle::selectRaw('COUNT(*) as models_count, COALESCE(SUM(stock), 0) as total_stock')->first();
        $orderAgg = Order::selectRaw("
            COUNT(*) as total_orders,
            SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_orders,
            COALESCE(SUM(CASE WHEN status != 'cancelled' THEN final_amount ELSE 0 END), 0) as total_revenue
        ")->first();

        $stats = [
            'motorcycle_models' => (int) ($motoAgg->models_count ?? 0),
            'total_stock' => (int) ($motoAgg->total_stock ?? 0),
            'brands_count' => Brand::count(),
            'categories_count' => Category::count(),
            'customers_count' => Customer::count(),
            'orders_count' => (int) ($orderAgg->total_orders ?? 0),
            'pending_orders' => (int) ($orderAgg->pending_orders ?? 0),
            'active_promotions' => Promotion::currentlyValid()->count(),
            'active_warranties' => Warranty::where('status', 'active')->count(),
            'total_revenue' => (float) ($orderAgg->total_revenue ?? 0),
        ];

        $recentOrders = Order::with(['customer', 'items.motorcycle', 'warranty'])
            ->orderByDesc('order_date')
            ->take(6)
            ->get();

        $lowStockMotorcycles = Motorcycle::with(['brand', 'category'])
            ->where('stock', '<=', 5)
            ->orderBy('stock', 'asc')
            ->take(6)
            ->get();

        $brandsBreakdown = Brand::withCount('motorcycles')
            ->orderByDesc('motorcycles_count')
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'recentOrders',
            'lowStockMotorcycles',
            'brandsBreakdown'
        ));
    }

    public function erd()
    {
        return view('admin.erd');
    }
}
