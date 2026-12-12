@extends('admin.layouts.app')

@section('title', 'My Profile')
@section('page_title', 'My Profile')

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <h2 class="h4 fw-bold mb-1">Admin Profile</h2>
            <p class="text-muted small mb-0">Update your account details, avatar image, and password.</p>
        </div>
    </div>

    <div class="admin-panel-card">
        <div class="card-body p-4">
            <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-4">
                    <div class="col-lg-8">
                        <h5 class="fw-bold mb-3">Account Information</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label fw-semibold small">Full Name <span class="text-danger">*</span></label>
                                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label fw-semibold small">Email Address <span class="text-danger">*</span></label>
                                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" class="form-control @error('email') is-invalid @enderror" required>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12">
                                <label for="avatar_file" class="form-label fw-semibold small">Profile Avatar (jpeg, jpg, png, webp, max 2MB)</label>
                                <input type="file" id="avatar_file" name="avatar_file" accept=".jpeg,.jpg,.png,.webp,image/*" class="form-control @error('avatar_file') is-invalid @enderror">
                                @error('avatar_file')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <hr class="my-4">

                        <h5 class="fw-bold mb-1">Change Password <span class="text-muted fw-normal small">(optional)</span></h5>
                        <p class="text-muted small mb-3">Leave blank if you do not want to change your password.</p>

                        <div class="row g-3">
                            <div class="col-md-12">
                                <label for="current_password" class="form-label fw-semibold small">Current Password</label>
                                <input type="password" id="current_password" name="current_password" class="form-control @error('current_password') is-invalid @enderror">
                                @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label for="password" class="form-label fw-semibold small">New Password (min 8 chars)</label>
                                <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror">
                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label for="password_confirmation" class="form-label fw-semibold small">Confirm New Password</label>
                                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control">
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="border rounded-4 p-4 text-center bg-light">
                            @if ($user->avatar)
                                <img src="{{ asset($user->avatar) }}" alt="{{ $user->name }}" class="rounded-circle mb-3 border" style="width: 110px; height: 110px; object-fit: cover;">
                            @else
                                <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center fw-bold fs-2" style="width: 110px; height: 110px; background-color: #1c1c1e; color: #c9a96e;">
                                    {{ strtoupper(substr($user->name ?? 'A', 0, 1)) }}
                                </div>
                            @endif
                            <div class="fw-bold">{{ $user->name }}</div>
                            <div class="text-muted small">{{ $user->email }}</div>
                        </div>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-top">
                    <button type="submit" class="btn btn-n7-gold rounded-pill px-4">
                        <i class="bi bi-check2-circle me-1"></i>Update Profile
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

