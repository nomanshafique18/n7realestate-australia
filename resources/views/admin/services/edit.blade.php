@extends('admin.layouts.app')

@section('title', 'Edit Service')
@section('page_title', 'Edit Service')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h2 class="h4 fw-bold mb-0">Edit Service: {{ $service->title }}</h2>
        <a href="{{ route('admin.services.index') }}" class="btn btn-secondary btn-sm rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i>Back
        </a>
    </div>

    <div class="admin-panel-card">
        <div class="card-body p-4">
            <form action="{{ route('admin.services.update', $service) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('admin.services._form')

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-n7-gold rounded-pill px-4">Update Service</button>
                    <a href="{{ route('admin.services.index') }}" class="btn btn-secondary rounded-pill px-4">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection

