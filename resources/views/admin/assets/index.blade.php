@extends('layouts.dashboard')

@section('page_title', __('hr_assets.list_title'))

@push('styles')
<style>
    .asset-page { width: 100%; }
    .asset-card { background: #fff; border-radius: 14px; border: 1px solid #eceaf8; transition: all 0.22s ease; }
    .asset-card:hover { box-shadow: 0 8px 22px rgba(76, 29, 149, 0.08); }
    .asset-card .card-header { padding: 16px 20px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #f1f5f9; gap: 12px; flex-wrap: wrap; }
    .asset-card .card-header h3 { margin: 0; display: flex; align-items: center; gap: 8px; font-size: 0.95rem; font-weight: 800; color: #1e293b; }
    .asset-card .card-body { padding: 16px 20px; }
    .asset-badge { padding: 3px 10px; border-radius: 999px; font-size: 11px; font-weight: 700; display: inline-block; }
    .asset-table { width: 100%; border-collapse: collapse; }
    .asset-table th { padding: 12px 14px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b; background: #f8fafc; border-bottom: 1px solid #e2e8f0; text-align: {{ app()->getLocale() == 'ar' ? 'right' : 'left' }}; }
    .asset-table td { padding: 12px 14px; font-size: 0.85rem; color: #334155; border-bottom: 1px solid #f1f5f9; }
    .asset-table tr:last-child td { border-bottom: none; }
    .asset-table tr:hover td { background: #f8fafc; }
    .asset-link { color: #0b7d88; font-weight: 600; text-decoration: none; }
    .asset-link:hover { color: #065f66; text-decoration: underline; }
    .asset-empty { text-align: center; padding: 48px 20px; color: #94a3b8; }
    .asset-empty-icon { width: 56px; height: 56px; border-radius: 14px; background: #f1f5f9; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px; font-size: 24px; color: #cbd5e1; }
    .asset-form-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 14px; }
    .asset-form-grid .full-width { grid-column: 1 / -1; }
    .asset-input { width: 100%; padding: 10px 12px; border-radius: 10px; border: 1px solid #e2e8f0; background: #f8fafc; font-size: 0.85rem; color: #0f172a; transition: border-color 0.2s; }
    .asset-input:focus { outline: none; border-color: #0b7d88; box-shadow: 0 0 0 3px rgba(11, 125, 136, 0.1); background: #fff; }
    .asset-label { display: block; font-size: 0.8rem; font-weight: 700; color: #334155; margin-bottom: 6px; }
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
    .asset-btn-sm { padding: 5px 10px; font-size: 0.75rem; border-radius: 8px; }
    .asset-action-group { display: flex; flex-wrap: wrap; gap: 6px; }
    .asset-search { display: flex; gap: 8px; align-items: center; }
    .asset-pagination { padding: 12px 20px; border-top: 1px solid #f1f5f9; }
    .asset-pagination nav { display: flex; justify-content: {{ app()->getLocale() == 'ar' ? 'flex-start' : 'flex-end' }}; }
    .asset-pagination .pagination { margin: 0; }

    .modal-overlay { display: none; position: fixed; inset: 0; z-index: 50; align-items: center; justify-content: center; padding: 1rem; background: rgba(15,23,42,0.5); backdrop-filter: blur(4px); }
    .modal-overlay.active { display: flex; }
    .modal-content { background: #fff; border-radius: 18px; box-shadow: 0 20px 60px rgba(15,23,42,0.16); width: 100%; max-width: 640px; max-height: 90vh; overflow-y: auto; }
    .modal-header { padding: 20px 24px; border-bottom: 1px solid #f1f5f9; display: flex; align-items: center; justify-content: space-between; }
    .modal-header h2 { font-size: 1.1rem; font-weight: 800; color: #1e293b; display: flex; align-items: center; gap: 8px; }
    .modal-body { padding: 20px 24px; }
    .modal-footer { padding: 16px 24px; border-top: 1px solid #f1f5f9; display: flex; justify-content: flex-end; gap: 8px; }
    .modal-close { width: 32px; height: 32px; border-radius: 8px; border: none; background: #f1f5f9; color: #64748b; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.2s; }
    .modal-close:hover { background: #e2e8f0; color: #334155; }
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
            <h3><span class="w-1 h-4 rounded-full bg-gradient-to-b from-purple-500 to-violet-500 inline-block"></span> {{ __('hr_assets.details_title') }}</h3>
            <div class="flex items-center gap-3">
                <form method="GET" action="{{ route('admin.assets.index') }}" class="asset-search">
                    <input type="search" name="search" value="{{ request('search') }}" class="asset-input" placeholder="{{ __('hr_assets.search_placeholder') }}" style="max-width:220px;">
                    <button class="asset-btn asset-btn-outline asset-btn-sm">
                        <i class="fa-solid fa-search"></i> {{ __('hr_assets.search_button') }}
                    </button>
                </form>
                @can('create', \App\Models\Asset::class)
                <button onclick="openCreateModal()" class="asset-btn asset-btn-primary asset-btn-sm">
                    <i class="fa-solid fa-plus"></i> {{ __('hr_assets.add_button') }}
                </button>
                @endcan
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="asset-table">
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
                            <td><a href="{{ route('admin.assets.show', $asset) }}" class="asset-link">{{ $asset->name }}</a></td>
                            <td class="text-gray-500">{{ $asset->serial_number ?: '-' }}</td>
                            <td class="text-gray-500">{{ $asset->asset_type ?: '-' }}</td>
                            <td class="text-gray-500">{{ optional($asset->assignee)->name ?? '-' }}</td>
                            <td>
                                <span class="asset-badge {{ $statusColors[$asset->status] ?? 'bg-gray-100 text-gray-700' }}">
                                    {{ $statusLabels[$asset->status] ?? ($asset->status ?: '-') }}
                                </span>
                            </td>
                            <td>
                                <div class="asset-action-group">
                                    <a class="asset-btn asset-btn-outline asset-btn-sm" href="{{ route('admin.assets.show', $asset) }}">
                                        <i class="fa-solid fa-eye"></i> {{ __('hr_assets.details_button') }}
                                    </a>
                                    @can('update', $asset)
                                        <a class="asset-btn asset-btn-outline asset-btn-sm" href="{{ route('admin.assets.edit', $asset) }}">
                                            <i class="fa-solid fa-pen"></i> {{ __('hr_assets.edit_button') }}
                                        </a>
                                    @endcan
                                    @can('delete', $asset)
                                        <form class="d-inline" method="POST" action="{{ route('admin.assets.destroy', $asset) }}" onsubmit="event.preventDefault(); showConfirm('{{ __('hr_assets.confirm_delete') }}', () => this.submit(), { type: 'danger' });">
                                            @csrf
                                            @method('DELETE')
                                            <button class="asset-btn asset-btn-danger asset-btn-sm">
                                                <i class="fa-solid fa-trash"></i> {{ __('hr_assets.delete_button') }}
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="asset-empty">
                                    <div class="asset-empty-icon"><i class="fa-solid fa-box-open"></i></div>
                                    <p class="font-bold text-gray-500 mb-1">{{ __('hr_assets.no_assets') }}</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(method_exists($assets, 'links'))
        <div class="asset-pagination">
            {{ $assets->links() }}
        </div>
        @endif
    </div>
</div>

<div id="createAssetModal" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header">
            <h2>
                <span class="w-1.5 h-5 rounded-full bg-gradient-to-b from-teal-500 to-cyan-500 inline-block"></span>
                {{ __('hr_assets.create_title') }}
            </h2>
            <button onclick="closeCreateModal()" class="modal-close">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <form method="POST" action="{{ route('admin.assets.store') }}" id="createAssetForm">
            @csrf
            <div class="modal-body">
                <div class="asset-form-grid">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="asset-label" for="modal-asset-name-ar">{{ __('hr_assets.name') }} (العربية) <span class="text-red-500">*</span></label>
                            <input id="modal-asset-name-ar" name="name[ar]" value="{{ old('name.ar') }}" class="asset-input" placeholder="أدخل الاسم بالعربية" required>
                        </div>
                        <div>
                            <label class="asset-label" for="modal-asset-name-en">{{ __('hr_assets.name') }} (English) <span class="text-red-500">*</span></label>
                            <input id="modal-asset-name-en" name="name[en]" value="{{ old('name.en') }}" class="asset-input" placeholder="Enter name in English" required>
                        </div>
                    </div>
                    <div>
                        <label class="asset-label" for="modal-asset-serial">{{ __('hr_assets.serial_number') }}</label>
                        <input id="modal-asset-serial" name="serial_number" value="{{ old('serial_number') }}" class="asset-input" placeholder="{{ __('hr_assets.serial_number') }}">
                    </div>
                    <div>
                        <label class="asset-label" for="modal-asset-type">{{ __('hr_assets.asset_type') }}</label>
                        <input id="modal-asset-type" name="asset_type" value="{{ old('asset_type') }}" class="asset-input" placeholder="{{ __('hr_assets.asset_type') }}">
                    </div>
                    <div>
                        <label class="asset-label" for="modal-asset-purchase-date">{{ __('hr_assets.purchase_date') }}</label>
                        <input id="modal-asset-purchase-date" type="date" name="purchase_date" value="{{ old('purchase_date') }}" class="asset-input">
                    </div>
                    <div>
                        <label class="asset-label" for="modal-asset-warranty-expiry">{{ __('hr_assets.warranty_expiry') }}</label>
                        <input id="modal-asset-warranty-expiry" type="date" name="warranty_expiry" value="{{ old('warranty_expiry') }}" class="asset-input">
                    </div>
                    <div>
                        <label class="asset-label" for="modal-asset-location">{{ __('hr_assets.location') }}</label>
                        <input id="modal-asset-location" name="location" value="{{ old('location') }}" class="asset-input" placeholder="{{ __('hr_assets.location') }}">
                    </div>
                    <div class="full-width grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="asset-label" for="modal-asset-notes-ar">{{ __('hr_assets.notes') }} (العربية)</label>
                            <textarea id="modal-asset-notes-ar" name="notes[ar]" class="asset-input" rows="3" placeholder="ملاحظات بالعربية">{{ old('notes.ar') }}</textarea>
                        </div>
                        <div>
                            <label class="asset-label" for="modal-asset-notes-en">{{ __('hr_assets.notes') }} (English)</label>
                            <textarea id="modal-asset-notes-en" name="notes[en]" class="asset-input" rows="3" placeholder="Notes in English">{{ old('notes.en') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" onclick="closeCreateModal()" class="asset-btn asset-btn-outline">
                    <i class="fa-solid fa-xmark"></i> {{ __('messages.cancel') }}
                </button>
                <button type="submit" class="asset-btn asset-btn-primary">
                    <i class="fa-solid fa-plus"></i> {{ __('hr_assets.add_button') }}
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openCreateModal() {
        document.getElementById('createAssetModal').classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeCreateModal() {
        document.getElementById('createAssetModal').classList.remove('active');
        document.body.style.overflow = '';
    }

    document.getElementById('createAssetModal').addEventListener('click', function(e) {
        if (e.target === this) closeCreateModal();
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && document.getElementById('createAssetModal').classList.contains('active')) {
            closeCreateModal();
        }
    });
</script>
@endpush
@endsection
