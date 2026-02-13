<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Notification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_notifications(): void
    {
        $response = $this->get('/dashboard/notifications');
        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_view_notifications(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard/notifications');
        $response->assertOk();
    }

    public function test_user_can_mark_notification_as_read(): void
    {
        $user = User::factory()->create();
        $notification = Notification::create([
            'user_id' => $user->id,
            'title' => 'Test Notification',
            'message' => 'This is a test notification.',
            'type' => 'info',
            'is_read' => false,
        ]);

        $response = $this->actingAs($user)->post("/dashboard/notifications/{$notification->id}/mark-read");
        $response->assertRedirect();
    }

    public function test_user_cannot_mark_other_users_notification(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        $notification = Notification::create([
            'user_id' => $user1->id,
            'title' => 'Private',
            'message' => 'Private notification',
            'type' => 'info',
            'is_read' => false,
        ]);

        $response = $this->actingAs($user2)->post("/dashboard/notifications/{$notification->id}/mark-read");
        $response->assertStatus(403);
    }

    public function test_user_can_mark_all_notifications_as_read(): void
    {
        $user = User::factory()->create();
        Notification::create([
            'user_id' => $user->id,
            'title' => 'N1',
            'message' => 'Notification 1',
            'type' => 'info',
            'is_read' => false,
        ]);
        Notification::create([
            'user_id' => $user->id,
            'title' => 'N2',
            'message' => 'Notification 2',
            'type' => 'info',
            'is_read' => false,
        ]);

        $response = $this->actingAs($user)->post('/dashboard/notifications/mark-all-read');
        $response->assertRedirect();
    }

    public function test_user_can_delete_own_notification(): void
    {
        $user = User::factory()->create();
        $notification = Notification::create([
            'user_id' => $user->id,
            'title' => 'Delete Me',
            'message' => 'To be deleted',
            'type' => 'info',
            'is_read' => false,
        ]);

        $response = $this->actingAs($user)->delete("/dashboard/notifications/{$notification->id}");
        $response->assertRedirect();
        $this->assertDatabaseMissing('notifications', ['id' => $notification->id]);
    }

    public function test_user_cannot_delete_other_users_notification(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        $notification = Notification::create([
            'user_id' => $user1->id,
            'title' => 'Protected',
            'message' => 'Cannot delete',
            'type' => 'info',
            'is_read' => false,
        ]);

        $response = $this->actingAs($user2)->delete("/dashboard/notifications/{$notification->id}");
        $response->assertStatus(403);
    }
}
