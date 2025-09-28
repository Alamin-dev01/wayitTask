<?php

use App\Http\Controllers\SaleController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\ReportController;

Route::get('/', function () {
    return view('home');
})->name('home');

// Sales Routes
Route::resource('sales', SaleController::class)->except(['edit', 'update', 'show', 'destroy']);
Route::get('sales/trash', [SaleController::class, 'trash'])->name('sales.trash');
Route::post('sales/{id}/restore', [SaleController::class, 'restore'])->name('sales.restore');
Route::get('product-price/{id}', [SaleController::class, 'productPrice'])->name('product.price');

// Products Routes
Route::resource('products', ProductController::class);

// Customers Routes
Route::resource('customers', CustomerController::class)->parameters([
    'customers' => 'customer'
]);

// Reports Routes
Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
Route::get('reports/export-pdf', [ReportController::class, 'exportPdf'])->name('reports.exportPdf');
Route::get('reports/export-excel', [ReportController::class, 'exportExcel'])->name('reports.exportExcel');

// Notes Routes - Single definition (remove duplicates)
Route::prefix('notes')->group(function () {
    Route::get('/{type}/{id}', [NoteController::class, 'index'])->name('notes.index');
    Route::post('/{type}/{id}', [NoteController::class, 'store'])->name('notes.store');
});
// Sales Routes - Alternative approach
Route::resource('sales', SaleController::class)->except(['edit', 'update', 'show', 'destroy']);
Route::get('sales/trash', [SaleController::class, 'trash'])->name('sales.trash');
Route::post('sales/{id}/restore', [SaleController::class, 'restore'])->name('sales.restore');
Route::get('product-price/{id}', [SaleController::class, 'productPrice'])->name('product.price');
// destroy route explicitl
Route::delete('sales/{sale}', [SaleController::class, 'destroy'])->name('sales.destroy');
