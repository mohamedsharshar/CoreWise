<?php $__env->startSection('title', __('tasks.title')); ?>
<?php $__env->startSection('page_title', __('tasks.my_tasks')); ?>

<?php $__env->startPush('styles'); ?>
<style>
    /* ===== Task Page Redesign ===== */
    .task-page {
        width: 100%;
    }

    .task-dashboard-layout {
        display: flex;
        flex-direction: column;
        gap: 24px;
        align-items: stretch;
    }

    .task-main-column,
    .task-side-column {
        width: 100%;
        min-width: 0;
    }

    .task-side-column {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    @media (min-width: 1280px) {
        .task-side-column {
            display: grid;
            grid-template-columns: minmax(0, 22rem) minmax(0, 1fr);
            gap: 20px;
            align-items: start;
        }
    }

    @media (min-width: 1536px) {
        .task-side-column {
            grid-template-columns: minmax(0, 23.5rem) minmax(0, 1fr);
        }
    }

    /* ===== Stat Cards ===== */
    .t-stat {
        background: #fff;
        border-radius: 18px;
        padding: 24px 22px;
        border: 1px solid #eef2f7;
        display: flex;
        align-items: center;
        justify-content: space-between;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .t-stat:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 24px rgba(0, 0, 0, 0.05);
    }

    .t-stat::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 3px;
        border-radius: 0 0 18px 18px;
        transition: opacity 0.3s ease;
        opacity: 0;
    }

    .t-stat:hover::after {
        opacity: 1;
    }

    .t-stat.pending::after {
        background: linear-gradient(90deg, #f59e0b, #f97316);
    }

    .t-stat.progress::after {
        background: linear-gradient(90deg, #3b82f6, #6366f1);
    }

    .t-stat.done::after {
        background: linear-gradient(90deg, #10b981, #059669);
    }

    .t-stat.overdue::after {
        background: linear-gradient(90deg, #ef4444, #dc2626);
    }

    .t-stat .t-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    .t-stat .t-num {
        font-size: 2rem;
        font-weight: 800;
        line-height: 1;
        letter-spacing: -0.5px;
    }

    /* ===== White Card ===== */
    .t-card {
        background: #fff;
        border-radius: 18px;
        border: 1px solid #eef2f7;
        overflow: hidden;
    }

    .t-card-head {
        padding: 20px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid #f5f7fa;
    }

    .t-card-head h3 {
        font-size: 0.95rem;
        font-weight: 700;
        color: #1e293b;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .t-card-head h3 .dot {
        width: 4px;
        height: 20px;
        border-radius: 3px;
    }

    /* ===== Task Card ===== */
    .task-card {
        transition: all 0.3s ease;
        border: 1px solid #eef2f7;
    }

    .task-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
        border-color: #d1ecee;
    }

    .border-l-high {
        border-left-width: 4px;
        border-left-color: #ef4444;
    }

    .border-l-medium {
        border-left-width: 4px;
        border-left-color: #f59e0b;
    }

    .border-l-low {
        border-left-width: 4px;
        border-left-color: #10b981;
    }

    /* ===== Timer Widget ===== */
    .timer-widget {
        background: #fff;
        border-radius: 18px;
        border: 1px solid #eef2f7;
        overflow: hidden;
    }

    .task-widget-compact>div {
        padding: 18px;
    }

    .task-widget-compact h3 {
        margin-bottom: 14px;
        font-size: 1rem;
    }

    .timer-display {
        background: linear-gradient(135deg, #00838f 0%, #006064 100%);
        border-radius: 14px;
        padding: 24px;
        margin: 20px;
    }

    .task-widget-compact .timer-display {
        margin: 0 0 12px;
        padding: 18px 16px;
        border-radius: 16px;
    }

    .timer-total {
        font-size: clamp(2.6rem, 4vw, 4.2rem);
    }

    .task-widget-compact .timer-total {
        font-size: clamp(2.2rem, 2.8vw, 3.1rem);
    }

    /* ===== Deadline Card ===== */
    .deadline-shell {
        background: linear-gradient(180deg, #f7fbfc 0%, #ffffff 38%);
    }

    .deadline-header {
        background: linear-gradient(135deg, #0d8ea0 0%, #0a6b78 55%, #085662 100%);
        padding: 22px 24px;
        position: relative;
        overflow: hidden;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }

    .deadline-header::before,
    .deadline-header::after {
        content: '';
        position: absolute;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.08);
        pointer-events: none;
    }

    .deadline-header::before {
        width: 120px;
        height: 120px;
        top: -58px;
        right: -16px;
    }

    .deadline-header::after {
        width: 88px;
        height: 88px;
        bottom: -38px;
        left: 22px;
    }

    .deadline-count {
        min-width: 44px;
        height: 44px;
        padding: 0 14px;
        border-radius: 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, 0.18);
        border: 1px solid rgba(255, 255, 255, 0.22);
        color: #fff;
        font-weight: 800;
        box-shadow: 0 10px 24px rgba(3, 28, 33, 0.14);
        backdrop-filter: blur(8px);
    }

    .deadline-list {
        padding: 18px;
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .deadline-widget-compact .deadline-header {
        padding: 18px;
    }

    .deadline-widget-compact .deadline-header h3 {
        font-size: 1rem;
    }

    .deadline-widget-compact .deadline-header p {
        font-size: 0.78rem;
    }

    .deadline-widget-compact .deadline-count {
        min-width: 38px;
        height: 38px;
        padding: 0 10px;
        border-radius: 12px;
    }

    .deadline-widget-compact .deadline-list {
        padding: 14px;
        gap: 12px;
        max-height: 36rem;
        overflow-y: auto;
    }

    .deadline-item {
        position: relative;
        display: flex;
        align-items: center;
        gap: 14px;
        min-height: 120px;
        padding: 18px 16px 18px 20px;
        border-radius: 18px;
        border: 1px solid #dcebed;
        background: #fff;
        box-shadow: 0 12px 26px rgba(15, 23, 42, 0.04);
        cursor: pointer;
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
    }

    .deadline-widget-compact .deadline-item {
        min-height: 98px;
        padding: 14px 12px 14px 16px;
        gap: 12px;
    }

    [dir="rtl"] .deadline-item {
        padding: 18px 20px 18px 16px;
    }

    [dir="rtl"] .deadline-widget-compact .deadline-item {
        padding: 14px 16px 14px 12px;
    }

    .deadline-item::before {
        content: '';
        position: absolute;
        top: 14px;
        bottom: 14px;
        left: 0;
        width: 4px;
        border-radius: 999px;
        background: var(--deadline-accent, #14b8a6);
    }

    [dir="rtl"] .deadline-item::before {
        left: auto;
        right: 0;
    }

    .deadline-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 18px 34px rgba(15, 23, 42, 0.08);
        border-color: #c7e5e8;
    }

    .deadline-item.deadline-overdue {
        --deadline-accent: #ef4444;
        background: linear-gradient(135deg, #fff5f5 0%, #ffffff 62%);
        border-color: #fecaca;
    }

    .deadline-item.deadline-today {
        --deadline-accent: #f59e0b;
        background: linear-gradient(135deg, #fffaf0 0%, #ffffff 62%);
        border-color: #fed7aa;
    }

    .deadline-item.deadline-tomorrow {
        --deadline-accent: #3b82f6;
        background: linear-gradient(135deg, #f3f8ff 0%, #ffffff 62%);
        border-color: #bfdbfe;
    }

    .deadline-item.deadline-upcoming {
        --deadline-accent: #14b8a6;
        background: linear-gradient(135deg, #f0fdfa 0%, #ffffff 62%);
        border-color: #bfe9e3;
    }

    .deadline-date-box {
        width: 80px;
        min-width: 80px;
        height: 80px;
        border-radius: 20px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 4px;
        color: #fff;
        background: linear-gradient(135deg, #0f766e, #115e59);
        box-shadow: 0 14px 28px rgba(15, 118, 110, 0.22);
    }

    .deadline-widget-compact .deadline-date-box {
        width: 66px;
        min-width: 66px;
        height: 66px;
        border-radius: 18px;
    }

    .deadline-overdue .deadline-date-box {
        background: linear-gradient(135deg, #ef4444, #dc2626);
        box-shadow: 0 14px 28px rgba(239, 68, 68, 0.22);
    }

    .deadline-today .deadline-date-box {
        background: linear-gradient(135deg, #f59e0b, #d97706);
        box-shadow: 0 14px 28px rgba(245, 158, 11, 0.22);
    }

    .deadline-tomorrow .deadline-date-box {
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        box-shadow: 0 14px 28px rgba(59, 130, 246, 0.22);
    }

    .deadline-date-month {
        font-size: 0.78rem;
        font-weight: 800;
        letter-spacing: 0.08em;
    }

    .deadline-date-day {
        font-size: 2rem;
        line-height: 1;
        font-weight: 900;
    }

    .deadline-widget-compact .deadline-date-month {
        font-size: 0.7rem;
    }

    .deadline-widget-compact .deadline-date-day {
        font-size: 1.55rem;
    }

    .deadline-body {
        flex: 1;
        min-width: 0;
    }

    .deadline-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 8px;
    }

    .deadline-title {
        color: #0f172a;
        font-size: 1.05rem;
        font-weight: 800;
        line-height: 1.4;
        display: -webkit-box;
        overflow: hidden;
        text-overflow: ellipsis;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
    }

    .deadline-widget-compact .deadline-title {
        font-size: 0.95rem;
    }

    .deadline-subtitle {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #64748b;
        font-size: 0.82rem;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .deadline-widget-compact .deadline-subtitle {
        font-size: 0.76rem;
        margin-bottom: 8px;
    }

    .deadline-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .deadline-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 10px;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 800;
        line-height: 1;
        white-space: nowrap;
    }

    .deadline-widget-compact .deadline-pill {
        padding: 6px 9px;
        font-size: 0.67rem;
    }

    .deadline-pill-overdue {
        background: #fee2e2;
        color: #b91c1c;
    }

    .deadline-pill-today {
        background: #fef3c7;
        color: #b45309;
    }

    .deadline-pill-tomorrow {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .deadline-pill-upcoming {
        background: #ccfbf1;
        color: #0f766e;
    }

    .deadline-pill-muted {
        background: #eff6f7;
        color: #48636a;
    }

    .deadline-priority-urgent {
        background: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }

    .deadline-priority-high {
        background: #ffedd5;
        color: #c2410c;
        border: 1px solid #fdba74;
    }

    .deadline-priority-medium {
        background: #fef3c7;
        color: #b45309;
        border: 1px solid #fcd34d;
    }

    .deadline-priority-low {
        background: #dcfce7;
        color: #15803d;
        border: 1px solid #86efac;
    }

    .deadline-arrow {
        width: 40px;
        height: 40px;
        border-radius: 999px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f8fbfc;
        border: 1px solid #dcebed;
        color: #0f766e;
        flex-shrink: 0;
        transition: transform 0.25s ease, background 0.25s ease, color 0.25s ease;
    }

    .deadline-widget-compact .deadline-arrow {
        width: 34px;
        height: 34px;
    }

    .deadline-item:hover .deadline-arrow {
        background: #0f766e;
        color: #fff;
        transform: translateX(-2px);
    }

    [dir="rtl"] .deadline-item:hover .deadline-arrow {
        transform: translateX(2px);
    }

    .deadline-empty {
        padding: 28px 16px 24px;
        text-align: center;
        background: linear-gradient(180deg, #f9fbfc 0%, #ffffff 100%);
        border: 1px dashed #dbe9ec;
        border-radius: 18px;
    }

    @media (max-width: 1023px) {
        .deadline-list {
            padding: 16px;
        }

        .deadline-item {
            min-height: 100px;
        }

        .deadline-widget-compact .deadline-list {
            max-height: none;
        }
    }

    @media (max-width: 640px) {
        .deadline-item {
            flex-wrap: wrap;
            align-items: flex-start;
            padding: 14px;
        }

        [dir="rtl"] .deadline-item {
            padding: 14px;
        }

        .deadline-date-box {
            width: 64px;
            min-width: 64px;
            height: 64px;
            border-radius: 18px;
        }

        .deadline-date-day {
            font-size: 1.55rem;
        }

        .deadline-top {
            flex-direction: column;
            align-items: flex-start;
        }

        .deadline-arrow {
            width: 36px;
            height: 36px;
            margin-inline-start: auto;
        }
    }

    /* ===== Task Details Modal ===== */
    .task-modal-overlay {
        background: rgba(15, 23, 42, 0.6);
        backdrop-filter: blur(10px);
        overflow-y: auto;
        overscroll-behavior: contain;
        -webkit-overflow-scrolling: touch;
    }

    .task-modal-dialog {
        width: min(100%, 1060px);
        max-height: calc(100dvh - 0.5rem);
        min-height: 0;
        margin: auto;
        background: #fff;
        border: 1px solid rgba(226, 232, 240, 0.95);
        border-radius: 24px;
        box-shadow: 0 30px 70px rgba(15, 23, 42, 0.22);
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }

    .task-modal-header {
        background: linear-gradient(135deg, #0d8ea0 0%, #0a6b78 55%, #085662 100%);
        padding: 18px 20px 16px;
        position: relative;
        overflow: hidden;
    }

    .task-modal-header::before,
    .task-modal-header::after {
        content: '';
        position: absolute;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.08);
        pointer-events: none;
    }

    .task-modal-header::before {
        width: 150px;
        height: 150px;
        top: -78px;
        right: -36px;
    }

    .task-modal-header::after {
        width: 96px;
        height: 96px;
        bottom: -46px;
        left: 22px;
    }

    .task-modal-close {
        width: 40px;
        height: 40px;
        border-radius: 14px;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.2);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        transition: transform 0.2s ease, background 0.2s ease;
        flex-shrink: 0;
    }

    .task-modal-close:hover {
        transform: translateY(-1px);
        background: rgba(255, 255, 255, 0.22);
    }

    .task-modal-chip {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 11px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.18);
        color: #fff;
        font-size: 0.74rem;
        font-weight: 700;
        line-height: 1;
        white-space: nowrap;
        backdrop-filter: blur(8px);
    }

    .task-modal-body {
        flex: 1;
        min-height: 0;
        overflow-y: auto;
        overscroll-behavior: contain;
        background: linear-gradient(180deg, #f8fbfc 0%, #ffffff 16%);
        padding: 16px;
    }

    .task-modal-grid {
        display: grid;
        gap: 16px;
        align-items: start;
    }

    .task-modal-panel {
        background: #fff;
        border: 1px solid #e6eef2;
        border-radius: 20px;
        padding: 16px;
        box-shadow: 0 14px 28px rgba(15, 23, 42, 0.04);
    }

    .task-modal-panel-soft {
        background: linear-gradient(180deg, #fbfdfd 0%, #ffffff 100%);
    }

    .task-modal-subcard {
        background: #f8fbfc;
        border: 1px solid #e7eff2;
        border-radius: 18px;
        padding: 14px;
    }

    .task-modal-section-title {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #0f172a;
        font-size: 0.95rem;
        font-weight: 800;
        line-height: 1.4;
    }

    .task-modal-stat-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
    }

    .task-modal-stat {
        border: 1px solid #e7eff2;
        border-radius: 16px;
        background: #fff;
        padding: 12px;
    }

    .task-modal-stat-label {
        display: block;
        margin-bottom: 6px;
        color: #64748b;
        font-size: 0.75rem;
        font-weight: 700;
    }

    .task-modal-stat-value {
        color: #0f172a;
        font-size: 1rem;
        font-weight: 900;
        line-height: 1.25;
    }

    .time-adjust-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .time-adjust-card {
        background: #f8fbfc;
        border: 1px solid #e7eff2;
        border-radius: 18px;
        padding: 12px;
    }

    .time-adjust-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-top: 10px;
    }

    .time-adjust-btn {
        width: 40px;
        height: 40px;
        border-radius: 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 0;
        background: linear-gradient(135deg, #0d8ea0 0%, #0a6b78 100%);
        color: #fff;
        font-size: 1.1rem;
        font-weight: 800;
        line-height: 1;
        box-shadow: 0 10px 18px rgba(13, 142, 160, 0.18);
        transition: transform 0.2s ease, opacity 0.2s ease, box-shadow 0.2s ease;
    }

    .time-adjust-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 14px 22px rgba(13, 142, 160, 0.24);
    }

    .time-adjust-btn:disabled {
        opacity: 0.45;
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
    }

    .time-adjust-btn-muted {
        background: #fff;
        color: #475569;
        border: 1px solid #d8e2e8;
        box-shadow: 0 6px 14px rgba(148, 163, 184, 0.14);
    }

    .time-adjust-value {
        color: #0d8ea0;
        font-size: 2rem;
        font-weight: 900;
        line-height: 1;
        letter-spacing: -0.04em;
    }

    .modal-subtask-list {
        max-height: 12rem;
        overflow-y: auto;
    }

    @media (min-width: 1024px) {
        .task-modal-grid {
            grid-template-columns: minmax(0, 1.02fr) minmax(0, 0.98fr);
        }
    }

    @media (max-width: 767px) {
        .task-modal-dialog {
            max-height: calc(100dvh - 0.35rem);
            border-radius: 22px;
        }

        .task-modal-header {
            padding: 16px 16px 14px;
        }

        .task-modal-body {
            padding: 12px;
        }

        .task-modal-panel {
            padding: 14px;
            border-radius: 20px;
        }

        .task-modal-subcard {
            padding: 12px;
            border-radius: 18px;
        }

        .task-modal-stat-grid,
        .time-adjust-grid {
            grid-template-columns: 1fr;
        }

        .time-adjust-card {
            padding: 12px;
        }

        .time-adjust-value {
            font-size: 1.8rem;
        }

        .modal-subtask-list {
            max-height: 10rem;
        }
    }

    /* ===== Circular Progress ===== */
    .circular-progress {
        position: relative;
        width: 200px;
        height: 200px;
    }

    .circular-progress svg {
        transform: rotate(-90deg);
    }

    .circular-progress-circle {
        fill: none;
        stroke-width: 10;
        stroke-linecap: round;
        transition: stroke-dashoffset 0.5s ease, stroke 0.3s ease;
    }

    .circular-progress-bg {
        stroke: #e5e7eb;
    }

    .circular-progress-bar {
        stroke: #00838f;
    }

    .circular-progress-text {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        text-align: center;
    }

    /* ===== Number Font ===== */
    .num-font {
        font-variant-numeric: tabular-nums;
        font-feature-settings: 'tnum';
    }

    /* ===== Custom Range Slider ===== */
    input[type="range"] {
        -webkit-appearance: none;
        appearance: none;
        background: transparent;
    }

    input[type="range"]::-webkit-slider-track {
        background: #e5e7eb;
        height: 8px;
        border-radius: 4px;
    }

    input[type="range"]::-webkit-slider-thumb {
        -webkit-appearance: none;
        appearance: none;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: #00838f;
        cursor: pointer;
        margin-top: -6px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    }

    input[type="range"]::-webkit-slider-thumb:hover {
        background: #006064;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
    }

    input[type="range"]::-moz-range-track {
        background: #e5e7eb;
        height: 8px;
        border-radius: 4px;
    }

    input[type="range"]::-moz-range-thumb {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: #00838f;
        cursor: pointer;
        border: none;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    }

    input[type="range"]::-moz-range-thumb:hover {
        background: #006064;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
    }

    /* ===== Knob ===== */
    #knob {
        transition: transform 0.1s ease;
    }

    /* ===== Filter Pill ===== */
    .filter-pill {
        padding: 8px 16px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 700;
        transition: all 0.2s ease;
        border: 1px solid transparent;
        cursor: pointer;
    }

    .filter-pill:hover {
        transform: translateY(-1px);
    }

    .filter-pill.active {
        box-shadow: 0 3px 10px rgba(0, 131, 143, 0.15);
    }

    /* ===== Scrollbar ===== */
    .nice-scroll::-webkit-scrollbar {
        width: 5px;
    }

    .nice-scroll::-webkit-scrollbar-thumb {
        background: #e2e8f0;
        border-radius: 5px;
    }

    .nice-scroll {
        scrollbar-width: thin;
        scrollbar-color: #e2e8f0 transparent;
    }

    /* ===== Animations ===== */
    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(16px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .fade-in {
        animation: slideUp 0.4s cubic-bezier(0.4, 0, 0.2, 1) forwards;
        opacity: 0;
    }

    .fade-in-1 {
        animation-delay: 0.05s;
    }

    .fade-in-2 {
        animation-delay: 0.1s;
    }

    .fade-in-3 {
        animation-delay: 0.15s;
    }

    .fade-in-4 {
        animation-delay: 0.2s;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="task-page px-4 py-6">
    <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('task-manager', []);

$key = null;
$__componentSlots = [];

$key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-1145499383-0', $key);

$__html = app('livewire')->mount($__name, $__params, $key, $__componentSlots);

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__componentSlots);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon_old\www\HR-Genie\web\resources\views/jobs/index.blade.php ENDPATH**/ ?>