<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\User;
use App\Models\ChatMessage;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;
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
        $this->useWritablePrivateDisk();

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
        $this->assertTrue(Storage::disk('private')->exists($chatMessage->attachment_path));
    }

    public function test_user_can_send_json_code_attachment(): void
    {
        $this->useWritablePrivateDisk();

        $sender = User::factory()->create();
        $receiver = User::factory()->create();
        $jsonFile = UploadedFile::fake()->createWithContent('payload.json', '{"ok":true}');

        $response = $this->actingAs($sender)->post('/dashboard/chat/send', [
            'receiver_id' => $receiver->id,
            'attachment' => $jsonFile,
        ]);

        $response->assertOk()->assertJson(['success' => true]);

        $message = ChatMessage::latest()->first();
        $this->assertNotNull($message);
        $this->assertSame('payload.json', $message->attachment_name);
        $this->assertTrue(Storage::disk('private')->exists($message->attachment_path));
    }

    public function test_user_can_send_notebook_attachment(): void
    {
        $this->useWritablePrivateDisk();

        $sender = User::factory()->create();
        $receiver = User::factory()->create();
        $notebook = UploadedFile::fake()->createWithContent('analysis.ipynb', '{"cells":[],"metadata":{},"nbformat":4,"nbformat_minor":5}');

        $this->actingAs($sender)
            ->post('/dashboard/chat/send', [
                'receiver_id' => $receiver->id,
                'attachment' => $notebook,
            ])
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('chat_messages', [
            'user_id' => $sender->id,
            'receiver_id' => $receiver->id,
            'attachment_name' => 'analysis.ipynb',
        ]);
    }

    public function test_user_can_send_python_code_attachment(): void
    {
        $this->useWritablePrivateDisk();

        $sender = User::factory()->create();
        $receiver = User::factory()->create();
        $pythonFile = UploadedFile::fake()->createWithContent('script.py', "print('hello')");

        $this->actingAs($sender)
            ->post('/dashboard/chat/send', [
                'receiver_id' => $receiver->id,
                'attachment' => $pythonFile,
            ])
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('chat_messages', [
            'user_id' => $sender->id,
            'receiver_id' => $receiver->id,
            'attachment_name' => 'script.py',
        ]);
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
        $this->useWritablePrivateDisk();

        $company = $this->createCompany();
        $otherCompany = $this->createCompany();

        $sender = User::factory()->create(['company_id' => $company->id]);
        $receiver = User::factory()->create(['company_id' => $company->id]);
        $outsider = User::factory()->create(['company_id' => $otherCompany->id]);

        $path = 'chat_attachments/secure-note.txt';
        Storage::disk('private')->put($path, 'top secret');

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
            ->getJson($message->attachment_url)
            ->assertForbidden();
    }

    public function test_code_attachment_is_served_as_download(): void
    {
        $this->useWritablePrivateDisk();

        $sender = User::factory()->create();
        $receiver = User::factory()->create();

        $path = 'chat_attachments/snippet.json';
        Storage::disk('private')->put($path, '{"safe":true}');

        $message = ChatMessage::create([
            'user_id' => $sender->id,
            'receiver_id' => $receiver->id,
            'message' => '',
            'attachment_path' => $path,
            'attachment_type' => 'application/json',
            'attachment_name' => 'snippet.json',
            'attachment_size' => strlen('{"safe":true}'),
        ]);

        $this->actingAs($receiver)
            ->get($message->attachment_url)
            ->assertOk()
            ->assertDownload('snippet.json');
    }

    public function test_chat_attachment_upload_is_blocked_when_antivirus_detects_threat(): void
    {
        $this->useWritablePrivateDisk();

        Config::set('file_security.antivirus.enabled', true);
        Config::set('file_security.antivirus.driver', 'windows_defender');
        Config::set('file_security.antivirus.binary', 'C:\\Program Files\\Windows Defender\\MpCmdRun.exe');
        Config::set('file_security.antivirus.fail_closed', true);

        Process::fake(function () {
            return Process::result('Threat detected in file', '', 2);
        });

        $sender = User::factory()->create();
        $receiver = User::factory()->create();
        $voiceFile = UploadedFile::fake()->create('voice-note-123.webm', 256, 'video/webm');

        $this->actingAs($sender)
            ->withHeader('Accept', 'application/json')
            ->post('/dashboard/chat/send', [
                'receiver_id' => $receiver->id,
                'attachment' => $voiceFile,
            ])
            ->assertStatus(422)
            ->assertJson([
                'success' => false,
                'message' => 'Malware detected in attachment.',
            ]);

        Process::assertRan(function ($process) {
            $command = is_array($process->command)
                ? implode(' ', $process->command)
                : (string) $process->command;

            return str_contains($command, 'MpCmdRun.exe');
        });
    }

    public function test_chat_attachment_upload_is_allowed_when_windows_defender_initialization_fails_and_fail_closed_is_disabled(): void
    {
        $this->useWritablePrivateDisk();

        Config::set('file_security.antivirus.enabled', true);
        Config::set('file_security.antivirus.driver', 'windows_defender');
        Config::set('file_security.antivirus.binary', 'C:\\Program Files\\Windows Defender\\MpCmdRun.exe');
        Config::set('file_security.antivirus.fail_closed', false);

        Process::fake(function () {
            return Process::result('autoInitMpCmdRun.Initialize failed with 0x800700a1', '', 2);
        });

        $sender = User::factory()->create();
        $receiver = User::factory()->create();
        $pdfFile = UploadedFile::fake()->create('payment-req.pdf', 200, 'application/pdf');

        $this->actingAs($sender)
            ->withHeader('Accept', 'application/json')
            ->post('/dashboard/chat/send', [
                'receiver_id' => $receiver->id,
                'attachment' => $pdfFile,
            ])
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('chat_messages', [
            'user_id' => $sender->id,
            'receiver_id' => $receiver->id,
            'attachment_name' => 'payment-req.pdf',
        ]);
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

    public function test_user_can_reply_to_message(): void
    {
        $company = $this->createCompany();
        $sender = User::factory()->create(['company_id' => $company->id]);
        $receiver = User::factory()->create(['company_id' => $company->id]);

        $original = ChatMessage::create([
            'user_id' => $sender->id,
            'receiver_id' => $receiver->id,
            'message' => 'Original question',
        ]);

        $response = $this->actingAs($receiver)->postJson('/dashboard/chat/send', [
            'receiver_id' => $sender->id,
            'message' => 'This is my reply',
            'reply_to_id' => $original->id,
        ]);

        $response->assertOk()
            ->assertJson(['success' => true])
            ->assertJsonPath('message.reply_to.id', $original->id);

        $this->assertDatabaseHas('chat_messages', [
            'user_id' => $receiver->id,
            'receiver_id' => $sender->id,
            'reply_to_id' => $original->id,
            'message' => 'This is my reply',
        ]);
    }

    public function test_user_can_delete_message_for_me_only(): void
    {
        $sender = User::factory()->create();
        $receiver = User::factory()->create();

        $message = ChatMessage::create([
            'user_id' => $sender->id,
            'receiver_id' => $receiver->id,
            'message' => 'Delete me only',
        ]);

        $this->actingAs($sender)
            ->postJson("/dashboard/chat/delete-for-me/{$message->id}")
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertNotNull($message->fresh()->deleted_by_sender_at);

        $senderMessages = $this->actingAs($sender)
            ->getJson("/dashboard/chat/messages/{$receiver->id}")
            ->json('messages');
        $receiverMessages = $this->actingAs($receiver)
            ->getJson("/dashboard/chat/messages/{$sender->id}")
            ->json('messages');

        $this->assertFalse(collect($senderMessages)->pluck('id')->contains($message->id));
        $this->assertTrue(collect($receiverMessages)->pluck('id')->contains($message->id));
    }

    public function test_sender_can_delete_message_for_everyone(): void
    {
        $sender = User::factory()->create();
        $receiver = User::factory()->create();

        $message = ChatMessage::create([
            'user_id' => $sender->id,
            'receiver_id' => $receiver->id,
            'message' => 'This should disappear',
        ]);

        $this->actingAs($sender)
            ->postJson("/dashboard/chat/delete-for-everyone/{$message->id}")
            ->assertOk()
            ->assertJson(['success' => true])
            ->assertJsonPath('message.is_deleted_for_everyone', true);

        $deletedMessage = $message->fresh();
        $this->assertNotNull($deletedMessage->deleted_for_everyone_at);
        $this->assertSame($sender->id, $deletedMessage->deleted_for_everyone_by);

        $receiverPayload = collect(
            $this->actingAs($receiver)
                ->getJson("/dashboard/chat/messages/{$sender->id}")
                ->json('messages')
        )->firstWhere('id', $message->id);

        $this->assertNotNull($receiverPayload);
        $this->assertTrue($receiverPayload['is_deleted_for_everyone']);
        $this->assertSame('', $receiverPayload['message']);
    }

    public function test_user_can_forward_message(): void
    {
        $sender = User::factory()->create();
        $receiver = User::factory()->create();
        $forwardTarget = User::factory()->create();

        $message = ChatMessage::create([
            'user_id' => $receiver->id,
            'receiver_id' => $sender->id,
            'message' => 'Please forward this',
        ]);

        $this->actingAs($sender)
            ->postJson("/dashboard/chat/forward/{$message->id}", [
                'receiver_id' => $forwardTarget->id,
            ])
            ->assertOk()
            ->assertJson(['success' => true])
            ->assertJsonPath('message.is_forwarded', true);

        $this->assertDatabaseHas('chat_messages', [
            'user_id' => $sender->id,
            'receiver_id' => $forwardTarget->id,
            'forwarded_from_message_id' => $message->id,
            'message' => 'Please forward this',
        ]);
    }

    private function createCompany(): Company
    {
        return Company::create([
            'name' => 'Test Company ' . fake()->unique()->company(),
            'join_code' => Company::generateJoinCode(),
            'is_active' => true,
        ]);
    }

    private function useWritablePrivateDisk(): void
    {
        $root = storage_path('app/private/testing-chat');

        if (File::isDirectory($root)) {
            File::deleteDirectory($root);
        }

        File::makeDirectory($root, 0755, true, true);

        Config::set('filesystems.disks.private.root', $root);
        Config::set('filesystems.disks.local.root', $root);

        Storage::forgetDisk('private');
        Storage::forgetDisk('local');
    }
}
