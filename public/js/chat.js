// Real-time Chat Application
let currentChatUser = null;
let chatUsers = [];
let messages = [];
let selectedFiles = [];
let mediaRecorder = null;
let recordingChunks = [];
let recordingStream = null;
let isRecording = false;
let echoListenersBound = false;
let mobileChatView = 'list';
let currentReplyMessage = null;
let contextMenuMessageId = null;
let contextMenuLongPressTimer = null;
let contextMenuPoint = null;
let forwardingMessageId = null;
let confirmModalResolver = null;
const CHAT_DEBUG = window.CHAT_DEBUG === true;

function debugLog(...args) {
    if (CHAT_DEBUG) {
        console.debug(...args);
    }
}

function isMobileChatViewport() {
    return window.matchMedia('(max-width: 768px)').matches;
}

function syncMobileChatLayout() {
    const workspace = document.getElementById('chat-workspace');
    if (!workspace) return;

    if (!isMobileChatViewport()) {
        workspace.classList.remove('mobile-chat-active');
        return;
    }

    workspace.classList.toggle('mobile-chat-active', mobileChatView === 'chat' && !!currentChatUser);
}

function showMobileUsersPanel() {
    mobileChatView = 'list';
    syncMobileChatLayout();
}

function showMobileChatPanel() {
    mobileChatView = 'chat';
    syncMobileChatLayout();
}

// Initialize chat when page loads
document.addEventListener('DOMContentLoaded', function() {
    loadUsers();
    setupEchoListeners();
    setupEventListeners();
    syncMobileChatLayout();
    window.addEventListener('resize', syncMobileChatLayout);
    
    // Load unread count periodically
    setInterval(loadUnreadCount, 30000); // Every 30 seconds
});

// Setup Echo listeners for real-time updates
function hasRealtimeEcho() {
    return !!(
        window.Echo &&
        typeof window.Echo.join === 'function' &&
        typeof window.Echo.private === 'function' &&
        window.Echo.connector &&
        window.Echo.connector.pusher
    );
}

function setupEchoListeners() {
    if (echoListenersBound) {
        return;
    }

    if (!hasRealtimeEcho()) {
        debugLog('Echo is not connected yet, retrying...');
        setTimeout(setupEchoListeners, 1000);
        return;
    }

    echoListenersBound = true;
    debugLog('Setting up Echo listeners...');

    // Join presence channel
    const chatChannel = window.Echo.join('chat')
        .here((users) => {
            debugLog('Users currently in chat:', users);
            updateOnlineStatus(users);
        })
        .joining((user) => {
            debugLog('User joined:', user.name);
            updateUserOnlineStatus(user.id, true);
        })
        .leaving((user) => {
            debugLog('User left:', user.name);
            updateUserOnlineStatus(user.id, false);
        })
        .error((error) => {
            console.error('Error joining chat channel:', error);
        });

    debugLog('Chat channel:', chatChannel);

    // Listen for new messages on private channel
    const userId = window.currentUserId;
    debugLog('Subscribing to private channel for user:', userId);
    
    const privateChannel = window.Echo.private(`chat.${userId}`)
        .listen('.message.sent', (e) => {
            debugLog('New message received via Echo:', e);
            handleNewMessage(e);
        })
        .listen('.message.updated', (e) => {
            debugLog('Message updated via Echo:', e);
            handleUpdatedMessage(e);
        })
        .listenForWhisper('typing', (e) => {
            debugLog('User is typing:', e);
        })
        .error((error) => {
            console.error('Error on private channel:', error);
        });

    debugLog('Private channel:', privateChannel);
    
    // Also listen without the dot prefix (fallback)
    window.Echo.private(`chat.${userId}`)
        .listen('message.sent', (e) => {
            debugLog('New message received (no dot):', e);
            handleNewMessage(e);
        })
        .listen('message.updated', (e) => {
            debugLog('Message updated (no dot):', e);
            handleUpdatedMessage(e);
        });
    
    debugLog('Echo listeners setup complete');
}

// Setup event listeners
function setupEventListeners() {
    // Send message form
    const messageForm = document.getElementById('message-form');
    if (messageForm) {
        messageForm.addEventListener('submit', function(e) {
            e.preventDefault();
            sendMessage();
        });
    }

    // Message input - send on Enter
    const messageInput = document.getElementById('message-input');
    if (messageInput) {
        messageInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                sendMessage();
            }
        });
        
        // Auto-resize textarea
        messageInput.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = Math.min(this.scrollHeight, 120) + 'px';
        });
    }

    // Search users
    const searchInput = document.getElementById('search-users');
    if (searchInput) {
        searchInput.addEventListener('input', function(e) {
            filterUsers(e.target.value);
        });
    }
    
    // File input change
    const fileInput = document.getElementById('file-input');
    if (fileInput) {
        fileInput.addEventListener('change', function(e) {
            handleFileSelect(e.target.files);
        });
    }

    const recordBtn = document.getElementById('record-btn');
    if (recordBtn) {
        recordBtn.addEventListener('click', toggleVoiceRecording);
    }

    const replyCloseBtn = document.getElementById('reply-preview-close');
    if (replyCloseBtn) {
        replyCloseBtn.addEventListener('click', clearReplyMessage);
    }

    const forwardCloseBtn = document.getElementById('chat-forward-close');
    if (forwardCloseBtn) {
        forwardCloseBtn.addEventListener('click', closeForwardModal);
    }

    const forwardModal = document.getElementById('chat-forward-modal');
    if (forwardModal) {
        forwardModal.addEventListener('click', function(event) {
            if (event.target === forwardModal) {
                closeForwardModal();
            }
        });
    }

    const forwardSearch = document.getElementById('chat-forward-search');
    if (forwardSearch) {
        forwardSearch.addEventListener('input', function(event) {
            renderForwardList(event.target.value);
        });
    }

    const confirmModal = document.getElementById('chat-confirm-modal');
    if (confirmModal) {
        confirmModal.addEventListener('click', function(event) {
            if (event.target === confirmModal) {
                resolveChatConfirmModal(false);
            }
        });
    }

    const confirmCancelBtn = document.getElementById('chat-confirm-cancel');
    if (confirmCancelBtn) {
        confirmCancelBtn.addEventListener('click', function() {
            resolveChatConfirmModal(false);
        });
    }

    const confirmSubmitBtn = document.getElementById('chat-confirm-submit');
    if (confirmSubmitBtn) {
        confirmSubmitBtn.addEventListener('click', function() {
            resolveChatConfirmModal(true);
        });
    }

    document.addEventListener('click', function(event) {
        const contextMenu = document.getElementById('chat-context-menu');
        if (contextMenu && !contextMenu.classList.contains('hidden') && !contextMenu.contains(event.target)) {
            closeMessageContextMenu();
        }
    });

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            if (isChatConfirmModalOpen()) {
                resolveChatConfirmModal(false);
                return;
            }

            closeMessageContextMenu();
            closeForwardModal();
            clearReplyMessage();
        }
    });
}

// Load all users
async function loadUsers() {
    try {
        const response = await fetch(window.routes.chatUsers);
        const data = await response.json();
        
        if (data.success) {
            chatUsers = data.users;
            renderUsers(chatUsers);
        }
    } catch (error) {
        console.error('Error loading users:', error);
    }
}

function normalizeMessagePayload(message) {
    return {
        ...message,
        message: message?.message || '',
        is_mine: !!message?.is_mine,
        is_read: !!message?.is_read,
        is_deleted_for_everyone: !!message?.is_deleted_for_everyone,
        can_reply: message?.can_reply !== false,
        can_forward: message?.can_forward !== false,
        can_delete_for_me: message?.can_delete_for_me !== false,
        can_delete_for_everyone: !!message?.can_delete_for_everyone,
        is_forwarded: !!message?.is_forwarded,
        is_image: !!message?.is_image,
        is_audio: !!message?.is_audio,
        reply_to: message?.reply_to || null,
    };
}

// Render users list
function renderUsers(users) {
    const container = document.getElementById('users-list');
    if (!container) return;

    if (users.length === 0) {
        container.innerHTML = `
            <div class="text-center py-8 text-gray-400">
                <i class="fa-solid fa-users text-3xl mb-2"></i>
                <p>${window.translations?.no_users || 'No users found'}</p>
            </div>
        `;
        return;
    }

    container.innerHTML = users.map(user => `
        <div class="user-item p-4 hover:bg-gray-50 cursor-pointer border-b border-gray-100 transition ${currentChatUser?.id === user.id ? 'bg-teal-50' : ''}"
             onclick="selectUser(${user.id})"
             data-user-id="${user.id}">
            <div class="flex items-start gap-3">
                <div class="relative flex-shrink-0">
                    ${user.avatar ? `
                        <img src="${user.avatar}" 
                             alt="${user.name}" 
                             class="w-12 h-12 rounded-full border-2 border-gray-200 object-cover">
                    ` : `
                        <div class="w-12 h-12 rounded-full border-2 border-gray-200 bg-gradient-to-br from-teal-400 to-blue-500 flex items-center justify-center text-white font-bold text-lg">
                            ${user.name.charAt(0).toUpperCase()}
                        </div>
                    `}
                    <span class="online-indicator absolute bottom-0 ${document.documentElement.dir === 'rtl' ? 'left-0' : 'right-0'} w-3 h-3 bg-red-500 rounded-full border-2 border-white"
                          data-user-id="${user.id}"></span>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between mb-1">
                        <h4 class="font-semibold text-gray-800 truncate">${user.name}</h4>
                        ${user.unread_count > 0 ? `
                            <span class="unread-badge bg-red-500 text-white text-xs rounded-full px-2 py-0.5 font-bold flex-shrink-0">
                                ${user.unread_count}
                            </span>
                        ` : ''}
                    </div>
                    ${user.last_message ? `
                        <p class="text-sm text-gray-500 truncate mb-1">${escapeHtml(user.last_message.message)}</p>
                        <p class="text-xs text-gray-400">${user.last_message.created_at}</p>
                    ` : `
                        <p class="text-sm text-gray-400">${window.translations?.no_messages || 'No messages yet'}</p>
                    `}
                </div>
            </div>
        </div>
    `).join('');
}

// Filter users by search
function filterUsers(query) {
    const filtered = chatUsers.filter(user => 
        user.name.toLowerCase().includes(query.toLowerCase()) ||
        user.email.toLowerCase().includes(query.toLowerCase())
    );
    renderUsers(filtered);
}

// Select user to chat with
async function selectUser(userId) {
    const user = chatUsers.find(u => u.id === userId);
    if (!user) return;

    currentChatUser = user;
    showMobileChatPanel();
    closeForwardModal();
    clearReplyMessage();
    
    // Update UI
    document.querySelectorAll('.user-item').forEach(el => {
        el.classList.remove('bg-teal-50');
    });
    document.querySelector(`[data-user-id="${userId}"]`)?.classList.add('bg-teal-50');

    // Show chat area
    const chatArea = document.getElementById('chat-area');
    const emptyState = document.getElementById('empty-state');
    if (chatArea) chatArea.classList.remove('hidden');
    if (emptyState) emptyState.classList.add('hidden');

    // Update chat header
    updateChatHeader(user);

    // Load messages
    await loadMessages(userId);
}

// Update chat header
function updateChatHeader(user) {
    const header = document.getElementById('chat-header');
    if (!header) return;

    const isRTL = document.documentElement.dir === 'rtl';
    const backIcon = isRTL ? 'fa-chevron-right' : 'fa-chevron-left';
    
    header.innerHTML = `
        <div class="chat-header-content">
            <button type="button"
                    class="chat-mobile-back"
                    onclick="showMobileUsersPanel()"
                    aria-label="${escapeHtml(window.translations?.back_to_chats || 'Back to chats')}">
                <i class="fa-solid ${backIcon}"></i>
            </button>
            <div class="flex items-center gap-3 min-w-0 flex-1">
                <div class="relative flex-shrink-0">
                    ${user.avatar ? `
                        <img src="${user.avatar}" 
                             alt="${user.name}" 
                             class="w-10 h-10 rounded-full border-2 border-gray-200 object-cover">
                    ` : `
                        <div class="w-10 h-10 rounded-full border-2 border-gray-200 bg-gradient-to-br from-teal-400 to-blue-500 flex items-center justify-center text-white font-bold">
                            ${user.name.charAt(0).toUpperCase()}
                        </div>
                    `}
                    <span class="online-indicator absolute bottom-0 ${isRTL ? 'left-0' : 'right-0'} w-3 h-3 bg-red-500 rounded-full border-2 border-white"
                          data-user-id="${user.id}"></span>
                </div>
                <div class="chat-header-info">
                    <h3 class="truncate">${user.name}</h3>
                    <p class="truncate">${user.email}</p>
                </div>
            </div>
        </div>
    `;
}

// Load messages with user
async function loadMessages(userId) {
    try {
        const response = await fetch(window.routes.chatMessages.replace(':user', userId));
        const data = await response.json();
        
        if (data.success) {
            messages = data.messages.map(normalizeMessagePayload);
            renderMessages(messages);
            scrollToBottom();
            
            // Clear unread badge for this user
            const badge = document.querySelector(`[data-user-id="${userId}"] .unread-badge`);
            if (badge) badge.remove();
        }
    } catch (error) {
        console.error('Error loading messages:', error);
    }
}

