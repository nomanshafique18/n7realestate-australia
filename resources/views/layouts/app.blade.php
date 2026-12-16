<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', ($siteSettings['site_title'] ?? null) ?: 'N7 Real Estate Australia')</title>

    @if (! empty($siteSettings['site_favicon']))
        <link rel="icon" href="{{ asset($siteSettings['site_favicon']) }}">
    @endif

    <!-- Google Font: Urbanist -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Custom Styles -->
    <link rel="stylesheet" href="{{ asset('front/assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('front/assets/css/responsive.css') }}">
</head>
<body>

    @include('front.partials.top-bar')
    @include('front.partials.header')

    <main>
        @yield('content')
    </main>

    @include('front.partials.footer')

    <!-- Bootstrap 5.3 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <script>
        (function () {
            const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (prefersReduced || !('IntersectionObserver' in window)) {
                return;
            }

            document.documentElement.classList.add('js-reveal-ready');

            const observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (!entry.isIntersecting) return;
                    const el = entry.target;
                    const delay = parseInt(el.getAttribute('data-delay') || '0', 10);
                    if (delay > 0) {
                        el.style.transitionDelay = delay + 'ms';
                    }
                    el.classList.add('is-visible');

                    if (el.hasAttribute('data-countup')) {
                        animateCount(el);
                    }

                    observer.unobserve(el);
                });
            }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

            document.querySelectorAll('[data-animate]').forEach(function (el) {
                observer.observe(el);
            });

            function animateCount(el) {
                const targetRaw = (el.getAttribute('data-countup') || '').trim();
                const numeric = parseInt(targetRaw.replace(/,/g, ''), 10);
                if (isNaN(numeric) || numeric <= 0) return;

                const hasComma = targetRaw.includes(',');
                const duration = 1100;
                const start = performance.now();

                function step(now) {
                    const progress = Math.min((now - start) / duration, 1);
                    const eased = 1 - Math.pow(1 - progress, 3);
                    const current = Math.round(numeric * eased);
                    el.textContent = hasComma ? current.toLocaleString('en-US') : String(current);
                    if (progress < 1) {
                        requestAnimationFrame(step);
                    } else {
                        el.textContent = targetRaw;
                    }
                }

                requestAnimationFrame(step);
            }
        })();
    </script>
</body>
</html>

