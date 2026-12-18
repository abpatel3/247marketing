@extends('layouts.app')

@section('title', $event->meta_title ?: ($event->title . ' | 247Marketing Events'))
@section('meta_description', $event->meta_description ?: $event->description)

@push('head')
    <meta name="robots" content="{{ $event->robots ?: 'index, follow' }}">
    @if ($event->meta_keywords)
        <meta name="keywords" content="{{ $event->meta_keywords }}">
    @endif
    <link rel="canonical" href="{{ $event->canonical_url ?: route('events.detail', $event->slug) }}">
    <meta property="og:type" content="article">
    <meta property="og:title" content="{{ $event->meta_title ?: $event->title }}">
    <meta property="og:description" content="{{ $event->meta_description ?: $event->description }}">
    <meta property="og:url" content="{{ $event->canonical_url ?: route('events.detail', $event->slug) }}">
    @if ($event->image_path)
        <meta property="og:image" content="{{ $event->image_url }}">
    @endif
@endpush

@section('content')
    @php
        $siteSettings = \App\Models\SiteSetting::current();
        $takeaways = collect($event->takeaways ?? [])->filter(fn ($t) => ! empty($t['title']) || ! empty($t['desc']))->values();
        $numbers = collect($event->numbers ?? [])->filter(fn ($n) => ! empty($n['value']) || ! empty($n['label']))->values();
        $gallery = collect($event->gallery_images ?? [])->filter()->values();
        $resources = collect($event->resources_items ?? [])->map(fn ($r) => trim((string) $r))->filter()->values();
    @endphp

    {{-- Section 1: Hero --}}
    <section class="help-hero-bg -mt-20 pt-36 pb-14 sm:pt-40 sm:pb-16">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-5xl text-center">
            <h1 class="text-3xl sm:text-4xl lg:text-[46px] font-extrabold leading-[1.15] tracking-tight text-[#068245]" data-aos="fade-up">
                {{ $event->title }}
            </h1>
            <p class="mx-auto mt-4 max-w-2xl text-sm sm:text-[15px] leading-relaxed text-[#2e5e71]" data-aos="fade-up" data-aos-delay="60">
                {{ $event->description }}
            </p>

            {{-- Metadata Pills --}}
            <div class="mt-6 flex flex-wrap items-center justify-center gap-2.5 text-xs font-semibold text-[#003b52]" data-aos="fade-up" data-aos-delay="100">
                <span class="inline-flex items-center gap-1.5 rounded-lg border border-[#e0e7ea] bg-white px-3 py-1.5 shadow-2xs">
                    <svg class="h-3.5 w-3.5 text-[#068245]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    {{ $event->event_date->format('F d, Y') }}
                </span>

                @if ($event->location_short)
                    <span class="inline-flex items-center gap-1.5 rounded-lg border border-[#e0e7ea] bg-white px-3 py-1.5 shadow-2xs">
                        <svg class="h-3.5 w-3.5 text-[#068245]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        {{ $event->location_short }}
                    </span>
                @endif

                @if ($event->booth_label)
                    <span class="inline-flex items-center rounded-lg border border-[#e0e7ea] bg-white px-3 py-1.5 shadow-2xs">
                        {{ $event->booth_label }}
                    </span>
                @endif

                @if ($event->visitors_badge)
                    <span class="inline-flex items-center rounded-lg border border-[#e0e7ea] bg-white px-3 py-1.5 shadow-2xs">
                        {{ $event->visitors_badge }}
                    </span>
                @endif
            </div>

            {{-- Hero Photo --}}
            @if ($event->image_path)
                <div class="mt-8 rounded-3xl overflow-hidden shadow-[0_18px_45px_rgba(0,59,82,0.08)]" data-aos="fade-up" data-aos-delay="140">
                    <img
                        src="{{ $event->image_url }}"
                        alt="{{ $event->title }}"
                        class="block w-full h-[260px] sm:h-[380px] lg:h-[440px] object-cover"
                    >
                </div>
            @endif
        </div>
    </section>

    {{-- Section 2: Main 2-Column Content + Sidebar --}}
    <section class="bg-white py-14 sm:py-16">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-5xl">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                {{-- Left Column --}}
                <div class="lg:col-span-8 space-y-10">
                    {{-- Event Overview --}}
                    @if ($event->overview || $event->description)
                        @php
                            $overviewRaw = trim((string) ($event->overview ?: $event->description));
                            $overviewIsHtml = (bool) preg_match('/<[a-z][\s\S]*>/i', $overviewRaw);
                        @endphp
                        <div>
                            <h2 class="text-xl sm:text-[22px] font-extrabold tracking-tight text-[#003b52]">
                                Event Overview
                            </h2>
                            <div class="event-overview-prose mt-3 space-y-3 text-[14.5px] leading-[1.75] text-[#2e5e71]">
                                @if ($overviewIsHtml)
                                    {!! $overviewRaw !!}
                                @else
                                    @foreach (preg_split('/\r\n\r\n|\n\n/', $overviewRaw) as $para)
                                        <p>{{ trim($para) }}</p>
                                    @endforeach
                                @endif
                            </div>
                        </div>

                        <style>
                            .event-overview-prose h2 { font-size: 1.25rem; font-weight: 800; color: #003b52; margin-top: 1.25rem; }
                            .event-overview-prose h3 { font-size: 1.075rem; font-weight: 700; color: #003b52; margin-top: 1rem; }
                            .event-overview-prose ul { list-style: disc; padding-left: 1.35rem; }
                            .event-overview-prose ol { list-style: decimal; padding-left: 1.35rem; }
                            .event-overview-prose a { color: #068245; font-weight: 600; text-decoration: underline; }
                            .event-overview-prose blockquote { border-left: 3px solid #068245; padding-left: 1rem; color: #003b52; font-style: italic; }
                            .event-overview-prose img { border-radius: 0.75rem; max-width: 100%; height: auto; margin: 0.75rem 0; }
                        </style>
                    @endif

                    {{-- 1. Three Key Takeaways (Toggleable ON/OFF + requires data) --}}
                    @if ($event->show_takeaways && $takeaways->isNotEmpty())
                        <div>
                            <h2 class="text-xl sm:text-[22px] font-extrabold tracking-tight text-[#003b52] mb-4">
                                {{ $event->takeaways_heading ?: 'Three Key Takeaways from the Showcase' }}
                            </h2>
                            <div class="space-y-3.5">
                                @foreach ($takeaways as $index => $item)
                                    <div class="flex items-start gap-4 rounded-2xl border border-[#e0e7ea] bg-white p-5 shadow-[0_2px_10px_rgba(0,59,82,0.03)]">
                                        <span class="mt-0.5 inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-[#e9f8ef] text-xs font-extrabold text-[#068245]">
                                            {{ sprintf('%02d', $index + 1) }}
                                        </span>
                                        <div>
                                            <h3 class="text-[15px] font-bold text-[#003b52]">{{ $item['title'] ?? '' }}</h3>
                                            @if (! empty($item['desc']))
                                                <p class="mt-1 text-[13.5px] leading-relaxed text-[#2e5e71]">{{ $item['desc'] }}</p>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- 2. Expo by the Numbers (Toggleable ON/OFF + requires data) --}}
                    @if ($event->show_numbers && $numbers->isNotEmpty())
                        <div>
                            <h2 class="text-xl sm:text-[22px] font-extrabold tracking-tight text-[#003b52] mb-4">
                                {{ $event->numbers_heading ?: 'Expo by the Numbers' }}
                            </h2>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                @foreach ($numbers as $num)
                                    <div class="rounded-2xl border border-[#ccefd9] bg-[#f4fbf7] p-5">
                                        <p class="text-[28px] font-extrabold leading-none text-[#068245]">{{ $num['value'] ?? '' }}</p>
                                        <p class="mt-2.5 text-[13px] font-bold text-[#003b52]">{{ $num['label'] ?? '' }}</p>
                                        @if (! empty($num['desc']))
                                            <p class="mt-1 text-[12px] leading-relaxed text-[#2e5e71]">{{ $num['desc'] }}</p>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Right Sidebar --}}
                <aside class="lg:col-span-4 space-y-5 lg:sticky lg:top-24">
                    {{-- Event Snapshot --}}
                    <div class="rounded-2xl border border-[#e0e7ea] bg-white p-5 shadow-[0_4px_16px_rgba(0,59,82,0.03)]">
                        <h3 class="text-[14px] font-extrabold text-[#003b52]">Event Snapshot</h3>
                        <dl class="mt-3.5 divide-y divide-[#e0e7ea] text-[12.5px]">
                            <div class="flex items-center justify-between gap-3 py-2.5">
                                <dt class="text-[#2e5e71]">Date</dt>
                                <dd class="font-bold text-[#003b52] text-right">{{ $event->event_date->format('F d, Y') }}</dd>
                            </div>
                            @if ($event->venue || $event->location_short)
                                <div class="flex items-start justify-between gap-4 py-2.5">
                                    <dt class="text-[#2e5e71] shrink-0">Venue</dt>
                                    <dd class="font-bold text-[#003b52] text-right">{{ $event->venue ?: $event->location_short }}</dd>
                                </div>
                            @endif
                            @if ($event->booth_label)
                                <div class="flex items-center justify-between gap-3 py-2.5">
                                    <dt class="text-[#2e5e71]">Booth</dt>
                                    <dd class="font-bold text-[#003b52] text-right">{{ $event->booth_label }}</dd>
                                </div>
                            @endif
                            @if ($event->visitors_badge)
                                <div class="flex items-center justify-between gap-3 py-2.5">
                                    <dt class="text-[#2e5e71]">Attendance</dt>
                                    <dd class="font-bold text-[#003b52] text-right">{{ $event->visitors_badge }}</dd>
                                </div>
                            @endif
                        </dl>
                    </div>

                    {{-- Resources Shared (Points Only — no links) --}}
                    @if ($event->show_resources && $resources->isNotEmpty())
                        <div class="rounded-2xl border border-[#e0e7ea] bg-white p-5 shadow-[0_4px_16px_rgba(0,59,82,0.03)]">
                            <h3 class="text-[14px] font-extrabold text-[#003b52]">
                                {{ $event->resources_heading ?: 'Resources Shared at the Booth' }}
                            </h3>
                            <ul class="mt-3 space-y-2 text-[12.5px] font-semibold">
                                @foreach ($resources as $point)
                                    <li class="flex items-center gap-2.5 rounded-xl border border-[#e0e7ea] bg-[#f8fafb] px-3.5 py-2.5 text-[#003b52]">
                                        <span class="h-2 w-2 shrink-0 rounded-full bg-[#068245]"></span>
                                        <span>{{ $point }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Missed us CTA --}}
                    <div class="rounded-2xl border border-[#b7e4c7] bg-[#e9f8ef] p-6">
                        <h3 class="text-[16px] font-extrabold text-[#003b52]">
                            {{ $event->sidebar_cta_title ?: 'Missed us at the Expo?' }}
                        </h3>
                        @if ($event->sidebar_cta_desc)
                            <p class="mt-2 text-[13px] leading-relaxed text-[#2e5e71]">
                                {{ $event->sidebar_cta_desc }}
                            </p>
                        @endif
                        <a href="{{ $event->cta_url ?: $siteSettings->book_demo_url }}" class="mt-4 inline-flex w-full items-center justify-center rounded-xl bg-[#068245] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#056d39] transition-colors">
                            {{ $event->sidebar_cta_btn ?: 'Book a 1-on-1 Demo' }}
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    {{-- 3. Photos from Booth / Event Gallery (Toggleable ON/OFF + requires photos) --}}
    @if ($event->show_gallery && $gallery->isNotEmpty())
        <section class="bg-[#f8fafb] py-14 sm:py-16 border-t border-[#e0e7ea]">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-5xl">
                <h2 class="text-2xl sm:text-[26px] font-extrabold tracking-tight text-[#003b52] mb-7">
                    {{ $event->gallery_heading ?: 'Photos from the Event' }}
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 lg:auto-rows-[190px]">
                    @foreach ($gallery as $index => $imgPath)
                        @php
                            $bentoSpan = match (true) {
                                $index === 0 => 'lg:col-span-1 lg:row-span-2',
                                $index === 1 => 'lg:col-span-2 lg:row-span-1',
                                default => 'lg:col-span-1 lg:row-span-1',
                            };
                        @endphp
                        <div class="{{ $bentoSpan }} overflow-hidden rounded-2xl border border-[#e0e7ea] bg-white shadow-2xs">
                            <img
                                src="{{ \App\Models\Event::resolveAssetUrl($imgPath) }}"
                                alt="{{ $event->title }} gallery photo {{ $index + 1 }}"
                                class="h-56 lg:h-full w-full object-cover transition-transform duration-300 hover:scale-[1.03]"
                            >
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
