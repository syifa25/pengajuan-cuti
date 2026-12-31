<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\LeaveTypeController;
use App\Http\Controllers\Api\LeaveRequestController;
use App\Http\Controllers\Api\LeaveBalanceController;
use App\Http\Controllers\Api\HolidayController;
use App\Http\Controllers\Api\ApprovalController;


Route::apiResource('approvals', ApprovalController::class);

Route::apiResource('holidays', HolidayController::class);

Route::apiResource('leave-balances', LeaveBalanceController::class);

Route::apiResource('leave-requests', LeaveRequestController::class);

Route::apiResource('leave-types', LeaveTypeController::class);

Route::post('/register', [AuthController::class, 'register']);
// Login
Route::post('/login', [AuthController::class, 'login']);

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth:api');

// Data user yang sedang login
Route::get('/me', function (Request $request) {
    return response()->json([
        'user' => $request->user()
    ]);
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