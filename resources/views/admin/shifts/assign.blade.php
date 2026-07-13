@extends('layouts.dashboard')

@section('page_title', __('shifts.assign_title') ?? 'تعيين شيفت')

@push('styles')
<style>
    .d-page { width: 100%; max-width: 800px; margin: 0 auto; }
    .d-card { background: #fff; border-radius: 14px; border: 1px solid #eceaf8; margin-top: 1.5rem; }
    .d-card .card-header { padding: 16px 20px; border-bottom: 1px solid #f1f5f9; }
    .d-card .card-header h3 { margin: 0; display: flex; align-items: center; gap: 8px; font-size: 1.1rem; font-weight: 800; color: #1e293b; }
    .d-card .card-body { padding: 24px; }
    .d-badge { padding: 4px 12px; border-radius: 999px; font-size: 12px; font-weight: 700; display: inline-block; }
    .d-btn { display: inline-flex; align-items: center; gap: 6px; padding: 10px 20px; border-radius: 10px; font-weight: 700; font-size: 0.9rem; text-decoration: none; transition: all 0.2s; border: none; cursor: pointer; }
    .d-btn:hover { transform: translateY(-1px); }
    .d-btn-primary { background: #0b7d88; color: #fff; }
    .d-btn-primary:hover { background: #065f66; box-shadow: 0 4px 12px rgba(11, 125, 136, 0.3); }
    .d-input { width: 100%; padding: 12px 14px; border-radius: 10px; border: 1px solid #e2e8f0; background: #f8fafc; font-size: 0.9rem; color: #0f172a; transition: border-color 0.2s; }
    .d-input:focus { outline: none; border-color: #0b7d88; box-shadow: 0 0 0 3px rgba(11, 125, 136, 0.1); background: #fff; }
    .d-select { width: 100%; padding: 12px 14px; border-radius: 10px; border: 1px solid #e2e8f0; background: #f8fafc; font-size: 0.9rem; color: #0f172a; }
    .d-select:focus { outline: none; border-color: #0b7d88; box-shadow: 0 0 0 3px rgba(11, 125, 136, 0.1); }
    .d-label { display: block; font-size: 0.85rem; font-weight: 700; color: #334155; margin-bottom: 8px; }
</style>
@endpush

@section('content')
<div class="d-page px-4 sm:px-6 py-6">
    <div class="mb-4">
        <h1 class="text-2xl font-bold text-gray-800">{{ __('shifts.assign_title') ?? 'تعيين شيفت' }}</h1>
        <p class="text-gray-500 mt-1">قم بتعيين شيفت عمل لموظف وتحديد تاريخ البداية</p>
    </div>

    <livewire:admin.assign-shift />
</div>
@endsection
