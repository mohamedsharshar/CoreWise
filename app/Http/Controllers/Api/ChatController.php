<?php

namespace App\Http\Controllers\Api;

use App\Events\MessageSent;
use App\Http\Controllers\Controller;
use App\Http\Resources\ChatMessageResource;
use App\Models\ChatMessage;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ChatController extends Controller
{
    /**
     * Get list of chatable users with last message and unread count.
     */
    public function users(Request $request): JsonResponse
    {
        $currentUser = $request->user();
        $currentUserId = $currentUser->id;

        $users = User::query()
            ->whereKeyNot($currentUserId)
            ->where('company_id', $currentUser->company_id)
            ->select('id', 'name', 'email', 'avatar')
            ->get()
            ->map(function ($user) use ($currentUserId) {
                $lastMessage = ChatMessage::forConversation($currentUserId, $user->id)
                    ->visibleTo($currentUserId)
                    ->latest()
                    ->first();

                $unreadCount = ChatMessage::where('user_id', $user->id)
                    ->where('receiver_id', $currentUserId)
                    ->where('is_read', false)
                    ->whereNull('deleted_by_receiver_at')
                    ->whereNull('deleted_for_everyone_at')
                    ->count();

                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'avatar' => $user->avatar_url ?? null,
                    'last_message' => $lastMessage ? [
                        'message' => $lastMessage->attachment_path
                            ? ($lastMessage->message ?: '[Attachment]')
                            : Str::limit($lastMessage->message, 50),
                        'is_mine' => $lastMessage->user_id === $currentUserId,
                        'created_at' => $lastMessage->created_at?->format('Y-m-d H:i:s'),
                        'created_at_human' => $lastMessage->created_at?->diffForHumans(),
                    ] : null,
                    'unread_count' => $unreadCount,
                ];
            })
            ->sortByDesc(function ($user) {
                return $user['last_message']['created_at'] ?? '1970-01-01';
            })
            ->values();

        return response()->json([
            'success' => true,
            'data' => $users,
        ]);
    }

    /**
     * Get messages for a conversation with a specific user.
     */
    public function messages(Request $request, int $userId): JsonResponse
    {
        $currentUser = $request->user();
        $currentUserId = $currentUser->id;

        // Verify the target user is in the same company
        $targetUser = User::where('id', $userId)
            ->where('company_id', $currentUser->company_id)
            ->first();

        if (! $targetUser) {
            return response()->json([
                'success' => false,
                'message' => 'User not found',
            ], 404);
        }

        $perPage = min((int) $request->integer('per_page', 50), 100);

        $messages = ChatMessage::forConversation($currentUserId, $userId)
            ->visibleTo($currentUserId)
            ->with(['user:id,name,avatar', 'replyTo.user:id,name,avatar'])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        // Mark incoming messages as read
        ChatMessage::where('user_id', $userId)
            ->where('receiver_id', $currentUserId)
            ->where('is_read', false)
            ->whereNull('deleted_by_receiver_at')
            ->whereNull('deleted_for_everyone_at')
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        return response()->json([
            'success' => true,
            'data' => ChatMessageResource::collection($messages->getCollection()),
            'meta' => [
                'current_page' => $messages->currentPage(),
                'last_page' => $messages->lastPage(),
                'per_page' => $messages->perPage(),
                'total' => $messages->total(),
            ],
        ]);
    }

    /**
     * Send a message to a user.
     */
    public function send(Request $request): JsonResponse
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'message' => 'nullable|string|max:5000',
            'reply_to_id' => 'nullable|exists:chat_messages,id',
            'attachment' => 'nullable|file|max:10240|mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx,xls,xlsx,zip,rar,mp3,wav,m4a,ogg,webm,aac',
        ]);

        $currentUser = $request->user();

        if ((int) $request->receiver_id === $currentUser->id) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot send a message to yourself',
            ], 422);
        }

        // Verify receiver is in the same company
        $receiver = User::where('id', $request->receiver_id)
            ->where('company_id', $currentUser->company_id)
            ->first();

        if (! $receiver) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        $messageData = [
            'user_id' => $currentUser->id,
            'receiver_id' => $receiver->id,
            'message' => $request->input('message', ''),
            'reply_to_id' => $request->reply_to_id,
        ];

        // Handle attachment
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $path = $file->store('chat_attachments', 'private');

            $messageData['attachment_path'] = $path;
            $messageData['attachment_type'] = $file->getClientOriginalExtension();
            $messageData['attachment_name'] = $file->getClientOriginalName();
            $messageData['attachment_size'] = $file->getSize();
        }

        $chatMessage = ChatMessage::create($messageData);
        $chatMessage->load(['user:id,name,avatar', 'replyTo.user:id,name,avatar']);

        // Create notification
        $notificationMessage = $chatMessage->attachment_path
            ? $currentUser->name . ': [Attachment]'
            : $currentUser->name . ': ' . Str::limit($chatMessage->message, 50);

        \App\Helpers\NotificationHelper::create(
            $receiver->id,
            'New Message',
            $notificationMessage,
            'info',
            'fa-solid fa-message',
            route('dashboard.chat')
        );

        // Broadcast
        try {
            broadcast(new MessageSent($chatMessage, 'message.sent', $receiver->id))->toOthers();
        } catch (\Throwable $e) {
            // Silently fail if broadcasting is unavailable
        }

        return response()->json([
            'success' => true,
            'data' => new ChatMessageResource($chatMessage),
        ], 201);
    }

    /**
     * Mark a message as read.
     */
    public function markAsRead(Request $request, int $messageId): JsonResponse
    {
        $message = ChatMessage::findOrFail($messageId);

        if ($message->receiver_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        $message->update([
            'is_read' => true,
            'read_at' => now(),
        ]);

        return response()->json([
            'success' => true,
        ]);
    }

    /**
     * Get total unread messages count.
     */
    public function unreadCount(Request $request): JsonResponse
    {
        $count = ChatMessage::where('receiver_id', $request->user()->id)
            ->where('is_read', false)
            ->whereNull('deleted_by_receiver_at')
            ->whereNull('deleted_for_everyone_at')
            ->count();

        return response()->json([
            'success' => true,
            'data' => [
                'unread_count' => $count,
            ],
        ]);
    }
}
