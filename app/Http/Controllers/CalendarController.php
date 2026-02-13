<?php

namespace App\Http\Controllers;

use App\Models\CalendarEvent;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class CalendarController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $currentDate = $request->get('date', now());
        $date = Carbon::parse($currentDate);

        // Get start and end of the week for display
        $startOfWeek = $date->copy()->startOfWeek();
        $endOfWeek = $date->copy()->endOfWeek();

        // Get events for the entire month (to show in sidebar and mini calendar)
        $startOfMonth = $date->copy()->startOfMonth();
        $endOfMonth = $date->copy()->endOfMonth();

        // Get events where user is creator or attendee
        $events = CalendarEvent::where(function($query) use ($user) {
                $query->where('created_by', $user->id)
                      ->orWhereHas('attendees', function($q) use ($user) {
                          $q->where('user_id', $user->id);
                      });
            })
            ->whereBetween('date', [$startOfMonth->format('Y-m-d'), $endOfMonth->format('Y-m-d')])
            ->with(['creator', 'attendees'])
            ->orderBy('date')
            ->orderBy('start_time')
            ->get();

        // Group events by date
        $eventsByDate = $events->groupBy(function($event) {
            return $event->date->format('Y-m-d');
        });

        return view('calendar.index', compact('date', 'events', 'eventsByDate'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required',
            'location' => 'nullable|string|max:255',
            'is_online' => 'boolean',
            'meeting_link' => 'nullable|url',
            'color' => 'required|string',
            'attendees' => 'nullable|array',
            'attendees.*' => 'exists:users,id',
        ]);

        $event = CalendarEvent::create([
            'title' => $validated['title'],
            'type' => $validated['type'] ?? null,
            'description' => $validated['description'] ?? null,
            'date' => $validated['date'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'location' => $validated['location'] ?? null,
            'is_online' => $validated['is_online'] ?? false,
            'meeting_link' => $validated['meeting_link'] ?? null,
            'color' => $validated['color'],
            'created_by' => Auth::id(),
        ]);

        if (isset($validated['attendees'])) {
            $event->attendees()->attach($validated['attendees']);
        }

        // Redirect to the date of the created event
        return redirect()->route('dashboard.calendar', ['date' => $validated['date']])
            ->with('success', __('calendar.event_created'));
    }

    public function update(Request $request, $event)
    {
        $event = CalendarEvent::findOrFail($event);

        // Check if user is the creator
        if ($event->created_by !== Auth::id()) {
            return redirect()->back()->with('error', __('calendar.not_authorized'));
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required',
            'location' => 'nullable|string|max:255',
            'is_online' => 'boolean',
            'meeting_link' => 'nullable|url',
            'color' => 'required|string',
            'attendees' => 'nullable|array',
            'attendees.*' => 'exists:users,id',
        ]);

        $event->update($validated);

        if (isset($validated['attendees'])) {
            $event->attendees()->sync($validated['attendees']);
        }

        // Redirect to the date of the updated event
        return redirect()->route('dashboard.calendar', ['date' => $validated['date']])
            ->with('success', __('calendar.event_updated'));
    }

    public function destroy($event)
    {
        $event = CalendarEvent::findOrFail($event);

        if ($event->created_by !== Auth::id()) {
            return redirect()->back()->with('error', __('calendar.not_authorized'));
        }

        $event->delete();

        return redirect()->back()->with('success', __('calendar.event_deleted'));
    }
}
