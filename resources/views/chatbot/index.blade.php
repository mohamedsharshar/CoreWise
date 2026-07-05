@extends('layouts.chatbot')

@section('title', __('chatbot.page_title'))

@section('content')
<section class="chatbot-shell">
    <div class="chatbot-app" id="chatbot-app">
        <aside class="chatbot-sidebar" id="chatbot-sidebar">
            <div class="chatbot-sidebar-head">
                <button type="button" id="chatbot-new-chat" class="chatbot-new-chat">
                    <i class="fa-solid fa-plus"></i>
                    <span>{{ __('chatbot.new_chat', [], app()->getLocale()) !== 'chatbot.new_chat' ? __('chatbot.new_chat') : 'محادثة جديدة' }}</span>
                </button>
                <button type="button" id="chatbot-close-sidebar" class="chatbot-head-icon-btn chatbot-close-sidebar" aria-label="{{ __('chatbot.close_sidebar') }}">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="chatbot-sidebar-body">
                <p class="chatbot-sidebar-label">اليوم</p>
                <ul id="chatbot-history-list" class="chatbot-history-list"></ul>
            </div>

            <div class="chatbot-sidebar-foot">
                <button type="button" class="chatbot-settings-btn" data-open-chatbot-settings aria-label="{{ __('chatbot.settings') }}">
                    <i class="fa-solid fa-gear"></i>
                    <span>الإعدادات</span>
                </button>
            </div>
        </aside>

        <div class="chatbot-sidebar-backdrop" id="chatbot-sidebar-backdrop"></div>

        <main class="chatbot-main">
            <header class="chatbot-main-top">
                <button type="button" id="chatbot-back-btn" class="chatbot-back-btn" aria-label="{{ __('chatbot.back') }}">
                    <i class="fa-solid fa-arrow-left"></i>
                    <span>{{ __('chatbot.back') }}</span>
                </button>
                <button type="button" id="chatbot-open-sidebar" class="chatbot-open-sidebar" aria-label="{{ __('chatbot.open_sidebar') }}">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <div class="chatbot-main-title">
                    <h1>{{ __('chatbot.brand_name') }}</h1>
                    <span>{{ __('chatbot.subtitle') }}</span>
                </div>
                <button type="button" class="chatbot-open-settings" data-open-chatbot-settings aria-label="{{ __('chatbot.settings') }}">
                    <i class="fa-solid fa-sliders"></i>
                </button>
            </header>

            <div class="chatbot-thread-wrap">
                <div id="rag-chat-thread" class="chatbot-thread">
                    <section id="chatbot-empty-state" class="chatbot-empty-state">
                        <h2>{{ __('chatbot.empty_title') }}</h2>
                        <p>{{ __('chatbot.empty_description') }}</p>
                        <div class="chatbot-suggestions">
                            <button type="button" class="chatbot-suggestion">{{ __('chatbot.suggestion_leave_policy') }}</button>
                            <button type="button" class="chatbot-suggestion">{{ __('chatbot.suggestion_attendance_rules') }}</button>
                            <button type="button" class="chatbot-suggestion">{{ __('chatbot.suggestion_payroll_date') }}</button>
                            <button type="button" class="chatbot-suggestion">{{ __('chatbot.suggestion_onboarding') }}</button>
                        </div>
                    </section>
                </div>
            </div>

            <footer class="chatbot-composer-wrap">
                <div id="chatbot-file-preview" class="chatbot-file-preview hidden">
                    <div class="chatbot-file-info">
                        <i class="fa-solid fa-file"></i>
                        <span id="chatbot-file-name"></span>
                    </div>
                    <div id="chatbot-file-progress" class="chatbot-file-progress hidden">
                        <svg class="circular-chart" viewBox="0 0 36 36">
                            <path class="circle-bg" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                            <path class="circle" id="chatbot-file-progress-value" stroke-dasharray="0, 100" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                        </svg>
                    </div>
                    <button type="button" id="chatbot-file-remove">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
                <form id="rag-chat-form" class="chatbot-composer">
                    <input type="file" id="chatbot-file-input" style="display: none;" accept="application/pdf,.pdf">
                    <button type="button" class="chatbot-attach-btn" id="chatbot-attach-btn">
                        <i class="fa-solid fa-paperclip"></i>
                    </button>
                    <textarea id="rag-chat-input" rows="1" placeholder="{{ __('chatbot.input_placeholder', [], app()->getLocale()) !== 'chatbot.input_placeholder' ? __('chatbot.input_placeholder') : 'اكتب استفسارك هنا...' }}"></textarea>
                    <button type="submit" id="rag-send-btn" class="chatbot-send-btn" aria-label="{{ __('chatbot.send') }}">
                        <i class="fa-solid fa-caret-left"></i>
                    </button>
                    <button type="button" id="rag-stop-btn" class="chatbot-send-btn" style="display: none; background: #64748b; color: #fff;" aria-label="إيقاف الطلب">
                        <i class="fa-solid fa-square" style="font-size: 0.8rem;"></i>
                    </button>
                </form>
                <p class="chatbot-disclaimer">{{ __('chatbot.disclaimer', [], app()->getLocale()) !== 'chatbot.disclaimer' ? __('chatbot.disclaimer') : 'Corewise يعتمد على الذكاء الاصطناعي وقد يخطئ.' }}</p>
            </footer>
        </main>
    </div>

    <div id="chatbot-settings-modal" class="chatbot-settings-modal hidden" aria-hidden="true">
        <div class="chatbot-settings-backdrop" data-close-chatbot-settings></div>
        <div class="chatbot-settings-card" role="dialog" aria-modal="true" aria-labelledby="chatbot-settings-title">
            <div class="chatbot-settings-head">
                <div class="chatbot-settings-copy">
                    <h2 id="chatbot-settings-title">{{ __('chatbot.settings_title') }}</h2>
                    <p>{{ __('chatbot.settings_description') }}</p>
                </div>
                <button type="button" class="chatbot-settings-close" data-close-chatbot-settings aria-label="{{ __('chatbot.close_settings') }}">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="chatbot-settings-body">
                <label class="chatbot-setting-row" for="chatbot-setting-enter-to-send">
                    <span class="chatbot-setting-copy">
                        <strong>{{ __('chatbot.setting_enter_to_send') }}</strong>
                        <small>{{ __('chatbot.setting_enter_to_send_help') }}</small>
                    </span>
                    <span class="chatbot-setting-switch">
                        <input type="checkbox" id="chatbot-setting-enter-to-send">
                        <span></span>
                    </span>
                </label>

                <label class="chatbot-setting-row" for="chatbot-setting-save-history">
                    <span class="chatbot-setting-copy">
                        <strong>{{ __('chatbot.setting_save_history') }}</strong>
                        <small>{{ __('chatbot.setting_save_history_help') }}</small>
                    </span>
                    <span class="chatbot-setting-switch">
                        <input type="checkbox" id="chatbot-setting-save-history">
                        <span></span>
                    </span>
                </label>

                <label class="chatbot-setting-row" for="chatbot-setting-show-pinned-first">
                    <span class="chatbot-setting-copy">
                        <strong>{{ __('chatbot.setting_show_pinned_first') }}</strong>
                        <small>{{ __('chatbot.setting_show_pinned_first_help') }}</small>
                    </span>
                    <span class="chatbot-setting-switch">
                        <input type="checkbox" id="chatbot-setting-show-pinned-first">
                        <span></span>
                    </span>
                </label>
            </div>

            <div class="chatbot-settings-actions">
                <button type="button" id="chatbot-clear-history" class="chatbot-settings-danger">
                    {{ __('chatbot.clear_history') }}
                </button>
                <button type="button" class="chatbot-settings-primary" data-close-chatbot-settings>
                    {{ __('chatbot.close_settings') }}
                </button>
            </div>
        </div>
    </div>
</section>

