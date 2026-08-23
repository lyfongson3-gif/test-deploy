<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    // Show Orders
    public function index()
    {
        $orders = Order::with('product')
            ->latest()
            ->paginate(10);

        $products = Product::orderBy('name')->get();

        return view('order.index', compact(
            'orders',
            'products'
        ));
    }

    // Create Order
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

            // Get price directly from the database
            $unitPrice = $product->price;

            // Calculate total using database price
            $totalAmount = $unitPrice * $validated['quantity'];

            Order::create([
                'order_number' => 'ORD-' . strtoupper(uniqid()),
                'product_id' => $product->id,
                'quantity' => $validated['quantity'],
                'unit_price' => $unitPrice,
                'total_amount' => $totalAmount,
                'status' => 'pending',
                'note' => $validated['note'] ?? null,
            ]);
        });

        return redirect()
            ->route('order.index')
            ->with('success', 'Order created successfully.');
    }

    // View Order
    public function show(Order $order)
    {
        return response()->json(
            $order->load('product')
        );
    }

    // Complete Order
    public function complete(Order $order)
    {
        DB::transaction(function () use ($order) {

            $order = Order::lockForUpdate()
                ->findOrFail($order->id);

            if ($order->status !== 'pending') {
                abort(422, 'Only pending orders can be completed.');
            }

            $product = Product::lockForUpdate()
                ->findOrFail($order->product_id);

            if ($product->stock < $order->quantity) {
                abort(422, 'Not enough stock available.');
            }

            $product->decrement(
                'stock',
                $order->quantity
            );

            $order->update([
                'status' => 'completed',
            ]);
        });

        return redirect()
            ->route('order.index')
            ->with('success', 'Order completed successfully.');
    }

    // Cancel Order
    public function cancel(Order $order)
    {
        DB::transaction(function () use ($order) {

            $order = Order::lockForUpdate()
                ->findOrFail($order->id);

            if ($order->status !== 'pending') {
                abort(422, 'Only pending orders can be cancelled.');
            }

            $order->update([
                'status' => 'cancelled',
            ]);
        });

        return redirect()
            ->route('order.index')
            ->with('success', 'Order cancelled successfully.');
    }
}