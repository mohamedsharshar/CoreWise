@extends('layouts.dashboard')

@section('title', __('ats.title_ats'))
@section('page_title', __('ats.page_title_ats'))

@section('content')
@php
    $isAdmin = auth()->user()?->hasRole(['admin', 'super-admin']) ?? false;
    $candidatesRouteName = $isAdmin ? 'admin.candidates' : 'hr.candidates';
    $atsRoutePrefix = $isAdmin ? 'admin.ats' : 'hr.ats';
@endphp
<div class="kb-wrap">

    {{-- ───── Header Bar ───── --}}
    <div class="kb-header">
        <div class="kb-header__start">
            <h2 class="kb-header__title">{{ __('ats.page_title_ats') }}</h2>
            <span class="kb-ai-badge">
                <i class="fa-solid fa-wand-magic-sparkles"></i> {{ __('ats.ai_analysis_active') }}
            </span>
        </div>
        <div class="kb-header__end">
            <button onclick="location.reload()" class="kb-btn kb-btn--ghost" title="{{ __('ats.refresh') }}">
                <i class="fa-solid fa-refresh"></i> {{ __('ats.refresh') }}
            </button>
            <button onclick="openAddCandidateModal()" class="kb-btn kb-btn--primary">
                <i class="fa-solid fa-plus"></i> {{ __('ats.add_candidate') }}
            </button>
        </div>
    </div>

    {{-- ───── Toolbar ───── --}}
    <div class="kb-toolbar">
        <form method="GET" action="{{ route($candidatesRouteName) }}" class="kb-toolbar__filters">
            <div class="kb-select-wrap">
                <select name="job_id" onchange="this.form.submit()" class="kb-select">
                    <option value="">{{ __('ats.all_jobs') }}</option>
                    @foreach($jobs as $job)
                        <option value="{{ $job->id }}" {{ $selectedJobId == $job->id ? 'selected' : '' }}>{{ $job->title }}</option>
                    @endforeach
                </select>
                <i class="fa-solid fa-chevron-down kb-select-wrap__icon"></i>
            </div>
            @if($selectedJobId)
                <a href="{{ route($candidatesRouteName) }}" class="kb-clear-filter">
                    <i class="fa-solid fa-xmark"></i> {{ __('ats.clear_filter') }}
                </a>
            @endif
        </form>

        <div class="kb-toolbar__end">
            {{-- HR Avatars --}}
            <div class="kb-avatars">
                @php
                $hrUsers = \App\Models\User::where('company_id', auth()->user()->company_id)
                    ->whereHas('roles', function($q) { $q->where('name', 'hr'); })
                    ->take(3)->get();
                @endphp
                @foreach($hrUsers as $hrUser)
                <img class="kb-avatars__img" src="{{ $hrUser->avatar_url }}" alt="{{ $hrUser->name }}" title="{{ $hrUser->name }}">
                @endforeach
                <button class="kb-avatars__add" title="{{ __('ats.add_user') }}" onclick="openAddCandidateModal()">
                    <i class="fa-solid fa-plus"></i>
                </button>
            </div>

            <div class="kb-toolbar__sep"></div>

            {{-- View Toggle --}}
            <div class="kb-view-toggle">
                <button class="kb-view-toggle__btn active" id="viewBoard" onclick="setView('board')" title="{{ __('ats.board_view') }}">
                    <i class="fa-solid fa-border-all"></i>
                </button>
                <button class="kb-view-toggle__btn" id="viewList" onclick="setView('list')" title="{{ __('ats.list_view') }}">
                    <i class="fa-solid fa-list"></i>
                </button>
            </div>
        </div>
    </div>

    {{-- ───── Kanban Board ───── --}}
    <div class="kb-board" id="kanbanBoard">
        @php
        $columns = [
            ['key' => 'new', 'label' => __('ats.statuses.new'), 'color' => 'blue', 'icon' => 'fa-user-plus'],
            ['key' => 'reviewing', 'label' => __('ats.column_reviewing'), 'color' => 'purple', 'icon' => 'fa-robot'],
            ['key' => 'interview', 'label' => __('ats.column_interview'), 'color' => 'orange', 'icon' => 'fa-calendar-check'],
            ['key' => 'shortlisted', 'label' => __('ats.statuses.shortlisted'), 'color' => 'teal', 'icon' => 'fa-file-contract'],
            ['key' => 'hired', 'label' => __('ats.statuses.hired'), 'color' => 'green', 'icon' => 'fa-circle-check'],
        ];
        @endphp

        @foreach($columns as $col)
        <div class="kb-col" data-status="{{ $col['key'] }}">
            <div class="kb-col__head">
                <div class="kb-col__head-start">
                    <span class="kb-col__dot kb-col__dot--{{ $col['color'] }}"></span>
                    <h3 class="kb-col__title">{{ $col['label'] }}</h3>
                    <span class="kb-col__count">{{ $candidates[$col['key']]->count() }}</span>
                </div>
                <button class="kb-col__menu" onclick="toggleColMenu(this)" title="{{ __('ats.options') }}">
                    <i class="fa-solid fa-ellipsis"></i>
                </button>
                <div class="kb-col__dropdown hidden">
                    <button onclick="collapseCol(this)"><i class="fa-solid fa-compress"></i> {{ __('ats.collapse') }}</button>
                    <button onclick="sortCol(this, 'date')"><i class="fa-solid fa-arrow-down-short-wide"></i> {{ __('ats.sort_by_date') }}</button>
                    <button onclick="sortCol(this, 'score')"><i class="fa-solid fa-star"></i> {{ __('ats.sort_by_score') }}</button>
                </div>
            </div>

            <div class="kb-col__body"
                 ondrop="handleDrop(event, '{{ $col['key'] }}')"
                 ondragover="handleDragOver(event)"
                 ondragleave="handleDragLeave(event)">

                @forelse($candidates[$col['key']] as $candidate)
                <div class="kb-card kb-card--{{ $col['color'] }}"
                     draggable="true"
                     data-candidate-id="{{ $candidate->id }}"
                     data-score="{{ $candidate->ai_score ?? 0 }}"
                     data-date="{{ $candidate->created_at }}"
                     ondragstart="handleDragStart(event)"
                     ondragend="handleDragEnd(event)">

                    {{-- AI Score --}}
                    @if($candidate->ai_score)
                    <div class="kb-card__score {{ $candidate->ai_score >= 80 ? 'kb-card__score--high' : ($candidate->ai_score >= 50 ? 'kb-card__score--mid' : 'kb-card__score--low') }}">
                        <i class="fa-solid fa-wand-magic-sparkles"></i> {{ $candidate->ai_score }}%
                    </div>
                    @endif

                    {{-- Candidate Info --}}
                    <div class="kb-card__profile {{ $candidate->ai_score ? 'kb-card__profile--with-score' : '' }}">
                        <img src="{{ $candidate->avatar_url }}" class="kb-card__avatar" alt="{{ $candidate->name }}">
                        <div class="kb-card__info">
                            <h4 class="kb-card__name">{{ $candidate->name }}</h4>
                            <p class="kb-card__role">{{ $candidate->position }}</p>
                        </div>
                    </div>

                    {{-- Skills (new column) --}}
                    @if($col['key'] === 'new' && $candidate->skills && is_array($candidate->skills))
                    <div class="kb-card__skills">
                        @foreach(array_slice($candidate->skills, 0, 3) as $skill)
                        <span class="kb-card__skill">{{ $skill }}</span>
                        @endforeach
                    </div>
                    @endif

                    {{-- AI Analysis (reviewing column) --}}
                    @if($col['key'] === 'reviewing' && $candidate->ai_analysis && isset($candidate->ai_analysis['summary']))
                    <div class="kb-card__ai-summary">
                        <i class="fa-solid fa-check-circle"></i>
                        {{ Str::limit($candidate->ai_analysis['summary'], 80) }}
                    </div>
                    @endif

                    {{-- Interview Info (interview column) --}}
                    @if($col['key'] === 'interview')
                    <div class="kb-card__interview">
                        <div class="kb-card__interview-date">
                            <i class="fa-regular fa-calendar"></i>
                            <span class="num-font">{{ $candidate->reviewed_at ? $candidate->reviewed_at->format('d/m/Y H:i') : __('ats.not_scheduled') }}</span>
                        </div>
                        <p class="kb-card__interview-status">
                            {{ $candidate->reviewed_at ? __('ats.interview_scheduled') : __('ats.awaiting_schedule') }}
                        </p>
                    </div>
                    <button onclick="scheduleInterview({{ $candidate->id }}, '{{ addslashes($candidate->name) }}')" class="kb-card__action-btn kb-card__action-btn--orange">
                        <i class="fa-solid fa-calendar-plus"></i> {{ __('ats.schedule_interview') }}
                    </button>
                    @endif

                    {{-- Offer Info (shortlisted column) --}}
                    @if($col['key'] === 'shortlisted' && $candidate->ai_score)
                    <div class="kb-card__offer-score">
                        <span>{{ __('ats.ai_score') }}</span>
                        <span class="num-font">{{ $candidate->ai_score }}%</span>
                    </div>
                    @endif

                    {{-- Hired badge --}}
                    @if($col['key'] === 'hired')
                    <span class="kb-card__hired-badge">{{ __('ats.new_employee') }}</span>
                    <button onclick="startOnboarding({{ $candidate->id }}, '{{ addslashes($candidate->name) }}')" class="kb-card__action-btn kb-card__action-btn--green">
                        {{ __('ats.start_onboarding') }}
                    </button>
                    @endif

                    {{-- Footer --}}
                    <div class="kb-card__foot">
                        <span class="kb-card__date num-font">{{ $candidate->applied_at ? $candidate->applied_at->diffForHumans() : ($candidate->created_at ? $candidate->created_at->diffForHumans() : __('ats.one_day_ago')) }}</span>
                        <div class="kb-card__foot-actions">
                            @if($col['key'] === 'reviewing')
                            <button onclick="viewAnalysis({{ $candidate->id }})" class="kb-card__link kb-card__link--purple">{{ __('ats.view_analysis') }}</button>
                            @else
                            <button onclick="viewCandidate({{ $candidate->id }})" class="kb-card__foot-btn" title="{{ __('ats.view_details') }}">
                                <i class="fa-regular fa-eye"></i>
                            </button>
                            @if($candidate->resume_path)
                            <a href="{{ route($atsRoutePrefix . '.resume', $candidate->id) }}" class="kb-card__foot-btn" title="{{ __('ats.download_resume') }}">
                                <i class="fa-solid fa-file-pdf"></i>
                            </a>
                            @endif
                            @endif
                        </div>
                    </div>
                </div>
                @empty
                <div class="kb-col__empty">
                    @if($col['key'] === 'shortlisted')
                    <div class="kb-col__drop-zone">
                        <i class="fa-solid fa-arrows-up-down-left-right"></i>
                        <p>{{ __('ats.drag_here') }}</p>
                    </div>
                    @else
                    <i class="fa-solid fa-inbox"></i>
                    <p>
                        @switch($col['key'])
                            @case('new') {{ __('ats.no_new_applicants') }} @break
                            @case('reviewing') {{ __('ats.no_reviewing_candidates') }} @break
                            @case('interview') {{ __('ats.no_scheduled_interviews') }} @break
                            @case('hired') {{ __('ats.no_new_employees') }} @break
                        @endswitch
                    </p>
                    @endif
                </div>
                @endforelse
            </div>
        </div>
        @endforeach
    </div>

    {{-- ───── List View (hidden by default) ───── --}}
    <div class="kb-list hidden" id="kanbanList">
        <div class="kb-list__scroll">
            <table class="kb-list__table">
                <thead>
                    <tr>
                        <th class="text-right">{{ __('ats.candidate') }}</th>
                        <th>{{ __('ats.position') }}</th>
                        <th>{{ __('ats.status') }}</th>
                        <th>{{ __('ats.ai_score') }}</th>
                        <th>{{ __('ats.applied_date') }}</th>
                        <th>{{ __('ats.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                    $allCandidates = collect();
                    foreach($candidates as $group) { $allCandidates = $allCandidates->merge($group); }
                    $allCandidates = $allCandidates->sortByDesc('created_at');
                    @endphp
                    @forelse($allCandidates as $candidate)
                    <tr>
                        <td>
                            <div class="kb-list__applicant">
                                <img src="{{ $candidate->avatar_url }}" class="kb-list__avatar" alt="{{ $candidate->name }}">
                                <div>
                                    <span class="kb-list__name">{{ $candidate->name }}</span>
                                    <span class="kb-list__email">{{ $candidate->email }}</span>
                                </div>
                            </div>
                        </td>
                        <td><span class="kb-list__position">{{ $candidate->position }}</span></td>
                        <td>
                            <span class="kb-badge kb-badge--{{ $candidate->status }}">
                                @switch($candidate->status)
                                    @case('new') <i class="fa-solid fa-circle-dot"></i> {{ __('ats.statuses.new') }} @break
                                    @case('reviewing') <i class="fa-solid fa-robot"></i> {{ __('ats.statuses.reviewing') }} @break
                                    @case('interview') <i class="fa-solid fa-calendar"></i> {{ __('ats.statuses.interview') }} @break
                                    @case('shortlisted') <i class="fa-solid fa-star"></i> {{ __('ats.statuses.shortlisted') }} @break
                                    @case('hired') <i class="fa-solid fa-check-circle"></i> {{ __('ats.statuses.hired') }} @break
                                @endswitch
                            </span>
                        </td>
                        <td>
                            @if($candidate->ai_score)
                            <span class="kb-list__score {{ $candidate->ai_score >= 80 ? 'kb-list__score--high' : ($candidate->ai_score >= 50 ? 'kb-list__score--mid' : 'kb-list__score--low') }} num-font">
                                {{ $candidate->ai_score }}%
                            </span>
                            @else
                            <span class="kb-list__no-score">—</span>
                            @endif
                        </td>
                        <td><span class="kb-list__date num-font">{{ $candidate->applied_at ? $candidate->applied_at->format('d/m/Y') : '-' }}</span></td>
                        <td>
                            <div class="kb-list__actions">
                                <button onclick="viewCandidate({{ $candidate->id }})" class="kb-icon-btn kb-icon-btn--view" title="{{ __('ats.view') }}"><i class="fa-regular fa-eye"></i></button>
                                @if($candidate->resume_path)
                                <a href="{{ route($atsRoutePrefix . '.resume', $candidate->id) }}" class="kb-icon-btn kb-icon-btn--info" title="{{ __('ats.download') }}"><i class="fa-solid fa-download"></i></a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-8 text-gray-400">{{ __('ats.no_applicants') }}</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- ───── Add Candidate Modal ───── --}}
<div id="addCandidateModal" class="kb-modal hidden">
    <div class="kb-modal__backdrop" onclick="closeAddCandidateModal()"></div>
    <div class="kb-modal__panel" style="max-width: 560px;">
        <div class="kb-modal__head">
            <h3><i class="fa-solid fa-user-plus"></i> {{ __('ats.add_candidate_title') }}</h3>
            <button onclick="closeAddCandidateModal()" class="kb-modal__close"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form id="addCandidateForm" class="kb-modal__body">
            <div class="kb-field">
                <label class="kb-field__label">{{ __('ats.applicant_name') }} *</label>
                <input type="text" id="candidateName" class="kb-field__input" required placeholder="{{ __('ats.candidate_name_placeholder') }}">
            </div>
            <div class="kb-field-row">
                <div class="kb-field">
                    <label class="kb-field__label">{{ __('ats.applicant_email') }} *</label>
                    <input type="email" id="candidateEmail" class="kb-field__input" required placeholder="example@email.com" dir="ltr">
                </div>
                <div class="kb-field">
                    <label class="kb-field__label">{{ __('ats.applicant_phone') }}</label>
                    <input type="tel" id="candidatePhone" class="kb-field__input" placeholder="01xxxxxxxxx" dir="ltr">
                </div>
            </div>
            <div class="kb-field">
                <label class="kb-field__label">{{ __('ats.applied_position') }} *</label>
                <select id="candidatePosition" class="kb-field__input" required>
                    <option value="">{{ __('ats.select_job_placeholder') }}</option>
                    @foreach($jobs as $job)
                    <option value="{{ $job->title }}">{{ $job->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="kb-field">
                <label class="kb-field__label">{{ __('ats.resume_label') }}</label>
                <div class="kb-file-upload" id="resumeDropZone">
                    <i class="fa-solid fa-cloud-arrow-up"></i>
                    <p>{{ __('ats.drag_file_here') }} <span>{{ __('ats.choose_file') }}</span></p>
                    <input type="file" id="candidateResume" accept=".pdf,.doc,.docx" style="display:none">
                    <p class="kb-file-upload__name" id="resumeFileName"></p>
                </div>
            </div>
            <div class="kb-modal__foot">
                <button type="submit" class="kb-btn kb-btn--primary"><i class="fa-solid fa-save"></i> {{ __('ats.save_candidate') }}</button>
                <button type="button" onclick="closeAddCandidateModal()" class="kb-btn kb-btn--ghost">{{ __('ats.cancel') }}</button>
            </div>
        </form>
    </div>
</div>

{{-- ───── Interview Scheduling Modal ───── --}}
<div id="ivModal" class="kb-modal hidden">
    <div class="kb-modal__backdrop" onclick="closeIV()"></div>
    <div class="kb-modal__panel" style="max-width: 440px;">
        <div class="kb-modal__head kb-modal__head--teal">
            <h3><i class="fa-solid fa-calendar-check"></i> {{ __('ats.schedule_interview_title') }}</h3>
            <button onclick="closeIV()" class="kb-modal__close kb-modal__close--light"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="kb-modal__body">
            <div id="ivCandidateInfo" class="kb-iv-candidate" style="display:none">
                <i class="fa-solid fa-user"></i>
                <span id="ivCandidateName"></span>
            </div>

            {{-- Calendar --}}
            <div class="kb-cal-nav">
                <button class="kb-cal-nav__btn" onclick="calNav(-1)"><i class="fa-solid fa-chevron-right"></i></button>
                <span class="kb-cal-nav__title" id="calTitle"></span>
                <button class="kb-cal-nav__btn" onclick="calNav(1)"><i class="fa-solid fa-chevron-left"></i></button>
            </div>
            <div class="kb-cal-weekdays">
                <div>{{ __('ats.sun_abbr') }}</div><div>{{ __('ats.mon_abbr') }}</div><div>{{ __('ats.tue_abbr') }}</div><div>{{ __('ats.wed_abbr') }}</div><div>{{ __('ats.thu_abbr') }}</div><div>{{ __('ats.fri_abbr') }}</div><div>{{ __('ats.sat_abbr') }}</div>
            </div>
            <div class="kb-cal-grid" id="calGrid"></div>

            {{-- Time Picker --}}
            <div class="kb-time-section">
                <div class="kb-time-label"><i class="fa-regular fa-clock"></i> {{ __('ats.choose_time') }}</div>
                <div class="kb-time-row">
                    <div class="kb-period-toggle">
                        <button class="kb-period-btn active" id="pAM" onclick="setP('AM')">{{ __('ats.am') }}</button>
                        <button class="kb-period-btn" id="pPM" onclick="setP('PM')">{{ __('ats.pm') }}</button>
                    </div>
                    <div class="kb-time-group">
                        <label>{{ __('ats.minutes') }}</label>
                        <div class="kb-time-spin">
                            <button class="kb-spin-btn" onclick="chMin(1)"><i class="fa-solid fa-chevron-up"></i></button>
                            <div class="kb-spin-val" id="minVal">00</div>
                            <button class="kb-spin-btn" onclick="chMin(-1)"><i class="fa-solid fa-chevron-down"></i></button>
                        </div>
                    </div>
                    <span class="kb-time-colon">:</span>
                    <div class="kb-time-group">
                        <label>{{ __('ats.hours') }}</label>
                        <div class="kb-time-spin">
                            <button class="kb-spin-btn" onclick="chHr(1)"><i class="fa-solid fa-chevron-up"></i></button>
                            <div class="kb-spin-val" id="hrVal">09</div>
                            <button class="kb-spin-btn" onclick="chHr(-1)"><i class="fa-solid fa-chevron-down"></i></button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="kb-iv-summary" id="ivSummary" style="display:none">
                <i class="fa-solid fa-calendar-check"></i>
                <span id="ivSummaryText"></span>
            </div>
        </div>
        <div class="kb-modal__foot-bar">
            <button class="kb-btn kb-btn--ghost" onclick="closeIV()"><i class="fa-solid fa-xmark"></i> {{ __('ats.cancel') }}</button>
            <button class="kb-btn kb-btn--primary" id="ivConfirmBtn" onclick="confirmIV()" disabled>
                <i class="fa-solid fa-check"></i> {{ __('ats.confirm_appointment') }}
            </button>
        </div>
    </div>
</div>

{{-- ───── Start Onboarding Modal ───── --}}
<div id="onboardingModal" class="kb-modal hidden">
    <div class="kb-modal__backdrop" onclick="closeOnboardingModal()"></div>
    <div class="kb-modal__panel" style="max-width: 480px;">
        <div class="kb-modal__head kb-modal__head--green">
            <h3><i class="fa-solid fa-user-plus"></i> <span id="onbModalTitle">{{ __('ats.start_onboarding') }}</span></h3>
            <button onclick="closeOnboardingModal()" class="kb-modal__close kb-modal__close--light"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="kb-modal__body">
            <div id="onbCandidateInfo" class="kb-iv-candidate" style="display:none">
                <i class="fa-solid fa-user"></i>
                <span id="onbCandidateName"></span>
            </div>

            <form id="onboardingForm">
                <input type="hidden" id="onbCandidateId" value="">

                <div class="kb-field">
                    <label class="kb-field__label">{{ __('ats.onb_template') }} <span class="text-red-500">*</span></label>
                    <select id="onbTemplateSelect" class="kb-field__input" required>
                        <option value="">{{ __('ats.onb_select_template') }}</option>
                    </select>
                </div>

                <div class="kb-field">
                    <label class="kb-field__label">{{ __('ats.onb_start_date') }}</label>
                    <input type="date" id="onbStartDate" class="kb-field__input" value="{{ date('Y-m-d') }}">
                </div>

                <div class="kb-field">
                    <label class="kb-field__label">{{ __('ats.notes') }}</label>
                    <textarea id="onbNotes" class="kb-field__input" rows="3" placeholder="{{ __('ats.onb_notes_placeholder') }}"></textarea>
                </div>
            </form>
        </div>
        <div class="kb-modal__foot-bar">
            <button class="kb-btn kb-btn--ghost" onclick="closeOnboardingModal()"><i class="fa-solid fa-xmark"></i> {{ __('ats.cancel') }}</button>
            <button class="kb-btn kb-btn--primary" id="onbConfirmBtn" onclick="confirmOnboarding()">
                <i class="fa-solid fa-check"></i> {{ __('ats.onb_confirm') }}
            </button>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* ╔══════════════════════════════════════════╗
       ║     CANDIDATES KANBAN — CLEAN DESIGN    ║
       ╚══════════════════════════════════════════╝ */

    :root {
        --kb-primary: #00838f;
        --kb-primary-dark: #006570;
        --kb-primary-light: #e0f4f5;
        --kb-text: #1e293b;
        --kb-text-secondary: #64748b;
        --kb-text-muted: #94a3b8;
        --kb-bg: #f8fafc;
        --kb-card: #ffffff;
        --kb-border: #e2e8f0;
        --kb-border-light: #f1f5f9;
        --kb-blue: #3b82f6;
        --kb-purple: #8b5cf6;
        --kb-orange: #f97316;
        --kb-teal: #14b8a6;
        --kb-green: #22c55e;
        --kb-red: #ef4444;
        --kb-radius: 14px;
        --kb-radius-sm: 10px;
        --kb-shadow: 0 1px 3px rgba(0,0,0,0.04);
        --kb-shadow-md: 0 4px 12px rgba(0,0,0,0.06);
    }

    .hidden { display: none !important; }

    .kb-wrap {
        display: flex;
        flex-direction: column;
        gap: 1rem;
        height: calc(100vh - 120px);
    }

    /* ═══ HEADER ═══ */
    .kb-header {
        background: var(--kb-card);
        border: 1px solid var(--kb-border);
        border-radius: var(--kb-radius);
        padding: 1.125rem 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: var(--kb-shadow);
        flex-shrink: 0;
    }

    .kb-header__start { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }

    .kb-header__title {
        font-size: 1.15rem;
        font-weight: 800;
        color: var(--kb-text);
        margin: 0;
    }

    .kb-ai-badge {
        font-size: 0.7rem;
        font-weight: 700;
        color: var(--kb-primary);
        background: var(--kb-primary-light);
        padding: 4px 12px;
        border-radius: 20px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .kb-header__end { display: flex; align-items: center; gap: 10px; }

    /* ═══ BUTTONS ═══ */
    .kb-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 18px;
        border: none;
        border-radius: var(--kb-radius-sm);
        font-weight: 700;
        font-size: 0.82rem;
        cursor: pointer;
        transition: all 0.15s ease;
        font-family: inherit;
        white-space: nowrap;
    }

    .kb-btn--primary { background: var(--kb-primary); color: #fff; }
    .kb-btn--primary:hover { background: var(--kb-primary-dark); }

    .kb-btn--ghost { background: var(--kb-border-light); color: var(--kb-text-secondary); }
    .kb-btn--ghost:hover { background: var(--kb-border); color: var(--kb-text); }

    /* ═══ TOOLBAR ═══ */
    .kb-toolbar {
        background: var(--kb-card);
        border: 1px solid var(--kb-border);
        border-radius: var(--kb-radius);
        padding: 0.75rem 1.25rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: var(--kb-shadow);
        flex-shrink: 0;
    }

    .kb-toolbar__filters { display: flex; align-items: center; gap: 10px; }
    .kb-toolbar__end { display: flex; align-items: center; gap: 12px; }
    .kb-toolbar__sep { width: 1px; height: 24px; background: var(--kb-border); }

    .kb-select-wrap { position: relative; }

    .kb-select {
        padding: 8px 32px 8px 14px;
        border: 1.5px solid var(--kb-border);
        border-radius: var(--kb-radius-sm);
        font-size: 0.82rem;
        font-weight: 600;
        color: var(--kb-text);
        background: var(--kb-card);
        appearance: none;
        cursor: pointer;
        font-family: inherit;
        transition: border-color 0.15s ease;
    }

    [dir="rtl"] .kb-select { padding: 8px 14px 8px 32px; }

    .kb-select:focus { border-color: var(--kb-primary); outline: none; box-shadow: 0 0 0 3px rgba(0,131,143,0.08); }

    .kb-select-wrap__icon {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        color: var(--kb-text-muted);
        font-size: 0.65rem;
        pointer-events: none;
    }
    [dir="rtl"] .kb-select-wrap__icon { left: 12px; }
    [dir="ltr"] .kb-select-wrap__icon { right: 12px; }

    .kb-clear-filter {
        font-size: 0.75rem;
        color: var(--kb-text-muted);
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 4px;
        transition: color 0.15s;
    }
    .kb-clear-filter:hover { color: var(--kb-red); }

    /* Avatars */
    .kb-avatars { display: flex; }
    .kb-avatars__img {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        border: 2px solid var(--kb-card);
        margin-inline-start: -8px;
        object-fit: cover;
    }
    .kb-avatars__img:first-child { margin-inline-start: 0; }
    .kb-avatars__add {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: var(--kb-border-light);
        border: 2px solid var(--kb-card);
        margin-inline-start: -8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--kb-text-muted);
        font-size: 0.65rem;
        cursor: pointer;
        transition: background 0.15s;
    }
    .kb-avatars__add:hover { background: var(--kb-border); }

    /* View toggle */
    .kb-view-toggle { display: flex; gap: 2px; background: var(--kb-border-light); padding: 3px; border-radius: 8px; }

    .kb-view-toggle__btn {
        width: 32px;
        height: 28px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        border: none;
        background: transparent;
        color: var(--kb-text-muted);
        cursor: pointer;
        transition: all 0.15s;
        font-size: 0.82rem;
    }
    .kb-view-toggle__btn.active { background: var(--kb-card); color: var(--kb-primary); box-shadow: var(--kb-shadow); }

    /* ═══ KANBAN BOARD ═══ */
    .kb-board {
        flex: 1;
        overflow-x: auto;
        overflow-y: hidden;
        display: flex;
        gap: 1rem;
        padding-bottom: 0.5rem;
    }

    .kb-col {
        background: var(--kb-border-light);
        border-radius: var(--kb-radius);
        padding: 14px;
        min-width: 272px;
        max-width: 300px;
        flex: 1;
        display: flex;
        flex-direction: column;
        height: 100%;
        position: relative;
    }

    .kb-col__head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
        padding-bottom: 10px;
        border-bottom: 2px solid var(--kb-border);
        position: relative;
    }

    .kb-col__head-start { display: flex; align-items: center; gap: 8px; }

    .kb-col__dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        flex-shrink: 0;
    }
    .kb-col__dot--blue   { background: var(--kb-blue); }
    .kb-col__dot--purple { background: var(--kb-purple); }
    .kb-col__dot--orange { background: var(--kb-orange); }
    .kb-col__dot--teal   { background: var(--kb-teal); }
    .kb-col__dot--green  { background: var(--kb-green); }

    .kb-col__title {
        font-size: 0.8rem;
        font-weight: 700;
        color: var(--kb-text);
        margin: 0;
        white-space: nowrap;
    }

    .kb-col__count {
        font-size: 0.7rem;
        font-weight: 700;
        color: var(--kb-text-muted);
        background: var(--kb-card);
        padding: 1px 8px;
        border-radius: 6px;
        box-shadow: var(--kb-shadow);
        font-family: 'Inter', sans-serif;
    }

    .kb-col__menu {
        width: 28px;
        height: 28px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        border: none;
        background: transparent;
        color: var(--kb-text-muted);
        cursor: pointer;
        transition: all 0.15s;
    }
    .kb-col__menu:hover { background: var(--kb-border); color: var(--kb-text); }

    .kb-col__dropdown {
        position: absolute;
        top: 100%;
        left: 0;
        background: var(--kb-card);
        border: 1px solid var(--kb-border);
        border-radius: var(--kb-radius-sm);
        box-shadow: var(--kb-shadow-md);
        z-index: 20;
        min-width: 180px;
        padding: 6px;
        animation: kbFadeIn 0.15s ease;
    }
    [dir="rtl"] .kb-col__dropdown { left: auto; right: 0; }

    .kb-col__dropdown button {
        display: flex;
        align-items: center;
        gap: 8px;
        width: 100%;
        padding: 8px 12px;
        border: none;
        background: transparent;
        border-radius: 6px;
        font-size: 0.78rem;
        font-weight: 600;
        color: var(--kb-text-secondary);
        cursor: pointer;
        font-family: inherit;
        transition: background 0.1s;
    }
    .kb-col__dropdown button:hover { background: var(--kb-border-light); color: var(--kb-text); }

    @keyframes kbFadeIn { from { opacity: 0; transform: translateY(-4px); } to { opacity: 1; transform: translateY(0); } }

    .kb-col__body {
        flex: 1;
        overflow-y: auto;
        padding-inline-end: 4px;
        transition: background 0.2s ease;
        border-radius: 8px;
    }

    .kb-col__body.kb-drag-over {
        background: rgba(0, 131, 143, 0.06);
    }

    /* ═══ CANDIDATE CARD ═══ */
    .kb-card {
        background: var(--kb-card);
        border-radius: 12px;
        padding: 14px;
        margin-bottom: 10px;
        border: 1px solid transparent;
        box-shadow: var(--kb-shadow);
        transition: all 0.2s ease;
        cursor: grab;
        position: relative;
    }

    .kb-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--kb-shadow-md);
        border-color: var(--kb-border);
    }

    .kb-card:active { cursor: grabbing; }

    .kb-card.kb-dragging { opacity: 0.4; transform: rotate(2deg); }

    .kb-card--purple { border-inline-start: 3px solid var(--kb-purple); }
    .kb-card--teal   { border-inline-start: 3px solid var(--kb-teal); }
    .kb-card--green  { background: #f0fdf4; border: 1px solid #bbf7d0; }

    /* AI Score */
    .kb-card__score {
        position: absolute;
        top: 10px;
        font-size: 0.65rem;
        font-weight: 700;
        font-family: 'Inter', sans-serif;
        padding: 2px 8px;
        border-radius: 20px;
        display: flex;
        align-items: center;
        gap: 4px;
    }
    [dir="rtl"] .kb-card__score { left: 10px; }
    [dir="ltr"] .kb-card__score { right: 10px; }

    .kb-card__score--high { background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; }
    .kb-card__score--mid  { background: #fffbeb; color: #d97706; border: 1px solid #fde68a; }
    .kb-card__score--low  { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }

    .kb-card__score i { font-size: 0.55rem; }

    /* Profile */
    .kb-card__profile { display: flex; align-items: center; gap: 10px; margin-bottom: 10px; }
    .kb-card__profile--with-score { margin-top: 6px; }

    .kb-card__avatar {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        object-fit: cover;
        border: 1px solid var(--kb-border-light);
        flex-shrink: 0;
    }

    .kb-card__info { min-width: 0; }
    .kb-card__name { font-size: 0.85rem; font-weight: 700; color: var(--kb-text); margin: 0; line-height: 1.3; }
    .kb-card__role { font-size: 0.72rem; color: var(--kb-text-muted); margin: 2px 0 0; }

    /* Skills */
    .kb-card__skills { display: flex; gap: 4px; flex-wrap: wrap; margin-bottom: 10px; }
    .kb-card__skill {
        padding: 2px 8px;
        background: var(--kb-border-light);
        color: var(--kb-text-secondary);
        font-size: 0.62rem;
        font-weight: 600;
        border-radius: 6px;
        border: 1px solid var(--kb-border);
    }

    /* AI Summary */
    .kb-card__ai-summary {
        font-size: 0.72rem;
        color: #059669;
        background: #ecfdf5;
        padding: 8px 10px;
        border-radius: 8px;
        margin-bottom: 10px;
        line-height: 1.5;
        display: flex;
        gap: 6px;
    }
    .kb-card__ai-summary i { flex-shrink: 0; margin-top: 2px; }

    /* Interview */
    .kb-card__interview {
        background: #fff7ed;
        padding: 8px 10px;
        border-radius: 8px;
        border: 1px solid #fed7aa;
        margin-bottom: 8px;
    }

    .kb-card__interview-date {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 0.72rem;
        font-weight: 700;
        color: #c2410c;
        margin-bottom: 2px;
    }

    .kb-card__interview-status { font-size: 0.62rem; color: #ea580c; margin: 0; }

    /* Offer Score */
    .kb-card__offer-score {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: var(--kb-primary-light);
        padding: 8px 10px;
        border-radius: 8px;
        border: 1px solid #b2dfdb;
        font-size: 0.75rem;
        font-weight: 700;
        color: #00695c;
        margin-bottom: 8px;
    }

    /* Hired */
    .kb-card__hired-badge {
        display: inline-block;
        font-size: 0.62rem;
        font-weight: 700;
        background: #bbf7d0;
        color: #166534;
        padding: 2px 10px;
        border-radius: 20px;
        margin-bottom: 8px;
    }

    /* Action Buttons */
    .kb-card__action-btn {
        width: 100%;
        padding: 7px;
        border-radius: 8px;
        border: none;
        font-size: 0.75rem;
        font-weight: 700;
        cursor: pointer;
        font-family: inherit;
        transition: all 0.15s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        margin-bottom: 8px;
    }

    .kb-card__action-btn--orange {
        background: #fff7ed;
        color: #c2410c;
        border: 1px solid #fed7aa;
    }
    .kb-card__action-btn--orange:hover { background: #ffedd5; }

    .kb-card__action-btn--green {
        background: var(--kb-card);
        color: #166534;
        border: 1px solid #bbf7d0;
    }
    .kb-card__action-btn--green:hover { background: #f0fdf4; }

    /* Card Footer */
    .kb-card__foot {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 8px;
        border-top: 1px solid var(--kb-border-light);
    }

    .kb-card__date { font-size: 0.68rem; color: var(--kb-text-muted); }

    .kb-card__foot-actions { display: flex; gap: 6px; align-items: center; }

    .kb-card__foot-btn {
        color: var(--kb-text-muted);
        background: transparent;
        border: none;
        cursor: pointer;
        font-size: 0.82rem;
        transition: color 0.15s;
        text-decoration: none;
        display: inline-flex;
    }
    .kb-card__foot-btn:hover { color: var(--kb-primary); }

    .kb-card__link {
        font-size: 0.72rem;
        font-weight: 700;
        background: transparent;
        border: none;
        cursor: pointer;
        font-family: inherit;
        text-decoration: none;
        transition: opacity 0.15s;
    }
    .kb-card__link:hover { opacity: 0.7; }
    .kb-card__link--purple { color: var(--kb-purple); }

    /* Empty */
    .kb-col__empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 2.5rem 1rem;
        color: var(--kb-text-muted);
        font-size: 0.82rem;
        text-align: center;
    }
    .kb-col__empty i { font-size: 1.5rem; margin-bottom: 8px; }
    .kb-col__empty p { margin: 0; }

    .kb-col__drop-zone {
        border: 2px dashed var(--kb-border);
        border-radius: 12px;
        padding: 2.5rem 1rem;
        width: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
        color: var(--kb-text-muted);
        font-size: 0.78rem;
        font-weight: 600;
    }
    .kb-col__drop-zone i { font-size: 1.2rem; }

    /* ═══ LIST VIEW ═══ */
    .kb-list {
        flex: 1;
        background: var(--kb-card);
        border: 1px solid var(--kb-border);
        border-radius: var(--kb-radius);
        box-shadow: var(--kb-shadow);
        overflow: hidden;
    }

    .kb-list__scroll { overflow-x: auto; }

    .kb-list__table { width: 100%; border-collapse: collapse; text-align: right; }

    .kb-list__table thead { background: var(--kb-bg); border-bottom: 1px solid var(--kb-border); }

    .kb-list__table thead th {
        padding: 10px 16px;
        font-size: 0.7rem;
        font-weight: 700;
        color: var(--kb-text-secondary);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        text-align: center;
        white-space: nowrap;
    }

    .kb-list__table tbody tr {
        border-bottom: 1px solid var(--kb-border-light);
        transition: background 0.15s;
    }
    .kb-list__table tbody tr:hover { background: #f0fdf9; }
    .kb-list__table tbody td { padding: 10px 16px; vertical-align: middle; text-align: center; }

    .kb-list__applicant { display: flex; align-items: center; justify-content: flex-end; gap: 10px; }
    .kb-list__avatar { width: 34px; height: 34px; border-radius: 50%; object-fit: cover; border: 1px solid var(--kb-border-light); }
    .kb-list__name { display: block; font-size: 0.85rem; font-weight: 700; color: var(--kb-text); }
    .kb-list__email { display: block; font-size: 0.72rem; color: var(--kb-text-muted); }
    .kb-list__position { font-size: 0.82rem; font-weight: 600; color: var(--kb-text); }
    .kb-list__date { font-size: 0.8rem; color: var(--kb-text-secondary); }
    .kb-list__no-score { color: var(--kb-text-muted); }

    .kb-list__score {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 700;
    }
    .kb-list__score--high { background: #ecfdf5; color: #059669; }
    .kb-list__score--mid  { background: #fffbeb; color: #d97706; }
    .kb-list__score--low  { background: #fef2f2; color: #dc2626; }

    .kb-list__actions { display: flex; align-items: center; justify-content: center; gap: 4px; }

    .kb-icon-btn {
        width: 30px;
        height: 30px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        font-size: 0.8rem;
        background: transparent;
        text-decoration: none;
        transition: all 0.15s;
    }
    .kb-icon-btn--view { color: var(--kb-primary); }
    .kb-icon-btn--view:hover { background: var(--kb-primary-light); }
    .kb-icon-btn--info { color: var(--kb-blue); }
    .kb-icon-btn--info:hover { background: #dbeafe; }

    /* ═══ BADGES ═══ */
    .kb-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.68rem;
        font-weight: 700;
        white-space: nowrap;
    }
    .kb-badge--new        { background: #dbeafe; color: #1e40af; }
    .kb-badge--reviewing  { background: #ede9fe; color: #5b21b6; }
    .kb-badge--interview  { background: #ffedd5; color: #9a3412; }
    .kb-badge--shortlisted { background: var(--kb-primary-light); color: #00695c; }
    .kb-badge--hired      { background: #dcfce7; color: #166534; }

    /* ═══ MODAL ═══ */
    .kb-modal {
        position: fixed;
        inset: 0;
        z-index: 1000;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .kb-modal.hidden { display: none; }

    .kb-modal__backdrop {
        position: absolute;
        inset: 0;
        background: rgba(15, 23, 42, 0.45);
        backdrop-filter: blur(4px);
    }

    .kb-modal__panel {
        position: relative;
        background: var(--kb-card);
        border-radius: 16px;
        max-width: 480px;
        width: 100%;
        margin: 1rem;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12);
        animation: kbSlideIn 0.25s ease-out;
        overflow: hidden;
    }

    @keyframes kbSlideIn {
        from { opacity: 0; transform: translateY(12px) scale(0.98); }
        to   { opacity: 1; transform: translateY(0) scale(1); }
    }

    .kb-modal__head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid var(--kb-border);
    }

    .kb-modal__head h3 {
        font-size: 1rem;
        font-weight: 800;
        color: var(--kb-text);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .kb-modal__head--teal {
        background: var(--kb-primary);
        border-bottom: none;
    }
    .kb-modal__head--teal h3 { color: #fff; }

    .kb-modal__head--green {
        background: #059669;
        border-bottom: none;
    }
    .kb-modal__head--green h3 { color: #fff; }

    .kb-modal__close {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        border: none;
        background: var(--kb-border-light);
        color: var(--kb-text-secondary);
        cursor: pointer;
        transition: all 0.15s;
    }
    .kb-modal__close:hover { background: #fee2e2; color: var(--kb-red); }

    .kb-modal__close--light { background: rgba(255,255,255,0.15); color: #fff; }
    .kb-modal__close--light:hover { background: rgba(255,255,255,0.3); }

    .kb-modal__body { padding: 1.5rem; }

    .kb-modal__foot { display: flex; gap: 10px; padding-top: 0.75rem; }
    .kb-modal__foot .kb-btn { flex: 1; justify-content: center; }

    .kb-modal__foot-bar {
        padding: 14px 1.5rem;
        display: flex;
        gap: 10px;
        border-top: 1px solid var(--kb-border);
    }
    .kb-modal__foot-bar .kb-btn { flex: 1; justify-content: center; }

    /* ═══ FORM FIELDS ═══ */
    .kb-field { margin-bottom: 1rem; }
    .kb-field-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }

    .kb-field__label {
        display: block;
        font-size: 0.78rem;
        font-weight: 700;
        color: var(--kb-text);
        margin-bottom: 6px;
    }

    .kb-field__input {
        width: 100%;
        border: 1.5px solid var(--kb-border);
        border-radius: var(--kb-radius-sm);
        padding: 10px 14px;
        font-size: 0.85rem;
        color: var(--kb-text);
        background: var(--kb-card);
        font-family: inherit;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .kb-field__input:focus { border-color: var(--kb-primary); box-shadow: 0 0 0 3px rgba(0,131,143,0.08); outline: none; }

    /* File Upload */
    .kb-file-upload {
        border: 2px dashed var(--kb-border);
        border-radius: var(--kb-radius-sm);
        padding: 1.5rem;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        color: var(--kb-text-muted);
    }
    .kb-file-upload:hover { border-color: var(--kb-primary); background: var(--kb-primary-light); }
    .kb-file-upload i { font-size: 1.5rem; margin-bottom: 6px; display: block; }
    .kb-file-upload p { margin: 0; font-size: 0.82rem; }
    .kb-file-upload span { color: var(--kb-primary); font-weight: 700; }
    .kb-file-upload__name { font-size: 0.75rem; font-weight: 700; color: var(--kb-primary); margin-top: 6px; }

    /* ═══ INTERVIEW MODAL INTERNALS ═══ */
    .kb-iv-candidate {
        margin-bottom: 14px;
        padding: 8px 12px;
        background: var(--kb-bg);
        border-radius: 8px;
        border: 1px solid var(--kb-border);
        font-size: 0.8rem;
        font-weight: 700;
        color: var(--kb-text-secondary);
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .kb-iv-candidate i { color: var(--kb-primary); }

    .kb-cal-nav { display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; }

    .kb-cal-nav__btn {
        width: 30px;
        height: 30px;
        border-radius: 8px;
        border: 1px solid var(--kb-border);
        background: var(--kb-card);
        color: var(--kb-text-secondary);
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.15s;
        font-size: 0.7rem;
    }
    .kb-cal-nav__btn:hover { border-color: var(--kb-primary); color: var(--kb-primary); }

    .kb-cal-nav__title { font-weight: 800; color: var(--kb-text); font-size: 0.9rem; }

    .kb-cal-weekdays {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 2px;
        margin-bottom: 4px;
    }
    .kb-cal-weekdays div { text-align: center; font-size: 0.62rem; font-weight: 700; color: var(--kb-text-muted); padding: 4px 0; }

    .kb-cal-grid { display: grid; grid-template-columns: repeat(7, 1fr); gap: 3px; }

    .kb-cal-cell {
        aspect-ratio: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        font-size: 0.78rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s;
        font-family: 'Inter', sans-serif;
        color: var(--kb-text-secondary);
        border: 2px solid transparent;
    }

    .kb-cal-cell:hover:not(.kb-cal-empty):not(.kb-cal-past) { background: var(--kb-primary-light); color: var(--kb-primary); }
    .kb-cal-cell.kb-cal-today { background: var(--kb-primary-light); color: var(--kb-primary); font-weight: 800; }
    .kb-cal-cell.kb-cal-selected { background: var(--kb-primary) !important; color: #fff !important; font-weight: 800; }
    .kb-cal-cell.kb-cal-past { color: #cbd5e1; cursor: not-allowed; }
    .kb-cal-cell.kb-cal-empty { cursor: default; }

    /* Time */
    .kb-time-section { margin-top: 18px; padding-top: 18px; border-top: 1px solid var(--kb-border-light); }
    .kb-time-label { font-size: 0.78rem; font-weight: 700; color: var(--kb-text-secondary); margin-bottom: 10px; display: flex; align-items: center; gap: 6px; }
    .kb-time-label i { color: var(--kb-primary); }
    .kb-time-row { display: flex; align-items: center; gap: 10px; justify-content: center; }

    .kb-time-group { display: flex; flex-direction: column; align-items: center; gap: 3px; }
    .kb-time-group label { font-size: 0.58rem; font-weight: 700; color: var(--kb-text-muted); text-transform: uppercase; }

    .kb-time-spin { display: flex; flex-direction: column; align-items: center; }

    .kb-spin-btn {
        width: 34px;
        height: 20px;
        border: none;
        background: var(--kb-border-light);
        color: var(--kb-text-secondary);
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.15s;
        font-size: 0.6rem;
    }
    .kb-spin-btn:first-child { border-radius: 6px 6px 0 0; }
    .kb-spin-btn:last-child { border-radius: 0 0 6px 6px; }
    .kb-spin-btn:hover { background: var(--kb-primary); color: #fff; }

    .kb-spin-val {
        width: 34px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'Inter', sans-serif;
        font-size: 1.2rem;
        font-weight: 800;
        color: var(--kb-text);
        background: var(--kb-bg);
        border: 2px solid var(--kb-border);
    }

    .kb-time-colon { font-size: 1.3rem; font-weight: 800; color: var(--kb-text-muted); margin-top: 20px; }

    .kb-period-toggle { display: flex; flex-direction: column; gap: 3px; margin-inline-end: 6px; margin-top: 20px; }

    .kb-period-btn {
        padding: 5px 10px;
        border-radius: 6px;
        border: 2px solid var(--kb-border);
        background: var(--kb-card);
        color: var(--kb-text-secondary);
        font-size: 0.68rem;
        font-weight: 800;
        cursor: pointer;
        transition: all 0.15s;
    }

    .kb-period-btn.active { background: var(--kb-primary); color: #fff; border-color: var(--kb-primary); }

    .kb-iv-summary {
        margin-top: 14px;
        padding: 10px 14px;
        background: var(--kb-primary-light);
        border-radius: 10px;
        border: 1px solid #b2dfdb;
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.82rem;
        font-weight: 700;
        color: #00695c;
    }

    /* ═══ SCROLLBAR ═══ */
    .kb-col__body::-webkit-scrollbar { width: 4px; }
    .kb-col__body::-webkit-scrollbar-track { background: transparent; }
    .kb-col__body::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 2px; }

    /* ═══ RESPONSIVE ═══ */
    @media (max-width: 768px) {
        .kb-header { flex-direction: column; align-items: stretch; gap: 10px; }
        .kb-header__end { justify-content: flex-start; }
        .kb-toolbar { flex-direction: column; align-items: stretch; gap: 10px; }
        .kb-field-row { grid-template-columns: 1fr; }
    }
</style>
@endpush

@push('scripts')
<script>
    const atsBaseUrl = @json($isAdmin ? '/dashboard/admin/ats' : '/dashboard/hr/ats');
    const onbTemplatesUrl = @json($isAdmin ? '/dashboard/admin/onboarding/templates-list' : '/dashboard/hr/onboarding/templates-list');
    const i18n = {
        'status_updated': '{{ __("ats.status_updated") }}',
        'status_update_error': '{{ __("ats.status_update_error") }}',
        'sorted_success': '{{ __("ats.sorted_success") }}',
        'saving': '{{ __("ats.saving") }}',
        'candidate_added_success': '{{ __("ats.candidate_added_success") }}',
        'error_occurred': '{{ __("ats.error_occurred") }}',
        'add_candidate_error': '{{ __("ats.add_candidate_error") }}',
        'interview_scheduled_success': '{{ __("ats.interview_scheduled_success") }}',
        'schedule_interview_error': '{{ __("ats.schedule_interview_error") }}',
        'confirm_appointment': '{{ __("ats.confirm_appointment") }}',
        'save_candidate': '{{ __("ats.save_candidate") }}',
        'onb_loading': '{{ __("ats.onb_loading") }}',
        'onb_select_template': '{{ __("ats.onb_select_template") }}',
        'onb_no_templates': '{{ __("ats.onb_no_templates") }}',
        'onb_load_error': '{{ __("ats.onb_load_error") }}',
        'onb_started_success': '{{ __("ats.onb_started_success") }}',
        'onb_start_error': '{{ __("ats.onb_start_error") }}',
        'onb_select_template_required': '{{ __("ats.onb_select_template_required") }}',
        'onb_item': '{{ __("ats.onb_item") }}',
        'onb_items': '{{ __("ats.onb_items") }}',
        'onb_confirm': '{{ __("ats.onb_confirm") }}',
        'am_text': '{{ __("ats.am_text") }}',
        'pm_text': '{{ __("ats.pm_text") }}',
        'at_time': '{{ __("ats.at_time") }}',
    };
    /* ═══ DRAG & DROP ═══ */
    let draggedElement = null;
    let draggedCandidateId = null;

    function handleDragStart(e) {
        draggedElement = e.target.closest('.kb-card');
        draggedCandidateId = draggedElement.dataset.candidateId;
        draggedElement.classList.add('kb-dragging');
        e.dataTransfer.effectAllowed = 'move';
        e.dataTransfer.setData('text/plain', draggedCandidateId);
    }

    function handleDragEnd(e) {
        const el = e.target.closest('.kb-card');
        if (el) el.classList.remove('kb-dragging');
        document.querySelectorAll('.kb-col__body').forEach(b => b.classList.remove('kb-drag-over'));
    }

    function handleDragOver(e) {
        e.preventDefault();
        e.dataTransfer.dropEffect = 'move';
        e.currentTarget.classList.add('kb-drag-over');
    }

    function handleDragLeave(e) {
        e.currentTarget.classList.remove('kb-drag-over');
    }

    async function handleDrop(e, newStatus) {
        e.stopPropagation();
        e.preventDefault();
        e.currentTarget.classList.remove('kb-drag-over');
        if (!draggedCandidateId) return;

        // Optimistic UI: move card to new column
        const card = draggedElement;
        const targetBody = e.currentTarget;
        const emptyState = targetBody.querySelector('.kb-col__empty');
        if (emptyState) emptyState.remove();
        targetBody.appendChild(card);
        card.classList.remove('kb-dragging');

        // Update count badges
        updateColCounts();

        try {
            const res = await fetch(`${atsBaseUrl}/${draggedCandidateId}/status`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ status: newStatus })
            });
            const data = await res.json();
            if (data.success) {
                showToast(i18n.status_updated, 'success');
                setTimeout(() => location.reload(), 800);
            } else {
                showToast(i18n.status_update_error, 'error');
                location.reload();
            }
        } catch (err) {
            console.error(err);
            showToast(i18n.status_update_error, 'error');
            location.reload();
        }
    }

    function updateColCounts() {
        document.querySelectorAll('.kb-col').forEach(col => {
            const count = col.querySelectorAll('.kb-card').length;
            col.querySelector('.kb-col__count').textContent = count;
        });
    }

    /* ═══ VIEW TOGGLE ═══ */
    function setView(view) {
        const board = document.getElementById('kanbanBoard');
        const list = document.getElementById('kanbanList');
        const btnBoard = document.getElementById('viewBoard');
        const btnList = document.getElementById('viewList');

        if (view === 'list') {
            board.classList.add('hidden');
            list.classList.remove('hidden');
            btnBoard.classList.remove('active');
            btnList.classList.add('active');
        } else {
            board.classList.remove('hidden');
            list.classList.add('hidden');
            btnBoard.classList.add('active');
            btnList.classList.remove('active');
        }
    }

    /* ═══ COLUMN MENU ═══ */
    function toggleColMenu(btn) {
        const dropdown = btn.nextElementSibling;
        // Close others first
        document.querySelectorAll('.kb-col__dropdown').forEach(d => {
            if (d !== dropdown) d.classList.add('hidden');
        });
        dropdown.classList.toggle('hidden');
    }

    // Close dropdowns on click outside
    document.addEventListener('click', (e) => {
        if (!e.target.closest('.kb-col__menu') && !e.target.closest('.kb-col__dropdown')) {
            document.querySelectorAll('.kb-col__dropdown').forEach(d => d.classList.add('hidden'));
        }
    });

    function collapseCol(btn) {
        const col = btn.closest('.kb-col');
        const body = col.querySelector('.kb-col__body');
        body.style.display = body.style.display === 'none' ? '' : 'none';
        btn.closest('.kb-col__dropdown').classList.add('hidden');
    }

    function sortCol(btn, type) {
        const col = btn.closest('.kb-col');
        const body = col.querySelector('.kb-col__body');
        const cards = Array.from(body.querySelectorAll('.kb-card'));

        cards.sort((a, b) => {
            if (type === 'score') {
                return (parseInt(b.dataset.score) || 0) - (parseInt(a.dataset.score) || 0);
            } else {
                return new Date(b.dataset.date) - new Date(a.dataset.date);
            }
        });

        cards.forEach(card => body.appendChild(card));
        btn.closest('.kb-col__dropdown').classList.add('hidden');
        showToast(i18n.sorted_success, 'success');
    }

    /* ═══ ADD CANDIDATE MODAL ═══ */
    function openAddCandidateModal() {
        document.getElementById('addCandidateModal').classList.remove('hidden');
    }

    function closeAddCandidateModal() {
        document.getElementById('addCandidateModal').classList.add('hidden');
    }

    // File upload zone
    const dropZone = document.getElementById('resumeDropZone');
    const fileInput = document.getElementById('candidateResume');
    const fileName = document.getElementById('resumeFileName');

    dropZone.addEventListener('click', () => fileInput.click());
    dropZone.addEventListener('dragover', (e) => { e.preventDefault(); dropZone.style.borderColor = 'var(--kb-primary)'; });
    dropZone.addEventListener('dragleave', () => { dropZone.style.borderColor = ''; });
    dropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.style.borderColor = '';
        if (e.dataTransfer.files.length) {
            fileInput.files = e.dataTransfer.files;
            fileName.textContent = e.dataTransfer.files[0].name;
        }
    });
    fileInput.addEventListener('change', () => {
        if (fileInput.files.length) fileName.textContent = fileInput.files[0].name;
    });

    document.getElementById('addCandidateForm').addEventListener('submit', async function(e) {
        e.preventDefault();

        const formData = new FormData();
        formData.append('name', document.getElementById('candidateName').value);
        formData.append('email', document.getElementById('candidateEmail').value);
        formData.append('phone', document.getElementById('candidatePhone').value);
        formData.append('position', document.getElementById('candidatePosition').value);
        if (fileInput.files.length) formData.append('resume', fileInput.files[0]);

        const submitBtn = this.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> ' + i18n.saving;

        try {
            const res = await fetch(`${atsBaseUrl}/store`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                body: formData
            });
            const data = await res.json();
            if (data.success) {
                closeAddCandidateModal();
                showToast(i18n.candidate_added_success, 'success');
                setTimeout(() => location.reload(), 1000);
            } else {
                showToast(data.message || i18n.error_occurred, 'error');
            }
        } catch (err) {
            console.error(err);
            showToast(i18n.add_candidate_error, 'error');
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fa-solid fa-save"></i> ' + i18n.save_candidate;
        }
    });

    /* ═══ TOAST ═══ */
    function showToast(message, type = 'info') {
        const colors = {
            success: 'var(--kb-green)',
            error: 'var(--kb-red)',
            warning: '#f59e0b',
            info: 'var(--kb-blue)'
        };
        const icons = {
            success: 'fa-check-circle',
            error: 'fa-times-circle',
            warning: 'fa-exclamation-triangle',
            info: 'fa-info-circle'
        };

        const toast = document.createElement('div');
        toast.style.cssText = `
            position: fixed; top: 20px; left: 50%; transform: translateX(-50%);
            background: ${colors[type]}; color: #fff; padding: 12px 20px;
            border-radius: 12px; box-shadow: 0 8px 24px rgba(0,0,0,0.15);
            z-index: 10000; display: flex; align-items: center; gap: 8px;
            min-width: 260px; font-family: 'Almarai', sans-serif; direction: rtl;
            font-size: 0.85rem; font-weight: 700;
            animation: kbToastIn 0.3s ease-out;
        `;
        toast.innerHTML = `<i class="fa-solid ${icons[type]}"></i><span style="flex:1">${message}</span>
            <button onclick="this.parentElement.remove()" style="background:none;border:none;color:#fff;cursor:pointer;opacity:0.8"><i class="fa-solid fa-times"></i></button>`;
        document.body.appendChild(toast);
        setTimeout(() => { toast.style.opacity = '0'; toast.style.transition = 'opacity 0.3s'; setTimeout(() => toast.remove(), 300); }, 3000);
    }

    if (!document.getElementById('kb-toast-anim')) {
        const s = document.createElement('style');
        s.id = 'kb-toast-anim';
        s.textContent = `@keyframes kbToastIn { from { opacity: 0; transform: translate(-50%,-12px); } to { opacity: 1; transform: translate(-50%,0); } }`;
        document.head.appendChild(s);
    }

    /* ═══ INTERVIEW CALENDAR ═══ */
    let ivId = null, calDate = new Date(), selDate = null, selHr = 9, selMin = 0, selPer = 'AM';
    const arMonths = ['يناير','فبراير','مارس','أبريل','مايو','يونيو','يوليو','أغسطس','سبتمبر','أكتوبر','نوفمبر','ديسمبر'];
    const arDays = ['الأحد','الإثنين','الثلاثاء','الأربعاء','الخميس','الجمعة','السبت'];

    function scheduleInterview(candidateId, candidateName) {
        ivId = candidateId;
        calDate = new Date();
        selDate = null;
        selHr = 9; selMin = 0; selPer = 'AM';
        if (candidateName) {
            document.getElementById('ivCandidateInfo').style.display = 'flex';
            document.getElementById('ivCandidateName').textContent = candidateName;
        } else {
            document.getElementById('ivCandidateInfo').style.display = 'none';
        }
        updTime(); renderCal(); updSummary();
        document.getElementById('ivModal').classList.remove('hidden');
    }

    function closeIV() {
        document.getElementById('ivModal').classList.add('hidden');
        ivId = null;
    }

    function renderCal() {
        const y = calDate.getFullYear(), m = calDate.getMonth();
        const today = new Date(); today.setHours(0,0,0,0);
        document.getElementById('calTitle').textContent = `${arMonths[m]} ${y}`;
        const first = new Date(y,m,1).getDay(), days = new Date(y,m+1,0).getDate();
        let h = '';
        for (let i = 0; i < first; i++) h += '<div class="kb-cal-cell kb-cal-empty"></div>';
        for (let d = 1; d <= days; d++) {
            const dt = new Date(y,m,d);
            const past = dt < today, isToday = dt.getTime() === today.getTime();
            const isSel = selDate && dt.getTime() === selDate.getTime();
            let c = 'kb-cal-cell';
            if (past) c += ' kb-cal-past';
            if (isToday) c += ' kb-cal-today';
            if (isSel) c += ' kb-cal-selected';
            h += past ? `<div class="${c}">${d}</div>` : `<div class="${c}" onclick="pickDay(${y},${m},${d})">${d}</div>`;
        }
        document.getElementById('calGrid').innerHTML = h;
    }

    function pickDay(y,m,d) { selDate = new Date(y,m,d); renderCal(); updSummary(); }
    function calNav(delta) { calDate.setMonth(calDate.getMonth() + delta); renderCal(); }

    function chHr(d) { selHr += d; if(selHr>12) selHr=1; if(selHr<1) selHr=12; updTime(); updSummary(); }
    function chMin(d) { selMin += d*15; if(selMin>=60) selMin=0; if(selMin<0) selMin=45; updTime(); updSummary(); }

    function setP(p) {
        selPer = p;
        document.getElementById('pAM').classList.toggle('active', p==='AM');
        document.getElementById('pPM').classList.toggle('active', p==='PM');
        updSummary();
    }

    function updTime() {
        document.getElementById('hrVal').textContent = String(selHr).padStart(2,'0');
        document.getElementById('minVal').textContent = String(selMin).padStart(2,'0');
        document.getElementById('pAM').classList.toggle('active', selPer==='AM');
        document.getElementById('pPM').classList.toggle('active', selPer==='PM');
    }

    function updSummary() {
        const s = document.getElementById('ivSummary'), btn = document.getElementById('ivConfirmBtn');
        if (!selDate) { s.style.display = 'none'; btn.disabled = true; return; }
        const dn = arDays[selDate.getDay()], d = selDate.getDate(), mo = arMonths[selDate.getMonth()], y = selDate.getFullYear();
        const per = selPer === 'AM' ? i18n.am_text : i18n.pm_text;
        const t = `${String(selHr).padStart(2,'0')}:${String(selMin).padStart(2,'0')}`;
        document.getElementById('ivSummaryText').textContent = `${dn} ${d} ${mo} ${y} - ${i18n.at_time} ${t} ${per}`;
        s.style.display = 'flex'; btn.disabled = false;
    }

    async function confirmIV() {
        if (!selDate || !ivId) return;
        let h24 = selHr;
        if (selPer==='PM' && selHr!==12) h24 += 12;
        if (selPer==='AM' && selHr===12) h24 = 0;
        const dt = `${selDate.getFullYear()}-${String(selDate.getMonth()+1).padStart(2,'0')}-${String(selDate.getDate()).padStart(2,'0')} ${String(h24).padStart(2,'0')}:${String(selMin).padStart(2,'0')}`;
        const btn = document.getElementById('ivConfirmBtn');
        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> ' + i18n.saving;
        try {
            const res = await fetch(`${atsBaseUrl}/${ivId}/schedule-interview`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                body: JSON.stringify({ interview_datetime: dt })
            });
            const data = await res.json();
            if (data.success) {
                closeIV();
                showToast(i18n.interview_scheduled_success, 'success');
                setTimeout(() => location.reload(), 1000);
            } else {
                showToast(data.message || i18n.error_occurred, 'error');
                btn.disabled = false;
                btn.innerHTML = '<i class="fa-solid fa-check"></i> ' + i18n.confirm_appointment;
            }
        } catch (err) {
            console.error(err);
            showToast(i18n.schedule_interview_error, 'error');
            btn.disabled = false;
            btn.innerHTML = '<i class="fa-solid fa-check"></i> ' + i18n.confirm_appointment;
        }
    }

    /* ═══ START ONBOARDING ═══ */
    async function startOnboarding(candidateId, candidateName) {
        document.getElementById('onbCandidateId').value = candidateId;
        document.getElementById('onbCandidateName').textContent = candidateName;
        document.getElementById('onbCandidateInfo').style.display = 'flex';
        document.getElementById('onbNotes').value = '';

        // Load templates
        const select = document.getElementById('onbTemplateSelect');
        select.innerHTML = '<option value="">' + i18n.onb_loading + '</option>';
        select.disabled = true;

        try {
            const res = await fetch(onbTemplatesUrl, {
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
            });
            const data = await res.json();
            select.innerHTML = '<option value="">' + i18n.onb_select_template + '</option>';
            if (data.templates && data.templates.length > 0) {
                data.templates.forEach(t => {
                    const opt = document.createElement('option');
                    opt.value = t.id;
                    opt.textContent = t.title + (t.items_count ? ' (' + t.items_count + ' ' + (t.items_count === 1 ? i18n.onb_item : i18n.onb_items) + ')' : '');
                    select.appendChild(opt);
                });
            } else {
                select.innerHTML = '<option value="">' + i18n.onb_no_templates + '</option>';
            }
        } catch (err) {
            console.error(err);
            select.innerHTML = '<option value="">' + i18n.onb_load_error + '</option>';
        } finally {
            select.disabled = false;
        }

        document.getElementById('onbStartDate').value = new Date().toISOString().split('T')[0];
        document.getElementById('onboardingModal').classList.remove('hidden');
    }

    function closeOnboardingModal() {
        document.getElementById('onboardingModal').classList.add('hidden');
    }

    async function confirmOnboarding() {
        const candidateId = document.getElementById('onbCandidateId').value;
        const templateId = document.getElementById('onbTemplateSelect').value;
        const startDate = document.getElementById('onbStartDate').value;
        const notes = document.getElementById('onbNotes').value;

        if (!templateId) {
            showToast(i18n.onb_select_template_required, 'warning');
            return;
        }

        const btn = document.getElementById('onbConfirmBtn');
        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> ' + i18n.saving;

        try {
            const res = await fetch(`${atsBaseUrl}/${candidateId}/start-onboarding`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    template_id: templateId,
                    start_date: startDate,
                    notes: notes
                })
            });
            const data = await res.json();
            if (data.success) {
                closeOnboardingModal();
                showToast(data.message || i18n.onb_started_success, 'success');
                setTimeout(() => location.reload(), 1000);
            } else {
                showToast(data.message || i18n.error_occurred, 'error');
            }
        } catch (err) {
            console.error(err);
            showToast(i18n.onb_start_error, 'error');
        } finally {
            btn.disabled = false;
            btn.innerHTML = '<i class="fa-solid fa-check"></i> ' + i18n.onb_confirm;
        }
    }

    function viewCandidate(id) { window.location.href = `${atsBaseUrl}/${id}`; }
    function viewAnalysis(id) { window.location.href = `${atsBaseUrl}/${id}`; }
</script>
@endpush
