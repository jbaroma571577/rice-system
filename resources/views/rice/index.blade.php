@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900 dark:text-gray-100">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="font-semibold text-2xl">Rice Stock Management</h2>
                    <a href="{{ route('rice_stock.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        Add Rice Stock
                    </a>
                </div>

                @if (session('success'))
                    <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($riceStocks->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full border-collapse border border-gray-300">
                            <thead class="bg-gray-100 dark:bg-gray-700">
                                <tr>
                                    <th class="border border-gray-300 px-4 py-2 text-left">#</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Rice Name</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Quantity</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Price (₱)</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Supplier</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($riceStocks as $index => $rice)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                        <td class="border border-gray-300 px-4 py-2">{{ $index + 1 }}</td>
                                        <td class="border border-gray-300 px-4 py-2">{{ $rice->rice_name }}</td>
                                        <td class="border border-gray-300 px-4 py-2">{{ $rice->quantity }}</td>
                                        <td class="border border-gray-300 px-4 py-2">₱{{ number_format($rice->price, 2) }}</td>
                                        <td class="border border-gray-300 px-4 py-2">{{ $rice->supplier ?? 'N/A' }}</td>
                                        <td class="border border-gray-300 px-4 py-2">
                                            <a href="{{ route('rice_stock.show', $rice->id) }}" class="text-blue-600 hover:text-blue-800 mr-2">View</a>
                                            <a href="{{ route('rice_stock.edit', $rice->id) }}" class="text-yellow-600 hover:text-yellow-800 mr-2">Edit</a>
                                            <form method="POST" action="{{ route('rice_stock.destroy', $rice->id) }}" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-800" onclick="return confirm('Are you sure?')">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6 flex gap-2">
                        <a href="{{ route('rice_stock.export.pdf') }}" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                            Export as PDF
                        </a>
                        <a href="{{ route('rice_stock.export.csv') }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                            Export as CSV
                        </a>
                    </div>
                @else
                    <p class="text-gray-500 text-center py-8">No rice stocks found. <a href="{{ route('rice_stock.create') }}" class="text-blue-600">Add one now!</a></p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
