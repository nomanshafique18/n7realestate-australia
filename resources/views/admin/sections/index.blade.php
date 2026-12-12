@extends('admin.layouts.app')

@section('title', 'Page Sections')
@section('page_title', 'All Page Sections')

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <h2 class="h4 fw-bold mb-1">Unified Page Sections</h2>
            <p class="text-muted small mb-0">Filter by page (or Global) and section type, or manage child content items.</p>
        </div>
        <a href="{{ route('admin.sections.create') }}" class="btn btn-n7-gold rounded-pill px-4">
            <i class="bi bi-plus-lg me-1"></i>Add Section
        </a>
    </div>

    <!-- Filters -->
    <div class="admin-panel-card mb-4">
        <div class="card-body p-3">
            <form action="{{ route('admin.sections.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="filter_page_id" class="form-label small fw-semibold">Filter by Page</label>
                    <select id="filter_page_id" name="page_id" class="form-select form-select-sm">
                        <option value="">All Pages &amp; Global</option>
                        <option value="global" {{ request('page_id') === 'global' ? 'selected' : '' }}>Global (No Page)</option>
                        @foreach ($pages as $p)
                            <option value="{{ $p->id }}" {{ (string) request('page_id') === (string) $p->id ? 'selected' : '' }}>
                                {{ $p->title }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label for="filter_type" class="form-label small fw-semibold">Filter by Section Type</label>
                    <select id="filter_type" name="type" class="form-select form-select-sm">
                        <option value="">All Types</option>
                        @foreach ($sectionTypes as $groupLabel => $types)
                            <optgroup label="{{ $groupLabel }}">
                                @foreach ($types as $key => $label)
                                    <option value="{{ $key }}" {{ request('type') === $key ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-dark btn-sm rounded-pill px-4">Filter</button>
                    <a href="{{ route('admin.sections.index') }}" class="btn btn-secondary btn-sm rounded-pill px-3">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="admin-panel-card">
        <div class="card-body p-3">
            <div class="table-responsive">
                <table id="sectionsTable" class="table table-hover align-middle mb-0 w-100">
                    <thead class="table-light">
                        <tr>
                            <th>Order</th>
                            <th>Page</th>
                            <th>Section</th>
                            <th>Title</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($sections as $section)
                            <tr>
                                <td class="small text-muted">{{ $section->sort_order }}</td>
                                <td>
                                    @if ($section->page)
                                        <a href="{{ route('admin.pages.sections.index', $section->page) }}" class="badge bg-light text-dark border text-decoration-none">
                                            {{ $section->page->title }}
                                        </a>
                                    @else
                                        <span class="badge bg-dark-subtle text-dark">Global</span>
                                    @endif
                                </td>
                                <td><code>{{ $section->section_type }}</code></td>
                                <td class="fw-semibold small">{{ $section->title ?: '—' }}</td>
                                <td>
                                    @if ($section->is_active)
                                        <span class="badge bg-success-subtle text-success rounded-pill px-3">Active</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary rounded-pill px-3">Inactive</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('admin.sections.edit', $section) }}" class="btn btn-sm btn-primary" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.sections.destroy', $section) }}" method="POST" class="d-inline delete-form">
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
            $('#sectionsTable').DataTable({
                order: [[0, 'asc']],
                pageLength: 10
            });

            $('.delete-form').on('submit', function (e) {
                e.preventDefault();
                const form = this;
                Swal.fire({
                    title: 'Delete this section?',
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

