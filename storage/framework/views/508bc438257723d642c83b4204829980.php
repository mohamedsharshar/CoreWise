<?php $__env->startSection('title', $page['title']); ?>

<?php $__env->startSection('content'); ?>
<?php
    $locale = app()->getLocale();
    $isArabic = $locale === 'ar';
    $backLabel = $dashboardHomeUrl
        ? ($isArabic ? 'العودة إلى لوحة التحكم' : 'Back to dashboard')
        : ($isArabic ? 'العودة إلى الرئيسية' : 'Back to home');
    $backHref = $dashboardHomeUrl ?: route('home');

    $bullets = collect($page['bullets'] ?? [])->values();
    $stats = collect($page['stats'] ?? [])->values();
    $cards = collect($page['cards'] ?? [])->values();
    $sections = collect($page['sections'] ?? [])->values();

    $heroCard = $cards->first();
    $heroSection = $sections->first();

    $bulletIcons = ['fa-shield-halved', 'fa-bolt', 'fa-chart-line', 'fa-layer-group', 'fa-wand-magic-sparkles'];
    $cardIcons = ['fa-compass-drafting', 'fa-briefcase', 'fa-chart-column', 'fa-network-wired'];
    $sectionIcons = ['fa-diagram-project', 'fa-gears', 'fa-road', 'fa-square-poll-vertical'];

    $valueTitle = $isArabic ? 'قيمة واضحة وسهلة الالتقاط' : 'Clear value at a glance';
    $valueBody = $isArabic
        ? 'صممنا هذه الصفحة لتوضح الفكرة خلال ثوانٍ: ما الذي يقدمه الحل، لماذا هو مهم، وما الخطوة التالية بعد الاطلاع عليه.'
        : 'This page is structured to explain the offer in seconds: what it does, why it matters, and what comes next.';
    $sectionsTitle = $isArabic ? 'كيف يظهر هذا الحل داخل العمل اليومي؟' : 'How this solution shows up in daily work';
    $sectionsBody = $isArabic
        ? 'بدل الحشو النصي، تم تقسيم الفكرة إلى وحدات قصيرة يمكن قراءتها بسرعة ومشاركتها مع الفريق أو العميل.'
        : 'Instead of long generic copy, the story is broken into short units that are easy to scan and share.';
    $ctaEyebrow = $isArabic ? 'الخطوة التالية' : 'Next step';
    $ctaTitle = $isArabic ? 'جاهزة للمشاركة مع العميل أو الفريق مباشرة' : 'Ready to share with clients or internal teams';
    $ctaBody = $isArabic
        ? 'استخدم هذه الصفحة كرابط مباشر في العروض، التعريف بالشركة، أو رسائل المتابعة بدل الإحالة إلى صفحة عامة غير متخصصة.'
        : 'Use this page as a direct URL in pitches, company overviews, or follow-up messages instead of routing people to a generic page.';
    $opsLabel = $isArabic ? 'لوحة قيمة تشغيلية' : 'Operational value board';
    $proofLabel = $isArabic ? 'ما الذي سيفهمه الزائر فورًا؟' : 'What visitors understand instantly';
    $titleAccent = $isArabic ? 'بشكل أوضح' : 'made clearer';
    $valueBlocksLabel = $isArabic ? 'محاور القيمة' : 'Value Blocks';
    $storyLabel = $isArabic ? 'مشهد الاستخدام' : 'Operational Story';
?>

