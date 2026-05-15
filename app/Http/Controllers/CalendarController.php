<?php

namespace App\Http\Controllers;

use App\Helpers\NotificationHelper;
use App\Mail\MeetingScheduledMail;
use App\Models\CalendarEvent;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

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

        // Build query based on user role
        if ($user->hasRole(['hr', 'admin'])) {
            // HR/Admin can see all events in their company
            $query = CalendarEvent::whereHas('creator', function ($q) use ($user) {
                $q->where('company_id', $user->company_id);
            })
                ->whereBetween('date', [$startOfMonth->format('Y-m-d'), $endOfMonth->format('Y-m-d')]);
        } else {
            // Regular employees see their own events + HR events + events they're invited to
            $query = CalendarEvent::where(function ($q) use ($user) {
                // Show events created by user
                $q->where('created_by', $user->id)
                    // Show events where user is attendee
                    ->orWhereHas('attendees', function ($subQ) use ($user) {
                        $subQ->where('user_id', $user->id);
                    })
                    // Show events created by HR/Admin in the same company
                    ->orWhereHas('creator', function ($subQ) use ($user) {
                        $subQ->where('company_id', $user->company_id)
                            ->whereHas('roles', function ($roleQ) {
                                $roleQ->whereIn('name', ['hr', 'admin']);
                            });
                    });
            })
                ->whereBetween('date', [$startOfMonth->format('Y-m-d'), $endOfMonth->format('Y-m-d')]);
        }

        // HR/Admin can see deleted events (archived)
        if ($user->hasRole(['hr', 'admin'])) {
            $query->withTrashed();
        }

        $events = $query->with(['creator', 'attendees'])
            ->orderBy('date')
            ->orderBy('start_time')
            ->get();

        // Group events by date
        $eventsByDate = $events->groupBy(function ($event) {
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

        // Send notifications
        $this->sendEventNotifications($event, 'created');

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

        // Send notifications for updated event
        $this->sendEventNotifications($event, 'updated');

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

    /**
     * View archived (deleted) events - HR/Admin only
     */
    public function archived(Request $request)
    {
        $user = Auth::user();

        // Only HR/Admin can view archived events
        if (! $user->hasRole(['hr', 'admin'])) {
            return redirect()->route('dashboard.calendar')
                ->with('error', 'Unauthorized access');
        }

        $currentDate = $request->get('date', now());
        $date = Carbon::parse($currentDate);

        $startOfMonth = $date->copy()->startOfMonth();
        $endOfMonth = $date->copy()->endOfMonth();

        // Get only deleted events
        $events = CalendarEvent::onlyTrashed()
            ->whereBetween('date', [$startOfMonth->format('Y-m-d'), $endOfMonth->format('Y-m-d')])
            ->with(['creator', 'attendees'])
            ->orderBy('date', 'desc')
            ->orderBy('start_time', 'desc')
            ->get();

        $eventsByDate = $events->groupBy(function ($event) {
            return $event->date->format('Y-m-d');
        });

        return view('calendar.archived', compact('date', 'events', 'eventsByDate'));
    }

    /**
     * Restore archived event - HR/Admin only
     */
    public function restore($eventId)
    {
        $user = Auth::user();

        if (! $user->hasRole(['hr', 'admin'])) {
            return redirect()->back()->with('error', 'Unauthorized access');
        }

        $event = CalendarEvent::onlyTrashed()->findOrFail($eventId);
        $event->restore();

        return redirect()->back()->with('success', __('calendar.event_restored'));
    }

    /**
     * Permanently delete archived event - HR/Admin only
     */
    public function forceDelete($eventId)
    {
        $user = Auth::user();

        if (! $user->hasRole(['hr', 'admin'])) {
            return redirect()->back()->with('error', 'Unauthorized access');
        }

        $event = CalendarEvent::onlyTrashed()->findOrFail($eventId);
        $event->forceDelete();

        return redirect()->back()->with('success', __('calendar.event_permanently_deleted'));
    }

    /**
     * Send notifications to relevant users about calendar event.
     */
    private function sendEventNotifications(CalendarEvent $event, string $action = 'created'): void
    {
        $event->loadMissing(['creator', 'attendees']);

        $creator = $event->creator;

        if (! $creator) {
            return;
        }

        $eventDate = Carbon::parse($event->date)->format('Y-m-d');
        $eventTime = Carbon::parse($event->start_time)->format('H:i');
        $isCreated = $action === 'created';

        $title = $isCreated
            ? "New calendar event: {$event->title}"
            : "Calendar event updated: {$event->title}";

        $message = $isCreated
            ? "{$creator->name} created an event on {$eventDate} at {$eventTime}"
            : "{$creator->name} updated an event on {$eventDate} at {$eventTime}";

        $link = route('dashboard.calendar', ['date' => $eventDate]);

        $notifyUsers = $this->getUsersToNotify($event, $creator);

        // In-app notifications
        foreach ($notifyUsers as $user) {
            NotificationHelper::info(
                $user->id,
                $title,
                $message,
                $link
            );
        }

        // Email only for newly created meetings.
        if ($isCreated && $this->isMeetingEvent($event)) {
            $this->sendMeetingEmails($event, $creator, $notifyUsers, $link);
        }
    }

    private function getUsersToNotify(CalendarEvent $event, User $creator): Collection
    {
        if ($creator->hasRole(['hr', 'admin'])) {
            return User::where('company_id', $creator->company_id)
                ->where('id', '!=', $creator->id)
                ->get();
        }

        $notifyUsers = User::where('company_id', $creator->company_id)
            ->whereHas('roles', function ($q) {
                $q->whereIn('name', ['hr', 'admin']);
            })
            ->get();

        $attendees = $event->attendees()
            ->where('user_id', '!=', $creator->id)
            ->get();

        return $notifyUsers
            ->merge($attendees)
            ->unique('id')
            ->values();
    }

    private function sendMeetingEmails(
        CalendarEvent $event,
        User $creator,
        Collection $notifyUsers,
        string $link
    ): void {
        $recipients = $notifyUsers
            ->filter(fn (User $user) => ! empty($user->email))
            ->unique('id')
            ->values();

        foreach ($recipients as $user) {
            try {
                Mail::to($user->email)->send(
                    new MeetingScheduledMail(
                        event: $event,
                        creator: $creator,
                        calendarLink: $link,
                        recipient: $user
                    )
                );
            } catch (Throwable $exception) {
                Log::warning('Failed to send meeting notification email.', [
                    'event_id' => $event->id,
                    'recipient_user_id' => $user->id,
                    'recipient_email' => $user->email,
                    'error' => $exception->getMessage(),
                ]);
            }
        }
    }

    private function isMeetingEvent(CalendarEvent $event): bool
    {
        return strtoupper((string) $event->type) === 'MEETING';
    }
}
