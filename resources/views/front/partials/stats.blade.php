@php
    $statsData = is_array($statsSection?->data ?? null) ? $statsSection->data : [];

    $defaultStats = [
        1 => ['value' => '350+', 'label' => 'Luxury Properties'],
        2 => ['value' => '2,859+', 'label' => 'Satisfied Customers'],
        3 => ['value' => '20+', 'label' => 'Years Of Development'],
        4 => ['value' => '190+', 'label' => 'Unit Locations'],
    ];

    $statItems = [];
    for ($i = 1; $i <= 4; $i++) {
        $rawVal = ! empty($statsData["stat{$i}_value"]) ? trim((string) $statsData["stat{$i}_value"]) : $defaultStats[$i]['value'];
        $label = ! empty($statsData["stat{$i}_label"]) ? $statsData["stat{$i}_label"] : $defaultStats[$i]['label'];

        $statItems[] = [
            'number' => rtrim($rawVal, '+'),
            'label' => $label,
        ];
    }
@endphp

<section class="stats-section">
    <div class="container">
        <div class="row text-center g-4">
            @foreach ($statItems as $item)
                <div class="col-6 col-lg-3" data-animate="fade-up" data-delay="{{ $loop->index * 90 }}">
                    <div class="stat-item">
                        <div class="stat-number">
                            <span data-animate="fade-up" data-countup="{{ $item['number'] }}">{{ $item['number'] }}</span><sup class="stat-plus">+</sup>
                        </div>
                        <div class="stat-label">{{ $item['label'] }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
