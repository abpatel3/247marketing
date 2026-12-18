@extends('layouts.admin')

@section('title', ($mode === 'create' ? 'Add Pricing Plan' : 'Edit Pricing Plan') . ' - Admin | 247Marketing')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <h1 class="text-[22px] font-bold text-brand-navy">
            {{ $mode === 'create' ? 'Add New Pricing Plan' : 'Edit Plan: ' . $plan->name }}
        </h1>
        <a href="{{ route('admin.pricing-plans.index') }}" class="rounded-lg border border-brand-border bg-white px-3.5 py-1.5 text-[12.5px] font-semibold text-brand-navy hover:bg-brand-mint transition-colors">
            &larr; Back to Plans
        </a>
    </div>

    <form
        method="POST"
        action="{{ $mode === 'create' ? route('admin.pricing-plans.store') : route('admin.pricing-plans.update', $plan) }}"
        class="max-w-3xl rounded-2xl border border-brand-border bg-white p-6 shadow-[0_2px_12px_rgba(0,59,82,0.03)] space-y-5"
    >
        @csrf
        @if ($mode === 'edit')
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1.5">Plan Name</label>
                <input type="text" name="name" value="{{ old('name', $plan->name) }}" required class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1.5">Billing Cycle</label>
                <select name="billing_cycle" class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                    <option value="annual" {{ old('billing_cycle', $plan->billing_cycle) === 'annual' ? 'selected' : '' }}>Annual</option>
                    <option value="monthly" {{ old('billing_cycle', $plan->billing_cycle) === 'monthly' ? 'selected' : '' }}>Monthly</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1.5">Price</label>
                <input type="text" name="price" value="{{ old('price', $plan->price) }}" placeholder="₹16,000" required class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                @error('price')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1.5">Period</label>
                <input type="text" name="period" value="{{ old('period', $plan->period) }}" placeholder="/ year" required class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                @error('period')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1.5">GST Note</label>
                <input type="text" name="gst_note" value="{{ old('gst_note', $plan->gst_note) }}" required class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                @error('gst_note')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1.5">Sort Order</label>
                <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $plan->sort_order) }}" required class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                @error('sort_order')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1.5">Short Description</label>
            <textarea name="description" rows="2" required class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">{{ old('description', $plan->description) }}</textarea>
            @error('description')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1.5">Features (one per line)</label>
            <textarea name="features_text" rows="5" required class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">{{ old('features_text', implode("\n", $plan->features ?? [])) }}</textarea>
            @error('features_text')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1.5">Button Text</label>
                <input type="text" name="cta_text" value="{{ old('cta_text', $plan->cta_text) }}" required class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1.5">Button URL (optional, defaults to Contact)</label>
                <input type="text" name="cta_url" value="{{ old('cta_url', $plan->cta_url) }}" placeholder="https://..." class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-6">
            <label class="inline-flex items-center gap-2 text-sm font-medium text-brand-navy">
                <input type="checkbox" name="is_recommended" value="1" {{ old('is_recommended', $plan->is_recommended) ? 'checked' : '' }} class="h-4 w-4 rounded border-brand-border text-brand-dark-green focus:ring-brand-dark-green">
                <span>Recommended badge</span>
            </label>
            <label class="inline-flex items-center gap-2 text-sm font-medium text-brand-navy">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $plan->is_active) ? 'checked' : '' }} class="h-4 w-4 rounded border-brand-border text-brand-dark-green focus:ring-brand-dark-green">
                <span>Active (show on /pricing)</span>
            </label>
        </div>

        <div class="pt-2 flex items-center gap-3">
            <button type="submit" class="rounded-xl bg-brand-dark-green px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#056d39] transition-colors cursor-pointer">
                {{ $mode === 'create' ? 'Create Plan' : 'Save Changes' }}
            </button>
            <a href="{{ route('admin.pricing-plans.index') }}" class="text-sm font-semibold text-brand-navy-muted hover:text-brand-navy">Cancel</a>
        </div>
    </form>
@endsection
