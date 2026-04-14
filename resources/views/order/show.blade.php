<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Order Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-2xl font-bold mb-6">Order #{{ $order->id }}</h3>

                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div>
                            <p class="text-gray-600 text-sm">Customer Name</p>
                            <p class="font-semibold">{{ $order->user->name }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm">Customer Email</p>
                            <p class="font-semibold">{{ $order->user->email }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm">Order Date</p>
                            <p class="font-semibold">{{ $order->created_at->format('M d, Y H:i') }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm">Status</p>
                            <p class="font-semibold">
                                <span class="px-3 py-1 rounded text-white text-sm @if($order->status === 'completed') bg-green-600 @else bg-yellow-600 @endif">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </p>
                        </div>
                    </div>

                    <div class="border-t border-gray-200 pt-6 mb-6">
                        <h4 class="text-lg font-bold mb-4">Order Items</h4>
                        <table class="w-full">
                            <thead>
                                <tr class="bg-gray-100 border-b">
                                    <th class="px-4 py-2 text-left">Rice Type</th>
                                    <th class="px-4 py-2 text-left">Quantity</th>
                                    <th class="px-4 py-2 text-left">Price/kg</th>
                                    <th class="px-4 py-2 text-right">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="border-b">
                                    <td class="px-4 py-2">{{ $order->rice->name }}</td>
                                    <td class="px-4 py-2">{{ $order->quantity_kg }} kg</td>
                                    <td class="px-4 py-2">₱{{ number_format($order->price_per_kg, 2) }}</td>
                                    <td class="px-4 py-2 text-right font-bold">₱{{ number_format($order->total_amount, 2) }}</td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="px-4 py-2 text-right font-bold">Grand Total:</td>
                                    <td class="px-4 py-2 text-right font-bold text-lg text-blue-600">₱{{ number_format($order->total_amount, 2) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    @if($order->payment)
                        <div class="border-t border-gray-200 pt-6 mb-6 bg-green-50 p-4 rounded">
                            <h4 class="text-lg font-bold mb-4 text-green-900">Payment Information</h4>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <p class="text-gray-600 text-sm">Payment Status</p>
                                    <p class="font-semibold">
                                        <span class="px-3 py-1 rounded text-white text-sm bg-green-600">{{ ucfirst($order->payment->status) }}</span>
                                    </p>
                                </div>
                                <div>
                                    <p class="text-gray-600 text-sm">Payment Method</p>
                                    <p class="font-semibold">{{ ucfirst(str_replace('_', ' ', $order->payment->payment_method)) }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-600 text-sm">Amount Paid</p>
                                    <p class="font-semibold">₱{{ number_format($order->payment->amount, 2) }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-600 text-sm">Payment Date</p>
                                    <p class="font-semibold">{{ $order->payment->created_at->format('M d, Y H:i') }}</p>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="border-t border-gray-200 pt-6 mb-6">
                            <p class="text-gray-600 mb-4">No payment processed yet.</p>
                            <a href="{{ route('payment.create', $order->id) }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                                Process Payment
                            </a>
                        </div>
                    @endif

                    <div class="flex gap-3 mt-6">
                        <a href="{{ route('order.index') }}" class="bg-gray-400 text-white px-6 py-2 rounded hover:bg-gray-500">
                            Back to Orders
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
