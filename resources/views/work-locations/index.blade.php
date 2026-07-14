@extends('layouts.dashboard')

@section('title', __('إدارة نطاقات العمل'))
@section('page_title', __('إدارة نطاقات العمل (GPS)'))

@section('content')
<div class="d-page px-2 sm:px-3 py-2 space-y-4">
    <livewire:admin.work-location-manager />
</div>
@endsection
