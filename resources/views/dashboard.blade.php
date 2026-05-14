@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900 dark:text-gray-100">
                <h2 class="font-semibold text-2xl mb-6">Rice Stock Dashboard</h2>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="bg-blue-100 dark:bg-blue-900 p-6 rounded-lg">
                        <p class="text-sm font-semibold text-gray-600 dark:text-gray-300">Total Rice Types</p>
                        <p class="text-3xl font-bold text-blue-600 dark:text-blue-400">{{ $totalRice }}</p>
                    </div>
                    <div class="bg-green-100 dark:bg-green-900 p-6 rounded-lg">
                        <p class="text-sm font-semibold text-gray-600 dark:text-gray-300">Total Quantity</p>
                        <p class="text-3xl font-bold text-green-600 dark:text-green-400">{{ $totalQuantity }}</p>
                    </div>
                    <div class="bg-purple-100 dark:bg-purple-900 p-6 rounded-lg">
                        <p class="text-sm font-semibold text-gray-600 dark:text-gray-300">Total Value</p>
                        <p class="text-3xl font-bold text-purple-600 dark:text-purple-400">₱{{ number_format($totalValue, 2) }}</p>
                    </div>
                </div>

                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('rice_stock.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        Rice Stock List
                    </a>
                    <a href="{{ route('rice_stock.create') }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                        Add New Rice
                    </a>
                    <a href="{{ route('rice_stock.export.pdf') }}" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                        Export as PDF
                    </a>
                    <a href="{{ route('rice_stock.export.csv') }}" class="bg-yellow-600 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                        Export as CSV
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection