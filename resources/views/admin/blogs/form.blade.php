@extends('layouts.admin')

@php
    $isEdit = $blog->exists;

    $contentHtml = old('content');
    if ($contentHtml === null) {
        $toBlocks = fn (array $paragraphs) => collect($paragraphs)
            ->map(fn ($p) => str_starts_with(trim($p), '<') ? $p : '<p>' . e($p) . '</p>')
            ->implode('');

        $contentHtml = $toBlocks($blog->intro ?? []);

        foreach ($blog->sections ?? [] as $sec) {
            if (! empty($sec['heading'])) {
                $contentHtml .= '<h2>' . e($sec['heading']) . '</h2>';
            }
            $contentHtml .= $toBlocks($sec['paragraphs'] ?? []);
        }
    }

    $selectedCat = old('category', $blog->category ?: 'Automation & AI');
    if (! in_array($selectedCat, $categories, true)) {
        $categories[] = $selectedCat;
    }
@endphp

@section('title', ($isEdit ? 'Edit Post' : 'Add New Post') . ' - Admin | 247Marketing')

@section('content')
    <div class="flex flex-wrap items-center gap-3 mb-4">
        <h1 class="text-[22px] font-bold text-brand-navy">
            {{ $isEdit ? 'Edit Post' : 'Add New Post' }}
        </h1>
        @if ($isEdit)
            <a href="{{ route('admin.blogs.create') }}" class="rounded-lg border border-brand-dark-green bg-white px-2.5 py-1 text-[12px] font-semibold text-brand-dark-green hover:bg-brand-dark-green hover:text-white transition-colors">
                Add New Post
            </a>
        @endif
    </div>

    @if ($errors->any())
        <div class="mb-4 rounded-lg border border-red-200 border-l-4 border-l-red-600 bg-white px-4 py-3 text-[13px] text-brand-navy shadow-2xs">
            <p class="font-bold text-red-600 mb-1">Please fix the following errors:</p>
            <ul class="list-disc pl-5 space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        id="wp-post-form"
        method="POST"
        action="{{ $isEdit ? route('admin.blogs.update', $blog) : route('admin.blogs.store') }}"
        enctype="multipart/form-data"
        class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start"
    >
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        {{-- Main Editor Column (Left) --}}
        <div class="lg:col-span-8 xl:col-span-9 space-y-5">
            {{-- Title + Permalink --}}
            <div class="space-y-2">
                <input
                    id="title"
                    name="title"
                    type="text"
                    value="{{ old('title', $blog->title) }}"
                    required
                    placeholder="Add title"
                    class="w-full rounded-xl border border-brand-border bg-white px-4 py-2.5 text-[22px] font-bold text-brand-navy placeholder:text-brand-navy-muted/50 focus:border-brand-dark-green focus:outline-none"
                >

                <div class="flex flex-wrap items-center gap-1.5 text-[12.5px] text-brand-navy-muted">
                    <span class="font-semibold text-brand-navy">Permalink:</span>
                    <span>{{ url('/blog') }}/</span>
                    <span id="slug-display" class="font-semibold text-brand-dark-green">{{ old('slug', $blog->slug) ?: 'your-post-slug' }}</span>
                    <input
                        id="slug"
                        name="slug"
                        type="text"
                        value="{{ old('slug', $blog->slug) }}"
                        class="hidden rounded-lg border border-brand-border bg-white px-2.5 py-0.5 text-[12.5px] text-brand-navy focus:border-brand-dark-green focus:outline-none"
                    >
                    <button type="button" id="toggle-slug-btn" class="rounded border border-brand-border bg-white px-2 py-0.5 text-[11px] font-semibold text-brand-navy hover:border-brand-dark-green hover:text-brand-dark-green cursor-pointer">
                        Edit
                    </button>
                    @if ($isEdit && $blog->is_published)
                        <a href="{{ route('blog.show', $blog->slug) }}" target="_blank" class="ml-2 font-semibold text-brand-dark-green hover:underline">
                            View Post &nearr;
                        </a>
                    @endif
                </div>
            </div>

            {{-- CKEditor 5 (Visual + Source/Code + Image Upload) --}}
            <div class="rounded-xl border border-brand-border bg-white shadow-[0_2px_12px_rgba(0,59,82,0.03)] overflow-hidden">
                <div class="flex items-center justify-between gap-2 border-b border-brand-border bg-brand-mint px-4 py-2">
                    <span class="text-[12.5px] font-bold text-brand-navy">Post Content *</span>
                    <span class="text-[11px] font-medium text-brand-navy-muted">Use <strong>Source</strong> for HTML code &bull; <strong>H2</strong> headings auto-create the Table of Contents</span>
                </div>
                <textarea
                    id="post-content-editor"
                    name="content"
                    data-upload-url="{{ route('admin.blogs.upload-image') }}"
                    data-csrf="{{ csrf_token() }}"
                    class="w-full min-h-[460px] p-5 text-[14.5px] text-brand-navy focus:outline-none"
                >{{ $contentHtml }}</textarea>
            </div>

            <style>
                .ck.ck-editor {
                    --ck-color-base-border: #e0e7ea;
                    --ck-color-toolbar-background: #f3fbf7;
                    --ck-color-toolbar-border: #e0e7ea;
                    --ck-color-focus-border: #068245;
                    --ck-color-button-on-background: #d2f6e5;
                    --ck-color-button-on-color: #068245;
                    --ck-color-button-default-hover-background: #eafbf3;
                }
                .ck.ck-editor__main > .ck-editor__editable {
                    min-height: 460px;
                    padding: 1.25rem 1.5rem;
                    font-size: 15px;
                    line-height: 1.75;
                    color: #2e5e71;
                    border: 0 !important;
                }
                .ck.ck-editor__main > .ck-editor__editable h2 {
                    color: #003b52;
                    font-weight: 700;
                    font-size: 21px;
                    margin: 1.4rem 0 0.6rem;
                }
                .ck.ck-editor__main > .ck-editor__editable h3 {
                    color: #003b52;
                    font-weight: 700;
                    font-size: 17px;
                    margin: 1rem 0 0.5rem;
                }
                .ck.ck-editor__main > .ck-editor__editable img {
                    max-width: 100%;
                    height: auto;
                    border-radius: 0.75rem;
                }
                .ck-source-editing-area textarea {
                    min-height: 460px;
                    background: #051c22 !important;
                    color: #d2f6e5 !important;
                    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace !important;
                    font-size: 13px !important;
                    line-height: 1.6 !important;
                    padding: 1.25rem !important;
                }
            </style>

            {{-- Excerpt Meta Box --}}
            <div class="overflow-hidden rounded-xl border border-brand-border bg-white shadow-[0_2px_12px_rgba(0,59,82,0.03)]">
                <div class="border-b border-brand-border bg-brand-mint px-4 py-2.5">
                    <h2 class="text-[13.5px] font-bold text-brand-navy">Excerpt *</h2>
                </div>
                <div class="p-4">
                    <textarea
                        id="excerpt"
                        name="excerpt"
                        rows="3"
                        required
                        placeholder="Write a short 1-2 sentence summary shown on the Blog Listing page..."
                        class="w-full rounded-lg border border-brand-border px-3 py-2 text-[13.5px] text-brand-navy focus:border-brand-dark-green focus:outline-none"
                    >{{ old('excerpt', $blog->excerpt) }}</textarea>
                </div>
            </div>

            {{-- SEO Meta Box --}}
            <div class="overflow-hidden rounded-xl border border-brand-border bg-white shadow-[0_2px_12px_rgba(0,59,82,0.03)]">
                <div class="flex items-center justify-between gap-2 border-b border-brand-border bg-brand-mint px-4 py-2.5">
                    <h2 class="text-[13.5px] font-bold text-brand-navy">SEO Settings &amp; Google Preview</h2>
                    <span class="rounded-full bg-[#eefaf3] border border-brand-mint-badge px-2.5 py-0.5 text-[11px] font-semibold text-brand-dark-green">
                        Auto-fallback enabled
                    </span>
                </div>
                <div class="p-4 space-y-4">
                    {{-- Live Google Search Snippet Preview --}}
                    <div class="rounded-lg border border-brand-border bg-[#fafcfd] p-4">
                        <div class="text-[11px] font-bold uppercase tracking-wider text-brand-navy-muted mb-1.5">Google Search Preview</div>
                        <div class="text-[12px] text-brand-dark-green truncate">
                            {{ url('/blog') }}/<span id="seo-preview-slug">{{ old('slug', $blog->slug) ?: 'your-post-slug' }}</span>
                        </div>
                        <div id="seo-preview-title" class="mt-0.5 text-[17px] font-semibold text-[#1a0dab] leading-snug line-clamp-1">
                            {{ old('meta_title', $blog->meta_title) ?: (old('title', $blog->title) ?: 'Your Blog Post Title | 247Marketing') }}
                        </div>
                        <div id="seo-preview-desc" class="mt-1 text-[13px] text-[#4d5156] leading-relaxed line-clamp-2">
                            {{ old('meta_description', $blog->meta_description) ?: (old('excerpt', $blog->excerpt) ?: 'Your meta description will appear here. Leave blank to auto-use the post excerpt.') }}
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <label for="meta_title" class="text-[12.5px] font-semibold text-brand-navy">SEO Meta Title</label>
                                <span id="meta-title-count" class="text-[11px] text-brand-navy-muted">0 / 60</span>
                            </div>
                            <input
                                id="meta_title"
                                name="meta_title"
                                type="text"
                                value="{{ old('meta_title', $blog->meta_title) }}"
                                placeholder="Auto-uses Post Title if blank"
                                class="w-full rounded-lg border border-brand-border px-3 py-2 text-[13px] text-brand-navy focus:border-brand-dark-green focus:outline-none"
                            >
                        </div>

                        <div>
                            <label for="focus_keyword" class="block mb-1 text-[12.5px] font-semibold text-brand-navy">Focus Keyword</label>
                            <input
                                id="focus_keyword"
                                name="focus_keyword"
                                type="text"
                                value="{{ old('focus_keyword', $blog->focus_keyword) }}"
                                placeholder="e.g. WhatsApp automation"
                                class="w-full rounded-lg border border-brand-border px-3 py-2 text-[13px] text-brand-navy focus:border-brand-dark-green focus:outline-none"
                            >
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label for="meta_description" class="text-[12.5px] font-semibold text-brand-navy">SEO Meta Description</label>
                            <span id="meta-desc-count" class="text-[11px] text-brand-navy-muted">0 / 160</span>
                        </div>
                        <textarea
                            id="meta_description"
                            name="meta_description"
                            rows="2"
                            placeholder="Auto-uses Excerpt if blank (recommended 120-160 chars)"
                            class="w-full rounded-lg border border-brand-border px-3 py-2 text-[13px] text-brand-navy focus:border-brand-dark-green focus:outline-none"
                        >{{ old('meta_description', $blog->meta_description) }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="sm:col-span-2">
                            <label for="meta_keywords" class="block mb-1 text-[12.5px] font-semibold text-brand-navy">Meta Keywords (comma-separated)</label>
                            <input
                                id="meta_keywords"
                                name="meta_keywords"
                                type="text"
                                value="{{ old('meta_keywords', $blog->meta_keywords) }}"
                                placeholder="whatsapp marketing, whatsapp api, automation"
                                class="w-full rounded-lg border border-brand-border px-3 py-2 text-[13px] text-brand-navy focus:border-brand-dark-green focus:outline-none"
                            >
                        </div>
                        <div>
                            <label for="robots" class="block mb-1 text-[12.5px] font-semibold text-brand-navy">Search Indexing</label>
                            <select
                                id="robots"
                                name="robots"
                                class="w-full rounded-lg border border-brand-border bg-white px-3 py-2 text-[13px] text-brand-navy focus:border-brand-dark-green focus:outline-none"
                            >
                                @foreach (['index, follow' => 'Index & Follow (Recommended)', 'noindex, follow' => 'Noindex, Follow', 'noindex, nofollow' => 'Noindex, Nofollow'] as $val => $label)
                                    <option value="{{ $val }}" {{ old('robots', $blog->robots ?: 'index, follow') === $val ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="canonical_url" class="block mb-1 text-[12.5px] font-semibold text-brand-navy">Canonical URL (optional)</label>
                        <input
                            id="canonical_url"
                            name="canonical_url"
                            type="url"
                            value="{{ old('canonical_url', $blog->canonical_url) }}"
                            placeholder="Auto-uses this post's URL if blank"
                            class="w-full rounded-lg border border-brand-border px-3 py-2 text-[13px] text-brand-navy focus:border-brand-dark-green focus:outline-none"
                        >
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Inspector Sidebar (Meta Boxes) --}}
        <div class="lg:col-span-4 xl:col-span-3 space-y-4">
            {{-- Publish Meta Box --}}
            <div class="overflow-hidden rounded-xl border border-brand-border bg-white shadow-[0_2px_12px_rgba(0,59,82,0.03)]">
                <div class="border-b border-brand-border bg-brand-mint px-3.5 py-2.5">
                    <h2 class="text-[13.5px] font-bold text-brand-navy">Publish</h2>
                </div>
                <div class="p-3.5 space-y-3 text-[12.5px] text-brand-navy-muted">
                    <div class="flex items-center justify-between gap-2">
                        <button type="submit" name="action" value="draft" class="rounded-lg border border-brand-border bg-white px-2.5 py-1 text-[12px] font-semibold text-brand-navy hover:border-brand-dark-green hover:text-brand-dark-green cursor-pointer">
                            Save Draft
                        </button>
                        @if ($isEdit && $blog->is_published)
                            <a href="{{ route('blog.show', $blog->slug) }}" target="_blank" class="rounded-lg border border-brand-mint-badge bg-[#eefaf3] px-2.5 py-1 text-[12px] font-semibold text-brand-dark-green hover:bg-brand-mint-badge">
                                Preview
                            </a>
                        @endif
                    </div>

                    <div class="space-y-2 border-t border-[#eef2f4] pt-3">
                        <div>Status: <strong class="font-bold text-brand-navy">{{ $blog->is_published ? 'Published' : 'Draft' }}</strong></div>
                        <div>
                            <label for="published_at" class="block mb-1 text-brand-navy-muted">Publish Date:</label>
                            <input
                                id="published_at"
                                name="published_at"
                                type="date"
                                value="{{ old('published_at', optional($blog->published_at)->format('Y-m-d') ?? now()->format('Y-m-d')) }}"
                                class="w-full rounded-lg border border-brand-border px-2.5 py-1 text-[12.5px] text-brand-navy focus:border-brand-dark-green focus:outline-none"
                            >
                        </div>
                        <label class="flex items-center gap-2 pt-1 text-brand-navy cursor-pointer">
                            <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $blog->is_featured) ? 'checked' : '' }} class="rounded border-brand-border text-brand-dark-green focus:ring-brand-dark-green">
                            <span>Stick to top (Featured Playbook)</span>
                        </label>
                    </div>
                </div>
                <div class="flex items-center justify-between border-t border-brand-border bg-brand-mint px-3.5 py-2.5">
                    @if ($isEdit)
                        <button type="submit" form="delete-post-form" class="text-[12px] font-medium text-red-600 hover:underline cursor-pointer">
                            Move to Trash
                        </button>
                    @else
                        <span></span>
                    @endif
                    <button type="submit" name="action" value="publish" class="rounded-lg bg-brand-dark-green hover:bg-[#056d3a] px-4 py-1.5 text-[12.5px] font-semibold text-white transition-colors cursor-pointer">
                        {{ $isEdit && $blog->is_published ? 'Update' : 'Publish' }}
                    </button>
                </div>
            </div>

            {{-- Categories Meta Box --}}
            <div class="overflow-hidden rounded-xl border border-brand-border bg-white shadow-[0_2px_12px_rgba(0,59,82,0.03)]">
                <div class="border-b border-brand-border bg-brand-mint px-3.5 py-2.5">
                    <h2 class="text-[13.5px] font-bold text-brand-navy">Categories</h2>
                </div>
                <div class="p-3.5 space-y-2 text-[12.5px]">
                    <div id="category-radios" class="max-h-44 overflow-y-auto space-y-1.5 rounded-lg border border-brand-border bg-[#fafcfd] p-2.5">
                        @foreach ($categories as $cat)
                            <label class="flex items-center gap-2 text-brand-navy cursor-pointer">
                                <input type="radio" name="category" value="{{ $cat }}" {{ $selectedCat === $cat ? 'checked' : '' }} class="text-brand-dark-green focus:ring-brand-dark-green">
                                <span>{{ $cat }}</span>
                            </label>
                        @endforeach
                    </div>

                    <button type="button" id="toggle-new-cat" class="text-[12px] font-semibold text-brand-dark-green hover:underline cursor-pointer">
                        + Add New Category
                    </button>
                    <div id="new-cat-box" class="hidden flex items-center gap-1.5 pt-1">
                        <input id="new-cat-input" type="text" placeholder="Category name" class="w-full rounded-lg border border-brand-border px-2.5 py-1 text-[12.5px] focus:border-brand-dark-green focus:outline-none">
                        <button type="button" id="add-cat-btn" class="rounded-lg border border-brand-mint-badge bg-[#eefaf3] px-2.5 py-1 text-[12px] font-semibold text-brand-dark-green hover:bg-brand-mint-badge cursor-pointer">
                            Add
                        </button>
                    </div>
                </div>
            </div>

            {{-- Featured Image Meta Box --}}
            <div class="overflow-hidden rounded-xl border border-brand-border bg-white shadow-[0_2px_12px_rgba(0,59,82,0.03)]">
                <div class="border-b border-brand-border bg-brand-mint px-3.5 py-2.5">
                    <h2 class="text-[13.5px] font-bold text-brand-navy">Featured image</h2>
                </div>
                <div class="p-3.5 space-y-2.5 text-[12.5px]">
                    <div class="overflow-hidden rounded-lg border border-brand-border bg-[#eefaf3] aspect-16/10">
                        <img id="cover-preview" src="{{ $blog->image_url }}" alt="Featured image preview" class="h-full w-full object-cover">
                    </div>
                    <input
                        id="image"
                        name="image"
                        type="file"
                        accept="image/jpeg,image/png,image/webp"
                        class="block w-full text-[12px] text-brand-navy-muted file:mr-2 file:rounded-lg file:border file:border-brand-mint-badge file:bg-[#eefaf3] file:px-2.5 file:py-1 file:text-[12px] file:font-semibold file:text-brand-dark-green hover:file:bg-brand-mint-badge"
                    >
                    @if ($isEdit && $blog->image)
                        <label class="flex items-center gap-2 text-[12px] text-red-600 cursor-pointer">
                            <input type="checkbox" name="remove_image" value="1">
                            <span>Remove featured image</span>
                        </label>
                    @endif
                </div>
            </div>

            {{-- Sidebar CTA --}}
            <div class="overflow-hidden rounded-xl border border-brand-border bg-white shadow-[0_2px_12px_rgba(0,59,82,0.03)]">
                <div class="border-b border-brand-border bg-brand-mint px-3.5 py-2.5">
                    <h2 class="text-[13.5px] font-bold text-brand-navy">Sidebar CTA</h2>
                </div>
                <div class="p-3.5 space-y-3 text-[12.5px]">
                    @if ($isEdit)
                        <div class="flex items-center justify-between rounded-lg bg-[#eefaf3] border border-brand-mint-badge px-3 py-1.5 text-[12px]">
                            <span class="font-medium text-brand-navy-muted">Auto Read Time:</span>
                            <strong class="font-bold text-brand-dark-green">{{ $blog->read_time }}</strong>
                        </div>
                    @endif
                    <div>
                        <label for="cta_title" class="block mb-1 font-medium text-brand-navy">Sidebar CTA Heading</label>
                        <input
                            id="cta_title"
                            name="cta_title"
                            type="text"
                            value="{{ old('cta_title', $blog->cta_title) }}"
                            class="w-full rounded-lg border border-brand-border px-2.5 py-1.5 text-[12.5px] text-brand-navy focus:border-brand-dark-green focus:outline-none"
                        >
                    </div>
                    <div>
                        <label for="cta_desc" class="block mb-1 font-medium text-brand-navy">Sidebar CTA Text</label>
                        <textarea
                            id="cta_desc"
                            name="cta_desc"
                            rows="3"
                            class="w-full rounded-lg border border-brand-border px-2.5 py-1.5 text-[12.5px] text-brand-navy focus:border-brand-dark-green focus:outline-none"
                        >{{ old('cta_desc', $blog->cta_desc) }}</textarea>
                    </div>
                </div>
            </div>
        </div>
    </form>

    @if ($isEdit)
        <form id="delete-post-form" method="POST" action="{{ route('admin.blogs.destroy', $blog) }}" data-confirm="Permanently delete this post?" data-confirm-title="Delete Blog Post" data-confirm-btn="Delete">@csrf @method('DELETE')</form>
    @endif

    @vite('resources/js/admin-editor.js')

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const titleInput = document.getElementById('title');
            const slugInput = document.getElementById('slug');
            const slugDisplay = document.getElementById('slug-display');
            const toggleSlugBtn = document.getElementById('toggle-slug-btn');
            const imageInput = document.getElementById('image');
            const coverPreview = document.getElementById('cover-preview');

            const slugify = (str) => str.toLowerCase().trim()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-');

            let slugEditedManually = slugInput.value.trim() !== '';
            titleInput?.addEventListener('input', () => {
                if (!slugEditedManually) {
                    slugDisplay.textContent = slugify(titleInput.value) || 'your-post-slug';
                }
            });

            toggleSlugBtn?.addEventListener('click', () => {
                const isHidden = slugInput.classList.contains('hidden');
                slugInput.classList.toggle('hidden', !isHidden);
                slugDisplay.classList.toggle('hidden', isHidden);
                toggleSlugBtn.textContent = isHidden ? 'OK' : 'Edit';
                if (!isHidden) {
                    slugEditedManually = slugInput.value.trim() !== '';
                    slugDisplay.textContent = slugInput.value.trim() || slugify(titleInput.value) || 'your-post-slug';
                } else {
                    slugInput.focus();
                }
            });

            const toggleNewCat = document.getElementById('toggle-new-cat');
            const newCatBox = document.getElementById('new-cat-box');
            const newCatInput = document.getElementById('new-cat-input');
            const addCatBtn = document.getElementById('add-cat-btn');
            const catRadios = document.getElementById('category-radios');

            toggleNewCat?.addEventListener('click', () => newCatBox.classList.toggle('hidden'));
            addCatBtn?.addEventListener('click', () => {
                const val = newCatInput.value.trim();
                if (!val) return;
                const label = document.createElement('label');
                label.className = 'flex items-center gap-2 text-brand-navy cursor-pointer';
                label.innerHTML = `<input type="radio" name="category" value="${val.replace(/"/g, '&quot;')}" checked class="text-brand-dark-green focus:ring-brand-dark-green"><span>${val}</span>`;
                catRadios.appendChild(label);
                newCatInput.value = '';
                newCatBox.classList.add('hidden');
            });

            imageInput?.addEventListener('change', (e) => {
                const file = e.target.files?.[0];
                if (file) coverPreview.src = URL.createObjectURL(file);
            });

            // Live SEO Preview & Character Counters
            const excerptInput = document.getElementById('excerpt');
            const metaTitleInput = document.getElementById('meta_title');
            const metaDescInput = document.getElementById('meta_description');
            const seoPreviewTitle = document.getElementById('seo-preview-title');
            const seoPreviewDesc = document.getElementById('seo-preview-desc');
            const seoPreviewSlug = document.getElementById('seo-preview-slug');
            const metaTitleCount = document.getElementById('meta-title-count');
            const metaDescCount = document.getElementById('meta-desc-count');

            const updateSeoPreview = () => {
                const activeTitle = metaTitleInput?.value.trim() || titleInput?.value.trim() || 'Your Blog Post Title';
                const activeDesc = metaDescInput?.value.trim() || excerptInput?.value.trim() || 'Your meta description will appear here.';
                const activeSlug = slugInput?.value.trim() || slugify(titleInput?.value || '') || 'your-post-slug';

                if (seoPreviewTitle) seoPreviewTitle.textContent = metaTitleInput?.value.trim() ? activeTitle : `${activeTitle} | 247Marketing`;
                if (seoPreviewDesc) seoPreviewDesc.textContent = activeDesc;
                if (seoPreviewSlug) seoPreviewSlug.textContent = activeSlug;
                if (metaTitleCount) metaTitleCount.textContent = `${(metaTitleInput?.value || '').length} / 60`;
                if (metaDescCount) metaDescCount.textContent = `${(metaDescInput?.value || '').length} / 160`;
            };

            [titleInput, slugInput, excerptInput, metaTitleInput, metaDescInput].forEach((el) => {
                el?.addEventListener('input', updateSeoPreview);
            });
            updateSeoPreview();
        });
    </script>
@endsection
