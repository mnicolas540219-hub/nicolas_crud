<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Dashboard') }}
            </h2>
            <a href="{{ route('rice.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                + Add Rice Product
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if($rices->isEmpty())
                        <p class="text-gray-600">No rice products yet. <a href="{{ route('rice.create') }}" class="text-blue-600 hover:underline">Create one</a>.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm text-gray-700">
                                <thead class="bg-gray-100 border-b">
                                    <tr>
                                        <th class="px-4 py-2">Name</th>
                                        <th class="px-4 py-2">Description</th>
                                        <th class="px-4 py-2">Price/kg (₱)</th>
                                        <th class="px-4 py-2">Stock (kg)</th>
                                        <th class="px-4 py-2">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($rices as $rice)
                                        <tr class="border-b hover:bg-gray-50">
                                            <td class="px-4 py-2 font-semibold">{{ $rice->name }}</td>
                                            <td class="px-4 py-2">{{ $rice->description ?? 'N/A' }}</td>
                                            <td class="px-4 py-2">₱{{ number_format($rice->price_per_kg, 2) }}</td>
                                            <td class="px-4 py-2">{{ $rice->stock_quantity }}</td>
                                            <td class="px-4 py-2 space-x-2">
                                                <a href="{{ route('rice.edit', $rice->id) }}" class="text-blue-600 hover:underline">Edit</a>
                                                <form action="{{ route('rice.destroy', $rice->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this rice?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:underline">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