<style>
    .chatbot-shell {
        --chatbot-bg: #d3e6ea;
        --chatbot-surface: #c7dfe4;
        --chatbot-border: rgba(6, 82, 92, 0.24);
        --chatbot-text: #ecf4f6;
        --chatbot-muted: #d2e5e9;
        --chatbot-primary: #0f7f8d;
        --chatbot-primary-dark: #09626e;
        --chatbot-accent: #f7c600;
        --chatbot-sidebar-bg: #d7e4e7;
        --chatbot-sidebar-text: #0f5f69;
        --chatbot-sidebar-muted: #477983;
        min-height: 100vh;
        background: linear-gradient(180deg, #d9ecef 0%, #cfe4e8 100%);
        padding: 0;
    }

    .chatbot-app {
        max-width: 100%;
        margin: 0;
        min-height: 100vh;
        height: 100vh;
        display: grid;
        grid-template-columns: 280px minmax(0, 1fr);
        background: var(--chatbot-surface);
        border: 0;
        border-radius: 0;
        overflow: hidden;
        box-shadow: none;
        position: relative;
    }

    .chatbot-sidebar {
        background: linear-gradient(180deg, var(--chatbot-sidebar-bg) 0%, #cfe0e4 100%);
        color: var(--chatbot-sidebar-text);
        display: flex;
        flex-direction: column;
        border-inline-end: 1px solid rgba(9, 76, 86, 0.2);
        min-height: 100%;
        z-index: 8;
    }

    .chatbot-sidebar-head {
        padding: 14px;
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .chatbot-head-icon-btn {
        width: 38px;
        height: 38px;
        border: 0;
        border-radius: 10px;
        background: rgba(8, 118, 133, 0.14);
        color: #0f7d8d;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: background 0.2s ease, transform 0.2s ease;
    }

    .chatbot-head-icon-btn:hover {
        background: rgba(8, 118, 133, 0.22);
        transform: translateY(-1px);
    }

    .chatbot-new-chat {
        flex: 1;
        border: 1px solid rgba(9, 108, 122, 0.42);
        background: linear-gradient(180deg, #0f8ea0 0%, #0c7d90 100%);
        color: #f5fbfc;
        border-radius: 11px;
        padding: 10px 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        font-size: 0.95rem;
        font-weight: 700;
        transition: background 0.2s ease, transform 0.2s ease;
    }

    .chatbot-new-chat:hover {
        background: linear-gradient(180deg, #118ea0 0%, #0a7484 100%);
        transform: translateY(-1px);
    }

    .chatbot-close-sidebar {
        display: none;
    }

    .chatbot-sidebar-body {
        padding: 10px;
        overflow-y: auto;
        flex: 1;
    }

    .chatbot-sidebar-label {
        margin: 4px 8px 10px;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: var(--chatbot-sidebar-muted);
        font-weight: 700;
        font-size: 0.72rem;
    }

    .chatbot-history-list {
        list-style: none;
        margin: 0;
        padding: 0;
        display: grid;
        gap: 4px;
    }

    .chatbot-history-empty {
        padding: 10px 12px;
        color: #4b7f88;
        font-size: 0.86rem;
    }

    .chatbot-history-item {
        list-style: none;
    }

    .chatbot-history-row {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto auto;
        gap: 4px;
        align-items: center;
    }

    .chatbot-history-delete {
        width: 34px;
        height: 34px;
        border: 0;
        border-radius: 10px;
        background: transparent;
        color: #d15c5c;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: background 0.2s ease, color 0.2s ease, transform 0.2s ease;
    }

    .chatbot-history-delete:hover {
        background: rgba(209, 92, 92, 0.14);
        color: #a83d3d;
        transform: translateY(-1px);
    }

    .chatbot-history-select {
        width: 100%;
        border: 0;
        border-radius: 10px;
        background: transparent;
        color: #0e6672;
        text-align: start;
        font-size: 0.9rem;
        line-height: 1.35;
        padding: 10px 12px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .chatbot-history-select:hover {
        background: rgba(21, 120, 135, 0.12);
    }

    .chatbot-history-select.active {
        background: rgba(16, 109, 123, 0.2);
        color: #0c5d69;
        font-weight: 800;
    }

    .chatbot-history-pin {
        width: 34px;
        height: 34px;
        border: 0;
        border-radius: 10px;
        background: transparent;
        color: #6a8e95;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: background 0.2s ease, color 0.2s ease, transform 0.2s ease;
    }

    .chatbot-history-pin:hover {
        background: rgba(15, 127, 141, 0.14);
        color: #0c6874;
        transform: translateY(-1px);
    }

    .chatbot-history-pin.is-pinned {
        background: rgba(15, 127, 141, 0.16);
        color: #0c6874;
    }

    .chatbot-sidebar-foot {
        border-top: 1px solid rgba(8, 87, 98, 0.2);
        padding: 12px 14px 16px;
        background: linear-gradient(180deg, #118ea1 0%, #0c7889 100%);
    }

    .chatbot-sidebar-foot p {
        margin: 0;
        font-size: 0.9rem;
        font-weight: 700;
        color: #eef7f8;
    }

    .chatbot-sidebar-foot small {
        display: block;
        margin-top: 3px;
        color: #d8ecef;
        font-size: 0.77rem;
    }

    .chatbot-sidebar-backdrop {
        display: none;
    }

    .chatbot-main {
        min-height: 100%;
        display: grid;
        grid-template-rows: auto minmax(0, 1fr) auto;
        background: linear-gradient(180deg, #1b8e9c 0%, #166772 90%);
    }

    .chatbot-main-top {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 14px 18px;
        border-bottom: 1px solid rgba(222, 240, 244, 0.18);
        background: rgba(10, 92, 104, 0.48);
        backdrop-filter: blur(6px);
        position: sticky;
        top: 0;
        z-index: 5;
    }

    .chatbot-back-btn {
        height: 38px;
        border-radius: 10px;
        border: 1px solid rgba(226, 240, 243, 0.36);
        background: rgba(255, 255, 255, 0.1);
        color: #f1f8f9;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        justify-content: center;
        padding: 0 12px;
        font-size: 0.9rem;
        font-weight: 700;
    }

    [dir="rtl"] .chatbot-back-btn i {
        transform: rotate(180deg);
    }

    .chatbot-open-sidebar {
        width: 38px;
        height: 38px;
        border: 1px solid rgba(226, 240, 243, 0.36);
        background: rgba(255, 255, 255, 0.1);
        color: #f1f8f9;
        border-radius: 10px;
        display: none;
        align-items: center;
        justify-content: center;
    }

    .chatbot-open-settings {
        width: 38px;
        height: 38px;
        border: 1px solid rgba(226, 240, 243, 0.36);
        background: rgba(255, 255, 255, 0.1);
        color: #f1f8f9;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .chatbot-open-settings:hover,
    .chatbot-open-sidebar:hover,
    .chatbot-back-btn:hover {
        background: rgba(255, 255, 255, 0.16);
    }

    .chatbot-main-title {
        flex: 1;
        min-width: 0;
    }

    .chatbot-main-title h1 {
        margin: 0;
        color: #eef7f8;
        font-size: 1rem;
        font-weight: 800;
    }

    .chatbot-main-title span {
        color: #d7ebee;
        font-size: 0.82rem;
    }

    .chatbot-thread-wrap {
        overflow-y: auto;
        padding: 12px 0 20px;
    }

    .chatbot-thread {
        width: min(920px, calc(100% - 24px));
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .chatbot-empty-state {
        margin: 48px auto 0;
        width: min(760px, 100%);
        text-align: center;
        color: #f0f7f8;
    }

    .chatbot-empty-state h2 {
        margin: 0;
        font-size: clamp(1.7rem, 2.4vw, 2.4rem);
        font-weight: 800;
    }

    .chatbot-empty-state p {
        margin: 10px 0 0;
        color: #d8ebee;
        font-size: 1rem;
    }

    .chatbot-suggestions {
        margin-top: 24px;
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }

    .chatbot-suggestion {
        border: 1px solid rgba(219, 238, 241, 0.28);
        background: rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        color: #eef7f8;
        font-size: 0.92rem;
        font-weight: 600;
        padding: 12px 14px;
        text-align: start;
    }

    .chatbot-suggestion:hover {
        border-color: rgba(255, 255, 255, 0.44);
        background: rgba(255, 255, 255, 0.17);
    }

    .chatbot-message {
        display: flex;
    }

    .bubble-wrap {
        display: flex;
        flex-direction: column;
        max-width: min(82%, 760px);
        width: 100%;
    }

    .chatbot-message.user .bubble-wrap {
        align-items: flex-end;
    }

    .chatbot-message.assistant .bubble-wrap {
        align-items: flex-start;
    }

    .chatbot-message .bubble {
        border-radius: 16px;
        padding: 12px 14px;
        line-height: 1.5;
        font-size: 0.98rem;
        white-space: pre-wrap;
        word-wrap: break-word;
        border: 1px solid rgba(213, 232, 236, 0.3);
    }

    .chatbot-message-actions {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-top: 4px;
        opacity: 0;
        transition: opacity 0.2s ease;
    }

    .chatbot-message:hover .chatbot-message-actions {
        opacity: 1;
    }

    .chatbot-msg-action-btn {
        background: transparent;
        border: none;
        color: #8faeb3;
        cursor: pointer;
        font-size: 0.85rem;
        padding: 4px 6px;
        border-radius: 4px;
        transition: color 0.2s, background 0.2s;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .chatbot-msg-action-btn:hover {
        background: rgba(0, 0, 0, 0.05);
        color: #0d7e8c;
    }

    .chatbot-message.user {
        justify-content: flex-end;
    }

    .chatbot-message.user .bubble {
        background: linear-gradient(180deg, #0f8fa2 0%, #0b6f7f 100%);
        color: #fff;
        border-color: transparent;
        border-bottom-right-radius: 8px;
    }

    .chatbot-message.assistant {
        justify-content: flex-start;
    }

    .chatbot-message.assistant .bubble {
        background: rgba(206, 225, 230, 0.95);
        color: #15454f;
        border-bottom-left-radius: 8px;
    }

    .chatbot-composer-wrap {
        border-top: 1px solid rgba(218, 237, 241, 0.2);
        background: rgba(9, 88, 99, 0.5);
        padding: 14px 18px 16px;
    }

    .chatbot-composer {
        width: min(920px, 100%);
        margin: 0 auto;
        border: 1px solid rgba(217, 236, 240, 0.26);
        background: #b8ced4;
        border-radius: 18px;
        padding: 10px 12px 8px;
    }

    .chatbot-composer textarea {
        width: 100%;
        border: 0 !important;
        resize: none;
        min-height: 44px;
        max-height: 160px;
        font-size: 1rem;
        color: #184b54;
        line-height: 1.45;
        background: transparent !important;
        outline: none !important;
        box-shadow: none !important;
        -webkit-box-shadow: none !important;
        outline-offset: 0 !important;
        appearance: none;
        -webkit-appearance: none;
        --tw-ring-shadow: 0 0 #0000 !important;
        --tw-ring-offset-shadow: 0 0 #0000 !important;
        --tw-shadow: 0 0 #0000 !important;
    }

    .chatbot-composer textarea:focus,
    .chatbot-composer textarea:focus-visible,
    .chatbot-composer textarea:active {
        outline: none !important;
        box-shadow: none !important;
        -webkit-box-shadow: none !important;
        outline-offset: 0 !important;
        border: 0 !important;
        --tw-ring-shadow: 0 0 #0000 !important;
        --tw-ring-offset-shadow: 0 0 #0000 !important;
        --tw-shadow: 0 0 #0000 !important;
    }

    .chatbot-composer:focus-within {
        border-color: #0a6270 !important;
        box-shadow: 0 6px 24px rgba(13, 126, 140, 0.15) !important;
    }

    .chatbot-composer textarea::placeholder {
        color: rgba(24, 75, 84, 0.58);
    }

    .chatbot-composer-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .chatbot-attach-btn {
        border: 0;
        background: transparent;
        color: #0d7585;
        font-size: 0.88rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px;
    }

    .chatbot-send-btn {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        border: 0;
        background: var(--chatbot-accent);
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 8px 16px rgba(247, 198, 0, 0.35);
    }

    .chatbot-send-btn:hover {
        transform: translateY(-1px);
    }

    .chatbot-disclaimer {
        width: min(920px, 100%);
        margin: 8px auto 0;
        color: #d2e8eb;
        text-align: center;
        font-size: 0.76rem;
    }

    .chatbot-settings-modal.hidden {
        display: none;
    }

    .chatbot-settings-modal {
        position: fixed;
        inset: 0;
        z-index: 40;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 18px;
    }

    .chatbot-settings-backdrop {
        position: absolute;
        inset: 0;
        background: rgba(6, 21, 26, 0.58);
    }

    .chatbot-settings-card {
        position: relative;
        width: min(560px, 100%);
        border-radius: 20px;
        background: linear-gradient(180deg, #eef5f6 0%, #e0ecef 100%);
        box-shadow: 0 24px 48px rgba(6, 36, 42, 0.3);
        overflow: hidden;
        border: 1px solid rgba(12, 101, 112, 0.14);
    }

    .chatbot-settings-head {
        padding: 18px 20px;
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        border-bottom: 1px solid rgba(10, 96, 106, 0.12);
    }

    .chatbot-settings-copy h2 {
        margin: 0;
        color: #124f58;
        font-size: 1.1rem;
        font-weight: 800;
    }

    .chatbot-settings-copy p {
        margin: 6px 0 0;
        color: #567c83;
        font-size: 0.9rem;
        line-height: 1.5;
    }

    .chatbot-settings-close {
        width: 38px;
        height: 38px;
        border: 0;
        border-radius: 10px;
        background: rgba(9, 113, 126, 0.1);
        color: #0d6f7d;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .chatbot-settings-body {
        padding: 12px 20px 6px;
        display: grid;
        gap: 12px;
    }

    .chatbot-setting-row {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto;
        gap: 14px;
        align-items: center;
        border: 1px solid rgba(12, 101, 112, 0.12);
        border-radius: 16px;
        padding: 14px 16px;
        background: rgba(255, 255, 255, 0.55);
    }

    .chatbot-setting-row .chatbot-setting-copy strong {
        display: block;
        color: #104b54;
        font-size: 0.95rem;
        font-weight: 800;
    }

    .chatbot-setting-row .chatbot-setting-copy small {
        display: block;
        margin-top: 4px;
        color: #5d8087;
        font-size: 0.83rem;
        line-height: 1.45;
    }

    .chatbot-setting-switch {
        position: relative;
        width: 52px;
        height: 30px;
        display: inline-flex;
    }

    .chatbot-setting-switch input {
        position: absolute;
        inset: 0;
        opacity: 0;
        cursor: pointer;
    }

    .chatbot-setting-switch span {
        width: 100%;
        height: 100%;
        border-radius: 999px;
        background: #b8cfd4;
        position: relative;
        transition: background 0.2s ease;
    }

    .chatbot-setting-switch span::after {
        content: "";
        position: absolute;
        top: 3px;
        left: 3px;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: #fff;
        box-shadow: 0 4px 10px rgba(5, 35, 40, 0.18);
        transition: transform 0.2s ease;
    }

    .chatbot-setting-switch input:checked + span {
        background: linear-gradient(180deg, #118ea1 0%, #0c7889 100%);
    }

    .chatbot-setting-switch input:checked + span::after {
        transform: translateX(22px);
    }

    .chatbot-settings-actions {
        padding: 16px 20px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .chatbot-settings-primary,
    .chatbot-settings-danger {
        border: 0;
        border-radius: 12px;
        padding: 10px 14px;
        font-size: 0.9rem;
        font-weight: 800;
    }

    .chatbot-settings-primary {
        background: linear-gradient(180deg, #0f8ea0 0%, #0c7d90 100%);
        color: #f5fbfc;
    }

    .chatbot-settings-danger {
        background: rgba(190, 56, 56, 0.08);
        color: #a63b3b;
    }

    @media (max-width: 1100px) {
        .chatbot-app {
            grid-template-columns: minmax(0, 1fr);
        }

        .chatbot-sidebar {
            position: absolute;
            top: 0;
            left: 0;
            width: min(320px, calc(100% - 32px));
            height: 100%;
            transform: translateX(-110%);
            transition: transform 0.24s ease;
        }

        [dir="rtl"] .chatbot-sidebar {
            left: auto;
            right: 0;
            transform: translateX(110%);
        }

        .chatbot-app.sidebar-open .chatbot-sidebar {
            transform: translateX(0);
        }

        .chatbot-open-sidebar,
        .chatbot-close-sidebar {
            display: inline-flex;
        }

        .chatbot-sidebar-backdrop {
            position: absolute;
            inset: 0;
            background: rgba(8, 22, 26, 0.45);
            z-index: 7;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.2s ease;
            display: block;
        }

        .chatbot-app.sidebar-open .chatbot-sidebar-backdrop {
            opacity: 1;
            pointer-events: auto;
        }
    }

    @media (max-width: 680px) {
        .chatbot-shell {
            padding: 0;
        }

        .chatbot-app {
            min-height: 100vh;
            height: 100vh;
            border-radius: 0;
        }

        .chatbot-thread {
            width: calc(100% - 16px);
        }

        .chatbot-suggestions {
            grid-template-columns: 1fr;
        }

        .chatbot-main-top {
            padding-inline: 10px;
            gap: 6px;
        }

        .chatbot-composer-wrap {
            padding-inline: 10px;
        }

        .chatbot-back-btn span {
            display: none;
        }

        .chatbot-back-btn {
            width: 38px;
            padding: 0;
        }

        .bubble-wrap {
            max-width: 92%;
        }

        .chatbot-message .bubble {
            font-size: 0.94rem;
        }

        .chatbot-message-actions {
            opacity: 1; /* Always visible on mobile */
        }

        .chatbot-settings-actions {
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .chatbot-setting-row {
            grid-template-columns: 1fr;
        }
    }

    .chatbot-file-preview {
        width: min(920px, 100%);
        margin: 0 auto 8px;
        background: rgba(255, 255, 255, 0.4);
        border: 1px solid rgba(13, 126, 140, 0.2);
        border-radius: 12px;
        padding: 8px 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .chatbot-file-preview.hidden {
        display: none;
    }
    .chatbot-file-info {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #0f7f8d;
        font-size: 0.9rem;
        font-weight: 600;
        overflow: hidden;
    }
    .chatbot-file-info span {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    #chatbot-file-remove {
        background: transparent;
        border: none;
        color: #0f7f8d;
        cursor: pointer;
        padding: 4px;
        border-radius: 4px;
    }
    #chatbot-file-remove:hover {
        background: rgba(15, 127, 141, 0.1);
    }
</style>

@php
    $chatbotI18n = [
        'newChat' => __('chatbot.new_chat'),
        'historyEmpty' => __('chatbot.history_empty'),
        'thinking' => __('chatbot.typing', [], app()->getLocale()) !== 'chatbot.typing' ? __('chatbot.typing') : '... جاري التفكير',
        'pinChat' => __('chatbot.pin_chat'),
        'unpinChat' => __('chatbot.unpin_chat'),
        'pinLimitReached' => __('chatbot.pin_limit_reached'),
        'clearHistoryConfirm' => __('chatbot.clear_history_confirm'),
        'requestFailed' => __('chatbot.request_failed', [], app()->getLocale()) !== 'chatbot.request_failed'
            ? __('chatbot.request_failed')
            : 'حصل خطأ أثناء الاتصال بالمساعد. حاول مرة تانية.',
    ];
    $chatbotStorageKey = 'Corewise-chatbot-history:' . (string) auth()->id();
    $chatbotEndpoint = route('chatbot.message');
@endphp

<script>
    (() => {
        const i18n = {{ \Illuminate\Support\Js::from($chatbotI18n) }};
        const storageKey = {{ \Illuminate\Support\Js::from($chatbotStorageKey) }};
        const settingsStorageKey = `${storageKey}:settings`;
        const chatbotEndpoint = {{ \Illuminate\Support\Js::from($chatbotEndpoint) }};
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

        const app = document.getElementById('chatbot-app');
        const thread = document.getElementById('rag-chat-thread');
        const emptyState = document.getElementById('chatbot-empty-state');
        const form = document.getElementById('rag-chat-form');
        const input = document.getElementById('rag-chat-input');
        const sendBtn = document.getElementById('rag-send-btn');
        const newChatBtn = document.getElementById('chatbot-new-chat');
        const historyList = document.getElementById('chatbot-history-list');
        const openSidebarBtn = document.getElementById('chatbot-open-sidebar');
        const closeSidebarBtn = document.getElementById('chatbot-close-sidebar');
        const sidebarBackdrop = document.getElementById('chatbot-sidebar-backdrop');
        const backBtn = document.getElementById('chatbot-back-btn');
        const suggestionButtons = document.querySelectorAll('.chatbot-suggestion');
        const openSettingsButtons = document.querySelectorAll('[data-open-chatbot-settings]');
        const closeSettingsButtons = document.querySelectorAll('[data-close-chatbot-settings]');
        const settingsModal = document.getElementById('chatbot-settings-modal');
        const clearHistoryBtn = document.getElementById('chatbot-clear-history');
        const enterToSendInput = document.getElementById('chatbot-setting-enter-to-send');
        const saveHistoryInput = document.getElementById('chatbot-setting-save-history');
        const showPinnedFirstInput = document.getElementById('chatbot-setting-show-pinned-first');
        const stopBtn = document.getElementById('rag-stop-btn');
        const fileInput = document.getElementById('chatbot-file-input');
        const attachBtn = document.getElementById('chatbot-attach-btn');
        const filePreview = document.getElementById('chatbot-file-preview');
        const fileName = document.getElementById('chatbot-file-name');
        const fileRemove = document.getElementById('chatbot-file-remove');
        const fileProgress = document.getElementById('chatbot-file-progress');
        const fileProgressValue = document.getElementById('chatbot-file-progress-value');

        let isSending = false;
        let isUploading = false;
        let activeRequestController = null;
        let uploadedFileSummary = null;
        let selectedFile = null;
        const uploadEndpoint = '{{ route("chatbot.upload_temp") }}';

        let chats = [];
        let activeChatId = null;
        let chatSequence = 0;
        let settings = {
            enterToSend: true,
            saveHistory: true,
            showPinnedFirst: true,
        };

        const isStorageAvailable = (() => {
            try {
                const testKey = `${storageKey}:test`;
                window.localStorage.setItem(testKey, '1');
                window.localStorage.removeItem(testKey);
                return true;
            } catch (error) {
                return false;
            }
        })();

        const openSidebar = () => app?.classList.add('sidebar-open');
        const closeSidebar = () => app?.classList.remove('sidebar-open');

        const createChatId = () => `chat-${Date.now()}-${++chatSequence}`;

        const cropTitle = (value) => {
            const text = (value || '').trim();
            if (!text) {
                return i18n.newChat;
            }
            return text.length > 48 ? `${text.slice(0, 48)}...` : text;
        };

        const normalizeMessage = (message) => {
            if (!message || typeof message !== 'object') {
                return null;
            }

            const role = message.role === 'assistant' ? 'assistant' : 'user';
            const text = typeof message.text === 'string' ? message.text.trim() : '';

            if (!text) {
                return null;
            }

            return { role, text };
        };

        const normalizeChat = (chat) => {
            if (!chat || typeof chat !== 'object') {
                return null;
            }

            const id = typeof chat.id === 'string' && chat.id ? chat.id : createChatId();
            const title = cropTitle(typeof chat.title === 'string' ? chat.title : i18n.newChat);
            const messages = Array.isArray(chat.messages)
                ? chat.messages.map(normalizeMessage).filter(Boolean)
                : [];

            return {
                id,
                title,
                messages,
                pinned: chat.pinned === true,
            };
        };

        const normalizeSettings = (value) => ({
            enterToSend: value?.enterToSend !== false,
            saveHistory: value?.saveHistory !== false,
            showPinnedFirst: value?.showPinnedFirst !== false,
        });

        const syncSettingsInputs = () => {
            if (enterToSendInput) {
                enterToSendInput.checked = settings.enterToSend;
            }

            if (saveHistoryInput) {
                saveHistoryInput.checked = settings.saveHistory;
            }

            if (showPinnedFirstInput) {
                showPinnedFirstInput.checked = settings.showPinnedFirst;
            }
        };

        const persistSettings = () => {
            if (!isStorageAvailable) {
                return;
            }

            try {
                window.localStorage.setItem(settingsStorageKey, JSON.stringify(settings));
            } catch (error) {
                // Ignore write failures (quota/private mode).
            }
        };

        const hydrateSettingsFromStorage = () => {
            if (!isStorageAvailable) {
                return;
            }

            try {
                const raw = window.localStorage.getItem(settingsStorageKey);
                if (!raw) {
                    return;
                }

                settings = normalizeSettings(JSON.parse(raw));
            } catch (error) {
                settings = normalizeSettings(null);
            }
        };

        const persistChats = () => {
            if (!isStorageAvailable) {
                return;
            }

            try {
                if (!settings.saveHistory) {
                    window.localStorage.removeItem(storageKey);
                    return;
                }

                window.localStorage.setItem(storageKey, JSON.stringify({ chats, activeChatId }));
            } catch (error) {
                // Ignore write failures (quota/private mode).
            }
        };

        const hydrateChatsFromStorage = () => {
            if (!isStorageAvailable || !settings.saveHistory) {
                return false;
            }

            try {
                const raw = window.localStorage.getItem(storageKey);
                if (!raw) {
                    return false;
                }

                const payload = JSON.parse(raw);
                if (!payload || !Array.isArray(payload.chats)) {
                    return false;
                }

                chats = payload.chats.map(normalizeChat).filter(Boolean);

                if (chats.length === 0) {
                    return false;
                }

                activeChatId = typeof payload.activeChatId === 'string' ? payload.activeChatId : null;

                if (!chats.some((chat) => chat.id === activeChatId)) {
                    activeChatId = chats[0].id;
                }

                return true;
            } catch (error) {
                return false;
            }
        };

        const createChatSession = (title = i18n.newChat) => ({
            id: createChatId(),
            title: cropTitle(title),
            messages: [],
            pinned: false,
        });

        const getActiveChat = () => chats.find((chat) => chat.id === activeChatId) || null;

        const countPinnedChats = () => chats.filter((chat) => chat.pinned).length;

        const getChatsForDisplay = () => {
            if (!settings.showPinnedFirst) {
                return chats;
            }

            const pinnedChats = chats.filter((chat) => chat.pinned);
            const regularChats = chats.filter((chat) => !chat.pinned);

            return [...pinnedChats, ...regularChats];
        };

        const renderHistory = () => {
            if (!historyList) {
                return;
            }

            historyList.innerHTML = '';

            if (chats.length === 0) {
                const emptyItem = document.createElement('li');
                emptyItem.className = 'chatbot-history-empty';
                emptyItem.textContent = i18n.historyEmpty;
                historyList.appendChild(emptyItem);
                return;
            }

            getChatsForDisplay().forEach((chat) => {
                const item = document.createElement('li');
                item.className = 'chatbot-history-item';

                const row = document.createElement('div');
                row.className = 'chatbot-history-row';

                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'chatbot-history-select';
                button.setAttribute('data-chat-id', chat.id);
                button.textContent = chat.title;
                button.title = chat.title;

                if (chat.id === activeChatId) {
                    button.classList.add('active');
                }

                const pinButton = document.createElement('button');
                pinButton.type = 'button';
                pinButton.className = `chatbot-history-pin${chat.pinned ? ' is-pinned' : ''}`;
                pinButton.setAttribute('data-pin-chat-id', chat.id);
                pinButton.setAttribute('aria-label', chat.pinned ? i18n.unpinChat : i18n.pinChat);
                pinButton.title = chat.pinned ? i18n.unpinChat : i18n.pinChat;
                pinButton.innerHTML = '<i class="fa-solid fa-thumbtack"></i>';

                const deleteButton = document.createElement('button');
                deleteButton.type = 'button';
                deleteButton.className = 'chatbot-history-delete';
                deleteButton.setAttribute('data-delete-chat-id', chat.id);
                deleteButton.title = 'حذف المحادثة';
                deleteButton.innerHTML = '<i class="fa-regular fa-trash-can"></i>';

                row.appendChild(button);
                row.appendChild(pinButton);
                row.appendChild(deleteButton);
                item.appendChild(row);
                historyList.appendChild(item);
            });
        };

        const createMessage = (text, role, messageObj) => {
            const row = document.createElement('article');
            row.className = `chatbot-message ${role}`;

            const avatar = document.createElement('div');
            avatar.className = 'chatbot-avatar';
            if (role === 'assistant') {
                avatar.innerHTML = '<i class="fa-solid fa-robot"></i>';
            } else {
                avatar.textContent = 'أنا';
            }

            const bubbleWrap = document.createElement('div');
            bubbleWrap.className = 'bubble-wrap';

            const bubble = document.createElement('div');
            bubble.className = 'bubble';
            
            if (role === 'user') {
                const match = text.match(/^\[ملف مرفق: (.*?)\]\n\n([\s\S]*)$/);
                if (match) {
                    const fileNameText = match[1];
                    const msgText = match[2];
                    
                    const fileWidget = document.createElement('div');
                    fileWidget.className = 'chatbot-msg-file-widget';
                    fileWidget.innerHTML = `<i class="fa-solid fa-file-pdf"></i><span>${fileNameText}</span>`;
                    bubble.appendChild(fileWidget);
                    
                    if (msgText.trim()) {
                        const msgSpan = document.createElement('div');
                        msgSpan.textContent = msgText;
                        bubble.appendChild(msgSpan);
                    }
                } else {
                    bubble.textContent = text;
                }
            } else {
                const textSpan = document.createElement('div');
                textSpan.textContent = text;
                bubble.appendChild(textSpan);
                
                if (messageObj && messageObj.sources && messageObj.sources.length > 0) {
                    const uniqueCategories = new Set();
                    messageObj.sources.forEach(source => {
                        if (source.metadata && source.metadata.category) {
                            uniqueCategories.add(source.metadata.category);
                        }
                    });
                    
                    if (uniqueCategories.size > 0) {
                        const sourcesContainer = document.createElement('div');
                        sourcesContainer.className = 'chatbot-sources-container';
                        sourcesContainer.style.marginTop = '10px';
                        
                        uniqueCategories.forEach(category => {
                            const badge = document.createElement('span');
                            badge.className = 'chatbot-source-badge';
                            badge.textContent = `المصدر: ${category}`;
                            badge.style.display = 'inline-block';
                            badge.style.backgroundColor = 'rgba(15, 127, 141, 0.15)';
                            badge.style.color = '#0f7f8d';
                            badge.style.padding = '4px 8px';
                            badge.style.borderRadius = '6px';
                            badge.style.fontSize = '0.8rem';
                            badge.style.fontWeight = '600';
                            badge.style.marginRight = '6px';
                            badge.style.marginBottom = '6px';
                            sourcesContainer.appendChild(badge);
                        });
                        
                        bubble.appendChild(sourcesContainer);
                    }
                }
            }

            const actions = document.createElement('div');
            actions.className = 'chatbot-message-actions';

            if (role === 'user') {
                const editBtn = document.createElement('button');
                editBtn.type = 'button';
                editBtn.className = 'chatbot-msg-action-btn';
                editBtn.innerHTML = '<i class="fa-solid fa-pen"></i>';
                editBtn.title = 'تعديل';
                editBtn.onclick = () => {
                    const input = document.getElementById('rag-chat-input');
                    if (input) {
                        input.value = text;
                        input.focus();
                        input.dispatchEvent(new Event('input'));
                    }
                };
                actions.appendChild(editBtn);
            }

            const copyBtn = document.createElement('button');
            copyBtn.type = 'button';
            copyBtn.className = 'chatbot-msg-action-btn';
            copyBtn.innerHTML = '<i class="fa-regular fa-copy"></i>';
            copyBtn.title = 'نسخ';
            copyBtn.onclick = () => {
                navigator.clipboard.writeText(text).then(() => {
                    const icon = copyBtn.querySelector('i');
                    icon.className = 'fa-solid fa-check';
                    setTimeout(() => {
                        icon.className = 'fa-regular fa-copy';
                    }, 2000);
                }).catch(err => {
                    console.error('Failed to copy: ', err);
                });
            };
            actions.appendChild(copyBtn);

            bubbleWrap.appendChild(bubble);
            bubbleWrap.appendChild(actions);

            row.appendChild(avatar);
            row.appendChild(bubbleWrap);
            return row;
        };

        const renderThread = () => {
            if (!thread) {
                return;
            }

            const activeChat = getActiveChat();
            thread.innerHTML = '';

            if (!activeChat || activeChat.messages.length === 0) {
                if (emptyState) {
                    thread.appendChild(emptyState);
                }
                return;
            }

            activeChat.messages.forEach((message) => {
                thread.appendChild(createMessage(message.text, message.role, message));
            });

            scrollThreadToBottom();
        };

        const scrollThreadToBottom = () => {
            const wrap = thread?.parentElement;
            if (wrap) {
                wrap.scrollTop = wrap.scrollHeight;
            }
        };

        const moveChatToTop = (chatId) => {
            const index = chats.findIndex((chat) => chat.id === chatId);
            if (index <= 0) {
                return;
            }

            const [chat] = chats.splice(index, 1);
            chats.unshift(chat);
        };

        const openSettings = () => {
            syncSettingsInputs();
            settingsModal?.classList.remove('hidden');
            document.documentElement.style.overflow = 'hidden';
            closeSidebar();
        };

        const closeSettings = () => {
            settingsModal?.classList.add('hidden');
            document.documentElement.style.overflow = '';
        };

        const toggleChatPin = (chatId) => {
            const chat = chats.find((item) => item.id === chatId);
            if (!chat) {
                return;
            }

            if (!chat.pinned && countPinnedChats() >= 3) {
                showToast(i18n.pinLimitReached, 'warning');
                return;
            }

            chat.pinned = !chat.pinned;

            if (chat.pinned) {
                moveChatToTop(chat.id);
            }

            persistChats();
            renderHistory();
        };

        const startNewChat = ({ focusInput = true, closeMobileSidebar = true } = {}) => {
            const newChat = createChatSession();
            chats.unshift(newChat);
            chats = chats.slice(0, 50);
            activeChatId = newChat.id;
            persistChats();
            renderHistory();
            renderThread();

            if (input) {
                input.value = '';
                input.style.height = '';
                if (focusInput) {
                    input.focus();
                }
            }

            if (closeMobileSidebar) {
                closeSidebar();
            }
        };

        const appendMessageToActiveChat = (message, role) => {
            const activeChat = getActiveChat();
            if (!activeChat) {
                return;
            }

            const cleanedMessage = (message || '').trim();
            if (!cleanedMessage) {
                return;
            }

            activeChat.messages.push({
                role,
                text: cleanedMessage
            });
        };

        const setSendingState = (sending) => {
            isSending = sending;

            if (sendBtn) {
                sendBtn.style.display = sending ? 'none' : 'inline-flex';
            }
            if (stopBtn) {
                stopBtn.style.display = sending ? 'inline-flex' : 'none';
            }
            if (input) {
                input.disabled = sending || isUploading;
            }
        };

        const requestAssistantReply = async (prompt, chatId, file) => {
            if (activeRequestController) {
                activeRequestController.abort();
            }
            activeRequestController = new AbortController();

            let body;
            let headers = {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            };

            if (file) {
                body = new FormData();
                body.append('message', prompt);
                if (chatId) body.append('chat_id', chatId);
                body.append('file', file);
            } else {
                headers['Content-Type'] = 'application/json';
                body = JSON.stringify({
                    message: prompt,
                    chat_id: chatId,
                });
            }

            try {
                const response = await fetch(chatbotEndpoint, {
                    method: 'POST',
                    headers: headers,
                    body: body,
                    signal: activeRequestController.signal,
                });

                let payload = null;
                try {
                    payload = await response.json();
                } catch (error) {
                    payload = null;
                }

                if (!response.ok || !payload || payload.success !== true) {
                    throw new Error(payload?.message || i18n.requestFailed);
                }

                return {
                    text: (payload.answer || '').trim(),
                    sources: payload.sources || []
                };
            } catch (error) {
                if (error.name === 'AbortError') {
                    throw new Error('تم إلغاء الطلب بنجاح.');
                }
                throw error;
            } finally {
                activeRequestController = null;
            }
        };

        const submitPrompt = async () => {
            if (isSending) {
                return;
            }

            const value = input?.value?.trim();
            if (!value) {
                return;
            }

            if (!getActiveChat()) {
                startNewChat({ focusInput: false, closeMobileSidebar: false });
            }

            const activeChat = getActiveChat();
            if (!activeChat) {
                return;
            }

            setSendingState(true);

            // Create a display message that includes the filename if a file is attached
            let displayMessage = value;
            if (selectedFile) {
                displayMessage = `[📄 ملف مرفق: ${selectedFile.name}]\n\n${value}`;
            }

            appendMessageToActiveChat(displayMessage, 'user');

            if (activeChat.messages.filter((message) => message.role === 'user').length === 1) {
                activeChat.title = cropTitle(value);
            }

            moveChatToTop(activeChat.id);
            persistChats();
            renderHistory();
            renderThread();

            if (input) {
                input.value = '';
                input.style.height = '';
                input.focus();
            }

            // Keep a reference to the summary, then clear the UI state immediately
            const fileSummaryToSend = uploadedFileSummary;
            
            selectedFile = null;
            uploadedFileSummary = null;
            if (fileInput) fileInput.value = '';
            if (filePreview) filePreview.classList.add('hidden');

            const assistantPlaceholder = {
                role: 'assistant',
                text: i18n.thinking,
            };

            activeChat.messages.push(assistantPlaceholder);
            persistChats();
            renderThread();

            try {
                let promptToSend = value;
                if (fileSummaryToSend) {
                    promptToSend += `\n\n(ملحوظة للذكاء الاصطناعي: المرفق تم تلخيصه كالتالي: ${fileSummaryToSend} \nاستخدم هذا الملخص للإجابة على طلبي إذا كان له صلة.)`;
                }
                const reply = await requestAssistantReply(promptToSend, activeChat.id, null);
                assistantPlaceholder.text = reply.text || i18n.requestFailed;
                assistantPlaceholder.sources = reply.sources || [];
            } catch (error) {
                assistantPlaceholder.text = error?.message || i18n.requestFailed;
                assistantPlaceholder.sources = [];
            } finally {
                setSendingState(false);
                persistChats();
                renderHistory();
                renderThread();
            }
        };

        attachBtn?.addEventListener('click', () => {
            fileInput?.click();
        });

        fileInput?.addEventListener('change', (e) => {
            if (e.target.files && e.target.files.length > 0) {
                const file = e.target.files[0];
                if (file.type !== 'application/pdf' && !file.name.toLowerCase().endsWith('.pdf')) {
                    if (typeof showToast !== 'undefined') {
                        showToast('عذراً، يمكنك إرفاق ملفات PDF فقط.', 'error');
                    } else {
                        customAlert('عذراً، يمكنك إرفاق ملفات PDF فقط.');
                    }
                    e.target.value = '';
                    return;
                }
                selectedFile = file;
                if (fileName) fileName.textContent = selectedFile.name;
                if (filePreview) filePreview.classList.remove('hidden');
                
                isUploading = true;
                if (sendBtn) sendBtn.disabled = true;
                if (input) input.disabled = true;
                if (fileRemove) fileRemove.style.display = 'none';
                if (fileProgress) fileProgress.classList.remove('hidden');
                
                const formData = new FormData();
                formData.append('file', file);
                
                const xhr = new XMLHttpRequest();
                xhr.open('POST', uploadEndpoint, true);
                xhr.setRequestHeader('X-CSRF-TOKEN', csrfToken);
                xhr.setRequestHeader('Accept', 'application/json');
                
                xhr.upload.addEventListener('progress', (e) => {
                    if (e.lengthComputable) {
                        const percentComplete = (e.loaded / e.total) * 100;
                        if (fileProgressValue) {
                            fileProgressValue.setAttribute('stroke-dasharray', `${percentComplete}, 100`);
                        }
                    }
                });
                
                xhr.onload = () => {
                    isUploading = false;
                    if (sendBtn) sendBtn.disabled = false;
                    if (input) input.disabled = false;
                    if (fileRemove) fileRemove.style.display = 'inline-flex';
                    if (fileProgress) fileProgress.classList.add('hidden');
                    
                    if (xhr.status === 200) {
                        try {
                            const res = JSON.parse(xhr.responseText);
                            if (res.success) {
                                uploadedFileSummary = res.summary;
                                return;
                            }
                        } catch (err) {}
                    }
                    selectedFile = null;
                    if (fileInput) fileInput.value = '';
                    if (filePreview) filePreview.classList.add('hidden');
                    if (typeof showToast !== 'undefined') showToast('فشل رفع الملف لخدمة الذكاء الاصطناعي.', 'error');
                    else customAlert('فشل رفع الملف لخدمة الذكاء الاصطناعي.');
                };
                
                xhr.onerror = () => {
                    isUploading = false;
                    if (sendBtn) sendBtn.disabled = false;
                    if (input) input.disabled = false;
                    selectedFile = null;
                    if (fileInput) fileInput.value = '';
                    if (filePreview) filePreview.classList.add('hidden');
                    if (typeof showToast !== 'undefined') showToast('فشل رفع الملف لخدمة الذكاء الاصطناعي.', 'error');
                    else customAlert('فشل رفع الملف لخدمة الذكاء الاصطناعي.');
                };
                
                xhr.send(formData);
            }
        });

        fileRemove?.addEventListener('click', () => {
            if (activeRequestController) activeRequestController.abort();
            selectedFile = null;
            uploadedFileSummary = null;
            if (fileInput) fileInput.value = '';
            if (filePreview) filePreview.classList.add('hidden');
        });

        openSidebarBtn?.addEventListener('click', openSidebar);
        closeSidebarBtn?.addEventListener('click', closeSidebar);
        sidebarBackdrop?.addEventListener('click', closeSidebar);
        backBtn?.addEventListener('click', () => {
            if (window.history.length > 1) {
                window.history.back();
                return;
            }
            window.location.href = '{{ url('/') }}';
        });

        openSettingsButtons.forEach((button) => {
            button.addEventListener('click', openSettings);
        });

        closeSettingsButtons.forEach((button) => {
            button.addEventListener('click', closeSettings);
        });

        const deleteChat = async (chatId) => {
            if (typeof showConfirm !== 'undefined') {
                showConfirm('هل أنت متأكد من أنك تريد حذف هذه المحادثة بشكل نهائي؟', () => {
                    chats = chats.filter((chat) => chat.id !== chatId);
                    if (activeChatId === chatId) {
                        activeChatId = chats.length > 0 ? chats[0].id : null;
                    }
                    if (chats.length === 0) {
                        startNewChat();
                    } else {
                        persistChats();
                        renderHistory();
                        renderThread();
                    }
                }, { type: 'danger', title: 'حذف المحادثة', confirmText: 'حذف', cancelText: 'إلغاء' });
            } else {
                const isConfirmed = await customConfirm('هل أنت متأكد من أنك تريد حذف هذه المحادثة بشكل نهائي؟');
                if (!isConfirmed) {
                    return;
                }
                chats = chats.filter((chat) => chat.id !== chatId);
                if (activeChatId === chatId) {
                    activeChatId = chats.length > 0 ? chats[0].id : null;
                }
                if (chats.length === 0) {
                    startNewChat();
                } else {
                    persistChats();
                    renderHistory();
                    renderThread();
                }
            }
        };

        historyList?.addEventListener('click', (event) => {
            const deleteButton = event.target.closest('button[data-delete-chat-id]');
            if (deleteButton) {
                const deleteChatId = deleteButton.getAttribute('data-delete-chat-id');
                if (deleteChatId) {
                    deleteChat(deleteChatId);
                }
                return;
            }

            const pinButton = event.target.closest('button[data-pin-chat-id]');
            if (pinButton) {
                const pinChatId = pinButton.getAttribute('data-pin-chat-id');
                if (pinChatId) {
                    toggleChatPin(pinChatId);
                }
                return;
            }

            const button = event.target.closest('button[data-chat-id]');
            if (!button) {
                return;
            }

            const chatId = button.getAttribute('data-chat-id');
            if (!chatId) {
                return;
            }

            activeChatId = chatId;
            persistChats();
            renderHistory();
            renderThread();
            closeSidebar();
        });

        newChatBtn?.addEventListener('click', () => {
            startNewChat();
        });

        suggestionButtons.forEach((button) => {
            button.addEventListener('click', () => {
                if (!input) {
                    return;
                }

                input.value = button.textContent.trim();
                input.dispatchEvent(new Event('input'));
                input.focus();
            });
        });

        input?.addEventListener('input', () => {
            input.style.height = 'auto';
            input.style.height = `${Math.min(input.scrollHeight, 160)}px`;
        });

        input?.addEventListener('keydown', (event) => {
            if (event.key === 'Enter' && !event.shiftKey && settings.enterToSend) {
                event.preventDefault();
                submitPrompt();
            }
        });

        enterToSendInput?.addEventListener('change', () => {
            settings.enterToSend = enterToSendInput.checked;
            persistSettings();
        });

        saveHistoryInput?.addEventListener('change', () => {
            settings.saveHistory = saveHistoryInput.checked;
            persistSettings();
            persistChats();
        });

        showPinnedFirstInput?.addEventListener('change', () => {
            settings.showPinnedFirst = showPinnedFirstInput.checked;
            persistSettings();
            renderHistory();
        });

        clearHistoryBtn?.addEventListener('click', () => {
            showConfirm(i18n.clearHistoryConfirm, () => {
                const freshChat = createChatSession();
                chats = [freshChat];
                activeChatId = freshChat.id;
                persistChats();
                renderHistory();
                renderThread();

                if (input) {
                    input.value = '';
                    input.style.height = '';
                    input.focus();
                }

                closeSettings();
            }, { type: 'warning' });
        });

        form?.addEventListener('submit', (event) => {
            event.preventDefault();
            submitPrompt();
        });

        sendBtn?.addEventListener('click', (event) => {
            event.preventDefault();
            submitPrompt();
        });

        stopBtn?.addEventListener('click', (event) => {
            event.preventDefault();
            if (activeRequestController) {
                activeRequestController.abort();
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && settingsModal && !settingsModal.classList.contains('hidden')) {
                closeSettings();
            }
        });

        hydrateSettingsFromStorage();
        syncSettingsInputs();

        if (hydrateChatsFromStorage()) {
            renderHistory();
            renderThread();
        } else {
            startNewChat({ focusInput: false, closeMobileSidebar: false });
        }
    })();
</script>

<style>
    /* UI Overrides for new design */
    .chatbot-shell {
        --chatbot-bg: #f8fafc !important;
        --chatbot-surface: #ffffff !important;
        --chatbot-border: #e2e8f0 !important;
        --chatbot-text: #1e293b !important;
        --chatbot-muted: #64748b !important;
        --chatbot-primary: #0d7e8c !important;
        --chatbot-primary-dark: #0a6270 !important;
        --chatbot-accent: #0d7e8c !important;
        --chatbot-sidebar-bg: #ffffff !important;
        --chatbot-sidebar-text: #1e293b !important;
        --chatbot-sidebar-muted: #64748b !important;
        background: var(--chatbot-bg) !important;
    }

    .chatbot-sidebar {
        background: var(--chatbot-sidebar-bg) !important;
        border-inline-end: 1px solid var(--chatbot-border) !important;
    }

    .chatbot-sidebar-head {
        padding: 24px 16px 16px !important;
    }

    .chatbot-new-chat {
        background: var(--chatbot-primary) !important;
        color: #fff !important;
        border: 0 !important;
        border-radius: 8px !important;
        padding: 12px !important;
        font-weight: 700 !important;
    }

    .chatbot-history-select {
        color: var(--chatbot-sidebar-text) !important;
        border-radius: 8px !important;
        display: flex !important;
        align-items: center !important;
        gap: 10px !important;
    }

    .chatbot-history-select::before {
        content: "\f0e5"; /* fa-message */
        font-family: "Font Awesome 6 Free";
        font-weight: 400;
        color: var(--chatbot-sidebar-muted);
    }

    .chatbot-history-select.active {
        background: #f1f5f9 !important;
        font-weight: 700 !important;
        color: var(--chatbot-primary) !important;
    }
    .chatbot-history-select.active::before {
        color: var(--chatbot-primary) !important;
    }

    .chatbot-history-select:hover {
        background: #f8fafc !important;
    }

    .chatbot-sidebar-foot {
        background: transparent !important;
        border-top: 1px solid var(--chatbot-border) !important;
        padding: 16px !important;
    }

    .chatbot-settings-btn {
        width: 100%;
        display: flex;
        align-items: center;
        gap: 10px;
        border: 0;
        background: transparent;
        color: var(--chatbot-sidebar-text);
        font-weight: 700;
        font-size: 0.95rem;
        padding: 12px;
        border-radius: 8px;
        transition: background 0.2s ease;
    }

    .chatbot-settings-btn:hover {
        background: #f1f5f9;
    }

    .chatbot-main {
        background-color: var(--chatbot-bg) !important;
        background-image: 
            linear-gradient(to right, #f1f5f9 1px, transparent 1px),
            linear-gradient(to bottom, #f1f5f9 1px, transparent 1px) !important;
        background-size: 40px 40px !important;
    }

    .chatbot-main-top {
        background: transparent !important;
        border-bottom: 0 !important;
    }

    .chatbot-main-title {
        display: none !important;
    }

    .chatbot-message {
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }

    .chatbot-message.user {
        flex-direction: row-reverse;
    }

    .chatbot-avatar {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.9rem;
        flex-shrink: 0;
    }

    .chatbot-message.assistant .chatbot-avatar {
        background: #ffffff;
        color: var(--chatbot-primary);
        border: 1px solid var(--chatbot-border);
    }

    .chatbot-message.user .chatbot-avatar {
        background: var(--chatbot-primary);
        color: #ffffff;
    }

    .chatbot-message .bubble {
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05) !important;
        border-radius: 12px !important;
        border: 1px solid transparent;
    }

    .chatbot-message.assistant .bubble {
        background: #ffffff !important;
        color: var(--chatbot-text) !important;
        border-color: var(--chatbot-border) !important;
    }

    [dir="rtl"] .chatbot-message.assistant .bubble {
        border-top-right-radius: 12px !important;
        border-top-left-radius: 0 !important;
    }

    .chatbot-message.user .bubble {
        background: var(--chatbot-primary) !important;
        color: #ffffff !important;
    }

    [dir="rtl"] .chatbot-message.user .bubble {
        border-top-left-radius: 12px !important;
        border-top-right-radius: 0 !important;
    }

    .chatbot-composer-wrap {
        background: transparent !important;
        border-top: 0 !important;
    }

    .chatbot-composer {
        border-radius: 32px !important;
        border: 1.5px solid #0d7e8c !important;
        background: #ffffff !important;
        padding: 8px 12px !important;
        box-shadow: 0 6px 20px rgba(13, 126, 140, 0.08) !important;
        display: flex !important;
        align-items: flex-end !important;
        gap: 12px !important;
    }

    .chatbot-composer textarea {
        flex: 1 !important;
        padding: 0 !important;
        margin: 8px 0 !important;
        line-height: 1.5 !important;
        min-height: 24px !important;
    }

    .chatbot-send-btn,
    .chatbot-attach-btn {
        width: 40px !important;
        height: 40px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 0 !important;
        margin: 0 !important;
        flex-shrink: 0 !important;
    }

    .chatbot-send-btn {
        border-radius: 12px !important;
        background: var(--chatbot-primary) !important;
        color: #ffffff !important;
        box-shadow: none !important;
    }

    [dir="rtl"] .chatbot-send-btn i {
        transform: none !important;
    }

    .chatbot-attach-btn {
        color: var(--chatbot-sidebar-muted) !important;
        font-size: 1.2rem !important;
        background: transparent !important;
        border: 0 !important;
    }

    .chatbot-disclaimer {
        color: #0d7e8c !important;
    }

    /* Fix visibility of empty state and header on white background */
    .chatbot-empty-state h2 {
        color: var(--chatbot-primary-dark) !important;
    }

    .chatbot-empty-state p {
        color: var(--chatbot-muted) !important;
    }

    .chatbot-suggestion {
        background: #0d7e8c !important;
        color: #ffffff !important;
        border-color: #0a6270 !important;
        box-shadow: 0 4px 6px -1px rgba(13, 126, 140, 0.2) !important;
    }

    .chatbot-suggestion:hover {
        background: #0a6270 !important;
        border-color: #084c56 !important;
    }

    .chatbot-back-btn {
        color: var(--chatbot-sidebar-text) !important;
        border-color: var(--chatbot-border) !important;
    }

    .chatbot-back-btn:hover {
        background: #f1f5f9 !important;
    }

    .chatbot-open-sidebar {
        color: var(--chatbot-sidebar-text) !important;
        border-color: var(--chatbot-border) !important;
    }

    .chatbot-open-sidebar:hover {
        background: #f1f5f9 !important;
    }

    .chatbot-file-preview {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 8px 12px;
        background: #f1f5f9;
        border-radius: 12px;
        margin-bottom: 12px;
        border: 1px solid #e2e8f0;
    }

    .chatbot-file-info {
        display: flex;
        align-items: center;
        gap: 8px;
        flex: 1;
        min-width: 0;
        color: #0f7f8d;
        font-weight: 600;
        font-size: 0.9rem;
    }
    
    .chatbot-file-info span {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .chatbot-file-progress {
        width: 24px;
        height: 24px;
        flex-shrink: 0;
    }

    .circular-chart {
        display: block;
        margin: 0 auto;
        max-width: 100%;
        max-height: 250px;
    }
    .circle-bg {
        fill: none;
        stroke: #cbd5e1;
        stroke-width: 3.8;
    }
    .circle {
        fill: none;
        stroke-width: 2.8;
        stroke-linecap: round;
        stroke: #0d7e8c;
        transition: stroke-dasharray 0.3s ease;
    }

    #chatbot-file-remove {
        background: transparent;
        border: 0;
        color: #64748b;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        transition: background 0.2s;
    }
    #chatbot-file-remove:hover {
        background: #e2e8f0;
        color: #ef4444;
    }

    .chatbot-msg-file-widget {
        display: flex;
        align-items: center;
        gap: 8px;
        background: rgba(255, 255, 255, 0.2);
        padding: 8px 12px;
        border-radius: 8px;
        margin-bottom: 8px;
        font-size: 0.9rem;
        font-weight: 700;
        border: 1px solid rgba(255, 255, 255, 0.3);
    }
    .chatbot-msg-file-widget i {
        font-size: 1.1rem;
    }
</style>
@endsection
