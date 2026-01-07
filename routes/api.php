<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/login', [AuthController::class, 'login'])->name('login');


Route::middleware('auth:api')->group(function () {

    Route::get('/hello', function () {
        return response()->json(['message' => 'Hello, World!']);
    });

    Route::get('/profile', function (Request $request) {
        return $request->user();
    });

    Route::middleware('role:admin')->get('/admin-only', function () {
        return response()->json(['message' => 'Admin access granted']);
    });

    Route::middleware('permission:view users')->get('/users', function () {
        return 'Users list';
    });

});