// Render messages
function renderMessages(messages) {
    const container = document.getElementById('messages-container');
    if (!container) return;

    closeMessageContextMenu();

    if (messages.length === 0) {
        container.innerHTML = `
            <div class="text-center py-8 text-gray-400">
                <i class="fa-solid fa-comments text-3xl mb-2"></i>
                <p>${window.translations?.no_messages || 'No messages yet'}</p>
                <p class="text-sm">${window.translations?.start_conversation || 'Start the conversation!'}</p>
            </div>
        `;
        return;
    }

    container.innerHTML = messages.map(msg => {
        const isRTL = document.documentElement.dir === 'rtl';
        const userAvatar = msg.user?.avatar 
            ? `<img src="${msg.user.avatar}" alt="${msg.user.name}" class="w-8 h-8 rounded-full border border-gray-200 object-cover">`
            : `<div class="w-8 h-8 rounded-full border border-gray-200 bg-gradient-to-br from-teal-400 to-blue-500 flex items-center justify-center text-white font-bold text-xs">
                ${msg.user?.name?.charAt(0).toUpperCase() || 'U'}
               </div>`;
        const replyHtml = renderReplySnippet(msg.reply_to);
        const attachmentHtml = renderMessageAttachment(msg);
        const forwardedHtml = msg.is_forwarded
            ? `<div class="chat-message-forwarded"><i class="fa-solid fa-share"></i><span>${escapeHtml(window.translations?.forwarded || 'Forwarded')}</span></div>`
            : '';
        const hasMenuActions = msg.can_reply || msg.can_forward || msg.can_delete_for_me || msg.can_delete_for_everyone;
        const bubbleClasses = [
            'chat-message-bubble',
            'rounded-2xl',
            'px-4',
            'py-2',
            'shadow-sm',
            msg.is_deleted_for_everyone ? 'is-deleted' : '',
            hasMenuActions ? 'can-open-menu' : '',
            msg.is_mine ? 'text-white' : 'bg-gray-100 text-gray-800',
        ].filter(Boolean).join(' ');
        const menuTriggerHtml = hasMenuActions
            ? `
                <button type="button"
                        class="chat-message-menu-trigger"
                        aria-label="${escapeHtml(window.translations?.message_actions || 'Message actions')}"
                        onclick="openMessageContextMenuFromTrigger(event, ${msg.id})">
                    <i class="fa-solid fa-ellipsis-vertical"></i>
                </button>
            `
            : '';
        const messageText = msg.is_deleted_for_everyone
            ? `<p class="text-sm italic">${escapeHtml(window.translations?.deleted_message || 'This message was deleted')}</p>`
            : (msg.message ? `<p class="text-sm whitespace-pre-wrap break-words">${escapeHtml(msg.message)}</p>` : '');

        return `
            <div class="message-item mb-4 flex ${msg.is_mine ? (isRTL ? 'justify-start' : 'justify-end') : (isRTL ? 'justify-end' : 'justify-start')}" data-message-id="${msg.id}">
                <div class="chat-message-shell flex items-end gap-2 ${msg.is_mine ? (isRTL ? 'flex-row' : 'flex-row-reverse') : (isRTL ? 'flex-row-reverse' : 'flex-row')}">
                    ${!msg.is_mine ? userAvatar : ''}
                    <div class="${bubbleClasses}"
                         style="${msg.is_mine && !msg.is_deleted_for_everyone ? 'background-color: #00838F;' : ''}"
                         oncontextmenu="openMessageContextMenu(event, ${msg.id})"
                         onpointerdown="handleMessagePressStart(event, ${msg.id})"
                         onpointerup="clearMessageLongPress()"
                         onpointermove="clearMessageLongPress()"
                         onpointercancel="clearMessageLongPress()"
                         onpointerleave="clearMessageLongPress()">
                        ${forwardedHtml}
                        ${replyHtml}
                        ${messageText}
                        ${attachmentHtml}
                        <div class="flex items-center gap-2 mt-1">
                            <span class="text-xs opacity-75">${msg.time}</span>
                            ${msg.is_mine ? `
                                <i class="fa-solid fa-check${msg.is_read ? '-double text-blue-200' : ' opacity-75'} text-xs"></i>
                            ` : ''}
                        </div>
                    </div>
                    ${menuTriggerHtml}
                </div>
            </div>
        `;
    }).join('');
}

function renderReplySnippet(reply) {
    if (!reply) {
        return '';
    }

    const replyName = escapeHtml(
        reply.is_deleted
            ? (window.translations?.message_unavailable || 'Message is unavailable')
            : (reply.is_mine ? (window.translations?.you || 'You') : (reply.user_name || ''))
    );

    const replyText = reply.is_deleted
        ? escapeHtml(window.translations?.deleted_message || 'This message was deleted')
        : escapeHtml(getReplyPreviewText(reply));

    return `
        <button type="button" class="chat-message-reply" onclick="scrollToMessage(${reply.id})">
            <div class="chat-message-reply-name">${replyName}</div>
            <div class="chat-message-reply-text">${replyText}</div>
        </button>
    `;
}

function getReplyPreviewText(reply) {
    if (!reply) {
        return '';
    }

    if (reply.preview_text && reply.preview_text !== 'voice_note') {
        return reply.preview_text;
    }

    if (reply.preview_text === 'voice_note' || reply.is_audio) {
        return window.translations?.voice_note || 'Voice note';
    }

    if (reply.attachment_name) {
        return `${window.translations?.attachment || 'Attachment:'} ${reply.attachment_name}`;
    }

    return window.translations?.message_unavailable || 'Message is unavailable';
}

function renderMessageAttachment(msg) {
    if (!msg.attachment_url || msg.is_deleted_for_everyone) {
        return '';
    }

    if (msg.is_image) {
        return `
            <a href="${msg.attachment_url}" target="_blank" class="block mt-2">
                <img src="${msg.attachment_url}" 
                     alt="${escapeHtml(msg.attachment_name || 'Image')}" 
                     class="max-w-xs rounded-lg border border-gray-200 hover:opacity-90 transition">
            </a>
        `;
    }

    if (msg.is_audio) {
        return `
            <div class="mt-2 p-2 bg-white bg-opacity-20 rounded-lg">
                <audio controls preload="metadata" class="w-full max-w-xs">
                    <source src="${msg.attachment_url}" type="${msg.attachment_type || 'audio/webm'}">
                    Your browser does not support audio playback.
                </audio>
                <div class="text-xs opacity-75 mt-1 flex items-center gap-1">
                    <i class="fa-solid fa-wave-square"></i>
                    <span>${msg.attachment_name ? escapeHtml(msg.attachment_name) : escapeHtml(window.translations?.voice_note || 'Voice note')}</span>
                    ${msg.attachment_size ? `<span>(${msg.attachment_size})</span>` : ''}
                </div>
            </div>
        `;
    }

    const fileIcon = getFileIcon(msg.attachment_type, msg.attachment_name);
    return `
        <a href="${msg.attachment_url}" 
           download="${escapeHtml(msg.attachment_name || 'file')}"
           class="flex items-center gap-2 mt-2 p-2 bg-white bg-opacity-20 rounded-lg hover:bg-opacity-30 transition">
            <i class="fa-solid ${fileIcon} text-lg"></i>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-medium truncate">${escapeHtml(msg.attachment_name || 'File')}</p>
                <p class="text-xs opacity-75">${msg.attachment_size || ''}</p>
            </div>
            <i class="fa-solid fa-download text-sm"></i>
        </a>
    `;
}

// Get file icon based on type
function getFileIcon(mimeType, fileName = '') {
    const extension = (fileName.split('.').pop() || '').toLowerCase();
    const codeExtensions = ['json', 'ipynb', 'py', 'txt', 'md', 'csv', 'yml', 'yaml', 'xml', 'log', 'js', 'ts', 'jsx', 'tsx', 'java', 'c', 'cpp', 'h', 'hpp', 'cs', 'go', 'rs', 'rb', 'kt', 'swift', 'dart', 'sql'];
    if (!mimeType) return codeExtensions.includes(extension) ? 'fa-file-code' : 'fa-file';
    
    if (mimeType.includes('pdf')) return 'fa-file-pdf';
    if (mimeType.includes('word') || mimeType.includes('document')) return 'fa-file-word';
    if (mimeType.includes('excel') || mimeType.includes('spreadsheet')) return 'fa-file-excel';
    if (mimeType.includes('zip') || mimeType.includes('rar') || mimeType.includes('compressed')) return 'fa-file-zipper';
    if (mimeType.includes('image')) return 'fa-file-image';
    if (mimeType.includes('audio')) return 'fa-file-audio';
    if (mimeType.includes('json') || mimeType.includes('javascript') || mimeType.includes('xml') || mimeType.includes('yaml') || mimeType.includes('markdown') || mimeType.includes('text/') || codeExtensions.includes(extension)) return 'fa-file-code';
    
    return 'fa-file';
}

function getMessageById(messageId) {
    return messages.find(message => Number(message.id) === Number(messageId)) || null;
}

function getMessagePreviewText(message) {
    if (!message) {
        return window.translations?.message_unavailable || 'Message is unavailable';
    }

    if (message.is_deleted_for_everyone) {
        return window.translations?.deleted_message || 'This message was deleted';
    }

    if (message.message && message.message.trim() !== '') {
        return message.message;
    }

    if (message.is_audio) {
        return window.translations?.voice_note || 'Voice note';
    }

    if (message.attachment_name) {
        return `${window.translations?.attachment || 'Attachment:'} ${message.attachment_name}`;
    }

    return window.translations?.message_unavailable || 'Message is unavailable';
}

function clearReplyMessage() {
    currentReplyMessage = null;
    updateReplyPreview();
}

function setReplyMessage(message) {
    currentReplyMessage = message;
    updateReplyPreview();

    const input = document.getElementById('message-input');
    if (input) {
        input.focus();
    }
}

function updateReplyPreview() {
    const preview = document.getElementById('reply-preview');
    const title = document.getElementById('reply-preview-title');
    const text = document.getElementById('reply-preview-text');

    if (!preview || !title || !text) return;

    if (!currentReplyMessage) {
        preview.classList.add('hidden');
        title.textContent = '';
        text.textContent = '';
        return;
    }

    const replyTargetName = currentReplyMessage.is_mine
        ? (window.translations?.you || 'You')
        : (currentReplyMessage.user?.name || '');

    title.textContent = `${window.translations?.replying_to || 'Replying to'} ${replyTargetName}`.trim();
    text.textContent = getMessagePreviewText(currentReplyMessage);
    preview.classList.remove('hidden');
}

function openMessageContextMenu(event, messageId) {
    event.preventDefault();
    openMessageContextMenuAt(messageId, event.clientX, event.clientY);
}

function openMessageContextMenuFromTrigger(event, messageId) {
    if (event) {
        event.preventDefault();
        event.stopPropagation();
    }

    clearMessageLongPress();

    const trigger = event?.currentTarget;
    if (!trigger) {
        openMessageContextMenuAt(messageId, window.innerWidth / 2, window.innerHeight - 24);
        return;
    }

    const rect = trigger.getBoundingClientRect();
    openMessageContextMenuAt(messageId, rect.left + (rect.width / 2), rect.bottom + 8);
}

function handleMessagePressStart(event, messageId) {
    const isMobileMouseHold = isMobileChatViewport() && event.pointerType === 'mouse' && event.button === 0;

    if (event.pointerType === 'mouse' && !isMobileMouseHold) {
        return;
    }

    if (event.target.closest('audio') || event.target.closest('button')) {
        return;
    }

    clearMessageLongPress();
    const pointX = event.clientX;
    const pointY = event.clientY;

    contextMenuLongPressTimer = window.setTimeout(() => {
        openMessageContextMenuAt(messageId, pointX, pointY);
    }, 450);
}

function clearMessageLongPress() {
    if (contextMenuLongPressTimer) {
        clearTimeout(contextMenuLongPressTimer);
        contextMenuLongPressTimer = null;
    }
}

function openMessageContextMenuAt(messageId, clientX, clientY) {
    const message = getMessageById(messageId);
    const menu = document.getElementById('chat-context-menu');
    if (!message || !menu) return;

    contextMenuMessageId = messageId;
    contextMenuPoint = { x: clientX, y: clientY };

    const items = [];
    if (message.can_reply) {
        items.push(buildContextMenuItem('reply', 'fa-reply', window.translations?.reply || 'Reply'));
    }
    if (message.can_forward) {
        items.push(buildContextMenuItem('forward', 'fa-share', window.translations?.forward || 'Forward'));
    }
    if (message.can_delete_for_me) {
        items.push(buildContextMenuItem('delete_for_me', 'fa-trash-can', window.translations?.delete_for_me || 'Delete for me', true));
    }
    if (message.can_delete_for_everyone) {
        items.push(buildContextMenuItem('delete_for_everyone', 'fa-trash', window.translations?.delete_for_everyone || 'Delete for everyone', true));
    }

    if (items.length === 0) {
        return;
    }

    menu.innerHTML = items.join('');
    menu.classList.remove('hidden');

    requestAnimationFrame(() => {
        if (window.matchMedia('(max-width: 768px)').matches) {
            return;
        }

        const menuRect = menu.getBoundingClientRect();
        const left = Math.min(clientX, window.innerWidth - menuRect.width - 12);
        const top = Math.min(clientY, window.innerHeight - menuRect.height - 12);

        menu.style.left = `${Math.max(12, left)}px`;
        menu.style.top = `${Math.max(12, top)}px`;
    });
}

function buildContextMenuItem(action, icon, label, danger = false) {
    return `
        <button type="button"
                class="chat-context-menu-item ${danger ? 'danger' : ''}"
                onclick="handleContextMenuAction('${action}')">
            <span>${escapeHtml(label)}</span>
            <i class="fa-solid ${icon}"></i>
        </button>
    `;
}

function closeMessageContextMenu() {
    const menu = document.getElementById('chat-context-menu');
    if (!menu) return;

    menu.classList.add('hidden');
    menu.style.left = '';
    menu.style.top = '';
    contextMenuMessageId = null;
    contextMenuPoint = null;
}

function isChatConfirmModalOpen() {
    const modal = document.getElementById('chat-confirm-modal');
    return !!modal && !modal.classList.contains('hidden');
}

function closeChatConfirmModal() {
    const modal = document.getElementById('chat-confirm-modal');
    const submitBtn = document.getElementById('chat-confirm-submit');

    if (modal) {
        modal.classList.add('hidden');
    }

    if (submitBtn) {
        submitBtn.classList.remove('danger', 'primary');
        submitBtn.classList.add('danger');
    }
}

function resolveChatConfirmModal(confirmed) {
    const resolver = confirmModalResolver;
    confirmModalResolver = null;
    closeChatConfirmModal();

    if (typeof resolver === 'function') {
        resolver(confirmed);
    }
}

function openChatConfirmModal({
    title,
    message,
    confirmLabel,
    cancelLabel,
    tone = 'danger',
} = {}) {
    const modal = document.getElementById('chat-confirm-modal');
    const titleEl = document.getElementById('chat-confirm-title');
    const messageEl = document.getElementById('chat-confirm-message');
    const cancelBtn = document.getElementById('chat-confirm-cancel');
    const submitBtn = document.getElementById('chat-confirm-submit');

    if (!modal || !titleEl || !messageEl || !cancelBtn || !submitBtn) {
        return Promise.resolve(false);
    }

    titleEl.textContent = title || window.translations?.confirm || 'Confirm';
    messageEl.textContent = message || '';
    cancelBtn.textContent = cancelLabel || window.translations?.cancel || 'Cancel';
    submitBtn.textContent = confirmLabel || window.translations?.yes || 'Yes';
    submitBtn.classList.remove('danger', 'primary');
    submitBtn.classList.add(tone === 'primary' ? 'primary' : 'danger');

    modal.classList.remove('hidden');

    return new Promise((resolve) => {
        confirmModalResolver = resolve;

        requestAnimationFrame(() => {
            submitBtn.focus();
        });
    });
}

async function handleContextMenuAction(action) {
    const message = getMessageById(contextMenuMessageId);
    closeMessageContextMenu();

    if (!message) return;

    if (action === 'reply') {
        setReplyMessage(message);
        return;
    }

    if (action === 'forward') {
        openForwardModal(message.id);
        return;
    }

    if (action === 'delete_for_me') {
        await deleteMessageForMe(message.id);
        return;
    }

    if (action === 'delete_for_everyone') {
        await deleteMessageForEveryone(message.id);
    }
}

async function deleteMessageForMe(messageId) {
    const confirmed = await openChatConfirmModal({
        title: window.translations?.delete_for_me || 'Delete for me',
        message: window.translations?.delete_for_me_confirm || 'Delete this message for you?',
        confirmLabel: window.translations?.yes || 'Yes',
        cancelLabel: window.translations?.cancel || 'Cancel',
        tone: 'danger',
    });

    if (!confirmed) {
        return;
    }

    try {
        const response = await fetch(window.routes.chatDeleteForMe.replace(':message', messageId), {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': window.csrfToken,
                'Accept': 'application/json',
            },
        });
        const data = await response.json();

        if (!data.success) {
            showChatNotification('error', data.message || 'Error deleting message');
            return;
        }

        messages = messages.filter(message => Number(message.id) !== Number(messageId));
        if (currentReplyMessage?.id === messageId) {
            clearReplyMessage();
        }
        renderMessages(messages);
        loadUsers();
        showChatNotification('success', window.translations?.message_deleted_for_me || 'Message deleted for you');
    } catch (error) {
        console.error('Error deleting message for me:', error);
        showChatNotification('error', 'Error deleting message');
    }
}

async function deleteMessageForEveryone(messageId) {
    const confirmed = await openChatConfirmModal({
        title: window.translations?.delete_for_everyone || 'Delete for everyone',
        message: window.translations?.delete_for_everyone_confirm || 'Delete this message for everyone?',
        confirmLabel: window.translations?.yes || 'Yes',
        cancelLabel: window.translations?.cancel || 'Cancel',
        tone: 'danger',
    });

    if (!confirmed) {
        return;
    }

    try {
        const response = await fetch(window.routes.chatDeleteForEveryone.replace(':message', messageId), {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': window.csrfToken,
                'Accept': 'application/json',
            },
        });
        const data = await response.json();

        if (!data.success) {
            showChatNotification('error', data.message || 'Error deleting message');
            return;
        }

        replaceMessage(data.message);
        loadUsers();
        showChatNotification('success', window.translations?.message_deleted_for_everyone || 'Message deleted for everyone');
    } catch (error) {
        console.error('Error deleting message for everyone:', error);
        showChatNotification('error', 'Error deleting message');
    }
}

function openForwardModal(messageId) {
    forwardingMessageId = messageId;
    const modal = document.getElementById('chat-forward-modal');
    const search = document.getElementById('chat-forward-search');
    if (!modal) return;

    renderForwardList('');
    modal.classList.remove('hidden');
    if (search) {
        search.value = '';
    }
}

function closeForwardModal() {
    forwardingMessageId = null;
    const modal = document.getElementById('chat-forward-modal');
    const list = document.getElementById('chat-forward-list');
    const search = document.getElementById('chat-forward-search');

    if (modal) {
        modal.classList.add('hidden');
    }
    if (list) {
        list.innerHTML = '';
    }
    if (search) {
        search.value = '';
    }
}

function renderForwardList(searchTerm = '') {
    const list = document.getElementById('chat-forward-list');
    if (!list) return;

    const normalized = (searchTerm || '').trim().toLowerCase();
    const filteredUsers = chatUsers.filter(user => {
        if (!normalized) return true;
        return user.name.toLowerCase().includes(normalized) || user.email.toLowerCase().includes(normalized);
    });

    if (filteredUsers.length === 0) {
        list.innerHTML = `<div class="chat-forward-empty">${escapeHtml(window.translations?.no_users || 'No users found')}</div>`;
        return;
    }

    list.innerHTML = filteredUsers.map(user => `
        <button type="button" class="chat-forward-user" onclick="forwardMessageToUser(${user.id})">
            ${user.avatar
                ? `<img src="${user.avatar}" alt="${escapeHtml(user.name)}" class="w-11 h-11 rounded-full border border-gray-200 object-cover">`
                : `<div class="w-11 h-11 rounded-full border border-gray-200 bg-gradient-to-br from-teal-400 to-blue-500 flex items-center justify-center text-white font-bold">${escapeHtml(user.name.charAt(0).toUpperCase())}</div>`}
            <div class="chat-forward-user-copy">
                <div class="chat-forward-user-name truncate">${escapeHtml(user.name)}</div>
                <div class="chat-forward-user-email truncate">${escapeHtml(user.email)}</div>
            </div>
            <i class="fa-solid fa-paper-plane text-slate-400"></i>
        </button>
    `).join('');
}

async function forwardMessageToUser(userId) {
    if (!forwardingMessageId) return;

    try {
        const response = await fetch(window.routes.chatForward.replace(':message', forwardingMessageId), {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': window.csrfToken,
                'Accept': 'application/json',
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ receiver_id: userId }),
        });
        const data = await response.json();

        if (!data.success) {
            showChatNotification('error', data.message || 'Error forwarding message');
            return;
        }

        const forwardedMessage = normalizeMessagePayload(data.message);
        if (currentChatUser && Number(currentChatUser.id) === Number(userId)) {
            messages.push(forwardedMessage);
            renderMessages(messages);
            scrollToBottom();
        }

        loadUsers();
        closeForwardModal();
        showChatNotification('success', window.translations?.message_forwarded || 'Message forwarded');
    } catch (error) {
        console.error('Error forwarding message:', error);
        showChatNotification('error', 'Error forwarding message');
    }
}

function replaceMessage(updatedMessage) {
    const normalizedMessage = normalizeMessagePayload(updatedMessage);
    messages = messages.map(message =>
        Number(message.id) === Number(normalizedMessage.id) ? normalizedMessage : message
    );

    if (currentReplyMessage?.id === normalizedMessage.id && normalizedMessage.is_deleted_for_everyone) {
        clearReplyMessage();
    }

    renderMessages(messages);
}

function scrollToMessage(messageId) {
    const target = document.querySelector(`[data-message-id="${messageId}"]`);
    if (!target) {
        return;
    }

    target.scrollIntoView({ behavior: 'smooth', block: 'center' });
    target.classList.add('chat-message-highlight');
    setTimeout(() => target.classList.remove('chat-message-highlight'), 1200);
}

// Send message
async function sendMessage() {
    if (!currentChatUser) return;
    if (isRecording) {
        showChatNotification('warning', 'Stop recording before sending');
        return;
    }

    const input = document.getElementById('message-input');
    const message = input.value.trim();
    const fileInput = document.getElementById('file-input');
    const hasFile = fileInput && fileInput.files && fileInput.files.length > 0;

    // Check if we have message or file
    if (!message && !hasFile) return;

    const sendBtn = document.getElementById('send-btn');
    if (sendBtn) sendBtn.disabled = true;

    try {
        const formData = new FormData();
        formData.append('receiver_id', currentChatUser.id);
        
        if (message) {
            formData.append('message', message);
        }

        if (currentReplyMessage?.id) {
            formData.append('reply_to_id', currentReplyMessage.id);
        }
        
        if (hasFile) {
            formData.append('attachment', fileInput.files[0]);
        }

        const response = await fetch(window.routes.chatSend, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': window.csrfToken,
                'Accept': 'application/json',
            },
            body: formData,
        });

        const data = await response.json();

        if (data.success) {
            messages.push(normalizeMessagePayload(data.message));
            renderMessages(messages);
            scrollToBottom();
            loadUsers();
            
            // Clear input and file
            input.value = '';
            input.style.height = 'auto';
            if (fileInput) {
                fileInput.value = '';
            }
            
            // Hide files preview
            const preview = document.getElementById('files-preview');
            if (preview) {
                preview.classList.add('hidden');
                preview.innerHTML = '';
            }

            updateRecordingUI(false);
            clearReplyMessage();
            
            input.focus();
        } else {
            showChatNotification('error', data.message || 'Error sending message');
        }
    } catch (error) {
        console.error('Error sending message:', error);
        showChatNotification('error', 'Error sending message');
    } finally {
        if (sendBtn) sendBtn.disabled = false;
    }
}

// Handle file selection
function handleFileSelect(files) {
    const maxSize = 10 * 1024 * 1024; // 10MB
    const preview = document.getElementById('files-preview');
    
    if (!files || files.length === 0) {
        if (preview) {
            preview.classList.add('hidden');
            preview.innerHTML = '';
        }
        return;
    }
    
    const file = files[0]; // Only take first file
    
    // Check file size
    if (file.size > maxSize) {
        showChatNotification('error', `File is too large (max 10MB)`);
        return;
    }
    
    // Show preview
    if (preview) {
        const isImage = file.type.startsWith('image/');
        const isVoiceNoteFile = (file.name || '').toLowerCase().startsWith('voice-note-');
        const isAudio = file.type.startsWith('audio/') || (isVoiceNoteFile && file.type === 'video/webm');
        const icon = isImage ? 'fa-image' : getFileIcon(file.type, file.name);
        const size = formatFileSize(file.size);
        
        preview.classList.remove('hidden');
        const audioPreview = isAudio
            ? `<audio controls preload="metadata" class="w-full mt-2">
                    <source src="${URL.createObjectURL(file)}" type="${file.type}">
               </audio>`
            : '';

        preview.innerHTML = `
            <div class="w-full bg-teal-50 border border-teal-200 rounded-lg px-3 py-2 text-sm">
                <div class="flex items-center gap-2">
                    <i class="fa-solid ${icon} text-teal-600"></i>
                    <span class="text-gray-700 truncate flex-1">${escapeHtml(file.name)}</span>
                    <span class="text-gray-500 text-xs">${size}</span>
                    <button type="button" 
                            onclick="removeFile()"
                            class="text-gray-400 hover:text-red-500 transition">
                        <i class="fa-solid fa-times"></i>
                    </button>
                </div>
                ${audioPreview}
            </div>
        `;
    }
}

// Remove file from selection
function removeFile() {
    const fileInput = document.getElementById('file-input');
    const preview = document.getElementById('files-preview');
    
    if (fileInput) fileInput.value = '';
    if (preview) {
        preview.classList.add('hidden');
        preview.innerHTML = '';
    }
}

async function toggleVoiceRecording() {
    if (isRecording) {
        stopVoiceRecording();
        return;
    }

    await startVoiceRecording();
}

async function startVoiceRecording() {
    if (!navigator.mediaDevices || !window.MediaRecorder) {
        showChatNotification('error', window.translations?.recording_not_supported || 'Voice recording is not supported in this browser');
        return;
    }

    try {
        recordingStream = await navigator.mediaDevices.getUserMedia({ audio: true });
        recordingChunks = [];

        const mimeType = getSupportedAudioMimeType();
        mediaRecorder = mimeType
            ? new MediaRecorder(recordingStream, { mimeType })
            : new MediaRecorder(recordingStream);

        mediaRecorder.ondataavailable = (event) => {
            if (event.data && event.data.size > 0) {
                recordingChunks.push(event.data);
            }
        };

        mediaRecorder.onstop = () => {
            finalizeVoiceRecording(normalizeRecordedMimeType(mediaRecorder.mimeType || 'audio/webm'));
        };

        mediaRecorder.start();
        updateRecordingUI(true);
        showChatNotification('info', window.translations?.recording_started || 'Recording started');
    } catch (error) {
        console.error('Microphone access failed:', error);
        showChatNotification('error', window.translations?.recording_permission_denied || 'Microphone access was denied');
        cleanupRecordingResources();
        updateRecordingUI(false);
    }
}

function stopVoiceRecording() {
    if (!mediaRecorder || mediaRecorder.state !== 'recording') {
        cleanupRecordingResources();
        updateRecordingUI(false);
        return;
    }

    mediaRecorder.stop();
    updateRecordingUI(false);
}

function finalizeVoiceRecording(mimeType) {
    if (!recordingChunks.length) {
        cleanupRecordingResources();
        return;
    }

    const normalizedMimeType = normalizeRecordedMimeType(mimeType);
    const extension = getAudioExtension(normalizedMimeType);
    const blob = new Blob(recordingChunks, { type: normalizedMimeType });
    const file = new File([blob], `voice-note-${Date.now()}.${extension}`, { type: normalizedMimeType });

    setSelectedAttachment(file);
    recordingChunks = [];
    cleanupRecordingResources();
    showChatNotification('success', window.translations?.recording_saved || 'Voice note added');
}

function cleanupRecordingResources() {
    if (recordingStream) {
        recordingStream.getTracks().forEach((track) => track.stop());
        recordingStream = null;
    }

    mediaRecorder = null;
    isRecording = false;
}

function updateRecordingUI(recording) {
    isRecording = recording;

    const recordBtn = document.getElementById('record-btn');
    const recordIcon = document.getElementById('record-icon');
    const recordingStatus = document.getElementById('recording-status');

    if (recordBtn) {
        recordBtn.classList.toggle('bg-red-100', recording);
        recordBtn.classList.toggle('text-red-600', recording);
        recordBtn.classList.toggle('hover:bg-red-200', recording);
        recordBtn.classList.toggle('bg-gray-100', !recording);
        recordBtn.classList.toggle('text-gray-600', !recording);
        recordBtn.setAttribute('title', recording ? 'Stop recording' : 'Record voice note');
    }

    if (recordIcon) {
        recordIcon.classList.toggle('fa-stop', recording);
        recordIcon.classList.toggle('fa-microphone', !recording);
    }

    if (recordingStatus) {
        recordingStatus.classList.toggle('hidden', !recording);
    }
}

function getSupportedAudioMimeType() {
    const mimeTypes = [
        'audio/webm;codecs=opus',
        'audio/webm',
        'audio/ogg;codecs=opus',
        'audio/mp4',
    ];

    for (const mimeType of mimeTypes) {
        if (MediaRecorder.isTypeSupported(mimeType)) {
            return mimeType;
        }
    }

    return '';
}

function normalizeRecordedMimeType(mimeType) {
    if (!mimeType) {
        return 'audio/webm';
    }

    if (mimeType === 'video/webm') {
        return 'audio/webm';
    }

    return mimeType;
}

function getAudioExtension(mimeType) {
    if (!mimeType) return 'webm';
    if (mimeType.includes('ogg')) return 'ogg';
    if (mimeType.includes('mp4')) return 'm4a';
    if (mimeType.includes('mpeg')) return 'mp3';
    if (mimeType.includes('wav')) return 'wav';
    return 'webm';
}

function setSelectedAttachment(file) {
    const fileInput = document.getElementById('file-input');
    if (!fileInput) return;

    const dataTransfer = new DataTransfer();
    dataTransfer.items.add(file);
    fileInput.files = dataTransfer.files;
    handleFileSelect(fileInput.files);
}

// Format file size
function formatFileSize(bytes) {
    if (bytes === 0) return '0 B';
    const k = 1024;
    const sizes = ['B', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
}

// Handle new incoming message
function handleNewMessage(data) {
    debugLog('New message via Echo:', data);
    const incomingMessage = normalizeMessagePayload(data);
    
    // Show toast notification
    showChatToast(incomingMessage);
    
    // If message is from current chat user, add to messages
    if (currentChatUser && incomingMessage.user_id === currentChatUser.id) {
        messages.push(incomingMessage);
        renderMessages(messages);
        scrollToBottom();
        
        // Mark as read
        markAsRead(incomingMessage.id);
        
        // Play sound
        playNotificationSound();
    } else {
        // Update unread count for that user
        const userItem = document.querySelector(`[data-user-id="${incomingMessage.user_id}"]`);
        if (userItem) {
            let badge = userItem.querySelector('.unread-badge');
            if (!badge) {
                badge = document.createElement('span');
                badge.className = 'unread-badge bg-red-500 text-white text-xs rounded-full px-2 py-0.5 font-bold';
                userItem.querySelector('.flex.items-center.justify-between').appendChild(badge);
            }
            const currentCount = parseInt(badge.textContent) || 0;
            badge.textContent = currentCount + 1;
        }
        
        // Play sound
        playNotificationSound();
    }
    
    // Reload users list to update last message
    loadUsers();
}

function handleUpdatedMessage(data) {
    debugLog('Message updated via Echo:', data);
    const updatedMessage = normalizeMessagePayload(data);

    if (currentChatUser && updatedMessage.user_id === currentChatUser.id) {
        replaceMessage(updatedMessage);
        loadUsers();
    }
}

// Show chat toast notification
function showChatToast(data) {
    const isRTL = document.documentElement.dir === 'rtl';
    const basePreview = getMessagePreviewText(data);

    const messagePreview = basePreview.length > 50
        ? basePreview.substring(0, 50) + '...'
        : basePreview;
    
    // Create toast container if it doesn't exist
    let toastContainer = document.getElementById('chat-toast-container');
    if (!toastContainer) {
        toastContainer = document.createElement('div');
        toastContainer.id = 'chat-toast-container';
        toastContainer.className = `fixed ${isRTL ? 'left-4' : 'right-4'} bottom-4 z-[9999] space-y-2`;
        document.body.appendChild(toastContainer);
    }
    
    // Create toast element
    const toast = document.createElement('div');
    toast.className = 'chat-toast bg-white rounded-xl shadow-2xl border border-gray-200 p-4 max-w-sm cursor-pointer transform transition-all duration-300 hover:scale-105';
    toast.style.animation = 'slideIn 0.3s ease-out';
    
    const userAvatar = data.user?.avatar 
        ? `<img src="${data.user.avatar}" alt="${data.user.name}" class="w-12 h-12 rounded-full border-2 border-teal-500 object-cover">`
        : `<div class="w-12 h-12 rounded-full border-2 border-teal-500 bg-gradient-to-br from-teal-400 to-blue-500 flex items-center justify-center text-white font-bold text-lg">
            ${data.user?.name?.charAt(0).toUpperCase() || 'U'}
           </div>`;
    
    toast.innerHTML = `
        <div class="flex items-start gap-3">
            <div class="flex-shrink-0">
                ${userAvatar}
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-center justify-between mb-1">
                    <h4 class="font-bold text-gray-800 text-sm">${escapeHtml(data.user.name)}</h4>
                    <button onclick="this.closest('.chat-toast').remove()" class="text-gray-400 hover:text-gray-600">
                        <i class="fa-solid fa-times text-xs"></i>
                    </button>
                </div>
                <p class="text-sm text-gray-600 line-clamp-2">${escapeHtml(messagePreview)}</p>
                <p class="text-xs text-teal-600 mt-1 font-semibold">
                    <i class="fa-solid fa-reply ${isRTL ? 'ml-1' : 'mr-1'}"></i>
                    ${isRTL ? 'انقر للرد' : 'Click to reply'}
                </p>
            </div>
        </div>
    `;
    
    // Click to open chat with user
    toast.addEventListener('click', () => {
        selectUser(data.user_id);
        toast.remove();
    });
    
    // Add to container
    toastContainer.appendChild(toast);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        toast.style.animation = 'slideOut 0.3s ease-in';
        setTimeout(() => toast.remove(), 300);
    }, 5000);
}

// Add CSS animations
if (!document.getElementById('chat-toast-styles')) {
    const style = document.createElement('style');
    style.id = 'chat-toast-styles';
    style.textContent = `
        @keyframes slideIn {
            from {
                transform: translateX(${document.documentElement.dir === 'rtl' ? '-' : ''}400px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        @keyframes slideOut {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(${document.documentElement.dir === 'rtl' ? '-' : ''}400px);
                opacity: 0;
            }
        }
        
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    `;
    document.head.appendChild(style);
}

// Mark message as read
async function markAsRead(messageId) {
    try {
        await fetch(window.routes.chatMarkRead.replace(':message', messageId), {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': window.csrfToken,
                'Accept': 'application/json',
            },
        });
    } catch (error) {
        console.error('Error marking message as read:', error);
    }
}

// Load unread count
async function loadUnreadCount() {
    try {
        const response = await fetch(window.routes.chatUnreadCount);
        const data = await response.json();
        
        if (data.success) {
            updateUnreadBadge(data.count);
        }
    } catch (error) {
        console.error('Error loading unread count:', error);
    }
}

// Update unread badge in navbar and sidebar
function updateUnreadBadge(count) {
    // Navbar badge
    const navBadge = document.getElementById('chat-unread-badge');
    if (navBadge) {
        if (count > 0) {
            navBadge.textContent = count > 99 ? '99+' : count;
            navBadge.classList.remove('hidden');
        } else {
            navBadge.classList.add('hidden');
        }
    }
    
    // Sidebar badges
    const sidebarBadge = document.getElementById('sidebar-chat-badge');
    const sidebarBadgeIcon = document.getElementById('sidebar-chat-badge-icon');
    
    if (count > 0) {
        const displayCount = count > 99 ? '99+' : count;
        
        if (sidebarBadge) {
            sidebarBadge.textContent = displayCount;
            sidebarBadge.classList.remove('hidden');
        }
        
        if (sidebarBadgeIcon) {
            sidebarBadgeIcon.textContent = count > 9 ? '9+' : count;
            sidebarBadgeIcon.classList.remove('hidden');
        }
    } else {
        if (sidebarBadge) sidebarBadge.classList.add('hidden');
        if (sidebarBadgeIcon) sidebarBadgeIcon.classList.add('hidden');
    }
}

// Update online status for all users
function updateOnlineStatus(users) {
    users.forEach(user => {
        updateUserOnlineStatus(user.id, true);
    });
}

// Update online status for specific user
function updateUserOnlineStatus(userId, isOnline) {
    const indicators = document.querySelectorAll(`[data-user-id="${userId}"] .online-indicator`);
    indicators.forEach(indicator => {
        if (isOnline) {
            indicator.classList.remove('bg-gray-400', 'bg-red-500', 'hidden');
            indicator.classList.add('bg-green-500');
        } else {
            indicator.classList.remove('bg-gray-400', 'bg-green-500', 'hidden');
            indicator.classList.add('bg-red-500');
        }
    });
}

// Scroll to bottom of messages
function scrollToBottom() {
    const container = document.getElementById('messages-container');
    if (container) {
        setTimeout(() => {
            container.scrollTop = container.scrollHeight;
        }, 100);
    }
}

// Play notification sound
function playNotificationSound() {
    try {
        const audio = new Audio('/sounds/notification.mp3');
        audio.volume = 0.5;
        audio.play().catch(() => {});
    } catch (e) {
        debugLog('Error playing notification sound:', e);
    }
}

// Escape HTML to prevent XSS
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Show notification
function showChatNotification(type, message) {
    // Prefer shared toast helper if available.
    if (typeof window.showToast === 'function') {
        window.showToast(message, type);
    } else if (window.toast && typeof window.toast[type] === 'function') {
        window.toast[type](message);
    } else if (
        typeof window.showNotification === 'function' &&
        window.showNotification !== showChatNotification
    ) {
        window.showNotification(type, message);
    } else {
        debugLog(`[${type}] ${message}`);
    }
}

