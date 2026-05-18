@extends('layouts.dashboard')

@section('page_title', __('hr_letters.page_title'))

@push('styles')
<style>
    .d-page { width: 100%; }
    .d-card { background: #fff; border-radius: 14px; border: 1px solid #eceaf8; }
    .d-card .card-header { padding: 16px 20px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #f1f5f9; gap: 12px; flex-wrap: wrap; }
    .d-card .card-header h3 { margin: 0; display: flex; align-items: center; gap: 8px; font-size: 0.95rem; font-weight: 800; color: #1e293b; }
    .d-card .card-body { padding: 16px 20px; }
    .d-stat-card { background: #fff; border-radius: 14px; border: 1px solid #eceaf8; padding: 16px; }
    .d-stat-card .num { font-size: 1.7rem; line-height: 1; font-weight: 800; }
    .d-stat-card .label { font-size: 0.75rem; font-weight: 700; color: #64748b; margin-top: 4px; }
    .d-btn { display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; border-radius: 10px; font-weight: 700; font-size: 0.8rem; text-decoration: none; transition: all 0.2s; border: none; cursor: pointer; }
    .d-btn:hover { transform: translateY(-1px); }
    .d-btn-primary { background: #0b7d88; color: #fff; }
    .d-btn-primary:hover { background: #065f66; box-shadow: 0 4px 12px rgba(11,125,136,0.3); }
    .d-btn-outline { background: transparent; color: #64748b; border: 1px solid #e2e8f0; }
    .d-btn-outline:hover { background: #f8fafc; border-color: #cbd5e1; }
    .d-btn-danger { background: #ef4444; color: #fff; }
    .d-btn-sm { padding: 5px 10px; font-size: 0.75rem; border-radius: 8px; }
    .d-btn-xs { padding: 3px 8px; font-size: 0.7rem; border-radius: 6px; }
    .d-table { width: 100%; border-collapse: collapse; }
    .d-table th { padding: 12px 14px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b; background: #f8fafc; border-bottom: 1px solid #e2e8f0; text-align: {{ app()->getLocale() == 'ar' ? 'right' : 'left' }}; }
    .d-table td { padding: 12px 14px; font-size: 0.85rem; color: #334155; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
    .d-table tr:last-child td { border-bottom: none; }
    .d-table tr:hover td { background: #f8fafc; }
    .d-empty { text-align: center; padding: 48px 20px; color: #94a3b8; }
    .d-empty-icon { width: 56px; height: 56px; border-radius: 14px; background: #f1f5f9; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px; font-size: 24px; color: #cbd5e1; }
    .d-input { width: 100%; padding: 10px 12px; border-radius: 10px; border: 1px solid #e2e8f0; background: #f8fafc; font-size: 0.85rem; color: #0f172a; transition: border-color 0.2s; }
    .d-input:focus { outline: none; border-color: #0b7d88; box-shadow: 0 0 0 3px rgba(11,125,136,0.1); background: #fff; }
    .d-select { padding: 10px 12px; border-radius: 10px; border: 1px solid #e2e8f0; background: #f8fafc; font-size: 0.85rem; color: #0f172a; }
    .d-select:focus { outline: none; border-color: #0b7d88; box-shadow: 0 0 0 3px rgba(11,125,136,0.1); }
    .d-badge { padding: 3px 10px; border-radius: 999px; font-size: 11px; font-weight: 700; display: inline-block; }
    .d-action-group { display: flex; flex-wrap: wrap; gap: 6px; }
</style>
@endpush

@section('content')
<div class="d-page px-2 sm:px-3 py-2 space-y-4">

    @if(session('success'))
    <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl px-4 py-3 text-sm font-medium">
        <i class="fa-solid fa-circle-check text-emerald-500"></i> {{ session('success') }}
    </div>
    @endif

    <div class="grid grid-cols-3 gap-3">
        <div class="d-stat-card"><p class="num text-slate-600">{{ $stats['total'] }}</p><p class="label">{{ __('hr_letters.total_letters') }}</p></div>
        <div class="d-stat-card"><p class="num text-amber-600">{{ $stats['draft'] }}</p><p class="label">{{ __('hr_letters.draft_count') }}</p></div>
        <div class="d-stat-card"><p class="num text-emerald-600">{{ $stats['issued'] }}</p><p class="label">{{ __('hr_letters.issued_count') }}</p></div>
    </div>

    <div class="d-card">
        <div class="card-header">
            <h3><span class="w-1 h-4 rounded-full bg-gradient-to-b from-teal-500 to-emerald-500 inline-block"></span> {{ __('hr_letters.page_title') }}</h3>
            <div class="flex gap-2 flex-wrap">
                <a href="{{ route('admin.hr-letters.create') }}" class="d-btn d-btn-primary">
                    <i class="fa-solid fa-plus"></i> {{ __('hr_letters.create_letter') }}
                </a>
            </div>
        </div>
        <div class="card-body">
            <form method="GET" class="flex flex-wrap gap-2 mb-4">
                <input type="text" name="search" class="d-input" style="max-width:240px" placeholder="{{ __('hr_letters.employee') }}..." value="{{ request('search') }}">
                <select name="letter_type" class="d-select" style="max-width:180px">
                    <option value="">{{ __('hr_letters.letter_type') }}</option>
                    <option value="introduction" @selected(request('letter_type') === 'introduction')>{{ __('hr_letters.introduction') }}</option>
                    <option value="salary" @selected(request('letter_type') === 'salary')>{{ __('hr_letters.salary') }}</option>
                    <option value="experience" @selected(request('letter_type') === 'experience')>{{ __('hr_letters.experience') }}</option>
                </select>
                <select name="status" class="d-select" style="max-width:140px">
                    <option value="">{{ __('hr_letters.status') }}</option>
                    <option value="draft" @selected(request('status') === 'draft')>{{ __('hr_letters.draft') }}</option>
                    <option value="issued" @selected(request('status') === 'issued')>{{ __('hr_letters.issued') }}</option>
                </select>
                <button class="d-btn d-btn-outline d-btn-sm">{{ __('dashboard.search') }}</button>
            </form>

            @if($letters->count())
            <table class="d-table">
                <thead>
                    <tr>
                        <th>{{ __('hr_letters.employee') }}</th>
                        <th>{{ __('hr_letters.letter_type') }}</th>
                        <th>{{ __('hr_letters.status') }}</th>
                        <th>{{ __('hr_letters.issued_by') }}</th>
                        <th>{{ __('hr_letters.issued_at') }}</th>
                        <th>{{ __('hr_letters.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($letters as $letter)
                    <tr>
                        <td>
                            <div class="fw-bold">{{ $letter->employee->name }}</div>
                            <div class="text-muted" style="font-size:0.75rem;">{{ $letter->employee->employee_id }}</div>
                        </td>
                        <td>
                            <span class="d-badge bg-blue-100 text-blue-700">
                                {{ __("hr_letters.{$letter->letter_type}") }}
                            </span>
                        </td>
                        <td>
                            @if($letter->status === 'draft')
                                <span class="d-badge bg-amber-100 text-amber-700">{{ __('hr_letters.draft') }}</span>
                            @else
                                <span class="d-badge bg-emerald-100 text-emerald-700">{{ __('hr_letters.issued') }}</span>
                            @endif
                        </td>
                        <td>{{ $letter->issuer?->name ?? '—' }}</td>
                        <td style="font-size:0.8rem;">{{ $letter->issued_at ? $letter->issued_at->format('Y-m-d') : '—' }}</td>
                        <td>
                            <div class="d-action-group">
                                <a href="{{ route('admin.hr-letters.show', $letter) }}" class="d-btn d-btn-outline d-btn-xs">
                                    <i class="fa-regular fa-eye"></i>
                                </a>
                                @if($letter->status === 'draft')
                                <a href="{{ route('admin.hr-letters.edit', $letter) }}" class="d-btn d-btn-outline d-btn-xs">
                                    <i class="fa-regular fa-pen-to-square"></i>
                                </a>
                                @endif
                                <a href="{{ route('admin.hr-letters.download-pdf', $letter) }}" class="d-btn d-btn-outline d-btn-xs">
                                    <i class="fa-solid fa-download"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="mt-4">
                {{ $letters->links() }}
            </div>
            @else
            <div class="d-empty">
                <div class="d-empty-icon"><i class="fa-regular fa-file-lines"></i></div>
                <p>{{ __('hr_letters.no_letters') }}</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