<style>
    .mkp-page {
        position: relative;
        overflow: hidden;
        background:
            radial-gradient(circle at top right, rgba(0, 131, 143, 0.16), transparent 32%),
            radial-gradient(circle at bottom left, rgba(37, 99, 235, 0.12), transparent 34%),
            linear-gradient(180deg, #f6fbfd 0%, #ffffff 38%, #f8fbff 100%);
    }

    .mkp-page::before,
    .mkp-page::after {
        content: "";
        position: absolute;
        border-radius: 999px;
        filter: blur(80px);
        pointer-events: none;
        opacity: 0.45;
    }

    .mkp-page::before {
        top: 80px;
        right: -90px;
        width: 320px;
        height: 320px;
        background: rgba(0, 131, 143, 0.26);
    }

    .mkp-page::after {
        left: -120px;
        bottom: 140px;
        width: 360px;
        height: 360px;
        background: rgba(59, 130, 246, 0.18);
    }

    .mkp-shell {
        position: relative;
        max-width: 1320px;
        margin: 0 auto;
        padding: 2.5rem 1rem 5.5rem;
    }

    .mkp-topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .mkp-link,
    .mkp-mail,
    .mkp-secondary,
    .mkp-primary,
    .mkp-ghost {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.6rem;
        border-radius: 999px;
        font-weight: 800;
        text-decoration: none;
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease, background 0.25s ease, color 0.25s ease;
    }

    .mkp-link,
    .mkp-mail,
    .mkp-secondary,
    .mkp-ghost {
        border: 1px solid rgba(148, 163, 184, 0.24);
        background: rgba(255, 255, 255, 0.86);
        color: #1f3347;
        box-shadow: 0 14px 30px rgba(15, 23, 42, 0.06);
    }

    .mkp-link,
    .mkp-mail {
        padding: 0.88rem 1.25rem;
        font-size: 0.92rem;
    }

    .mkp-link:hover,
    .mkp-mail:hover,
    .mkp-secondary:hover,
    .mkp-ghost:hover {
        transform: translateY(-2px);
        border-color: rgba(0, 131, 143, 0.35);
        color: #0b7d88;
        box-shadow: 0 18px 34px rgba(11, 125, 136, 0.12);
    }

    .mkp-hero {
        position: relative;
        display: grid;
        grid-template-columns: minmax(0, 1.08fr) minmax(320px, 0.92fr);
        gap: 1.5rem;
        align-items: stretch;
    }

    .mkp-card {
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(207, 226, 236, 0.9);
        border-radius: 36px;
        background: rgba(255, 255, 255, 0.92);
        box-shadow: 0 30px 80px rgba(15, 23, 42, 0.08);
        backdrop-filter: blur(16px);
    }

    .mkp-card--hero {
        padding: 3.2rem;
    }

    .mkp-card--hero::before {
        content: "";
        position: absolute;
        inset: auto auto -70px -70px;
        width: 240px;
        height: 240px;
        border-radius: 999px;
        background: radial-gradient(circle, rgba(0, 131, 143, 0.16) 0%, transparent 68%);
    }

    .mkp-card--hero::after {
        content: "";
        position: absolute;
        top: -120px;
        left: -80px;
        width: 280px;
        height: 280px;
        border-radius: 999px;
        background: radial-gradient(circle, rgba(56, 189, 248, 0.13) 0%, transparent 70%);
    }

    .mkp-eyebrow {
        position: relative;
        z-index: 1;
        display: inline-flex;
        align-items: center;
        gap: 0.55rem;
        padding: 0.65rem 1.05rem;
        border-radius: 999px;
        background: linear-gradient(135deg, rgba(0, 131, 143, 0.12), rgba(59, 130, 246, 0.08));
        color: #0b7d88;
        font-size: 0.85rem;
        font-weight: 900;
        letter-spacing: 0.01em;
    }

    .mkp-title {
        position: relative;
        z-index: 1;
        margin: 1.35rem 0 0;
        color: #0f172a;
        font-size: clamp(2.4rem, 5vw, 4.6rem);
        line-height: 1.05;
        font-weight: 900;
        letter-spacing: -0.04em;
    }

    .mkp-title-accent {
        display: inline-block;
        background: linear-gradient(135deg, #00838f 0%, #3b82f6 100%);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    .mkp-subtitle {
        position: relative;
        z-index: 1;
        max-width: 760px;
        margin-top: 1.4rem;
        color: #526072;
        font-size: 1.08rem;
        line-height: 2;
        font-weight: 500;
    }

    .mkp-actions {
        position: relative;
        z-index: 1;
        display: flex;
        flex-wrap: wrap;
        gap: 0.9rem;
        margin-top: 2rem;
    }

    .mkp-primary {
        padding: 1rem 1.4rem;
        background: linear-gradient(135deg, #0f696d 0%, #00838f 56%, #0284c7 100%);
        color: #ffffff;
        box-shadow: 0 18px 36px rgba(11, 125, 136, 0.28);
        font-size: 0.96rem;
    }

    .mkp-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 24px 40px rgba(11, 125, 136, 0.34);
    }

    .mkp-secondary,
    .mkp-ghost {
        padding: 1rem 1.3rem;
        font-size: 0.95rem;
    }

    .mkp-bullet-grid {
        position: relative;
        z-index: 1;
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.95rem;
        margin-top: 2rem;
    }

    .mkp-bullet {
        display: flex;
        align-items: flex-start;
        gap: 0.9rem;
        padding: 1rem 1rem 1.05rem;
        border: 1px solid rgba(226, 232, 240, 0.8);
        border-radius: 24px;
        background: rgba(248, 250, 252, 0.84);
    }

    .mkp-bullet-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 2.5rem;
        height: 2.5rem;
        flex-shrink: 0;
        border-radius: 18px;
        background: linear-gradient(135deg, #0f696d 0%, #00838f 100%);
        color: #ffffff;
        box-shadow: 0 12px 22px rgba(11, 125, 136, 0.2);
    }

    .mkp-bullet-text {
        color: #314155;
        font-size: 0.95rem;
        line-height: 1.8;
        font-weight: 700;
    }

    .mkp-visual {
        position: relative;
        min-height: 100%;
    }

    .mkp-board {
        position: relative;
        overflow: hidden;
        height: 100%;
        min-height: 620px;
        padding: 2rem;
        border-radius: 36px;
        background:
            radial-gradient(circle at top right, rgba(255, 255, 255, 0.12), transparent 25%),
            linear-gradient(160deg, #07191d 0%, #0f696d 58%, #1d4ed8 120%);
        color: #ffffff;
        box-shadow: 0 34px 90px rgba(7, 25, 29, 0.28);
    }

    .mkp-board::before {
        content: "";
        position: absolute;
        top: -90px;
        left: -80px;
        width: 260px;
        height: 260px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.08);
    }

    .mkp-board::after {
        content: "";
        position: absolute;
        bottom: -110px;
        right: -70px;
        width: 280px;
        height: 280px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.06);
    }

    .mkp-board-inner {
        position: relative;
        z-index: 1;
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
        height: 100%;
    }

    .mkp-board-tag {
        display: inline-flex;
        width: fit-content;
        align-items: center;
        gap: 0.55rem;
        padding: 0.55rem 0.9rem;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.12);
        font-size: 0.8rem;
        font-weight: 800;
        color: rgba(255, 255, 255, 0.88);
    }

    .mkp-board-title {
        margin: 0;
        font-size: clamp(1.7rem, 3vw, 2.7rem);
        line-height: 1.16;
        font-weight: 900;
        letter-spacing: -0.03em;
    }

    .mkp-board-copy {
        max-width: 560px;
        color: rgba(255, 255, 255, 0.8);
        font-size: 1rem;
        line-height: 1.95;
        font-weight: 500;
    }

    .mkp-board-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 0.9rem;
        margin-top: 0.4rem;
    }

    .mkp-stat-card {
        padding: 1rem;
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 24px;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(12px);
    }

    .mkp-stat-value {
        font-size: 1.75rem;
        font-weight: 900;
        line-height: 1.1;
        letter-spacing: -0.03em;
    }

    .mkp-stat-label {
        margin-top: 0.35rem;
        color: rgba(255, 255, 255, 0.74);
        font-size: 0.86rem;
        line-height: 1.6;
        font-weight: 700;
    }

    .mkp-spotlight {
        margin-top: auto;
        padding: 1.2rem;
        border-radius: 28px;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.14);
        backdrop-filter: blur(10px);
    }

    .mkp-spotlight-title {
        color: rgba(255, 255, 255, 0.78);
        font-size: 0.84rem;
        font-weight: 800;
    }

    .mkp-spotlight-heading {
        margin-top: 0.55rem;
        font-size: 1.12rem;
        font-weight: 900;
        line-height: 1.6;
    }

    .mkp-spotlight-copy {
        margin-top: 0.45rem;
        color: rgba(255, 255, 255, 0.78);
        font-size: 0.92rem;
        line-height: 1.8;
    }

    .mkp-float {
        position: absolute;
        z-index: 2;
        width: min(300px, 78%);
        max-width: 100%;
        padding: 1rem 1rem 1.05rem;
        border-radius: 26px;
        background: rgba(255, 255, 255, 0.92);
        border: 1px solid rgba(226, 232, 240, 0.94);
        box-shadow: 0 24px 48px rgba(15, 23, 42, 0.14);
        backdrop-filter: blur(12px);
    }

    .mkp-float--top {
        top: 2.3rem;
        left: -1.5rem;
    }

    .mkp-float--bottom {
        bottom: 2rem;
        right: -1rem;
    }

    .mkp-float-label {
        color: #0b7d88;
        font-size: 0.75rem;
        font-weight: 900;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }

    .mkp-float-title {
        margin-top: 0.4rem;
        color: #111827;
        font-size: 1rem;
        line-height: 1.7;
        font-weight: 900;
    }

    .mkp-float-copy {
        margin-top: 0.35rem;
        color: #526072;
        font-size: 0.85rem;
        line-height: 1.7;
        font-weight: 600;
    }

    .mkp-float-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-top: 0.8rem;
    }

    .mkp-float-chip {
        padding: 0.45rem 0.7rem;
        border-radius: 999px;
        background: #eef8f8;
        color: #0b7d88;
        font-size: 0.76rem;
        font-weight: 800;
    }

    .mkp-content {
        margin-top: 2rem;
        display: grid;
        gap: 1.6rem;
    }

    .mkp-section-block {
        position: relative;
        padding: 2.2rem;
        border-radius: 34px;
        border: 1px solid rgba(226, 232, 240, 0.9);
        background: rgba(255, 255, 255, 0.94);
        box-shadow: 0 24px 54px rgba(15, 23, 42, 0.06);
    }

    .mkp-section-head {
        display: grid;
        grid-template-columns: minmax(0, 0.84fr) minmax(0, 1.16fr);
        gap: 1.4rem;
        align-items: end;
    }

    .mkp-section-label {
        color: #0b7d88;
        font-size: 0.8rem;
        font-weight: 900;
        letter-spacing: 0.06em;
        text-transform: uppercase;
    }

    .mkp-section-title {
        margin-top: 0.8rem;
        color: #0f172a;
        font-size: clamp(1.8rem, 3vw, 3rem);
        line-height: 1.15;
        font-weight: 900;
        letter-spacing: -0.03em;
    }

    .mkp-section-copy {
        color: #526072;
        font-size: 1rem;
        line-height: 1.95;
        font-weight: 600;
    }

    .mkp-card-grid {
        margin-top: 1.6rem;
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 1rem;
    }

    .mkp-info-card {
        position: relative;
        overflow: hidden;
        min-height: 100%;
        padding: 1.5rem;
        border-radius: 28px;
        background: linear-gradient(180deg, rgba(248, 250, 252, 0.92), rgba(255, 255, 255, 0.96));
        border: 1px solid rgba(226, 232, 240, 0.9);
        transition: transform 0.28s ease, box-shadow 0.28s ease, border-color 0.28s ease;
    }

    .mkp-info-card:hover {
        transform: translateY(-6px);
        border-color: rgba(0, 131, 143, 0.24);
        box-shadow: 0 22px 42px rgba(11, 125, 136, 0.12);
    }

    .mkp-info-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 3rem;
        height: 3rem;
        border-radius: 20px;
        background: linear-gradient(135deg, rgba(0, 131, 143, 0.14), rgba(59, 130, 246, 0.12));
        color: #0b7d88;
        font-size: 1rem;
    }

    .mkp-info-order {
        position: absolute;
        top: 1rem;
        left: 1rem;
        color: rgba(148, 163, 184, 0.34);
        font-size: 3.3rem;
        font-weight: 900;
        line-height: 1;
        letter-spacing: -0.08em;
    }

    .mkp-info-title {
        position: relative;
        z-index: 1;
        margin-top: 1.3rem;
        color: #111827;
        font-size: 1.12rem;
        line-height: 1.7;
        font-weight: 900;
    }

    .mkp-info-copy {
        position: relative;
        z-index: 1;
        margin-top: 0.6rem;
        color: #5b6b7d;
        font-size: 0.95rem;
        line-height: 1.85;
        font-weight: 600;
    }

    .mkp-story-grid {
        margin-top: 1.6rem;
        display: grid;
        gap: 1rem;
    }

    .mkp-story-card {
        display: grid;
        grid-template-columns: 96px minmax(0, 1fr);
        gap: 1.1rem;
        align-items: start;
        padding: 1.5rem;
        border-radius: 28px;
        background: linear-gradient(135deg, rgba(248, 250, 252, 0.95), rgba(240, 249, 255, 0.92));
        border: 1px solid rgba(207, 226, 236, 0.9);
    }

    .mkp-story-card:nth-child(2n) {
        background: linear-gradient(135deg, rgba(240, 253, 250, 0.95), rgba(248, 250, 252, 0.95));
    }

    .mkp-story-index {
        display: grid;
        gap: 0.6rem;
        justify-items: center;
        text-align: center;
    }

    .mkp-story-number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 4rem;
        height: 4rem;
        border-radius: 24px;
        background: linear-gradient(135deg, #0f696d 0%, #00838f 100%);
        color: #ffffff;
        font-size: 1.15rem;
        font-weight: 900;
        box-shadow: 0 16px 30px rgba(11, 125, 136, 0.22);
    }

    .mkp-story-icon {
        color: #0b7d88;
        font-size: 1rem;
    }

    .mkp-story-title {
        color: #0f172a;
        font-size: 1.25rem;
        line-height: 1.6;
        font-weight: 900;
    }

    .mkp-story-copy {
        margin-top: 0.55rem;
        color: #526072;
        font-size: 0.98rem;
        line-height: 1.95;
        font-weight: 600;
    }

    .mkp-cta {
        position: relative;
        overflow: hidden;
        padding: 2.4rem;
        border-radius: 34px;
        background:
            radial-gradient(circle at top left, rgba(255, 255, 255, 0.18), transparent 28%),
            linear-gradient(135deg, #07191d 0%, #0f696d 44%, #00838f 74%, #2563eb 100%);
        color: #ffffff;
        box-shadow: 0 36px 84px rgba(15, 23, 42, 0.16);
    }

    .mkp-cta::before {
        content: "";
        position: absolute;
        bottom: -110px;
        left: -60px;
        width: 260px;
        height: 260px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.08);
    }

    .mkp-cta-grid {
        position: relative;
        z-index: 1;
        display: grid;
        grid-template-columns: minmax(0, 1.15fr) minmax(280px, 0.85fr);
        gap: 1.4rem;
        align-items: center;
    }

    .mkp-cta-label {
        color: rgba(255, 255, 255, 0.72);
        font-size: 0.8rem;
        font-weight: 900;
        letter-spacing: 0.06em;
        text-transform: uppercase;
    }

    .mkp-cta-title {
        margin-top: 0.75rem;
        font-size: clamp(1.8rem, 3vw, 3rem);
        line-height: 1.18;
        font-weight: 900;
        letter-spacing: -0.03em;
    }

    .mkp-cta-copy {
        margin-top: 0.95rem;
        max-width: 760px;
        color: rgba(255, 255, 255, 0.84);
        font-size: 1rem;
        line-height: 1.95;
        font-weight: 600;
    }

    .mkp-cta-actions {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: 0.8rem;
    }

    .mkp-cta .mkp-secondary,
    .mkp-cta .mkp-ghost {
        background: rgba(255, 255, 255, 0.08);
        border-color: rgba(255, 255, 255, 0.2);
        color: #ffffff;
        box-shadow: none;
    }

    .mkp-cta .mkp-secondary:hover,
    .mkp-cta .mkp-ghost:hover {
        background: rgba(255, 255, 255, 0.14);
        color: #ffffff;
        border-color: rgba(255, 255, 255, 0.36);
        box-shadow: 0 16px 30px rgba(7, 25, 29, 0.18);
    }

    .mkp-cta .mkp-primary {
        background: #ffffff;
        color: #0b7d88;
        box-shadow: 0 20px 40px rgba(7, 25, 29, 0.16);
    }

    .mkp-cta .mkp-primary:hover {
        box-shadow: 0 24px 44px rgba(7, 25, 29, 0.2);
    }

    @media (max-width: 1199px) {
        .mkp-hero,
        .mkp-section-head,
        .mkp-cta-grid {
            grid-template-columns: 1fr;
        }

        .mkp-shell {
            padding-top: 2rem;
            padding-bottom: 4.75rem;
        }

        .mkp-card--hero,
        .mkp-section-block,
        .mkp-cta,
        .mkp-board {
            padding: 2rem;
        }

        .mkp-visual {
            display: grid;
            gap: 1rem;
        }

        .mkp-float {
            position: static;
            width: 100%;
        }

        .mkp-float--top,
        .mkp-float--bottom {
            top: auto;
            right: auto;
            bottom: auto;
            left: auto;
        }

        .mkp-card-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .mkp-board {
            min-height: 560px;
        }

        .mkp-cta-actions {
            justify-content: flex-start;
        }
    }

    @media (max-width: 991px) {
        .mkp-topbar {
            flex-direction: column;
            align-items: stretch;
        }

        .mkp-link,
        .mkp-mail {
            width: 100%;
        }

        .mkp-title {
            font-size: clamp(2.2rem, 7vw, 3.6rem);
        }

        .mkp-subtitle,
        .mkp-section-copy,
        .mkp-cta-copy,
        .mkp-board-copy {
            font-size: 0.98rem;
        }

        .mkp-bullet-grid,
        .mkp-card-grid,
        .mkp-board-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .mkp-story-card {
            grid-template-columns: 84px minmax(0, 1fr);
        }

        .mkp-actions,
        .mkp-cta-actions {
            justify-content: flex-start;
        }
    }

    @media (max-width: 767px) {
        .mkp-shell {
            padding-top: 1.4rem;
            padding-bottom: 4rem;
            padding-inline: 0.85rem;
        }

        .mkp-title {
            font-size: clamp(1.9rem, 10vw, 2.9rem);
            line-height: 1.12;
        }

        .mkp-card--hero,
        .mkp-section-block,
        .mkp-cta,
        .mkp-board {
            padding: 1.45rem;
            border-radius: 28px;
        }

        .mkp-bullet-grid,
        .mkp-card-grid,
        .mkp-board-grid {
            grid-template-columns: 1fr;
        }

        .mkp-board {
            min-height: auto;
        }

        .mkp-visual {
            gap: 0.9rem;
        }

        .mkp-story-card {
            grid-template-columns: 1fr;
        }

        .mkp-story-index {
            justify-items: flex-start;
            text-align: inherit;
        }

        .mkp-actions,
        .mkp-cta-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .mkp-link,
        .mkp-mail,
        .mkp-primary,
        .mkp-secondary,
        .mkp-ghost {
            width: 100%;
        }

        .mkp-info-card,
        .mkp-story-card,
        .mkp-bullet,
        .mkp-stat-card,
        .mkp-spotlight,
        .mkp-float {
            border-radius: 24px;
        }
    }

    @media (max-width: 479px) {
        .mkp-card--hero,
        .mkp-section-block,
        .mkp-cta,
        .mkp-board {
            padding: 1.2rem;
            border-radius: 24px;
        }

        .mkp-bullet,
        .mkp-info-card,
        .mkp-story-card,
        .mkp-stat-card,
        .mkp-spotlight,
        .mkp-float {
            padding: 1rem;
        }

        .mkp-story-number {
            width: 3.2rem;
            height: 3.2rem;
            border-radius: 20px;
            font-size: 1rem;
        }

        .mkp-bullet-text,
        .mkp-info-copy,
        .mkp-story-copy,
        .mkp-float-copy {
            font-size: 0.9rem;
        }
    }
