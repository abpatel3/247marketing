@extends('layouts.app')

@section('title', 'Events - Workshops, Webinars & Expos | 247Marketing')

@section('content')
    @php
        $upcomingEvents = \App\Models\Event::active()
            ->where('status_type', 'upcoming')
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->orderBy('event_date')
            ->get();

        $pastEvents = \App\Models\Event::active()
            ->where('status_type', 'past')
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->orderByDesc('event_date')
            ->get();

        $featuredUpcoming = $upcomingEvents->firstWhere('is_featured', true) ?? $upcomingEvents->first();
        $gridUpcoming = $featuredUpcoming
            ? $upcomingEvents->where('id', '!=', $featuredUpcoming->id)->values()
            : collect();

        $featuredPast = $pastEvents->where('is_featured', true)->values();
        $gridPast = $pastEvents->where('is_featured', false)->values();
    @endphp

    {{-- Section 1: Hero Banner --}}
    <section class="help-hero-bg -mt-20 pt-36 pb-14 sm:pt-40 sm:pb-16">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="mx-auto max-w-3xl text-3xl sm:text-4xl lg:text-[44px] font-extrabold leading-[1.16] tracking-tight text-brand-navy" data-aos="fade-up">
                Connect, learn &amp; grow with <span class="text-brand-dark-green">24/7<br class="hidden sm:inline"> Marketing Events.</span>
            </h1>
            <p class="mx-auto mt-4 max-w-xl text-sm sm:text-[15px] leading-relaxed text-brand-navy-muted" data-aos="fade-up" data-aos-delay="80">
                Join live product workshops, WhatsApp Business API masterclasses, and industry expos&mdash;or explore highlights from our past sessions.
            </p>

            <div class="mt-7 inline-flex items-center rounded-xl border border-brand-border bg-white p-1 shadow-[0_2px_10px_rgba(0,59,82,0.04)]" role="tablist" aria-label="Filter events">
                <button
                    type="button"
                    data-event-tab="upcoming"
                    class="event-tab-btn rounded-lg bg-brand-dark-green px-4 py-2 text-xs sm:text-[13px] font-semibold text-white transition-colors cursor-pointer"
                >
                    Upcoming Events
                </button>
                <button
                    type="button"
                    data-event-tab="past"
                    class="event-tab-btn rounded-lg px-4 py-2 text-xs sm:text-[13px] font-semibold text-brand-navy-muted hover:text-brand-navy transition-colors cursor-pointer"
                >
                    Past Events
                </button>
            </div>
        </div>
    </section>

    {{-- Section 2: Upcoming Events --}}
    <section id="events-upcoming-panel" class="bg-white py-14 sm:py-16">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-5xl">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8" data-aos="fade-up">
                <div>
                    <h2 class="text-2xl sm:text-[28px] font-extrabold tracking-tight text-brand-navy">
                        Upcoming Workshops, Webinars &amp; Expos
                    </h2>
                    <p class="mt-1.5 text-sm text-brand-navy-muted">
                        Reserve your spot for upcoming live sessions with our product specialists and growth team.
                    </p>
                </div>
                <span class="inline-flex shrink-0 self-start sm:self-auto items-center rounded-full border border-[#ccefd9] bg-[#e9f8ef] px-3.5 py-1 text-xs font-bold text-brand-dark-green">
                    {{ $upcomingEvents->count() }} Upcoming {{ \Illuminate\Support\Str::plural('Session', $upcomingEvents->count()) }}
                </span>
            </div>

            @if ($featuredUpcoming)
                {{-- Featured Event Card --}}
                <div class="rounded-3xl border border-brand-border bg-white p-5 sm:p-6 shadow-[0_10px_30px_rgba(0,59,82,0.05)] mb-7" data-aos="fade-up">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-center">
                        <div class="lg:col-span-6 relative overflow-hidden rounded-2xl bg-[#f2f5f6]">
                            <a href="{{ route('events.detail', $featuredUpcoming->slug) }}" class="block group">
                                <img
                                    src="{{ $featuredUpcoming->image_url }}"
                                    alt="{{ $featuredUpcoming->title }}"
                                    class="w-full h-60 sm:h-72 object-cover transition-transform duration-300 group-hover:scale-[1.02]"
                                >
                            </a>
                            <span class="absolute top-3.5 left-3.5 inline-flex items-center rounded-full bg-brand-dark-green px-3 py-1 text-[10.5px] font-bold uppercase tracking-wider text-white shadow-sm">
                                {{ $featuredUpcoming->badge }}
                            </span>
                        </div>

                        <div class="lg:col-span-6 flex flex-col justify-between">
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="inline-flex items-center gap-1.5 rounded-lg border border-brand-border bg-[#f8fafb] px-2.5 py-1 text-[11.5px] font-semibold text-brand-navy">
                                        <svg class="h-3.5 w-3.5 text-brand-dark-green" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        {{ $featuredUpcoming->event_date->format('F d, Y') }}
                                    </span>
                                    @if ($featuredUpcoming->time_label)
                                        <span class="inline-flex items-center gap-1.5 rounded-lg border border-brand-border bg-[#f8fafb] px-2.5 py-1 text-[11.5px] font-semibold text-brand-navy">
                                            <svg class="h-3.5 w-3.5 text-brand-dark-green" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            {{ $featuredUpcoming->time_label }}
                                        </span>
                                    @endif
                                </div>

                                <h3 class="mt-4 text-xl sm:text-[22px] font-extrabold leading-snug text-brand-navy">
                                    <a href="{{ route('events.detail', $featuredUpcoming->slug) }}" class="hover:text-brand-dark-green transition-colors">
                                        {{ $featuredUpcoming->title }}
                                    </a>
                                </h3>
                                <p class="mt-2.5 text-[13.5px] leading-relaxed text-brand-navy-muted">
                                    {{ $featuredUpcoming->description }}
                                </p>
                            </div>

                            <div class="mt-6 pt-4 border-t border-brand-border flex flex-wrap items-center justify-between gap-4">
                                <div>
                                    @if ($featuredUpcoming->host_name)
                                        <p class="text-[12.5px] font-bold text-brand-navy">{{ $featuredUpcoming->host_name }}</p>
                                    @endif
                                    @if ($featuredUpcoming->host_note)
                                        <p class="text-[11.5px] text-brand-navy-muted">{{ $featuredUpcoming->host_note }}</p>
                                    @endif
                                </div>
                                <a href="{{ $featuredUpcoming->cta_url ?: route('events.detail', $featuredUpcoming->slug) }}" class="inline-flex items-center justify-center rounded-xl bg-brand-dark-green px-5 py-2.5 text-xs sm:text-[13px] font-semibold text-white shadow-sm hover:bg-[#056d39] transition-colors">
                                    {{ $featuredUpcoming->cta_text }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if ($gridUpcoming->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach ($gridUpcoming as $index => $event)
                        <article class="flex flex-col justify-between rounded-2xl border border-brand-border bg-white p-6 shadow-[0_4px_18px_rgba(0,59,82,0.04)] transition-all duration-200 hover:-translate-y-0.5 hover:border-[#b7e4c7] hover:shadow-[0_12px_28px_rgba(0,59,82,0.07)]" data-aos="fade-up" data-aos-delay="{{ ($index % 2) * 80 }}">
                            <div>
                                <div class="flex items-start justify-between gap-3">
                                    <div class="inline-flex flex-col items-center justify-center rounded-xl border border-[#ccefd9] bg-brand-mint px-3 py-1.5 text-center leading-tight">
                                        <span class="text-[10px] font-bold uppercase tracking-wider text-brand-dark-green">{{ $event->event_date->format('M') }}</span>
                                        <span class="text-base font-extrabold text-brand-navy">{{ $event->event_date->format('d') }}</span>
                                    </div>
                                    <span class="inline-flex items-center rounded-full border border-brand-border bg-[#f8fafb] px-3 py-1 text-[10.5px] font-bold uppercase tracking-wider text-brand-dark-green">
                                        {{ $event->badge }}
                                    </span>
                                </div>

                                <h3 class="mt-4 text-[17px] font-extrabold leading-snug text-brand-navy">
                                    <a href="{{ route('events.detail', $event->slug) }}" class="hover:text-brand-dark-green transition-colors">
                                        {{ $event->title }}
                                    </a>
                                </h3>
                                <p class="mt-2 text-[13px] leading-relaxed text-brand-navy-muted">
                                    {{ $event->description }}
                                </p>
                            </div>

                            <div class="mt-6 pt-4 border-t border-brand-border flex flex-wrap items-center justify-between gap-3">
                                <span class="text-xs font-medium text-brand-navy-muted">
                                    {{ $event->location_meta ?: ($event->time_label ?: $event->event_date->format('M d, Y')) }}
                                </span>
                                <a href="{{ $event->cta_url ?: route('events.detail', $event->slug) }}" class="inline-flex items-center justify-center rounded-xl border border-brand-border bg-white px-4 py-2 text-xs font-semibold text-brand-navy hover:border-brand-dark-green hover:text-brand-dark-green transition-colors">
                                    {{ $event->cta_text }}
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @elseif (! $featuredUpcoming)
                <div class="rounded-2xl border border-brand-border bg-[#f8fafb] p-10 text-center">
                    <p class="text-base font-bold text-brand-navy">No upcoming events scheduled right now.</p>
                    <p class="mt-1 text-sm text-brand-navy-muted">Check back soon or view our past sessions.</p>
                </div>
            @endif
        </div>
    </section>

    {{-- Section 3: Past Events --}}
    <section id="events-past-panel" class="hidden bg-white py-14 sm:py-16">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-5xl">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                <div>
                    <h2 class="text-2xl sm:text-[28px] font-extrabold tracking-tight text-brand-navy">
                        Past Events &amp; Session Highlights
                    </h2>
                    <p class="mt-1.5 text-sm text-brand-navy-muted">
                        Catch up on previous workshops, product walkthroughs, and industry summits.
                    </p>
                </div>
                <span class="inline-flex shrink-0 self-start sm:self-auto items-center rounded-full border border-brand-border bg-[#f8fafb] px-3.5 py-1 text-xs font-bold text-brand-navy">
                    {{ $pastEvents->count() }} Past {{ \Illuminate\Support\Str::plural('Session', $pastEvents->count()) }}
                </span>
            </div>

            @if ($pastEvents->isNotEmpty())
                @foreach ($featuredPast as $event)
                    {{-- Featured Past Event Large Card --}}
                    <div class="rounded-3xl border border-brand-border bg-white p-5 sm:p-6 shadow-[0_10px_30px_rgba(0,59,82,0.05)] mb-7">
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-center">
                            <div class="lg:col-span-6 relative overflow-hidden rounded-2xl bg-[#f2f5f6]">
                                <a href="{{ route('events.detail', $event->slug) }}" class="block group">
                                    <img
                                        src="{{ $event->image_url }}"
                                        alt="{{ $event->title }}"
                                        class="w-full h-60 sm:h-72 object-cover transition-transform duration-300 group-hover:scale-[1.02]"
                                    >
                                </a>
                                <span class="absolute top-3.5 left-3.5 inline-flex items-center rounded-full bg-brand-dark-green px-3 py-1 text-[10.5px] font-bold uppercase tracking-wider text-white shadow-sm">
                                    {{ $event->badge }}
                                </span>
                            </div>

                            <div class="lg:col-span-6 flex flex-col justify-between">
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="inline-flex items-center gap-1.5 rounded-lg border border-brand-border bg-[#f8fafb] px-2.5 py-1 text-[11.5px] font-semibold text-brand-navy">
                                            <svg class="h-3.5 w-3.5 text-brand-dark-green" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                            {{ $event->event_date->format('F d, Y') }}
                                        </span>
                                        @if ($event->time_label)
                                            <span class="inline-flex items-center gap-1.5 rounded-lg border border-brand-border bg-[#f8fafb] px-2.5 py-1 text-[11.5px] font-semibold text-brand-navy">
                                                <svg class="h-3.5 w-3.5 text-brand-dark-green" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                {{ $event->time_label }}
                                            </span>
                                        @endif
                                    </div>

                                    <h3 class="mt-4 text-xl sm:text-[22px] font-extrabold leading-snug text-brand-navy">
                                        <a href="{{ route('events.detail', $event->slug) }}" class="hover:text-brand-dark-green transition-colors">
                                            {{ $event->title }}
                                        </a>
                                    </h3>
                                    <p class="mt-2.5 text-[13.5px] leading-relaxed text-brand-navy-muted">
                                        {{ $event->description }}
                                    </p>
                                </div>

                                <div class="mt-6 pt-4 border-t border-brand-border flex flex-wrap items-center justify-between gap-4">
                                    <div>
                                        @if ($event->host_name)
                                            <p class="text-[12.5px] font-bold text-brand-navy">{{ $event->host_name }}</p>
                                        @endif
                                        @if ($event->host_note || $event->location_short)
                                            <p class="text-[11.5px] text-brand-navy-muted">{{ $event->host_note ?: $event->location_short }}</p>
                                        @endif
                                    </div>
                                    <a href="{{ $event->cta_url ?: route('events.detail', $event->slug) }}" class="inline-flex items-center justify-center rounded-xl bg-brand-dark-green px-5 py-2.5 text-xs sm:text-[13px] font-semibold text-white shadow-sm hover:bg-[#056d39] transition-colors">
                                        {{ $event->cta_text }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

                @if ($gridPast->isNotEmpty())
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach ($gridPast as $event)
                        <article class="flex flex-col justify-between rounded-2xl border border-brand-border bg-white p-6 shadow-[0_4px_18px_rgba(0,59,82,0.04)] transition-all duration-200 hover:-translate-y-0.5 hover:border-[#b7e4c7]">
                            <div>
                                <div class="flex items-start justify-between gap-3">
                                    <div class="inline-flex flex-col items-center justify-center rounded-xl border border-brand-border bg-[#f8fafb] px-3 py-1.5 text-center leading-tight">
                                        <span class="text-[10px] font-bold uppercase tracking-wider text-brand-navy-muted">{{ $event->event_date->format('M') }}</span>
                                        <span class="text-base font-extrabold text-brand-navy">{{ $event->event_date->format('d') }}</span>
                                    </div>
                                    <span class="inline-flex items-center rounded-full border border-brand-border bg-[#f8fafb] px-3 py-1 text-[10.5px] font-bold uppercase tracking-wider text-brand-navy-muted">
                                        {{ $event->badge }}
                                    </span>
                                </div>

                                <h3 class="mt-4 text-[17px] font-extrabold leading-snug text-brand-navy">
                                    <a href="{{ route('events.detail', $event->slug) }}" class="hover:text-brand-dark-green transition-colors">
                                        {{ $event->title }}
                                    </a>
                                </h3>
                                <p class="mt-2 text-[13px] leading-relaxed text-brand-navy-muted">
                                    {{ $event->description }}
                                </p>
                            </div>

                            <div class="mt-6 pt-4 border-t border-brand-border flex flex-wrap items-center justify-between gap-3">
                                <span class="text-xs font-medium text-brand-navy-muted">
                                    {{ $event->location_meta ?: $event->event_date->format('M d, Y') }}
                                </span>
                                <a href="{{ $event->cta_url ?: route('events.detail', $event->slug) }}" class="inline-flex items-center justify-center rounded-xl border border-brand-border bg-white px-4 py-2 text-xs font-semibold text-brand-navy hover:border-brand-dark-green hover:text-brand-dark-green transition-colors">
                                    {{ $event->cta_text }}
                                </a>
                            </div>
                        </article>
                        @endforeach
                    </div>
                @endif
            @else
                <div class="rounded-2xl border border-brand-border bg-[#f8fafb] p-10 text-center">
                    <p class="text-base font-bold text-brand-navy">No past events recorded yet.</p>
                </div>
            @endif
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const tabButtons = document.querySelectorAll('.event-tab-btn');
            const upcomingPanel = document.getElementById('events-upcoming-panel');
            const pastPanel = document.getElementById('events-past-panel');

            tabButtons.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const target = btn.getAttribute('data-event-tab');

                    tabButtons.forEach(function (other) {
                        other.classList.remove('bg-brand-dark-green', 'text-white');
                        other.classList.add('text-brand-navy-muted', 'hover:text-brand-navy');
                    });

                    btn.classList.add('bg-brand-dark-green', 'text-white');
                    btn.classList.remove('text-brand-navy-muted', 'hover:text-brand-navy');

                    if (target === 'past') {
                        upcomingPanel.classList.add('hidden');
                        pastPanel.classList.remove('hidden');
                    } else {
                        pastPanel.classList.add('hidden');
                        upcomingPanel.classList.remove('hidden');
                    }
                });
            });
        });
    </script>
@endsection
