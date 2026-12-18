@extends('layouts.admin')

@section('title', ($mode === 'create' ? 'Add Event' : 'Edit Event') . ' - Admin | 247Marketing')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <h1 class="text-[22px] font-normal text-[#1d2327]">
            {{ $mode === 'create' ? 'Add New Event' : 'Edit Event: ' . $event->title }}
        </h1>
        <div class="flex items-center gap-2">
            @if ($mode === 'edit')
                <a href="{{ route('events.detail', $event->slug) }}" target="_blank" class="rounded-lg border border-brand-dark-green bg-white px-3.5 py-1.5 text-[12.5px] font-semibold text-brand-dark-green hover:bg-brand-dark-green hover:text-white transition-colors">
                    View Detail Page &nearr;
                </a>
            @endif
            <a href="{{ route('admin.events.index') }}" class="rounded-lg border border-brand-border bg-white px-3.5 py-1.5 text-[12.5px] font-semibold text-brand-navy hover:bg-brand-mint transition-colors">
                &larr; Back to Events
            </a>
        </div>
    </div>

    <form
        method="POST"
        action="{{ $mode === 'create' ? route('admin.events.store') : route('admin.events.update', $event) }}"
        enctype="multipart/form-data"
    >
        @csrf
        @if ($mode === 'edit')
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_310px] gap-5 items-start">
            {{-- Left Main Column --}}
            <div class="space-y-5 min-w-0">
                {{-- Basic Info & Overview --}}
                <div class="rounded-xl border border-brand-border bg-white p-5 shadow-[0_2px_10px_rgba(0,59,82,0.03)] space-y-4">
                    <h2 class="text-sm font-semibold text-brand-navy pb-2 border-b border-brand-border">Event Details &amp; Overview</h2>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wide text-brand-navy mb-1">Event Title *</label>
                        <input id="event-title-input" type="text" name="title" value="{{ old('title', $event->title) }}" required class="w-full rounded-lg border border-brand-border px-3 py-2 text-base font-semibold text-brand-navy focus:border-brand-dark-green focus:outline-none">
                        @error('title')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-brand-navy mb-1">URL Slug</label>
                            <input id="event-slug-input" type="text" name="slug" value="{{ old('slug', $event->slug) }}" placeholder="auto-from-title" class="w-full rounded-lg border border-brand-border px-3 py-1.5 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-brand-navy mb-1">Event Date *</label>
                            <input type="date" name="event_date" value="{{ old('event_date', $event->event_date?->format('Y-m-d')) }}" required class="w-full rounded-lg border border-brand-border px-3 py-1.5 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-brand-navy mb-1">Time Label</label>
                            <input type="text" name="time_label" value="{{ old('time_label', $event->time_label) }}" placeholder="4:00 PM - 5:00 PM IST" class="w-full rounded-lg border border-brand-border px-3 py-1.5 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-brand-navy mb-1">City / Location Short</label>
                            <input type="text" name="location_short" value="{{ old('location_short', $event->location_short) }}" placeholder="Ahmedabad, Gujarat" class="w-full rounded-lg border border-brand-border px-3 py-1.5 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-brand-navy mb-1">Booth / Tag Pill</label>
                            <input type="text" name="booth_label" value="{{ old('booth_label', $event->booth_label) }}" placeholder="24/7 Marketing • Booth #A51" class="w-full rounded-lg border border-brand-border px-3 py-1.5 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-brand-navy mb-1">Visitors Badge</label>
                            <input type="text" name="visitors_badge" value="{{ old('visitors_badge', $event->visitors_badge) }}" placeholder="400+ Booth Visitors" class="w-full rounded-lg border border-brand-border px-3 py-1.5 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-brand-navy mb-1">Listing Meta</label>
                            <input type="text" name="location_meta" value="{{ old('location_meta', $event->location_meta) }}" placeholder="Online • 3:30 PM IST • 45 Mins" class="w-full rounded-lg border border-brand-border px-3 py-1.5 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-brand-navy mb-1">Full Venue Address</label>
                            <input type="text" name="venue" value="{{ old('venue', $event->venue) }}" placeholder="GUCEC, Ahmedabad, Gujarat" class="w-full rounded-lg border border-brand-border px-3 py-1.5 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wide text-brand-navy mb-1">Hero Summary *</label>
                        <textarea id="event-desc-input" name="description" rows="2" required class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">{{ old('description', $event->description) }}</textarea>
                        @error('description')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                            <label class="block text-xs font-semibold uppercase tracking-wide text-brand-navy">Event Overview (Rich Text Editor)</label>
                            <span class="text-[11px] font-medium text-brand-navy-muted">Use <strong>Source</strong> to edit HTML</span>
                        </div>
                        @php
                            $overviewVal = old('overview', $event->overview ?? '');
                            if ($overviewVal !== '' && ! preg_match('/<[a-z][\s\S]*>/i', $overviewVal)) {
                                $overviewVal = collect(preg_split('/\r\n\r\n|\n\n/', trim($overviewVal)))
                                    ->map(fn ($p) => '<p>' . e(trim($p)) . '</p>')
                                    ->implode("\n");
                            }
                        @endphp
                        <textarea
                            id="post-content-editor"
                            name="overview"
                            data-upload-url="{{ route('admin.blogs.upload-image') }}"
                            data-csrf="{{ csrf_token() }}"
                            class="hidden"
                        >{{ $overviewVal }}</textarea>
                        @error('overview')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror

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
                                min-height: 280px;
                                padding: 1rem 1.25rem;
                                font-size: 14px;
                                line-height: 1.7;
                                color: #003b52;
                                border-color: #e0e7ea !important;
                            }
                            .ck.ck-editor__main > .ck-editor__editable h2 {
                                font-size: 1.35rem;
                                font-weight: 700;
                                color: #003b52;
                                margin: 1.15rem 0 0.5rem;
                            }
                            .ck.ck-editor__main > .ck-editor__editable h3 {
                                font-size: 1.1rem;
                                font-weight: 600;
                                color: #003b52;
                                margin: 0.9rem 0 0.4rem;
                            }
                            .ck.ck-editor__main > .ck-editor__editable img {
                                max-width: 100%;
                                border-radius: 0.75rem;
                                margin: 0.75rem 0;
                            }
                        </style>
                    </div>
                </div>

                {{-- 1. Three Key Takeaways (ON / OFF Toggle + Repeater) --}}
                <div class="rounded-xl border border-brand-border bg-white shadow-[0_2px_10px_rgba(0,59,82,0.03)] overflow-hidden">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-brand-border bg-brand-mint px-5 py-3">
                        <div class="flex items-center gap-3">
                            <span class="text-sm font-semibold text-brand-navy">1. Key Takeaways Section</span>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="show_takeaways" value="1" {{ old('show_takeaways', $event->show_takeaways) ? 'checked' : '' }} class="sr-only peer">
                                <div class="w-10 h-5.5 bg-gray-300 rounded-full peer peer-checked:bg-brand-dark-green after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:bg-white after:rounded-full after:h-4.5 after:w-4.5 after:transition-all peer-checked:after:translate-x-4.5"></div>
                                <span class="ml-2 text-xs font-semibold text-brand-navy">ON / OFF</span>
                            </label>
                        </div>
                        <button type="button" onclick="addTakeawayRow()" class="rounded-md border border-brand-dark-green bg-white px-2.5 py-1 text-xs font-semibold text-brand-dark-green hover:bg-brand-dark-green hover:text-white transition-colors cursor-pointer">
                            + Add Takeaway
                        </button>
                    </div>

                    <div class="p-5 space-y-4">
                        <div>
                            <label class="block text-xs font-semibold text-brand-navy mb-1">Section Heading</label>
                            <input type="text" name="takeaways_heading" value="{{ old('takeaways_heading', $event->takeaways_heading ?: 'Three Key Takeaways from the Showcase') }}" class="w-full rounded-lg border border-brand-border px-3 py-1.5 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                        </div>

                        <div id="takeaways-container" class="space-y-3">
                            @foreach ($event->takeaways ?? [['title' => '', 'desc' => '']] as $tk)
                                <div class="takeaway-row rounded-lg border border-brand-border bg-[#f8fafb] p-3.5 space-y-2">
                                    <div class="flex items-center justify-between gap-2">
                                        <input type="text" name="takeaway_titles[]" value="{{ $tk['title'] ?? '' }}" placeholder="Takeaway Title" class="flex-1 rounded-lg border border-brand-border bg-white px-3 py-1.5 text-sm font-semibold text-brand-navy focus:border-brand-dark-green focus:outline-none">
                                        <button type="button" onclick="this.closest('.takeaway-row').remove()" class="text-xs font-semibold text-red-600 hover:underline cursor-pointer">Remove</button>
                                    </div>
                                    <textarea name="takeaway_descs[]" rows="2" placeholder="Description..." class="w-full rounded-lg border border-brand-border bg-white px-3 py-1.5 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">{{ $tk['desc'] ?? '' }}</textarea>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- 2. Expo by the Numbers (ON / OFF Toggle + Repeater) --}}
                <div class="rounded-xl border border-brand-border bg-white shadow-[0_2px_10px_rgba(0,59,82,0.03)] overflow-hidden">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-brand-border bg-brand-mint px-5 py-3">
                        <div class="flex items-center gap-3">
                            <span class="text-sm font-semibold text-brand-navy">2. Event by the Numbers Section</span>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="show_numbers" value="1" {{ old('show_numbers', $event->show_numbers) ? 'checked' : '' }} class="sr-only peer">
                                <div class="w-10 h-5.5 bg-gray-300 rounded-full peer peer-checked:bg-brand-dark-green after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:bg-white after:rounded-full after:h-4.5 after:w-4.5 after:transition-all peer-checked:after:translate-x-4.5"></div>
                                <span class="ml-2 text-xs font-semibold text-brand-navy">ON / OFF</span>
                            </label>
                        </div>
                        <button type="button" onclick="addNumberRow()" class="rounded-md border border-brand-dark-green bg-white px-2.5 py-1 text-xs font-semibold text-brand-dark-green hover:bg-brand-dark-green hover:text-white transition-colors cursor-pointer">
                            + Add Stat
                        </button>
                    </div>

                    <div class="p-5 space-y-4">
                        <div>
                            <label class="block text-xs font-semibold text-brand-navy mb-1">Section Heading</label>
                            <input type="text" name="numbers_heading" value="{{ old('numbers_heading', $event->numbers_heading ?: 'Expo by the Numbers') }}" class="w-full rounded-lg border border-brand-border px-3 py-1.5 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                        </div>

                        <div id="numbers-container" class="space-y-3">
                            @foreach ($event->numbers ?? [['value' => '', 'label' => '', 'desc' => '']] as $num)
                                <div class="number-row rounded-lg border border-brand-border bg-[#f8fafb] p-3.5 space-y-2">
                                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 items-center">
                                        <input type="text" name="number_values[]" value="{{ $num['value'] ?? '' }}" placeholder="4,800+" class="sm:col-span-3 rounded-lg border border-brand-border bg-white px-3 py-1.5 text-sm font-bold text-brand-dark-green focus:border-brand-dark-green focus:outline-none">
                                        <input type="text" name="number_labels[]" value="{{ $num['label'] ?? '' }}" placeholder="Number of Visitors" class="sm:col-span-8 rounded-lg border border-brand-border bg-white px-3 py-1.5 text-sm font-semibold text-brand-navy focus:border-brand-dark-green focus:outline-none">
                                        <button type="button" onclick="this.closest('.number-row').remove()" class="sm:col-span-1 text-xs font-semibold text-red-600 hover:underline cursor-pointer">Remove</button>
                                    </div>
                                    <input type="text" name="number_descs[]" value="{{ $num['desc'] ?? '' }}" placeholder="Short sub-description..." class="w-full rounded-lg border border-brand-border bg-white px-3 py-1.5 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- 3. Photos Gallery (ON / OFF Toggle + Multi-Upload) --}}
                <div class="rounded-xl border border-brand-border bg-white shadow-[0_2px_10px_rgba(0,59,82,0.03)] overflow-hidden">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-brand-border bg-brand-mint px-5 py-3">
                        <div class="flex items-center gap-3">
                            <span class="text-sm font-semibold text-brand-navy">3. Event Photos Gallery Section</span>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="show_gallery" value="1" {{ old('show_gallery', $event->show_gallery) ? 'checked' : '' }} class="sr-only peer">
                                <div class="w-10 h-5.5 bg-gray-300 rounded-full peer peer-checked:bg-brand-dark-green after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:bg-white after:rounded-full after:h-4.5 after:w-4.5 after:transition-all peer-checked:after:translate-x-4.5"></div>
                                <span class="ml-2 text-xs font-semibold text-brand-navy">ON / OFF</span>
                            </label>
                        </div>
                    </div>

                    <div class="p-5 space-y-4">
                        <div>
                            <label class="block text-xs font-semibold text-brand-navy mb-1">Gallery Heading</label>
                            <input type="text" name="gallery_heading" value="{{ old('gallery_heading', $event->gallery_heading ?: 'Photos from Booth #A51') }}" class="w-full rounded-lg border border-brand-border px-3 py-1.5 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                        </div>

                        @if (! empty($event->gallery_images))
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                @foreach ($event->gallery_images as $imgPath)
                                    <div class="gallery-item relative group rounded-lg overflow-hidden border border-brand-border bg-[#f8fafb]">
                                        <input type="hidden" name="existing_gallery[]" value="{{ $imgPath }}">
                                        <img src="{{ \App\Models\Event::resolveAssetUrl($imgPath) }}" alt="Gallery" class="h-24 w-full object-cover">
                                        <button type="button" onclick="this.closest('.gallery-item').remove()" class="absolute top-1.5 right-1.5 rounded bg-red-600 px-1.5 py-0.5 text-[10px] font-semibold text-white opacity-90 hover:opacity-100 cursor-pointer">
                                            &times;
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        <div>
                            <label class="block text-xs font-semibold text-brand-navy mb-1">Upload Gallery Photos (select multiple)</label>
                            <input type="file" name="gallery_files[]" multiple accept="image/*" class="block w-full text-sm text-brand-navy file:mr-3 file:rounded-lg file:border-0 file:bg-[#eefaf3] file:px-3.5 file:py-2 file:text-xs file:font-semibold file:text-brand-dark-green hover:file:bg-[#d7f3e3]">
                        </div>
                    </div>
                </div>

                {{-- 4. Resources Shared / Sidebar Points (ON / OFF Toggle + Points Repeater, No Links) --}}
                <div class="rounded-xl border border-brand-border bg-white shadow-[0_2px_10px_rgba(0,59,82,0.03)] overflow-hidden">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-brand-border bg-brand-mint px-5 py-3">
                        <div class="flex items-center gap-3">
                            <span class="text-sm font-semibold text-brand-navy">4. Resources / Sidebar Points (No Links)</span>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="show_resources" value="1" {{ old('show_resources', $event->show_resources) ? 'checked' : '' }} class="sr-only peer">
                                <div class="w-10 h-5.5 bg-gray-300 rounded-full peer peer-checked:bg-brand-dark-green after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:bg-white after:rounded-full after:h-4.5 after:w-4.5 after:transition-all peer-checked:after:translate-x-4.5"></div>
                                <span class="ml-2 text-xs font-semibold text-brand-navy">ON / OFF</span>
                            </label>
                        </div>
                        <button type="button" onclick="addResourceRow()" class="rounded-md border border-brand-dark-green bg-white px-2.5 py-1 text-xs font-semibold text-brand-dark-green hover:bg-brand-dark-green hover:text-white transition-colors cursor-pointer">
                            + Add Point
                        </button>
                    </div>

                    <div class="p-5 space-y-4">
                        <div>
                            <label class="block text-xs font-semibold text-brand-navy mb-1">Card Heading</label>
                            <input type="text" name="resources_heading" value="{{ old('resources_heading', $event->resources_heading ?: 'Resources Shared at the Booth') }}" class="w-full rounded-lg border border-brand-border px-3 py-1.5 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                        </div>

                        <div id="resources-container" class="space-y-2.5">
                            @foreach (old('resource_points', $event->resources_items ?? ['']) as $point)
                                <div class="resource-row flex items-center gap-2">
                                    <input type="text" name="resource_points[]" value="{{ $point }}" placeholder="e.g. WhatsApp API Pricing Guide" class="flex-1 rounded-lg border border-brand-border bg-white px-3 py-1.5 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                                    <button type="button" onclick="this.closest('.resource-row').remove()" class="text-xs font-semibold text-red-600 hover:underline cursor-pointer">Remove</button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- SEO Settings Meta Box --}}
                <div class="rounded-xl border border-brand-border bg-white shadow-[0_2px_10px_rgba(0,59,82,0.03)] overflow-hidden">
                    <div class="flex items-center justify-between border-b border-brand-border bg-brand-mint px-5 py-3">
                        <span class="text-sm font-semibold text-brand-navy">SEO Settings &amp; Search Preview</span>
                        <span class="text-[11px] font-semibold text-brand-dark-green">Google Snippet</span>
                    </div>

                    <div class="p-5 space-y-4">
                        <div class="rounded-xl border border-brand-border bg-[#f8fafb] p-4">
                            <p class="text-[11px] font-semibold uppercase tracking-wide text-brand-navy-muted mb-1.5">Search Engine Preview</p>
                            <p id="event-seo-preview-title" class="text-[17px] font-semibold text-[#1a0dab] leading-snug truncate">
                                {{ old('meta_title', $event->meta_title) ?: ($event->title ?: 'Event Title') }}
                            </p>
                            <p class="text-[12.5px] text-[#006621] truncate mt-0.5">
                                {{ url('/events') }}/<span id="event-seo-preview-slug">{{ old('slug', $event->slug) ?: 'your-event-slug' }}</span>
                            </p>
                            <p id="event-seo-preview-desc" class="text-[13px] text-[#4d5156] leading-relaxed mt-1 line-clamp-2">
                                {{ old('meta_description', $event->meta_description) ?: ($event->description ?: 'Meta description preview will appear here.') }}
                            </p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <label class="text-xs font-semibold text-brand-navy">Meta Title</label>
                                    <span id="event-meta-title-count" class="text-[11px] text-brand-navy-muted">0 / 60</span>
                                </div>
                                <input id="event-meta-title-input" type="text" name="meta_title" value="{{ old('meta_title', $event->meta_title) }}" placeholder="Defaults to Event Title" class="w-full rounded-lg border border-brand-border px-3 py-1.5 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-brand-navy mb-1">Focus Keyword</label>
                                <input type="text" name="focus_keyword" value="{{ old('focus_keyword', $event->focus_keyword) }}" placeholder="e.g. gujarat tech expo 2026" class="w-full rounded-lg border border-brand-border px-3 py-1.5 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                            </div>
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <label class="text-xs font-semibold text-brand-navy">Meta Description</label>
                                <span id="event-meta-desc-count" class="text-[11px] text-brand-navy-muted">0 / 160</span>
                            </div>
                            <textarea id="event-meta-desc-input" name="meta_description" rows="2" placeholder="Defaults to Hero Summary" class="w-full rounded-lg border border-brand-border px-3 py-1.5 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">{{ old('meta_description', $event->meta_description) }}</textarea>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                            <div>
                                <label class="block text-xs font-semibold text-brand-navy mb-1">Meta Keywords</label>
                                <input type="text" name="meta_keywords" value="{{ old('meta_keywords', $event->meta_keywords) }}" placeholder="keyword1, keyword2" class="w-full rounded-lg border border-brand-border px-3 py-1.5 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-brand-navy mb-1">Canonical URL</label>
                                <input type="text" name="canonical_url" value="{{ old('canonical_url', $event->canonical_url) }}" placeholder="Optional custom URL" class="w-full rounded-lg border border-brand-border px-3 py-1.5 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-brand-navy mb-1">Robots Meta</label>
                                <select name="robots" class="w-full rounded-lg border border-brand-border px-3 py-1.5 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                                    @foreach (['index, follow', 'noindex, follow', 'index, nofollow', 'noindex, nofollow'] as $robotOpt)
                                        <option value="{{ $robotOpt }}" {{ old('robots', $event->robots ?: 'index, follow') === $robotOpt ? 'selected' : '' }}>{{ $robotOpt }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Sidebar --}}
            <aside class="space-y-4 lg:sticky lg:top-14">
                <div class="rounded-xl border border-brand-border bg-white shadow-[0_2px_10px_rgba(0,59,82,0.03)] overflow-hidden">
                    <div class="border-b border-brand-border bg-brand-mint px-4 py-2.5 text-[13px] font-semibold text-brand-navy">
                        Publish Event
                    </div>
                    <div class="p-4 space-y-3 text-[13px]">
                        <label class="flex items-center justify-between cursor-pointer">
                            <span class="font-medium text-brand-navy">Active (visible)</span>
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $event->is_active) ? 'checked' : '' }} class="h-4 w-4 rounded border-brand-border text-brand-dark-green focus:ring-brand-dark-green">
                        </label>
                        <label class="flex items-center justify-between cursor-pointer">
                            <span class="font-medium text-brand-navy">Featured (large card)</span>
                            <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $event->is_featured) ? 'checked' : '' }} class="h-4 w-4 rounded border-brand-border text-brand-dark-green focus:ring-brand-dark-green">
                        </label>
                        <div>
                            <label class="block text-[11.5px] font-semibold text-brand-navy mb-1">Type</label>
                            <select name="status_type" class="w-full rounded-lg border border-brand-border px-3 py-1.5 text-[13px] text-brand-navy focus:border-brand-dark-green focus:outline-none">
                                <option value="upcoming" {{ old('status_type', $event->status_type) === 'upcoming' ? 'selected' : '' }}>Upcoming Event</option>
                                <option value="past" {{ old('status_type', $event->status_type) === 'past' ? 'selected' : '' }}>Past Event</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11.5px] font-semibold text-brand-navy mb-1">Badge Label</label>
                            <input type="text" name="badge" value="{{ old('badge', $event->badge) }}" required class="w-full rounded-lg border border-brand-border px-3 py-1.5 text-[13px] text-brand-navy focus:border-brand-dark-green focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-[11.5px] font-semibold text-brand-navy mb-1">Sort Order</label>
                            <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $event->sort_order) }}" required class="w-full rounded-lg border border-brand-border px-3 py-1.5 text-[13px] text-brand-navy focus:border-brand-dark-green focus:outline-none">
                        </div>
                    </div>
                    <div class="flex items-center justify-between border-t border-brand-border bg-[#f6fbf9] px-4 py-3">
                        <a href="{{ route('admin.events.index') }}" class="text-xs font-semibold text-brand-navy-muted hover:text-brand-navy">Cancel</a>
                        <button type="submit" class="rounded-lg bg-brand-dark-green px-4 py-2 text-[13px] font-semibold text-white hover:bg-[#056d39] transition-colors cursor-pointer">
                            {{ $mode === 'create' ? 'Create Event' : 'Save Changes' }}
                        </button>
                    </div>
                </div>

                <div class="rounded-xl border border-brand-border bg-white shadow-[0_2px_10px_rgba(0,59,82,0.03)] overflow-hidden">
                    <div class="border-b border-brand-border bg-brand-mint px-4 py-2.5 text-[13px] font-semibold text-brand-navy">
                        Hero Image
                    </div>
                    <div class="p-4 space-y-3">
                        @if ($event->image_path)
                            <img src="{{ $event->image_url }}" alt="{{ $event->title }}" class="w-full h-36 rounded-lg object-cover border border-brand-border">
                        @endif
                        <input type="file" name="image" accept="image/*" class="block w-full text-xs text-brand-navy file:mr-2.5 file:rounded-lg file:border-0 file:bg-[#eefaf3] file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-brand-dark-green hover:file:bg-[#d7f3e3]">
                    </div>
                </div>

                <div class="rounded-xl border border-brand-border bg-white shadow-[0_2px_10px_rgba(0,59,82,0.03)] overflow-hidden">
                    <div class="border-b border-brand-border bg-brand-mint px-4 py-2.5 text-[13px] font-semibold text-brand-navy">
                        Button &amp; Sidebar CTA
                    </div>
                    <div class="p-4 space-y-3 text-[13px]">
                        <div>
                            <label class="block text-[11.5px] font-semibold text-brand-navy mb-1">Listing Button Text</label>
                            <input type="text" name="cta_text" value="{{ old('cta_text', $event->cta_text) }}" required class="w-full rounded-lg border border-brand-border px-3 py-1.5 text-[13px] text-brand-navy focus:border-brand-dark-green focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-[11.5px] font-semibold text-brand-navy mb-1">Custom URL (optional)</label>
                            <input type="text" name="cta_url" value="{{ old('cta_url', $event->cta_url) }}" placeholder="Defaults to Event Detail" class="w-full rounded-lg border border-brand-border px-3 py-1.5 text-[13px] text-brand-navy focus:border-brand-dark-green focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-[11.5px] font-semibold text-brand-navy mb-1">Sidebar CTA Title</label>
                            <input type="text" name="sidebar_cta_title" value="{{ old('sidebar_cta_title', $event->sidebar_cta_title ?: 'Missed us at the Event?') }}" class="w-full rounded-lg border border-brand-border px-3 py-1.5 text-[13px] text-brand-navy focus:border-brand-dark-green focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-[11.5px] font-semibold text-brand-navy mb-1">Sidebar CTA Description</label>
                            <textarea name="sidebar_cta_desc" rows="2" class="w-full rounded-lg border border-brand-border px-3 py-1.5 text-[13px] text-brand-navy focus:border-brand-dark-green focus:outline-none">{{ old('sidebar_cta_desc', $event->sidebar_cta_desc ?: 'Book a private 15-minute live walkthrough with our product specialists tailored to your business.') }}</textarea>
                        </div>
                        <div>
                            <label class="block text-[11.5px] font-semibold text-brand-navy mb-1">Sidebar CTA Button</label>
                            <input type="text" name="sidebar_cta_btn" value="{{ old('sidebar_cta_btn', $event->sidebar_cta_btn ?: 'Book a 1-on-1 Demo') }}" class="w-full rounded-lg border border-brand-border px-3 py-1.5 text-[13px] text-brand-navy focus:border-brand-dark-green focus:outline-none">
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </form>

    @vite('resources/js/admin-editor.js')

    <script>
        function addTakeawayRow() {
            const html = `<div class="takeaway-row rounded-lg border border-brand-border bg-[#f8fafb] p-3.5 space-y-2">
                <div class="flex items-center justify-between gap-2">
                    <input type="text" name="takeaway_titles[]" placeholder="Takeaway Title" class="flex-1 rounded-lg border border-brand-border bg-white px-3 py-1.5 text-sm font-semibold text-brand-navy focus:border-brand-dark-green focus:outline-none">
                    <button type="button" onclick="this.closest('.takeaway-row').remove()" class="text-xs font-semibold text-red-600 hover:underline cursor-pointer">Remove</button>
                </div>
                <textarea name="takeaway_descs[]" rows="2" placeholder="Description..." class="w-full rounded-lg border border-brand-border bg-white px-3 py-1.5 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none"></textarea>
            </div>`;
            document.getElementById('takeaways-container').insertAdjacentHTML('beforeend', html);
        }

        function addNumberRow() {
            const html = `<div class="number-row rounded-lg border border-brand-border bg-[#f8fafb] p-3.5 space-y-2">
                <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 items-center">
                    <input type="text" name="number_values[]" placeholder="4,800+" class="sm:col-span-3 rounded-lg border border-brand-border bg-white px-3 py-1.5 text-sm font-bold text-brand-dark-green focus:border-brand-dark-green focus:outline-none">
                    <input type="text" name="number_labels[]" placeholder="Number of Visitors" class="sm:col-span-8 rounded-lg border border-brand-border bg-white px-3 py-1.5 text-sm font-semibold text-brand-navy focus:border-brand-dark-green focus:outline-none">
                    <button type="button" onclick="this.closest('.number-row').remove()" class="sm:col-span-1 text-xs font-semibold text-red-600 hover:underline cursor-pointer">Remove</button>
                </div>
                <input type="text" name="number_descs[]" placeholder="Short sub-description..." class="w-full rounded-lg border border-brand-border bg-white px-3 py-1.5 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
            </div>`;
            document.getElementById('numbers-container').insertAdjacentHTML('beforeend', html);
        }

        function addResourceRow() {
            const html = `<div class="resource-row flex items-center gap-2">
                <input type="text" name="resource_points[]" placeholder="e.g. WhatsApp API Pricing Guide" class="flex-1 rounded-lg border border-brand-border bg-white px-3 py-1.5 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                <button type="button" onclick="this.closest('.resource-row').remove()" class="text-xs font-semibold text-red-600 hover:underline cursor-pointer">Remove</button>
            </div>`;
            document.getElementById('resources-container').insertAdjacentHTML('beforeend', html);
        }

        document.addEventListener('DOMContentLoaded', function () {
            const titleEl = document.getElementById('event-title-input');
            const slugEl = document.getElementById('event-slug-input');
            const descEl = document.getElementById('event-desc-input');
            const metaTitleEl = document.getElementById('event-meta-title-input');
            const metaDescEl = document.getElementById('event-meta-desc-input');
            const prevTitle = document.getElementById('event-seo-preview-title');
            const prevSlug = document.getElementById('event-seo-preview-slug');
            const prevDesc = document.getElementById('event-seo-preview-desc');
            const countTitle = document.getElementById('event-meta-title-count');
            const countDesc = document.getElementById('event-meta-desc-count');

            function syncSeoPreview() {
                const activeTitle = (metaTitleEl?.value || '').trim() || (titleEl?.value || '').trim() || 'Event Title';
                const activeDesc = (metaDescEl?.value || '').trim() || (descEl?.value || '').trim() || 'Meta description preview will appear here.';
                const activeSlug = (slugEl?.value || '').trim() || 'your-event-slug';

                if (prevTitle) prevTitle.textContent = activeTitle;
                if (prevDesc) prevDesc.textContent = activeDesc;
                if (prevSlug) prevSlug.textContent = activeSlug;
                if (countTitle) countTitle.textContent = `${(metaTitleEl?.value || '').length} / 60`;
                if (countDesc) countDesc.textContent = `${(metaDescEl?.value || '').length} / 160`;
            }

            [titleEl, slugEl, descEl, metaTitleEl, metaDescEl].forEach(function (el) {
                if (el) el.addEventListener('input', syncSeoPreview);
            });
            syncSeoPreview();
        });
    </script>
@endsection
