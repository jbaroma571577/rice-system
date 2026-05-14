<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RiceStockController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::resource('rice_stock', RiceStockController::class);
    
    Route::get('/rice_stock/export/pdf', [RiceStockController::class, 'exportPdf'])->name('rice_stock.export.pdf');
    Route::get('/rice_stock/export/csv', [RiceStockController::class, 'exportCsv'])->name('rice_stock.export.csv');
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
