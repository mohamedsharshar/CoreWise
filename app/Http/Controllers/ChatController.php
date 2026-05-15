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
    public function index()
    {
        $currentUser = Auth::user();

        $users = $this->chatableUsersQuery($currentUser)
            ->select('id', 'name', 'email', 'avatar')
            ->orderBy('name')
            ->get();

        return view('chat.index', compact('users'));
    }

    public function getUsers(): JsonResponse
    {
        $currentUser = Auth::user();
        $currentUserId = $currentUser->id;

        $users = $this->chatableUsersQuery($currentUser)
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

    public function getMessages(User $user): JsonResponse
    {
        if (! $this->canChatWith($user)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        $currentUserId = Auth::id();

        $messages = ChatMessage::forConversation($currentUserId, $user->id)
            ->visibleTo($currentUserId)
            ->with(['user:id,name,avatar', 'replyTo.user:id,name,avatar'])
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(fn (ChatMessage $message) => $message->toChatPayloadFor($currentUserId));

        ChatMessage::where('user_id', $user->id)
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
            'messages' => $messages,
        ]);
    }

    public function sendMessage(Request $request, FileSecurityService $securityService): JsonResponse
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'message' => 'nullable|string|max:5000',
            'reply_to_id' => 'nullable|exists:chat_messages,id',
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

        if (! $receiver) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        $messageText = trim((string) $request->input('message', ''));

        if ($messageText === '' && ! $request->hasFile('attachment')) {
            return response()->json([
                'success' => false,
                'message' => 'Message or attachment is required',
            ], 422);
        }

        $replyMessage = $this->resolveReplyMessage(
            $request->integer('reply_to_id'),
            Auth::id(),
            (int) $receiver->id
        );

        if ($request->filled('reply_to_id') && ! $replyMessage) {
            return response()->json([
                'success' => false,
                'message' => 'Reply target is invalid',
            ], 422);
        }

        $attachmentPath = null;
        $attachmentType = null;
        $attachmentName = null;
        $attachmentSize = null;

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $validation = $securityService->validateFile($file, 'chat_attachment');

            if (! $validation['valid']) {
                return response()->json([
                    'success' => false,
                    'message' => $validation['error'],
                ], 422);
            }

            if (str_starts_with((string) $file->getMimeType(), 'image/')) {
                $imageValidation = $securityService->validateImage($file);

                if (! $imageValidation['valid']) {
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

            if ($this->isVoiceNoteUpload($attachmentName, $attachmentType)) {
                $attachmentType = 'audio/webm';
            }

            $storeResult = $securityService->secureStore($file, 'chat_attachments', 'private');

            if (! $storeResult['success']) {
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
            'reply_to_id' => $replyMessage?->id,
            'message' => $messageText,
            'attachment_path' => $attachmentPath,
            'attachment_type' => $attachmentType,
            'attachment_name' => $attachmentName,
            'attachment_size' => $attachmentSize,
        ]);

        $message->load(['user:id,name,avatar', 'replyTo.user:id,name,avatar']);

        $this->createChatNotification((int) $request->receiver_id, $message);
        $this->broadcastToReceiver($message);

        return response()->json([
            'success' => true,
            'message' => $message->toChatPayloadFor(Auth::id()),
        ]);
    }

    public function markAsRead(ChatMessage $message): JsonResponse
    {
        if ($message->receiver_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        if (! $this->canAccessMessage($message)) {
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

    public function getUnreadCount(): JsonResponse
    {
        $count = ChatMessage::where('receiver_id', Auth::id())
            ->whereHas('user', function ($query) {
                $query->where('company_id', Auth::user()->company_id);
            })
            ->where('is_read', false)
            ->whereNull('deleted_by_receiver_at')
            ->whereNull('deleted_for_everyone_at')
            ->count();

        return response()->json([
            'success' => true,
            'count' => $count,
        ]);
    }

    public function forwardMessage(Request $request, ChatMessage $message): JsonResponse
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
        ]);

        if (! $this->canAccessMessage($message)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        if ($message->isDeletedFor(Auth::id())) {
            return response()->json([
                'success' => false,
                'message' => 'Message is no longer available',
            ], 422);
        }

        if ((int) $request->receiver_id === (int) Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot send a message to yourself',
            ], 422);
        }

        $receiver = $this->chatableUsersQuery(Auth::user())
            ->whereKey($request->receiver_id)
            ->first();

        if (! $receiver) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        $attachment = $this->duplicateAttachment($message);

        if ($message->attachment_path && ! $attachment['attachment_path']) {
            return response()->json([
                'success' => false,
                'message' => 'Attachment is no longer available',
            ], 422);
        }

        $forwarded = ChatMessage::create([
            'user_id' => Auth::id(),
            'receiver_id' => $receiver->id,
            'forwarded_from_message_id' => $message->id,
            'message' => (string) $message->message,
            'attachment_path' => $attachment['attachment_path'],
            'attachment_type' => $attachment['attachment_type'],
            'attachment_name' => $attachment['attachment_name'],
            'attachment_size' => $attachment['attachment_size'],
        ]);

        $forwarded->load(['user:id,name,avatar', 'replyTo.user:id,name,avatar']);

        $this->createChatNotification((int) $receiver->id, $forwarded);
        $this->broadcastToReceiver($forwarded);

        return response()->json([
            'success' => true,
            'message' => $forwarded->toChatPayloadFor(Auth::id()),
        ]);
    }

    public function deleteForMe(ChatMessage $message): JsonResponse
    {
        if (! $this->canAccessMessage($message)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        $message->deleteForUser(Auth::id());

        return response()->json([
            'success' => true,
            'message_id' => $message->id,
        ]);
    }

    public function deleteForEveryone(ChatMessage $message): JsonResponse
    {
        if (! $this->canAccessMessage($message)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        if (! $message->canDeleteForEveryone(Auth::id())) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        $message->deleteForEveryone(Auth::id());
        $message->refresh()->load(['user:id,name,avatar', 'replyTo.user:id,name,avatar']);

        $this->broadcastToReceiver($message, 'message.updated');

        return response()->json([
            'success' => true,
            'message' => $message->toChatPayloadFor(Auth::id()),
        ]);
    }

    public function showAttachment(ChatMessage $message): StreamedResponse
    {
        if (! $this->canAccessMessage($message)) {
            abort(403);
        }

        if (! $message->attachment_path || $message->isDeletedFor(Auth::id())) {
            abort(404);
        }

        $disk = $this->resolveAttachmentDisk($message);

        if (! $disk) {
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
        if ($message->isDeletedForEveryone()) {
            return __('messages.deleted_message');
        }

        if (! empty($message->message)) {
            return $message->message;
        }

        if ($message->isAudio()) {
            return __('messages.voice_note');
        }

        if (! empty($message->attachment_name)) {
            return __('messages.attachment').' '.$message->attachment_name;
        }

        return '';
    }

    private function isVoiceNoteUpload(?string $attachmentName, ?string $attachmentType): bool
    {
        if (! $attachmentName) {
            return false;
        }

        $normalizedName = strtolower($attachmentName);
        $isVoiceNoteName = str_starts_with($normalizedName, 'voice-note-') && str_ends_with($normalizedName, '.webm');

        if (! $isVoiceNoteName) {
            return false;
        }

        return $attachmentType === null || $attachmentType === '' || $attachmentType === 'video/webm' || str_starts_with($attachmentType, 'audio/');
    }

    private function resolveReplyMessage(?int $replyToId, int $currentUserId, int $chatPartnerId): ?ChatMessage
    {
        if (! $replyToId) {
            return null;
        }

        $replyMessage = ChatMessage::with(['user:id,name,avatar', 'replyTo.user:id,name,avatar'])
            ->find($replyToId);

        if (! $replyMessage || ! $this->canAccessMessage($replyMessage)) {
            return null;
        }

        $inConversation = ChatMessage::forConversation($currentUserId, $chatPartnerId)
            ->whereKey($replyMessage->id)
            ->exists();

        if (! $inConversation || $replyMessage->isDeletedFor($currentUserId)) {
            return null;
        }

        return $replyMessage;
    }

    private function chatableUsersQuery(User $user)
    {
        return User::query()
            ->whereKeyNot($user->id)
            ->where('company_id', $user->company_id);
    }

    private function createChatNotification(int $receiverId, ChatMessage $message): void
    {
        $attachmentPreview = $message->isAudio() ? '[Voice note]' : '[Attachment]';
        $notificationMessage = $message->attachment_path
            ? Auth::user()->name.': '.($message->message !== ''
                ? Str::limit($message->message, 30).' '.$attachmentPreview
                : $attachmentPreview.' '.$message->attachment_name)
            : Auth::user()->name.': '.Str::limit($message->message, 50);

        \App\Helpers\NotificationHelper::create(
            $receiverId,
            __('dashboard.new_message'),
            $notificationMessage,
            'info',
            'fa-solid fa-message',
            route('dashboard.chat')
        );
    }

    private function broadcastToReceiver(ChatMessage $message, string $eventName = 'message.sent'): void
    {
        try {
            broadcast(new MessageSent($message, $eventName, (int) $message->receiver_id))->toOthers();
        } catch (\Throwable $exception) {
        }
    }

    private function duplicateAttachment(ChatMessage $message): array
    {
        if (! $message->attachment_path) {
            return [
                'attachment_path' => null,
                'attachment_type' => null,
                'attachment_name' => null,
                'attachment_size' => null,
            ];
        }

        $disk = $this->resolveAttachmentDisk($message);

        if (! $disk) {
            return [
                'attachment_path' => null,
                'attachment_type' => null,
                'attachment_name' => null,
                'attachment_size' => null,
            ];
        }

        $directory = trim(str_replace('\\', '/', dirname($message->attachment_path)), './');
        $directory = $directory !== '' ? $directory : 'chat_attachments';
        $extension = pathinfo((string) $message->attachment_name, PATHINFO_EXTENSION);
        $targetPath = $directory.'/'.(string) Str::uuid().($extension !== '' ? '.'.$extension : '');

        if (! Storage::disk($disk)->copy($message->attachment_path, $targetPath)) {
            return [
                'attachment_path' => null,
                'attachment_type' => null,
                'attachment_name' => null,
                'attachment_size' => null,
            ];
        }

        return [
            'attachment_path' => $targetPath,
            'attachment_type' => $message->attachment_type,
            'attachment_name' => $message->attachment_name,
            'attachment_size' => $message->attachment_size,
        ];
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

        if (! in_array($currentUser->id, [$message->user_id, $message->receiver_id], true)) {
            return false;
        }

        // Force reloading the minimal columns needed for authorization checks.
        // Some call sites preload `user` without `company_id`, and `loadMissing()`
        // would keep the partial relation, causing false authorization failures.
        $message->load(['user:id,company_id', 'receiver:id,company_id']);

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
        return ! $message->isImage() && ! $message->isAudio();
    }
}
