<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AttendanceResource;
use App\Models\Attendance;
use App\Models\ChatMessage;
use App\Models\LeaveBalance;
use App\Models\Notification;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Get the employee dashboard summary in a single request.
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $userId = $user->id;

        // Today's attendance
        $todayAttendance = Attendance::where('user_id', $userId)
            ->whereDate('date', today())
            ->first();

        // Leave balances
        $leaveBalances = LeaveBalance::where('user_id', $userId)->first();

        // Upcoming tasks (first 5)
        $tasks = Task::where('assigned_to', $userId)
            ->whereIn('status', ['todo', 'in_progress'])
            ->orderBy('due_date', 'asc')
            ->limit(5)
            ->get()
            ->map(function (Task $task) {
                return [
                    'id' => $task->id,
                    'title' => $task->title,
                    'status' => $task->status,
                    'priority' => $task->priority,
                    'progress' => $task->progress,
                    'due_date' => $task->due_date?->format('Y-m-d'),
                ];
            });

        // Unread notifications count
        $unreadNotifications = Notification::where('user_id', $userId)
            ->where('is_read', false)
            ->count();

        // Unread messages count
        $unreadMessages = ChatMessage::where('receiver_id', $userId)
            ->where('is_read', false)
            ->count();

        return response()->json([
            'success' => true,
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'avatar' => $user->avatar_url ?? null,
                    'job_title' => $user->job_title,
                ],
                'today_attendance' => $todayAttendance
                    ? new AttendanceResource($todayAttendance)
                    : null,
                'leave_balances' => $leaveBalances ? [
                    'annual_remaining' => (float) $leaveBalances->getRemaining('annual'),
                    'sick_remaining' => (float) $leaveBalances->getRemaining('sick'),
                    'personal_remaining' => (float) $leaveBalances->getRemaining('personal'),
                ] : null,
                'upcoming_tasks' => $tasks,
                'unread_notifications' => $unreadNotifications,
                'unread_messages' => $unreadMessages,
            ],
        ]);
    }
}
