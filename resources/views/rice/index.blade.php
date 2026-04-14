<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Rice Products') }}
            </h2>
            <a href="{{ route('rice.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                + Add New Product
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
                    @if(count($rices) > 0)
                        <table class="w-full border-collapse">
                            <thead>
                                <tr class="bg-gray-100 border-b">
                                    <th class="px-4 py-2 text-left font-bold">Name</th>
                                    <th class="px-4 py-2 text-left font-bold">Description</th>
                                    <th class="px-4 py-2 text-left font-bold">Price per kg</th>
                                    <th class="px-4 py-2 text-left font-bold">Stock Qty</th>
                                    <th class="px-4 py-2 text-center font-bold">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($rices as $rice)
                                    <tr class="border-b hover:bg-gray-50">
                                        <td class="px-4 py-2 font-semibold">{{ $rice->name }}</td>
                                        <td class="px-4 py-2">{{ $rice->description ?? 'N/A' }}</td>
                                        <td class="px-4 py-2">₱{{ number_format($rice->price_per_kg, 2) }}</td>
                                        <td class="px-4 py-2">{{ $rice->stock_quantity }} kg</td>
                                        <td class="px-4 py-2 text-center">
                                            <a href="{{ route('rice.edit', $rice->id) }}" class="text-blue-600 hover:text-blue-900 mr-3">Edit</a>
                                            <form action="{{ route('rice.destroy', $rice->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p class="text-gray-500 text-center py-8">No rice products found. <a href="{{ route('rice.create') }}" class="text-blue-600 hover:underline">Add one now</a></p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
