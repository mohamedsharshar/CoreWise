@extends('layouts.dashboard')

@section('title', __('payroll.overtime_management'))
@section('page_title', __('payroll.payroll_management'))

@section('content')
<div class="payroll-page-wrapper">

    {{-- Navigation Tabs --}}
    @include('hr.payroll._tabs')

    {{-- Page Header --}}
    <div class="payroll-content-card">
        <div class="payroll-page-header">
            <div class="payroll-page-title-area">
                <h3 class="payroll-page-title">{{ __('payroll.overtime_management') }}</h3>
                <p class="payroll-page-breadcrumb">{{ __('payroll.payroll_management') }}</p>
            </div>
        </div>
    </div>

    {{-- Coming Soon --}}
    <div class="payroll-coming-soon-card">
        <div class="payroll-coming-soon-icon">
            <i class="fa-solid fa-clock"></i>
        </div>
        <h2 class="payroll-coming-soon-title">{{ __('payroll.overtime_management') }}</h2>
        <p class="payroll-coming-soon-text">{{ __('Coming Soon') }}</p>
        <div class="payroll-coming-soon-dots">
            <span></span><span></span><span></span>
        </div>
    </div>

</div>
@endsection

@push('styles')
<style>
    .payroll-page-wrapper {
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }

    .payroll-content-card {
        background: #ffffff;
        border-radius: 18px;
        box-shadow: 0 2px 16px rgba(0, 0, 0, 0.05);
        border: 1px solid #e8ecef;
        padding: 1.75rem;
    }

    .payroll-page-header {
        display: flex;
        flex-direction: row;
        justify-content: space-between;
        align-items: flex-start;
        gap: 1rem;
    }

    .payroll-page-title-area {
        text-align: right;
    }

    .payroll-page-title {
        font-size: 1.45rem;
        font-weight: 800;
        color: #1a202c;
        margin: 0;
        line-height: 1.3;
    }

    .payroll-page-breadcrumb {
        font-size: 0.82rem;
        color: #00838f;
        margin-top: 4px;
        font-weight: 500;
    }

    .payroll-coming-soon-card {
        background: #ffffff;
        border-radius: 18px;
        box-shadow: 0 2px 16px rgba(0, 0, 0, 0.05);
        border: 1px solid #e8ecef;
        padding: 4rem 2rem;
        text-align: center;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .payroll-coming-soon-icon {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: linear-gradient(135deg, #e0f7fa, #b2dfdb);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1.5rem;
        animation: iconPulse 2s ease-in-out infinite;
    }

    .payroll-coming-soon-icon i {
        font-size: 2.5rem;
        color: #00838f;
    }

    @keyframes iconPulse {

        0%,
        100% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.05);
        }
    }

    .payroll-coming-soon-title {
        font-size: 1.5rem;
        font-weight: 800;
        color: #1a202c;
        margin: 0 0 0.5rem;
    }

    .payroll-coming-soon-text {
        font-size: 1rem;
        color: #6b7280;
        margin: 0 0 1.5rem;
        font-weight: 500;
    }

    .payroll-coming-soon-dots {
        display: flex;
        gap: 8px;
    }

    .payroll-coming-soon-dots span {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: linear-gradient(135deg, #00838f, #26a69a);
        animation: dotBounce 1.4s ease-in-out infinite;
    }

    .payroll-coming-soon-dots span:nth-child(2) {
        animation-delay: 0.2s;
    }

    .payroll-coming-soon-dots span:nth-child(3) {
        animation-delay: 0.4s;
    }

    @keyframes dotBounce {

        0%,
        80%,
        100% {
            transform: scale(0.6);
            opacity: 0.4;
        }

        40% {
            transform: scale(1);
            opacity: 1;
        }
    }
</style>
@endpush