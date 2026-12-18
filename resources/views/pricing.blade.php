@extends('layouts.app')

@section('title', 'Pricing - 247Marketing')

@section('content')
    @php
        $plans = \App\Models\PricingPlan::active()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
        $metaRates = \App\Models\MetaConversationRate::current();
    @endphp

    <section class="py-12 sm:py-16 lg:py-20 bg-white">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Header & Billing Filter --}}
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12" data-aos="fade-up">
                <div>
                    <h1 class="text-[36px] sm:text-[42px] lg:text-[44px] font-extrabold tracking-[-0.02em] text-brand-navy leading-[1.15]">
                        Choose your Plan
                    </h1>
                    <p class="mt-2.5 max-w-97.5 text-[14.5px] leading-[1.6] text-brand-navy-muted">
                        Simple, transparent WhatsApp Business API plans with 0% platform markup on Meta charges.
                    </p>
                </div>

                <div class="inline-flex items-center self-start md:self-auto rounded-full border border-brand-border bg-white p-1 shadow-[0_1px_4px_rgba(0,59,82,0.03)]" role="tablist" aria-label="Filter plans by billing cycle">
                    <button type="button" data-plan-filter="all" class="plan-filter-btn rounded-full bg-brand-green px-4 py-1.5 text-[12.5px] font-semibold text-white transition-colors cursor-pointer focus:outline-none">
                        All Plans
                    </button>
                    <button type="button" data-plan-filter="annual" class="plan-filter-btn rounded-full px-4 py-1.5 text-[12.5px] font-medium text-brand-navy hover:text-brand-dark-green transition-colors cursor-pointer focus:outline-none">
                        Annual
                    </button>
                    <button type="button" data-plan-filter="monthly" class="plan-filter-btn rounded-full px-4 py-1.5 text-[12.5px] font-medium text-brand-navy hover:text-brand-dark-green transition-colors cursor-pointer focus:outline-none">
                        Monthly
                    </button>
                </div>
            </div>

            {{-- Pricing Columns --}}
            <div id="pricing-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-brand-border" data-aos="fade-up" data-aos-delay="50">
                @foreach ($plans as $plan)
                    <div data-billing="{{ $plan->billing_cycle }}" class="pricing-card flex flex-col justify-between py-7 sm:py-3 sm:px-6 first:sm:pl-0 last:sm:pr-0">
                        <div>
                            {{-- Plan Name & Recommended Pill --}}
                            <div class="flex items-start justify-between gap-2 min-h-8.5">
                                <h2 class="text-[11px] font-bold uppercase tracking-[0.06em] text-brand-navy leading-[1.35]">
                                    {{ $plan->name }}
                                </h2>
                                @if ($plan->is_recommended)
                                    <span class="inline-flex shrink-0 items-center rounded-full bg-brand-green px-2.5 py-0.5 text-[10.5px] font-semibold text-white">
                                        Recommended
                                    </span>
                                @endif
                            </div>

                            {{-- Price --}}
                            <div class="mt-3 flex items-baseline gap-1.5">
                                <span class="text-[36px] sm:text-[38px] font-extrabold tracking-[-0.02em] text-brand-navy leading-none">
                                    {{ $plan->price }}
                                </span>
                                <span class="text-[12.5px] font-medium text-brand-navy-muted">
                                    {{ $plan->period }}
                                </span>
                            </div>
                            <p class="mt-1.5 text-[11px] text-[#64748b]">
                                {{ $plan->gst_note }}
                            </p>

                            {{-- Description --}}
                            <p class="mt-4 text-[13px] leading-[1.55] text-brand-navy-muted min-h-10.5">
                                {{ $plan->description }}
                            </p>

                            {{-- Features --}}
                            <ul class="mt-5 space-y-3">
                                @foreach ($plan->features ?? [] as $feature)
                                    <li class="flex items-center gap-2.5 text-[13px] text-brand-navy">
                                        <span class="inline-flex h-4 w-4 shrink-0 items-center justify-center rounded-full bg-brand-green text-white">
                                            <svg class="h-2.5 w-2.5" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M2.5 6.2 4.8 8.5 9.5 3.8" />
                                            </svg>
                                        </span>
                                        <span>{{ $feature }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="mt-7">
                            <a href="{{ $plan->cta_url ?: route('contact.show') }}" class="inline-flex w-full items-center justify-center rounded-full bg-brand-green hover:bg-brand-dark-green px-5 py-3 text-[13px] font-semibold text-white transition-colors">
                                {{ $plan->cta_text ?: 'Get it now' }}
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Meta Conversation Rates Bar --}}
            <div class="mt-12 pt-7 border-t border-brand-border flex flex-col md:flex-row md:items-center justify-between gap-5" data-aos="fade-up">
                <div>
                    <p class="text-[10.5px] font-bold uppercase tracking-[0.06em] text-brand-navy">
                        {{ $metaRates->title }}
                    </p>
                    <p class="mt-1 text-[13px] text-brand-navy-muted">
                        {{ $metaRates->subtitle }}
                    </p>
                </div>

                <div class="inline-flex flex-wrap items-center rounded-xl border border-brand-border bg-white px-5 py-3 shadow-[0_1px_4px_rgba(0,59,82,0.03)] divide-x divide-brand-border">
                    <div class="pr-4 sm:pr-5 text-[12.5px] text-brand-navy-muted">
                        Authentication <span class="ml-1.5 text-[15px] font-extrabold text-brand-navy">{{ $metaRates->authentication_rate }}</span>
                    </div>
                    <div class="px-4 sm:px-5 text-[12.5px] text-brand-navy-muted">
                        Utility <span class="ml-1.5 text-[15px] font-extrabold text-brand-navy">{{ $metaRates->utility_rate }}</span>
                    </div>
                    <div class="pl-4 sm:pl-5 text-[12.5px] text-brand-navy-muted">
                        Marketing <span class="ml-1.5 text-[15px] font-extrabold text-brand-navy">{{ $metaRates->marketing_rate }}</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const buttons = document.querySelectorAll('.plan-filter-btn');
            const cards = document.querySelectorAll('.pricing-card');
            const grid = document.getElementById('pricing-grid');

            buttons.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const filter = this.dataset.planFilter;

                    buttons.forEach(function (b) {
                        b.classList.remove('bg-brand-green', 'text-white', 'font-semibold');
                        b.classList.add('text-brand-navy', 'font-medium', 'hover:text-brand-dark-green');
                    });
                    this.classList.add('bg-brand-green', 'text-white', 'font-semibold');
                    this.classList.remove('text-brand-navy', 'font-medium', 'hover:text-brand-dark-green');

                    let visibleCount = 0;
                    cards.forEach(function (card) {
                        if (filter === 'all' || card.dataset.billing === filter) {
                            card.classList.remove('hidden');
                            visibleCount++;
                        } else {
                            card.classList.add('hidden');
                        }
                    });

                    grid.classList.remove('lg:grid-cols-2', 'lg:grid-cols-3', 'lg:grid-cols-4');
                    if (visibleCount === 2) {
                        grid.classList.add('lg:grid-cols-2');
                    } else if (visibleCount === 3) {
                        grid.classList.add('lg:grid-cols-3');
                    } else {
                        grid.classList.add('lg:grid-cols-4');
                    }
                });
            });
        });
    </script>
@endpush
