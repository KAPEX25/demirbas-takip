<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\ItemAssignmentController;

Route::get('/', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
});

Route::middleware(['auth'])->group(function () {
    Route::resource('categories', CategoryController::class)->only(['index', 'store', 'destroy']);
    Route::resource('items', ItemController::class)->only(['index', 'store', 'destroy']);
});

Route::post('items/{item}/assign', [ItemAssignmentController::class, 'store'])->name('items.assign');
Route::delete('items/{item}/assign', [ItemAssignmentController::class, 'destroy'])->name('items.unassign');
Route::patch('items/{item}/status', [\App\Http\Controllers\ItemController::class, 'updateStatus'])
    ->name('items.status');
require __DIR__.'/settings.php';
