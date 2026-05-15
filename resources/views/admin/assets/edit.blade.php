@extends('layouts.app')

@section('content')
<div class="container py-3">
    @php
        $statusLabels = [
            'available' => __('hr_assets.status_available'),
            'assigned' => __('hr_assets.status_assigned'),
            'maintenance' => __('hr_assets.status_maintenance'),
            'lost' => __('hr_assets.status_lost'),
            'returned' => __('hr_assets.status_returned'),
        ];
    @endphp

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="mb-1">{{ __('hr_assets.edit_title') }}: {{ $asset->name }}</h1>
            <p class="text-muted mb-0">{{ __('hr_assets.page_title') }}</p>
        </div>
        <a href="{{ route('admin.assets.show', $asset) }}" class="btn btn-outline-secondary">{{ __('hr_assets.details_button') }}</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <div class="card-header"><strong>{{ __('hr_assets.edit_title') }}</strong></div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.assets.update', $asset) }}">
                @csrf
                @method('PATCH')

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label" for="asset-name">{{ __('hr_assets.name') }}</label>
                        <input id="asset-name" name="name" value="{{ old('name', $asset->name) }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="asset-serial">{{ __('hr_assets.serial_number') }}</label>
                        <input id="asset-serial" name="serial_number" value="{{ old('serial_number', $asset->serial_number) }}" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="asset-type">{{ __('hr_assets.asset_type') }}</label>
                        <input id="asset-type" name="asset_type" value="{{ old('asset_type', $asset->asset_type) }}" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="asset-purchase-date">{{ __('hr_assets.purchase_date') }}</label>
                        <input id="asset-purchase-date" type="date" name="purchase_date" value="{{ old('purchase_date', optional($asset->purchase_date)->format('Y-m-d')) }}" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="asset-warranty-expiry">{{ __('hr_assets.warranty_expiry') }}</label>
                        <input id="asset-warranty-expiry" type="date" name="warranty_expiry" value="{{ old('warranty_expiry', optional($asset->warranty_expiry)->format('Y-m-d')) }}" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="asset-location">{{ __('hr_assets.location') }}</label>
                        <input id="asset-location" name="location" value="{{ old('location', $asset->location) }}" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="asset-status">{{ __('hr_assets.status') }}</label>
                        <select id="asset-status" name="status" class="form-select">
                            <option value="available" @selected(old('status', $asset->status) === 'available')>{{ $statusLabels['available'] }}</option>
                            <option value="assigned" @selected(old('status', $asset->status) === 'assigned')>{{ $statusLabels['assigned'] }}</option>
                            <option value="maintenance" @selected(old('status', $asset->status) === 'maintenance')>{{ $statusLabels['maintenance'] }}</option>
                            <option value="lost" @selected(old('status', $asset->status) === 'lost')>{{ $statusLabels['lost'] }}</option>
                            <option value="returned" @selected(old('status', $asset->status) === 'returned')>{{ $statusLabels['returned'] }}</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="asset-notes">{{ __('hr_assets.notes') }}</label>
                        <textarea id="asset-notes" name="notes" class="form-control" rows="4">{{ old('notes', $asset->notes) }}</textarea>
                    </div>
                    <div class="col-12 d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.assets.show', $asset) }}" class="btn btn-outline-secondary">{{ __('hr_assets.details_button') }}</a>
                        <button class="btn btn-primary">{{ __('hr_assets.update_button') }}</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
