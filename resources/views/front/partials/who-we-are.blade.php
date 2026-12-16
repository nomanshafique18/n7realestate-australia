@php
    $whoWeAre = $whoWeAreSection ?? null;

    $whoWeAreTitle = filled($whoWeAre?->title)
        ? $whoWeAre->title
        : 'Who We Are?';

    $whoWeAreContent = filled($whoWeAre?->content)
        ? $whoWeAre->content
        : 'Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo. Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur magni dolores eos qui ratione voluptatem sequi nesciunt. Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet, consectetur, adipisci velit, sed quia non numquam eius modi tempora incidunt ut labore et dolore magnam aliquam quaerat voluptatem.';

    $whoWeAreImage = filled($whoWeAre?->image)
        ? asset($whoWeAre->image)
        : asset('front/assets/images/n7.png');
@endphp

<section class="who-we-are-section">
    <div class="container">
        <div class="row align-items-center g-4 g-lg-5">
            <div class="col-lg-6" data-animate="fade-left">
                <h2 class="who-we-are-title">{{ $whoWeAreTitle }}</h2>
                <p class="who-we-are-text">
                    {!! nl2br(e($whoWeAreContent)) !!}
                </p>
            </div>

            <div class="col-lg-6 d-flex justify-content-center justify-content-lg-end" data-animate="zoom-in" data-delay="120">
                <div class="who-we-are-card">
                    <img
                        src="{{ $whoWeAreImage }}"
                        alt="{{ $whoWeAreTitle }}"
                        class="who-we-are-img img-fluid"
                        loading="lazy"
                        decoding="async"
                    >
                </div>
            </div>
        </div>

        <hr class="section-divider">
    </div>
</section>
