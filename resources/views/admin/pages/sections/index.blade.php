@extends('admin.layouts.app')

@section('title', $page->title . ' — Sections')
@section('page_title', $page->title . ' — Sections')

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <h2 class="h4 fw-bold mb-1">Sections for: {{ $page->title }}</h2>
            <p class="text-muted small mb-0">Manage and reorder sections scoped to <code>/{{ $page->slug }}</code>.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.pages.index') }}" class="btn btn-secondary rounded-pill px-3">
                <i class="bi bi-arrow-left me-1"></i>Back to Pages
            </a>
            <a href="{{ route('admin.pages.sections.create', $page) }}" class="btn btn-n7-gold rounded-pill px-4">
                <i class="bi bi-plus-lg me-1"></i>Add Section
            </a>
        </div>
    </div>

    <div class="admin-panel-card">
        <div class="card-body p-3">
            <div class="table-responsive">
                <table id="pageSectionsTable" class="table table-hover align-middle mb-0 w-100">
                    <thead class="table-light">
                        <tr>
                            <th>Order</th>
                            <th>Type</th>
                            <th>Title</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="sortableSectionsBody">
                        @foreach ($sections as $section)
                            <tr data-id="{{ $section->id }}">
                                <td>
                                    <div class="d-inline-flex align-items-center gap-1">
                                        <span class="badge bg-light text-dark border sort-order-badge">{{ $section->sort_order }}</span>
                                        <button type="button" class="btn btn-xs btn-secondary move-up-btn px-1 py-0" title="Move Up">
                                            <i class="bi bi-arrow-up"></i>
                                        </button>
                                        <button type="button" class="btn btn-xs btn-secondary move-down-btn px-1 py-0" title="Move Down">
                                            <i class="bi bi-arrow-down"></i>
                                        </button>
                                    </div>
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
                                        <a href="{{ route('admin.pages.sections.edit', [$page, $section]) }}" class="btn btn-sm btn-primary" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.pages.sections.destroy', [$page, $section]) }}" method="POST" class="d-inline delete-form">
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
            function persistOrder() {
                const order = [];
                $('#sortableSectionsBody tr').each(function (idx) {
                    const id = $(this).data('id');
                    if (id) {
                        order.push(id);
                        $(this).find('.sort-order-badge').text(idx + 1);
                    }
                });

                $.post('{{ route('admin.pages.sections.reorder', $page) }}', {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    order: order
                });
            }

            $(document).on('click', '.move-up-btn', function () {
                const $row = $(this).closest('tr');
                const $prev = $row.prev('tr');
                if ($prev.length) {
                    $row.insertBefore($prev);
                    persistOrder();
                }
            });

            $(document).on('click', '.move-down-btn', function () {
                const $row = $(this).closest('tr');
                const $next = $row.next('tr');
                if ($next.length) {
                    $row.insertAfter($next);
                    persistOrder();
                }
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

