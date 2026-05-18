<?php

use App\Http\Controllers\Api\AttendanceController as AttendanceApiController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TaskController as TaskApiController;
use App\Http\Controllers\AttendanceController as AttendanceWebController;
use App\Http\Controllers\ChatController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('login', [AuthController::class, 'login']);
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('me', [AuthController::class, 'me']);
        Route::post('logout', [AuthController::class, 'logout']);
    });
});

Route::middleware('auth:sanctum')->group(function () {
    // Tasks
    Route::get('tasks', [TaskApiController::class, 'index']);
    Route::post('tasks', [TaskApiController::class, 'store']);
    Route::get('tasks/{task}', [TaskApiController::class, 'show']);
    Route::patch('tasks/{task}', [TaskApiController::class, 'update']);
    Route::delete('tasks/{task}', [TaskApiController::class, 'destroy']);

    // Attendance
    Route::get('attendance/today', [AttendanceApiController::class, 'today']);
    Route::get('attendance/history', [AttendanceApiController::class, 'history']);
    Route::post('attendance/check-in', [AttendanceWebController::class, 'checkIn']);
    Route::post('attendance/check-out', [AttendanceWebController::class, 'checkOut']);

    // Chat
    Route::get('chat/users', [ChatController::class, 'getUsers']);
    Route::get('chat/messages/{user}', [ChatController::class, 'getMessages']);
    Route::post('chat/messages', [ChatController::class, 'sendMessage']);
    Route::post('chat/messages/{message}/read', [ChatController::class, 'markAsRead']);
    Route::get('chat/unread-count', [ChatController::class, 'getUnreadCount']);
});
