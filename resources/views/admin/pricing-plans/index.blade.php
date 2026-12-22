@extends('layouts.admin')

@section('title', 'Pricing Plans (API Read-Only) - Admin | 247Marketing')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
        <div>
            <div class="flex flex-wrap items-center gap-2.5">
                <h1 class="text-[22px] font-bold text-brand-navy">Pricing Plans</h1>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-[#e9f8ef] px-3 py-0.5 text-[11px] font-bold uppercase tracking-wide text-brand-dark-green border border-brand-green/40">
                    <span class="h-1.5 w-1.5 rounded-full bg-brand-dark-green"></span>
                    Read-Only &middot; Live API
                </span>
            </div>
            <p class="mt-0.5 text-[12.5px] text-brand-navy-muted">
                Plans and Meta conversation rates are fetched live from the API only. Manual editing is disabled.
            </p>
        </div>

        <a href="{{ route('pricing.show') }}" target="_blank" class="rounded-lg border border-brand-border bg-white px-3.5 py-2 text-[12.5px] font-semibold text-brand-navy hover:bg-brand-mint transition-colors">
            View /pricing &nearr;
        </a>
    </div>

    @if ($apiError)
        <div class="mb-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-[13px] font-medium text-amber-800">
            {{ $apiError }}
        </div>
    @endif

    {{-- API Endpoint Bar --}}
    <div class="mb-5 rounded-2xl border border-brand-border bg-white p-4 shadow-[0_2px_12px_rgba(0,59,82,0.03)]">
        <form method="POST" action="{{ route('admin.pricing-plans.source.update') }}" class="flex flex-col sm:flex-row sm:items-center gap-3">
            @csrf
            @method('PUT')

            <div class="flex flex-1 min-w-0 items-center overflow-hidden rounded-xl border border-brand-border bg-[#f8fafb] focus-within:border-brand-dark-green focus-within:bg-white transition-colors">
                <span class="shrink-0 bg-[#e9f8ef] px-3 py-2 text-[11px] font-bold uppercase tracking-wider text-brand-dark-green border-r border-brand-border">
                    GET API
                </span>
                <input
                    type="url"
                    name="pricing_api_url"
                    value="{{ old('pricing_api_url', $pricingApiUrl) }}"
                    required
                    class="w-full min-w-0 bg-transparent px-3 py-2 font-mono text-[12.5px] text-brand-navy focus:outline-none"
                >
            </div>

            <div class="flex shrink-0 items-center gap-2">
                <button type="submit" class="rounded-xl bg-brand-dark-green px-4 py-2 text-[12.5px] font-semibold text-white hover:bg-[#056d39] transition-colors cursor-pointer">
                    Save &amp; Sync API
                </button>
                <a href="{{ route('admin.pricing-plans.index', ['refresh' => 1]) }}" class="rounded-xl border border-brand-border bg-white px-4 py-2 text-[12.5px] font-semibold text-brand-navy hover:bg-brand-mint transition-colors">
                    Refresh
                </a>
            </div>
        </form>
        @error('pricing_api_url')
            <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Tabs & Search --}}
    <div class="flex flex-wrap items-center justify-between gap-3 mb-3 text-[12.5px]">
        <div class="flex flex-wrap items-center gap-1.5 text-brand-navy-muted">
            <a href="{{ route('admin.pricing-plans.index') }}" class="{{ $billing === '' ? 'font-bold text-brand-navy' : 'font-medium text-brand-dark-green hover:underline' }}">
                All <span class="text-brand-navy-muted font-normal">({{ $stats['total'] }})</span>
            </a>
            <span class="text-brand-border">|</span>
            <a href="{{ route('admin.pricing-plans.index', ['billing' => 'annual']) }}" class="{{ $billing === 'annual' ? 'font-bold text-brand-navy' : 'font-medium text-brand-dark-green hover:underline' }}">
                Annual <span class="text-brand-navy-muted font-normal">({{ $stats['annual'] }})</span>
            </a>
            <span class="text-brand-border">|</span>
            <a href="{{ route('admin.pricing-plans.index', ['billing' => 'monthly']) }}" class="{{ $billing === 'monthly' ? 'font-bold text-brand-navy' : 'font-medium text-brand-dark-green hover:underline' }}">
                Monthly <span class="text-brand-navy-muted font-normal">({{ $stats['monthly'] }})</span>
            </a>
        </div>

        <form method="GET" action="{{ route('admin.pricing-plans.index') }}" class="flex flex-wrap items-center gap-2">
            @if ($billing !== '')
                <input type="hidden" name="billing" value="{{ $billing }}">
            @endif
            <input
                type="search"
                name="q"
                value="{{ $search }}"
                placeholder="Search API plans..."
                class="rounded-lg border border-brand-border bg-white px-3 py-1.5 text-[12.5px] text-brand-navy placeholder:text-brand-navy-muted/60 focus:border-brand-dark-green focus:outline-none"
            >
            <button type="submit" class="rounded-lg border border-brand-dark-green bg-[#eefaf3] px-3.5 py-1.5 text-[12.5px] font-semibold text-brand-dark-green hover:bg-brand-dark-green hover:text-white transition-colors cursor-pointer">
                Filter
            </button>
        </form>
    </div>

    {{-- Read-Only API Plans Table --}}
    <div class="overflow-hidden rounded-xl border border-brand-border bg-white shadow-[0_2px_12px_rgba(0,59,82,0.03)]">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[780px] text-left text-[13px]">
                <thead class="border-b border-brand-border bg-brand-mint text-[12px] font-bold text-brand-navy">
                    <tr>
                        <th class="px-4 py-3">Plan</th>
                        <th class="px-4 py-3 w-24">Billing</th>
                        <th class="px-4 py-3 w-36">Price</th>
                        <th class="px-4 py-3">Features</th>
                        <th class="px-4 py-3 w-32 text-right">Register URL</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-brand-border/70">
                    @forelse ($plans as $plan)
                        <tr class="hover:bg-[#f6fbf9]/70 transition-colors align-top">
                            <td class="px-4 py-3.5">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-bold text-brand-navy">{{ $plan->name }}</span>
                                    @if ($plan->is_recommended)
                                        <span class="rounded-full bg-brand-green px-2 py-0.5 text-[10px] font-semibold text-white">Recommended</span>
                                    @endif
                                </div>
                                <p class="mt-1 text-xs text-brand-navy-muted leading-relaxed">{{ $plan->description }}</p>
                            </td>
                            <td class="px-4 py-3.5 capitalize text-xs font-semibold text-brand-navy">
                                {{ $plan->billing_cycle }}
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <span class="font-extrabold text-brand-navy">{{ $plan->price }}</span>
                                <span class="text-xs font-normal text-brand-navy-muted">{{ $plan->period }}</span>
                                <p class="mt-0.5 text-[11px] text-brand-navy-muted">{{ $plan->gst_note }}</p>
                            </td>
                            <td class="px-4 py-3.5">
                                <ul class="space-y-1 text-xs text-brand-navy">
                                    @foreach ($plan->features ?? [] as $feature)
                                        <li class="flex items-start gap-1.5">
                                            <span class="mt-1 h-1.5 w-1.5 shrink-0 rounded-full bg-brand-dark-green"></span>
                                            <span>{{ $feature }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </td>
                            <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                @if ($plan->cta_url)
                                    <a href="{{ $plan->cta_url }}" target="_blank" rel="noopener noreferrer" class="text-xs font-semibold text-brand-dark-green hover:underline">
                                        Open Link &nearr;
                                    </a>
                                @else
                                    <span class="text-xs text-brand-navy-muted">&mdash;</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-sm text-brand-navy-muted">
                                No pricing plans returned from the API.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Read-Only Meta Conversation Rates from API --}}
    <div class="mt-6 rounded-2xl border border-brand-border bg-white p-5 shadow-[0_2px_12px_rgba(0,59,82,0.03)]">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="text-sm font-bold text-brand-navy uppercase tracking-wide">{{ $metaRates->title }}</h2>
                <p class="mt-0.5 text-xs text-brand-navy-muted">{{ $metaRates->subtitle }} (Read-only from API)</p>
            </div>

            <div class="inline-flex flex-wrap items-center rounded-xl border border-brand-border bg-[#f8fbf9] px-5 py-3 divide-x divide-brand-border text-[12.5px] text-brand-navy-muted">
                <div class="pr-4 sm:pr-5">
                    Authentication <span class="ml-1.5 text-[15px] font-extrabold text-brand-navy">{{ $metaRates->authentication_rate }}</span>
                </div>
                <div class="px-4 sm:px-5">
                    Utility <span class="ml-1.5 text-[15px] font-extrabold text-brand-navy">{{ $metaRates->utility_rate }}</span>
                </div>
                <div class="pl-4 sm:pl-5">
                    Marketing <span class="ml-1.5 text-[15px] font-extrabold text-brand-navy">{{ $metaRates->marketing_rate }}</span>
                </div>
            </div>
        </div>
    </div>
@endsection
