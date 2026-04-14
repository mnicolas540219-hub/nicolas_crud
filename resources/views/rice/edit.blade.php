<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Rice Product') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('rice.update', $rice->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label for="name" class="block text-gray-700 font-bold mb-2">Rice Name</label>
                            <input type="text" id="name" name="name" value="{{ $rice->name }}" class="w-full border border-gray-300 rounded px-3 py-2 @error('name') border-red-500 @enderror" required>
                            @error('name')
                                <p class="text-red-600 text-sm">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="description" class="block text-gray-700 font-bold mb-2">Description (Optional)</label>
                            <textarea id="description" name="description" rows="3" class="w-full border border-gray-300 rounded px-3 py-2 @error('description') border-red-500 @enderror">{{ $rice->description }}</textarea>
                            @error('description')
                                <p class="text-red-600 text-sm">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="price_per_kg" class="block text-gray-700 font-bold mb-2">Price per Kilogram (₱)</label>
                            <input type="number" id="price_per_kg" name="price_per_kg" step="0.01" value="{{ $rice->price_per_kg }}" class="w-full border border-gray-300 rounded px-3 py-2 @error('price_per_kg') border-red-500 @enderror" required>
                            @error('price_per_kg')
                                <p class="text-red-600 text-sm">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-6">
                            <label for="stock_quantity" class="block text-gray-700 font-bold mb-2">Stock Quantity (kg)</label>
                            <input type="number" id="stock_quantity" name="stock_quantity" value="{{ $rice->stock_quantity }}" class="w-full border border-gray-300 rounded px-3 py-2 @error('stock_quantity') border-red-500 @enderror" required>
                            @error('stock_quantity')
                                <p class="text-red-600 text-sm">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex gap-3">
                            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                                Update Product
                            </button>
                            <a href="{{ route('rice.index') }}" class="bg-gray-400 text-white px-6 py-2 rounded hover:bg-gray-500">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
