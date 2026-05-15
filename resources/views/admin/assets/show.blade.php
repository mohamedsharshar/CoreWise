@extends('layouts.dashboard')

@section('page_title', __('hr_assets.details_title') . ': ' . $asset->name)

@push('styles')
<style>
    .asset-page { width: 100%; }
    .asset-card { background: #fff; border-radius: 14px; border: 1px solid #eceaf8; transition: all 0.22s ease; height: 100%; }
    .asset-card .card-header { padding: 16px 20px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #f1f5f9; }
    .asset-card .card-header h3 { margin: 0; display: flex; align-items: center; gap: 8px; font-size: 0.95rem; font-weight: 800; color: #1e293b; }
    .asset-card .card-body { padding: 16px 20px; }
    .asset-badge { padding: 3px 10px; border-radius: 999px; font-size: 11px; font-weight: 700; display: inline-block; }
    .asset-btn { display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; border-radius: 10px; font-weight: 700; font-size: 0.8rem; text-decoration: none; transition: all 0.2s; border: none; cursor: pointer; }
    .asset-btn:hover { transform: translateY(-1px); }
    .asset-btn-primary { background: #0b7d88; color: #fff; }
    .asset-btn-primary:hover { background: #065f66; box-shadow: 0 4px 12px rgba(11, 125, 136, 0.3); }
    .asset-btn-outline { background: transparent; color: #64748b; border: 1px solid #e2e8f0; }
    .asset-btn-outline:hover { background: #f8fafc; border-color: #cbd5e1; }
    .asset-btn-danger { background: #ef4444; color: #fff; }
    .asset-btn-danger:hover { background: #dc2626; box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3); }
    .asset-btn-success { background: #10b981; color: #fff; }
    .asset-btn-success:hover { background: #059669; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3); }
    .asset-btn-warning { background: #f59e0b; color: #fff; }
    .asset-btn-warning:hover { background: #d97706; box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3); }
    .asset-detail-row { display: flex; justify-content: space-between; padding: 12px 16px; border-bottom: 1px solid #f8fafc; gap: 12px; }
    .asset-detail-row:last-child { border-bottom: none; }
    .asset-detail-label { font-size: 0.8rem; font-weight: 700; color: #64748b; min-width: 120px; }
    .asset-detail-value { font-size: 0.85rem; color: #334155; font-weight: 500; text-align: {{ app()->getLocale() == 'ar' ? 'left' : 'right' }}; }
    .asset-input { width: 100%; padding: 10px 12px; border-radius: 10px; border: 1px solid #e2e8f0; background: #f8fafc; font-size: 0.85rem; color: #0f172a; transition: border-color 0.2s; }
    .asset-input:focus { outline: none; border-color: #0b7d88; box-shadow: 0 0 0 3px rgba(11, 125, 136, 0.1); background: #fff; }
    .asset-select { width: 100%; padding: 10px 12px; border-radius: 10px; border: 1px solid #e2e8f0; background: #f8fafc; font-size: 0.85rem; color: #0f172a; }
    .asset-select:focus { outline: none; border-color: #0b7d88; box-shadow: 0 0 0 3px rgba(11, 125, 136, 0.1); }
    .asset-label { display: block; font-size: 0.8rem; font-weight: 700; color: #334155; margin-bottom: 6px; }
    .asset-table { width: 100%; border-collapse: collapse; }
    .asset-table th { padding: 12px 14px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b; background: #f8fafc; border-bottom: 1px solid #e2e8f0; text-align: {{ app()->getLocale() == 'ar' ? 'right' : 'left' }}; }
    .asset-table td { padding: 12px 14px; font-size: 0.85rem; color: #334155; border-bottom: 1px solid #f1f5f9; }
    .asset-table tr:last-child td { border-bottom: none; }
    .asset-table tr:hover td { background: #f8fafc; }
    .asset-empty { text-align: center; padding: 32px 20px; color: #94a3b8; }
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
    $statusColors = [
        'available' => 'bg-emerald-100 text-emerald-700',
        'assigned' => 'bg-blue-100 text-blue-700',
        'maintenance' => 'bg-amber-100 text-amber-700',
        'lost' => 'bg-red-100 text-red-700',
        'returned' => 'bg-gray-100 text-gray-700',
    ];
@endphp

<div class="asset-page px-2 sm:px-3 py-2 space-y-4">

    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.assets.index') }}" class="asset-btn asset-btn-outline">
                <i class="fa-solid fa-arrow-left"></i> {{ __('hr_assets.reset_button') }}
            </a>
            <span class="asset-badge {{ $statusColors[$asset->status] ?? 'bg-gray-100 text-gray-700' }}">
                {{ $statusLabels[$asset->status] ?? ($asset->status ?: '-') }}
            </span>
        </div>
        <div class="action-bar">
            @can('update', $asset)
                <a href="{{ route('admin.assets.edit', $asset) }}" class="asset-btn asset-btn-primary">
                    <i class="fa-solid fa-pen"></i> {{ __('hr_assets.edit_button') }}
                </a>
            @endcan
            @can('delete', $asset)
                <form method="POST" action="{{ route('admin.assets.destroy', $asset) }}" onsubmit="event.preventDefault(); showConfirm('{{ __('hr_assets.confirm_delete') }}', () => this.submit(), { type: 'danger' });">
                    @csrf
                    @method('DELETE')
                    <button class="asset-btn asset-btn-danger">
                        <i class="fa-solid fa-trash"></i> {{ __('hr_assets.delete_button') }}
                    </button>
                </form>
            @endcan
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

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

        <div class="asset-card">
            <div class="card-header">
                <h3><span class="w-1 h-4 rounded-full bg-gradient-to-b from-purple-500 to-violet-500 inline-block"></span> {{ __('hr_assets.details_title') }}</h3>
            </div>
            <div class="card-body p-0">
                <div class="asset-detail-row">
                    <span class="asset-detail-label">{{ __('hr_assets.name') }}</span>
                    <span class="asset-detail-value font-bold text-gray-800">{{ $asset->name }}</span>
                </div>
                <div class="asset-detail-row">
                    <span class="asset-detail-label">{{ __('hr_assets.serial_number') }}</span>
                    <span class="asset-detail-value">{{ $asset->serial_number ?: '-' }}</span>
                </div>
                <div class="asset-detail-row">
                    <span class="asset-detail-label">{{ __('hr_assets.asset_type') }}</span>
                    <span class="asset-detail-value">{{ $asset->asset_type ?: '-' }}</span>
                </div>
                <div class="asset-detail-row">
                    <span class="asset-detail-label">{{ __('hr_assets.purchase_date') }}</span>
                    <span class="asset-detail-value">{{ optional($asset->purchase_date)->format('Y-m-d') ?: '-' }}</span>
                </div>
                <div class="asset-detail-row">
                    <span class="asset-detail-label">{{ __('hr_assets.warranty_expiry') }}</span>
                    <span class="asset-detail-value">{{ optional($asset->warranty_expiry)->format('Y-m-d') ?: '-' }}</span>
                </div>
                <div class="asset-detail-row">
                    <span class="asset-detail-label">{{ __('hr_assets.location') }}</span>
                    <span class="asset-detail-value">{{ $asset->location ?: '-' }}</span>
                </div>
                <div class="asset-detail-row">
                    <span class="asset-detail-label">{{ __('hr_assets.status') }}</span>
                    <span class="asset-detail-value">
                        <span class="asset-badge {{ $statusColors[$asset->status] ?? 'bg-gray-100 text-gray-700' }}">
                            {{ $statusLabels[$asset->status] ?? ($asset->status ?: '-') }}
                        </span>
                    </span>
                </div>
                <div class="asset-detail-row">
                    <span class="asset-detail-label">{{ __('hr_assets.assigned_to') }}</span>
                    <span class="asset-detail-value">{{ optional($asset->assignee)->name ?? '-' }}</span>
                </div>
                <div class="asset-detail-row">
                    <span class="asset-detail-label">{{ __('hr_assets.notes') }}</span>
                    <span class="asset-detail-value">{{ $asset->notes ?: '-' }}</span>
                </div>
            </div>
        </div>

        <div class="asset-card">
            <div class="card-header">
                <h3><span class="w-1 h-4 rounded-full bg-gradient-to-b from-teal-500 to-cyan-500 inline-block"></span> {{ __('hr_assets.assign_button') }} / {{ __('hr_assets.unassign_button') }}</h3>
            </div>
            <div class="card-body space-y-4">
                @can('assign', $asset)
                <div>
                    <h4 class="text-sm font-bold text-gray-700 mb-3 flex items-center gap-2">
                        <i class="fa-solid fa-user-plus text-teal-600"></i> {{ __('hr_assets.assign_button') }}
                    </h4>
                    <form method="POST" action="{{ route('admin.assets.assign', $asset) }}">
                        @csrf
                        <div class="space-y-3">
                            <div>
                                <label class="asset-label">{{ __('hr_assets.employee') }}</label>
                                <select name="user_id" class="asset-select" required>
                                    <option value="">{{ __('hr_assets.employee') }}</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="asset-label">{{ __('hr_assets.notes') }}</label>
                                <input name="notes" class="asset-input" placeholder="{{ __('hr_assets.notes') }}">
                            </div>
                            <button class="asset-btn asset-btn-success">
                                <i class="fa-solid fa-check"></i> {{ __('hr_assets.assign_button') }}
                            </button>
                        </div>
                    </form>
                </div>
                @endcan

                @can('unassign', $asset)
                <div class="border-t border-gray-100 pt-4">
                    <h4 class="text-sm font-bold text-gray-700 mb-3 flex items-center gap-2">
                        <i class="fa-solid fa-undo text-amber-600"></i> {{ __('hr_assets.unassign_button') }}
                    </h4>
                    <form method="POST" action="{{ route('admin.assets.unassign', $asset) }}">
                        @csrf
                        <div class="space-y-3">
                            <div>
                                <label class="asset-label">{{ __('hr_assets.condition_on_return') }}</label>
                                <input name="condition_on_return" class="asset-input" placeholder="{{ __('hr_assets.condition_on_return') }}">
                            </div>
                            <div>
                                <label class="asset-label">{{ __('hr_assets.notes') }}</label>
                                <input name="notes" class="asset-input" placeholder="{{ __('hr_assets.notes') }}">
                            </div>
                            <button class="asset-btn asset-btn-warning">
                                <i class="fa-solid fa-undo"></i> {{ __('hr_assets.unassign_button') }}
                            </button>
                        </div>
                    </form>
                </div>
                @endcan
            </div>
        </div>
    </div>

    <div class="asset-card">
        <div class="card-header">
            <h3><span class="w-1 h-4 rounded-full bg-gradient-to-b from-blue-500 to-indigo-500 inline-block"></span> {{ __('hr_assets.assignment_history') }}</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="asset-table">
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
                            <td class="font-medium">{{ optional($assignment->user)->name ?? '-' }}</td>
                            <td class="text-gray-500">{{ optional($assignment->assignedBy)->name ?? '-' }}</td>
                            <td class="text-gray-500">{{ optional($assignment->assigned_at)->toDateTimeString() ?? '-' }}</td>
                            <td class="text-gray-500">{{ optional($assignment->returned_at)->toDateTimeString() ?? '-' }}</td>
                            <td class="text-gray-500">{{ $assignment->condition_on_return ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="asset-empty">
                                    <i class="fa-solid fa-clock-rotate-left text-2xl text-gray-200 mb-2 block"></i>
                                    <p class="font-bold text-gray-500 mb-1">{{ __('hr_assets.no_assignments') }}</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
