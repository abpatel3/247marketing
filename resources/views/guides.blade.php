@extends('layouts.app')

@section('title', 'Guides - 247Marketing')

@section('content')
    @php
        $guides = [
            [
                'badge' => 'PRICING',
                'icon' => 'rupee',
                'title' => 'Understanding WhatsApp Business API Pricing in India',
                'desc' => 'Learn how WhatsApp Business API charges work, including message pricing, conversation categories and free messaging allowances.',
                'href' => route('guides.pricing'),
            ],
            [
                'badge' => 'GETTING STARTED',
                'icon' => 'chat',
                'title' => 'How to Set Up Your WhatsApp Business API',
                'desc' => 'Explore the requirements, registration process and steps involved in getting your WhatsApp Business API account ready.',
                'href' => route('guides.setup'),
            ],
            [
                'badge' => 'GETTING STARTED',
                'icon' => 'compare',
                'title' => "WhatsApp Business App or API: What's Right for You?",
                'desc' => 'Understand the key differences between the WhatsApp Business App and API to choose the right solution for your business.',
                'href' => route('guides.app-vs-api'),
            ],
            [
                'badge' => 'GETTING STARTED',
                'icon' => 'cloud',
                'title' => 'WhatsApp Cloud API vs On-Premise API',
                'desc' => 'Compare both API options, understand how they work and explore what makes them different.',
                'href' => route('guides.cloud-vs-onpremise'),
            ],
            [
                'badge' => 'TEMPLATES',
                'icon' => 'doc',
                'title' => 'Why WhatsApp Message Templates Get Rejected',
                'desc' => 'Discover common reasons for template rejection, understand approval guidelines and learn how to avoid mistakes.',
                'href' => route('guides.template-rejection'),
            ],
            [
                'badge' => 'COMPLIANCE',
                'icon' => 'shield',
                'title' => "Understanding WhatsApp Messaging and India's DPDP Act",
                'desc' => 'Learn about customer consent, data privacy and important compliance practices for business messaging in India.',
                'href' => route('guides.dpdp'),
            ],
        ];
    @endphp

    {{-- Hero Search Banner --}}
    <section class="help-hero-bg -mt-20 pt-36 pb-16 sm:pt-40 sm:pb-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 data-aos="fade-up" class="text-[32px] sm:text-[42px] lg:text-[46px] font-bold leading-[1.18] tracking-[-0.02em] text-[#051c22]">
                <span class="text-brand-dark-green">247Marketing</span> WhatsApp Guides
            </h1>
            <p data-aos="fade-up" data-aos-delay="40" class="mt-2.5 text-[14.5px] sm:text-[15.5px] font-bold text-[#051c22]">
                Practical guides for WhatsApp Business API, pricing, templates, and compliance
            </p>
            <p data-aos="fade-up" data-aos-delay="80" class="mt-2 mx-auto max-w-160 text-[13.5px] sm:text-[14.5px] leading-[1.65] text-brand-navy-muted">
                Understand WhatsApp Business API pricing in India, compare API options, set up your account, avoid template rejections, and stay compliant with India's DPDP Act.
            </p>

            <form id="guides-search-form" data-aos="fade-up" data-aos-delay="120" class="mt-7 mx-auto max-w-135">
                <div class="flex items-center gap-2 rounded-xl border border-brand-border bg-white p-1.5 shadow-[0_6px_20px_rgba(0,59,82,0.05)]">
                    <span class="pl-3 text-[#848484]">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35m1.85-5.15a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                        </svg>
                    </span>
                    <input
                        id="guides-search-input"
                        type="search"
                        placeholder="Search guides (e.g. pricing, setup, Cloud API, templates, DPDP)..."
                        class="w-full bg-transparent py-2 text-[13px] text-brand-navy placeholder:text-[#848484] focus:outline-none"
                    >
                    <button
                        type="submit"
                        class="shrink-0 rounded-[9px] bg-brand-dark-green hover:bg-[#056d3a] px-4 py-2 text-[12.5px] font-semibold text-white transition-colors cursor-pointer"
                    >
                        Search
                    </button>
                </div>
            </form>
        </div>
    </section>

    {{-- Explore All Guides --}}
    <section class="py-14 sm:py-16 lg:py-20 bg-white">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-end justify-between gap-4 mb-8" data-aos="fade-up">
                <div>
                    <h2 class="text-[24px] sm:text-[26px] font-extrabold text-brand-navy">
                        Explore All Guides
                    </h2>
                    <p class="mt-1 text-[13.5px] text-brand-navy-muted">
                        Choose a guide below to learn each topic at your own pace.
                    </p>
                </div>

                <span id="guides-count-badge" class="inline-flex shrink-0 items-center rounded-full bg-[#eefaf3] border border-brand-mint-badge px-3 py-1 text-[11.5px] font-semibold text-brand-dark-green">
                    {{ count($guides) }} guides
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5" data-aos="fade-up" data-aos-delay="50">
                @foreach ($guides as $guide)
                    <a
                        href="{{ $guide['href'] }}"
                        data-guide-card
                        data-guide-search="{{ strtolower($guide['title'] . ' ' . $guide['desc'] . ' ' . $guide['badge']) }}"
                        class="group flex flex-col justify-between rounded-2xl border border-brand-border bg-white p-6 transition-all duration-200 hover:border-[#86efac] hover:bg-linear-to-br hover:from-[#dbf5e7] hover:via-[#eaf9f1] hover:to-[#f5fcf8] hover:shadow-[0_10px_28px_rgba(6,130,69,0.08)]"
                    >
                        <div>
                            <div class="flex items-center justify-between gap-3 mb-4">
                                <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-[10px] bg-[#eefaf3] text-brand-dark-green transition-colors duration-200 group-hover:bg-brand-mint-badge">
                                    @switch($guide['icon'])
                                        @case('rupee')
                                            <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M6 3h12M6 8h12M6 13l8.5 8M6 13h3a4 4 0 0 0 0-8" />
                                            </svg>
                                            @break
                                        @case('chat')
                                            <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                                            </svg>
                                            @break
                                        @case('compare')
                                            <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <rect x="3" y="4" width="7" height="16" rx="1.5" />
                                                <rect x="14" y="4" width="7" height="16" rx="1.5" />
                                            </svg>
                                            @break
                                        @case('cloud')
                                            <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M17.5 19H9a7 7 0 1 1 6.71-9h1.79a4.5 4.5 0 1 1 0 9Z" />
                                            </svg>
                                            @break
                                        @case('doc')
                                            <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z" />
                                                <polyline points="14 2 14 8 20 8" />
                                                <line x1="8" y1="13" x2="16" y2="13" />
                                                <line x1="8" y1="17" x2="13" y2="17" />
                                            </svg>
                                            @break
                                        @default
                                            <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                                                <path d="m9 12 2 2 4-4" />
                                            </svg>
                                    @endswitch
                                </span>

                                <span class="inline-flex items-center rounded-full border border-brand-border bg-[#f8fafc] px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-brand-dark-green transition-colors duration-200 group-hover:border-brand-mint-badge group-hover:bg-white">
                                    {{ $guide['badge'] }}
                                </span>
                            </div>

                            <h3 class="text-[15.5px] font-bold leading-[1.35] text-brand-navy">
                                {{ $guide['title'] }}
                            </h3>
                            <p class="mt-2 text-[13px] leading-[1.6] text-brand-navy-muted">
                                {{ $guide['desc'] }}
                            </p>
                        </div>

                        <div class="mt-5 pt-1">
                            <span class="inline-flex items-center gap-1.5 text-[12.5px] font-semibold text-brand-dark-green transition-colors group-hover:text-brand-navy">
                                <span>Read guide</span>
                                <span aria-hidden="true" class="transition-transform duration-150 group-hover:translate-x-0.5">&rarr;</span>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>

            <div id="guides-empty-state" class="hidden mt-6 rounded-2xl border border-brand-border bg-[#f7fbf9] p-10 text-center">
                <p class="text-[16px] font-bold text-brand-navy">No matching guides found</p>
                <p class="mt-1.5 text-[13.5px] text-brand-navy-muted">Try another keyword such as pricing, setup, Cloud API, templates, or DPDP.</p>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('guides-search-form');
            const input = document.getElementById('guides-search-input');
            const cards = document.querySelectorAll('[data-guide-card]');
            const countBadge = document.getElementById('guides-count-badge');
            const emptyState = document.getElementById('guides-empty-state');

            function filterGuides() {
                const query = (input.value || '').trim().toLowerCase();
                let visible = 0;

                cards.forEach(function (card) {
                    const haystack = card.dataset.guideSearch || '';
                    const match = !query || haystack.includes(query);
                    card.classList.toggle('hidden', !match);
                    if (match) visible++;
                });

                if (countBadge) {
                    countBadge.textContent = visible + (visible === 1 ? ' guide' : ' guides');
                }
                if (emptyState) {
                    emptyState.classList.toggle('hidden', visible > 0);
                }
            }

            if (form && input) {
                form.addEventListener('submit', function (e) {
                    e.preventDefault();
                    filterGuides();
                });
                input.addEventListener('input', filterGuides);
            }
        });
    </script>
@endpush
