<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockAdjustment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockAdjustmentController extends Controller
{
    public function index(Request $request)
    {
        $adjustments = StockAdjustment::with('product')
            ->when($request->search, function ($query, $search) {
                $query->whereHas('product', function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%");
                })->orWhere('reason', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $products = Product::orderBy('name')->get();

        return view(
            'stock-adjustment.index',
            compact('adjustments', 'products')
        );
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:increase,decrease',
            'quantity' => 'required|integer|min:1',
            'reason' => 'required|string|max:255',
            'note' => 'nullable|string|max:1000',
        ]);

        DB::transaction(function () use ($validated) {

            $product = Product::lockForUpdate()
                ->findOrFail($validated['product_id']);

            /*
             * Prevent stock from going below zero.
             */
            if (
                $validated['type'] === 'decrease' &&
                $product->stock < $validated['quantity']
            ) {
                abort(
                    422,
                    'Adjustment quantity cannot be greater than current stock.'
                );
            }


            // Create adjustment record
            StockAdjustment::create($validated);


            // Update product stock
            if ($validated['type'] === 'increase') {

                $product->increment(
                    'stock',
                    $validated['quantity']
                );

            } else {

                $product->decrement(
                    'stock',
                    $validated['quantity']
                );

            }
        });

        return redirect()
            ->route('stock-adjustment.index')
            ->with(
                'success',
                'Stock adjustment created successfully.'
            );
    }


    public function show(StockAdjustment $stockAdjustment)
    {
        return response()->json(
            $stockAdjustment->load('product')
        );
    }


    public function destroy(StockAdjustment $stockAdjustment)
    {
        /*
         * We should NOT simply delete an adjustment,
         * because doing so would leave the product stock incorrect.
         *
         * If you later want a reverse/undo feature,
         * we can implement that separately.
         */

        return redirect()
            ->route('stock-adjustment.index')
            ->with(
                'error',
                'Stock adjustments cannot be deleted.'
            );
    }
}