</style>

<div class="mkp-page">
    <section class="mkp-shell">
        <div class="mkp-topbar">
            <a href="<?php echo e($backHref); ?>" class="mkp-link">
                <i class="fa-solid fa-arrow-<?php echo e($isArabic ? 'right' : 'left'); ?> text-xs"></i>
                <span><?php echo e($backLabel); ?></span>
            </a>

            <a href="mailto:<?php echo e($supportEmail); ?>" class="mkp-mail">
                <i class="fa-solid fa-envelope text-[#0b7d88]"></i>
                <span><?php echo e($supportEmail); ?></span>
            </a>
        </div>

        <div class="mkp-hero">
            <article class="mkp-card mkp-card--hero">
                <span class="mkp-eyebrow">
                    <i class="fa-solid fa-sparkles text-xs"></i>
                    <span><?php echo e($page['eyebrow']); ?></span>
                </span>

                <h1 class="mkp-title">
                    <span><?php echo e($page['title']); ?></span>
                    <span class="mkp-title-accent"><?php echo e($titleAccent); ?></span>
                </h1>

                <p class="mkp-subtitle"><?php echo e($page['subtitle']); ?></p>

                <div class="mkp-actions">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($page['primary']['href'] ?? null)): ?>
                        <a href="<?php echo e($page['primary']['href']); ?>" class="mkp-primary">
                            <span><?php echo e($page['primary']['label']); ?></span>
                            <i class="fa-solid fa-arrow-<?php echo e($isArabic ? 'left' : 'right'); ?> text-xs"></i>
                        </a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($page['secondary']['href'] ?? null)): ?>
                        <a href="<?php echo e($page['secondary']['href']); ?>" class="mkp-secondary">
                            <span><?php echo e($page['secondary']['label']); ?></span>
                        </a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <a href="mailto:<?php echo e($supportEmail); ?>" class="mkp-ghost">
                        <i class="fa-solid fa-paper-plane text-xs"></i>
                        <span><?php echo e($isArabic ? 'تواصل سريع مع الفريق' : 'Quick contact with our team'); ?></span>
                    </a>
                </div>

                <div class="mkp-bullet-grid">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $bullets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bullet): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <div class="mkp-bullet">
                            <span class="mkp-bullet-icon">
                                <i class="fa-solid <?php echo e($bulletIcons[$loop->index % count($bulletIcons)]); ?> text-sm"></i>
                            </span>
                            <p class="mkp-bullet-text"><?php echo e($bullet); ?></p>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </article>

            <aside class="mkp-visual">
                <div class="mkp-board">
                    <div class="mkp-board-inner">
                        <span class="mkp-board-tag">
                            <i class="fa-solid fa-chart-line text-xs"></i>
                            <span><?php echo e($opsLabel); ?></span>
                        </span>

                        <h2 class="mkp-board-title"><?php echo e($valueTitle); ?></h2>
                        <p class="mkp-board-copy"><?php echo e($valueBody); ?></p>

                        <div class="mkp-board-grid">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $stats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                <div class="mkp-stat-card">
                                    <div class="mkp-stat-value"><?php echo e($stat['value']); ?></div>
                                    <div class="mkp-stat-label"><?php echo e($stat['label']); ?></div>
                                </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </div>

                        <div class="mkp-spotlight">
                            <div class="mkp-spotlight-title"><?php echo e($proofLabel); ?></div>
                            <div class="mkp-spotlight-heading"><?php echo e($heroCard['title'] ?? $page['title']); ?></div>
                            <div class="mkp-spotlight-copy"><?php echo e($heroCard['text'] ?? $page['subtitle']); ?></div>
                        </div>
                    </div>
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($heroSection): ?>
                    <div class="mkp-float mkp-float--top">
                        <div class="mkp-float-label"><?php echo e($isArabic ? 'مشهد استخدام' : 'Use case'); ?></div>
                        <div class="mkp-float-title"><?php echo e($heroSection['title']); ?></div>
                        <div class="mkp-float-copy"><?php echo e($heroSection['body']); ?></div>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <div class="mkp-float mkp-float--bottom">
                    <div class="mkp-float-label"><?php echo e($isArabic ? 'نقاط التقاط سريعة' : 'Quick takeaways'); ?></div>
                    <div class="mkp-float-title"><?php echo e($isArabic ? 'يمكن فهم الرسالة بسرعة ثم الانتقال للخطوة التالية' : 'Easy to scan, easy to act on'); ?></div>
                    <div class="mkp-float-chips">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $bullets->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bullet): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                            <span class="mkp-float-chip"><?php echo e(\Illuminate\Support\Str::limit($bullet, 28)); ?></span>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                </div>
            </aside>
        </div>

        <div class="mkp-content">
            <section class="mkp-section-block">
                <div class="mkp-section-head">
                    <div>
                        <div class="mkp-section-label"><?php echo e($valueBlocksLabel); ?></div>
                        <h2 class="mkp-section-title"><?php echo e($isArabic ? 'لماذا هذه الصفحة تشد الانتباه؟' : 'Why this page feels stronger'); ?></h2>
                    </div>
                    <p class="mkp-section-copy"><?php echo e($isArabic ? 'تم تقسيم الفكرة إلى بطاقات قصيرة بعناوين مباشرة حتى يلتقط الزائر الفائدة بسرعة، بدون تكدس نصوص أو أقسام باهتة.' : 'The story is chunked into short cards with direct titles so visitors grasp the benefit quickly, without washed-out generic sections.'); ?></p>
                </div>

                <div class="mkp-card-grid">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $cards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <article class="mkp-info-card">
                            <div class="mkp-info-order">0<?php echo e($loop->iteration); ?></div>
                            <span class="mkp-info-icon">
                                <i class="fa-solid <?php echo e($cardIcons[$loop->index % count($cardIcons)]); ?>"></i>
                            </span>
                            <h3 class="mkp-info-title"><?php echo e($card['title']); ?></h3>
                            <p class="mkp-info-copy"><?php echo e($card['text']); ?></p>
                        </article>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </section>

            <section class="mkp-section-block">
                <div class="mkp-section-head">
                    <div>
                        <div class="mkp-section-label"><?php echo e($storyLabel); ?></div>
                        <h2 class="mkp-section-title"><?php echo e($sectionsTitle); ?></h2>
                    </div>
                    <p class="mkp-section-copy"><?php echo e($sectionsBody); ?></p>
                </div>

                <div class="mkp-story-grid">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <article class="mkp-story-card">
                            <div class="mkp-story-index">
                                <span class="mkp-story-number">0<?php echo e($loop->iteration); ?></span>
                                <i class="fa-solid <?php echo e($sectionIcons[$loop->index % count($sectionIcons)]); ?> mkp-story-icon"></i>
                            </div>
                            <div>
                                <h3 class="mkp-story-title"><?php echo e($section['title']); ?></h3>
                                <p class="mkp-story-copy"><?php echo e($section['body']); ?></p>
                            </div>
                        </article>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </section>

            <section class="mkp-cta">
                <div class="mkp-cta-grid">
                    <div>
                        <div class="mkp-cta-label"><?php echo e($ctaEyebrow); ?></div>
                        <h2 class="mkp-cta-title"><?php echo e($ctaTitle); ?></h2>
                        <p class="mkp-cta-copy"><?php echo e($ctaBody); ?></p>
                    </div>

                    <div class="mkp-cta-actions">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($page['primary']['href'] ?? null)): ?>
                            <a href="<?php echo e($page['primary']['href']); ?>" class="mkp-primary">
                                <span><?php echo e($page['primary']['label']); ?></span>
                            </a>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($page['secondary']['href'] ?? null)): ?>
                            <a href="<?php echo e($page['secondary']['href']); ?>" class="mkp-secondary">
                                <span><?php echo e($page['secondary']['label']); ?></span>
                            </a>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <a href="mailto:<?php echo e($supportEmail); ?>" class="mkp-ghost">
                            <i class="fa-solid fa-envelope text-xs"></i>
                            <span><?php echo e($isArabic ? 'راسل الفريق' : 'Email the team'); ?></span>
                        </a>
                    </div>
                </div>
            </section>
        </div>
    </section>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\HR-Genie\web\resources\views\pages\marketing.blade.php ENDPATH**/ ?>