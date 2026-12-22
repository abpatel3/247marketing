@extends('layouts.admin')

@section('title', ($mode === 'create' ? 'Add Page SEO' : 'Edit Page SEO') . ' - Admin | 247Marketing')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <h1 class="text-[22px] font-normal text-[#1d2327]">
            {{ $mode === 'create' ? 'Add New Page SEO' : 'Edit SEO: ' . $pageSeo->page_name }}
        </h1>
        <div class="flex items-center gap-2">
            @if ($mode === 'edit')
                <a href="{{ $pageSeo->full_url }}" target="_blank" class="rounded-lg border border-brand-dark-green bg-white px-3.5 py-1.5 text-[12.5px] font-semibold text-brand-dark-green hover:bg-brand-dark-green hover:text-white transition-colors">
                    View Live Page &nearr;
                </a>
            @endif
            <a href="{{ route('admin.page-seos.index') }}" class="rounded-lg border border-brand-border bg-white px-3.5 py-1.5 text-[12.5px] font-semibold text-brand-navy hover:bg-brand-mint transition-colors">
                &larr; Back to Page SEO
            </a>
        </div>
    </div>

    <form
        method="POST"
        action="{{ $mode === 'create' ? route('admin.page-seos.store') : route('admin.page-seos.update', $pageSeo) }}"
        enctype="multipart/form-data"
    >
        @csrf
        @if ($mode === 'edit')
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_310px] gap-5 items-start">
            {{-- Left Main Column --}}
            <div class="space-y-5 min-w-0">
                {{-- Page Identity --}}
                <div class="rounded-xl border border-brand-border bg-white p-5 shadow-[0_2px_10px_rgba(0,59,82,0.03)] space-y-4">
                    <h2 class="text-sm font-semibold text-brand-navy pb-2 border-b border-brand-border">Page Identification (Auto-Match by URL Path)</h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-brand-navy mb-1">Page Name *</label>
                            <input type="text" name="page_name" value="{{ old('page_name', $pageSeo->page_name) }}" required placeholder="e.g. Product: Instagram Automation" class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                            @error('page_name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-brand-navy mb-1">Group *</label>
                            @php
                                $defaultGroups = ['Core', 'Products', 'Solutions', 'Guides', 'Tools', 'Resources', 'Legal'];
                                $selectedGroup = old('group_name', $pageSeo->group_name ?: 'Core');
                                if (! in_array($selectedGroup, $defaultGroups, true)) {
                                    $defaultGroups[] = $selectedGroup;
                                }
                            @endphp
                            <select name="group_name" required class="w-full rounded-lg border border-brand-border bg-white px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                                @foreach ($defaultGroups as $grp)
                                    <option value="{{ $grp }}" {{ $selectedGroup === $grp ? 'selected' : '' }}>{{ $grp }}</option>
                                @endforeach
                            </select>
                            @error('group_name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wide text-brand-navy mb-1">URL Path *</label>
                        <div class="flex rounded-lg border border-brand-border overflow-hidden focus-within:border-brand-dark-green">
                            <span class="bg-[#f8fafb] border-r border-brand-border px-3 py-2 text-xs font-medium text-brand-navy-muted whitespace-nowrap">{{ url('/') }}/</span>
                            <input id="seo-url-path" type="text" name="url_path" value="{{ old('url_path', $pageSeo->url_path === '/' ? '' : $pageSeo->url_path) }}" placeholder="products/instagram-automation (leave blank for Home)" class="flex-1 min-w-0 px-3 py-2 text-sm text-brand-navy focus:outline-none">
                        </div>
                        <p class="mt-1 text-[11px] text-brand-navy-muted">Any visit to this URL automatically gets the SEO tags, OpenGraph, Twitter Card, and JSON-LD schema below. Leave blank or use <code>/</code> for the Home Page.</p>
                        @error('url_path')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>

                {{-- Google Snippet & SEO Fields --}}
                <div class="rounded-xl border border-brand-border bg-white shadow-[0_2px_10px_rgba(0,59,82,0.03)] overflow-hidden">
                    <div class="flex items-center justify-between border-b border-brand-border bg-brand-mint px-5 py-3">
                        <span class="text-sm font-semibold text-brand-navy">SEO Settings &amp; Search Preview</span>
                        <span class="text-[11px] font-semibold text-brand-dark-green">Google &amp; AI Snippet</span>
                    </div>

                    <div class="p-5 space-y-4">
                        <div class="rounded-xl border border-brand-border bg-[#f8fafb] p-4">
                            <p class="text-[11px] font-semibold uppercase tracking-wide text-brand-navy-muted mb-1.5">Search Engine Preview</p>
                            <p id="ps-preview-title" class="text-[17px] font-semibold text-[#1a0dab] leading-snug truncate">
                                {{ old('meta_title', $pageSeo->meta_title) ?: 'Meta Title Preview' }}
                            </p>
                            <p class="text-[12.5px] text-[#006621] truncate mt-0.5">
                                {{ url('/') }}/<span id="ps-preview-path">{{ old('url_path', $pageSeo->url_path === '/' ? '' : $pageSeo->url_path) }}</span>
                            </p>
                            <p id="ps-preview-desc" class="text-[13px] text-[#4d5156] leading-relaxed mt-1 line-clamp-2">
                                {{ old('meta_description', $pageSeo->meta_description) ?: 'Meta description preview will appear here.' }}
                            </p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <label class="text-xs font-semibold text-brand-navy">Meta Title</label>
                                    <span id="ps-title-count" class="text-[11px] text-brand-navy-muted">0 / 60</span>
                                </div>
                                <input id="ps-title-input" type="text" name="meta_title" value="{{ old('meta_title', $pageSeo->meta_title) }}" placeholder="60 characters ideal" class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-brand-navy mb-1">Focus Keyword</label>
                                <input type="text" name="focus_keyword" value="{{ old('focus_keyword', $pageSeo->focus_keyword) }}" placeholder="e.g. whatsapp business api" class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                            </div>
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <label class="text-xs font-semibold text-brand-navy">Meta Description</label>
                                <span id="ps-desc-count" class="text-[11px] text-brand-navy-muted">0 / 160</span>
                            </div>
                            <textarea id="ps-desc-input" name="meta_description" rows="3" placeholder="150–160 characters ideal for Google & AI answers" class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">{{ old('meta_description', $pageSeo->meta_description) }}</textarea>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-brand-navy mb-1">Meta Keywords</label>
                                <input type="text" name="meta_keywords" value="{{ old('meta_keywords', $pageSeo->meta_keywords) }}" placeholder="keyword1, keyword2, keyword3" class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-brand-navy mb-1">Canonical URL (optional)</label>
                                <input type="text" name="canonical_url" value="{{ old('canonical_url', $pageSeo->canonical_url) }}" placeholder="Defaults to full page URL" class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Sidebar --}}
            <aside class="space-y-4 lg:sticky lg:top-14">
                <div class="rounded-xl border border-brand-border bg-white shadow-[0_2px_10px_rgba(0,59,82,0.03)] overflow-hidden">
                    <div class="border-b border-brand-border bg-brand-mint px-4 py-2.5 text-[13px] font-semibold text-brand-navy">
                        Publish &amp; Sitemap
                    </div>
                    <div class="p-4 space-y-3 text-[13px]">
                        <label class="flex items-center justify-between cursor-pointer">
                            <span class="font-medium text-brand-navy">Active (apply SEO)</span>
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $pageSeo->is_active) ? 'checked' : '' }} class="h-4 w-4 rounded border-brand-border text-brand-dark-green focus:ring-brand-dark-green">
                        </label>
                        <label class="flex items-center justify-between cursor-pointer">
                            <span class="font-medium text-brand-navy">Include in sitemap.xml</span>
                            <input type="checkbox" name="include_in_sitemap" value="1" {{ old('include_in_sitemap', $pageSeo->include_in_sitemap) ? 'checked' : '' }} class="h-4 w-4 rounded border-brand-border text-brand-dark-green focus:ring-brand-dark-green">
                        </label>
                        <div>
                            <label class="block text-[11.5px] font-semibold text-brand-navy mb-1">Sitemap Priority (0.1 – 1.0)</label>
                            <input type="number" step="0.1" min="0.1" max="1.0" name="sitemap_priority" value="{{ old('sitemap_priority', $pageSeo->sitemap_priority) }}" required class="w-full rounded-lg border border-brand-border px-3 py-1.5 text-[13px] text-brand-navy focus:border-brand-dark-green focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-[11.5px] font-semibold text-brand-navy mb-1">Robots Meta</label>
                            <select name="robots" class="w-full rounded-lg border border-brand-border px-3 py-1.5 text-[13px] text-brand-navy focus:border-brand-dark-green focus:outline-none">
                                @foreach (['index, follow', 'noindex, follow', 'index, nofollow', 'noindex, nofollow'] as $robotOpt)
                                    <option value="{{ $robotOpt }}" {{ old('robots', $pageSeo->robots ?: 'index, follow') === $robotOpt ? 'selected' : '' }}>{{ $robotOpt }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11.5px] font-semibold text-brand-navy mb-1">Schema Type (AEO)</label>
                            <select name="schema_type" class="w-full rounded-lg border border-brand-border px-3 py-1.5 text-[13px] text-brand-navy focus:border-brand-dark-green focus:outline-none">
                                @foreach (\App\Models\PageSeo::SCHEMA_TYPES as $val => $label)
                                    <option value="{{ $val }}" {{ old('schema_type', $pageSeo->schema_type ?: 'WebPage') === $val ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="flex items-center justify-between border-t border-brand-border bg-[#f6fbf9] px-4 py-3">
                        <a href="{{ route('admin.page-seos.index') }}" class="text-xs font-semibold text-brand-navy-muted hover:text-brand-navy">Cancel</a>
                        <button type="submit" class="rounded-lg bg-brand-dark-green px-4 py-2 text-[13px] font-semibold text-white hover:bg-[#056d39] transition-colors cursor-pointer">
                            {{ $mode === 'create' ? 'Save Page SEO' : 'Save Changes' }}
                        </button>
                    </div>
                </div>

                <div class="rounded-xl border border-brand-border bg-white shadow-[0_2px_10px_rgba(0,59,82,0.03)] overflow-hidden">
                    <div class="border-b border-brand-border bg-brand-mint px-4 py-2.5 text-[13px] font-semibold text-brand-navy">
                        Social Share Image (OG)
                    </div>
                    <div class="p-4 space-y-3">
                        @if ($pageSeo->og_image)
                            <img src="{{ $pageSeo->og_image_url }}" alt="OG preview" class="w-full h-32 rounded-lg object-cover border border-brand-border">
                            <label class="flex items-center gap-2 text-xs text-red-600 cursor-pointer">
                                <input type="checkbox" name="remove_og_image" value="1" class="h-3.5 w-3.5 rounded border-gray-300">
                                <span>Remove current OG image</span>
                            </label>
                        @endif
                        <input type="file" name="og_image_file" accept="image/*" class="block w-full text-xs text-brand-navy file:mr-2.5 file:rounded-lg file:border-0 file:bg-[#eefaf3] file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-brand-dark-green hover:file:bg-[#d7f3e3]">
                        <p class="text-[11px] text-brand-navy-muted">Recommended: 1200×630 px. Saves to <code>public/assets/uploads/seo</code>.</p>
                    </div>
                </div>
            </aside>
        </div>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const pathEl = document.getElementById('seo-url-path');
            const titleEl = document.getElementById('ps-title-input');
            const descEl = document.getElementById('ps-desc-input');
            const prevTitle = document.getElementById('ps-preview-title');
            const prevPath = document.getElementById('ps-preview-path');
            const prevDesc = document.getElementById('ps-preview-desc');
            const countTitle = document.getElementById('ps-title-count');
            const countDesc = document.getElementById('ps-desc-count');

            function sync() {
                const t = (titleEl?.value || '').trim();
                const d = (descEl?.value || '').trim();
                const p = (pathEl?.value || '').trim().replace(/^\/+|\/+$/g, '');
                if (prevTitle) prevTitle.textContent = t || 'Meta Title Preview';
                if (prevDesc) prevDesc.textContent = d || 'Meta description preview will appear here.';
                if (prevPath) prevPath.textContent = p;
                if (countTitle) countTitle.textContent = `${t.length} / 60`;
                if (countDesc) countDesc.textContent = `${d.length} / 160`;
            }

            [pathEl, titleEl, descEl].forEach(el => el?.addEventListener('input', sync));
            sync();
        });
    </script>
@endsection
