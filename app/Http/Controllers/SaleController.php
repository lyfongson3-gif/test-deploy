<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::with('product')
            ->latest()
            ->paginate(5);

        $products = Product::orderBy('name')->get();

        return view('sale.index', compact('sales', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'note' => 'nullable|string|max:1000',
        ]);

        DB::transaction(function () use ($validated) {

            $product = Product::lockForUpdate()
                ->findOrFail($validated['product_id']);

            // Check stock
            if ($product->stock < $validated['quantity']) {
                abort(422, 'Not enough stock available.');
            }

            // Get price directly from the product
            $unitPrice = $product->price;

            // Calculate total using the database price
            $totalAmount =
                $validated['quantity'] * $unitPrice;

            Sale::create([
                'product_id' => $product->id,
                'quantity' => $validated['quantity'],
                'unit_price' => $unitPrice,
                'total_amount' => $totalAmount,
                'note' => $validated['note'] ?? null,
                'status' => 'completed',
            ]);

            // Reduce stock
            $product->decrement(
                'stock',
                $validated['quantity']
            );
        });

        return redirect()
            ->route('sale.index')
            ->with('success', 'Sale created successfully.');
    }

    public function show(Sale $sale)
    {
        return response()->json(
            $sale->load('product')
        );
    }

    public function void(Sale $sale)
    {
        DB::transaction(function () use ($sale) {

            $sale = Sale::lockForUpdate()->findOrFail($sale->id);

            if ($sale->status === 'voided') {
                abort(422, 'This sale has already been voided.');
            }

            $product = Product::lockForUpdate()
                ->findOrFail($sale->product_id);

            // Restore the sold quantity
            $product->increment('stock', $sale->quantity);

            // Keep the sale record but mark it as voided
            $sale->update([
                'status' => 'voided',
            ]);
        });

        return redirect()
            ->route('sale.index')
            ->with('success', 'Sale voided successfully. Stock has been restored.');
    }
}