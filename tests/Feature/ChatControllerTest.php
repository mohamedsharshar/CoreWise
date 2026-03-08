<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\ChatMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ChatControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_chat(): void
    {
        $response = $this->get('/dashboard/chat');
        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_access_chat(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard/chat');
        $response->assertOk();
    }

    public function test_user_can_get_chat_users(): void
    {
        $user = User::factory()->create();
        User::factory()->count(3)->create();

        $response = $this->actingAs($user)->getJson('/dashboard/chat/users');
        $response->assertOk()
            ->assertJson(['success' => true])
            ->assertJsonCount(3, 'users');
    }

    public function test_user_can_send_message(): void
    {
        $sender = User::factory()->create();
        $receiver = User::factory()->create();

        $response = $this->actingAs($sender)->postJson('/dashboard/chat/send', [
            'receiver_id' => $receiver->id,
            'message' => 'Hello, this is a test message!',
        ]);

        $response->assertOk()->assertJson(['success' => true]);
        $this->assertDatabaseHas('chat_messages', [
            'user_id' => $sender->id,
            'receiver_id' => $receiver->id,
        ]);
    }

    public function test_send_message_requires_content(): void
    {
        $sender = User::factory()->create();
        $receiver = User::factory()->create();

        $response = $this->actingAs($sender)->postJson('/dashboard/chat/send', [
            'receiver_id' => $receiver->id,
            'message' => '',
        ]);

        $response->assertStatus(422);
    }

    public function test_user_can_get_messages_with_another_user(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        ChatMessage::create([
            'user_id' => $user1->id,
            'receiver_id' => $user2->id,
            'message' => 'Hello!',
        ]);

        $response = $this->actingAs($user1)->getJson("/dashboard/chat/messages/{$user2->id}");
        $response->assertOk()->assertJson(['success' => true]);
    }

    public function test_user_can_get_unread_count(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        ChatMessage::create([
            'user_id' => $user2->id,
            'receiver_id' => $user1->id,
            'message' => 'Unread message',
            'is_read' => false,
        ]);

        $response = $this->actingAs($user1)->getJson('/dashboard/chat/unread-count');
        $response->assertOk()->assertJson(['success' => true, 'count' => 1]);
    }

    public function test_user_can_mark_message_as_read(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        $message = ChatMessage::create([
            'user_id' => $user2->id,
            'receiver_id' => $user1->id,
            'message' => 'Read me',
            'is_read' => false,
        ]);

        $response = $this->actingAs($user1)->postJson("/dashboard/chat/mark-read/{$message->id}");
        $response->assertOk()->assertJson(['success' => true]);
    }

    public function test_user_cannot_mark_others_message_as_read(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        $user3 = User::factory()->create();

        $message = ChatMessage::create([
            'user_id' => $user1->id,
            'receiver_id' => $user2->id,
            'message' => 'Private message',
            'is_read' => false,
        ]);

        // user3 should not be able to mark as read
        $response = $this->actingAs($user3)->postJson("/dashboard/chat/mark-read/{$message->id}");
        $response->assertStatus(403);
    }

    public function test_user_can_send_voice_note_attachment(): void
    {
        Storage::fake('public');

        $sender = User::factory()->create();
        $receiver = User::factory()->create();
        $voiceFile = UploadedFile::fake()->create('voice-note.webm', 256, 'audio/webm');

        $response = $this->actingAs($sender)->post('/dashboard/chat/send', [
            'receiver_id' => $receiver->id,
            'message' => '',
            'attachment' => $voiceFile,
        ]);

        $response->assertOk()->assertJson(['success' => true]);

        $this->assertDatabaseHas('chat_messages', [
            'user_id' => $sender->id,
            'receiver_id' => $receiver->id,
            'attachment_name' => 'voice-note.webm',
        ]);

        $chatMessage = ChatMessage::latest()->first();
        $this->assertNotNull($chatMessage);
        $this->assertStringStartsWith('audio/', $chatMessage->attachment_type ?? '');
        Storage::disk('public')->assertExists($chatMessage->attachment_path);
    }
}
