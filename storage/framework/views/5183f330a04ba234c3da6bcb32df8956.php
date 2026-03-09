<?php $__env->startSection('title', 'HR Genie (Chatbot)'); ?>
<?php $__env->startSection('page_title', 'HR Genie (Chatbot)'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .genie-shell {
        --genie-bg-1: #1b8e9c;
        --genie-bg-2: #166772;
        --genie-panel: #d9e8eb;
        --genie-ink: #0f4f59;
        --genie-muted: #dce3e6;
        --genie-accent: #f7c600;
        --genie-highlight: #7fb362;
        min-height: calc(100vh - 180px);
        display: grid;
        grid-template-columns: 304px minmax(0, 1fr);
        gap: 22px;
        position: relative;
    }

    .genie-sidebar {
        background: #d7e4e7;
        border-radius: 22px;
        border: 1px solid rgba(6, 81, 91, 0.18);
        box-shadow: 0 10px 24px rgba(9, 91, 101, 0.16);
        display: flex;
        flex-direction: column;
        overflow: hidden;
        min-height: 620px;
    }

    .genie-sidebar-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 24px 24px 16px;
        color: var(--genie-ink);
        font-weight: 800;
        font-size: 1.2rem;
    }

    .genie-sidebar-header .title {
        display: flex;
        align-items: center;
        gap: 14px;
        font-size: 2rem;
        line-height: 1;
    }

    .genie-history {
        padding: 0 18px 16px;
        overflow-y: auto;
        flex: 1;
    }

    .genie-history h4 {
        color: #0d5e69;
        font-size: 1.95rem;
        font-weight: 800;
        margin: 14px 6px 12px;
    }

    .genie-history ul {
        list-style: none;
        margin: 0;
        padding: 0 6px;
        display: grid;
        gap: 8px;
    }

    .genie-history li {
        color: #0f6673;
        font-size: 1.05rem;
        line-height: 1.38;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .genie-history hr {
        border: 0;
        border-top: 1px solid rgba(10, 85, 94, 0.26);
        margin: 16px 6px 10px;
    }

    .genie-new-chat {
        background: linear-gradient(180deg, #0d90a3 0%, #0b7f95 100%);
        color: #ffffff;
        padding: 18px 20px 14px;
    }

    .genie-new-chat p {
        margin: 0 0 10px;
        font-size: 1.3rem;
        font-weight: 700;
    }

    .genie-new-chat button {
        width: 100%;
        border: 0;
        border-radius: 12px;
        background: #f2f4f5;
        color: #0f6e7b;
        font-weight: 700;
        font-size: 1.2rem;
        padding: 10px 14px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .genie-new-chat button:hover {
        transform: translateY(-1px);
        box-shadow: 0 8px 16px rgba(6, 62, 70, 0.24);
    }

    .genie-main {
        border-radius: 22px;
        border: 1px solid rgba(8, 77, 86, 0.3);
        box-shadow: 0 12px 28px rgba(12, 82, 92, 0.26);
        background: linear-gradient(180deg, var(--genie-bg-1) 0%, var(--genie-bg-2) 88%);
        position: relative;
        overflow: hidden;
    }

    .genie-main::after {
        content: "";
        position: absolute;
        inset: 0;
        background:
            radial-gradient(circle at 20% 8%, rgba(255, 255, 255, 0.1), transparent 45%),
            radial-gradient(circle at 90% 120%, rgba(255, 255, 255, 0.08), transparent 50%);
        pointer-events: none;
    }

    .genie-main-content {
        position: relative;
        z-index: 2;
        min-height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 86px 64px 56px;
        color: #fff;
    }

    .genie-toggle {
        position: absolute;
        top: 20px;
        left: 22px;
        width: 36px;
        height: 36px;
        border: 1px solid rgba(255, 255, 255, 0.46);
        border-radius: 9px;
        background: transparent;
        color: #fff;
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 3;
    }

    .genie-main h1 {
        margin: 0;
        font-size: clamp(2.7rem, 3.9vw, 6rem);
        line-height: 1.15;
        text-align: center;
        font-weight: 800;
    }

    .genie-main h1 .badge {
        display: inline-block;
        margin-inline-start: 12px;
        padding: 5px 18px 10px;
        background: linear-gradient(90deg, var(--genie-highlight), rgba(86, 166, 148, 0.55));
        border-inline-start: 7px solid #ffd700;
    }

    .genie-main .subtitle {
        margin: 16px 0 58px;
        font-size: clamp(1.15rem, 1.6vw, 1.75rem);
        color: var(--genie-muted);
        text-align: center;
    }

    .genie-input-wrap {
        width: min(920px, 100%);
        background: #b8ced4;
        border-radius: 34px;
        padding: 20px 26px 16px;
        box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.2);
        margin-bottom: 96px;
    }

    .genie-input {
        width: 100%;
        border: 0;
        background: transparent;
        resize: none;
        min-height: 56px;
        max-height: 140px;
        color: #15464e;
        font-size: 1.55rem;
        line-height: 1.4;
        outline: none;
    }

    .genie-input::placeholder {
        color: rgba(21, 70, 78, 0.54);
    }

    .genie-actions {
        margin-top: 6px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
    }

    .genie-attach {
        border: 0;
        background: transparent;
        color: #0f7383;
        font-size: 1.5rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .genie-send {
        width: 46px;
        height: 46px;
        border-radius: 50%;
        border: 0;
        background: var(--genie-accent);
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 8px 16px rgba(247, 198, 0, 0.38);
        transition: transform 0.2s ease;
    }

    .genie-send:hover {
        transform: translateY(-1px) scale(1.04);
    }

    .genie-features {
        width: min(980px, 100%);
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 30px;
    }

    .genie-feature {
        text-align: center;
        color: #deecef;
    }

    .genie-feature i {
        color: #f0f4f5;
        font-size: 2.15rem;
        margin-bottom: 12px;
    }

    .genie-feature h3 {
        font-size: 1.8rem;
        font-weight: 700;
        margin: 0 0 8px;
    }

    .genie-feature p {
        margin: 0;
        font-size: 1.2rem;
        line-height: 1.45;
        color: #d5e7ea;
    }

    @media (max-width: 1260px) {
        .genie-shell {
            grid-template-columns: 270px minmax(0, 1fr);
        }

        .genie-main-content {
            padding-inline: 40px;
        }
    }

    @media (max-width: 1040px) {
        .genie-shell {
            grid-template-columns: minmax(0, 1fr);
        }

        .genie-sidebar {
            position: absolute;
            top: 0;
            left: 0;
            width: min(320px, calc(100% - 22px));
            height: 100%;
            z-index: 15;
            transform: translateX(-110%);
            transition: transform 0.24s ease;
        }

        .genie-shell.sidebar-open .genie-sidebar {
            transform: translateX(0);
        }

        .genie-toggle {
            display: inline-flex;
        }

        [dir="rtl"] .genie-sidebar {
            left: auto;
            right: 0;
            transform: translateX(110%);
        }

        [dir="rtl"] .genie-shell.sidebar-open .genie-sidebar {
            transform: translateX(0);
        }
    }

    @media (max-width: 860px) {
        .genie-main-content {
            padding: 82px 20px 40px;
        }

        .genie-input-wrap {
            margin-bottom: 58px;
        }

        .genie-features {
            grid-template-columns: 1fr;
            gap: 22px;
        }

        .genie-main h1 .badge {
            display: block;
            margin: 10px auto 0;
            width: fit-content;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="genie-shell" id="genie-shell">
    <aside class="genie-sidebar" id="genie-sidebar">
        <div class="genie-sidebar-header">
            <div class="title">
                <i class="fa-regular fa-user text-[#0b8a9b] text-2xl"></i>
                <span>HR Genie</span>
            </div>
            <button type="button" id="genie-close-sidebar" class="text-[#0b8a9b] text-2xl" aria-label="Close history panel">
                <i class="fa-solid fa-bars-staggered"></i>
            </button>
        </div>

        <div class="genie-history">
            <h4>Today</h4>
            <ul id="genie-history-today">
                <li>What does the policy say about leaves?</li>
                <li>How many vacation days does Sarah have?</li>
                <li>A summary of the latest HR policies?</li>
                <li>Help me with web development tasks?</li>
                <li>What are the company holidays for 2026?</li>
            </ul>

            <hr>

            <h4>Previous 7 Days</h4>
            <ul>
                <li>Provide a list of active employees in IT.</li>
                <li>Provide attendance stats for the Sales team.</li>
            </ul>
        </div>

        <div class="genie-new-chat">
            <p>Ready to start a new conversation?</p>
            <button type="button" id="genie-new-chat-btn">New Chat</button>
        </div>
    </aside>

    <section class="genie-main">
        <button type="button" class="genie-toggle" id="genie-open-sidebar" aria-label="Open history panel">
            <i class="fa-solid fa-bars"></i>
        </button>

        <div class="genie-main-content">
            <h1>
                Welcome to
                <span class="badge">HR Genie</span>
            </h1>
            <p class="subtitle">The AI Assistant for Your HR - Knowledge at Your Fingertips.</p>

            <form class="genie-input-wrap" id="rag-chat-form">
                <textarea id="rag-chat-input" class="genie-input" rows="2" placeholder="Ask anything"></textarea>
                <div class="genie-actions">
                    <button type="button" class="genie-attach">
                        <i class="fa-solid fa-paperclip"></i>
                        <span>Attach</span>
                    </button>
                    <button type="submit" id="rag-send-btn" class="genie-send" aria-label="Send message">
                        <i class="fa-solid fa-arrow-up"></i>
                    </button>
                </div>
            </form>

            <div class="genie-features">
                <article class="genie-feature">
                    <i class="fa-regular fa-star"></i>
                    <h3>Real-Time Updates</h3>
                    <p>Employee and company files are continuously synchronized.</p>
                </article>
                <article class="genie-feature">
                    <i class="fa-solid fa-crosshairs"></i>
                    <h3>Document-Specific Guidance</h3>
                    <p>Extract key points from contracts and policies instantly.</p>
                </article>
                <article class="genie-feature">
                    <i class="fa-solid fa-chart-line"></i>
                    <h3>Improved Efficiency</h3>
                    <p>Automate repetitive tasks and save time.</p>
                </article>
            </div>
        </div>
    </section>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    (() => {
        const shell = document.getElementById('genie-shell');
        const openSidebarBtn = document.getElementById('genie-open-sidebar');
        const closeSidebarBtn = document.getElementById('genie-close-sidebar');
        const newChatBtn = document.getElementById('genie-new-chat-btn');
        const form = document.getElementById('rag-chat-form');
        const input = document.getElementById('rag-chat-input');
        const historyToday = document.getElementById('genie-history-today');

        const closeSidebar = () => shell?.classList.remove('sidebar-open');
        const openSidebar = () => shell?.classList.add('sidebar-open');

        openSidebarBtn?.addEventListener('click', openSidebar);
        closeSidebarBtn?.addEventListener('click', closeSidebar);

        newChatBtn?.addEventListener('click', () => {
            if (input) {
                input.value = '';
                input.focus();
            }
        });

        input?.addEventListener('input', () => {
            input.style.height = 'auto';
            input.style.height = Math.min(input.scrollHeight, 140) + 'px';
        });

        form?.addEventListener('submit', (e) => {
            e.preventDefault();
            const value = input?.value.trim();
            if (!value || !historyToday) {
                return;
            }

            const item = document.createElement('li');
            item.textContent = value;
            historyToday.prepend(item);

            input.value = '';
            input.style.height = '';
            input.focus();
        });
    })();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\HR-Genie\web\resources\views/chat/index.blade.php ENDPATH**/ ?>