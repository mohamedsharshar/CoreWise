@extends('layouts.dashboard')

@section('page_title', __('shifts.assign_title') ?? 'تعيين شيفت')

@push('styles')
<style>
    .d-page {
        width: 100%;
    }

    .d-card {
        background: #fff;
        border-radius: 14px;
        border: 1px solid #eceaf8;
    }

    .d-card .card-header {
        padding: 16px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid #f1f5f9;
        gap: 12px;
        flex-wrap: wrap;
    }

    .d-card .card-header h3 {
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.95rem;
        font-weight: 800;
        color: #1e293b;
    }

    .d-card .card-body {
        padding: 16px 20px;
    }

    .d-badge {
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        display: inline-block;
    }

    .d-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 16px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.8rem;
        text-decoration: none;
        transition: all 0.2s;
        border: none;
        cursor: pointer;
    }

    .d-btn:hover {
        transform: translateY(-1px);
    }

    .d-btn-primary {
        background: #0b7d88;
        color: #fff;
    }

    .d-btn-primary:hover {
        background: #065f66;
        box-shadow: 0 4px 12px rgba(11, 125, 136, 0.3);
    }

    .d-btn-outline {
        background: transparent;
        color: #64748b;
        border: 1px solid #e2e8f0;
    }

    .d-btn-outline:hover {
        background: #f8fafc;
        border-color: #cbd5e1;
    }

    .d-btn-danger {
        background: #ef4444;
        color: #fff;
    }

    .d-btn-danger:hover {
        background: #dc2626;
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
    }

    .d-btn-success {
        background: #10b981;
        color: #fff;
    }

    .d-btn-success:hover {
        background: #059669;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
    }

    .d-btn-sm {
        padding: 5px 10px;
        font-size: 0.75rem;
        border-radius: 8px;
    }

    .d-btn-xs {
        padding: 3px 8px;
        font-size: 0.7rem;
        border-radius: 6px;
    }

    .d-table {
        width: 100%;
        border-collapse: collapse;
    }

    .d-table th {
        padding: 12px 14px;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #64748b;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;

        text-align: {{ app()->getLocale() == 'ar' ? 'right' : 'left' }};
    }

    .d-table th.text-center, .d-table td.text-center {
        text-align: center !important;
    }

    .d-table td {
        padding: 12px 14px;
        font-size: 0.85rem;
        color: #334155;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .d-table tr:last-child td {
        border-bottom: none;
    }

    .d-table tr:hover td {
        background: #f8fafc;
    }

    .d-empty {
        text-align: center;
        padding: 48px 20px;
        color: #94a3b8;
    }

    .d-empty-icon {
        width: 56px;
        height: 56px;
        border-radius: 14px;
        background: #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 12px;
        font-size: 24px;
        color: #cbd5e1;
    }

    .d-input {
        width: 100%;
        padding: 10px 12px;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        font-size: 0.85rem;
        color: #0f172a;
        transition: border-color 0.2s;
    }

    .d-input:focus {
        outline: none;
        border-color: #0b7d88;
        box-shadow: 0 0 0 3px rgba(11, 125, 136, 0.1);
        background: #fff;
    }

    .d-select {
        width: 100%;
        padding: 10px 12px;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        font-size: 0.85rem;
        color: #0f172a;
    }

    .d-select:focus {
        outline: none;
        border-color: #0b7d88;
        box-shadow: 0 0 0 3px rgba(11, 125, 136, 0.1);
    }

    .d-label {
        display: block;
        font-size: 0.8rem;
        font-weight: 700;
        color: #334155;
        margin-bottom: 6px;
    }

    .d-action-group {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
    }

    .modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 50;
        align-items: center;
        justify-content: center;
        padding: 1rem;
        background: rgba(15, 23, 42, 0.5);
        backdrop-filter: blur(4px);
    }

    .modal-overlay.active {
        display: flex;
    }

    /* Modal Content & Custom Scrollbar */
    .modal-content {
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 20px 60px rgba(15, 23, 42, 0.16);
        width: 100%;
        max-height: 90vh;
        overflow-y: auto;
        scrollbar-width: thin;
        scrollbar-color: rgba(11, 125, 136, 0.4) transparent;
    }

    .modal-content::-webkit-scrollbar {
        width: 6px;
    }

    .modal-content::-webkit-scrollbar-track {
        background: transparent;
        margin-block: 8px;
    }

    .modal-content::-webkit-scrollbar-thumb {
        background: rgba(11, 125, 136, 0.3);
        border-radius: 10px;
    }

    .modal-content::-webkit-scrollbar-thumb:hover {
        background: rgba(11, 125, 136, 0.6);
    }

    .modal-content::-webkit-scrollbar-button {
        display: none;
    }

    .modal-content--md {
        max-width: 640px;
    }

    .modal-header {
        padding: 20px 24px;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: space-between;
        position: sticky;
        top: 0;
        background: #fff;
        z-index: 10;
        border-top-left-radius: 18px;
        border-top-right-radius: 18px;
    }

    .modal-header h2 {
        font-size: 1.1rem;
        font-weight: 800;
        color: #1e293b;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .modal-body {
        padding: 20px 24px;
    }

    .modal-footer {
        padding: 16px 24px;
        border-top: 1px solid #f1f5f9;
        display: flex;
        justify-content: flex-end;
        gap: 8px;
        position: sticky;
        bottom: 0;
        background: #fff;
        z-index: 10;
        border-bottom-left-radius: 18px;
        border-bottom-right-radius: 18px;
    }

    .modal-close {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        border: none;
        background: #f1f5f9;
        color: #64748b;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
    }

    .modal-close:hover {
        background: #e2e8f0;
        color: #334155;
    }

    .modal-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 14px;
    }

    .modal-grid .full-width {
        grid-column: 1 / -1;
    }
</style>
@endpush

@section('content')
<div class="d-page px-2 sm:px-3 py-2 space-y-4">
    <livewire:admin.assign-shift />
</div>
@endsection
