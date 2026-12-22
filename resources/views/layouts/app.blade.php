<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @php
        $siteSettings = \App\Models\SiteSetting::current();
        $isDetailRoute = request()->routeIs('blog.show', 'case-studies.show', 'events.detail');
        $pageSeo = \App\Models\PageSeo::forPath(request()->path());

        $defaultTitle = '247Marketing — Official WhatsApp Business API & AI Automation';
        $defaultDesc = 'Bulk campaigns, smart auto-replies, a multi-agent inbox and live analytics — the all-in-one WhatsApp Business API platform.';

        $resolvedTitle = $pageSeo?->meta_title
            ?: (trim($__env->yieldContent('title')) ?: ($title ?? $defaultTitle));
        $resolvedDesc = $pageSeo?->meta_description
            ?: (trim($__env->yieldContent('meta_description')) ?: $defaultDesc);
        $resolvedCanonical = $pageSeo?->canonical_url ?: url()->current();
        $resolvedRobots = $pageSeo?->robots ?: 'index, follow';
        $resolvedOgImage = $pageSeo?->og_image_url ?: asset('favicon.png');
        $resolvedSchemaType = $pageSeo?->schema_type ?: 'WebPage';

        $socialLinks = collect([
            $siteSettings->facebook_url ?? null,
            $siteSettings->instagram_url ?? null,
            $siteSettings->linkedin_url ?? null,
            $siteSettings->youtube_url ?? null,
            $siteSettings->twitter_url ?? null,
        ])->filter()->values()->all();

        $jsonLdGraph = [
            [
                '@type' => 'Organization',
                '@id' => url('/') . '#organization',
                'name' => '247Marketing',
                'legalName' => 'Webtual Technologies Pvt. Ltd.',
                'url' => url('/'),
                'logo' => asset('favicon.png'),
                'email' => $siteSettings->support_email ?: 'support@24x7marketing.in',
                'telephone' => $siteSettings->phone_number ?: null,
                'address' => $siteSettings->address ? [
                    '@type' => 'PostalAddress',
                    'streetAddress' => $siteSettings->address,
                    'addressCountry' => 'IN',
                ] : null,
                'sameAs' => $socialLinks ?: null,
            ],
            [
                '@type' => 'WebSite',
                '@id' => url('/') . '#website',
                'url' => url('/'),
                'name' => '247Marketing',
                'publisher' => ['@id' => url('/') . '#organization'],
            ],
        ];

        // Remove null values from Organization node
        $jsonLdGraph[0] = array_filter($jsonLdGraph[0], fn ($v) => ! is_null($v));

        if (! $isDetailRoute) {
            if ($resolvedSchemaType === 'SoftwareApplication' || request()->is('/')) {
                $jsonLdGraph[] = [
                    '@type' => 'SoftwareApplication',
                    'name' => request()->is('/') ? '247Marketing' : $resolvedTitle,
                    'applicationCategory' => 'BusinessApplication',
                    'operatingSystem' => 'Web',
                    'url' => $resolvedCanonical,
                    'description' => $resolvedDesc,
                    'publisher' => ['@id' => url('/') . '#organization'],
                ];
            } else {
                $jsonLdGraph[] = [
                    '@type' => $resolvedSchemaType,
                    'name' => $resolvedTitle,
                    'url' => $resolvedCanonical,
                    'description' => $resolvedDesc,
                    'isPartOf' => ['@id' => url('/') . '#website'],
                ];
            }
        }

        // Dynamic FAQPage JSON-LD for AEO on Home & /faqs
        if (request()->is('/') || request()->is('faqs')) {
            try {
                $faqQuery = \App\Models\Faq::active()->orderBy('sort_order');
                if (request()->is('/')) {
                    $faqQuery->where('show_on_home', true);
                }
                $schemaFaqs = $faqQuery->get();
                if ($schemaFaqs->isNotEmpty()) {
                    $jsonLdGraph[] = [
                        '@type' => 'FAQPage',
                        'mainEntity' => $schemaFaqs->map(fn ($faq) => [
                            '@type' => 'Question',
                            'name' => $faq->question,
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => trim(strip_tags($faq->answer)),
                            ],
                        ])->values()->all(),
                    ];
                }
            } catch (\Throwable) {
                // Skip if FAQs table not available
            }
        }

        $jsonLdPayload = [
            '@context' => 'https://schema.org',
            '@graph' => $jsonLdGraph,
        ];
    @endphp
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $resolvedTitle }}</title>
    <meta name="description" content="{{ $resolvedDesc }}">
    @if (! $isDetailRoute || $pageSeo)
        <meta name="robots" content="{{ $resolvedRobots }}">
        <link rel="canonical" href="{{ $resolvedCanonical }}">
        <meta property="og:site_name" content="247Marketing">
        <meta property="og:type" content="website">
        <meta property="og:title" content="{{ $resolvedTitle }}">
        <meta property="og:description" content="{{ $resolvedDesc }}">
        <meta property="og:url" content="{{ $resolvedCanonical }}">
        <meta property="og:image" content="{{ $resolvedOgImage }}">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="{{ $resolvedTitle }}">
        <meta name="twitter:description" content="{{ $resolvedDesc }}">
        <meta name="twitter:image" content="{{ $resolvedOgImage }}">
    @endif
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script type="application/ld+json">{!! json_encode($jsonLdPayload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @stack('head')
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
