@extends('admin.layouts.app')

@section('title', 'Pages')
@section('page_title', 'Pages Management')

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <h2 class="h4 fw-bold mb-1">Pages</h2>
            <p class="text-muted small mb-0">Manage website pages and their unified page sections.</p>
        </div>
        <a href="{{ route('admin.pages.create') }}" class="btn btn-n7-gold rounded-pill px-4">
            <i class="bi bi-plus-lg me-1"></i>Add Page
        </a>
    </div>

    <div class="admin-panel-card">
        <div class="card-body p-3">
            <div class="table-responsive">
                <table id="pagesTable" class="table table-hover align-middle mb-0 w-100">
                    <thead class="table-light">
                        <tr>
                            <th>Order</th>
                            <th>Title</th>
                            <th>Slug</th>
                            <th>Sections</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pages as $page)
                            <tr>
                                <td class="small text-muted">{{ $page->sort_order }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $page->title }}</div>
                                    @if ($page->meta_title)
                                        <div class="text-muted" style="font-size: 11.5px;">{{ $page->meta_title }}</div>
                                    @endif
                                </td>
                                <td><code>/{{ $page->slug }}</code></td>
                                <td>
                                    <a href="{{ route('admin.pages.sections.index', $page) }}" class="badge bg-light text-dark border text-decoration-none rounded-pill px-3 py-1">
                                        <i class="bi bi-layers me-1"></i>{{ $page->sections_count }} Sections
                                    </a>
                                </td>
                                <td>
                                    @if ($page->is_active)
                                        <span class="badge bg-success-subtle text-success rounded-pill px-3">Active</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary rounded-pill px-3">Inactive</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('admin.pages.sections.index', $page) }}" class="btn btn-sm btn-dark" title="Manage Sections">
                                            <i class="bi bi-layers"></i>
                                        </a>
                                        <a href="{{ route('admin.pages.edit', $page) }}" class="btn btn-sm btn-primary" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.pages.destroy', $page) }}" method="POST" class="d-inline delete-form">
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
            $('#pagesTable').DataTable({
                order: [[0, 'asc']],
                pageLength: 10
            });

            $('.delete-form').on('submit', function (e) {
                e.preventDefault();
                const form = this;
                Swal.fire({
                    title: 'Delete this page?',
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

