@extends('layouts.app')

@section('content')
@php
    $faqs = \App\Models\Faq::active()
        ->orderBy('sort_order')
        ->orderBy('id')
        ->get();
@endphp

<section class="container mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
    {{-- Page Title --}}
    <div data-aos="fade-up" class="text-center">
        <h1 class="text-[32px] sm:text-[42px] lg:text-[46px] font-extrabold leading-[1.15] tracking-[-0.72px] text-brand-navy">
            Frequently Asked Questions
        </h1>
    </div>

    {{-- 2-Column FAQ Content --}}
    <div class="mt-10 sm:mt-12 grid grid-cols-1 lg:grid-cols-[290px_minmax(0,1fr)] gap-8 items-start">

        {{-- Left Sidebar: Filter + Support Cards --}}
        <aside class="space-y-4 lg:sticky lg:top-[104px]" data-aos="fade-right">
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-[#848484]">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35m1.85-5.15a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                    </svg>
                </span>
                <input
                    id="faq-page-search"
                    type="search"
                    placeholder="Filter questions..."
                    aria-label="Filter questions"
                    class="w-full rounded-xl border border-brand-border bg-white py-2.5 pl-10 pr-4 text-[13.5px] text-brand-navy placeholder:text-[#848484] focus:border-brand-green focus:outline-none transition-colors">
            </div>

            <div class="rounded-[18px] border border-brand-border bg-brand-mint p-5">
                <h2 class="text-[14.5px] font-bold leading-5 text-brand-navy">
                    Looking for Step-by-Step Guides?
                </h2>
                <p class="mt-2 text-[12.5px] leading-[19px] text-brand-navy-muted">
                    Visit the Help Center for detailed walkthroughs on connecting your WhatsApp number, building flows, and setting up templates.
                </p>
                <a href="{{ route('help.show') }}" class="mt-3 inline-flex items-center gap-1 text-[12.5px] font-bold text-brand-dark-green hover:underline">
                    <span>Open Help Center</span>
                    <span aria-hidden="true">→</span>
                </a>
            </div>

            <div class="rounded-[18px] border border-brand-border bg-brand-mint p-5">
                <h2 class="text-[14.5px] font-bold leading-5 text-brand-navy">
                    Need Onboarding Guidance?
                </h2>
                <p class="mt-2 text-[12.5px] leading-[19px] text-brand-navy-muted">
                    Our team helps you configure your workspace and connect your WhatsApp Business API smoothly.
                </p>
                <a href="{{ route('contact.show') }}" class="mt-3 inline-flex items-center gap-1 text-[12.5px] font-bold text-brand-dark-green hover:underline">
                    <span>Contact Support</span>
                    <span aria-hidden="true">→</span>
                </a>
            </div>
        </aside>

        {{-- Right Column: Accordion List --}}
        <div class="space-y-3" data-aos="fade-left" data-aos-delay="60">
            <div id="faq-page-list" class="space-y-3">
                @foreach ($faqs as $index => $faq)
                    @php $isOpen = $index === 0; @endphp
                    <div
                        data-faq-page-item
                        data-search-text="{{ strtolower($faq->question . ' ' . $faq->answer . ' ' . $faq->category) }}"
                        class="rounded-2xl border bg-white px-5 py-4 transition-all duration-150 {{ $isOpen ? 'border-brand-green shadow-[0_6px_20px_rgba(0,193,99,0.08)]' : 'border-brand-border' }}">
                        <button
                            type="button"
                            data-faq-page-trigger
                            aria-expanded="{{ $isOpen ? 'true' : 'false' }}"
                            class="flex w-full items-center justify-between gap-4 text-left cursor-pointer">
                            <span class="text-[14.5px] sm:text-[15px] font-bold leading-5.5 text-brand-navy">
                                {{ $faq->question }}
                            </span>
                            <span
                                data-faq-page-badge
                                class="flex size-7 shrink-0 items-center justify-center rounded-full text-[15px] font-bold transition-colors {{ $isOpen ? 'bg-brand-green text-white' : 'bg-brand-mint-badge text-brand-dark-green' }}">
                                {{ $isOpen ? '×' : '+' }}
                            </span>
                        </button>

                        <div data-faq-page-content class="{{ $isOpen ? '' : 'hidden' }} mt-3 pr-8">
                            <p class="text-[11px] font-extrabold uppercase tracking-[0.06em] text-brand-dark-green">
                                {{ $faq->category }}
                            </p>
                            <p class="mt-1.5 text-[13.5px] sm:text-[14px] leading-5.5 text-brand-navy-muted">
                                {{ $faq->answer }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>

            <div id="faq-page-empty" class="hidden rounded-2xl border border-brand-border bg-brand-mint p-8 text-center">
                <p class="text-[15px] font-bold text-brand-navy">No matching questions found.</p>
                <p class="mt-1 text-[13.5px] text-brand-navy-muted">Try a different keyword or <a href="{{ route('contact.show') }}" class="font-semibold text-brand-dark-green underline">contact our team</a>.</p>
            </div>
        </div>
    </div>

    {{-- Bottom Green CTA Banner --}}
    <div data-aos="fade-up" class="mt-14 sm:mt-16 rounded-3xl bg-[rgba(14,159,77,1)] px-7 py-9 sm:px-10 sm:py-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
        <div class="max-w-[560px]">
            <h2 class="text-[24px] sm:text-[28px] font-extrabold leading-tight text-white">
                Ready to Get Started with 24x7Marketing?
            </h2>
            <p class="mt-2 text-[14px] leading-5.5 text-white/90">
                Connect your Official WhatsApp Business API, automate customer conversations, and manage your team in one shared inbox.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3 shrink-0">
            <a href="{{ route('contact.show') }}" class="inline-flex h-11 items-center justify-center rounded-xl bg-white px-5 text-[14px] font-bold text-brand-navy hover:bg-brand-mint transition-colors">
                Start Free Trial
            </a>
            <a href="{{ route('contact.show') }}" class="inline-flex h-11 items-center justify-center rounded-xl border border-white/35 bg-white/15 px-5 text-[14px] font-bold text-white hover:bg-white/25 transition-colors">
                Book Free Demo
            </a>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const items = Array.from(document.querySelectorAll('[data-faq-page-item]'));
        const searchInput = document.getElementById('faq-page-search');
        const emptyState = document.getElementById('faq-page-empty');

        const setItemState = (item, open) => {
            const trigger = item.querySelector('[data-faq-page-trigger]');
            const content = item.querySelector('[data-faq-page-content]');
            const badge = item.querySelector('[data-faq-page-badge]');
            if (!trigger || !content || !badge) return;

            trigger.setAttribute('aria-expanded', String(open));
            content.classList.toggle('hidden', !open);

            item.classList.toggle('border-brand-green', open);
            item.classList.toggle('shadow-[0_6px_20px_rgba(0,193,99,0.08)]', open);
            item.classList.toggle('border-brand-border', !open);

            badge.classList.toggle('bg-brand-green', open);
            badge.classList.toggle('text-white', open);
            badge.classList.toggle('bg-brand-mint-badge', !open);
            badge.classList.toggle('text-brand-dark-green', !open);
            badge.textContent = open ? '×' : '+';
        };

        items.forEach((item) => {
            const trigger = item.querySelector('[data-faq-page-trigger]');
            const content = item.querySelector('[data-faq-page-content]');
            if (!trigger || !content) return;

            trigger.addEventListener('click', () => {
                const isOpen = !content.classList.contains('hidden');
                items.forEach((other) => {
                    if (other !== item) setItemState(other, false);
                });
                setItemState(item, !isOpen);
            });
        });

        if (searchInput) {
            searchInput.addEventListener('input', () => {
                const query = searchInput.value.trim().toLowerCase();
                let visibleCount = 0;

                items.forEach((item) => {
                    const text = item.getAttribute('data-search-text') || '';
                    const match = !query || text.includes(query);
                    item.classList.toggle('hidden', !match);
                    if (match) visibleCount++;
                });

                emptyState?.classList.toggle('hidden', visibleCount > 0);
            });
        }
    });
</script>
@endsection
