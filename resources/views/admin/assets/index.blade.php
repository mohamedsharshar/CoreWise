@extends('layouts.dashboard')

@section('content')
<div class="admin-page px-2 sm:px-3 py-2">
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
            <h1 class="mb-1">{{ __('hr_assets.list_title') }}</h1>
            <p class="text-muted mb-0">{{ __('hr_assets.page_title') }}</p>
        </div>
        <a href="{{ route('admin.assets.index') }}" class="btn btn-outline-secondary">{{ __('hr_assets.reset_button') }}</a>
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

    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <strong>{{ __('hr_assets.create_title') }}</strong>
        </div>
        <div class="card-body">
            @can('create', \App\Models\Asset::class)
            <form method="POST" action="{{ route('admin.assets.store') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label" for="asset-name">{{ __('hr_assets.name') }}</label>
                        <input id="asset-name" name="name" value="{{ old('name') }}" class="form-control" placeholder="{{ __('hr_assets.name') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="asset-serial">{{ __('hr_assets.serial_number') }}</label>
                        <input id="asset-serial" name="serial_number" value="{{ old('serial_number') }}" class="form-control" placeholder="{{ __('hr_assets.serial_number') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="asset-type">{{ __('hr_assets.asset_type') }}</label>
                        <input id="asset-type" name="asset_type" value="{{ old('asset_type') }}" class="form-control" placeholder="{{ __('hr_assets.asset_type') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="asset-purchase-date">{{ __('hr_assets.purchase_date') }}</label>
                        <input id="asset-purchase-date" type="date" name="purchase_date" value="{{ old('purchase_date') }}" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="asset-warranty-expiry">{{ __('hr_assets.warranty_expiry') }}</label>
                        <input id="asset-warranty-expiry" type="date" name="warranty_expiry" value="{{ old('warranty_expiry') }}" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="asset-location">{{ __('hr_assets.location') }}</label>
                        <input id="asset-location" name="location" value="{{ old('location') }}" class="form-control" placeholder="{{ __('hr_assets.location') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="asset-notes">{{ __('hr_assets.notes') }}</label>
                        <textarea id="asset-notes" name="notes" class="form-control" rows="3" placeholder="{{ __('hr_assets.notes') }}">{{ old('notes') }}</textarea>
                    </div>
                    <div class="col-12 d-flex justify-content-end">
                        <button class="btn btn-primary">{{ __('hr_assets.add_button') }}</button>
                    </div>
                </div>
            </form>
            @endcan
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <strong>{{ __('hr_assets.details_title') }}</strong>
            <form method="GET" action="{{ route('admin.assets.index') }}" class="d-flex gap-2">
                <input type="search" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="{{ __('hr_assets.search_placeholder') }}">
                <button class="btn btn-sm btn-outline-primary">{{ __('hr_assets.search_button') }}</button>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead>
                    <tr>
                        <th>{{ __('hr_assets.name') }}</th>
                        <th>{{ __('hr_assets.serial_number') }}</th>
                        <th>{{ __('hr_assets.asset_type') }}</th>
                        <th>{{ __('hr_assets.current_holder') }}</th>
                        <th>{{ __('hr_assets.status') }}</th>
                        <th>{{ __('hr_assets.actions') ?? __('dashboard.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($assets as $asset)
                        <tr>
                            <td><a href="{{ route('admin.assets.show', $asset) }}">{{ $asset->name }}</a></td>
                            <td>{{ $asset->serial_number ?: '-' }}</td>
                            <td>{{ $asset->asset_type ?: '-' }}</td>
                            <td>{{ optional($asset->assignee)->name ?? '-' }}</td>
                            <td>{{ $statusLabels[$asset->status] ?? ($asset->status ?: '-') }}</td>
                            <td class="d-flex flex-wrap gap-2">
                                <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.assets.show', $asset) }}">{{ __('hr_assets.details_button') }}</a>
                                @can('update', $asset)
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.assets.edit', $asset) }}">{{ __('hr_assets.edit_button') }}</a>
                                @endcan
                                @can('delete', $asset)
                                    <form class="d-inline" method="POST" action="{{ route('admin.assets.destroy', $asset) }}" onsubmit="return confirm('{{ __('hr_assets.confirm_delete') }}');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">{{ __('hr_assets.delete_button') }}</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">{{ __('hr_assets.no_assets') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer">
            {{ $assets->links() }}
        </div>
    </div>
</div>
@endsection
