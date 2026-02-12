<?php

namespace App\Http\Controllers;

use App\Events\MessageSent;
use App\Models\ChatMessage;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ChatController extends Controller
{
    /**
     * Display chat page
     */
    public function index()
    {
        $users = User::where('id', '!=', Auth::id())
            ->select('id', 'name', 'email', 'avatar')
            ->orderBy('name')
            ->get();

        return view('chat.index', compact('users'));
    }

    /**
     * Get all users for chat
     */
    public function getUsers(): JsonResponse
    {
        $currentUserId = Auth::id();

        $users = User::where('id', '!=', $currentUserId)
            ->select('id', 'name', 'email', 'avatar')
            ->get()
            ->map(function ($user) use ($currentUserId) {
                // Get last message between current user and this user
                $lastMessage = ChatMessage::where(function ($q) use ($currentUserId, $user) {
                    $q->where('user_id', $currentUserId)->where('receiver_id', $user->id);
                })->orWhere(function ($q) use ($currentUserId, $user) {
                    $q->where('user_id', $user->id)->where('receiver_id', $currentUserId);
                })
                ->latest()
                ->first();

                // Count unread messages from this user
                $unreadCount = ChatMessage::where('user_id', $user->id)
                    ->where('receiver_id', $currentUserId)
                    ->where('is_read', false)
                    ->count();

                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'avatar' => $user->avatar_url ?? null,
                    'last_message' => $lastMessage ? [
                        'message' => $lastMessage->message,
                        'created_at' => $lastMessage->created_at->diffForHumans(),
                    ] : null,
                    'unread_count' => $unreadCount,
                ];
            });

        return response()->json([
            'success' => true,
            'users' => $users,
        ]);
    }

    /**
     * Get messages with a specific user
     */
    public function getMessages(User $user): JsonResponse
    {
        $currentUserId = Auth::id();

        $messages = ChatMessage::where(function ($q) use ($currentUserId, $user) {
            $q->where('user_id', $currentUserId)->where('receiver_id', $user->id);
        })->orWhere(function ($q) use ($currentUserId, $user) {
            $q->where('user_id', $user->id)->where('receiver_id', $currentUserId);
        })
        ->with('user:id,name,avatar')
        ->orderBy('created_at', 'asc')
        ->get()
        ->map(function ($message) use ($currentUserId) {
            return [
                'id' => $message->id,
                'user_id' => $message->user_id,
                'receiver_id' => $message->receiver_id,
                'message' => $message->message,
                'is_mine' => $message->user_id === $currentUserId,
                'is_read' => $message->is_read,
                'user' => [
                    'id' => $message->user->id,
                    'name' => $message->user->name,
                    'avatar' => $message->user->avatar_url ?? null,
                ],
                'created_at' => $message->created_at->format('Y-m-d H:i:s'),
                'time' => $message->created_at->format('H:i'),
            ];
        });

        // Mark messages as read
        ChatMessage::where('user_id', $user->id)
            ->where('receiver_id', $currentUserId)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        return response()->json([
            'success' => true,
            'messages' => $messages,
        ]);
    }

    /**
     * Send a message
     */
    public function sendMessage(Request $request): JsonResponse
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'message' => 'required|string|max:5000',
        ]);

        $message = ChatMessage::create([
            'user_id' => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'message' => $request->message,
        ]);

        $message->load('user:id,name,avatar');

        // Create notification for receiver
        \App\Helpers\NotificationHelper::create(
            $request->receiver_id,
            __('dashboard.new_message'),
            Auth::user()->name . ': ' . \Illuminate\Support\Str::limit($request->message, 50),
            'info',
            'fa-solid fa-message',
            route('dashboard.chat')
        );

        // Log for debugging
        \Log::info('Message created', [
            'message_id' => $message->id,
            'from' => Auth::id(),
            'to' => $request->receiver_id,
        ]);

        // Broadcast the message
        try {
            broadcast(new MessageSent($message))->toOthers();
            \Log::info('Message broadcasted successfully', ['message_id' => $message->id]);
        } catch (\Exception $e) {
            \Log::error('Broadcasting failed', [
                'message_id' => $message->id,
                'error' => $e->getMessage()
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => [
                'id' => $message->id,
                'user_id' => $message->user_id,
                'receiver_id' => $message->receiver_id,
                'message' => $message->message,
                'is_mine' => true,
                'is_read' => false,
                'user' => [
                    'id' => $message->user->id,
                    'name' => $message->user->name,
                    'avatar' => $message->user->avatar_url ?? null,
                ],
                'created_at' => $message->created_at->format('Y-m-d H:i:s'),
                'time' => $message->created_at->format('H:i'),
            ],
        ]);
    }

    /**
     * Mark message as read
     */
    public function markAsRead(ChatMessage $message): JsonResponse
    {
        if ($message->receiver_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        $message->markAsRead();

        return response()->json([
            'success' => true,
        ]);
    }

    /**
     * Get unread messages count
     */
    public function getUnreadCount(): JsonResponse
    {
        $count = ChatMessage::where('receiver_id', Auth::id())
            ->where('is_read', false)
            ->count();

        return response()->json([
            'success' => true,
            'count' => $count,
        ]);
    }
}
