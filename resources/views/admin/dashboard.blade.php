@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
    <!-- Welcome Banner -->
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <h2 class="h4 fw-bold mb-1">Welcome back, {{ Auth::user()->name ?? 'Admin' }}</h2>
            <p class="text-muted small mb-0">Overview of N7 Real Estate Australia properties, locations, blogs, and frontend sections.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ url('/') }}" target="_blank" rel="noopener" class="btn btn-dark btn-sm rounded-pill px-3">
                <i class="bi bi-globe me-1"></i>View Live Site
            </a>
        </div>
    </div>

    <!-- KPI Cards (synced with frontend stats & sections) -->
    <div class="row g-4 mb-4">
        @foreach ($stats as $stat)
            <div class="col-sm-6 col-xl-3">
                <div class="admin-stat-card d-flex align-items-center justify-content-between gap-3">
                    <div>
                        <div class="text-muted small mb-1">{{ $stat['label'] }}</div>
                        <div class="fs-3 fw-bold lh-1 mb-1">{{ $stat['value'] }}</div>
                        <div class="text-muted" style="font-size: 12px;">{{ $stat['subtext'] }}</div>
                    </div>
                    <div class="admin-stat-icon {{ $stat['accent'] }}">
                        <i class="bi {{ $stat['icon'] }}"></i>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-4">
        <!-- Recent Properties Table -->
        <div class="col-lg-8">
            <div class="admin-panel-card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h3 class="h6 fw-bold mb-0">Featured Properties</h3>
                    <span class="badge bg-light text-dark border rounded-pill px-3 py-1">Frontend Preview</span>
                </div>
                <div class="card-body p-3">
                    <div class="table-responsive">
                        <table id="recentPropertiesTable" class="table table-hover align-middle mb-0 w-100">
                            <thead class="table-light">
                                <tr>
                                    <th>Property</th>
                                    <th>Category</th>
                                    <th>Price</th>
                                    <th>Specs</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($recentProperties as $property)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold small">{{ $property['title'] }}</div>
                                            <div class="text-muted" style="font-size: 11.5px;">{{ $property['type'] }}</div>
                                        </td>
                                        <td><span class="badge bg-light text-dark border">{{ $property['category'] }}</span></td>
                                        <td class="small fw-semibold">{{ $property['price'] }}</td>
                                        <td class="small text-muted">{{ $property['specs'] }}</td>
                                        <td>
                                            @if ($property['status'] === 'Published')
                                                <span class="badge bg-success-subtle text-success rounded-pill px-3">Published</span>
                                            @else
                                                <span class="badge bg-secondary-subtle text-secondary rounded-pill px-3">Draft</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Frontend Sections Status -->
        <div class="col-lg-4">
            <div class="admin-panel-card h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h3 class="h6 fw-bold mb-0">Home Page Sections</h3>
                    <span class="text-muted small">{{ count($frontendSections) }} active</span>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @foreach ($frontendSections as $section)
                            <li class="list-group-item d-flex align-items-center justify-content-between px-3 py-2">
                                <span class="small fw-medium">{{ $section['name'] }}</span>
                                <span class="badge bg-success-subtle text-success rounded-pill" style="font-size: 11px;">
                                    {{ $section['status'] }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(function () {
            $('#recentPropertiesTable').DataTable({
                pageLength: 5,
                lengthChange: false,
                ordering: true,
                language: {
                    search: '',
                    searchPlaceholder: 'Search properties...'
                }
            });
        });
    </script>
@endpush

