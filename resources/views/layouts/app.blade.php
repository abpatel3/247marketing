<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@hasSection('title')@yield('title')@else{{ $title ?? '247Marketing — Official WhatsApp Business API & AI Automation' }}@endif</title>
    <meta name="description" content="@yield('meta_description', 'Bulk campaigns, smart auto-replies, a multi-agent inbox and live analytics — the all-in-one WhatsApp Business API platform.')">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">
    @stack('head')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-brand-navy antialiased selection:bg-brand-green/20 selection:text-brand-navy">
    <x-site-notice-marquee />
    <x-navbar />

    <main id="main-content">
        @yield('content')
    </main>

    <x-footer />

    <x-promo-popup />

    @stack('scripts')

    <script>
        (function () {
            if (navigator.webdriver || window.innerWidth === 0 || window.location.pathname.startsWith('/admin')) {
                return;
            }
            const sendVisit = function () {
                const payload = JSON.stringify({
                    path: window.location.pathname || '/',
                    referrer: document.referrer || '',
                    webdriver: Boolean(navigator.webdriver),
                });
                fetch('{{ route("track.visit") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                    body: payload,
                    keepalive: true,
                }).catch(function () {});
            };
            if (document.readyState === 'complete') {
                setTimeout(sendVisit, 400);
            } else {
                window.addEventListener('load', function () {
                    setTimeout(sendVisit, 400);
                });
            }
        })();
    </script>
</body>
</html>
