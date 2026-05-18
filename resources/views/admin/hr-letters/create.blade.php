@extends('layouts.dashboard')

@section('page_title', isset($hrLetter) ? __('hr_letters.edit_letter') : __('hr_letters.create_letter'))

@push('styles')
<style>
    .d-page { width: 100%; }
    .d-card { background: #fff; border-radius: 14px; border: 1px solid #eceaf8; }
    .d-card .card-header { padding: 16px 20px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #f1f5f9; }
    .d-card .card-header h3 { margin: 0; display: flex; align-items: center; gap: 8px; font-size: 0.95rem; font-weight: 800; color: #1e293b; }
    .d-card .card-body { padding: 20px 24px; }
    .d-label { display: block; font-size: 0.8rem; font-weight: 700; color: #334155; margin-bottom: 6px; }
    .d-input { width: 100%; padding: 10px 12px; border-radius: 10px; border: 1px solid #e2e8f0; background: #f8fafc; font-size: 0.85rem; color: #0f172a; transition: border-color 0.2s; }
    .d-input:focus { outline: none; border-color: #0b7d88; box-shadow: 0 0 0 3px rgba(11,125,136,0.1); background: #fff; }
    .d-select { width: 100%; padding: 10px 12px; border-radius: 10px; border: 1px solid #e2e8f0; background: #f8fafc; font-size: 0.85rem; color: #0f172a; }
    .d-select:focus { outline: none; border-color: #0b7d88; box-shadow: 0 0 0 3px rgba(11,125,136,0.1); }
    .d-textarea { width: 100%; padding: 12px; border-radius: 10px; border: 1px solid #e2e8f0; background: #f8fafc; font-size: 0.85rem; color: #0f172a; transition: border-color 0.2s; resize: vertical; min-height: 200px; font-family: {{ app()->getLocale() === 'ar' ? '"Traditional Arabic",Arial' : 'monospace' }}; line-height: 1.8; }
    .d-textarea:focus { outline: none; border-color: #0b7d88; box-shadow: 0 0 0 3px rgba(11,125,136,0.1); background: #fff; }
    .d-btn { display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; border-radius: 10px; font-weight: 700; font-size: 0.8rem; text-decoration: none; transition: all 0.2s; border: none; cursor: pointer; }
    .d-btn:hover { transform: translateY(-1px); }
    .d-btn-primary { background: #0b7d88; color: #fff; }
    .d-btn-primary:hover { background: #065f66; box-shadow: 0 4px 12px rgba(11,125,136,0.3); }
    .d-btn-secondary { background: #f1f5f9; color: #475569; }
    .d-btn-secondary:hover { background: #e2e8f0; }
    .d-btn-success { background: #10b981; color: #fff; }
    .d-btn-success:hover { background: #059669; box-shadow: 0 4px 12px rgba(16,185,129,0.3); }
    .d-btn-outline { background: transparent; color: #64748b; border: 1px solid #e2e8f0; }
    .d-btn-outline:hover { background: #f8fafc; border-color: #cbd5e1; }
    .d-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    @media (max-width: 640px) { .d-grid { grid-template-columns: 1fr; } }
    .d-hint { font-size: 0.75rem; color: #94a3b8; margin-top: 4px; }
    .d-error { font-size: 0.75rem; color: #ef4444; margin-top: 4px; }
</style>
@endpush

@section('content')
<div class="d-page px-2 sm:px-3 py-2">
    <div class="d-card">
        <div class="card-header">
            <h3><span class="w-1 h-4 rounded-full bg-gradient-to-b from-teal-500 to-emerald-500 inline-block"></span>
                {{ isset($hrLetter) ? __('hr_letters.edit_letter') : __('hr_letters.create_letter') }}
            </h3>
            <a href="{{ route('admin.hr-letters.index') }}" class="d-btn d-btn-outline">
                <i class="fa-solid fa-arrow-right"></i> {{ __('dashboard.back') }}
            </a>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ isset($hrLetter) ? route('admin.hr-letters.update', $hrLetter) : route('admin.hr-letters.store') }}">
                @csrf
                @if(isset($hrLetter)) @method('PATCH') @endif

                <div class="d-grid">
                    <div>
                        <label class="d-label">{{ __('hr_letters.employee') }}</label>
                        <select name="employee_id" class="d-select @error('employee_id') is-invalid @enderror" required>
                            <option value="">{{ __('hr_letters.select_employee') }}</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}"
                                    @selected(old('employee_id', $hrLetter->employee_id ?? '') == $emp->id)>
                                    {{ $emp->name }} {{ $emp->name_en ? "($emp->name_en)" : '' }} - {{ $emp->employee_id ?? $emp->email }}
                                </option>
                            @endforeach
                        </select>
                        @error('employee_id') <p class="d-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="d-label">{{ __('hr_letters.letter_type') }}</label>
                        <select name="letter_type" id="letter_type" class="d-select @error('letter_type') is-invalid @enderror" required>
                            <option value="">{{ __('hr_letters.select_type') }}</option>
                            <option value="introduction" @selected(old('letter_type', $hrLetter->letter_type ?? '') == 'introduction')>{{ __('hr_letters.introduction') }}</option>
                            <option value="salary" @selected(old('letter_type', $hrLetter->letter_type ?? '') == 'salary')>{{ __('hr_letters.salary') }}</option>
                            <option value="experience" @selected(old('letter_type', $hrLetter->letter_type ?? '') == 'experience')>{{ __('hr_letters.experience') }}</option>
                        </select>
                        @error('letter_type') <p class="d-error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="mt-4">
                    <label class="d-label">{{ __('hr_letters.content') }}</label>
                    <textarea name="content" id="content" class="d-textarea @error('content') is-invalid @enderror" rows="12">{{ old('content', $hrLetter->content ?? '') }}</textarea>
                    @error('content') <p class="d-error">{{ $message }}</p> @enderror
                    <p class="d-hint">{{ __('hr_letters.content_placeholder') }}</p>
                </div>

                <div class="mt-4">
                    <label class="d-label">{{ __('hr_letters.notes') }}</label>
                    <input type="text" name="notes" class="d-input" value="{{ old('notes', $hrLetter->notes ?? '') }}" placeholder="{{ __('hr_letters.notes_placeholder') }}">
                </div>

                <div class="flex gap-2 mt-6">
                    <button type="submit" name="status" value="draft" class="d-btn d-btn-secondary">
                        <i class="fa-regular fa-floppy-disk"></i> {{ __('hr_letters.save_draft') }}
                    </button>
                    <button type="submit" name="status" value="issued" class="d-btn d-btn-success">
                        <i class="fa-solid fa-check"></i> {{ __('hr_letters.save_and_issue') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('letter_type')?.addEventListener('change', function() {
    if (!document.getElementById('content').value || {{ isset($hrLetter) ? 'true' : 'false' }}) return;
});
</script>
@endpush
