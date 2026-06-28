<?php

use App\Http\Controllers\Api\AttendanceController as AttendanceApiController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CalendarController as CalendarApiController;
use App\Http\Controllers\Api\ChatController as ChatApiController;
use App\Http\Controllers\Api\DashboardController as DashboardApiController;
use App\Http\Controllers\Api\DocumentController as DocumentApiController;
use App\Http\Controllers\Api\LeaveRequestController as LeaveRequestApiController;
use App\Http\Controllers\Api\NotificationController as NotificationApiController;
use App\Http\Controllers\Api\PayslipController as PayslipApiController;
use App\Http\Controllers\Api\ProfileController as ProfileApiController;
use App\Http\Controllers\Api\TaskController as TaskApiController;
use App\Http\Controllers\CorewiseChatController;
use Illuminate\Support\Facades\Route;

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

    // ─── Dashboard ───────────────────────────────────────────
    Route::get('dashboard', [DashboardApiController::class, 'index']);

    // ─── Profile ─────────────────────────────────────────────
    Route::get('profile', [ProfileApiController::class, 'show']);
    Route::patch('profile', [ProfileApiController::class, 'update']);
    Route::post('profile/avatar', [ProfileApiController::class, 'updateAvatar']);

    // ─── Tasks ───────────────────────────────────────────────
    Route::get('tasks', [TaskApiController::class, 'index']);
    Route::post('tasks', [TaskApiController::class, 'store']);
    Route::get('tasks/{task}', [TaskApiController::class, 'show']);
    Route::patch('tasks/{task}', [TaskApiController::class, 'update']);
    Route::delete('tasks/{task}', [TaskApiController::class, 'destroy']);

    // ─── Attendance ──────────────────────────────────────────
    Route::post('attendance/check-in', [AttendanceApiController::class, 'checkIn']);
    Route::post('attendance/check-out', [AttendanceApiController::class, 'checkOut']);
    Route::post('attendance/cancel-checkout', [AttendanceApiController::class, 'cancelCheckOut']);
    Route::get('attendance/today', [AttendanceApiController::class, 'today']);
    Route::get('attendance/today-info', [AttendanceApiController::class, 'todayInfo']);
    Route::get('attendance/history', [AttendanceApiController::class, 'history']);
    Route::get('attendance/monthly-stats', [AttendanceApiController::class, 'monthlyStats']);
    Route::get('attendance/leave-balance', [AttendanceApiController::class, 'leaveBalance']);
    Route::get('attendance/settings', [AttendanceApiController::class, 'settings']);

    // ─── Notifications ───────────────────────────────────────
    Route::get('notifications', [NotificationApiController::class, 'index']);
    Route::post('notifications/{id}/read', [NotificationApiController::class, 'markAsRead']);
    Route::post('notifications/read-all', [NotificationApiController::class, 'markAllAsRead']);
    Route::delete('notifications/{id}', [NotificationApiController::class, 'destroy']);

    // ─── Chat ────────────────────────────────────────────────
    Route::get('chat/users', [ChatApiController::class, 'users']);
    Route::get('chat/messages/{userId}', [ChatApiController::class, 'messages']);
    Route::post('chat/send', [ChatApiController::class, 'send']);
    Route::post('chat/mark-read/{messageId}', [ChatApiController::class, 'markAsRead']);
    Route::get('chat/unread-count', [ChatApiController::class, 'unreadCount']);

    // ─── Leave Requests ──────────────────────────────────────
    Route::get('leave-requests', [LeaveRequestApiController::class, 'index']);
    Route::post('leave-requests', [LeaveRequestApiController::class, 'store']);
    Route::get('leave-requests/{id}', [LeaveRequestApiController::class, 'show']);

    // ─── Calendar ────────────────────────────────────────────
    Route::get('calendar', [CalendarApiController::class, 'index']);
    Route::post('calendar', [CalendarApiController::class, 'store']);
    Route::patch('calendar/{id}', [CalendarApiController::class, 'update']);
    Route::delete('calendar/{id}', [CalendarApiController::class, 'destroy']);

    // ─── Payslips ────────────────────────────────────────────
    Route::get('payslips', [PayslipApiController::class, 'index']);
    Route::get('payslips/{id}', [PayslipApiController::class, 'show']);
    Route::get('payslips/{id}/download', [PayslipApiController::class, 'download']);

    // ─── Documents ───────────────────────────────────────────
    Route::get('documents', [DocumentApiController::class, 'index']);
    Route::post('documents', [DocumentApiController::class, 'store']);
    Route::get('documents/{id}', [DocumentApiController::class, 'show']);
    Route::get('documents/{id}/download', [DocumentApiController::class, 'download']);
    Route::delete('documents/{id}', [DocumentApiController::class, 'destroy']);
});
