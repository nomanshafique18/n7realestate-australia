@extends('admin.layouts.app')

@section('title', 'Section Services')
@section('page_title', 'Section Services')

@section('content')
    @php
        $backRoute = $page ? route('admin.pages.sections.index', $page) : route('admin.sections.index');
        $createRoute = $page ? route('admin.pages.sections.services.create', [$page, $section]) : route('admin.sections.services.create', $section);
    @endphp

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <h2 class="h4 fw-bold mb-1">Services for: {{ $section->title ?: $section->section_type }}</h2>
            <p class="text-muted small mb-0">Manage services scoped to section #{{ $section->id }}.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ $backRoute }}" class="btn btn-secondary rounded-pill px-3">
                <i class="bi bi-arrow-left me-1"></i>Back
            </a>
            <a href="{{ $createRoute }}" class="btn btn-n7-gold rounded-pill px-4">
                <i class="bi bi-plus-lg me-1"></i>Add Service
            </a>
        </div>
    </div>

    <div class="admin-panel-card">
        <div class="card-body p-3">
            <div class="table-responsive">
                <table id="sectionServicesTable" class="table table-hover align-middle mb-0 w-100">
                    <thead class="table-light">
                        <tr>
                            <th>Order</th>
                            <th>Title</th>
                            <th>Slug</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($services as $service)
                            @php
                                $editUrl = $page
                                    ? route('admin.pages.sections.services.edit', [$page, $section, $service])
                                    : route('admin.sections.services.edit', [$section, $service]);
                                $deleteUrl = $page
                                    ? route('admin.pages.sections.services.destroy', [$page, $section, $service])
                                    : route('admin.sections.services.destroy', [$section, $service]);
                            @endphp
                            <tr>
                                <td class="small text-muted">{{ $service->sort_order }}</td>
                                <td class="fw-semibold small">{{ $service->title }}</td>
                                <td><code>{{ $service->slug }}</code></td>
                                <td>
                                    @if ($service->is_active)
                                        <span class="badge bg-success-subtle text-success rounded-pill px-3">Active</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary rounded-pill px-3">Inactive</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ $editUrl }}" class="btn btn-sm btn-primary" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ $deleteUrl }}" method="POST" class="d-inline delete-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(function () {
            $('#sectionServicesTable').DataTable({
                order: [[0, 'asc']],
                pageLength: 10
            });

            $('.delete-form').on('submit', function (e) {
                e.preventDefault();
                const form = this;
                Swal.fire({
                    title: 'Delete this service?',
                    text: 'This action cannot be undone.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    confirmButtonText: 'Yes, delete'
                }).then(function (result) {
                    if (result.isConfirmed) form.submit();
                });
            });
        });
    </script>
@endpush

