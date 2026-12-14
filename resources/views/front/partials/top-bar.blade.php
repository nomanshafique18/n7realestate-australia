@php
    $topPhone = ! empty($siteSettings['contact_phone']) ? $siteSettings['contact_phone'] : '+66 859 5689';
    $topEmail = ! empty($siteSettings['contact_email']) ? $siteSettings['contact_email'] : 'info@n7realestate.com.au';
    $rawAddress = ! empty($siteSettings['contact_address']) ? $siteSettings['contact_address'] : 'Melbourne, Australia';

    $addressParts = array_values(array_filter(array_map(
        fn ($part) => trim(preg_replace('/\s*\d{4,}$/', '', trim($part))),
        preg_split('/[,\r\n]+/', $rawAddress) ?: []
    )));

    $auStates = ['victoria', 'vic', 'new south wales', 'nsw', 'queensland', 'qld', 'western australia', 'wa', 'south australia', 'sa', 'tasmania', 'tas', 'act', 'nt'];
    $count = count($addressParts);

    if ($count >= 3 && in_array(strtolower($addressParts[$count - 2]), $auStates, true)) {
        $topAddress = $addressParts[$count - 3] . ', ' . $addressParts[$count - 1];
    } elseif ($count >= 2) {
        $topAddress = $addressParts[$count - 2] . ', ' . $addressParts[$count - 1];
    } else {
        $topAddress = $addressParts[0] ?? 'Melbourne, Australia';
    }

    $topSocials = [
        ['key' => 'social_instagram', 'icon' => 'bi-instagram', 'label' => 'Instagram'],
        ['key' => 'social_facebook', 'icon' => 'bi-facebook', 'label' => 'Facebook'],
        ['key' => 'social_linkedin', 'icon' => 'bi-linkedin', 'label' => 'LinkedIn'],
    ];
@endphp

<div class="top-bar">
    <div class="container">
        <div class="d-flex flex-column flex-lg-row align-items-center justify-content-between gap-2">
            <!-- Left: Contact Information -->
            <div class="top-bar-contact justify-content-center justify-content-lg-start">
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $topPhone) }}">T: {{ $topPhone }}</a>
                <span class="top-bar-divider">|</span>
                <a href="mailto:{{ $topEmail }}">E: {{ $topEmail }}</a>
                <span class="top-bar-divider d-none d-sm-inline">|</span>
                <span class="contact-item d-none d-sm-inline">A: {{ $topAddress }}</span>
            </div>

            <!-- Right: Socials, Search, Language -->
            <div class="d-flex flex-wrap align-items-center justify-content-center gap-3">
                <div class="top-bar-socials">
                    @foreach ($topSocials as $social)
                        @php $url = ! empty($siteSettings[$social['key']]) ? $siteSettings[$social['key']] : '#'; @endphp
                        <a
                            href="{{ $url }}"
                            @if ($url !== '#') target="_blank" rel="noopener" @endif
                            class="top-bar-social-link"
                            aria-label="{{ $social['label'] }}"
                        >
                            <i class="bi {{ $social['icon'] }}"></i>
                        </a>
                    @endforeach
                </div>

                <form action="#" method="GET" class="top-bar-search">
                    <input type="search" name="q" placeholder="Search..." aria-label="Search">
                    <button type="submit" aria-label="Submit search">
                        <i class="bi bi-search"></i>
                    </button>
                </form>

                <div class="dropdown top-bar-lang">
                    <button class="btn btn-lang dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <svg width="16" height="11" viewBox="0 0 16 11" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <rect width="16" height="11" rx="1.5" fill="#012169"/>
                            <path d="M0 0L7 5.5M7 0L0 5.5" stroke="#FFFFFF" stroke-width="0.9"/>
                            <path d="M3.5 0V5.5M0 2.75H7" stroke="#FFFFFF" stroke-width="1.5"/>
                            <path d="M3.5 0V5.5M0 2.75H7" stroke="#C8102E" stroke-width="0.9"/>
                            <circle cx="11.5" cy="3.2" r="0.7" fill="#FFFFFF"/>
                            <circle cx="13.5" cy="5" r="0.6" fill="#FFFFFF"/>
                            <circle cx="11.5" cy="7.5" r="0.8" fill="#FFFFFF"/>
                            <circle cx="3.5" cy="8.2" r="0.9" fill="#FFFFFF"/>
                        </svg>
                        <span>English</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark">
                        <li><a class="dropdown-item active" href="#">English</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
