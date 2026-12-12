<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') — N7 Real Estate Australia</title>

    <!-- Google Font: Urbanist -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- DataTables 1.13.7 (Bootstrap 5 theme) -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">

    <!-- Admin Styles -->
    <link rel="stylesheet" href="{{ asset('admin/assets/css/admin.css') }}">
    @stack('styles')
</head>
<body class="admin-body">
    <script>
        if (window.innerWidth >= 992 && localStorage.getItem('admin_sidebar_collapsed') === 'true') {
            document.body.classList.add('sidebar-collapsed');
        }
    </script>

    <!-- Mobile Sidebar Overlay -->
    <div id="sidebarOverlay" class="admin-sidebar-overlay"></div>

    <!-- Sidebar Navigation -->
    <aside id="adminSidebar" class="admin-sidebar" aria-label="Admin Navigation">
        <div class="admin-sidebar-header">
            <a href="{{ route('admin.dashboard') }}" class="admin-brand">
                <span class="admin-brand-mark">N7</span>
                <span class="admin-brand-text">
                    <span class="admin-brand-title">N7 REAL ESTATE</span>
                    <span class="admin-brand-sub">Australia</span>
                </span>
            </a>

            <button type="button" id="sidebarCloseBtn" class="btn btn-sm text-white-50 d-lg-none border-0 p-1" aria-label="Close sidebar">
                <i class="bi bi-x-lg fs-5"></i>
            </button>
        </div>

        <nav class="admin-sidebar-nav">
            <div class="admin-nav-label">Overview</div>
            <a href="{{ route('admin.dashboard') }}" class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2"></i>
                <span class="admin-nav-text">Dashboard</span>
            </a>

            <div class="admin-nav-label mt-2">Content &amp; Pages</div>
            <a href="{{ route('admin.pages.index') }}" class="admin-nav-link {{ request()->routeIs('admin.pages.*') || request()->routeIs('admin.sections.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-text"></i>
                <span class="admin-nav-text">Pages</span>
            </a>
            <a href="{{ route('admin.users.index') }}" class="admin-nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i>
                <span class="admin-nav-text">Users</span>
            </a>
            <a href="{{ route('admin.settings.index') }}" class="admin-nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                <i class="bi bi-gear"></i>
                <span class="admin-nav-text">Settings</span>
            </a>
        </nav>

        <div class="admin-sidebar-footer">
            <a href="{{ url('/') }}" target="_blank" rel="noopener" class="admin-nav-link mb-0">
                <i class="bi bi-box-arrow-up-right"></i>
                <span class="admin-nav-text">View Website</span>
            </a>
        </div>
    </aside>

    <!-- Main Wrapper -->
    <div class="admin-main-wrapper">
        <!-- Header -->
        <header class="admin-topbar">
            <div class="d-flex align-items-center gap-3">
                <button type="button" id="sidebarToggleBtn" class="btn-sidebar-toggle" aria-label="Toggle sidebar">
                    <i class="bi bi-list"></i>
                </button>
                <div>
                    <h1 class="h6 fw-bold mb-0">@yield('page_title', 'Dashboard')</h1>
                </div>
            </div>

            <!-- Admin Profile Dropdown -->
            <div class="dropdown">
                <button class="admin-profile-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    @if (Auth::user()?->avatar)
                        <img src="{{ asset(Auth::user()->avatar) }}" alt="{{ Auth::user()->name }}" class="admin-avatar-circle" style="object-fit: cover;">
                    @else
                        <span class="admin-avatar-circle">
                            {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                        </span>
                    @endif
                    <span class="d-none d-sm-inline">{{ Auth::user()->name ?? 'Admin' }}</span>
                </button>

                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3 mt-2">
                    <li class="px-3 py-2 border-bottom">
                        <div class="fw-semibold small">{{ Auth::user()->name ?? 'Admin' }}</div>
                        <div class="text-muted" style="font-size: 11.5px;">{{ Auth::user()->email ?? '' }}</div>
                    </li>
                    <li>
                        <a class="dropdown-item py-2 small" href="{{ route('admin.profile.edit') }}">
                            <i class="bi bi-person me-2 text-muted"></i>My Profile
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item py-2 small" href="{{ route('admin.settings.index') }}">
                            <i class="bi bi-gear me-2 text-muted"></i>Settings
                        </a>
                    </li>
                    <li><hr class="dropdown-divider my-1"></li>
                    <li>
                        <form action="{{ route('admin.logout') }}" method="POST" id="adminLogoutForm">
                            @csrf
                            <button type="submit" class="dropdown-item py-2 small text-danger">
                                <i class="bi bi-box-arrow-right me-2"></i>Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </header>

        <!-- Page Content -->
        <main class="admin-content">
            @foreach (['success' => 'success', 'error' => 'danger', 'warning' => 'warning', 'info' => 'info'] as $key => $type)
                @if (session($key))
                    <div class="alert alert-{{ $type }} alert-dismissible fade show auto-dismiss-alert rounded-3 shadow-sm border-0 mb-4" role="alert">
                        {{ session($key) }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
            @endforeach

            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="admin-footer d-flex flex-wrap align-items-center justify-content-between gap-2">
            <span>&copy; {{ date('Y') }} N7 Real Estate Australia. All rights reserved.</span>
            <span>Admin Panel</span>
        </footer>
    </div>

    <!-- jQuery 3.7.1 -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

    <!-- Bootstrap 5.3 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <!-- DataTables 1.13.7 (Bootstrap 5) -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(function () {
            const $body = $('body');
            const $sidebar = $('#adminSidebar');
            const $overlay = $('#sidebarOverlay');

            $('#sidebarToggleBtn').on('click', function () {
                if (window.innerWidth < 992) {
                    $sidebar.toggleClass('show');
                    $overlay.toggleClass('show');
                } else {
                    $body.toggleClass('sidebar-collapsed');
                    localStorage.setItem('admin_sidebar_collapsed', $body.hasClass('sidebar-collapsed'));
                }
            });

            function closeMobileDrawer() {
                $sidebar.removeClass('show');
                $overlay.removeClass('show');
            }

            $('#sidebarCloseBtn, #sidebarOverlay').on('click', closeMobileDrawer);

            // Auto-dismiss session alerts after 4 seconds
            setTimeout(function () {
                $('.auto-dismiss-alert').each(function () {
                    const alertInstance = bootstrap.Alert.getOrCreateInstance(this);
                    alertInstance.close();
                });
            }, 4000);
        });
    </script>

    @stack('scripts')
</body>
</html>

