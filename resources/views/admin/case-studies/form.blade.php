@extends('layouts.admin')

@section('title', ($mode === 'create' ? 'Add Case Study' : 'Edit Case Study') . ' - Admin | 247Marketing')

@php
    $contentHtml = old('content');
    if ($contentHtml === null) {
        if (! empty($caseStudy->content)) {
            $contentHtml = $caseStudy->content;
        } else {
            $contentHtml = '';
            $toParagraphs = function (?string $text): string {
                if (! $text) return '';
                $out = '';
                foreach (preg_split('/\r\n\r\n|\n\n/', trim($text)) as $p) {
                    $p = trim($p);
                    if ($p !== '') {
                        $out .= '<p>' . nl2br(e($p)) . '</p>';
                    }
                }
                return $out;
            };

            $contentHtml .= $toParagraphs($caseStudy->intro);

            foreach ($caseStudy->sections ?? [] as $sec) {
                if (! empty($sec['heading'])) {
                    $contentHtml .= '<h2>' . e($sec['heading']) . '</h2>';
                }
                $contentHtml .= $toParagraphs($sec['body'] ?? '');
            }

            if (! empty($caseStudy->workflows)) {
                $contentHtml .= '<h2>' . e($caseStudy->workflows_heading ?: 'Where WhatsApp Fits Across the Journey') . '</h2>';
                if (! empty($caseStudy->workflows_intro)) {
                    $contentHtml .= '<p>' . e($caseStudy->workflows_intro) . '</p>';
                }
                $contentHtml .= '<ul>';
                foreach ($caseStudy->workflows as $wf) {
                    $contentHtml .= '<li><strong>' . e($wf['label'] ?? '') . ':</strong> ' . e($wf['description'] ?? '') . '</li>';
                }
                $contentHtml .= '</ul>';
            }
        }
    }
@endphp

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
        <div class="flex items-center gap-3">
            <h1 class="text-[22px] font-bold text-brand-navy">
                {{ $mode === 'create' ? 'Add New Case Study' : 'Edit Case Study' }}
            </h1>
            <a href="{{ route('admin.case-studies.index') }}" class="rounded-lg border border-brand-border bg-white px-3 py-1 text-[12px] font-semibold text-brand-navy hover:bg-brand-mint transition-colors">
                &larr; All Case Studies
            </a>
        </div>
        @if ($mode === 'edit')
            <a href="{{ route('case-studies.show', $caseStudy->slug) }}" target="_blank" class="rounded-lg border border-brand-dark-green bg-white px-3.5 py-1.5 text-[12.5px] font-semibold text-brand-dark-green hover:bg-brand-dark-green hover:text-white transition-colors">
                View Case Study &nearr;
            </a>
        @endif
    </div>

    <form
        method="POST"
        action="{{ $mode === 'create' ? route('admin.case-studies.store') : route('admin.case-studies.update', $caseStudy) }}"
        enctype="multipart/form-data"
    >
        @csrf
        @if ($mode === 'edit')
            @method('PUT')
        @endif

        {{-- WordPress 2-Column Layout --}}
        <div class="grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_300px] gap-5 items-start">

            {{-- Left Main Editor Column --}}
            <div class="space-y-4 min-w-0">
                {{-- Title + Permalink --}}
                <div class="rounded-xl border border-brand-border bg-white p-4 shadow-[0_2px_10px_rgba(0,59,82,0.03)] space-y-3">
                    <div>
                        <input
                            type="text"
                            id="cs-title-input"
                            name="title"
                            value="{{ old('title', $caseStudy->title) }}"
                            required
                            placeholder="Add case study title"
                            class="w-full rounded-lg border border-brand-border px-3.5 py-2.5 text-[18px] font-bold text-brand-navy placeholder:text-brand-navy-muted/50 focus:border-brand-dark-green focus:outline-none"
                        >
                        @error('title')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex flex-wrap items-center gap-2 text-[12.5px] text-brand-navy-muted">
                        <span class="font-semibold text-brand-navy">Permalink:</span>
                        <span>{{ url('/case-studies') }}/</span>
                        <input
                            type="text"
                            id="cs-slug-input"
                            name="slug"
                            value="{{ old('slug', $caseStudy->slug) }}"
                            placeholder="auto-from-badge"
                            class="rounded-md border border-brand-border bg-[#f6fbf9] px-2.5 py-1 text-[12.5px] font-medium text-brand-dark-green focus:border-brand-dark-green focus:bg-white focus:outline-none"
                        >
                        @error('slug')<span class="text-xs text-red-600">{{ $message }}</span>@enderror
                    </div>

                    <div>
                        <label class="block text-[12px] font-bold text-brand-navy mb-1">Hero Subtitle *</label>
                        <textarea id="cs-subtitle-input" name="subtitle" rows="2" required placeholder="Short summary shown under the hero title..." class="w-full rounded-lg border border-brand-border px-3 py-2 text-[13.5px] text-brand-navy focus:border-brand-dark-green focus:outline-none">{{ old('subtitle', $caseStudy->subtitle) }}</textarea>
                        @error('subtitle')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>

                {{-- CKEditor 5 Rich Text Content (same as Blog) --}}
                <div class="rounded-xl border border-brand-border bg-white p-4 shadow-[0_2px_10px_rgba(0,59,82,0.03)]">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                        <div>
                            <span class="text-[12.5px] font-bold text-brand-navy">Case Study Content *</span>
                            <span class="ml-2 text-[11px] text-brand-navy-muted">Use <strong>Heading 2</strong> for sections (auto-generates Table of Contents)</span>
                        </div>
                        <span class="text-[11px] font-medium text-brand-navy-muted">Use <strong>Source</strong> to edit HTML</span>
                    </div>

                    <textarea
                        id="post-content-editor"
                        name="content"
                        data-upload-url="{{ route('admin.blogs.upload-image') }}"
                        data-csrf="{{ csrf_token() }}"
                        class="hidden"
                    >{{ $contentHtml }}</textarea>
                    @error('content')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror

                    <style>
                        .ck.ck-editor {
                            border-radius: 0.75rem;
                            overflow: hidden;
                            border: 1px solid #e0e7ea;
                        }
                        .ck.ck-toolbar {
                            background: #eefaf3 !important;
                            border-color: #e0e7ea !important;
                        }
                        .ck.ck-editor__main > .ck-editor__editable {
                            min-height: 460px;
                            padding: 1rem 1.25rem;
                            font-size: 14px;
                            line-height: 1.7;
                            color: #003b52;
                            border-color: #e0e7ea !important;
                        }
                        .ck.ck-editor__main > .ck-editor__editable h2 {
                            font-size: 1.35rem;
                            font-weight: 800;
                            color: #003b52;
                            margin: 1.25rem 0 0.5rem;
                        }
                        .ck.ck-editor__main > .ck-editor__editable h3 {
                            font-size: 1.1rem;
                            font-weight: 700;
                            color: #003b52;
                            margin: 1rem 0 0.4rem;
                        }
                        .ck.ck-editor__main > .ck-editor__editable img {
                            max-width: 100%;
                            border-radius: 0.75rem;
                            margin: 0.75rem 0;
                        }
                    </style>
                </div>

                {{-- FAQs Meta Box --}}
                <div class="rounded-xl border border-brand-border bg-white shadow-[0_2px_10px_rgba(0,59,82,0.03)] overflow-hidden">
                    <div class="flex items-center justify-between border-b border-brand-border bg-brand-mint px-4 py-2.5">
                        <span class="text-[13px] font-bold text-brand-navy">Case Study FAQs</span>
                        <button type="button" onclick="addFaqRow()" class="rounded-md border border-brand-dark-green bg-white px-2.5 py-1 text-[11.5px] font-semibold text-brand-dark-green hover:bg-brand-dark-green hover:text-white transition-colors cursor-pointer">
                            + Add FAQ
                        </button>
                    </div>

                    <div class="p-4 space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[11.5px] font-bold text-brand-navy mb-1">FAQ Heading</label>
                                <input type="text" name="faq_heading" value="{{ old('faq_heading', $caseStudy->faq_heading) }}" required class="w-full rounded-lg border border-brand-border px-3 py-1.5 text-[13px] text-brand-navy focus:border-brand-dark-green focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-[11.5px] font-bold text-brand-navy mb-1">FAQ Subtitle</label>
                                <input type="text" name="faq_subtitle" value="{{ old('faq_subtitle', $caseStudy->faq_subtitle) }}" class="w-full rounded-lg border border-brand-border px-3 py-1.5 text-[13px] text-brand-navy focus:border-brand-dark-green focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-[11.5px] font-bold text-brand-navy mb-1">FAQ Help Box Title</label>
                                <input type="text" name="faq_box_title" value="{{ old('faq_box_title', $caseStudy->faq_box_title) }}" required class="w-full rounded-lg border border-brand-border px-3 py-1.5 text-[13px] text-brand-navy focus:border-brand-dark-green focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-[11.5px] font-bold text-brand-navy mb-1">FAQ Help Box Description</label>
                                <input type="text" name="faq_box_desc" value="{{ old('faq_box_desc', $caseStudy->faq_box_desc) }}" class="w-full rounded-lg border border-brand-border px-3 py-1.5 text-[13px] text-brand-navy focus:border-brand-dark-green focus:outline-none">
                            </div>
                        </div>

                        <div id="faqs-container" class="space-y-3">
                            @foreach ($caseStudy->faqs ?? [['q' => '', 'a' => '']] as $faq)
                                <div class="faq-row rounded-lg border border-brand-border bg-[#f6fbf9] p-3 space-y-2">
                                    <div class="flex items-center justify-between gap-2">
                                        <input type="text" name="faq_questions[]" value="{{ $faq['q'] ?? '' }}" placeholder="Question" class="flex-1 rounded-lg border border-brand-border bg-white px-3 py-1.5 text-[13px] font-semibold text-brand-navy focus:border-brand-dark-green focus:outline-none">
                                        <button type="button" onclick="this.closest('.faq-row').remove()" class="text-xs font-semibold text-red-600 hover:underline cursor-pointer">Remove</button>
                                    </div>
                                    <textarea name="faq_answers[]" rows="2" placeholder="Answer..." class="w-full rounded-lg border border-brand-border bg-white px-3 py-1.5 text-[13px] text-brand-navy focus:border-brand-dark-green focus:outline-none">{{ $faq['a'] ?? '' }}</textarea>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- SEO Settings Meta Box --}}
                <div class="rounded-xl border border-brand-border bg-white shadow-[0_2px_10px_rgba(0,59,82,0.03)] overflow-hidden">
                    <div class="flex items-center justify-between border-b border-brand-border bg-brand-mint px-4 py-2.5">
                        <span class="text-[13px] font-bold text-brand-navy">SEO Settings &amp; Search Preview</span>
                        <span class="text-[11px] font-semibold text-brand-dark-green">Google Snippet</span>
                    </div>

                    <div class="p-4 space-y-4">
                        {{-- Live Google Search Snippet Preview --}}
                        <div class="rounded-xl border border-brand-border bg-[#f8fafb] p-4">
                            <p class="text-[11px] font-bold uppercase tracking-wide text-brand-navy-muted mb-1.5">Search Engine Preview</p>
                            <p id="cs-seo-preview-title" class="text-[17px] font-semibold text-[#1a0dab] leading-snug truncate">
                                {{ old('meta_title', $caseStudy->meta_title) ?: ($caseStudy->title ?: 'Case Study Title') }}
                            </p>
                            <p class="text-[12.5px] text-[#006621] truncate mt-0.5">
                                {{ url('/case-studies') }}/<span id="cs-seo-preview-slug">{{ old('slug', $caseStudy->slug) ?: 'your-case-study' }}</span>
                            </p>
                            <p id="cs-seo-preview-desc" class="text-[13px] text-[#4d5156] leading-relaxed mt-1 line-clamp-2">
                                {{ old('meta_description', $caseStudy->meta_description) ?: ($caseStudy->subtitle ?: 'Meta description preview will appear here.') }}
                            </p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <label class="text-[11.5px] font-bold text-brand-navy">Meta Title</label>
                                    <span id="cs-meta-title-count" class="text-[11px] text-brand-navy-muted">0 / 60</span>
                                </div>
                                <input id="cs-meta-title-input" type="text" name="meta_title" value="{{ old('meta_title', $caseStudy->meta_title) }}" placeholder="Defaults to Hero Title" class="w-full rounded-lg border border-brand-border px-3 py-1.5 text-[13px] text-brand-navy focus:border-brand-dark-green focus:outline-none">
                            </div>

                            <div>
                                <label class="block text-[11.5px] font-bold text-brand-navy mb-1">Focus Keyword</label>
                                <input type="text" name="focus_keyword" value="{{ old('focus_keyword', $caseStudy->focus_keyword) }}" placeholder="e.g. whatsapp for real estate" class="w-full rounded-lg border border-brand-border px-3 py-1.5 text-[13px] text-brand-navy focus:border-brand-dark-green focus:outline-none">
                            </div>
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <label class="text-[11.5px] font-bold text-brand-navy">Meta Description</label>
                                <span id="cs-meta-desc-count" class="text-[11px] text-brand-navy-muted">0 / 160</span>
                            </div>
                            <textarea id="cs-meta-desc-input" name="meta_description" rows="2" placeholder="Defaults to Hero Subtitle" class="w-full rounded-lg border border-brand-border px-3 py-1.5 text-[13px] text-brand-navy focus:border-brand-dark-green focus:outline-none">{{ old('meta_description', $caseStudy->meta_description) }}</textarea>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                            <div>
                                <label class="block text-[11.5px] font-bold text-brand-navy mb-1">Meta Keywords</label>
                                <input type="text" name="meta_keywords" value="{{ old('meta_keywords', $caseStudy->meta_keywords) }}" placeholder="keyword1, keyword2" class="w-full rounded-lg border border-brand-border px-3 py-1.5 text-[13px] text-brand-navy focus:border-brand-dark-green focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-[11.5px] font-bold text-brand-navy mb-1">Canonical URL</label>
                                <input type="text" name="canonical_url" value="{{ old('canonical_url', $caseStudy->canonical_url) }}" placeholder="Optional custom URL" class="w-full rounded-lg border border-brand-border px-3 py-1.5 text-[13px] text-brand-navy focus:border-brand-dark-green focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-[11.5px] font-bold text-brand-navy mb-1">Robots Meta</label>
                                <select name="robots" class="w-full rounded-lg border border-brand-border px-3 py-1.5 text-[13px] text-brand-navy focus:border-brand-dark-green focus:outline-none">
                                    @foreach (['index, follow', 'noindex, follow', 'index, nofollow', 'noindex, nofollow'] as $robotOpt)
                                        <option value="{{ $robotOpt }}" {{ old('robots', $caseStudy->robots ?: 'index, follow') === $robotOpt ? 'selected' : '' }}>{{ $robotOpt }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right WordPress-style Sidebar Column --}}
            <aside class="space-y-4 lg:sticky lg:top-14">
                {{-- Publish Meta Box --}}
                <div class="rounded-xl border border-brand-border bg-white shadow-[0_2px_10px_rgba(0,59,82,0.03)] overflow-hidden">
                    <div class="border-b border-brand-border bg-brand-mint px-4 py-2.5 text-[13px] font-bold text-brand-navy">
                        Publish
                    </div>
                    <div class="p-4 space-y-3 text-[13px]">
                        <label class="flex items-center justify-between cursor-pointer">
                            <span class="font-semibold text-brand-navy">Published / Active</span>
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $caseStudy->is_active) ? 'checked' : '' }} class="h-4 w-4 rounded border-brand-border text-brand-dark-green focus:ring-brand-dark-green">
                        </label>
                        <div>
                            <label class="block text-[11.5px] font-bold text-brand-navy mb-1">Sort Order</label>
                            <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $caseStudy->sort_order) }}" required class="w-full rounded-lg border border-brand-border px-3 py-1.5 text-[13px] text-brand-navy focus:border-brand-dark-green focus:outline-none">
                        </div>
                    </div>
                    <div class="flex items-center justify-between border-t border-brand-border bg-[#f6fbf9] px-4 py-3">
                        <a href="{{ route('admin.case-studies.index') }}" class="text-xs font-semibold text-brand-navy-muted hover:text-brand-navy">Cancel</a>
                        <button type="submit" class="rounded-lg bg-brand-dark-green px-4 py-2 text-[13px] font-semibold text-white hover:bg-[#056d39] transition-colors cursor-pointer">
                            {{ $mode === 'create' ? 'Publish' : 'Update' }}
                        </button>
                    </div>
                </div>

                {{-- Badge / Industry Box --}}
                <div class="rounded-xl border border-brand-border bg-white shadow-[0_2px_10px_rgba(0,59,82,0.03)] overflow-hidden">
                    <div class="border-b border-brand-border bg-brand-mint px-4 py-2.5 text-[13px] font-bold text-brand-navy">
                        Industry Badge
                    </div>
                    <div class="p-4">
                        <input type="text" name="badge" value="{{ old('badge', $caseStudy->badge) }}" required placeholder="e.g. Real Estate" class="w-full rounded-lg border border-brand-border px-3 py-2 text-[13px] text-brand-navy focus:border-brand-dark-green focus:outline-none">
                        @error('badge')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>

                {{-- Featured / Hero Image Box --}}
                <div class="rounded-xl border border-brand-border bg-white shadow-[0_2px_10px_rgba(0,59,82,0.03)] overflow-hidden">
                    <div class="border-b border-brand-border bg-brand-mint px-4 py-2.5 text-[13px] font-bold text-brand-navy">
                        Featured Image
                    </div>
                    <div class="p-4 space-y-3">
                        @if ($caseStudy->hero_image)
                            <img src="{{ $caseStudy->hero_image_url }}" alt="{{ $caseStudy->title }}" class="w-full h-36 rounded-lg object-cover border border-brand-border">
                        @endif
                        <input type="file" name="hero_image_file" accept="image/*" class="block w-full text-xs text-brand-navy file:mr-2.5 file:rounded-lg file:border-0 file:bg-[#eefaf3] file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-brand-dark-green hover:file:bg-[#d7f3e3]">
                    </div>
                </div>

                {{-- Sidebar CTA Box --}}
                <div class="rounded-xl border border-brand-border bg-white shadow-[0_2px_10px_rgba(0,59,82,0.03)] overflow-hidden">
                    <div class="border-b border-brand-border bg-brand-mint px-4 py-2.5 text-[13px] font-bold text-brand-navy">
                        Sidebar CTA Card
                    </div>
                    <div class="p-4 space-y-3">
                        <div>
                            <label class="block text-[11.5px] font-bold text-brand-navy mb-1">CTA Title</label>
                            <input type="text" name="cta_title" value="{{ old('cta_title', $caseStudy->cta_title) }}" required class="w-full rounded-lg border border-brand-border px-3 py-1.5 text-[13px] text-brand-navy focus:border-brand-dark-green focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-[11.5px] font-bold text-brand-navy mb-1">CTA Description</label>
                            <textarea name="cta_description" rows="3" class="w-full rounded-lg border border-brand-border px-3 py-1.5 text-[13px] text-brand-navy focus:border-brand-dark-green focus:outline-none">{{ old('cta_description', $caseStudy->cta_description) }}</textarea>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </form>

    @vite('resources/js/admin-editor.js')

    <script>
        function addFaqRow() {
            const html = `<div class="faq-row rounded-lg border border-brand-border bg-[#f6fbf9] p-3 space-y-2">
                <div class="flex items-center justify-between gap-2">
                    <input type="text" name="faq_questions[]" placeholder="Question" class="flex-1 rounded-lg border border-brand-border bg-white px-3 py-1.5 text-[13px] font-semibold text-brand-navy focus:border-brand-dark-green focus:outline-none">
                    <button type="button" onclick="this.closest('.faq-row').remove()" class="text-xs font-semibold text-red-600 hover:underline cursor-pointer">Remove</button>
                </div>
                <textarea name="faq_answers[]" rows="2" placeholder="Answer..." class="w-full rounded-lg border border-brand-border bg-white px-3 py-1.5 text-[13px] text-brand-navy focus:border-brand-dark-green focus:outline-none"></textarea>
            </div>`;
            document.getElementById('faqs-container').insertAdjacentHTML('beforeend', html);
        }

        document.addEventListener('DOMContentLoaded', function () {
            const titleEl = document.getElementById('cs-title-input');
            const slugEl = document.getElementById('cs-slug-input');
            const subEl = document.getElementById('cs-subtitle-input');
            const metaTitleEl = document.getElementById('cs-meta-title-input');
            const metaDescEl = document.getElementById('cs-meta-desc-input');
            const prevTitle = document.getElementById('cs-seo-preview-title');
            const prevSlug = document.getElementById('cs-seo-preview-slug');
            const prevDesc = document.getElementById('cs-seo-preview-desc');
            const countTitle = document.getElementById('cs-meta-title-count');
            const countDesc = document.getElementById('cs-meta-desc-count');

            function syncSeoPreview() {
                const activeTitle = (metaTitleEl?.value || '').trim() || (titleEl?.value || '').trim() || 'Case Study Title';
                const activeDesc = (metaDescEl?.value || '').trim() || (subEl?.value || '').trim() || 'Meta description preview will appear here.';
                const activeSlug = (slugEl?.value || '').trim() || 'your-case-study';

                if (prevTitle) prevTitle.textContent = activeTitle;
                if (prevDesc) prevDesc.textContent = activeDesc;
                if (prevSlug) prevSlug.textContent = activeSlug;
                if (countTitle) countTitle.textContent = `${(metaTitleEl?.value || '').length} / 60`;
                if (countDesc) countDesc.textContent = `${(metaDescEl?.value || '').length} / 160`;
            }

            [titleEl, slugEl, subEl, metaTitleEl, metaDescEl].forEach(function (el) {
                if (el) el.addEventListener('input', syncSeoPreview);
            });
            syncSeoPreview();
        });
    </script>
@endsection
