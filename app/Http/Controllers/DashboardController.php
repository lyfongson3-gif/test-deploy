<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Sale;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        // =========================
        // Inventory Summary
        // =========================

        $totalProducts = Product::count();

        $totalCategories = Category::where('active', true)->count();

        $totalStock = Product::sum('stock');

        $lowStock = Product::whereBetween('stock', [1, 10])->count();

        $outOfStock = Product::where('stock', 0)->count();

        $stockValue = Product::selectRaw('SUM(price * stock) as total')
            ->value('total') ?? 0;


        // =========================
        // Recent Products
        // =========================

        $recentProducts = Product::with('category')
            ->latest()
            ->take(5)
            ->get();


        // =========================
        // Low Stock Products
        // =========================

        $lowStockProducts = Product::whereBetween('stock', [1, 10])
            ->orderBy('stock')
            ->take(5)
            ->get();


        // =========================
        // Out of Stock Products
        // =========================

        $outOfStockProducts = Product::where('stock', 0)
            ->take(5)
            ->get();


        // =========================
        // Sales Overview
        // =========================

        $todaySales = Sale::where('status', 'completed')
            ->whereDate('created_at', today())
            ->sum('total_amount');

        $monthSales = Sale::where('status', 'completed')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total_amount');

        $totalSales = Sale::where('status', 'completed')
            ->sum('total_amount');

        $weeklySales = Sale::where('status', 'completed')
            ->whereBetween('created_at', [
                now()->subDays(6)->startOfDay(),
                now()->endOfDay(),
            ])
            ->selectRaw('DATE(created_at) as date, SUM(total_amount) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $saleChartLabels = [];
        $saleChartData = [];

        for ($i = 6; $i >= 0; $i--) {

            $date = now()->subDays($i);

            $saleChartLabels[] = $date->format('M d');

            $saleChartData[] = (float) (
                $weeklySales->firstWhere(
                    'date',
                    $date->format('Y-m-d')
                )->total ?? 0
            );
        }

        $orderStatus = [
            'pending' => Order::where('status', 'pending')->count(),
            'completed' => Order::where('status', 'completed')->count(),
            'cancelled' => Order::where('status', 'cancelled')->count(),
        ];

        $recentOrders = Order::with('product')
            ->latest()
            ->take(5)
            ->get();


        return view('dashboard', compact(
            'totalProducts',
            'totalCategories',
            'totalStock',
            'lowStock',
            'outOfStock',
            'stockValue',
            'recentProducts',
            'lowStockProducts',
            'outOfStockProducts',
            'todaySales',
            'monthSales',
            'totalSales',
            'saleChartLabels',
            'saleChartData',
            'orderStatus',
            'recentOrders'
        ));
    }
}