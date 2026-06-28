<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\LeaveRequestResource;
use App\Models\LeaveBalance;
use App\Models\LeaveRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LeaveRequestController extends Controller
{
    /**
     * List the authenticated user's leave requests.
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = min((int) $request->integer('per_page', 20), 100);

        $query = LeaveRequest::forUser($request->user()->id)
            ->with('approver:id,name');

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('leave_type')) {
            $query->where('leave_type', $request->string('leave_type'));
        }

        $leaveRequests = $query->orderBy('created_at', 'desc')
            ->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => LeaveRequestResource::collection($leaveRequests->getCollection()),
            'meta' => [
                'current_page' => $leaveRequests->currentPage(),
                'last_page' => $leaveRequests->lastPage(),
                'per_page' => $leaveRequests->perPage(),
                'total' => $leaveRequests->total(),
            ],
        ]);
    }

    /**
     * Submit a new leave request.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'leave_type' => 'required|string|in:annual,sick,personal,travel,unpaid',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|max:1000',
            'attachment' => 'nullable|file|max:5120|mimes:pdf,jpg,jpeg,png',
        ]);

        $user = $request->user();

        // Calculate days
        $startDate = \Carbon\Carbon::parse($validated['start_date']);
        $endDate = \Carbon\Carbon::parse($validated['end_date']);
        $daysCount = $startDate->diffInDays($endDate) + 1;

        // Check leave balance
        $balance = LeaveBalance::getOrCreateForUser($user->id);
        $leaveType = $validated['leave_type'];

        if (in_array($leaveType, ['annual', 'sick', 'personal', 'travel'])) {
            $remaining = $balance->getRemaining($leaveType);
            if ($daysCount > $remaining) {
                return response()->json([
                    'success' => false,
                    'message' => "Insufficient {$leaveType} leave balance. Remaining: {$remaining} days.",
                ], 422);
            }
        }

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('leave_attachments', 'private');
        }

        $leaveRequest = LeaveRequest::create([
            'user_id' => $user->id,
            'leave_type' => $validated['leave_type'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'days_count' => $daysCount,
            'total_days' => $daysCount,
            'reason' => $validated['reason'],
            'attachment' => $attachmentPath,
            'status' => 'pending',
        ]);

        // Notify admin/HR
        $this->notifyManagers($user, $leaveRequest);

        return response()->json([
            'success' => true,
            'message' => 'Leave request submitted successfully',
            'data' => new LeaveRequestResource($leaveRequest->load('approver')),
        ], 201);
    }

    /**
     * Show a specific leave request.
     */
    public function show(Request $request, int $id): JsonResponse
    {
        $leaveRequest = LeaveRequest::with('approver:id,name')
            ->where('user_id', $request->user()->id)
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new LeaveRequestResource($leaveRequest),
        ]);
    }

    /**
     * Notify managers about a new leave request.
     */
    private function notifyManagers($user, LeaveRequest $leaveRequest): void
    {
        $admins = \App\Models\User::where('company_id', $user->company_id)
            ->whereHas('roles', function ($query) {
                $query->whereIn('name', ['admin', 'super-admin', 'hr']);
            })
            ->pluck('id');

        foreach ($admins as $adminId) {
            \App\Helpers\NotificationHelper::create(
                $adminId,
                'New Leave Request',
                "{$user->name} submitted a {$leaveRequest->leave_type} leave request ({$leaveRequest->days_count} days)",
                'info',
                'fa-solid fa-calendar-minus',
                route('admin.leave.requests')
            );
        }
    }
}
