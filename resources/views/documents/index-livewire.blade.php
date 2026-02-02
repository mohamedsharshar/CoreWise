@extends('layouts.dashboard')

@section('title', __('documents.title'))
@section('page_title', __('documents.resources_documents'))

@section('content')
<div class="container mx-auto">
    <livewire:document-manager :folderId="request()->get('folder')" />
</div>
@endsection
