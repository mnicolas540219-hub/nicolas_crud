<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Payment') }}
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

                    <h3 class="text-2xl font-bold mb-6">Edit Payment #{{ $payment->id }}</h3>

                    <div class="bg-gray-50 p-4 rounded mb-6">
                        <h4 class="font-bold text-gray-800 mb-3">Order Information</h4>
                        <div class="space-y-2">
                            <div class="flex justify-between">
                                <span class="text-gray-700">Order ID:</span>
                                <span class="font-semibold">#{{ $payment->order->id }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-700">Customer:</span>
                                <span class="font-semibold">{{ $order->user->name }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-700">Order Total:</span>
                                <span class="font-semibold">₱{{ number_format($order->total_amount, 2) }}</span>
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('payment.update', $payment->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label for="status" class="block text-gray-700 font-bold mb-2">Payment Status</label>
                            <select id="status" name="status" class="w-full border border-gray-300 rounded px-3 py-2 @error('status') border-red-500 @enderror" required>
                                <option value="paid" @if($payment->status === 'paid') selected @endif>Paid</option>
                                <option value="unpaid" @if($payment->status === 'unpaid') selected @endif>Unpaid</option>
                            </select>
                            @error('status')
                                <p class="text-red-600 text-sm">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="payment_method" class="block text-gray-700 font-bold mb-2">Payment Method</label>
                            <select id="payment_method" name="payment_method" class="w-full border border-gray-300 rounded px-3 py-2 @error('payment_method') border-red-500 @enderror" required>
                                <option value="cash" @if($payment->payment_method === 'cash') selected @endif>Cash</option>
                                <option value="card" @if($payment->payment_method === 'card') selected @endif>Credit/Debit Card</option>
                                <option value="bank_transfer" @if($payment->payment_method === 'bank_transfer') selected @endif>Bank Transfer</option>
                            </select>
                            @error('payment_method')
                                <p class="text-red-600 text-sm">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-6">
                            <label for="notes" class="block text-gray-700 font-bold mb-2">Notes</label>
                            <textarea id="notes" name="notes" rows="3" class="w-full border border-gray-300 rounded px-3 py-2 @error('notes') border-red-500 @enderror" placeholder="Any additional notes...">{{ $payment->notes }}</textarea>
                            @error('notes')
                                <p class="text-red-600 text-sm">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex gap-3">
                            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                                Update Payment
                            </button>
                            <a href="{{ route('payment.index') }}" class="bg-gray-400 text-white px-6 py-2 rounded hover:bg-gray-500">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
