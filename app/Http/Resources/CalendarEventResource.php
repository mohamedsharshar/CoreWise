<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\CalendarEvent
 */
class CalendarEventResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'type' => $this->type,
            'description' => $this->description,
            'date' => $this->date?->format('Y-m-d'),
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
            'location' => $this->location,
            'is_online' => (bool) $this->is_online,
            'meeting_link' => $this->meeting_link,
            'color' => $this->color,
            'is_past' => $this->isPast(),
            'created_by' => $this->whenLoaded('creator', function () {
                return $this->creator ? [
                    'id' => $this->creator->id,
                    'name' => $this->creator->name,
                    'avatar' => $this->creator->avatar_url ?? null,
                ] : null;
            }),
            'attendees' => $this->whenLoaded('attendees', function () {
                $mapped = [];
                foreach ($this->attendees as $user) {
                    $mapped[] = [
                        'id' => $user->id,
                        'name' => $user->name,
                        'avatar' => $user->avatar_url ? (string) $user->avatar_url : null,
                    ];
                }
                return $mapped;
            }),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
        ];
    }
}
