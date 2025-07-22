<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TodoController;

Route::prefix('todos')->group(function () {
    Route::get('/', [TodoController::class, 'index']);           // List all todos
    Route::post('/', [TodoController::class, 'store']);          // Create new todo
    Route::get('{id}', [TodoController::class, 'show']);         // Get single todo
    Route::put('{id}', [TodoController::class, 'update']);       // Update todo
    Route::delete('{id}', [TodoController::class, 'destroy']);   // Delete todo
    Route::patch('{id}/toggle', [TodoController::class, 'toggle']); // Toggle completion
});
