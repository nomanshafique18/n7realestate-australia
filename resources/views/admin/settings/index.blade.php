@extends('admin.layouts.app')

@section('title', 'Global Settings')
@section('page_title', 'Global Settings')

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <h2 class="h4 fw-bold mb-1">Global Settings</h2>
            <p class="text-muted small mb-0">Manage general site details, contact information, and social media links.</p>
        </div>
    </div>

    <div class="admin-panel-card">
        <div class="card-body p-4">
            <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <ul class="nav nav-tabs mb-4" id="settingsTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active fw-semibold" id="general-tab" data-bs-toggle="tab" data-bs-target="#general-pane" type="button" role="tab">
                            <i class="bi bi-sliders me-1"></i>General
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-semibold" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact-pane" type="button" role="tab">
                            <i class="bi bi-telephone me-1"></i>Contact
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-semibold" id="social-tab" data-bs-toggle="tab" data-bs-target="#social-pane" type="button" role="tab">
                            <i class="bi bi-share me-1"></i>Social
                        </button>
                    </li>
                </ul>

                <div class="tab-content" id="settingsTabContent">
                    <!-- General -->
                    <div class="tab-pane fade show active" id="general-pane" role="tabpanel">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="site_title" class="form-label fw-semibold small">Site Title</label>
                                <input type="text" id="site_title" name="site_title" value="{{ old('site_title', $settings['site_title'] ?? '') }}" class="form-control @error('site_title') is-invalid @enderror" placeholder="N7 Real Estate Australia">
                                @error('site_title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label for="site_tagline" class="form-label fw-semibold small">Site Tagline</label>
                                <input type="text" id="site_tagline" name="site_tagline" value="{{ old('site_tagline', $settings['site_tagline'] ?? '') }}" class="form-control @error('site_tagline') is-invalid @enderror" placeholder="Find Your Piece Of Paradise">
                                @error('site_tagline')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12">
                                <label for="copyright_text" class="form-label fw-semibold small">Copyright Text</label>
                                <input type="text" id="copyright_text" name="copyright_text" value="{{ old('copyright_text', $settings['copyright_text'] ?? '') }}" class="form-control @error('copyright_text') is-invalid @enderror" placeholder="© N7 Real Estate Aus">
                                @error('copyright_text')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label for="site_logo_file" class="form-label fw-semibold small">Site Logo (max 5MB)</label>
                                <input type="file" id="site_logo_file" name="site_logo_file" accept="image/*" class="form-control @error('site_logo_file') is-invalid @enderror">
                                @error('site_logo_file')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                @if (! empty($settings['site_logo']))
                                    <div class="mt-2">
                                        <img src="{{ asset($settings['site_logo']) }}" alt="Site Logo" style="max-height: 44px;" class="border rounded p-1 bg-light">
                                    </div>
                                @endif
                            </div>

                            <div class="col-md-6">
                                <label for="site_favicon_file" class="form-label fw-semibold small">Site Favicon (max 2MB)</label>
                                <input type="file" id="site_favicon_file" name="site_favicon_file" accept="image/*,.ico" class="form-control @error('site_favicon_file') is-invalid @enderror">
                                @error('site_favicon_file')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                @if (! empty($settings['site_favicon']))
                                    <div class="mt-2">
                                        <img src="{{ asset($settings['site_favicon']) }}" alt="Site Favicon" style="max-height: 32px;" class="border rounded p-1 bg-light">
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Contact -->
                    <div class="tab-pane fade" id="contact-pane" role="tabpanel">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="contact_phone" class="form-label fw-semibold small">Contact Phone</label>
                                <input type="text" id="contact_phone" name="contact_phone" value="{{ old('contact_phone', $settings['contact_phone'] ?? '') }}" class="form-control @error('contact_phone') is-invalid @enderror" placeholder="+66 1300 N7 1300">
                                @error('contact_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label for="contact_email" class="form-label fw-semibold small">Contact Email</label>
                                <input type="email" id="contact_email" name="contact_email" value="{{ old('contact_email', $settings['contact_email'] ?? '') }}" class="form-control @error('contact_email') is-invalid @enderror" placeholder="info@n7realestate.com.au">
                                @error('contact_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12">
                                <label for="contact_address" class="form-label fw-semibold small">Contact Address</label>
                                <textarea id="contact_address" name="contact_address" rows="3" class="form-control @error('contact_address') is-invalid @enderror" placeholder="Suite 1, 1/2 Castro Way, Derrimut, Melbourne, Victoria, Australia 3026">{{ old('contact_address', $settings['contact_address'] ?? '') }}</textarea>
                                @error('contact_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12">
                                <label for="google_maps_url" class="form-label fw-semibold small">Google Maps URL</label>
                                <input type="url" id="google_maps_url" name="google_maps_url" value="{{ old('google_maps_url', $settings['google_maps_url'] ?? '') }}" class="form-control @error('google_maps_url') is-invalid @enderror" placeholder="https://maps.google.com/...">
                                @error('google_maps_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>

                    <!-- Social -->
                    <div class="tab-pane fade" id="social-pane" role="tabpanel">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="social_instagram" class="form-label fw-semibold small">Instagram URL</label>
                                <input type="url" id="social_instagram" name="social_instagram" value="{{ old('social_instagram', $settings['social_instagram'] ?? '') }}" class="form-control @error('social_instagram') is-invalid @enderror" placeholder="https://instagram.com/...">
                                @error('social_instagram')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label for="social_facebook" class="form-label fw-semibold small">Facebook URL</label>
                                <input type="url" id="social_facebook" name="social_facebook" value="{{ old('social_facebook', $settings['social_facebook'] ?? '') }}" class="form-control @error('social_facebook') is-invalid @enderror" placeholder="https://facebook.com/...">
                                @error('social_facebook')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label for="social_whatsapp" class="form-label fw-semibold small">WhatsApp URL</label>
                                <input type="url" id="social_whatsapp" name="social_whatsapp" value="{{ old('social_whatsapp', $settings['social_whatsapp'] ?? '') }}" class="form-control @error('social_whatsapp') is-invalid @enderror" placeholder="https://wa.me/...">
                                @error('social_whatsapp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label for="social_youtube" class="form-label fw-semibold small">YouTube URL</label>
                                <input type="url" id="social_youtube" name="social_youtube" value="{{ old('social_youtube', $settings['social_youtube'] ?? '') }}" class="form-control @error('social_youtube') is-invalid @enderror" placeholder="https://youtube.com/...">
                                @error('social_youtube')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label for="social_linkedin" class="form-label fw-semibold small">LinkedIn URL</label>
                                <input type="url" id="social_linkedin" name="social_linkedin" value="{{ old('social_linkedin', $settings['social_linkedin'] ?? '') }}" class="form-control @error('social_linkedin') is-invalid @enderror" placeholder="https://linkedin.com/...">
                                @error('social_linkedin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4 pt-2 border-top">
                    <button type="submit" class="btn btn-n7-gold rounded-pill px-4">
                        <i class="bi bi-check2-circle me-1"></i>Save Settings
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

