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
                    <div class="flex-1">
                        <textarea id="message-input"
                                  rows="1"
                                  placeholder="{{ __('messages.type_message') }}"
                                  class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-teal-500 resize-none"
                                  style="max-height: 120px;"></textarea>
                    </div>
                    <button type="submit"
                            id="send-btn"
                            class="px-6 py-3 bg-teal-500 text-white rounded-xl hover:bg-teal-600 transition font-semibold shrink-0">
                        <i class="fa-solid fa-paper-plane {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                        {{ __('messages.send') }}
                    </button>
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
        send: '{{ __('messages.send') }}'
    };
</script>

{{-- Load Echo Setup --}}
<script src="{{ asset('js/echo-reverb.js') }}"></script>

{{-- Load Chat JS --}}
<script src="{{ asset('js/chat.js') }}"></script>
@endpush
