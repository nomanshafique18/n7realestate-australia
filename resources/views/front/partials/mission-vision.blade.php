@php
    $mv = $missionVisionSection ?? null;
    $mvData = is_array($mv?->data) ? $mv->data : [];

    $missionTitle = ! empty($mvData['mission_title']) ? $mvData['mission_title'] : 'Our Mission';
    $missionText = ! empty($mvData['mission_text'])
        ? $mvData['mission_text']
        : 'Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo.';

    $visionTitle = ! empty($mvData['vision_title']) ? $mvData['vision_title'] : 'Our Vision';
    $visionText = ! empty($mvData['vision_text'])
        ? $mvData['vision_text']
        : 'Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo.';

    $rawDisplayTitle = filled($mv?->title)
        ? $mv->title
        : 'From humble beginnings to [cherished memories,] our properties are the backdrop to your story.';

    $formattedDisplayTitle = preg_replace(
        '/\[([^\]]+)\]/',
        '<span class="text-gold">$1</span>',
        nl2br(e($rawDisplayTitle))
    );

    $mvButtonText = filled($mv?->button_text) ? $mv->button_text : 'Read More';
    $mvButtonUrl = filled($mv?->button_url) ? $mv->button_url : '#';

    $mvPrimaryImage = filled($mv?->image)
        ? asset($mv->image)
        : asset('front/assets/images/vision-1.png');

    $mvSecondaryImage = filled($mv?->thumbnail)
        ? asset($mv->thumbnail)
        : asset('front/assets/images/vision-2.png');

    $mvVideoUrl = filled($mv?->video) ? asset($mv->video) : null;
@endphp

<section class="mission-vision-section">
    <div class="container">
        <!-- Top Row: Mission & Vision + Headline -->
        <div class="row align-items-start g-4 g-lg-5">
            <div class="col-lg-5" data-animate="fade-up">
                <div class="mb-4 pb-lg-2">
                    <h2 class="mv-heading">{{ $missionTitle }}</h2>
                    <p class="mv-text">
                        {!! nl2br(e($missionText)) !!}
                    </p>
                </div>

                <div>
                    <h2 class="mv-heading">{{ $visionTitle }}</h2>
                    <p class="mv-text">
                        {!! nl2br(e($visionText)) !!}
                    </p>
                </div>
            </div>

            <div class="col-lg-7" data-animate="fade-up" data-delay="120">
                <h2 class="mv-display-title">
                    {!! $formattedDisplayTitle !!}
                </h2>

                <a href="{{ $mvButtonUrl }}" class="btn-mv-readmore">
                    {{ $mvButtonText }}
                </a>
            </div>
        </div>

        <!-- Bottom Row: Video Card & Cutout Property Card -->
        <div class="row g-4 mt-4 pt-lg-2 align-items-stretch">
            <div class="col-lg-7" data-animate="zoom-in">
                <div class="mv-video-card">
                    <img
                        src="{{ $mvPrimaryImage }}"
                        alt="N7 Real Estate Interior"
                        class="mv-video-img"
                        loading="lazy"
                        decoding="async"
                    >
                    <div class="mv-video-overlay"></div>

                    <button
                        type="button"
                        class="mv-play-trigger"
                        data-bs-toggle="modal"
                        data-bs-target="#visionVideoModal"
                        aria-label="Play Video"
                    >
                        <span class="mv-play-ring">
                            <span class="mv-play-circle">
                                <i class="bi bi-play-fill"></i>
                            </span>
                        </span>
                        <span class="mv-play-label">/ Play Video</span>
                    </button>
                </div>
            </div>

            <div class="col-lg-5" data-animate="zoom-in" data-delay="150">
                <div class="mv-cutout-card">
                    <div class="mv-cutout-bg"></div>
                    <img
                        src="{{ $mvSecondaryImage }}"
                        alt="Modern Australian Architecture"
                        class="mv-cutout-img"
                        loading="lazy"
                        decoding="async"
                    >
                </div>
            </div>
        </div>

        <hr class="section-divider">
    </div>
</section>

<!-- Video Modal -->
<div class="modal fade" id="visionVideoModal" tabindex="-1" aria-labelledby="visionVideoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-dark border-0 rounded-4 overflow-hidden">
            <div class="modal-header border-0">
                <h5 class="modal-title text-white" id="visionVideoModalLabel">N7 Real Estate Australia</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="ratio ratio-16x9 bg-black d-flex align-items-center justify-content-center text-white-50">
                    @if ($mvVideoUrl)
                        <video controls class="w-100 h-100">
                            <source src="{{ $mvVideoUrl }}">
                            Your browser does not support the video tag.
                        </video>
                    @else
                        <div class="d-flex flex-column align-items-center justify-content-center p-4 text-center">
                            <i class="bi bi-play-circle fs-1 mb-2 text-white"></i>
                            <p class="mb-0">Property showcase video will play here.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
