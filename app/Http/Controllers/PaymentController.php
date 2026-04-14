<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('order', 'order.rice', 'order.user')->get();
        return view('payment.index', compact('payments'));
    }

    public function create(Order $order)
    {
        if ($order->payment) {
            return back()->withErrors(['message' => 'Payment already exists for this order']);
        }
        return view('payment.create', compact('order'));
    }

    public function store(Request $request, Order $order)
    {
        if ($order->payment) {
            return back()->withErrors(['message' => 'Payment already exists for this order']);
        }

        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:cash,card,bank_transfer',
            'notes' => 'nullable|string',
        ]);

        // Validate amount matches order total
        if ($validated['amount'] != $order->total_amount) {
            return back()->withErrors(['amount' => 'Payment amount must match order total of ₱' . number_format($order->total_amount, 2)]);
        }

        $payment = Payment::create([
            'order_id' => $order->id,
            'amount' => $validated['amount'],
            'status' => 'paid',
            'payment_method' => $validated['payment_method'],
            'notes' => $validated['notes'] ?? null,
        ]);

        // Update order status
        $order->update(['status' => 'completed']);

        return redirect()->route('payment.index')->with('success', 'Payment processed successfully!');
    }

    public function edit(Payment $payment)
    {
        $order = $payment->order;
        return view('payment.edit', compact('payment', 'order'));
    }

    public function update(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'status' => 'required|in:paid,unpaid',
            'payment_method' => 'required|in:cash,card,bank_transfer',
            'notes' => 'nullable|string',
        ]);

        $payment->update($validated);

        // Update order status based on payment status
        $payment->order->update([
            'status' => $validated['status'] === 'paid' ? 'completed' : 'pending'
        ]);

        return redirect()->route('payment.index')->with('success', 'Payment updated successfully!');
    }

    public function destroy(Payment $payment)
    {
        $payment->order->update(['status' => 'pending']);
        $payment->delete();
        return redirect()->route('payment.index')->with('success', 'Payment deleted successfully!');
    }
}
