<?php

use App\Http\Controllers\supplierController;
use App\Http\Controllers\salesController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome_index');
});

// Route untuk Sales (Jika folder sudah diganti dari 'salles' ke 'sales')
Route::get('/sales', function () {
    return view('sales.index');
})->name('sales.index');



Route::get('/suppliers', [supplierController::class, 'index'])->name('suppliers.index');
Route::get('/suppliers/create', [supplierController::class, 'create'])->name('suppliers.create');
Route::post('/suppliers', [supplierController::class, 'store'])->name('suppliers.store');
Route::get('/suppliers/{id}/edit', [supplierController::class, 'edit'])->name('suppliers.edit');
Route::put('/suppliers/{id}', [supplierController::class, 'update'])->name('suppliers.update');
Route::get('/suppliers/delete/{id}', [supplierController::class, 'destroy'])->name('suppliers.delete');


Route::get('/sales', [salesController::class, 'index'])->name('sales.index');
Route::get('/sales/create', [salesController::class, 'create'])->name('sales.create');
Route::post('/sales', [salesController::class, 'store'])->name('sales.store');
Route::get('/sales/{id}/edit', [salesController::class, 'edit'])->name('sales.edit');
Route::put('/sales/{id}', [salesController::class, 'update'])->name('sales.update');
Route::get('/sales/delete/{id}', [salesController::class, 'destroy'])->name('sales.delete');
