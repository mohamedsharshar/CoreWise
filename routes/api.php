<?php

use App\Http\Controllers\Api\AttendanceController as AttendanceApiController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TaskController as TaskApiController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CorewiseChatController;

Route::prefix('auth')->group(function () {
    Route::post('login', [AuthController::class, 'login']);
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('me', [AuthController::class, 'me']);
        Route::post('logout', [AuthController::class, 'logout']);
    });
});

// CoreWise chat proxy (forwards website chat to n8n webhook)
Route::post('corewise-chat', [CorewiseChatController::class, 'sendMessage']);
Route::middleware('auth:sanctum')->group(function () {
    // Tasks
    Route::get('tasks', [TaskApiController::class, 'index']);
    Route::post('tasks', [TaskApiController::class, 'store']);
    Route::get('tasks/{task}', [TaskApiController::class, 'show']);
    Route::patch('tasks/{task}', [TaskApiController::class, 'update']);
    Route::delete('tasks/{task}', [TaskApiController::class, 'destroy']);

    // Attendance - Check-in / Check-out
    Route::post('attendance/check-in', [AttendanceApiController::class, 'checkIn']);
    Route::post('attendance/check-out', [AttendanceApiController::class, 'checkOut']);
    Route::post('attendance/cancel-checkout', [AttendanceApiController::class, 'cancelCheckOut']);

    // Attendance - Read
    Route::get('attendance/today', [AttendanceApiController::class, 'today']);
    Route::get('attendance/today-info', [AttendanceApiController::class, 'todayInfo']);
    Route::get('attendance/history', [AttendanceApiController::class, 'history']);
    Route::get('attendance/monthly-stats', [AttendanceApiController::class, 'monthlyStats']);

    // Attendance - Leave & Settings
    Route::get('attendance/leave-balance', [AttendanceApiController::class, 'leaveBalance']);
    Route::get('attendance/settings', [AttendanceApiController::class, 'settings']);
});
