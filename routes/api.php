<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;

// Login
Route::post('/login', [AuthController::class, 'login']);

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth:api');

// Data user yang sedang login
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:api');

// Endpoint khusus karyawan
Route::middleware(['auth:api', 'role:karyawan'])->group(function () {
    Route::get('/karyawan/dashboard', function () {
        return response()->json([
            'message' => 'Selamat datang di dashboard Karyawan'
        ]);
    });
});

// Endpoint khusus atasan
Route::middleware(['auth:api', 'role:atasan'])->group(function () {
    Route::get('/atasan/dashboard', function () {
        return response()->json([
            'message' => 'Selamat datang di dashboard Atasan'
        ]);
    });
});

// Endpoint khusus HRD
Route::middleware(['auth:api', 'role:hrd'])->group(function () {
    Route::get('/hrd/dashboard', function () {
        return response()->json([
            'message' => 'Selamat datang di dashboard HRD'
        ]);
    });
});