@extends('layouts.dashboard')

@section('title', __('dashboard.nav.settings'))
@section('page_title', __('dashboard.nav.settings'))

@php
    $user = auth()->user()?->loadMissing('company', 'manager');
    $company = $user?->company;
    $isArabic = app()->getLocale() === 'ar';
    $documentCount = $user?->documents()->count() ?? 0;
    $ocrHistoryCount = \App\Models\OcrHistory::where('user_id', $user?->id)->count();
    $unreadNotifications = \App\Models\Notification::forUser($user?->id)->unread()->count();
    $workStartTime = \App\Models\AttendanceSetting::getValue('work_start_time', '09:00');
    $workEndTime = \App\Models\AttendanceSetting::getValue('work_end_time', '17:00');
@endphp

@push('styles')
<style>
    .settings-page {
        display: grid;
        gap: 1.5rem;
        width: 100%;
    }

    .settings-hero {
        display: grid;
        gap: 1.25rem;
        padding: clamp(1.25rem, 1.7vw, 1.75rem);
        border-radius: 28px;
        background:
            radial-gradient(circle at top right, rgba(0, 131, 143, 0.12), transparent 22rem),
            linear-gradient(180deg, rgba(255, 255, 255, 0.98), rgba(248, 250, 252, 0.96));
        border: 1px solid rgba(226, 232, 240, 0.85);
        box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08);
    }

    .settings-hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.55rem;
        width: fit-content;
        padding: 0.55rem 0.9rem;
        border-radius: 999px;
        background: rgba(0, 131, 143, 0.1);
        color: #0b7285;
        font-size: 0.82rem;
        font-weight: 800;
    }

    .settings-hero-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 0.9rem;
    }

    .settings-hero-stat {
        padding: 1rem;
        border-radius: 22px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
    }

    .settings-hero-stat p {
        margin: 0;
        color: #64748b;
        font-size: 0.76rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .settings-hero-stat strong {
        display: block;
        margin-top: 0.45rem;
        color: #0f172a;
        font-size: 1.2rem;
        font-weight: 900;
    }

    .settings-layout {
        display: grid;
        gap: 1.5rem;
        align-items: start;
    }

    .settings-panel {
        display: grid;
        gap: 1rem;
    }

    .settings-card {
        background: #fff;
        border-radius: 26px;
        border: 1px solid rgba(226, 232, 240, 0.85);
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.06);
        overflow: hidden;
    }

    .settings-card__header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 1rem;
        padding: 1.3rem 1.4rem 1rem;
        border-bottom: 1px solid #eef2f7;
    }

    .settings-card__body {
        padding: 1.35rem 1.4rem 1.45rem;
    }

    .settings-card__title {
        color: #0f172a;
        font-size: 1.05rem;
        font-weight: 900;
    }

    .settings-card__subtitle {
        margin-top: 0.35rem;
        color: #64748b;
        font-size: 0.88rem;
        line-height: 1.7;
    }

    .settings-user-summary {
        display: flex;
        flex-direction: column;
        gap: 1.2rem;
    }

    .settings-user-head {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .settings-user-avatar {
        width: 72px;
        height: 72px;
        border-radius: 24px;
        object-fit: cover;
        border: 4px solid rgba(255, 255, 255, 0.98);
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.15);
    }

    .settings-chip-row {
        display: flex;
        flex-wrap: wrap;
        gap: 0.65rem;
    }

    .settings-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.55rem 0.85rem;
        border-radius: 999px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #334155;
        font-size: 0.78rem;
        font-weight: 700;
    }

    .settings-grid {
        display: grid;
        grid-template-columns: repeat(1, minmax(0, 1fr));
        gap: 0.9rem;
    }

    .settings-field {
        padding: 1rem;
        border-radius: 20px;
        background: linear-gradient(180deg, #ffffff, #f8fafc);
        border: 1px solid #e2e8f0;
    }

    .settings-field__label {
        display: block;
        color: #94a3b8;
        font-size: 0.74rem;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .settings-field__value {
        margin-top: 0.5rem;
        color: #0f172a;
        font-size: 1rem;
        font-weight: 800;
        line-height: 1.7;
        word-break: break-word;
    }

    .settings-actions {
        display: grid;
        gap: 0.8rem;
    }

    .settings-action {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1rem 1.05rem;
        border-radius: 20px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }

    .settings-action:hover {
        transform: translateY(-1px);
        border-color: rgba(0, 131, 143, 0.18);
        box-shadow: 0 12px 24px rgba(15, 23, 42, 0.06);
    }

    .settings-action__icon {
        width: 2.9rem;
        height: 2.9rem;
        border-radius: 18px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        color: #0b7285;
        background: rgba(0, 131, 143, 0.1);
        flex-shrink: 0;
    }

    .settings-action__meta {
        flex: 1;
        min-width: 0;
    }

    .settings-action__title {
        color: #0f172a;
        font-size: 0.95rem;
        font-weight: 800;
    }

    .settings-action__caption {
        margin-top: 0.25rem;
        color: #64748b;
        font-size: 0.8rem;
        line-height: 1.6;
    }

    .settings-language-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.8rem;
    }

    .settings-language-link {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.55rem;
        min-height: 58px;
        border-radius: 18px;
        border: 1px solid #dbe3ee;
        background: #f8fafc;
        color: #334155;
        font-weight: 800;
        transition: 0.2s ease;
    }

    .settings-language-link:hover,
    .settings-language-link.is-active {
        color: #fff;
        background: #00838f;
        border-color: #00838f;
        box-shadow: 0 12px 28px rgba(0, 131, 143, 0.18);
    }

    .settings-form-grid {
        display: grid;
        gap: 1rem;
    }

    .settings-label {
        display: block;
        margin-bottom: 0.45rem;
        color: #334155;
        font-size: 0.86rem;
        font-weight: 800;
    }

    .settings-input {
        width: 100%;
        min-height: 52px;
        border-radius: 18px;
        border: 1px solid #dbe3ee;
        background: #f8fafc;
        padding: 0.9rem 1rem;
        color: #0f172a;
        transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
    }

    .settings-input:focus {
        outline: none;
        border-color: #00838f;
        background: #fff;
        box-shadow: 0 0 0 4px rgba(0, 131, 143, 0.12);
    }

    .settings-submit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.55rem;
        min-height: 52px;
        padding: 0.95rem 1.15rem;
        border-radius: 18px;
        background: #132338;
        color: #fff;
        font-weight: 800;
        box-shadow: 0 16px 32px rgba(19, 35, 56, 0.18);
        transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
    }

    .settings-submit:hover {
        transform: translateY(-1px);
        background: #0f2f46;
        box-shadow: 0 20px 36px rgba(19, 35, 56, 0.22);
    }

    .settings-alert {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 1rem 1.1rem;
        border-radius: 20px;
        border: 1px solid transparent;
        font-size: 0.9rem;
        font-weight: 700;
    }

    .settings-alert--success {
        background: #ecfdf5;
        border-color: #bbf7d0;
        color: #166534;
    }

    .settings-alert--info {
        background: #eff6ff;
        border-color: #bfdbfe;
        color: #1d4ed8;
    }

    .settings-mini-list {
        display: grid;
        gap: 0.75rem;
    }

    .settings-mini-item {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 1rem;
        padding: 0.95rem 1rem;
        border-radius: 18px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
    }

    .settings-mini-item strong {
        color: #0f172a;
        font-weight: 900;
    }

    .num-font {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    @media (min-width: 768px) {
        .settings-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (min-width: 1280px) {
        .settings-hero {
            grid-template-columns: minmax(0, 1.3fr) minmax(320px, 0.95fr);
            align-items: end;
        }

        .settings-layout {
            grid-template-columns: minmax(0, 1.35fr) minmax(320px, 0.9fr);
        }
    }
</style>
@endpush

@section('content')
<div class="settings-page max-w-[1500px] mx-auto">
    @if (session('success'))
        <div class="settings-alert settings-alert--success">
            <i class="fa-solid fa-circle-check"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if (session('status') === 'password-updated')
        <div class="settings-alert settings-alert--info">
            <i class="fa-solid fa-shield-halved"></i>
            <span>{{ __('profile.password_updated') }}</span>
        </div>
    @endif

    <section class="settings-hero">
        <div class="space-y-4">
            <span class="settings-hero-badge">
                <i class="fa-solid fa-sliders"></i>
                {{ $isArabic ? 'مركز التحكم الشخصي' : 'Personal Control Center' }}
            </span>

            <div class="settings-user-summary">
                <div class="settings-user-head">
                    <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="settings-user-avatar">
                    <div class="min-w-0">
                        <h2 class="text-3xl font-black text-slate-900 truncate">{{ $user->name }}</h2>
                        <p class="mt-1 text-sm text-slate-500">{{ $user->job_title ?: ($isArabic ? 'بدون مسمى وظيفي' : 'No job title yet') }}</p>
                        <div class="settings-chip-row mt-3">
                            <span class="settings-chip">
                                <i class="fa-solid fa-envelope"></i>
                                <span class="num-font">{{ $user->email }}</span>
                            </span>
                            <span class="settings-chip">
                                <i class="fa-solid fa-building"></i>
                                <span>{{ $company?->name ?: ($isArabic ? 'بدون شركة' : 'No company') }}</span>
                            </span>
                            <span class="settings-chip">
                                <i class="fa-solid fa-id-badge"></i>
                                <span class="num-font">{{ $user->employee_id ?: 'N/A' }}</span>
                            </span>
                        </div>
                    </div>
                </div>

                <p class="max-w-3xl text-sm leading-7 text-slate-500 sm:text-base">
                    {{ $isArabic
                        ? 'من هنا تراجع بياناتك الأساسية، تغيّر كلمة المرور، وتصل سريعًا إلى الصفحات المرتبطة بحسابك وشركتك.'
                        : 'Review your core account details, update your password, and jump quickly to the pages tied to your profile and company.' }}
                </p>
            </div>
        </div>

        <div class="settings-hero-stats">
            <div class="settings-hero-stat">
                <p>{{ $isArabic ? 'المستندات' : 'Documents' }}</p>
                <strong>{{ number_format($documentCount) }}</strong>
            </div>
            <div class="settings-hero-stat">
                <p>{{ $isArabic ? 'نتائج OCR' : 'OCR Records' }}</p>
                <strong>{{ number_format($ocrHistoryCount) }}</strong>
            </div>
            <div class="settings-hero-stat">
                <p>{{ $isArabic ? 'إشعارات غير مقروءة' : 'Unread Alerts' }}</p>
                <strong>{{ number_format($unreadNotifications) }}</strong>
            </div>
        </div>
    </section>

    <div class="settings-layout">
        <div class="settings-panel">
            <section class="settings-card">
                <div class="settings-card__header">
                    <div>
                        <h3 class="settings-card__title">{{ $isArabic ? 'معلومات الحساب' : 'Account Overview' }}</h3>
                        <p class="settings-card__subtitle">
                            {{ $isArabic
                                ? 'ملخص سريع لبياناتك الشخصية والوظيفية الحالية مع روابط التعديل المباشر.'
                                : 'A quick summary of your personal and work details with direct edit access.' }}
                        </p>
                    </div>
                    <a href="{{ route('profile.edit') }}" class="settings-language-link is-active" style="min-height: 44px; padding: 0.65rem 1rem;">
                        <i class="fa-solid fa-pen"></i>
                        <span>{{ $isArabic ? 'تعديل' : 'Edit' }}</span>
                    </a>
                </div>
                <div class="settings-card__body">
                    <div class="settings-grid">
                        <div class="settings-field">
                            <span class="settings-field__label">{{ $isArabic ? 'الاسم' : 'Name' }}</span>
                            <p class="settings-field__value">{{ $user->name }}</p>
                        </div>
                        <div class="settings-field">
                            <span class="settings-field__label">{{ $isArabic ? 'المسمى الوظيفي' : 'Job Title' }}</span>
                            <p class="settings-field__value">{{ $user->job_title ?: ($isArabic ? 'غير محدد' : 'Not set') }}</p>
                        </div>
                        <div class="settings-field">
                            <span class="settings-field__label">{{ $isArabic ? 'البريد الإلكتروني' : 'Email' }}</span>
                            <p class="settings-field__value num-font">{{ $user->email }}</p>
                        </div>
                        <div class="settings-field">
                            <span class="settings-field__label">{{ $isArabic ? 'الهاتف' : 'Phone' }}</span>
                            <p class="settings-field__value num-font">{{ $user->phone ?: ($isArabic ? 'غير مضاف' : 'Not added') }}</p>
                        </div>
                        <div class="settings-field">
                            <span class="settings-field__label">{{ $isArabic ? 'القسم' : 'Department' }}</span>
                            <p class="settings-field__value">{{ $user->department ?: ($isArabic ? 'غير محدد' : 'Not set') }}</p>
                        </div>
                        <div class="settings-field">
                            <span class="settings-field__label">{{ $isArabic ? 'المدير المباشر' : 'Manager' }}</span>
                            <p class="settings-field__value">{{ $user->manager?->name ?: ($isArabic ? 'غير محدد' : 'Not assigned') }}</p>
                        </div>
                    </div>

                    <div class="settings-chip-row mt-5">
                        <a href="{{ route('profile.index') }}" class="settings-chip">
                            <i class="fa-solid fa-id-card"></i>
                            <span>{{ $isArabic ? 'عرض الملف الشخصي' : 'View profile' }}</span>
                        </a>
                        <a href="{{ route('profile.edit') }}" class="settings-chip">
                            <i class="fa-solid fa-user-pen"></i>
                            <span>{{ $isArabic ? 'تعديل البيانات' : 'Edit details' }}</span>
                        </a>
                    </div>
                </div>
            </section>

            <section class="settings-card">
                <div class="settings-card__header">
                    <div>
                        <h3 class="settings-card__title">{{ $isArabic ? 'الأمان وكلمة المرور' : 'Security & Password' }}</h3>
                        <p class="settings-card__subtitle">
                            {{ $isArabic
                                ? 'حدّث كلمة المرور الخاصة بك من هنا باستخدام كلمة المرور الحالية.'
                                : 'Update your password here using your current password.' }}
                        </p>
                    </div>
                    <span class="settings-chip">
                        <i class="fa-solid fa-lock"></i>
                        <span>{{ $isArabic ? 'محمي' : 'Protected' }}</span>
                    </span>
                </div>
                <div class="settings-card__body">
                    <form method="post" action="{{ route('password.update') }}" class="settings-form-grid">
                        @csrf
                        @method('PUT')

                        <div>
                            <label for="current_password" class="settings-label">{{ __('profile.current_password') }}</label>
                            <input id="current_password" name="current_password" type="password" autocomplete="current-password" class="settings-input">
                            @error('current_password', 'updatePassword')
                                <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="settings-grid" style="gap: 1rem;">
                            <div>
                                <label for="password" class="settings-label">{{ __('profile.new_password') }}</label>
                                <input id="password" name="password" type="password" autocomplete="new-password" class="settings-input">
                                @error('password', 'updatePassword')
                                    <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="password_confirmation" class="settings-label">{{ __('profile.confirm_password') }}</label>
                                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" class="settings-input">
                                @error('password_confirmation', 'updatePassword')
                                    <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-3">
                            <button type="submit" class="settings-submit">
                                <i class="fa-solid fa-shield-halved"></i>
                                <span>{{ __('profile.save') }}</span>
                            </button>
                        </div>
                    </form>
                </div>
            </section>
        </div>

        <div class="settings-panel">
            <section class="settings-card">
                <div class="settings-card__header">
                    <div>
                        <h3 class="settings-card__title">{{ $isArabic ? 'الوصول السريع' : 'Quick Access' }}</h3>
                        <p class="settings-card__subtitle">
                            {{ $isArabic
                                ? 'اختصارات مباشرة لأكثر الصفحات المرتبطة بحسابك واستخدامك اليومي.'
                                : 'Direct shortcuts to the pages most tied to your account and daily use.' }}
                        </p>
                    </div>
                </div>
                <div class="settings-card__body">
                    <div class="settings-actions">
                        <a href="{{ route('profile.edit') }}" class="settings-action">
                            <span class="settings-action__icon"><i class="fa-solid fa-user-pen"></i></span>
                            <span class="settings-action__meta">
                                <span class="settings-action__title">{{ $isArabic ? 'تعديل الملف الشخصي' : 'Edit profile' }}</span>
                                <span class="settings-action__caption">{{ $isArabic ? 'تحديث بياناتك الأساسية ومعلومات التواصل.' : 'Update your core profile and contact details.' }}</span>
                            </span>
                            <i class="fa-solid fa-chevron-{{ $isArabic ? 'left' : 'right' }} text-slate-400"></i>
                        </a>

                        <a href="{{ route('notifications.index') }}" class="settings-action">
                            <span class="settings-action__icon"><i class="fa-solid fa-bell"></i></span>
                            <span class="settings-action__meta">
                                <span class="settings-action__title">{{ $isArabic ? 'الإشعارات' : 'Notifications' }}</span>
                                <span class="settings-action__caption">{{ $isArabic ? 'لديك ' . $unreadNotifications . ' إشعار غير مقروء.' : $unreadNotifications . ' unread notifications waiting for review.' }}</span>
                            </span>
                            <i class="fa-solid fa-chevron-{{ $isArabic ? 'left' : 'right' }} text-slate-400"></i>
                        </a>

                        <a href="{{ route('documents.index') }}" class="settings-action">
                            <span class="settings-action__icon"><i class="fa-solid fa-folder-open"></i></span>
                            <span class="settings-action__meta">
                                <span class="settings-action__title">{{ $isArabic ? 'مستنداتي' : 'My documents' }}</span>
                                <span class="settings-action__caption">{{ $isArabic ? 'الوصول السريع إلى الملفات والمستندات الشخصية.' : 'Quick access to your personal files and documents.' }}</span>
                            </span>
                            <i class="fa-solid fa-chevron-{{ $isArabic ? 'left' : 'right' }} text-slate-400"></i>
                        </a>

                        <a href="{{ route('dashboard.ocr') }}" class="settings-action">
                            <span class="settings-action__icon"><i class="fa-solid fa-file-waveform"></i></span>
                            <span class="settings-action__meta">
                                <span class="settings-action__title">{{ $isArabic ? 'استخراج النصوص OCR' : 'OCR workspace' }}</span>
                                <span class="settings-action__caption">{{ $isArabic ? 'مراجعة سجل OCR ورفع ملفات جديدة.' : 'Review OCR history and upload new files.' }}</span>
                            </span>
                            <i class="fa-solid fa-chevron-{{ $isArabic ? 'left' : 'right' }} text-slate-400"></i>
                        </a>

                        @if($company)
                            <a href="{{ route('dashboard.company') }}" class="settings-action">
                                <span class="settings-action__icon"><i class="fa-solid fa-building"></i></span>
                                <span class="settings-action__meta">
                                    <span class="settings-action__title">{{ $isArabic ? 'بيانات الشركة' : 'Company profile' }}</span>
                                    <span class="settings-action__caption">{{ $isArabic ? 'عرض معلومات الشركة ورمز الانضمام الحالي.' : 'View company information and the current join code.' }}</span>
                                </span>
                                <i class="fa-solid fa-chevron-{{ $isArabic ? 'left' : 'right' }} text-slate-400"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </section>

            <section class="settings-card">
                <div class="settings-card__header">
                    <div>
                        <h3 class="settings-card__title">{{ $isArabic ? 'التفضيلات' : 'Preferences' }}</h3>
                        <p class="settings-card__subtitle">
                            {{ $isArabic
                                ? 'بدّل لغة الواجهة بسرعة من هنا.'
                                : 'Switch the interface language quickly from here.' }}
                        </p>
                    </div>
                </div>
                <div class="settings-card__body">
                    <div class="settings-language-grid">
                        <a href="{{ route('locale.switch', 'ar') }}" class="settings-language-link {{ $isArabic ? 'is-active' : '' }}">
                            <i class="fa-solid fa-language"></i>
                            <span>العربية</span>
                        </a>
                        <a href="{{ route('locale.switch', 'en') }}" class="settings-language-link {{ !$isArabic ? 'is-active' : '' }}">
                            <i class="fa-solid fa-globe"></i>
                            <span>English</span>
                        </a>
                    </div>
                    <div class="settings-mini-list mt-4">
                        <div class="settings-mini-item">
                            <div>
                                <p class="text-sm font-semibold text-slate-500">{{ $isArabic ? 'اللغة الحالية' : 'Current language' }}</p>
                                <strong>{{ $isArabic ? 'العربية' : 'English' }}</strong>
                            </div>
                            <i class="fa-solid fa-check text-emerald-500 mt-1"></i>
                        </div>
                        <div class="settings-mini-item">
                            <div>
                                <p class="text-sm font-semibold text-slate-500">{{ $isArabic ? 'تنسيق الوقت' : 'Work hours' }}</p>
                                <strong class="num-font">{{ $workStartTime }} - {{ $workEndTime }}</strong>
                            </div>
                            <i class="fa-solid fa-clock text-[#00838f] mt-1"></i>
                        </div>
                    </div>
                </div>
            </section>

            <section class="settings-card">
                <div class="settings-card__header">
                    <div>
                        <h3 class="settings-card__title">{{ $isArabic ? 'الشركة والدوام' : 'Company & Work' }}</h3>
                        <p class="settings-card__subtitle">
                            {{ $isArabic
                                ? 'معلومات سريعة عن شركتك الحالية والبيانات التشغيلية المرتبطة بك.'
                                : 'Quick details about your current company and work context.' }}
                        </p>
                    </div>
                </div>
                <div class="settings-card__body">
                    <div class="settings-mini-list">
                        <div class="settings-mini-item">
                            <div>
                                <p class="text-sm font-semibold text-slate-500">{{ $isArabic ? 'الشركة' : 'Company' }}</p>
                                <strong>{{ $company?->name ?: ($isArabic ? 'غير متاحة' : 'Unavailable') }}</strong>
                            </div>
                            <i class="fa-solid fa-building text-[#00838f] mt-1"></i>
                        </div>
                        <div class="settings-mini-item">
                            <div>
                                <p class="text-sm font-semibold text-slate-500">{{ $isArabic ? 'رمز الانضمام' : 'Join code' }}</p>
                                <strong class="num-font">{{ $company?->join_code ?: 'N/A' }}</strong>
                            </div>
                            <i class="fa-solid fa-hashtag text-[#00838f] mt-1"></i>
                        </div>
                        <div class="settings-mini-item">
                            <div>
                                <p class="text-sm font-semibold text-slate-500">{{ $isArabic ? 'تاريخ التعيين' : 'Hire date' }}</p>
                                <strong class="num-font">{{ $user->hire_date?->format('Y-m-d') ?: 'N/A' }}</strong>
                            </div>
                            <i class="fa-solid fa-calendar-check text-[#00838f] mt-1"></i>
                        </div>
                        <div class="settings-mini-item">
                            <div>
                                <p class="text-sm font-semibold text-slate-500">{{ $isArabic ? 'سنوات الخدمة' : 'Years of service' }}</p>
                                <strong class="num-font">{{ $user->years_of_service ?? 0 }}</strong>
                            </div>
                            <i class="fa-solid fa-briefcase text-[#00838f] mt-1"></i>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>
@endsection
