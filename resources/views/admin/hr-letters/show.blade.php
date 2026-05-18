@extends('layouts.dashboard')

@section('page_title', __("hr_letters.{$letter->letter_type}"))

@push('styles')
<style>
    .d-page { width: 100%; }
    .d-card { background: #fff; border-radius: 14px; border: 1px solid #eceaf8; }
    .d-card .card-header { padding: 16px 20px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #f1f5f9; gap: 12px; flex-wrap: wrap; }
    .d-card .card-header h3 { margin: 0; display: flex; align-items: center; gap: 8px; font-size: 0.95rem; font-weight: 800; color: #1e293b; }
    .d-card .card-body { padding: 20px 24px; }
    .d-label { display: block; font-size: 0.8rem; font-weight: 700; color: #334155; margin-bottom: 6px; }
    .d-value { font-size: 0.95rem; color: #0f172a; margin-bottom: 16px; }
    .d-btn { display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; border-radius: 10px; font-weight: 700; font-size: 0.8rem; text-decoration: none; transition: all 0.2s; border: none; cursor: pointer; }
    .d-btn:hover { transform: translateY(-1px); }
    .d-btn-primary { background: #0b7d88; color: #fff; }
    .d-btn-primary:hover { background: #065f66; box-shadow: 0 4px 12px rgba(11,125,136,0.3); }
    .d-btn-success { background: #10b981; color: #fff; }
    .d-btn-success:hover { background: #059669; box-shadow: 0 4px 12px rgba(16,185,129,0.3); }
    .d-btn-outline { background: transparent; color: #64748b; border: 1px solid #e2e8f0; }
    .d-btn-outline:hover { background: #f8fafc; border-color: #cbd5e1; }
    .d-btn-danger { background: #ef4444; color: #fff; }
    .d-btn-danger:hover { background: #dc2626; box-shadow: 0 4px 12px rgba(239,68,68,0.3); }
    .d-badge { padding: 3px 10px; border-radius: 999px; font-size: 11px; font-weight: 700; display: inline-block; }
    .d-letter-content { font-family: {{ app()->getLocale() === 'ar' ? '"Traditional Arabic",Arial' : 'monospace' }}; line-height: 2; font-size: 1rem; white-space: pre-wrap; padding: 24px; background: #fafafa; border-radius: 12px; border: 1px solid #f1f5f9; direction: {{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}; text-align: {{ app()->getLocale() === 'ar' ? 'right' : 'left' }}; }
    .d-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    @media (max-width: 640px) { .d-grid { grid-template-columns: 1fr; } }
    .d-action-group { display: flex; flex-wrap: wrap; gap: 8px; }
    .modal-overlay { display: none; position: fixed; inset: 0; z-index: 50; align-items: center; justify-content: center; padding: 1rem; background: rgba(15,23,42,0.5); backdrop-filter: blur(4px); }
    .modal-overlay.active { display: flex; }
    .modal-content { background: #fff; border-radius: 18px; box-shadow: 0 20px 60px rgba(15,23,42,0.16); width: 100%; max-width: 400px; }
    .modal-body { padding: 24px; text-align: center; }
    .modal-footer { padding: 16px 24px; border-top: 1px solid #f1f5f9; display: flex; justify-content: center; gap: 8px; }
</style>
@endpush

@section('content')
<div class="d-page px-2 sm:px-3 py-2 space-y-4">

    @if(session('success'))
    <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl px-4 py-3 text-sm font-medium">
        <i class="fa-solid fa-circle-check text-emerald-500"></i> {{ session('success') }}
    </div>
    @endif

    <div class="d-card">
        <div class="card-header">
            <h3><span class="w-1 h-4 rounded-full bg-gradient-to-b from-teal-500 to-emerald-500 inline-block"></span>
                {{ __("hr_letters.{$letter->letter_type}") }}
            </h3>
            <div class="d-action-group">
                @if($letter->status === 'draft')
                <a href="{{ route('admin.hr-letters.edit', $letter) }}" class="d-btn d-btn-primary">
                    <i class="fa-regular fa-pen-to-square"></i> {{ __('hr_letters.edit_letter') }}
                </a>
                <button onclick="showConfirm('{{ __('hr_letters.issue_confirm') }}', () => document.getElementById('issue-form').submit(), { type: 'success', confirmText: '{{ __('hr_letters.issue') }}' })" class="d-btn d-btn-success">
                    <i class="fa-solid fa-check"></i> {{ __('hr_letters.issue') }}
                </button>
                <form id="issue-form" method="POST" action="{{ route('admin.hr-letters.issue', $letter) }}" class="hidden">@csrf</form>
                @endif
                <a href="{{ route('admin.hr-letters.download-pdf', $letter) }}" class="d-btn d-btn-outline">
                    <i class="fa-solid fa-download"></i> {{ __('hr_letters.download_pdf') }}
                </a>
                <a href="{{ route('admin.hr-letters.preview-pdf', $letter) }}" class="d-btn d-btn-outline" target="_blank">
                    <i class="fa-regular fa-file-pdf"></i> {{ __('hr_letters.preview_pdf') }}
                </a>
                @if($letter->status === 'draft')
                <button onclick="showConfirm('{{ __('hr_letters.confirm_delete') }}', () => document.getElementById('delete-form').submit(), { type: 'danger' })" class="d-btn d-btn-danger">
                    <i class="fa-regular fa-trash-can"></i> {{ __('hr_letters.delete') }}
                </button>
                <form id="delete-form" method="POST" action="{{ route('admin.hr-letters.destroy', $letter) }}" class="hidden">@csrf @method('DELETE')</form>
                @endif
            </div>
        </div>
        <div class="card-body">
            <div class="d-grid">
                <div>
                    <span class="d-label">{{ __('hr_letters.employee') }}</span>
                    <p class="d-value">{{ $letter->employee->name }} <span class="text-muted" style="font-size:0.8rem;">({{ $letter->employee->employee_id ?? $letter->employee->email }})</span></p>
                </div>
                <div>
                    <span class="d-label">{{ __('hr_letters.status') }}</span>
                    <p class="d-value">
                        @if($letter->status === 'draft')
                            <span class="d-badge bg-amber-100 text-amber-700">{{ __('hr_letters.draft') }}</span>
                        @else
                            <span class="d-badge bg-emerald-100 text-emerald-700">{{ __('hr_letters.issued') }}</span>
                        @endif
                    </p>
                </div>
                <div>
                    <span class="d-label">{{ __('hr_letters.issued_by') }}</span>
                    <p class="d-value">{{ $letter->issuer?->name ?? '—' }}</p>
                </div>
                <div>
                    <span class="d-label">{{ __('hr_letters.issued_at') }}</span>
                    <p class="d-value">{{ $letter->issued_at ? $letter->issued_at->format('Y-m-d H:i') : '—' }}</p>
                </div>
            </div>

            @if($letter->notes)
            <div class="mb-4">
                <span class="d-label">{{ __('hr_letters.notes') }}</span>
                <p class="d-value" style="font-style:italic; color:#64748b;">{{ $letter->notes }}</p>
            </div>
            @endif

            <div>
                <span class="d-label">{{ __('hr_letters.content') }}</span>
                <div class="d-letter-content">{{ $letter->content }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
