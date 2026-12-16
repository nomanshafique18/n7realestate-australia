@php
    $loc = $exploreLocationsSection ?? null;
    $locData = is_array($loc?->data) ? $loc->data : [];

    $locHeading = filled($loc?->title) ? $loc->title : 'Explore Properties by Location';

    $locIndices = [];
    foreach ($locData as $key => $val) {
        if (preg_match('/^loc(\d+)_/', (string) $key, $m)) {
            $locIndices[(int) $m[1]] = (int) $m[1];
        }
    }
    ksort($locIndices);

    $locations = [];
    foreach ($locIndices as $i) {
        $title = trim((string) ($locData["loc{$i}_title"] ?? ''));
        $img = trim((string) ($locData["loc{$i}_img"] ?? ''));
        $label = trim((string) ($locData["loc{$i}_label"] ?? ''));

        if ($title !== '' || $img !== '' || $label !== '') {
            $locations[] = [
                'image' => $img !== '' ? asset($img) : asset('front/assets/images/hero.png'),
                'label' => $label !== '' ? $label : '/ Location',
                'title' => $title !== '' ? $title : 'Melbourne, Australia',
                'url' => ! empty($locData["loc{$i}_url"]) ? $locData["loc{$i}_url"] : '#',
            ];
        }
    }

    if (empty($locations)) {
        $locations = [
            ['image' => asset('front/assets/images/hero.png'), 'label' => '/ Location', 'title' => 'Melbourne, Australia', 'url' => '#'],
            ['image' => asset('front/assets/images/item.png'), 'label' => '/ Location', 'title' => 'Melbourne, Australia', 'url' => '#'],
            ['image' => asset('front/assets/images/vision-1.png'), 'label' => '/ Location', 'title' => 'Melbourne, Australia', 'url' => '#'],
            ['image' => asset('front/assets/images/newsletter.png'), 'label' => '/ Location', 'title' => 'Melbourne, Australia', 'url' => '#'],
        ];
    }
@endphp

<section class="explore-locations-section">
    <div class="container">
        <h2 class="explore-locations-heading" data-animate="fade-up">{{ $locHeading }}</h2>

        <div class="row g-4">
            @foreach ($locations as $location)
                <div class="col-sm-6 col-lg-3" data-animate="fade-up" data-delay="{{ ($loop->index % 4) * 90 }}">
                    <a href="{{ $location['url'] }}" class="location-card">
                        <div class="location-card-media">
                            <img
                                src="{{ $location['image'] }}"
                                alt="{{ $location['title'] }}"
                                class="location-card-img"
                                loading="lazy"
                                decoding="async"
                            >
                        </div>
                        <div class="location-card-label">{{ $location['label'] }}</div>
                        <h3 class="location-card-title">{{ $location['title'] }}</h3>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>
