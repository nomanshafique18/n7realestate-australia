@php
    $blogsSec = $blogsSection ?? null;
    $blogsData = is_array($blogsSec?->data) ? $blogsSec->data : [];

    $blogsHeading = filled($blogsSec?->title) ? $blogsSec->title : 'Our Latest Blogs & Articles';
    $blogsButtonText = filled($blogsSec?->button_text) ? $blogsSec->button_text : 'View All';
    $blogsButtonUrl = filled($blogsSec?->button_url) ? $blogsSec->button_url : '#';

    $blogIndices = [];
    foreach ($blogsData as $key => $val) {
        if (preg_match('/^blog(\d+)_/', (string) $key, $m)) {
            $blogIndices[(int) $m[1]] = (int) $m[1];
        }
    }
    ksort($blogIndices);

    $blogs = [];
    foreach ($blogIndices as $i) {
        $title = trim((string) ($blogsData["blog{$i}_title"] ?? ''));
        $badge = trim((string) ($blogsData["blog{$i}_badge"] ?? ''));
        $date = trim((string) ($blogsData["blog{$i}_date"] ?? ''));
        $img = trim((string) ($blogsData["blog{$i}_img"] ?? ''));

        if ($title !== '' || $badge !== '' || $date !== '' || $img !== '') {
            $displayDate = 'May 20th, 2026';
            if ($date !== '') {
                try {
                    $displayDate = preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)
                        ? \Carbon\Carbon::parse($date)->format('M jS, Y')
                        : $date;
                } catch (\Throwable $e) {
                    $displayDate = $date;
                }
            }

            $blogs[] = [
                'badge' => $badge !== '' ? $badge : 'Property',
                'title' => $title !== '' ? $title : 'Green Living Spaces, Eco-Friendly Innovations in Real Estate',
                'date' => $displayDate,
                'url' => ! empty($blogsData["blog{$i}_url"]) ? $blogsData["blog{$i}_url"] : '#',
                'image' => $img !== '' ? asset($img) : asset('front/assets/images/blog.png'),
            ];
        }
    }

    if (empty($blogs)) {
        for ($i = 0; $i < 3; $i++) {
            $blogs[] = [
                'badge' => 'Property',
                'title' => 'Green Living Spaces, Eco-Friendly Innovations in Real Estate',
                'date' => 'May 20th, 2026',
                'url' => '#',
                'image' => asset('front/assets/images/blog.png'),
            ];
        }
    }
@endphp

<section class="blogs-section">
    <div class="container">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4 pb-lg-2" data-animate="fade-up">
            <h2 class="blogs-heading">{{ $blogsHeading }}</h2>
            <a href="{{ $blogsButtonUrl }}" class="btn-blogs-view-all">{{ $blogsButtonText }}</a>
        </div>

        <div class="row g-4">
            @foreach ($blogs as $blog)
                <div class="col-md-6 col-lg-4" data-animate="fade-up" data-delay="{{ ($loop->index % 3) * 100 }}">
                    <a href="{{ $blog['url'] }}" class="blog-card">
                        <img
                            src="{{ $blog['image'] }}"
                            alt="{{ $blog['title'] }}"
                            class="blog-card-img"
                            loading="lazy"
                            decoding="async"
                        >
                        <div class="blog-card-overlay"></div>

                        <span class="blog-badge">{{ $blog['badge'] }}</span>

                        <div class="blog-card-content">
                            <h3 class="blog-card-title">
                                {{ $blog['title'] }}
                            </h3>
                            <div class="blog-card-date">
                                <i class="bi bi-clock"></i>
                                <span>{{ $blog['date'] }}</span>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>
