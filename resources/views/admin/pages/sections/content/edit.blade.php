@extends('admin.layouts.app')

@section('title', 'Edit Section Content')
@section('page_title', 'Edit Section Content')

@section('content')
    @php
        $indexUrl = $page ? route('admin.pages.sections.content.index', [$page, $section]) : route('admin.sections.content.index', $section);
        $updateUrl = $page ? route('admin.pages.sections.content.update', [$page, $section, $content]) : route('admin.sections.content.update', [$section, $content]);
    @endphp

    <div class="d-flex align-items-center justify-content-between mb-4">
        <h2 class="h4 fw-bold mb-0">Edit Content Item: {{ $content->title }}</h2>
        <a href="{{ $indexUrl }}" class="btn btn-secondary btn-sm rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i>Back
        </a>
    </div>

    <div class="admin-panel-card">
        <div class="card-body p-4">
            <form action="{{ $updateUrl }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('admin.services._form')

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-n7-gold rounded-pill px-4">Update Item</button>
                    <a href="{{ $indexUrl }}" class="btn btn-secondary rounded-pill px-4">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection

