@php
    $testi = $testimonialsSection ?? null;
    $testiData = is_array($testi?->data) ? $testi->data : [];

    $testiHeading = filled($testi?->title) ? $testi->title : 'What Our Clients Say';
    $testiSubtitle = filled($testi?->subtitle)
        ? $testi->subtitle
        : 'Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo.';

    $testiIndices = [];
    foreach ($testiData as $key => $val) {
        if (preg_match('/^testi(\d+)_/', (string) $key, $m)) {
            $testiIndices[(int) $m[1]] = (int) $m[1];
        }
    }
    ksort($testiIndices);

    $testimonials = [];
    foreach ($testiIndices as $i) {
        $quote = trim((string) ($testiData["testi{$i}_quote"] ?? ''));
        $name = trim((string) ($testiData["testi{$i}_name"] ?? ''));
        $role = trim((string) ($testiData["testi{$i}_role"] ?? ''));
        $img = trim((string) ($testiData["testi{$i}_img"] ?? ''));

        if ($quote !== '' || $name !== '' || $role !== '' || $img !== '') {
            $displayName = $name !== '' ? $name : 'Client';
            $words = preg_split('/\s+/', $displayName) ?: [];
            $initials = strtoupper(substr($words[0] ?? 'C', 0, 1) . substr($words[1] ?? '', 0, 1));

            $testimonials[] = [
                'quote' => $quote !== '' ? $quote : '“Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium.”',
                'name' => $displayName,
                'role' => $role !== '' ? $role : 'Verified Client',
                'initials' => $initials,
                'image' => $img !== '' ? asset($img) : null,
            ];
        }
    }

    if (empty($testimonials)) {
        $testimonials = [
            [
                'quote' => '“N7 Real Estate made purchasing our family home in Balwyn effortless. Their local market knowledge and transparent guidance stood out from day one.”',
                'name' => 'Emma Rodriguez',
                'role' => 'CEO Mango Studio',
                'initials' => 'ER',
                'image' => null,
            ],
            [
                'quote' => '“From property appraisal to final settlement, the team handled every detail professionally and achieved a result above our expectations.”',
                'name' => 'Daniel Cooper',
                'role' => 'Homeowner, Canterbury',
                'initials' => 'DC',
                'image' => null,
            ],
            [
                'quote' => '“Responsive, honest, and proactive property managers. Our investment property in Derrimut was leased within the first week.”',
                'name' => 'Priya Nair',
                'role' => 'Property Investor',
                'initials' => 'PN',
                'image' => null,
            ],
            [
                'quote' => '“Clear communication and genuine care throughout our relocation to Melbourne. We couldn’t be happier with our new home.”',
                'name' => 'Oliver Bennett',
                'role' => 'Home Buyer, Doncaster',
                'initials' => 'OB',
                'image' => null,
            ],
            [
                'quote' => '“Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo.”',
                'name' => 'James Mitchell',
                'role' => 'Property Investor',
                'initials' => 'JM',
                'image' => null,
            ],
            [
                'quote' => '“Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo.”',
                'name' => 'Sophia Chen',
                'role' => 'Homeowner, Balwyn',
                'initials' => 'SC',
                'image' => null,
            ],
        ];
    }
@endphp

<section class="testimonials-section">
    <div class="container">
        <div class="text-center" data-animate="fade-up">
            <h2 class="testimonials-heading">{{ $testiHeading }}</h2>
            <p class="testimonials-subtitle">
                {{ $testiSubtitle }}
            </p>
        </div>

        <div class="testimonials-viewport" data-animate="fade-up" data-delay="120">
            <div class="testimonials-track" id="testimonialsTrack">
                @foreach ($testimonials as $item)
                    <div class="testimonial-slide">
                        <article class="testimonial-card">
                            <p class="testimonial-quote">{{ $item['quote'] }}</p>

                            <div class="testimonial-author">
                                @if (! empty($item['image']))
                                    <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="testimonial-avatar" style="object-fit: cover;" loading="lazy" decoding="async">
                                @else
                                    <span class="testimonial-avatar" aria-hidden="true">{{ $item['initials'] }}</span>
                                @endif
                                <div>
                                    <div class="testimonial-name">{{ $item['name'] }}</div>
                                    <div class="testimonial-role">{{ $item['role'] }}</div>
                                </div>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="testimonials-nav">
            <button type="button" class="btn-testimonial-nav" id="testimonialPrev" aria-label="Previous testimonial">
                <i class="bi bi-chevron-left"></i>
            </button>
            <button type="button" class="btn-testimonial-nav" id="testimonialNext" aria-label="Next testimonial">
                <i class="bi bi-chevron-right"></i>
            </button>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const track = document.getElementById('testimonialsTrack');
        const prevBtn = document.getElementById('testimonialPrev');
        const nextBtn = document.getElementById('testimonialNext');
        if (!track || !prevBtn || !nextBtn) return;

        let index = 0;

        function getVisibleCount() {
            if (window.innerWidth < 576) return 1;
            if (window.innerWidth < 992) return 2;
            return 4;
        }

        function updateSlider() {
            const slides = track.children;
            const visible = getVisibleCount();
            const maxIndex = Math.max(0, slides.length - visible);
            if (index > maxIndex) index = maxIndex;
            if (index < 0) index = 0;

            const slideWidth = slides[0] ? slides[0].getBoundingClientRect().width : 0;
            const gap = 24;
            track.style.transform = `translateX(-${index * (slideWidth + gap)}px)`;

            prevBtn.disabled = index === 0;
            nextBtn.disabled = index >= maxIndex;
        }

        prevBtn.addEventListener('click', function () {
            index--;
            updateSlider();
        });

        nextBtn.addEventListener('click', function () {
            index++;
            updateSlider();
        });

        window.addEventListener('resize', updateSlider);
        updateSlider();
    });
</script>
