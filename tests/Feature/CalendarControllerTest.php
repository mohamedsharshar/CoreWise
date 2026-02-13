<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\CalendarEvent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CalendarControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_calendar(): void
    {
        $response = $this->get('/dashboard/calendar');
        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_view_calendar(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard/calendar');
        $response->assertOk();
    }

    public function test_user_can_create_event(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/dashboard/calendar', [
            'title' => 'Team Meeting',
            'date' => now()->addDay()->format('Y-m-d'),
            'start_time' => '10:00',
            'end_time' => '11:00',
            'color' => '#3B82F6',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('calendar_events', [
            'title' => 'Team Meeting',
            'created_by' => $user->id,
        ]);
    }

    public function test_create_event_requires_title(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/dashboard/calendar', [
            'date' => now()->addDay()->format('Y-m-d'),
            'start_time' => '10:00',
            'end_time' => '11:00',
            'color' => '#3B82F6',
        ]);

        $response->assertSessionHasErrors(['title']);
    }

    public function test_user_can_update_own_event(): void
    {
        $user = User::factory()->create();
        $event = CalendarEvent::create([
            'title' => 'Original Title',
            'date' => now()->addDay()->format('Y-m-d'),
            'start_time' => '10:00',
            'end_time' => '11:00',
            'color' => '#3B82F6',
            'created_by' => $user->id,
        ]);

        $response = $this->actingAs($user)->patch("/dashboard/calendar/{$event->id}", [
            'title' => 'Updated Title',
            'date' => now()->addDay()->format('Y-m-d'),
            'start_time' => '10:00',
            'end_time' => '12:00',
            'color' => '#EF4444',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('calendar_events', ['title' => 'Updated Title']);
    }

    public function test_user_cannot_update_other_users_event(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        $event = CalendarEvent::create([
            'title' => 'Private Event',
            'date' => now()->addDay()->format('Y-m-d'),
            'start_time' => '10:00',
            'end_time' => '11:00',
            'color' => '#3B82F6',
            'created_by' => $user1->id,
        ]);

        $response = $this->actingAs($user2)->patch("/dashboard/calendar/{$event->id}", [
            'title' => 'Hijacked Event',
            'date' => now()->addDay()->format('Y-m-d'),
            'start_time' => '10:00',
            'end_time' => '11:00',
            'color' => '#EF4444',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('calendar_events', ['title' => 'Private Event']);
    }

    public function test_user_can_delete_own_event(): void
    {
        $user = User::factory()->create();
        $event = CalendarEvent::create([
            'title' => 'Delete Me',
            'date' => now()->addDay()->format('Y-m-d'),
            'start_time' => '10:00',
            'end_time' => '11:00',
            'color' => '#3B82F6',
            'created_by' => $user->id,
        ]);

        $response = $this->actingAs($user)->delete("/dashboard/calendar/{$event->id}");
        $response->assertRedirect();
        $this->assertDatabaseMissing('calendar_events', ['id' => $event->id]);
    }
}
