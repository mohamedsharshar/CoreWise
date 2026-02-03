@extends('layouts.dashboard')

@section('title', __('ocr.title'))
@section('page_title', __('ocr.title'))

@section('content')
<livewire:ocr-processor />
@endsection
