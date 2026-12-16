@php
    $fp = $featuredPropertiesSection ?? null;
    $fpData = is_array($fp?->data) ? $fp->data : [];

    $fpHeading = filled($fp?->title) ? $fp->title : 'Find your ideal living space';
    $fpButtonText = filled($fp?->button_text) ? $fp->button_text : 'View All';
    $fpButtonUrl = filled($fp?->button_url) ? $fp->button_url : '#';

    $propIndices = [];
    foreach ($fpData as $key => $val) {
        if (preg_match('/^prop(\d+)_/', (string) $key, $m)) {
            $propIndices[(int) $m[1]] = (int) $m[1];
        }
    }
    ksort($propIndices);

    $configuredProperties = [];
    foreach ($propIndices as $i) {
        $address = trim((string) ($fpData["prop{$i}_address"] ?? ''));
        $price = trim((string) ($fpData["prop{$i}_price"] ?? ''));
        $img = trim((string) ($fpData["prop{$i}_img"] ?? ''));
        $badge = trim((string) ($fpData["prop{$i}_badge"] ?? ''));

        if ($address !== '' || $price !== '' || $img !== '' || $badge !== '') {
            $rawTags = (string) ($fpData["prop{$i}_tags"] ?? 'Village Access, Family Living, Quiet Setting');
            $tags = array_values(array_filter(array_map('trim', explode(',', $rawTags))));

            $period = trim((string) ($fpData["prop{$i}_price_period"] ?? ''));
            $displayPrice = $price !== '' ? (str_starts_with($price, '$') ? $price : '$' . $price) : '$1,600 Per Week';
            if ($price !== '' && $period !== '' && ! str_contains(strtolower($displayPrice), strtolower($period))) {
                $displayPrice .= ' ' . $period;
            }

            $configuredProperties[] = [
                'badge' => ! empty($fpData["prop{$i}_badge"]) ? $fpData["prop{$i}_badge"] : 'Rent',
                'price' => $displayPrice,
                'address' => $address !== '' ? $address : '13 Salford Avenue, Balwyn, Vic 3103',
                'beds' => ! empty($fpData["prop{$i}_beds"]) ? $fpData["prop{$i}_beds"] : '5',
                'baths' => ! empty($fpData["prop{$i}_baths"]) ? $fpData["prop{$i}_baths"] : '3',
                'study' => ! empty($fpData["prop{$i}_study"]) ? $fpData["prop{$i}_study"] : '1',
                'parking' => ! empty($fpData["prop{$i}_parking"]) ? $fpData["prop{$i}_parking"] : '2',
                'type' => ! empty($fpData["prop{$i}_type"]) ? $fpData["prop{$i}_type"] : 'House',
                'tags' => array_slice($tags, 0, 3),
                'url' => ! empty($fpData["prop{$i}_url"]) ? $fpData["prop{$i}_url"] : '#',
                'image' => $img !== '' ? asset($img) : asset('front/assets/images/item.png'),
            ];
        }
    }

    if (empty($configuredProperties)) {
        for ($i = 0; $i < 6; $i++) {
            $configuredProperties[] = [
                'badge' => 'Rent',
                'price' => '$1,600 Per Week',
                'address' => '13 Salford Avenue, Balwyn, Vic 3103',
                'beds' => '5',
                'baths' => '3',
                'study' => '1',
                'parking' => '2',
                'type' => 'House',
                'tags' => ['Village Access', 'Family Living', 'Quiet Setting'],
                'url' => '#',
                'image' => asset('front/assets/images/item.png'),
            ];
        }
    }
@endphp

<section class="featured-properties-section">
    <div class="container">
        <h2 class="featured-properties-heading" data-animate="fade-up">{{ $fpHeading }}</h2>

        <div class="row gx-4 gy-5">
            @foreach ($configuredProperties as $property)
                <div class="col-md-6 col-lg-4" data-animate="fade-up" data-delay="{{ ($loop->index % 3) * 100 }}">
                    <article class="property-card">
                        <div class="property-card-media">
                            <img
                                src="{{ $property['image'] }}"
                                alt="{{ $property['address'] }}"
                                class="property-card-img"
                                loading="lazy"
                                decoding="async"
                            >

                            <span class="property-badge">{{ $property['badge'] }}</span>

                            <a href="{{ $property['url'] }}" class="btn-property-details">More Details</a>
                        </div>

                        <div class="property-card-body">
                            <div class="property-price">{{ $property['price'] }}</div>
                            <h3 class="property-address">{{ $property['address'] }}</h3>

                            <div class="property-specs">
                                <span class="property-spec-item" title="Bedrooms">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M2 4v16"/>
                                        <path d="M2 8h18a2 2 0 0 1 2 2v10"/>
                                        <path d="M2 17h20"/>
                                        <path d="M6 8v9"/>
                                    </svg>
                                    <span>{{ $property['beds'] }}</span>
                                </span>
                                <span class="property-spec-item" title="Bathrooms">
                                    <i class="bi bi-droplet"></i>
                                    <span>{{ $property['baths'] }}</span>
                                </span>
                                <span class="property-spec-item" title="Living / Study">
                                    <i class="bi bi-door-open"></i>
                                    <span>{{ $property['study'] }}</span>
                                </span>
                                <span class="property-spec-item" title="Parking">
                                    <i class="bi bi-car-front"></i>
                                    <span>{{ $property['parking'] }}</span>
                                </span>
                                <span class="property-spec-dot" aria-hidden="true">&bull;</span>
                                <span class="property-spec-type">{{ $property['type'] }}</span>
                            </div>

                            <div class="property-tags">
                                @foreach ($property['tags'] as $tag)
                                    <span>/ {{ $tag }}</span>
                                @endforeach
                            </div>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>

        <div class="text-center mt-5">
            <a href="{{ $fpButtonUrl }}" class="btn-view-all">{{ $fpButtonText }}</a>
        </div>

        <hr class="section-divider">
    </div>
</section>
