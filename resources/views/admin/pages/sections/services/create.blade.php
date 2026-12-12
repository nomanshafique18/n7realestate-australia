@extends('admin.layouts.app')

@section('title', 'Add Section Service')
@section('page_title', 'Add Section Service')

@section('content')
    @php
        $indexUrl = $page ? route('admin.pages.sections.services.index', [$page, $section]) : route('admin.sections.services.index', $section);
        $storeUrl = $page ? route('admin.pages.sections.services.store', [$page, $section]) : route('admin.sections.services.store', $section);
    @endphp

    <div class="d-flex align-items-center justify-content-between mb-4">
        <h2 class="h4 fw-bold mb-0">Add Service</h2>
        <a href="{{ $indexUrl }}" class="btn btn-secondary btn-sm rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i>Back
        </a>
    </div>

    <div class="admin-panel-card">
        <div class="card-body p-4">
            <form action="{{ $storeUrl }}" method="POST" enctype="multipart/form-data">
                @csrf
                @include('admin.services._form')

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-n7-gold rounded-pill px-4">Save Service</button>
                    <a href="{{ $indexUrl }}" class="btn btn-secondary rounded-pill px-4">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection

