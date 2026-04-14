<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/', [BookController::class, 'index']);
    Route::get('/create', [BookController::class, 'create']);
    Route::post('/', [BookController::class, 'store']);

    Route::get('/{id}/edit', [BookController::class, 'edit']);
    Route::put('/{id}', [BookController::class, 'update']);
    Route::delete('/{id}', [BookController::class, 'destroy']);
    
});

require __DIR__.'/auth.php';
