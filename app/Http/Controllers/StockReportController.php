<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class StockReportController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::with('category')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%");
                });
            })
            ->when($request->status, function ($query, $status) {
                if ($status === 'out_of_stock') {
                    $query->where('stock', 0);
                }

                if ($status === 'low_stock') {
                    $query->whereBetween('stock', [1, 5]);
                }

                if ($status === 'in_stock') {
                    $query->where('stock', '>', 5);
                }
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $totalProducts = Product::count();

        $totalStock = Product::sum('stock');

        $lowStock = Product::whereBetween('stock', [1, 5])
            ->count();

        $outOfStock = Product::where('stock', 0)
            ->count();

        return view(
            'stock-report.index',
            compact(
                'products',
                'totalProducts',
                'totalStock',
                'lowStock',
                'outOfStock'
            )
        );
    }
}