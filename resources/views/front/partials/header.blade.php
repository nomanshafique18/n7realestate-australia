<header class="main-header">
    <nav class="navbar navbar-expand-lg p-0">
        <div class="container">
            <!-- Brand Logo -->
            @php
                $headerLogo = ! empty($siteSettings['site_logo'])
                    ? asset($siteSettings['site_logo'])
                    : asset('front/assets/images/logo.png');
                $siteTitle = ! empty($siteSettings['site_title'])
                    ? $siteSettings['site_title']
                    : 'N7 Real Estate Australia';
            @endphp
            <a class="brand-logo" href="{{ url('/') }}">
                <img src="{{ $headerLogo }}" alt="{{ $siteTitle }}" class="brand-logo-img">
            </a>

            <!-- Mobile Toggler -->
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Navigation Links & CTA -->
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav mx-auto main-nav my-3 my-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="{{ url('/') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Buy</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Rent</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Sell</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Leased</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Contact</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Blog</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center">
                    <a href="#" class="btn-schedule">
                        <span>Schedule a Visiting</span>
                        <span class="arrow-circle">
                            <i class="bi bi-arrow-right"></i>
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </nav>
</header>

