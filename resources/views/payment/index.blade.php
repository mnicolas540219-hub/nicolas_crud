<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Payment History') }}
        </h2>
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
                    @if(count($payments) > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full border-collapse">
                                <thead>
                                    <tr class="bg-gray-100 border-b">
                                        <th class="px-4 py-2 text-left font-bold">Payment ID</th>
                                        <th class="px-4 py-2 text-left font-bold">Order ID</th>
                                        <th class="px-4 py-2 text-left font-bold">Customer</th>
                                        <th class="px-4 py-2 text-left font-bold">Rice Type</th>
                                        <th class="px-4 py-2 text-left font-bold">Amount</th>
                                        <th class="px-4 py-2 text-left font-bold">Payment Method</th>
                                        <th class="px-4 py-2 text-left font-bold">Status</th>
                                        <th class="px-4 py-2 text-left font-bold">Date</th>
                                        <th class="px-4 py-2 text-center font-bold">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($payments as $payment)
                                        <tr class="border-b hover:bg-gray-50">
                                            <td class="px-4 py-2 font-semibold">#{{ $payment->id }}</td>
                                            <td class="px-4 py-2">#{{ $payment->order->id }}</td>
                                            <td class="px-4 py-2">{{ $payment->order->user->name }}</td>
                                            <td class="px-4 py-2">{{ $payment->order->rice->name }}</td>
                                            <td class="px-4 py-2 font-bold">₱{{ number_format($payment->amount, 2) }}</td>
                                            <td class="px-4 py-2">{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</td>
                                            <td class="px-4 py-2">
                                                <span class="px-3 py-1 rounded text-white text-sm @if($payment->status === 'paid') bg-green-600 @else bg-red-600 @endif">
                                                    {{ ucfirst($payment->status) }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-2">{{ $payment->created_at->format('M d, Y') }}</td>
                                            <td class="px-4 py-2 text-center">
                                                <a href="{{ route('payment.edit', $payment->id) }}" class="text-blue-600 hover:text-blue-900 mr-3">Edit</a>
                                                <form action="{{ route('payment.destroy', $payment->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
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
                        <p class="text-gray-500 text-center py-8">No payments found. <a href="{{ route('order.index') }}" class="text-blue-600 hover:underline">Create an order first</a></p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
