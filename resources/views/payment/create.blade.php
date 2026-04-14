<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Process Payment') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if($errors->any())
                        <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <h3 class="text-2xl font-bold mb-6">Order #{{ $order->id }} - Payment</h3>

                    <div class="bg-gray-50 p-4 rounded mb-6">
                        <h4 class="font-bold text-gray-800 mb-3">Order Summary</h4>
                        <div class="space-y-2">
                            <div class="flex justify-between">
                                <span class="text-gray-700">Rice Type:</span>
                                <span class="font-semibold">{{ $order->rice->name }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-700">Quantity:</span>
                                <span class="font-semibold">{{ $order->quantity_kg }} kg</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-700">Price per kg:</span>
                                <span class="font-semibold">₱{{ number_format($order->price_per_kg, 2) }}</span>
                            </div>
                            <div class="border-t border-gray-300 pt-2 mt-2 flex justify-between text-lg font-bold text-blue-600">
                                <span>Total Amount Due:</span>
                                <span>₱{{ number_format($order->total_amount, 2) }}</span>
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('payment.store', $order->id) }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label for="amount" class="block text-gray-700 font-bold mb-2">Payment Amount (₱)</label>
                            <input type="number" id="amount" name="amount" step="0.01" value="{{ $order->total_amount }}" class="w-full border border-gray-300 rounded px-3 py-2 @error('amount') border-red-500 @enderror" placeholder="0.00" required>
                            <p class="text-gray-600 text-sm mt-1">Amount must match the total order amount: ₱{{ number_format($order->total_amount, 2) }}</p>
                            @error('amount')
                                <p class="text-red-600 text-sm">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="payment_method" class="block text-gray-700 font-bold mb-2">Payment Method</label>
                            <select id="payment_method" name="payment_method" class="w-full border border-gray-300 rounded px-3 py-2 @error('payment_method') border-red-500 @enderror" required>
                                <option value="">-- Select payment method --</option>
                                <option value="cash">Cash</option>
                                <option value="card">Credit/Debit Card</option>
                                <option value="bank_transfer">Bank Transfer</option>
                            </select>
                            @error('payment_method')
                                <p class="text-red-600 text-sm">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-6">
                            <label for="notes" class="block text-gray-700 font-bold mb-2">Notes (Optional)</label>
                            <textarea id="notes" name="notes" rows="3" class="w-full border border-gray-300 rounded px-3 py-2 @error('notes') border-red-500 @enderror" placeholder="Any additional notes..."></textarea>
                            @error('notes')
                                <p class="text-red-600 text-sm">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex gap-3">
                            <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700">
                                Process Payment
                            </button>
                            <a href="{{ route('order.index') }}" class="bg-gray-400 text-white px-6 py-2 rounded hover:bg-gray-500">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
