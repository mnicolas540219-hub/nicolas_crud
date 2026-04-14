<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create New Order') }}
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

                    <form action="{{ route('order.store') }}" method="POST" id="orderForm">
                        @csrf

                        <div class="mb-4">
                            <label for="rice_id" class="block text-gray-700 font-bold mb-2">Select Rice Product</label>
                            <select id="rice_id" name="rice_id" class="w-full border border-gray-300 rounded px-3 py-2 @error('rice_id') border-red-500 @enderror" required onchange="updatePrice()">
                                <option value="">-- Choose a rice product --</option>
                                @foreach($rices as $rice)
                                    <option value="{{ $rice->id }}" data-price="{{ $rice->price_per_kg }}" data-stock="{{ $rice->stock_quantity }}">
                                        {{ $rice->name }} (₱{{ number_format($rice->price_per_kg, 2) }}/kg, Stock: {{ $rice->stock_quantity }}kg)
                                    </option>
                                @endforeach
                            </select>
                            @error('rice_id')
                                <p class="text-red-600 text-sm">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="quantity_kg" class="block text-gray-700 font-bold mb-2">Quantity (kg)</label>
                            <input type="number" id="quantity_kg" name="quantity_kg" class="w-full border border-gray-300 rounded px-3 py-2 @error('quantity_kg') border-red-500 @enderror" placeholder="0" required onchange="calculateTotal()" oninput="calculateTotal()">
                            @error('quantity_kg')
                                <p class="text-red-600 text-sm">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="price_per_kg" class="block text-gray-700 font-bold mb-2">Price per Kilogram</label>
                            <input type="text" id="price_per_kg" class="w-full border border-gray-300 rounded px-3 py-2 bg-gray-100" readonly placeholder="₱0.00">
                        </div>

                        <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded">
                            <h3 class="text-lg font-bold text-gray-800 mb-2">Order Summary</h3>
                            <div class="flex justify-between text-lg">
                                <span class="font-semibold">Total Amount:</span>
                                <span id="total_amount" class="font-bold text-blue-600">₱0.00</span>
                            </div>
                        </div>

                        <div class="flex gap-3">
                            <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700">
                                Create Order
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

    <script>
        function updatePrice() {
            const select = document.getElementById('rice_id');
            const selectedOption = select.options[select.selectedIndex];
            const price = selectedOption.getAttribute('data-price');
            document.getElementById('price_per_kg').value = price ? '₱' + parseFloat(price).toFixed(2) : '₱0.00';
            calculateTotal();
        }

        function calculateTotal() {
            const select = document.getElementById('rice_id');
            const selectedOption = select.options[select.selectedIndex];
            const price = parseFloat(selectedOption.getAttribute('data-price')) || 0;
            const quantity = parseFloat(document.getElementById('quantity_kg').value) || 0;
            const total = price * quantity;
            document.getElementById('total_amount').textContent = '₱' + total.toFixed(2);
        }
    </script>
</x-app-layout>
