@extends('admin.layouts.app')

@section('title', 'Edit Section — ' . $page->title)
@section('page_title', 'Edit Section — ' . $page->title)

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h2 class="h4 fw-bold mb-0">Edit Section: {{ $section->title ?: $section->section_type }}</h2>
        <a href="{{ route('admin.pages.sections.index', $page) }}" class="btn btn-secondary btn-sm rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i>Back
        </a>
    </div>

    <div class="admin-panel-card">
        <div class="card-body p-4">
            <form action="{{ route('admin.pages.sections.update', [$page, $section]) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('admin.sections._form')

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-n7-gold rounded-pill px-4">Update Section</button>
                    <a href="{{ route('admin.pages.sections.index', $page) }}" class="btn btn-secondary rounded-pill px-4">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection

