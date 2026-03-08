@extends('layouts.dashboard')

@section('title', __('navbar.chat'))
@section('page_title', __('navbar.chat'))

@push('styles')
<style>
    /* Fixed height chat container */
    .chat-container {
        height: calc(100vh - 200px);
        max-height: 800px;
        min-height: 500px;
    }
    
    #messages-container {
        height: 100%;
        overflow-y: auto;
        scroll-behavior: smooth;
    }
    
    #users-list {
        height: calc(100vh - 280px);
        max-height: 720px;
        min-height: 400px;
        overflow-y: auto;
    }
    
    .online-indicator {
        animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.5; }
    }
    
    /* Custom scrollbar */
    #messages-container::-webkit-scrollbar,
    #users-list::-webkit-scrollbar {
        width: 6px;
    }
    
    #messages-container::-webkit-scrollbar-track,
    #users-list::-webkit-scrollbar-track {
        background: transparent;
    }
    
    #messages-container::-webkit-scrollbar-thumb,
    #users-list::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 10px;
    }
    
    #messages-container::-webkit-scrollbar-thumb:hover,
    #users-list::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }
    
    /* Send button animation */
    #send-btn:not(:disabled):hover {
        transform: translateY(-50%) scale(1.1);
    }
    
    #send-btn:not(:disabled):active {
        transform: translateY(-50%) scale(0.95);
    }
    
    /* Textarea focus effect */
    #message-input:focus {
        box-shadow: 0 0 0 3px rgba(0, 131, 143, 0.1);
        border-color: #00838f;
    }
    
    /* Send button pulse animation when enabled */
    #send-btn:not(:disabled) {
        animation: pulse-glow 2s infinite;
    }
    
    @keyframes pulse-glow {
        0%, 100% {
            box-shadow: 0 4px 6px rgba(0, 131, 143, 0.3);
        }
        50% {
            box-shadow: 0 4px 12px rgba(0, 131, 143, 0.5);
        }
    }
</style>
@endpush

@section('content')
<div class="flex gap-6 {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : 'flex-row' }}" style="height: calc(100vh - 180px);">
    {{-- Users List Sidebar --}}
    <div class="w-80 shrink-0 flex flex-col">
        <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden flex flex-col h-full">
            {{-- Search --}}
            <div class="p-4 border-b border-gray-100 shrink-0">
                <div class="relative">
                    <input type="text" 
                           id="search-users"
                           placeholder="{{ __('messages.search_users') }}"
                           class="w-full px-4 py-2 {{ app()->getLocale() == 'ar' ? 'pr-10' : 'pl-10' }} border border-gray-300 rounded-xl focus:outline-none focus:border-teal-500">
                    <i class="fa-solid fa-search absolute top-1/2 -translate-y-1/2 {{ app()->getLocale() == 'ar' ? 'right-3' : 'left-3' }} text-gray-400"></i>
                </div>
            </div>

            {{-- Users List --}}
            <div id="users-list" class="flex-1 overflow-y-auto">
                {{-- Users will be loaded here via JavaScript --}}
                <div class="text-center py-8">
                    <i class="fa-solid fa-spinner fa-spin text-3xl text-gray-300"></i>
                    <p class="text-gray-400 mt-2">{{ __('messages.loading') }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Chat Area --}}
    <div class="flex-1 flex flex-col">
        {{-- Empty State --}}
        <div id="empty-state" class="bg-white rounded-2xl border border-gray-100 p-12 text-center h-full flex items-center justify-center">
            <div class="max-w-md mx-auto">
                <i class="fa-solid fa-comments text-6xl text-gray-200 mb-4"></i>
                <h3 class="text-xl font-bold text-gray-800 mb-2">{{ __('messages.select_user_to_chat') }}</h3>
                <p class="text-gray-500">{{ __('messages.select_user_hint') }}</p>
            </div>
        </div>

        {{-- Chat Area (Hidden by default) --}}
        <div id="chat-area" class="hidden bg-white rounded-2xl border border-gray-100 overflow-hidden flex flex-col h-full">
            {{-- Chat Header --}}
            <div id="chat-header" class="p-4 border-b border-gray-100 bg-gradient-to-r from-teal-50 to-purple-50 shrink-0">
                {{-- User info will be loaded here --}}
            </div>

            {{-- Messages Container --}}
            <div id="messages-container" class="flex-1 overflow-y-auto p-4 bg-gray-50">
                {{-- Messages will be loaded here --}}
            </div>

            {{-- Message Input --}}
            <div class="p-4 border-t border-gray-100 bg-white shrink-0">
                <form id="message-form" class="flex items-end gap-3">
                    @csrf
                    
                    {{-- File Attachment Button --}}
                    <div class="relative">
                        <input type="file" 
                               id="file-input" 
                               accept="image/*,.pdf,.doc,.docx,.xls,.xlsx,.zip,.rar,audio/*,.mp3,.wav,.ogg,.webm,.m4a,.aac"
                               onchange="handleFileSelect(this.files)"
                               class="hidden">
                        <button type="button"
                                onclick="document.getElementById('file-input').click()"
                                class="w-11 h-11 flex items-center justify-center bg-gray-100 text-gray-600 rounded-xl hover:bg-gray-200 transition shrink-0"
                                title="{{ __('messages.attach_file') }}">
                            <i class="fa-solid fa-paperclip text-lg"></i>
                        </button>
                    </div>

                    {{-- Voice Record Button --}}
                    <div class="relative">
                        <button type="button"
                                id="record-btn"
                                class="w-11 h-11 flex items-center justify-center bg-gray-100 text-gray-600 rounded-xl hover:bg-gray-200 transition shrink-0"
                                title="Record voice note">
                            <i id="record-icon" class="fa-solid fa-microphone text-lg"></i>
                        </button>
                    </div>
                    
                    {{-- Message Input Area with Send Button Inside --}}
                    <div class="flex-1 relative">
                        {{-- Selected Files Preview --}}
                        <div id="files-preview" class="hidden mb-2 flex flex-wrap gap-2"></div>
                        <div id="recording-status" class="hidden mb-2 text-xs text-red-600 font-semibold">
                            <i class="fa-solid fa-circle animate-pulse mr-1"></i>
                            Recording...
                        </div>
                        
                        <div class="relative">
                            <textarea id="message-input"
                                      rows="1"
                                      placeholder="{{ __('messages.type_message') }}"
                                      class="w-full px-4 py-3 {{ app()->getLocale() == 'ar' ? 'pl-14' : 'pr-14' }} border border-gray-300 rounded-xl focus:outline-none focus:border-[#00838f] resize-none"
                                      style="max-height: 120px;"></textarea>
                            
                            {{-- Send Button Inside Input --}}
                            <button type="submit"
                                    id="send-btn"
                                    class="absolute {{ app()->getLocale() == 'ar' ? 'left-2' : 'right-2' }} top-1/2 -translate-y-1/2 w-10 h-10 flex items-center justify-center bg-[#00838f] text-white rounded-full hover:bg-[#006064] transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed shadow-md hover:shadow-lg"
                                    title="{{ __('messages.send') }}">
                                <i class="fa-solid fa-paper-plane text-base"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
{{-- Load Pusher JS --}}
<script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>

{{-- Load Laravel Echo --}}
<script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.16.1/dist/echo.iife.js"></script>

{{-- Echo Configuration --}}
<script>
    window.echoConfig = {
        key: '{{ config('broadcasting.connections.reverb.key') }}',
        host: '{{ config('broadcasting.connections.reverb.options.host') }}',
        port: {{ config('broadcasting.connections.reverb.options.port') }},
        scheme: '{{ config('broadcasting.connections.reverb.options.scheme') }}',
        csrfToken: '{{ csrf_token() }}'
    };
    
    window.currentUserId = {{ Auth::id() }};
    window.csrfToken = '{{ csrf_token() }}';
    window.ECHO_DEBUG = false;
    window.CHAT_DEBUG = false;
    
    window.routes = {
        chatUsers: '{{ route('dashboard.chat.users') }}',
        chatMessages: '{{ route('dashboard.chat.messages', ':user') }}',
        chatSend: '{{ route('dashboard.chat.send') }}',
        chatMarkRead: '{{ route('dashboard.chat.mark-read', ':message') }}',
        chatUnreadCount: '{{ route('dashboard.chat.unread-count') }}'
    };
    
    window.translations = {
        no_users: '{{ __('messages.no_users') }}',
        no_messages: '{{ __('messages.no_messages') }}',
        start_conversation: '{{ __('messages.start_conversation') }}',
        loading: '{{ __('messages.loading') }}',
        search_users: '{{ __('messages.search_users') }}',
        type_message: '{{ __('messages.type_message') }}',
        send: '{{ __('messages.send') }}',
        recording_not_supported: 'Voice recording is not supported in this browser',
        recording_permission_denied: 'Microphone access was denied',
        recording_started: 'Recording started',
        recording_saved: 'Voice note added'
    };
</script>

{{-- Load Echo Setup --}}
<script src="{{ asset('js/echo-reverb.js') }}?v={{ @filemtime(public_path('js/echo-reverb.js')) ?: time() }}"></script>

{{-- Load Chat JS --}}
<script src="{{ asset('js/chat.js') }}?v={{ @filemtime(public_path('js/chat.js')) ?: time() }}"></script>
@endpush
