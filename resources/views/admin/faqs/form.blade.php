@extends('layouts.admin')

@section('title', ($mode === 'create' ? 'Add FAQ' : 'Edit FAQ') . ' - Admin | 247Marketing')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <h1 class="text-[22px] font-bold text-brand-navy">
            {{ $mode === 'create' ? 'Add New FAQ' : 'Edit FAQ' }}
        </h1>
        <a href="{{ route('admin.faqs.index') }}" class="rounded-lg border border-brand-border bg-white px-3.5 py-1.5 text-[12.5px] font-semibold text-brand-navy hover:bg-brand-mint transition-colors">
            &larr; Back to FAQs
        </a>
    </div>

    <form
        method="POST"
        action="{{ $mode === 'create' ? route('admin.faqs.store') : route('admin.faqs.update', $faq) }}"
        class="max-w-3xl rounded-2xl border border-brand-border bg-white p-6 shadow-[0_2px_12px_rgba(0,59,82,0.03)] space-y-5"
    >
        @csrf
        @if ($mode === 'edit')
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1.5">Category</label>
                <input type="text" name="category" value="{{ old('category', $faq->category) }}" required placeholder="e.g. GETTING STARTED, PRICING" class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                @error('category')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1.5">Sort Order</label>
                <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $faq->sort_order) }}" required class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                @error('sort_order')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1.5">Question</label>
            <input type="text" name="question" value="{{ old('question', $faq->question) }}" required class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
            @error('question')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1.5">Answer</label>
            <textarea name="answer" rows="4" required class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">{{ old('answer', $faq->answer) }}</textarea>
            @error('answer')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div class="flex flex-wrap items-center gap-6 rounded-xl border border-brand-border bg-[#f6fbf9] px-4 py-3">
            <label class="inline-flex items-center gap-2 text-sm font-semibold text-brand-navy cursor-pointer">
                <input type="checkbox" name="show_on_home" value="1" {{ old('show_on_home', $faq->show_on_home) ? 'checked' : '' }} class="h-4 w-4 rounded border-brand-border text-brand-dark-green focus:ring-brand-dark-green">
                <span>Show on Home Page</span>
            </label>
            <label class="inline-flex items-center gap-2 text-sm font-medium text-brand-navy cursor-pointer">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $faq->is_active) ? 'checked' : '' }} class="h-4 w-4 rounded border-brand-border text-brand-dark-green focus:ring-brand-dark-green">
                <span>Active (visible on site)</span>
            </label>
        </div>

        <div class="pt-2 flex items-center gap-3">
            <button type="submit" class="rounded-xl bg-brand-dark-green px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#056d39] transition-colors cursor-pointer">
                {{ $mode === 'create' ? 'Create FAQ' : 'Save Changes' }}
            </button>
            <a href="{{ route('admin.faqs.index') }}" class="text-sm font-semibold text-brand-navy-muted hover:text-brand-navy">Cancel</a>
        </div>
    </form>
@endsection
