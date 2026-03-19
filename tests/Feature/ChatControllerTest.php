<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\User;
use App\Models\ChatMessage;
use Illuminate\Broadcasting\PrivateChannel;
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
        $company = $this->createCompany();
        $otherCompany = $this->createCompany();

        $user = User::factory()->create(['company_id' => $company->id]);
        $allowedUsers = User::factory()->count(3)->create(['company_id' => $company->id]);
        $blockedUser = User::factory()->create(['company_id' => $otherCompany->id]);

        $response = $this->actingAs($user)->getJson('/dashboard/chat/users');
        $response->assertOk()
            ->assertJson(['success' => true])
            ->assertJsonCount(3, 'users');

        $userIds = collect($response->json('users'))->pluck('id');
        $this->assertEqualsCanonicalizing($allowedUsers->pluck('id')->all(), $userIds->all());
        $this->assertFalse($userIds->contains($blockedUser->id));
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

    public function test_send_message_trims_whitespace_before_saving(): void
    {
        $sender = User::factory()->create();
        $receiver = User::factory()->create();

        $response = $this->actingAs($sender)->postJson('/dashboard/chat/send', [
            'receiver_id' => $receiver->id,
            'message' => '   Hello realtime chat   ',
        ]);

        $response->assertOk()
            ->assertJsonPath('message.message', 'Hello realtime chat');

        $this->assertDatabaseHas('chat_messages', [
            'user_id' => $sender->id,
            'receiver_id' => $receiver->id,
            'message' => 'Hello realtime chat',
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

    public function test_send_message_rejects_whitespace_only_content(): void
    {
        $sender = User::factory()->create();
        $receiver = User::factory()->create();

        $response = $this->actingAs($sender)->postJson('/dashboard/chat/send', [
            'receiver_id' => $receiver->id,
            'message' => '     ',
        ]);

        $response->assertStatus(422)
            ->assertJson([
                'success' => false,
                'message' => 'Message or attachment is required',
            ]);
    }

    public function test_send_message_rejects_sending_to_self(): void
    {
        $sender = User::factory()->create();

        $response = $this->actingAs($sender)->postJson('/dashboard/chat/send', [
            'receiver_id' => $sender->id,
            'message' => 'Hello me',
        ]);

        $response->assertStatus(422)
            ->assertJson([
                'success' => false,
                'message' => 'You cannot send a message to yourself',
            ]);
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

    public function test_user_cannot_get_messages_with_user_from_another_company(): void
    {
        $company = $this->createCompany();
        $otherCompany = $this->createCompany();

        $user = User::factory()->create(['company_id' => $company->id]);
        $otherUser = User::factory()->create(['company_id' => $otherCompany->id]);

        $this->actingAs($user)
            ->getJson("/dashboard/chat/messages/{$otherUser->id}")
            ->assertForbidden()
            ->assertJson([
                'success' => false,
                'message' => 'Unauthorized',
            ]);
    }

    public function test_get_messages_marks_received_messages_as_read(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        $message = ChatMessage::create([
            'user_id' => $user2->id,
            'receiver_id' => $user1->id,
            'message' => 'Please read this',
            'is_read' => false,
        ]);

        $this->actingAs($user1)->getJson("/dashboard/chat/messages/{$user2->id}")
            ->assertOk();

        $this->assertDatabaseHas('chat_messages', [
            'id' => $message->id,
            'is_read' => true,
        ]);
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

    public function test_unread_count_ignores_messages_from_other_companies(): void
    {
        $company = $this->createCompany();
        $otherCompany = $this->createCompany();

        $receiver = User::factory()->create(['company_id' => $company->id]);
        $allowedSender = User::factory()->create(['company_id' => $company->id]);
        $blockedSender = User::factory()->create(['company_id' => $otherCompany->id]);

        ChatMessage::create([
            'user_id' => $allowedSender->id,
            'receiver_id' => $receiver->id,
            'message' => 'Allowed unread',
            'is_read' => false,
        ]);

        ChatMessage::create([
            'user_id' => $blockedSender->id,
            'receiver_id' => $receiver->id,
            'message' => 'Blocked unread',
            'is_read' => false,
        ]);

        $this->actingAs($receiver)
            ->getJson('/dashboard/chat/unread-count')
            ->assertOk()
            ->assertJson([
                'success' => true,
                'count' => 1,
            ]);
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
        Storage::fake('local');

        $sender = User::factory()->create();
        $receiver = User::factory()->create();
        $voiceFile = UploadedFile::fake()->create('voice-note-123.webm', 256, 'video/webm');

        $response = $this->actingAs($sender)->post('/dashboard/chat/send', [
            'receiver_id' => $receiver->id,
            'message' => '',
            'attachment' => $voiceFile,
        ]);

        $response->assertOk()->assertJson(['success' => true]);

        $this->assertDatabaseHas('chat_messages', [
            'user_id' => $sender->id,
            'receiver_id' => $receiver->id,
            'attachment_name' => 'voice-note-123.webm',
        ]);

        $chatMessage = ChatMessage::latest()->first();
        $this->assertNotNull($chatMessage);
        $this->assertSame('audio/webm', $chatMessage->attachment_type);
        Storage::disk('local')->assertExists($chatMessage->attachment_path);
    }

    public function test_user_cannot_send_message_to_user_from_another_company(): void
    {
        $company = $this->createCompany();
        $otherCompany = $this->createCompany();

        $sender = User::factory()->create(['company_id' => $company->id]);
        $receiver = User::factory()->create(['company_id' => $otherCompany->id]);

        $this->actingAs($sender)
            ->postJson('/dashboard/chat/send', [
                'receiver_id' => $receiver->id,
                'message' => 'Cross-company ping',
            ])
            ->assertForbidden()
            ->assertJson([
                'success' => false,
                'message' => 'Unauthorized',
            ]);
    }

    public function test_only_chat_participants_can_access_private_attachment(): void
    {
        Storage::fake('local');

        $company = $this->createCompany();
        $otherCompany = $this->createCompany();

        $sender = User::factory()->create(['company_id' => $company->id]);
        $receiver = User::factory()->create(['company_id' => $company->id]);
        $outsider = User::factory()->create(['company_id' => $otherCompany->id]);

        $path = 'chat_attachments/secure-note.txt';
        Storage::disk('local')->put($path, 'top secret');

        $message = ChatMessage::create([
            'user_id' => $sender->id,
            'receiver_id' => $receiver->id,
            'message' => '',
            'attachment_path' => $path,
            'attachment_type' => 'text/plain',
            'attachment_name' => 'secure-note.txt',
            'attachment_size' => strlen('top secret'),
        ]);

        $this->actingAs($sender)
            ->get($message->attachment_url)
            ->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff');

        $this->actingAs($receiver)
            ->get($message->attachment_url)
            ->assertOk();

        $this->actingAs($outsider)
            ->get($message->attachment_url)
            ->assertForbidden();
    }

    public function test_message_sent_event_broadcast_contract_and_channels_are_correct(): void
    {
        $sender = User::factory()->create();
        $receiver = User::factory()->create();

        $message = ChatMessage::create([
            'user_id' => $sender->id,
            'receiver_id' => $receiver->id,
            'message' => 'Realtime payload',
        ]);

        $event = new \App\Events\MessageSent($message->fresh('user'));
        $channels = $event->broadcastOn();

        $this->assertInstanceOf(\Illuminate\Contracts\Broadcasting\ShouldBroadcastNow::class, $event);
        $this->assertCount(1, $channels);
        $this->assertInstanceOf(PrivateChannel::class, $channels[0]);
        $this->assertSame('private-chat.' . $receiver->id, $channels[0]->name);
        $this->assertSame('message.sent', $event->broadcastAs());
        $this->assertSame('Realtime payload', $event->broadcastWith()['message']);
    }

    private function createCompany(): Company
    {
        return Company::create([
            'name' => 'Test Company ' . fake()->unique()->company(),
            'join_code' => Company::generateJoinCode(),
            'is_active' => true,
        ]);
    }
}
