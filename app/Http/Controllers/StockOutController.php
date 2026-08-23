<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockOut;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockOutController extends Controller
{
    // Show Stock Out page
    public function index()
    {
        $stockOuts = StockOut::with('product')
            ->latest()
            ->paginate(5);

        $products = Product::orderBy('name')->get();

        return view('stock_out.index', compact(
            'stockOuts',
            'products'
        ));
    }

    // Save Stock Out
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'unit_price' => 'nullable|numeric|min:0',
            'note' => 'nullable|string|max:1000',
        ]);

        DB::transaction(function () use ($validated) {

            $product = Product::findOrFail(
                $validated['product_id']
            );

            // Prevent negative stock
            if ($validated['quantity'] > $product->stock) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'quantity' => 'Not enough stock available. Current stock: ' . $product->stock,
                ]);
            }

            // Create stock-out record
            StockOut::create($validated);

            // Decrease product stock
            $product->decrement(
                'stock',
                $validated['quantity']
            );
        });

        return redirect()
            ->route('stock-out.index')
            ->with('success', 'Stock removed successfully.');
    }
}