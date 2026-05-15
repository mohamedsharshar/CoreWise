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
            <h1 class="mb-1">{{ __('hr_assets.details_title') }}: {{ $asset->name }}</h1>
            <p class="text-muted mb-0">{{ __('hr_assets.page_title') }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.assets.index') }}" class="btn btn-outline-secondary">{{ __('hr_assets.reset_button') }}</a>
            @can('update', $asset)
                <a href="{{ route('admin.assets.edit', $asset) }}" class="btn btn-outline-primary">{{ __('hr_assets.edit_button') }}</a>
            @endcan
            @can('delete', $asset)
                <form method="POST" action="{{ route('admin.assets.destroy', $asset) }}" onsubmit="return confirm('{{ __('hr_assets.confirm_delete') }}');">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger">{{ __('hr_assets.delete_button') }}</button>
                </form>
            @endcan
        </div>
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

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header"><strong>{{ __('hr_assets.details_title') }}</strong></div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item"><strong>{{ __('hr_assets.serial_number') }}:</strong> {{ $asset->serial_number ?: '-' }}</li>
                    <li class="list-group-item"><strong>{{ __('hr_assets.asset_type') }}:</strong> {{ $asset->asset_type ?: '-' }}</li>
                    <li class="list-group-item"><strong>{{ __('hr_assets.purchase_date') }}:</strong> {{ optional($asset->purchase_date)->format('Y-m-d') ?: '-' }}</li>
                    <li class="list-group-item"><strong>{{ __('hr_assets.warranty_expiry') }}:</strong> {{ optional($asset->warranty_expiry)->format('Y-m-d') ?: '-' }}</li>
                    <li class="list-group-item"><strong>{{ __('hr_assets.location') }}:</strong> {{ $asset->location ?: '-' }}</li>
                    <li class="list-group-item"><strong>{{ __('hr_assets.status') }}:</strong> {{ $statusLabels[$asset->status] ?? ($asset->status ?: '-') }}</li>
                    <li class="list-group-item"><strong>{{ __('hr_assets.assigned_to') }}:</strong> {{ optional($asset->assignee)->name ?? '-' }}</li>
                    <li class="list-group-item"><strong>{{ __('hr_assets.notes') }}:</strong> {{ $asset->notes ?: '-' }}</li>
                </ul>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card mb-4">
                <div class="card-header"><strong>{{ __('hr_assets.assign_button') }} / {{ __('hr_assets.unassign_button') }}</strong></div>
                <div class="card-body">
                    @can('assign', $asset)
                        <form method="POST" action="{{ route('admin.assets.assign', $asset) }}" class="mb-4">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">{{ __('hr_assets.employee') }}</label>
                                <select name="user_id" class="form-select" required>
                                    <option value="">{{ __('hr_assets.employee') }}</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">{{ __('hr_assets.notes') }}</label>
                                <input name="notes" class="form-control" placeholder="{{ __('hr_assets.notes') }}">
                            </div>
                            <button class="btn btn-success">{{ __('hr_assets.assign_button') }}</button>
                        </form>
                    @endcan

                    @can('unassign', $asset)
                        <form method="POST" action="{{ route('admin.assets.unassign', $asset) }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">{{ __('hr_assets.condition_on_return') }}</label>
                                <input name="condition_on_return" class="form-control" placeholder="{{ __('hr_assets.condition_on_return') }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">{{ __('hr_assets.notes') }}</label>
                                <input name="notes" class="form-control" placeholder="{{ __('hr_assets.notes') }}">
                            </div>
                            <button class="btn btn-warning">{{ __('hr_assets.unassign_button') }}</button>
                        </form>
                    @endcan
                </div>
            </div>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-header"><strong>{{ __('hr_assets.assignment_history') }}</strong></div>
        <div class="table-responsive">
            <table class="table table-sm mb-0 align-middle">
                <thead>
                    <tr>
                        <th>{{ __('hr_assets.employee') }}</th>
                        <th>{{ __('hr_assets.assigned_by') }}</th>
                        <th>{{ __('hr_assets.assigned_at') }}</th>
                        <th>{{ __('hr_assets.returned_at') }}</th>
                        <th>{{ __('hr_assets.condition_on_return') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($asset->assignments()->with('user', 'assignedBy')->latest()->get() as $assignment)
                        <tr>
                            <td>{{ optional($assignment->user)->name ?? '-' }}</td>
                            <td>{{ optional($assignment->assignedBy)->name ?? '-' }}</td>
                            <td>{{ optional($assignment->assigned_at)->toDateTimeString() ?? '-' }}</td>
                            <td>{{ optional($assignment->returned_at)->toDateTimeString() ?? '-' }}</td>
                            <td>{{ $assignment->condition_on_return ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">{{ __('hr_assets.no_assignments') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
