@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900 dark:text-gray-100">
                <div class="mb-6">
                    <h2 class="font-semibold text-2xl">Rice Stock Details</h2>
                </div>

                <div class="bg-gray-50 dark:bg-gray-700 p-6 rounded-lg">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-sm font-semibold text-gray-600 dark:text-gray-300">Rice Name:</label>
                            <p class="text-lg mt-1">{{ $riceStock->rice_name }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-semibold text-gray-600 dark:text-gray-300">Quantity:</label>
                            <p class="text-lg mt-1">{{ $riceStock->quantity }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-semibold text-gray-600 dark:text-gray-300">Price (₱):</label>
                            <p class="text-lg mt-1">₱{{ number_format($riceStock->price, 2) }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-semibold text-gray-600 dark:text-gray-300">Supplier:</label>
                            <p class="text-lg mt-1">{{ $riceStock->supplier ?? 'N/A' }}</p>
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex gap-2">
                    <a href="{{ route('rice_stock.edit', $riceStock->id) }}" class="bg-yellow-600 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                        Edit
                    </a>
                    <form method="POST" action="{{ route('rice_stock.destroy', $riceStock->id) }}" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="return confirm('Are you sure?')">
                            Delete
                        </button>
                    </form>
                    <a href="{{ route('rice_stock.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                        Back to List
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
