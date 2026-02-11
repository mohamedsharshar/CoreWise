@extends('layouts.dashboard')

@section('title', __('documents.title'))
@section('page_title', __('documents.resources_documents'))

@section('content')
    @livewire('file-manager', ['folder' => request('folder')])
@endsection
