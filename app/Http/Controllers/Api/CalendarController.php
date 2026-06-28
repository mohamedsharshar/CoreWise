<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CalendarEventResource;
use App\Models\CalendarEvent;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CalendarController extends Controller
{
    /**
     * List calendar events (with optional month/year filters).
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $query = CalendarEvent::with(['creator:id,name,avatar', 'attendees:id,name,avatar'])
            ->where(function ($q) use ($user) {
                $q->where('created_by', $user->id)
                    ->orWhereHas('attendees', function ($attendeeQuery) use ($user) {
                        $attendeeQuery->where('users.id', $user->id);
                    });
            });

        if ($request->filled('month') && $request->filled('year')) {
            $query->whereYear('date', $request->integer('year'))
                ->whereMonth('date', $request->integer('month'));
        } elseif ($request->filled('year')) {
            $query->whereYear('date', $request->integer('year'));
        }

        if ($request->filled('type')) {
            $query->where('type', $request->string('type'));
        }

        $events = $query->orderBy('date', 'asc')
            ->orderBy('start_time', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => CalendarEventResource::collection($events),
        ]);
    }

    /**
     * Create a new calendar event.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|string|in:meeting,event,holiday,reminder,task,other',
            'description' => 'nullable|string|max:2000',
            'date' => 'required|date',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i|after:start_time',
            'location' => 'nullable|string|max:255',
            'is_online' => 'nullable|boolean',
            'meeting_link' => 'nullable|url|max:500',
            'color' => 'nullable|string|max:20',
            'attendees' => 'nullable|array',
            'attendees.*' => 'exists:users,id',
        ]);

        $event = CalendarEvent::create([
            'title' => $validated['title'],
            'type' => $validated['type'],
            'description' => $validated['description'] ?? null,
            'date' => $validated['date'],
            'start_time' => $validated['start_time'] ?? null,
            'end_time' => $validated['end_time'] ?? null,
            'location' => $validated['location'] ?? null,
            'is_online' => $validated['is_online'] ?? false,
            'meeting_link' => $validated['meeting_link'] ?? null,
            'color' => $validated['color'] ?? null,
            'created_by' => $request->user()->id,
        ]);

        // Attach attendees
        if (! empty($validated['attendees'])) {
            // Only allow same-company users
            $companyUserIds = User::where('company_id', $request->user()->company_id)
                ->whereIn('id', $validated['attendees'])
                ->pluck('id');

            $event->attendees()->sync($companyUserIds);
        }

        $event->load(['creator:id,name,avatar', 'attendees:id,name,avatar']);

        return response()->json([
            'success' => true,
            'message' => 'Event created successfully',
            'data' => new CalendarEventResource($event),
        ], 201);
    }

    /**
     * Update a calendar event.
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $event = CalendarEvent::where('created_by', $request->user()->id)
            ->findOrFail($id);

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'type' => 'sometimes|string|in:meeting,event,holiday,reminder,task,other',
            'description' => 'nullable|string|max:2000',
            'date' => 'sometimes|date',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i',
            'location' => 'nullable|string|max:255',
            'is_online' => 'nullable|boolean',
            'meeting_link' => 'nullable|url|max:500',
            'color' => 'nullable|string|max:20',
            'attendees' => 'nullable|array',
            'attendees.*' => 'exists:users,id',
        ]);

        $event->update(collect($validated)->except('attendees')->toArray());

        if ($request->has('attendees')) {
            $companyUserIds = User::where('company_id', $request->user()->company_id)
                ->whereIn('id', $validated['attendees'] ?? [])
                ->pluck('id');

            $event->attendees()->sync($companyUserIds);
        }

        $event->load(['creator:id,name,avatar', 'attendees:id,name,avatar']);

        return response()->json([
            'success' => true,
            'message' => 'Event updated successfully',
            'data' => new CalendarEventResource($event),
        ]);
    }

    /**
     * Delete a calendar event.
     */
    public function destroy(Request $request, int $id): JsonResponse
    {
        $event = CalendarEvent::where('created_by', $request->user()->id)
            ->findOrFail($id);

        $event->delete();

        return response()->json([
            'success' => true,
            'message' => 'Event deleted successfully',
        ]);
    }
}
