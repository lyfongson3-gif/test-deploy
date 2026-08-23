<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockIn;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockInController extends Controller
{
    // Show Stock In page
    public function index()
    {
        $stockIns = StockIn::with('product')
            ->latest()
            ->paginate(5);

        $products = Product::orderBy('name')->get();

        return view('stock_in.index', compact('stockIns', 'products'));
    }

    // Save Stock In
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'unit_cost' => 'nullable|numeric|min:0',
            'note' => 'nullable|string|max:1000',
        ]);

        DB::transaction(function () use ($validated) {

            // Create stock-in record
            StockIn::create($validated);

            // Increase product stock
            $product = Product::findOrFail($validated['product_id']);

            $product->increment(
                'stock',
                $validated['quantity']
            );
        });

        return redirect()
            ->route('stock-in.index')
            ->with('success', 'Stock added successfully.');
    }
}