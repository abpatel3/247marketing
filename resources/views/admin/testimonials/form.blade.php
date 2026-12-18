@extends('layouts.admin')

@section('title', ($mode === 'create' ? 'Add Testimonial' : 'Edit Testimonial') . ' - Admin | 247Marketing')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <h1 class="text-[22px] font-bold text-brand-navy">
            {{ $mode === 'create' ? 'Add New Testimonial' : 'Edit Testimonial: ' . $testimonial->name }}
        </h1>
        <a href="{{ route('admin.testimonials.index') }}" class="rounded-lg border border-brand-border bg-white px-3.5 py-1.5 text-[12.5px] font-semibold text-brand-navy hover:bg-brand-mint transition-colors">
            &larr; Back to Testimonials
        </a>
    </div>

    <form
        method="POST"
        action="{{ $mode === 'create' ? route('admin.testimonials.store') : route('admin.testimonials.update', $testimonial) }}"
        enctype="multipart/form-data"
        class="max-w-3xl rounded-2xl border border-brand-border bg-white p-6 shadow-[0_2px_12px_rgba(0,59,82,0.03)] space-y-5"
    >
        @csrf
        @if ($mode === 'edit')
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1.5">Customer Name</label>
                <input type="text" name="name" value="{{ old('name', $testimonial->name) }}" required class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1.5">Sort Order</label>
                <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $testimonial->sort_order) }}" required class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                @error('sort_order')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1.5">Role / Designation</label>
            <input type="text" name="role" value="{{ old('role', $testimonial->role) }}" required class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
            @error('role')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1.5">Quote</label>
            <textarea name="quote" rows="4" required class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">{{ old('quote', $testimonial->quote) }}</textarea>
            @error('quote')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1.5">Customer Photo {{ $mode === 'edit' ? '(leave blank to keep current)' : '' }}</label>
            @if ($testimonial->image_path)
                <img src="{{ $testimonial->image_url }}" alt="{{ $testimonial->name }}" class="mb-2.5 h-24 w-24 rounded-xl object-cover object-top border border-brand-border">
            @endif
            <input type="file" name="image" accept="image/*" {{ $mode === 'create' ? 'required' : '' }} class="block w-full text-sm text-brand-navy file:mr-3 file:rounded-lg file:border-0 file:bg-[#eefaf3] file:px-3.5 file:py-2 file:text-xs file:font-semibold file:text-brand-dark-green hover:file:bg-[#d7f3e3]">
            @error('image')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div class="flex items-center gap-2">
            <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $testimonial->is_active) ? 'checked' : '' }} class="h-4 w-4 rounded border-brand-border text-brand-dark-green focus:ring-brand-dark-green">
            <label for="is_active" class="text-sm font-medium text-brand-navy">Active (show on home page)</label>
        </div>

        <div class="pt-2 flex items-center gap-3">
            <button type="submit" class="rounded-xl bg-brand-dark-green px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#056d39] transition-colors cursor-pointer">
                {{ $mode === 'create' ? 'Create Testimonial' : 'Save Changes' }}
            </button>
            <a href="{{ route('admin.testimonials.index') }}" class="text-sm font-semibold text-brand-navy-muted hover:text-brand-navy">Cancel</a>
        </div>
    </form>
@endsection
