@extends('layouts.admin')

@section('title', 'Pricing Plans - Admin | 247Marketing')

@section('content')
    <div class="flex flex-wrap items-center gap-3 mb-4">
        <h1 class="text-[22px] font-bold text-brand-navy">Pricing Plans</h1>
        <a href="{{ route('admin.pricing-plans.create') }}" class="rounded-lg border border-brand-dark-green bg-white px-3 py-1 text-[12.5px] font-semibold text-brand-dark-green hover:bg-brand-dark-green hover:text-white transition-colors">
            Add New Plan
        </a>
    </div>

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
                placeholder="Search plans..."
                class="rounded-lg border border-brand-border bg-white px-3 py-1.5 text-[12.5px] text-brand-navy placeholder:text-brand-navy-muted/60 focus:border-brand-dark-green focus:outline-none"
            >
            <button type="submit" class="rounded-lg border border-brand-dark-green bg-[#eefaf3] px-3.5 py-1.5 text-[12.5px] font-semibold text-brand-dark-green hover:bg-brand-dark-green hover:text-white transition-colors cursor-pointer">
                Filter
            </button>
        </form>
    </div>

    <div class="overflow-hidden rounded-xl border border-brand-border bg-white shadow-[0_2px_12px_rgba(0,59,82,0.03)]">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-[13px]">
                <thead class="border-b border-brand-border bg-brand-mint text-[12.5px] font-bold text-brand-navy">
                    <tr>
                        <th class="px-4 py-3 w-16">Order</th>
                        <th class="px-4 py-3">Plan</th>
                        <th class="px-4 py-3">Billing</th>
                        <th class="px-4 py-3">Price</th>
                        <th class="px-4 py-3 w-24">Status</th>
                        <th class="px-4 py-3 w-44 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-brand-border/70">
                    @forelse ($plans as $plan)
                        <tr class="hover:bg-[#f6fbf9]/70 transition-colors">
                            <td class="px-4 py-3 font-bold text-brand-navy">#{{ $plan->sort_order }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('admin.pricing-plans.edit', $plan) }}" class="font-bold text-brand-navy hover:text-brand-dark-green">
                                        {{ $plan->name }}
                                    </a>
                                    @if ($plan->is_recommended)
                                        <span class="rounded-full bg-brand-green px-2 py-0.5 text-[10px] font-semibold text-white">Recommended</span>
                                    @endif
                                </div>
                                <p class="mt-0.5 text-xs text-brand-navy-muted line-clamp-1">{{ $plan->description }}</p>
                            </td>
                            <td class="px-4 py-3 capitalize text-xs font-semibold text-brand-navy">{{ $plan->billing_cycle }}</td>
                            <td class="px-4 py-3 font-bold text-brand-navy">{{ $plan->price }} <span class="text-xs font-normal text-brand-navy-muted">{{ $plan->period }}</span></td>
                            <td class="px-4 py-3">
                                <form method="POST" action="{{ route('admin.pricing-plans.toggle-active', $plan) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-bold cursor-pointer {{ $plan->is_active ? 'bg-[#e9f8ef] text-brand-dark-green' : 'bg-gray-100 text-gray-600' }}">
                                        {{ $plan->is_active ? 'Active' : 'Hidden' }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('admin.pricing-plans.edit', $plan) }}" class="text-xs font-semibold text-brand-dark-green hover:underline">Edit</a>
                                <form method="POST" action="{{ route('admin.pricing-plans.destroy', $plan) }}" class="inline" onsubmit="return confirm('Delete this pricing plan?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-red-600 hover:underline cursor-pointer">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-sm text-brand-navy-muted">
                                No pricing plans found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $plans->links() }}
    </div>

    {{-- Meta Conversation Rates --}}
    <div class="mt-8 rounded-2xl border border-brand-border bg-white p-6 shadow-[0_2px_12px_rgba(0,59,82,0.03)]">
        <div class="mb-4">
            <h2 class="text-base font-bold text-brand-navy">Meta Conversation Rates</h2>
            <p class="text-xs text-brand-navy-muted">Displayed in the bottom bar on the public Pricing page.</p>
        </div>

        <form method="POST" action="{{ route('admin.pricing-plans.meta-rates.update') }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1">Section Title</label>
                    <input type="text" name="title" value="{{ old('title', $metaRates->title) }}" required class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1">Subtitle</label>
                    <input type="text" name="subtitle" value="{{ old('subtitle', $metaRates->subtitle) }}" required class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1">Authentication Rate</label>
                    <input type="text" name="authentication_rate" value="{{ old('authentication_rate', $metaRates->authentication_rate) }}" required class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1">Utility Rate</label>
                    <input type="text" name="utility_rate" value="{{ old('utility_rate', $metaRates->utility_rate) }}" required class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1">Marketing Rate</label>
                    <input type="text" name="marketing_rate" value="{{ old('marketing_rate', $metaRates->marketing_rate) }}" required class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                </div>
            </div>

            <div>
                <button type="submit" class="rounded-xl bg-brand-dark-green px-5 py-2 text-sm font-semibold text-white hover:bg-[#056d39] transition-colors cursor-pointer">
                    Save Meta Rates
                </button>
            </div>
        </form>
    </div>
@endsection
