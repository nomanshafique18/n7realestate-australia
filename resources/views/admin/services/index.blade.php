@extends('admin.layouts.app')

@section('title', 'Services')
@section('page_title', 'Services Management')

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <h2 class="h4 fw-bold mb-1">Services</h2>
            <p class="text-muted small mb-0">Manage standalone and section-linked service items.</p>
        </div>
        <a href="{{ route('admin.services.create') }}" class="btn btn-n7-gold rounded-pill px-4">
            <i class="bi bi-plus-lg me-1"></i>Add Service
        </a>
    </div>

    <div class="admin-panel-card">
        <div class="card-body p-3">
            <div class="table-responsive">
                <table id="servicesTable" class="table table-hover align-middle mb-0 w-100">
                    <thead class="table-light">
                        <tr>
                            <th>Order</th>
                            <th>Title</th>
                            <th>Slug</th>
                            <th>Section</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($services as $service)
                            <tr>
                                <td class="small text-muted">{{ $service->sort_order }}</td>
                                <td class="fw-semibold small">{{ $service->title }}</td>
                                <td><code>{{ $service->slug }}</code></td>
                                <td class="small">
                                    @if ($service->pageSection)
                                        <span class="badge bg-light text-dark border">{{ $service->pageSection->title ?: $service->pageSection->section_type }}</span>
                                    @else
                                        <span class="text-muted">Standalone</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($service->is_active)
                                        <span class="badge bg-success-subtle text-success rounded-pill px-3">Active</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary rounded-pill px-3">Inactive</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-sm btn-primary" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.services.destroy', $service) }}" method="POST" class="d-inline delete-form">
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
            $('#servicesTable').DataTable({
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

