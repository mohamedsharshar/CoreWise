<?php $__env->startSection('title', __('navbar.chat')); ?>
<?php $__env->startSection('page_title', __('navbar.chat')); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .chat-workspace {
        display: grid;
        grid-template-columns: 340px minmax(0, 1fr);
        gap: 24px;
        flex: 1 1 auto;
        height: 100%;
        min-height: 0;
    }

    .chat-panel {
        background: #ffffff;
        border: 1px solid rgba(148, 163, 184, 0.18);
        border-radius: 24px;
        box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08);
        overflow: hidden;
        min-height: 0;
        height: 100%;
    }

    .chat-users-panel {
        display: flex;
        flex-direction: column;
        min-height: 0;
    }

    .chat-users-head {
        padding: 24px 24px 18px;
        border-bottom: 1px solid #e2e8f0;
        background:
            radial-gradient(circle at top, rgba(8, 131, 143, 0.12), transparent 58%),
            linear-gradient(180deg, #f9fcfd 0%, #ffffff 100%);
    }

    .chat-users-head h2 {
        margin: 0;
        color: #0f172a;
        font-size: 1.2rem;
        font-weight: 800;
    }

    .chat-users-head p {
        margin: 6px 0 0;
        color: #64748b;
        font-size: 0.92rem;
    }

    .chat-search-wrap {
        padding: 16px 20px;
        border-bottom: 1px solid #e2e8f0;
        background: #fff;
    }

    .chat-search-input {
        width: 100%;
        border: 1px solid #cbd5e1;
        border-radius: 16px;
        background: #f8fafc;
        color: #0f172a;
        padding: 12px 14px;
        font-size: 0.95rem;
        outline: none;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .chat-search-input:focus {
        border-color: #0f8b96;
        box-shadow: 0 0 0 4px rgba(15, 139, 150, 0.12);
    }

    #users-list {
        flex: 1;
        overflow-y: auto;
        background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
    }

    .chat-main-panel {
        min-height: 0;
        display: flex;
        flex-direction: column;
    }

    #empty-state {
        flex: 1;
        padding: 32px;
        background:
            radial-gradient(circle at top, rgba(8, 131, 143, 0.1), transparent 52%),
            linear-gradient(180deg, #f8fbfc 0%, #eef6f8 100%);
    }

    #empty-state:not(.hidden) {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .chat-empty-card {
        width: min(520px, 100%);
        text-align: center;
    }

    .chat-empty-card .icon {
        width: 84px;
        height: 84px;
        margin: 0 auto 20px;
        border-radius: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #0f8b96 0%, #0b6470 100%);
        color: #fff;
        font-size: 2rem;
        box-shadow: 0 18px 32px rgba(15, 139, 150, 0.2);
    }

    .chat-empty-card h3 {
        margin: 0;
        color: #0f172a;
        font-size: 1.7rem;
        font-weight: 800;
    }

    .chat-empty-card p {
        margin: 12px auto 0;
        color: #64748b;
        font-size: 1rem;
        line-height: 1.7;
        max-width: 420px;
    }

    #chat-area {
        flex: 1;
        min-height: 0;
        background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
    }

    #chat-area:not(.hidden) {
        display: flex;
        flex-direction: column;
    }

    #chat-header {
        padding: 18px 22px;
        border-bottom: 1px solid #e2e8f0;
        background:
            radial-gradient(circle at top, rgba(8, 131, 143, 0.08), transparent 58%),
            #ffffff;
    }

    #messages-container {
        flex: 1;
        min-height: 0;
        overflow-y: auto;
        padding: 22px;
        background:
            radial-gradient(circle at top left, rgba(8, 131, 143, 0.06), transparent 34%),
            linear-gradient(180deg, #f8fbfc 0%, #f1f6f8 100%);
    }

    .chat-composer-wrap {
        padding: 18px 20px 20px;
        border-top: 1px solid #e2e8f0;
        background: #fff;
    }

    .chat-composer {
        border: 1px solid #cbd5e1;
        border-radius: 22px;
        background: #f8fafc;
        padding: 12px;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .chat-composer:focus-within {
        border-color: #0f8b96;
        box-shadow: 0 0 0 4px rgba(15, 139, 150, 0.12);
    }

    #message-input {
        width: 100%;
        min-height: 52px;
        max-height: 120px;
        resize: none;
        border: 0;
        background: transparent;
        color: #0f172a;
        font-size: 0.96rem;
        line-height: 1.6;
        outline: none;
        box-shadow: none;
    }

    #message-input::placeholder {
        color: #94a3b8;
    }

    .chat-composer-actions {
        display: flex;
        align-items: flex-end;
        gap: 12px;
        margin-top: 8px;
    }

    .chat-tool-btn {
        width: 44px;
        height: 44px;
        border: 0;
        border-radius: 14px;
        background: #e2e8f0;
        color: #475569;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: background 0.2s ease, color 0.2s ease, transform 0.2s ease;
    }

    .chat-tool-btn:hover {
        background: #cbd5e1;
        color: #0f172a;
        transform: translateY(-1px);
    }

    .chat-send-btn {
        min-width: 132px;
        height: 46px;
        border: 0;
        border-radius: 14px;
        background: linear-gradient(135deg, #0f8b96 0%, #0b6470 100%);
        color: #fff;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 0 18px;
        box-shadow: 0 14px 28px rgba(15, 139, 150, 0.22);
        transition: transform 0.2s ease, box-shadow 0.2s ease, opacity 0.2s ease;
    }

    .chat-send-btn:hover:not(:disabled) {
        transform: translateY(-1px);
        box-shadow: 0 18px 32px rgba(15, 139, 150, 0.28);
    }

    .chat-send-btn:disabled {
        opacity: 0.65;
        cursor: not-allowed;
    }

    .chat-recording-status {
        gap: 8px;
        padding: 8px 12px;
        margin-bottom: 12px;
        border-radius: 999px;
        background: #fef2f2;
        color: #b91c1c;
        font-size: 0.85rem;
        font-weight: 700;
    }

    .chat-recording-status:not(.hidden) {
        display: inline-flex;
        align-items: center;
    }

    .user-item {
        position: relative;
    }

    .chat-header-content {
        display: flex;
        align-items: center;
        gap: 14px;
        min-width: 0;
    }

    .chat-header-info {
        min-width: 0;
    }

    .chat-header-info h3 {
        margin: 0;
        color: #1f2937;
        font-size: 1rem;
        font-weight: 800;
    }

    .chat-header-info p {
        margin: 4px 0 0;
        color: #64748b;
        font-size: 0.86rem;
    }

    .chat-mobile-back {
        width: 42px;
        height: 42px;
        border: 1px solid #dbe4ee;
        border-radius: 14px;
        background: #ffffff;
        color: #334155;
        display: none;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        box-shadow: 0 10px 18px rgba(15, 23, 42, 0.08);
        transition: transform 0.2s ease, box-shadow 0.2s ease, color 0.2s ease;
    }

    .chat-mobile-back:hover {
        color: #0f8b96;
        transform: translateY(-1px);
        box-shadow: 0 14px 24px rgba(15, 23, 42, 0.1);
    }

    .chat-reply-preview {
        display: none;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 12px 14px;
        margin-bottom: 12px;
        border-radius: 18px;
        background: linear-gradient(135deg, rgba(15, 139, 150, 0.1) 0%, rgba(241, 245, 249, 0.92) 100%);
        border: 1px solid rgba(15, 139, 150, 0.16);
    }

    .chat-reply-preview:not(.hidden) {
        display: flex;
    }

    .chat-reply-preview-body {
        min-width: 0;
        flex: 1;
        padding-inline-start: 12px;
        border-inline-start: 3px solid #0f8b96;
    }

    .chat-reply-preview-title {
        color: #0f172a;
        font-size: 0.8rem;
        font-weight: 800;
    }

    .chat-reply-preview-text {
        margin-top: 4px;
        color: #475569;
        font-size: 0.84rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .chat-reply-preview-close {
        width: 34px;
        height: 34px;
        border: 0;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.9);
        color: #64748b;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .chat-message-shell {
        position: relative;
        max-width: min(82%, 760px);
    }

    .chat-message-menu-trigger {
        width: 34px;
        height: 34px;
        border: 1px solid #dbe4ee;
        border-radius: 12px;
        background: #ffffff;
        color: #64748b;
        display: none;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        box-shadow: 0 10px 18px rgba(15, 23, 42, 0.08);
        transition: background 0.2s ease, color 0.2s ease, transform 0.2s ease;
    }

    .chat-message-menu-trigger:hover {
        background: #f8fafc;
        color: #0f8b96;
        transform: translateY(-1px);
    }

    .chat-message-bubble {
        position: relative;
        overflow: hidden;
    }

    .chat-message-bubble.can-open-menu {
        cursor: context-menu;
    }

    .chat-message-bubble.can-open-menu:hover::after {
        content: '';
        position: absolute;
        inset: 0;
        background: rgba(255, 255, 255, 0.05);
        pointer-events: none;
    }

    .chat-message-bubble.is-deleted {
        background: #e2e8f0 !important;
        color: #64748b !important;
        border: 1px dashed #cbd5e1;
    }

    .chat-message-forwarded {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 8px;
        font-size: 0.72rem;
        font-weight: 800;
        opacity: 0.8;
    }

    .chat-message-reply {
        width: 100%;
        border: 0;
        text-align: inherit;
        margin-bottom: 8px;
        padding: 9px 11px;
        border-radius: 16px;
        background: rgba(255, 255, 255, 0.14);
        border-inline-start: 3px solid rgba(255, 255, 255, 0.78);
    }

    .chat-message-bubble:not([style*="#00838F"]) .chat-message-reply {
        background: rgba(15, 23, 42, 0.05);
        border-inline-start-color: rgba(15, 139, 150, 0.5);
    }

    .chat-message-reply-name {
        font-size: 0.72rem;
        font-weight: 800;
    }

    .chat-message-reply-text {
        margin-top: 3px;
        font-size: 0.78rem;
        opacity: 0.86;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .chat-context-menu {
        position: fixed;
        min-width: 220px;
        padding: 8px;
        border-radius: 18px;
        background: rgba(255, 255, 255, 0.98);
        border: 1px solid rgba(226, 232, 240, 0.95);
        box-shadow: 0 22px 46px rgba(15, 23, 42, 0.18);
        z-index: 1100;
    }

    .chat-context-menu.hidden {
        display: none;
    }

    .chat-context-menu-item {
        width: 100%;
        border: 0;
        background: transparent;
        color: #1e293b;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 14px;
        border-radius: 14px;
        font-size: 0.92rem;
        font-weight: 700;
        text-align: inherit;
        transition: background 0.2s ease, color 0.2s ease;
    }

    .chat-context-menu-item:hover {
        background: #f8fafc;
        color: #0f8b96;
    }

    .chat-context-menu-item.danger {
        color: #dc2626;
    }

    .chat-context-menu-item.danger:hover {
        background: #fef2f2;
        color: #b91c1c;
    }

    .chat-modal-backdrop {
        position: fixed;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(15, 23, 42, 0.42);
        backdrop-filter: blur(8px);
        z-index: 1090;
    }

    .chat-modal-backdrop.hidden {
        display: none;
    }

    .chat-forward-modal {
        width: min(440px, 100%);
        max-height: min(76vh, 700px);
        display: flex;
        flex-direction: column;
        border-radius: 28px;
        background: #ffffff;
        border: 1px solid rgba(226, 232, 240, 0.95);
        box-shadow: 0 28px 58px rgba(15, 23, 42, 0.24);
        overflow: hidden;
    }

    .chat-forward-head {
        padding: 20px 22px 14px;
        border-bottom: 1px solid #e2e8f0;
    }

    .chat-forward-head h3 {
        margin: 0;
        color: #0f172a;
        font-size: 1.1rem;
        font-weight: 800;
    }

    .chat-forward-head p {
        margin: 6px 0 0;
        color: #64748b;
        font-size: 0.88rem;
    }

    .chat-forward-search {
        margin-top: 14px;
    }

    .chat-forward-list {
        flex: 1;
        overflow-y: auto;
        padding: 10px 12px 14px;
    }

    .chat-forward-user {
        width: 100%;
        border: 0;
        background: transparent;
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px;
        border-radius: 18px;
        text-align: inherit;
        transition: background 0.2s ease;
    }

    .chat-forward-user:hover {
        background: #f8fafc;
    }

    .chat-forward-user-name {
        color: #0f172a;
        font-size: 0.94rem;
        font-weight: 800;
    }

    .chat-forward-user-copy {
        min-width: 0;
        flex: 1;
        text-align: inherit;
    }

    .chat-forward-user-email {
        margin-top: 3px;
        color: #64748b;
        font-size: 0.8rem;
    }

    .chat-forward-empty {
        padding: 24px 16px 28px;
        text-align: center;
        color: #94a3b8;
        font-size: 0.9rem;
    }

    .chat-confirm-modal {
        width: min(420px, 100%);
        border-radius: 28px;
        background: #ffffff;
        border: 1px solid rgba(226, 232, 240, 0.95);
        box-shadow: 0 28px 58px rgba(15, 23, 42, 0.24);
        overflow: hidden;
    }

    .chat-confirm-head {
        padding: 20px 22px 14px;
        border-bottom: 1px solid #e2e8f0;
        background:
            radial-gradient(circle at top, rgba(220, 38, 38, 0.08), transparent 56%),
            #ffffff;
    }

    .chat-confirm-head h3 {
        margin: 0;
        color: #0f172a;
        font-size: 1.05rem;
        font-weight: 800;
    }

    .chat-confirm-body {
        padding: 18px 22px 0;
        color: #475569;
        font-size: 0.96rem;
        line-height: 1.8;
    }

    .chat-confirm-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
        padding: 20px 22px 22px;
    }

    .chat-confirm-btn {
        min-width: 108px;
        height: 44px;
        border-radius: 14px;
        border: 1px solid #dbe4ee;
        background: #ffffff;
        color: #475569;
        font-size: 0.92rem;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0 18px;
        transition: transform 0.2s ease, background 0.2s ease, color 0.2s ease, border-color 0.2s ease;
    }

    .chat-confirm-btn:hover {
        transform: translateY(-1px);
        background: #f8fafc;
        color: #0f172a;
    }

    .chat-confirm-btn.primary {
        border-color: transparent;
        background: linear-gradient(135deg, #0f8b96 0%, #0b6470 100%);
        color: #ffffff;
        box-shadow: 0 14px 28px rgba(15, 139, 150, 0.22);
    }

    .chat-confirm-btn.primary:hover {
        background: linear-gradient(135deg, #0f8b96 0%, #0b6470 100%);
        color: #ffffff;
    }

    .chat-confirm-btn.danger {
        border-color: transparent;
        background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
        color: #ffffff;
        box-shadow: 0 14px 28px rgba(220, 38, 38, 0.22);
    }

    .chat-confirm-btn.danger:hover {
        background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
        color: #ffffff;
    }

    .chat-message-highlight {
        animation: chatMessageHighlight 1.2s ease;
    }

    @keyframes chatMessageHighlight {
        0% {
            box-shadow: 0 0 0 0 rgba(45, 212, 191, 0.28);
        }

        50% {
            box-shadow: 0 0 0 8px rgba(45, 212, 191, 0.16);
        }

        100% {
            box-shadow: 0 0 0 0 rgba(45, 212, 191, 0);
        }
    }

    .chat-pulse-dot {
        width: 10px;
        height: 10px;
        border-radius: 999px;
        background: #ef4444;
        box-shadow: 0 0 0 rgba(239, 68, 68, 0.45);
        animation: chatPulse 1.4s infinite;
    }

    @keyframes chatPulse {
        0% {
            box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.45);
        }

        70% {
            box-shadow: 0 0 0 10px rgba(239, 68, 68, 0);
        }

        100% {
            box-shadow: 0 0 0 0 rgba(239, 68, 68, 0);
        }
    }

    @media (max-width: 1024px) and (min-width: 769px) {
        .chat-workspace {
            grid-template-columns: 300px minmax(0, 1fr);
            gap: 18px;
        }
    }

    @media (max-width: 768px) {
        .chat-workspace {
            display: block;
            overflow: hidden;
        }

        .chat-panel,
        .chat-users-panel,
        .chat-main-panel {
            height: 100%;
        }

        .chat-panel {
            border-radius: 26px;
        }

        .chat-main-panel {
            display: none;
        }

        .chat-workspace.mobile-chat-active .chat-users-panel {
            display: none;
        }

        .chat-workspace.mobile-chat-active .chat-main-panel {
            display: flex;
        }

        .chat-users-head {
            padding: 20px 18px 14px;
        }

        .chat-users-head h2 {
            font-size: 1.35rem;
        }

        .chat-users-head p {
            font-size: 0.84rem;
        }

        .chat-search-wrap {
            padding: 12px 16px 14px;
        }

        .chat-search-input {
            min-height: 46px;
            border-radius: 999px;
            font-size: 16px;
        }

        #users-list,
        #messages-container {
            overscroll-behavior: contain;
            -webkit-overflow-scrolling: touch;
        }

        #users-list {
            background: #ffffff;
        }

        .user-item {
            padding: 14px 16px !important;
        }

        #chat-header {
            padding: 14px 16px;
        }

        .chat-mobile-back {
            display: inline-flex;
        }

        .chat-header-content {
            gap: 12px;
        }

        #messages-container {
            padding: 16px 12px 18px;
        }

        .message-item {
            margin-bottom: 10px;
        }

        .message-item > div {
            max-width: 86% !important;
        }

        .chat-message-shell {
            max-width: 86%;
        }

        .chat-composer-wrap {
            padding: 12px 12px calc(12px + env(safe-area-inset-bottom));
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.92) 0%, #ffffff 100%);
        }

        .chat-composer {
            border-radius: 24px;
            padding: 10px;
        }

        #message-input {
            min-height: 44px;
            max-height: 100px;
            font-size: 16px;
        }

        .chat-composer-actions {
            gap: 8px;
            margin-top: 10px;
            flex-wrap: nowrap;
        }

        .chat-message-menu-trigger {
            display: inline-flex;
        }

        .chat-tool-btn {
            width: 42px;
            height: 42px;
            border-radius: 14px;
            background: #ffffff;
            border: 1px solid #dbe4ee;
        }

        .chat-send-btn {
            width: 52px;
            min-width: 52px;
            height: 52px;
            border-radius: 18px;
            padding: 0;
        }

        .chat-send-btn span {
            display: none;
        }

        .chat-recording-status {
            margin-bottom: 10px;
        }

        .chat-context-menu {
            left: 12px !important;
            right: 12px !important;
            bottom: 12px;
            top: auto !important;
            min-width: auto;
            width: auto;
        }

        .chat-modal-backdrop {
            padding: 12px;
            align-items: flex-end;
        }

        .chat-forward-modal {
            width: 100%;
            max-height: min(80vh, 680px);
            border-radius: 26px 26px 0 0;
        }

        .chat-confirm-modal {
            width: 100%;
            border-radius: 26px 26px 0 0;
        }

        .chat-confirm-actions {
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .chat-confirm-btn {
            width: 100%;
        }
    }

    @media (max-width: 480px) {
        .chat-panel {
            border-radius: 22px;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<?php
    $recordingTranslations = match (app()->getLocale()) {
        'ar' => [
            'recording_not_supported' => 'تسجيل الصوت غير مدعوم في هذا المتصفح',
            'recording_started' => 'بدأ تسجيل الرسالة الصوتية',
            'recording_permission_denied' => 'تم رفض الوصول إلى الميكروفون',
            'recording_saved' => 'تمت إضافة الرسالة الصوتية',
        ],
        'fr' => [
            'recording_not_supported' => 'L’enregistrement vocal n’est pas pris en charge dans ce navigateur',
            'recording_started' => 'L’enregistrement vocal a commencé',
            'recording_permission_denied' => 'L’accès au microphone a été refusé',
            'recording_saved' => 'La note vocale a été ajoutée',
        ],
        default => [
            'recording_not_supported' => 'Voice recording is not supported in this browser',
            'recording_started' => 'Recording started',
            'recording_permission_denied' => 'Microphone access was denied',
            'recording_saved' => 'Voice note added',
        ],
    };

    $chatTranslations = array_merge([
        'no_users' => __('messages.no_users'),
        'no_messages' => __('messages.no_messages'),
        'start_conversation' => __('messages.start_conversation'),
        'back_to_chats' => __('messages.back_to_chats'),
        'reply' => __('messages.reply'),
        'forward' => __('messages.forward'),
        'forwarded' => __('messages.forwarded'),
        'delete_for_me' => __('messages.delete_for_me'),
        'delete_for_everyone' => __('messages.delete_for_everyone'),
        'cancel_reply' => __('messages.cancel_reply'),
        'replying_to' => __('messages.replying_to'),
        'deleted_message' => __('messages.deleted_message'),
        'message_unavailable' => __('messages.message_unavailable'),
        'forward_message' => __('messages.forward_message'),
        'select_user_to_forward' => __('messages.select_user_to_forward'),
        'attachment' => __('messages.attachment'),
        'voice_note' => __('messages.voice_note'),
        'you' => __('messages.you'),
        'delete_for_me_confirm' => __('messages.delete_for_me_confirm'),
        'delete_for_everyone_confirm' => __('messages.delete_for_everyone_confirm'),
        'message_deleted_for_me' => __('messages.message_deleted_for_me'),
        'message_deleted_for_everyone' => __('messages.message_deleted_for_everyone'),
        'message_forwarded' => __('messages.message_forwarded'),
        'reply_target_invalid' => __('messages.reply_target_invalid'),
        'message_actions' => __('messages.message_actions'),
        'confirm' => __('messages.confirm'),
        'cancel' => __('messages.cancel'),
        'yes' => __('messages.yes'),
        'no' => __('messages.no'),
    ], $recordingTranslations);

    $contactsLabel = match (app()->getLocale()) {
        'ar' => $users->count() === 0 ? 'لا توجد جهات اتصال حالياً' : 'جهات اتصال متاحة: ' . $users->count(),
        'fr' => $users->count() === 0 ? 'Aucun contact disponible' : 'Contacts disponibles : ' . $users->count(),
        default => $users->count() === 0 ? 'No contacts available' : 'Available contacts: ' . $users->count(),
    };
?>

<div id="chat-workspace" class="chat-workspace">
    <aside class="chat-panel chat-users-panel">
        <div class="chat-users-head">
            <h2><?php echo e(__('navbar.chat')); ?></h2>
            <p><?php echo e($contactsLabel); ?></p>
        </div>

        <div class="chat-search-wrap">
            <input
                type="search"
                id="search-users"
                class="chat-search-input"
                placeholder="<?php echo e(__('messages.search_users')); ?>">
        </div>

        <div id="users-list">
            <div class="flex items-center justify-center py-10 text-sm text-slate-500">
                <i class="fa-solid fa-spinner fa-spin <?php echo e(app()->getLocale() === 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                <span><?php echo e(__('messages.loading')); ?></span>
            </div>
        </div>
    </aside>

    <section class="chat-panel chat-main-panel">
        <div id="empty-state">
            <div class="chat-empty-card">
                <div class="icon">
                    <i class="fa-solid fa-comments"></i>
                </div>
                <h3><?php echo e(__('messages.select_user_to_chat')); ?></h3>
                <p><?php echo e(__('messages.select_user_hint')); ?></p>
            </div>
        </div>

        <div id="chat-area" class="hidden">
            <header id="chat-header"></header>

            <div id="messages-container"></div>

            <div class="chat-composer-wrap">
                <div id="recording-status" class="chat-recording-status hidden">
                    <span class="chat-pulse-dot"></span>
                    <span><?php echo e(app()->getLocale() === 'ar' ? 'جاري تسجيل الرسالة الصوتية' : (app()->getLocale() === 'fr' ? 'Enregistrement vocal en cours' : 'Recording voice note')); ?></span>
                </div>

                <div id="reply-preview" class="chat-reply-preview hidden">
                    <div class="chat-reply-preview-body">
                        <div id="reply-preview-title" class="chat-reply-preview-title"></div>
                        <div id="reply-preview-text" class="chat-reply-preview-text"></div>
                    </div>
                    <button type="button" id="reply-preview-close" class="chat-reply-preview-close" aria-label="<?php echo e(__('messages.cancel_reply')); ?>">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <div id="files-preview" class="hidden mb-3"></div>

                <form id="message-form" class="chat-composer">
                    <input type="file" id="file-input" class="hidden">

                    <textarea
                        id="message-input"
                        rows="1"
                        placeholder="<?php echo e(__('messages.type_message')); ?>"></textarea>

                    <div class="chat-composer-actions">
                        <button
                            type="button"
                            class="chat-tool-btn"
                            onclick="document.getElementById('file-input').click()"
                            title="<?php echo e(__('messages.attach_file')); ?>">
                            <i class="fa-solid fa-paperclip"></i>
                        </button>

                        <button
                            type="button"
                            id="record-btn"
                            class="chat-tool-btn"
                            title="<?php echo e(app()->getLocale() === 'ar' ? 'تسجيل رسالة صوتية' : (app()->getLocale() === 'fr' ? 'Enregistrer une note vocale' : 'Record voice note')); ?>">
                            <i id="record-icon" class="fa-solid fa-microphone"></i>
                        </button>

                        <button type="submit" id="send-btn" class="chat-send-btn" aria-label="<?php echo e(__('messages.send')); ?>">
                            <i class="fa-solid fa-paper-plane"></i>
                            <span><?php echo e(__('messages.send')); ?></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<div id="chat-context-menu" class="chat-context-menu hidden"></div>

<div id="chat-forward-modal" class="chat-modal-backdrop hidden">
    <div class="chat-forward-modal" role="dialog" aria-modal="true" aria-labelledby="chat-forward-title">
        <div class="chat-forward-head">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h3 id="chat-forward-title"><?php echo e(__('messages.forward_message')); ?></h3>
                    <p><?php echo e(__('messages.select_user_to_forward')); ?></p>
                </div>
                <button type="button" id="chat-forward-close" class="chat-reply-preview-close" aria-label="<?php echo e(__('messages.cancel_reply')); ?>">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="chat-forward-search">
                <input
                    type="search"
                    id="chat-forward-search"
                    class="chat-search-input"
                    placeholder="<?php echo e(__('messages.search_users')); ?>">
            </div>
        </div>

        <div id="chat-forward-list" class="chat-forward-list"></div>
    </div>
</div>

<div id="chat-confirm-modal" class="chat-modal-backdrop hidden">
    <div class="chat-confirm-modal" role="dialog" aria-modal="true" aria-labelledby="chat-confirm-title">
        <div class="chat-confirm-head">
            <h3 id="chat-confirm-title"><?php echo e(__('messages.confirm')); ?></h3>
        </div>

        <div class="chat-confirm-body">
            <p id="chat-confirm-message"><?php echo e(__('messages.delete_for_me_confirm')); ?></p>
        </div>

        <div class="chat-confirm-actions">
            <button type="button" id="chat-confirm-cancel" class="chat-confirm-btn">
                <?php echo e(__('messages.cancel')); ?>

            </button>
            <button type="button" id="chat-confirm-submit" class="chat-confirm-btn danger">
                <?php echo e(__('messages.yes')); ?>

            </button>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    window.CHAT_DEBUG = <?php echo e(app()->isLocal() ? 'true' : 'false'); ?>;
    window.currentUserId = <?php echo e((int) auth()->id()); ?>;
    window.csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    window.routes = {
        chatUsers: <?php echo json_encode(route('dashboard.chat.users'), 15, 512) ?>,
        chatMessages: <?php echo json_encode(route('dashboard.chat.messages', ['user' => ':user']), 512) ?>,
        chatSend: <?php echo json_encode(route('dashboard.chat.send'), 15, 512) ?>,
        chatForward: <?php echo json_encode(route('dashboard.chat.forward', ['message' => ':message']), 512) ?>,
        chatDeleteForMe: <?php echo json_encode(route('dashboard.chat.delete-for-me', ['message' => ':message']), 512) ?>,
        chatDeleteForEveryone: <?php echo json_encode(route('dashboard.chat.delete-for-everyone', ['message' => ':message']), 512) ?>,
        chatMarkRead: <?php echo json_encode(route('dashboard.chat.mark-read', ['message' => ':message']), 512) ?>,
        chatUnreadCount: <?php echo json_encode(route('dashboard.chat.unread-count'), 15, 512) ?>,
    };
    window.translations = <?php echo json_encode($chatTranslations, 15, 512) ?>;
</script>
<script src="<?php echo e(asset('js/chat.js')); ?>"></script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon_old\www\HR-Genie\web\resources\views/chat/index.blade.php ENDPATH**/ ?>