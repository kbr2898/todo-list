<?php

use Illuminate\Support\Facades\Route;

// If you want to confirm the API is working, you could add a basic welcome route:
Route::get('/', function () {
    return response()->json(['message' => 'Welcome to the Todo API']);
});
