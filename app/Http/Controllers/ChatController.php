<?php

namespace App\Http\Controllers;

use App\Events\MessageSent;
use App\Models\ChatMessage;
use App\Models\User;
use App\Services\FileSecurityService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ChatController extends Controller
{
    /**
     * Display chat page
     */
    public function index()
    {
        $currentUser = Auth::user();

        $users = $this->chatableUsersQuery($currentUser)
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
        $currentUser = Auth::user();
        $currentUserId = $currentUser->id;

        $users = $this->chatableUsersQuery($currentUser)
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
                        'message' => $this->buildMessagePreview($lastMessage),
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
        if (!$this->canChatWith($user)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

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
                'attachment_url' => $message->attachment_url,
                'attachment_name' => $message->attachment_name,
                'attachment_type' => $message->attachment_type,
                'attachment_size' => $message->formatted_size,
                'is_image' => $message->isImage(),
                'is_audio' => $message->isAudio(),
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
    public function sendMessage(Request $request, FileSecurityService $securityService): JsonResponse
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'message' => 'nullable|string|max:5000',
            'attachment' => 'nullable|file|max:10240|mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx,xls,xlsx,zip,rar,mp3,wav,m4a,ogg,webm,aac,json,ipynb,py,txt,md,csv,yml,yaml,xml,log,js,ts,jsx,tsx,java,c,cpp,h,hpp,cs,go,rs,rb,kt,swift,dart,sql',
        ]);

        if ((int) $request->receiver_id === (int) Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot send a message to yourself',
            ], 422);
        }

        $receiver = $this->chatableUsersQuery(Auth::user())
            ->whereKey($request->receiver_id)
            ->first();

        if (!$receiver) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        $messageText = trim((string) $request->input('message', ''));

        // Validate that either message or attachment is provided
        if ($messageText === '' && !$request->hasFile('attachment')) {
            return response()->json([
                'success' => false,
                'message' => 'Message or attachment is required',
            ], 422);
        }

        $attachmentPath = null;
        $attachmentType = null;
        $attachmentName = null;
        $attachmentSize = null;

        // Handle file upload
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $validation = $securityService->validateFile($file, 'chat_attachment');

            if (!$validation['valid']) {
                return response()->json([
                    'success' => false,
                    'message' => $validation['error'],
                ], 422);
            }

            if (str_starts_with((string) $file->getMimeType(), 'image/')) {
                $imageValidation = $securityService->validateImage($file);

                if (!$imageValidation['valid']) {
                    return response()->json([
                        'success' => false,
                        'message' => $imageValidation['error'],
                    ], 422);
                }
            }

            $metadata = $securityService->getFileMetadata($file);
            $attachmentName = $securityService->sanitizeFilename($metadata['original_name']);
            $attachmentType = $metadata['mime_type'];
            $attachmentSize = $metadata['size'];

            // Some browsers send voice notes as video/webm even for audio-only recordings.
            if ($this->isVoiceNoteUpload($attachmentName, $attachmentType)) {
                $attachmentType = 'audio/webm';
            }

            $storeResult = $securityService->secureStore($file, 'chat_attachments', 'private');

            if (!$storeResult['success']) {
                return response()->json([
                    'success' => false,
                    'message' => $storeResult['error'],
                ], 500);
            }

            $attachmentPath = $storeResult['path'];
        }

        $message = ChatMessage::create([
            'user_id' => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'message' => $messageText,
            'attachment_path' => $attachmentPath,
            'attachment_type' => $attachmentType,
            'attachment_name' => $attachmentName,
            'attachment_size' => $attachmentSize,
        ]);

        $message->load('user:id,name,avatar');

        // Create notification for receiver
        $isAudioAttachment = $message->isAudio();
        $attachmentPreview = $isAudioAttachment ? '[Voice note]' : '[Attachment]';

        $notificationMessage = $attachmentPath
            ? Auth::user()->name . ': ' . ($messageText !== ''
                ? Str::limit($messageText, 30) . ' ' . $attachmentPreview
                : $attachmentPreview . ' ' . $attachmentName)
            : Auth::user()->name . ': ' . Str::limit($messageText, 50);

        \App\Helpers\NotificationHelper::create(
            $request->receiver_id,
            __('dashboard.new_message'),
            $notificationMessage,
            'info',
            'fa-solid fa-message',
            route('dashboard.chat')
        );

        // Log for debugging
        \Log::info('Message created', [
            'message_id' => $message->id,
            'from' => Auth::id(),
            'to' => $request->receiver_id,
            'has_attachment' => $attachmentPath !== null,
        ]);

        // Broadcast the message
        try {
            broadcast(new MessageSent($message))->toOthers();
            \Log::info('Message broadcasted successfully', ['message_id' => $message->id]);
        } catch (\Exception $e) {
            \Log::error('Broadcasting failed', [
                'message_id' => $message->id,
                'error' => $e->getMessage(),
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
                'attachment_url' => $message->attachment_url,
                'attachment_name' => $message->attachment_name,
                'attachment_type' => $message->attachment_type,
                'attachment_size' => $message->formatted_size,
                'is_image' => $message->isImage(),
                'is_audio' => $message->isAudio(),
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

        if (!$this->canAccessMessage($message)) {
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
            ->whereHas('user', function ($query) {
                $query->where('company_id', Auth::user()->company_id);
            })
            ->where('is_read', false)
            ->count();

        return response()->json([
            'success' => true,
            'count' => $count,
        ]);
    }

    public function showAttachment(ChatMessage $message): StreamedResponse
    {
        if (!$this->canAccessMessage($message)) {
            abort(403);
        }

        if (!$message->attachment_path) {
            abort(404);
        }

        $disk = $this->resolveAttachmentDisk($message);

        if (!$disk) {
            abort(404);
        }

        $headers = array_filter([
            'Content-Type' => $message->attachment_type,
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, max-age=300',
        ]);

        if ($this->shouldForceAttachmentDownload($message)) {
            return Storage::disk($disk)->download(
                $message->attachment_path,
                $message->attachment_name,
                $headers
            );
        }

        return Storage::disk($disk)->response($message->attachment_path, $message->attachment_name, $headers);
    }

    private function buildMessagePreview(ChatMessage $message): string
    {
        if (!empty($message->message)) {
            return $message->message;
        }

        if ($message->isAudio()) {
            return '[Voice note]';
        }

        if (!empty($message->attachment_name)) {
            return '[Attachment] ' . $message->attachment_name;
        }

        return '';
    }

    private function isVoiceNoteUpload(?string $attachmentName, ?string $attachmentType): bool
    {
        if (!$attachmentName) {
            return false;
        }

        $normalizedName = strtolower($attachmentName);
        $isVoiceNoteName = str_starts_with($normalizedName, 'voice-note-') && str_ends_with($normalizedName, '.webm');

        if (!$isVoiceNoteName) {
            return false;
        }

        return $attachmentType === null || $attachmentType === '' || $attachmentType === 'video/webm' || str_starts_with($attachmentType, 'audio/');
    }

    private function chatableUsersQuery(User $user)
    {
        return User::query()
            ->whereKeyNot($user->id)
            ->where('company_id', $user->company_id);
    }

    private function canChatWith(User $user): bool
    {
        return $this->chatableUsersQuery(Auth::user())
            ->whereKey($user->id)
            ->exists();
    }

    private function canAccessMessage(ChatMessage $message): bool
    {
        $currentUser = Auth::user();

        if (!in_array($currentUser->id, [$message->user_id, $message->receiver_id], true)) {
            return false;
        }

        $message->loadMissing(['user:id,company_id', 'receiver:id,company_id']);

        return $message->user !== null
            && $message->receiver !== null
            && $message->user->company_id === $currentUser->company_id
            && $message->receiver->company_id === $currentUser->company_id;
    }

    private function resolveAttachmentDisk(ChatMessage $message): ?string
    {
        foreach (['private', 'local', 'public'] as $disk) {
            if (Storage::disk($disk)->exists($message->attachment_path)) {
                return $disk;
            }
        }

        return null;
    }

    private function shouldForceAttachmentDownload(ChatMessage $message): bool
    {
        return !$message->isImage() && !$message->isAudio();
    }
}
