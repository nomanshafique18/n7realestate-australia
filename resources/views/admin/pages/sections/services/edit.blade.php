@extends('admin.layouts.app')

@section('title', 'Edit Section Service')
@section('page_title', 'Edit Section Service')

@section('content')
    @php
        $indexUrl = $page ? route('admin.pages.sections.services.index', [$page, $section]) : route('admin.sections.services.index', $section);
        $updateUrl = $page ? route('admin.pages.sections.services.update', [$page, $section, $service]) : route('admin.sections.services.update', [$section, $service]);
    @endphp

    <div class="d-flex align-items-center justify-content-between mb-4">
        <h2 class="h4 fw-bold mb-0">Edit Service: {{ $service->title }}</h2>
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
                    <button type="submit" class="btn btn-n7-gold rounded-pill px-4">Update Service</button>
                    <a href="{{ $indexUrl }}" class="btn btn-secondary rounded-pill px-4">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection

