<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Rice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('rice', 'user', 'payment')->get();
        return view('order.index', compact('orders'));
    }

    public function create()
    {
        $rices = Rice::all();
        return view('order.create', compact('rices'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'rice_id' => 'required|exists:rices,id',
            'quantity_kg' => 'required|integer|min:1',
        ]);

        $rice = Rice::findOrFail($validated['rice_id']);

        // Check if sufficient stock
        if ($rice->stock_quantity < $validated['quantity_kg']) {
            return back()->withErrors(['quantity_kg' => 'Insufficient stock available']);
        }

        // Calculate total amount
        $total_amount = $rice->price_per_kg * $validated['quantity_kg'];

        // Create order
        $order = Order::create([
            'user_id' => Auth::id(),
            'rice_id' => $validated['rice_id'],
            'quantity_kg' => $validated['quantity_kg'],
            'price_per_kg' => $rice->price_per_kg,
            'total_amount' => $total_amount,
            'status' => 'pending',
        ]);

        // Deduct from stock
        $rice->decrement('stock_quantity', $validated['quantity_kg']);

        return redirect()->route('order.index')->with('success', 'Order created successfully!');
    }

    public function show(Order $order)
    {
        $order->load('rice', 'user', 'payment');
        return view('order.show', compact('order'));
    }

    public function destroy(Order $order)
    {
        // Restore stock
        $order->rice->increment('stock_quantity', $order->quantity_kg);
        $order->delete();
        return redirect()->route('order.index')->with('success', 'Order deleted successfully!');
    }
}
