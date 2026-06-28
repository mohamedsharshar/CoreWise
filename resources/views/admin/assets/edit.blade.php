@extends('layouts.dashboard')

@section('page_title', __('hr_assets.edit_title') . ': ' . $asset->name)

@push('styles')
<style>
    .asset-page { width: 100%; }
    .asset-card { background: #fff; border-radius: 14px; border: 1px solid #eceaf8; transition: all 0.22s ease; }
    .asset-card .card-header { padding: 16px 20px; display: flex; align-items: center; border-bottom: 1px solid #f1f5f9; }
    .asset-card .card-header h3 { margin: 0; display: flex; align-items: center; gap: 8px; font-size: 0.95rem; font-weight: 800; color: #1e293b; }
    .asset-card .card-body { padding: 20px; }
    .asset-btn { display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; border-radius: 10px; font-weight: 700; font-size: 0.8rem; text-decoration: none; transition: all 0.2s; border: none; cursor: pointer; }
    .asset-btn:hover { transform: translateY(-1px); }
    .asset-btn-primary { background: #0b7d88; color: #fff; }
    .asset-btn-primary:hover { background: #065f66; box-shadow: 0 4px 12px rgba(11, 125, 136, 0.3); }
    .asset-btn-outline { background: transparent; color: #64748b; border: 1px solid #e2e8f0; }
    .asset-btn-outline:hover { background: #f8fafc; border-color: #cbd5e1; }
    .asset-form-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 16px; }
    .asset-form-grid .full-width { grid-column: 1 / -1; }
    .asset-input { width: 100%; padding: 10px 12px; border-radius: 10px; border: 1px solid #e2e8f0; background: #f8fafc; font-size: 0.85rem; color: #0f172a; transition: border-color 0.2s; }
    .asset-input:focus { outline: none; border-color: #0b7d88; box-shadow: 0 0 0 3px rgba(11, 125, 136, 0.1); background: #fff; }
    .asset-select { width: 100%; padding: 10px 12px; border-radius: 10px; border: 1px solid #e2e8f0; background: #f8fafc; font-size: 0.85rem; color: #0f172a; }
    .asset-select:focus { outline: none; border-color: #0b7d88; box-shadow: 0 0 0 3px rgba(11, 125, 136, 0.1); }
    .asset-label { display: block; font-size: 0.8rem; font-weight: 700; color: #334155; margin-bottom: 6px; }
    .action-bar { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; }
</style>
@endpush

@section('content')
@php
    $statusLabels = [
        'available' => __('hr_assets.status_available'),
        'assigned' => __('hr_assets.status_assigned'),
        'maintenance' => __('hr_assets.status_maintenance'),
        'lost' => __('hr_assets.status_lost'),
        'returned' => __('hr_assets.status_returned'),
    ];
@endphp

<div class="asset-page px-2 sm:px-3 py-2 space-y-4">

    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.assets.show', $asset) }}" class="asset-btn asset-btn-outline">
                <i class="fa-solid fa-arrow-left"></i> {{ __('hr_assets.details_button') }}
            </a>
            <h2 class="text-lg font-bold text-gray-800">{{ $asset->name }}</h2>
        </div>
    </div>

    @if(session('success'))
        <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl px-4 py-3 text-sm font-medium">
            <i class="fa-solid fa-circle-check text-emerald-500"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3 text-sm font-medium">
            <i class="fa-solid fa-circle-exclamation text-red-500"></i>
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-50 border border-red-200 rounded-xl px-4 py-3 text-sm text-red-700">
            <ul class="mb-0 ps-3 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="asset-card">
        <div class="card-header">
            <h3><span class="w-1 h-4 rounded-full bg-gradient-to-b from-purple-500 to-violet-500 inline-block"></span> {{ __('hr_assets.edit_title') }}</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.assets.update', $asset) }}">
                @csrf
                @method('PATCH')

                <div class="asset-form-grid">
                    <div>
                        <label class="asset-label" for="asset-name-ar">{{ __('hr_assets.name') }} (العربية) <span class="text-red-500">*</span></label>
                        <input id="asset-name-ar" name="name[ar]" value="{{ old('name.ar', $asset->getTranslation('name', 'ar', false)) }}" class="asset-input" required>
                    </div>
                    <div>
                        <label class="asset-label" for="asset-name-en">{{ __('hr_assets.name') }} (English) <span class="text-red-500">*</span></label>
                        <input id="asset-name-en" name="name[en]" value="{{ old('name.en', $asset->getTranslation('name', 'en', false)) }}" class="asset-input" required>
                    </div>
                    <div>
                        <label class="asset-label" for="asset-serial">{{ __('hr_assets.serial_number') }}</label>
                        <input id="asset-serial" name="serial_number" value="{{ old('serial_number', $asset->serial_number) }}" class="asset-input">
                    </div>
                    <div>
                        <label class="asset-label" for="asset-type">{{ __('hr_assets.asset_type') }}</label>
                        <input id="asset-type" name="asset_type" value="{{ old('asset_type', $asset->asset_type) }}" class="asset-input">
                    </div>
                    <div>
                        <label class="asset-label" for="asset-purchase-date">{{ __('hr_assets.purchase_date') }}</label>
                        <input id="asset-purchase-date" type="date" name="purchase_date" value="{{ old('purchase_date', optional($asset->purchase_date)->format('Y-m-d')) }}" class="asset-input">
                    </div>
                    <div>
                        <label class="asset-label" for="asset-warranty-expiry">{{ __('hr_assets.warranty_expiry') }}</label>
                        <input id="asset-warranty-expiry" type="date" name="warranty_expiry" value="{{ old('warranty_expiry', optional($asset->warranty_expiry)->format('Y-m-d')) }}" class="asset-input">
                    </div>
                    <div>
                        <label class="asset-label" for="asset-location">{{ __('hr_assets.location') }}</label>
                        <input id="asset-location" name="location" value="{{ old('location', $asset->location) }}" class="asset-input">
                    </div>
                    <div>
                        <label class="asset-label" for="asset-status">{{ __('hr_assets.status') }}</label>
                        <select id="asset-status" name="status" class="asset-input">
                            <option value="available" {{ old('status', $asset->status) == 'available' ? 'selected' : '' }}>{{ __('hr_assets.available') }}</option>
                            <option value="assigned" {{ old('status', $asset->status) == 'assigned' ? 'selected' : '' }}>{{ __('hr_assets.assigned') }}</option>
                            <option value="maintenance" {{ old('status', $asset->status) == 'maintenance' ? 'selected' : '' }}>{{ __('hr_assets.maintenance') }}</option>
                            <option value="lost" {{ old('status', $asset->status) == 'lost' ? 'selected' : '' }}>{{ __('hr_assets.lost') }}</option>
                        </select>
                    </div>
                    <div class="full-width grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="asset-label" for="asset-notes-ar">{{ __('hr_assets.notes') }} (العربية)</label>
                            <textarea id="asset-notes-ar" name="notes[ar]" class="asset-input" rows="3">{{ old('notes.ar', $asset->getTranslation('notes', 'ar', false)) }}</textarea>
                        </div>
                        <div>
                            <label class="asset-label" for="asset-notes-en">{{ __('hr_assets.notes') }} (English)</label>
                            <textarea id="asset-notes-en" name="notes[en]" class="asset-input" rows="3">{{ old('notes.en', $asset->getTranslation('notes', 'en', false)) }}</textarea>
                        </div>
                    </div>
                    <div class="full-width flex justify-end gap-2">
                        <a href="{{ route('admin.assets.show', $asset) }}" class="asset-btn asset-btn-outline">
                            <i class="fa-solid fa-xmark"></i> {{ __('hr_assets.details_button') }}
                        </a>
                        <button class="asset-btn asset-btn-primary">
                            <i class="fa-solid fa-floppy-disk"></i> {{ __('hr_assets.update_button') }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
