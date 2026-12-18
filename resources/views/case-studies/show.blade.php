@extends('layouts.app')

@section('title', $caseStudy->meta_title ?: ($caseStudy->badge . ' Case Study - ' . $caseStudy->title . ' | 247Marketing'))
@section('meta_description', $caseStudy->meta_description ?: $caseStudy->subtitle)

@push('head')
    <meta name="robots" content="{{ $caseStudy->robots ?: 'index, follow' }}">
    @if ($caseStudy->meta_keywords)
        <meta name="keywords" content="{{ $caseStudy->meta_keywords }}">
    @endif
    <link rel="canonical" href="{{ $caseStudy->canonical_url ?: route('case-studies.show', $caseStudy->slug) }}">
    <meta property="og:type" content="article">
    <meta property="og:title" content="{{ $caseStudy->meta_title ?: $caseStudy->title }}">
    <meta property="og:description" content="{{ $caseStudy->meta_description ?: $caseStudy->subtitle }}">
    <meta property="og:url" content="{{ $caseStudy->canonical_url ?: route('case-studies.show', $caseStudy->slug) }}">
    <meta property="og:image" content="{{ $caseStudy->hero_image_url }}">
@endpush

@section('content')
    @php
        $siteSettings = \App\Models\SiteSetting::current();
        $sections = $caseStudy->sections ?? [];
        $workflows = $caseStudy->workflows ?? [];
        $faqs = $caseStudy->faqs ?? [];

        // If rich HTML content is saved, inject IDs on <h2> tags and build Table of Contents automatically
        $tocItems = [];
        $renderedContent = '';
        if (! empty($caseStudy->content)) {
            $counter = 0;
            $renderedContent = preg_replace_callback('/<h2([^>]*)>(.*?)<\/h2>/is', function ($matches) use (&$counter, &$tocItems) {
                $counter++;
                $id = 'cs-section-' . $counter;
                $text = trim(strip_tags($matches[2]));
                if ($text !== '') {
                    $tocItems[] = ['id' => $id, 'label' => $text];
                }
                $attrs = preg_replace('/\sid=["\'][^"\']*["\']/', '', $matches[1]);
                return '<h2 id="' . $id . '"' . $attrs . '>' . $matches[2] . '</h2>';
            }, $caseStudy->content);
        } else {
            foreach ($sections as $idx => $sec) {
                if (! empty($sec['heading'])) {
                    $tocItems[] = ['id' => 'cs-section-' . ($idx + 1), 'label' => $sec['heading']];
                }
            }
            if (count($workflows) > 0) {
                $tocItems[] = ['id' => 'cs-workflows', 'label' => $caseStudy->workflows_heading ?: 'Where WhatsApp Fits Across the Journey'];
            }
        }
    @endphp

    {{-- Section 1: Hero Banner --}}
    <section class="help-hero-bg -mt-20 pt-36 pb-14 sm:pt-40 sm:pb-16">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-6" data-aos="fade-right">
                    <span class="inline-block rounded-full border border-[#ccefd9] bg-[#e9f8ef] px-3 py-1 text-[11px] font-bold tracking-[0.04em] text-brand-dark-green">
                        {{ $caseStudy->badge }}
                    </span>
                    <h1 class="mt-3 text-3xl sm:text-4xl lg:text-[42px] font-extrabold leading-[1.16] tracking-tight text-brand-navy">
                        {{ $caseStudy->title }}
                    </h1>
                    <p class="mt-4 max-w-xl text-sm sm:text-[15px] leading-relaxed text-brand-navy-muted">
                        {{ $caseStudy->subtitle }}
                    </p>

                    <div class="mt-7 flex flex-wrap items-center gap-3.5">
                        <a href="{{ $siteSettings->start_trial_url }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-dark-green px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-[#056d39] transition-colors">
                            Start Free Trial &rarr;
                        </a>
                        <a href="{{ $siteSettings->book_demo_url }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-brand-border bg-white px-5 py-3 text-sm font-semibold text-brand-navy hover:border-brand-dark-green hover:text-brand-dark-green transition-colors">
                            <svg class="h-3.5 w-3.5 text-brand-dark-green" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path d="M6.3 2.84A1.5 1.5 0 004 4.11v11.78a1.5 1.5 0 002.3 1.27l9.344-5.891a1.5 1.5 0 000-2.538L6.3 2.84z" />
                            </svg>
                            Book free demo
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-6" data-aos="fade-left" data-aos-delay="100">
                    <div class="rounded-[20px] border border-brand-border bg-white p-2.5 shadow-[0_18px_45px_rgba(0,59,82,0.08)]">
                        <img
                            src="{{ $caseStudy->hero_image_url }}"
                            alt="{{ $caseStudy->title }}"
                            class="w-full h-65 sm:h-80 lg:h-85 rounded-[14px] object-cover"
                        >
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Section 2: Main 2-Column Editorial Detail + Sticky Sidebar --}}
    <section class="bg-white py-14 sm:py-16">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
                {{-- Left Editorial Content --}}
                <article class="lg:col-span-8 text-[15px] leading-[1.75] text-brand-navy-muted">
                    @if ($renderedContent !== '')
                        <div class="cs-rich-content space-y-4">
                            {!! $renderedContent !!}
                        </div>
                    @else
                        <div class="space-y-8">
                            @if ($caseStudy->intro)
                                <div class="space-y-4">
                                    @foreach (preg_split('/\r\n\r\n|\n\n/', trim($caseStudy->intro)) as $para)
                                        <p>{{ trim($para) }}</p>
                                    @endforeach
                                </div>
                            @endif

                            @foreach ($sections as $idx => $sec)
                                <div id="cs-section-{{ $idx + 1 }}" class="scroll-mt-28 space-y-3.5 pt-2">
                                    <h2 class="text-xl sm:text-[22px] font-extrabold tracking-tight text-brand-navy">
                                        {{ $sec['heading'] ?? '' }}
                                    </h2>
                                    @foreach (preg_split('/\r\n\r\n|\n\n/', trim((string) ($sec['body'] ?? ''))) as $para)
                                        <p>{{ trim($para) }}</p>
                                    @endforeach
                                </div>
                            @endforeach

                            @if (count($workflows) > 0)
                                <div id="cs-workflows" class="scroll-mt-28 space-y-4 pt-2">
                                    <h2 class="text-xl sm:text-[22px] font-extrabold tracking-tight text-brand-navy">
                                        {{ $caseStudy->workflows_heading ?: 'Where WhatsApp Fits Across the Journey' }}
                                    </h2>
                                    @if ($caseStudy->workflows_intro)
                                        <p>{{ $caseStudy->workflows_intro }}</p>
                                    @endif
                                    <ul class="space-y-2.5 pl-1">
                                        @foreach ($workflows as $wf)
                                            <li class="flex items-start gap-2.5">
                                                <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-brand-dark-green"></span>
                                                <span>
                                                    <strong class="font-bold text-brand-navy">{{ $wf['label'] ?? '' }}:</strong>
                                                    {{ $wf['description'] ?? '' }}
                                                </span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>
                    @endif
                </article>

                {{-- Right Sticky Sidebar --}}
                <aside class="lg:col-span-4 space-y-5 lg:sticky lg:top-24">
                    @if (count($tocItems) > 0)
                        <div class="rounded-2xl border border-brand-border bg-white p-5 shadow-[0_4px_16px_rgba(0,59,82,0.03)]">
                            <p class="text-[11px] font-extrabold uppercase tracking-[0.06em] text-brand-navy">
                                Table of Contents
                            </p>
                            <ul class="mt-3.5 space-y-2 text-[13px] font-medium text-brand-navy-muted">
                                @foreach ($tocItems as $item)
                                    <li>
                                        <a href="#{{ $item['id'] }}" class="block hover:text-brand-dark-green transition-colors">
                                            {{ $item['label'] }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Related Use Cases --}}
                    <div class="rounded-2xl border border-brand-border bg-white p-5 shadow-[0_4px_16px_rgba(0,59,82,0.03)]">
                        <p class="text-[11px] font-extrabold uppercase tracking-[0.06em] text-brand-navy">
                            Related Use Cases
                        </p>
                        <div class="mt-3.5 divide-y divide-[#e0e7ea]">
                            @foreach ($related as $rel)
                                <a href="{{ route('case-studies.show', $rel->slug) }}" class="block py-3 first:pt-0 group">
                                    <p class="text-[13.5px] font-bold text-brand-navy group-hover:text-brand-dark-green transition-colors">
                                        {{ $rel->badge }}: {{ $rel->title }}
                                    </p>
                                    <p class="mt-0.5 text-[11px] font-semibold text-brand-dark-green">
                                        Case Study &bull; {{ $rel->badge }}
                                    </p>
                                </a>
                            @endforeach
                            <a href="{{ route('use-cases.show') }}" class="block pt-3 group">
                                <p class="text-[13.5px] font-bold text-brand-navy group-hover:text-brand-dark-green transition-colors">
                                    Explore All Industry Use Cases on 247Marketing
                                </p>
                                <p class="mt-0.5 text-[11px] font-semibold text-brand-dark-green">
                                    Hub &bull; All Industries
                                </p>
                            </a>
                        </div>
                    </div>

                    {{-- Green CTA Box --}}
                    <div class="rounded-2xl border border-[#b7e4c7] bg-[#e9f8ef] p-6">
                        <h3 class="text-[17px] font-extrabold text-brand-navy">
                            {{ $caseStudy->cta_title }}
                        </h3>
                        @if ($caseStudy->cta_description)
                            <p class="mt-2 text-[13px] leading-relaxed text-brand-navy-muted">
                                {{ $caseStudy->cta_description }}
                            </p>
                        @endif
                        <a href="{{ $siteSettings->book_demo_url }}" class="mt-4 inline-flex w-full items-center justify-center rounded-xl bg-brand-dark-green px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#056d39] transition-colors">
                            Book A Demo
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    {{-- Section 3: FAQs --}}
    @if (count($faqs) > 0)
        <section class="bg-[#f8fafb] py-14 sm:py-20 border-t border-brand-border">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                    <div class="lg:col-span-4 space-y-5">
                        <div>
                            <h2 class="text-2xl sm:text-3xl font-extrabold leading-tight tracking-tight text-brand-navy">
                                {{ $caseStudy->faq_heading }}
                            </h2>
                            @if ($caseStudy->faq_subtitle)
                                <p class="mt-2.5 text-sm leading-relaxed text-brand-navy-muted">
                                    {{ $caseStudy->faq_subtitle }}
                                </p>
                            @endif
                        </div>

                        <div class="rounded-2xl border border-[#ccefd9] bg-[#e9f8ef] p-5">
                            <h3 class="text-[15px] font-extrabold text-brand-navy">
                                {{ $caseStudy->faq_box_title }}
                            </h3>
                            @if ($caseStudy->faq_box_desc)
                                <p class="mt-1.5 text-[13px] leading-relaxed text-brand-navy-muted">
                                    {{ $caseStudy->faq_box_desc }}
                                </p>
                            @endif
                            <a href="{{ route('contact.show') }}" class="mt-4 inline-flex items-center justify-center rounded-xl bg-brand-dark-green px-4 py-2 text-xs font-semibold text-white hover:bg-[#056d39] transition-colors">
                                Talk to Sales
                            </a>
                        </div>
                    </div>

                    <div class="lg:col-span-8 space-y-3">
                        @foreach ($faqs as $index => $faq)
                            <div class="rounded-xl border border-brand-border bg-white overflow-hidden">
                                <button
                                    type="button"
                                    class="cs-faq-trigger flex w-full items-center justify-between gap-4 px-5 py-4 text-left text-[15px] font-semibold text-brand-navy hover:bg-[#f8fafb] transition-colors cursor-pointer"
                                    aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                                >
                                    <span class="flex items-center gap-3">
                                        <span class="text-xs font-bold text-brand-dark-green">{{ sprintf('%02d', $index + 1) }}</span>
                                        <span>{{ $faq['q'] ?? '' }}</span>
                                    </span>
                                    <span class="cs-faq-badge inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full {{ $index === 0 ? 'bg-brand-dark-green text-white' : 'bg-[#e9f8ef] text-brand-dark-green' }} text-sm font-bold">
                                        {{ $index === 0 ? '−' : '+' }}
                                    </span>
                                </button>
                                <div class="cs-faq-panel px-5 pb-4 pl-12 text-sm leading-relaxed text-brand-navy-muted {{ $index === 0 ? '' : 'hidden' }}">
                                    {{ $faq['a'] ?? '' }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    <style>
        .cs-rich-content h2 {
            font-size: 1.375rem;
            font-weight: 800;
            color: #003b52;
            margin-top: 2rem;
            margin-bottom: 0.75rem;
            scroll-margin-top: 7rem;
            line-height: 1.3;
        }
        .cs-rich-content h3 {
            font-size: 1.125rem;
            font-weight: 700;
            color: #003b52;
            margin-top: 1.5rem;
            margin-bottom: 0.5rem;
        }
        .cs-rich-content p {
            margin-bottom: 1rem;
        }
        .cs-rich-content ul {
            list-style: disc;
            padding-left: 1.35rem;
            margin-bottom: 1.25rem;
        }
        .cs-rich-content ol {
            list-style: decimal;
            padding-left: 1.35rem;
            margin-bottom: 1.25rem;
        }
        .cs-rich-content li {
            margin-bottom: 0.45rem;
        }
        .cs-rich-content strong {
            color: #003b52;
            font-weight: 700;
        }
        .cs-rich-content a {
            color: #068245;
            font-weight: 600;
            text-decoration: underline;
        }
        .cs-rich-content img {
            max-width: 100%;
            border-radius: 0.875rem;
            margin: 1.25rem 0;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.cs-faq-trigger').forEach(function (button) {
                button.addEventListener('click', function () {
                    const expanded = button.getAttribute('aria-expanded') === 'true';
                    const panel = button.nextElementSibling;
                    const badge = button.querySelector('.cs-faq-badge');

                    button.setAttribute('aria-expanded', expanded ? 'false' : 'true');
                    if (panel) {
                        panel.classList.toggle('hidden', expanded);
                    }
                    if (badge) {
                        badge.textContent = expanded ? '+' : '−';
                        badge.classList.toggle('bg-brand-dark-green', !expanded);
                        badge.classList.toggle('text-white', !expanded);
                        badge.classList.toggle('bg-[#e9f8ef]', expanded);
                        badge.classList.toggle('text-brand-dark-green', expanded);
                    }
                });
            });
        });
    </script>
@endsection
