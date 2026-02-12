<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Attendance;
use App\Models\LeaveBalance;
use App\Models\LeaveRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Get leave balances
        $leaveBalances = LeaveBalance::where('user_id', $user->id)->first();
        
        // Get today's attendance
        $todayAttendance = Attendance::where('user_id', $user->id)
            ->whereDate('date', today())
            ->first();
        
        // Get user's tasks
        $tasks = Task::where('assigned_to', $user->id)
            ->whereIn('status', ['todo', 'in_progress'])
            ->orderBy('due_date', 'asc')
            ->limit(5)
            ->get();
        
        // Get today's tasks
        $todayTasks = Task::where('assigned_to', $user->id)
            ->whereIn('status', ['todo', 'in_progress'])
            ->whereDate('due_date', today())
            ->orderBy('due_date', 'asc')
            ->get();
        
        // Get unread notifications count
        $unreadNotifications = \App\Models\Notification::where('user_id', $user->id)
            ->where('is_read', false)
            ->count();
        
        // Get unread messages count
        $unreadMessages = \App\Models\ChatMessage::where('receiver_id', $user->id)
            ->where('is_read', false)
            ->count();
        
        return view('dashboard.index', compact(
            'leaveBalances',
            'todayAttendance',
            'tasks',
            'todayTasks',
            'unreadNotifications',
            'unreadMessages'
        ));
    }
}
