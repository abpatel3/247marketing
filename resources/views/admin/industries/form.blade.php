@extends('layouts.admin')

@section('title', ($mode === 'create' ? 'Add Industry' : 'Edit Industry') . ' - Admin | 247Marketing')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <h1 class="text-[22px] font-bold text-brand-navy">
            {{ $mode === 'create' ? 'Add New Industry' : 'Edit Industry: ' . $industry->title }}
        </h1>
        <a href="{{ route('admin.industries.index') }}" class="rounded-lg border border-brand-border bg-white px-3.5 py-1.5 text-[12.5px] font-semibold text-brand-navy hover:bg-brand-mint transition-colors">
            &larr; Back to Industries
        </a>
    </div>

    <form
        method="POST"
        action="{{ $mode === 'create' ? route('admin.industries.store') : route('admin.industries.update', $industry) }}"
        enctype="multipart/form-data"
        class="max-w-3xl rounded-2xl border border-brand-border bg-white p-6 shadow-[0_2px_12px_rgba(0,59,82,0.03)] space-y-5"
    >
        @csrf
        @if ($mode === 'edit')
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1.5">Display Number</label>
                <input type="text" name="number" value="{{ old('number', $industry->number) }}" required class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                @error('number')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1.5">Sort Order</label>
                <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $industry->sort_order) }}" required class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                @error('sort_order')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1.5">Card Border</label>
                <select name="border_color" class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                    <option value="border-brand-green" {{ old('border_color', $industry->border_color) === 'border-brand-green' ? 'selected' : '' }}>Brand Green</option>
                    <option value="border-[#4bc879]" {{ old('border_color', $industry->border_color) === 'border-[#4bc879]' ? 'selected' : '' }}>Mint Green</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1.5">Title</label>
            <input type="text" name="title" value="{{ old('title', $industry->title) }}" required class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
            @error('title')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1.5">Description</label>
            <textarea name="description" rows="3" required class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">{{ old('description', $industry->description) }}</textarea>
            @error('description')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1.5">Footer Highlight Text</label>
            <input type="text" name="footer_text" value="{{ old('footer_text', $industry->footer_text) }}" required class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
            @error('footer_text')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1.5">Industry Photo {{ $mode === 'edit' ? '(leave blank to keep current)' : '' }}</label>
            @if ($industry->image_path)
                <img src="{{ $industry->image_url }}" alt="{{ $industry->title }}" class="mb-2.5 h-28 w-24 rounded-xl object-cover border border-brand-border">
            @endif
            <input type="file" name="image" accept="image/*" {{ $mode === 'create' ? 'required' : '' }} class="block w-full text-sm text-brand-navy file:mr-3 file:rounded-lg file:border-0 file:bg-[#eefaf3] file:px-3.5 file:py-2 file:text-xs file:font-semibold file:text-brand-dark-green hover:file:bg-[#d7f3e3]">
            @error('image')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div class="flex items-center gap-2">
            <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $industry->is_active) ? 'checked' : '' }} class="h-4 w-4 rounded border-brand-border text-brand-dark-green focus:ring-brand-dark-green">
            <label for="is_active" class="text-sm font-medium text-brand-navy">Active (show on home page)</label>
        </div>

        <div class="pt-2 flex items-center gap-3">
            <button type="submit" class="rounded-xl bg-brand-dark-green px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#056d39] transition-colors cursor-pointer">
                {{ $mode === 'create' ? 'Create Industry' : 'Save Changes' }}
            </button>
            <a href="{{ route('admin.industries.index') }}" class="text-sm font-semibold text-brand-navy-muted hover:text-brand-navy">Cancel</a>
        </div>
    </form>
@endsection
