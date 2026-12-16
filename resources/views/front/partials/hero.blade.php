@php
    $hero = $heroSection ?? null;
    $heroData = is_array($hero?->data) ? $hero->data : [];

    $rawHeroTitle = filled($hero?->title)
        ? $hero->title
        : "Find Your Piece Of\n[Paradise] In Every Property";

    $formattedHeroTitle = preg_replace(
        '/\[([^\]]+)\]/',
        '<span class="text-gold">$1</span>',
        nl2br(e($rawHeroTitle))
    );

    $heroDescription = filled($hero?->content)
        ? $hero->content
        : 'Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam,';

    $heroImage = filled($hero?->image)
        ? asset($hero->image)
        : asset('front/assets/images/hero.png');

    $primaryBtnText = filled($hero?->button_text) ? $hero->button_text : 'Get Started';
    $primaryBtnUrl = filled($hero?->button_url) ? $hero->button_url : '#';

    $secondaryBtnText = ! empty($heroData['secondary_button_text']) ? $heroData['secondary_button_text'] : 'Upcoming Events';
    $secondaryBtnUrl = ! empty($heroData['secondary_button_url']) ? $heroData['secondary_button_url'] : '#';
@endphp

<section class="hero-wrapper">
    <div class="hero-outer">
        <div class="hero-card">
            <img
                src="{{ $heroImage }}"
                alt="{{ strip_tags($formattedHeroTitle) }}"
                class="hero-bg-img"
            >
            <div class="hero-overlay"></div>

            <div class="hero-content">
                <div class="container">
                    <div class="row align-items-end g-4">
                        <div class="col-sm-12 col-md-10 col-lg-8 col-xl-6">
                            <h1 class="hero-title">
                                {!! $formattedHeroTitle !!}
                            </h1>
                            <p class="hero-subtitle">
                                {{ $heroDescription }}
                            </p>

                            <div class="d-flex flex-wrap align-items-center gap-3 hero-actions-animate">
                                <a href="{{ $primaryBtnUrl }}" class="btn-hero-primary">
                                    <span>{{ $primaryBtnText }}</span>
                                    <span class="arrow-circle">
                                        <i class="bi bi-arrow-right"></i>
                                    </span>
                                </a>

                                <a href="{{ $secondaryBtnUrl }}" class="btn-hero-outline">
                                    <span>{{ $secondaryBtnText }}</span>
                                    <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-4 col-xl-6">
                            <div class="d-flex justify-content-end">
                                <a href="#explore" class="hero-scroll-indicator">
                                    <span class="hero-scroll-text">Scroll to<br>explore</span>
                                    <span class="hero-scroll-pill">
                                        <span class="hero-scroll-dot"></span>
                                    </span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
