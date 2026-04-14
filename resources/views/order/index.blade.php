<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Orders') }}
            </h2>
            <a href="{{ route('order.create') }}" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                + Create New Order
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if($message = Session::get('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                    {{ $message }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if(count($orders) > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full border-collapse">
                                <thead>
                                    <tr class="bg-gray-100 border-b">
                                        <th class="px-4 py-2 text-left font-bold">Order ID</th>
                                        <th class="px-4 py-2 text-left font-bold">Customer</th>
                                        <th class="px-4 py-2 text-left font-bold">Rice Type</th>
                                        <th class="px-4 py-2 text-left font-bold">Qty (kg)</th>
                                        <th class="px-4 py-2 text-left font-bold">Total Amount</th>
                                        <th class="px-4 py-2 text-left font-bold">Status</th>
                                        <th class="px-4 py-2 text-left font-bold">Payment</th>
                                        <th class="px-4 py-2 text-center font-bold">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($orders as $order)
                                        <tr class="border-b hover:bg-gray-50">
                                            <td class="px-4 py-2 font-semibold">#{{ $order->id }}</td>
                                            <td class="px-4 py-2">{{ $order->user->name }}</td>
                                            <td class="px-4 py-2">{{ $order->rice->name }}</td>
                                            <td class="px-4 py-2">{{ $order->quantity_kg }}</td>
                                            <td class="px-4 py-2 font-bold">₱{{ number_format($order->total_amount, 2) }}</td>
                                            <td class="px-4 py-2">
                                                <span class="px-3 py-1 rounded text-white text-sm @if($order->status === 'completed') bg-green-600 @else bg-yellow-600 @endif">
                                                    {{ ucfirst($order->status) }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-2">
                                                @if($order->payment)
                                                    <span class="px-3 py-1 rounded text-white text-sm bg-green-600">{{ ucfirst($order->payment->status) }}</span>
                                                @else
                                                    <a href="{{ route('payment.create', $order->id) }}" class="text-blue-600 hover:text-blue-900 underline">Process</a>
                                                @endif
                                            </td>
                                            <td class="px-4 py-2 text-center">
                                                <a href="{{ route('order.show', $order->id) }}" class="text-blue-600 hover:text-blue-900 mr-3">View</a>
                                                <form action="{{ route('order.destroy', $order->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-8">No orders found. <a href="{{ route('order.create') }}" class="text-blue-600 hover:underline">Create one now</a></p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
