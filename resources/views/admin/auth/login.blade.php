<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Login — N7 Real Estate Australia</title>

    <!-- Google Font: Urbanist -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Admin Styles -->
    <link rel="stylesheet" href="{{ asset('admin/assets/css/admin.css') }}">
</head>
<body class="admin-login-page">
    <div class="admin-login-card">
        <div class="text-center mb-4">
            <img src="{{ asset('front/assets/images/logo.png') }}" alt="N7 Real Estate Australia" class="mb-3" style="height: 38px;">
            <h1 class="h4 fw-bold mb-1">Admin Sign In</h1>
            <p class="text-muted small mb-0">Enter your credentials to access the dashboard</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show auto-dismiss-alert rounded-3 small" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger rounded-3 small" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login') }}" method="POST" id="adminLoginForm">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label small fw-semibold">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted">
                        <i class="bi bi-envelope"></i>
                    </span>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="form-control border-start-0 @error('email') is-invalid @enderror"
                        placeholder="admin@n7realestate.com.au"
                        required
                        autofocus
                    >
                </div>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label small fw-semibold">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted">
                        <i class="bi bi-lock"></i>
                    </span>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control border-start-0 border-end-0 @error('password') is-invalid @enderror"
                        placeholder="Enter password"
                        required
                    >
                    <button type="button" class="input-group-text bg-light border-start-0 text-muted" id="togglePasswordBtn" aria-label="Toggle password visibility">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>

            <div class="d-flex align-items-center justify-content-between mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label small text-muted" for="remember">
                        Remember me
                    </label>
                </div>
            </div>

            <button type="submit" class="btn btn-n7-gold w-100 rounded-pill py-2">
                Sign In
            </button>
        </form>

        <div class="text-center mt-4 pt-2 border-top">
            <a href="{{ url('/') }}" class="text-decoration-none small text-muted">
                <i class="bi bi-arrow-left me-1"></i>Back to Website
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script>
        (function () {
            const emailInput = document.getElementById('email');
            const rememberCheck = document.getElementById('remember');
            const loginForm = document.getElementById('adminLoginForm');

            if (emailInput && rememberCheck) {
                if (!emailInput.value && localStorage.getItem('admin_login_remember') === 'true') {
                    const savedEmail = localStorage.getItem('admin_login_email');
                    if (savedEmail) {
                        emailInput.value = savedEmail;
                        rememberCheck.checked = true;
                    }
                }

                loginForm?.addEventListener('submit', function () {
                    if (rememberCheck.checked && emailInput.value.trim() !== '') {
                        localStorage.setItem('admin_login_email', emailInput.value.trim());
                        localStorage.setItem('admin_login_remember', 'true');
                    } else {
                        localStorage.removeItem('admin_login_email');
                        localStorage.removeItem('admin_login_remember');
                    }
                });
            }
        })();

        document.getElementById('togglePasswordBtn')?.addEventListener('click', function () {
            const input = document.getElementById('password');
            const icon = this.querySelector('i');
            if (!input || !icon) return;
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            icon.className = isPassword ? 'bi bi-eye-slash' : 'bi bi-eye';
        });

        setTimeout(function () {
            document.querySelectorAll('.auto-dismiss-alert').forEach(function (el) {
                bootstrap.Alert.getOrCreateInstance(el).close();
            });
        }, 4000);
    </script>
</body>
</html>

