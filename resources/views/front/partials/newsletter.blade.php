@php
    $newsletter = $newsletterSection ?? null;
    $newsletterData = is_array($newsletter?->data) ? $newsletter->data : [];

    $newsletterTitle = filled($newsletter?->title)
        ? $newsletter->title
        : "Small Details Shouldn’t Deter You.\nTransition To Your New Place Today.";

    $newsletterSubtitle = filled($newsletter?->subtitle)
        ? $newsletter->subtitle
        : 'Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium.';

    $newsletterImage = filled($newsletter?->image)
        ? asset($newsletter->image)
        : asset('front/assets/images/newsletter.png');

    $newsletterPlaceholder = ! empty($newsletterData['input_placeholder'])
        ? $newsletterData['input_placeholder']
        : 'Enter Your Email';

    $newsletterButtonText = filled($newsletter?->button_text)
        ? $newsletter->button_text
        : 'Subscribe';
@endphp

<section class="newsletter-section">
    <div class="hero-outer">
        <div class="newsletter-card" data-animate="zoom-in">
            <img
                src="{{ $newsletterImage }}"
                alt="{{ strip_tags($newsletterTitle) }}"
                class="newsletter-bg-img"
                loading="lazy"
                decoding="async"
            >
            <div class="newsletter-overlay"></div>

            <div class="newsletter-content">
                <div class="container">
                    <h2 class="newsletter-title">
                        {!! nl2br(e($newsletterTitle)) !!}
                    </h2>
                    <p class="newsletter-subtitle">
                        {{ $newsletterSubtitle }}
                    </p>

                    <form action="{{ route('newsletter.subscribe') }}" method="POST" class="newsletter-form">
                        @csrf
                        <input
                            type="email"
                            name="email"
                            class="newsletter-input"
                            placeholder="{{ $newsletterPlaceholder }}"
                            aria-label="{{ $newsletterPlaceholder }}"
                            required
                        >
                        <button type="submit" class="btn-newsletter-subscribe">
                            {{ $newsletterButtonText }}
                        </button>
                    </form>

                    @if (session('newsletter_success'))
                        <div class="mt-3 small text-white fw-medium">{{ session('newsletter_success') }}</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
