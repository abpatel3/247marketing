@extends('layouts.app')

@section('title', $article->effective_meta_title)
@section('meta_description', $article->effective_meta_description)

@push('head')
    <link rel="canonical" href="{{ $article->effective_canonical_url }}">
    <meta name="robots" content="{{ $article->robots ?: 'index, follow' }}">
    @if ($article->meta_keywords || $article->focus_keyword)
        <meta name="keywords" content="{{ collect([$article->focus_keyword, $article->meta_keywords])->filter()->implode(', ') }}">
    @endif

    <meta property="og:type" content="article">
    <meta property="og:site_name" content="247Marketing">
    <meta property="og:title" content="{{ $article->effective_meta_title }}">
    <meta property="og:description" content="{{ $article->effective_meta_description }}">
    <meta property="og:url" content="{{ $article->effective_canonical_url }}">
    <meta property="og:image" content="{{ $article->image_url }}">
    @if ($article->published_at)
        <meta property="article:published_time" content="{{ $article->published_at->toIso8601String() }}">
    @endif
    <meta property="article:modified_time" content="{{ $article->updated_at->toIso8601String() }}">
    <meta property="article:section" content="{{ $article->category }}">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $article->effective_meta_title }}">
    <meta name="twitter:description" content="{{ $article->effective_meta_description }}">
    <meta name="twitter:image" content="{{ $article->image_url }}">

    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'headline' => $article->title,
            'description' => $article->effective_meta_description,
            'image' => [$article->image_url],
            'datePublished' => optional($article->published_at ?? $article->created_at)->toIso8601String(),
            'dateModified' => $article->updated_at->toIso8601String(),
            'articleSection' => $article->category,
            'wordCount' => $article->word_count,
            'author' => [
                '@type' => 'Organization',
                'name' => '247Marketing',
                'url' => url('/'),
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => '247Marketing',
                'url' => url('/'),
            ],
            'mainEntityOfPage' => [
                '@type' => 'WebPage',
                '@id' => $article->effective_canonical_url,
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blog', 'item' => route('blog.index')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $article->title, 'item' => $article->effective_canonical_url],
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endpush

@section('content')
    {{-- Article Header & Hero Image --}}
    <section class="bg-white -mt-20 pt-32 pb-8 sm:pt-36 sm:pb-10">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <h1 data-aos="fade-up" class="max-w-4xl text-[28px] sm:text-[36px] lg:text-[42px] font-bold leading-[1.2] tracking-[-0.02em] text-[#051c22]">
                {{ $article->title }}
            </h1>

            <div data-aos="fade-up" data-aos-delay="60" class="mt-6 overflow-hidden rounded-2xl border border-brand-border bg-[#eefaf3] shadow-[0_6px_24px_rgba(0,59,82,0.06)]">
                <img
                    src="{{ $article->image_url }}"
                    alt="{{ $article->title }}"
                    class="w-full aspect-[16/9] max-h-[460px] object-cover"
                >
            </div>
        </div>
    </section>

    {{-- Two-Column Article Body + Sidebar --}}
    <section class="py-4 sm:py-6 lg:py-8 bg-white">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

                {{-- Main Article Content --}}
                <article class="lg:col-span-8 rounded-2xl border border-brand-border bg-white p-6 sm:p-8 lg:p-10 shadow-[0_2px_12px_rgba(0,59,82,0.03)]">
                    <div class="space-y-4 text-[14.5px] sm:text-[15.5px] leading-[1.75] text-brand-navy-muted [&_img]:my-5 [&_img]:max-w-full [&_img]:h-auto [&_img]:rounded-xl [&_img]:border [&_img]:border-brand-border [&_pre]:my-4 [&_pre]:rounded-xl [&_pre]:bg-[#051c22] [&_pre]:p-4 [&_pre]:font-mono [&_pre]:text-[13px] [&_pre]:text-[#d2f6e5] [&_pre]:overflow-x-auto [&_code]:font-mono [&_code]:text-[13.5px] [&_blockquote]:border-l-4 [&_blockquote]:border-brand-green [&_blockquote]:pl-4 [&_blockquote]:italic [&_ul]:list-disc [&_ul]:pl-5 [&_ol]:list-decimal [&_ol]:pl-5 [&_a]:text-brand-dark-green [&_a]:underline [&_strong]:font-semibold [&_strong]:text-brand-navy">
                        @foreach ($article->intro ?? [] as $paragraph)
                            @if (str_starts_with(trim($paragraph), '<'))
                                {!! $paragraph !!}
                            @else
                                <p>{{ $paragraph }}</p>
                            @endif
                        @endforeach
                    </div>

                    <div class="mt-8 space-y-8">
                        @foreach ($article->sections ?? [] as $section)
                            <section id="{{ $section['id'] }}" class="scroll-mt-28">
                                <h2 class="text-[19px] sm:text-[22px] font-bold leading-[1.3] tracking-[-0.01em] text-brand-navy">
                                    {{ $section['heading'] }}
                                </h2>
                                <div class="mt-3 space-y-4 text-[14.5px] sm:text-[15px] leading-[1.75] text-brand-navy-muted [&_h3]:mt-5 [&_h3]:text-[17px] [&_h3]:font-bold [&_h3]:text-brand-navy [&_img]:my-5 [&_img]:max-w-full [&_img]:h-auto [&_img]:rounded-xl [&_img]:border [&_img]:border-brand-border [&_pre]:my-4 [&_pre]:rounded-xl [&_pre]:bg-[#051c22] [&_pre]:p-4 [&_pre]:font-mono [&_pre]:text-[13px] [&_pre]:text-[#d2f6e5] [&_pre]:overflow-x-auto [&_code]:font-mono [&_code]:text-[13.5px] [&_blockquote]:border-l-4 [&_blockquote]:border-brand-green [&_blockquote]:pl-4 [&_blockquote]:italic [&_ul]:list-disc [&_ul]:pl-5 [&_ol]:list-decimal [&_ol]:pl-5 [&_a]:text-brand-dark-green [&_a]:underline [&_strong]:font-semibold [&_strong]:text-brand-navy">
                                    @foreach ($section['paragraphs'] ?? [] as $paragraph)
                                        @if (str_starts_with(trim($paragraph), '<'))
                                            {!! $paragraph !!}
                                        @else
                                            <p>{{ $paragraph }}</p>
                                        @endif
                                    @endforeach
                                </div>
                            </section>
                        @endforeach
                    </div>
                </article>

                {{-- Right Sidebar --}}
                <aside class="lg:col-span-4 space-y-6 lg:sticky lg:top-28">
                    {{-- Table of Contents --}}
                    @if (! empty($article->sections))
                        <div class="rounded-2xl border border-brand-border bg-white p-5 sm:p-6 shadow-[0_2px_12px_rgba(0,59,82,0.03)]">
                            <h2 class="pb-3 border-b border-[#eef2f4] text-[11px] font-bold uppercase tracking-[0.08em] text-brand-navy-muted">
                                Table of Contents
                            </h2>
                            <nav aria-label="Table of contents" class="mt-3.5 space-y-2.5">
                                @foreach ($article->sections as $section)
                                    <a
                                        href="#{{ $section['id'] }}"
                                        class="block text-[13px] leading-[1.45] font-medium text-brand-navy-muted hover:text-brand-dark-green transition-colors"
                                    >
                                        {{ $section['heading'] }}
                                    </a>
                                @endforeach
                            </nav>
                        </div>
                    @endif

                    {{-- Recent Posts --}}
                    @if ($sidebarArticles->isNotEmpty())
                        <div class="rounded-2xl border border-brand-border bg-white p-5 sm:p-6 shadow-[0_2px_12px_rgba(0,59,82,0.03)]">
                            <h2 class="pb-3 border-b border-[#eef2f4] text-[11px] font-bold uppercase tracking-[0.08em] text-brand-navy-muted">
                                Recent Posts
                            </h2>
                            <div class="mt-3.5 divide-y divide-[#eef2f4]">
                                @foreach ($sidebarArticles as $item)
                                    <a href="{{ route('blog.show', $item->slug) }}" class="group block py-3 first:pt-0 last:pb-0">
                                        <h3 class="text-[13.5px] font-bold leading-[1.4] text-brand-navy group-hover:text-brand-dark-green transition-colors">
                                            {{ $item->title }}
                                        </h3>
                                        <span class="mt-1 inline-block text-[11.5px] font-medium text-brand-navy-muted">
                                            {{ $item->formatted_date }}
                                        </span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Mint CTA Card --}}
                    <div class="rounded-2xl border border-brand-mint-badge bg-[#eefaf3] p-6">
                        <h2 class="text-[16px] font-bold text-brand-navy">
                            {{ $article->cta_title }}
                        </h2>
                        <p class="mt-2 text-[13px] leading-[1.6] text-brand-navy-muted">
                            {{ $article->cta_desc }}
                        </p>
                        <a
                            href="{{ route('contact.show') }}"
                            class="mt-4 inline-flex w-full items-center justify-center rounded-lg bg-brand-dark-green hover:bg-[#056d3a] px-5 py-2.5 text-[13px] font-semibold text-white transition-colors"
                        >
                            Book A Demo
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    {{-- Continue Reading --}}
    @if ($continueReading->isNotEmpty())
        <section class="pt-10 pb-16 sm:pb-20 lg:pb-24 bg-white">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-wrap items-center justify-between gap-4 border-t border-brand-border pt-10">
                    <h2 class="text-[22px] sm:text-[24px] font-bold text-brand-navy">
                        Continue Reading
                    </h2>
                    <a href="{{ route('blog.index') }}" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand-dark-green hover:underline">
                        <span>View All {{ $totalCount }} Articles</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>

                <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach ($continueReading as $related)
                        <article class="group flex flex-col overflow-hidden rounded-2xl border border-brand-border bg-white shadow-[0_2px_12px_rgba(0,59,82,0.03)] transition-all duration-200 hover:border-[#86efac] hover:bg-linear-to-br hover:from-[#dbf5e7] hover:via-[#eaf9f1] hover:to-[#f5fcf8] hover:shadow-[0_10px_28px_rgba(6,130,69,0.08)]">
                            <a href="{{ route('blog.show', $related->slug) }}" class="flex h-full flex-col">
                                <div class="aspect-16/10 w-full overflow-hidden bg-[#eefaf3]">
                                    <img
                                        src="{{ $related->image_url }}"
                                        alt="{{ $related->title }}"
                                        loading="lazy"
                                        class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.03]"
                                    >
                                </div>

                                <div class="flex flex-1 flex-col justify-between p-5">
                                    <div>
                                        <span class="inline-flex items-center rounded-md bg-[#eefaf3] border border-brand-mint-badge px-2 py-0.5 text-[10.5px] font-bold uppercase tracking-wider text-brand-dark-green">
                                            {{ $related->category }}
                                        </span>

                                        <h3 class="mt-3 text-[16px] font-bold leading-[1.35] text-brand-navy transition-colors group-hover:text-brand-dark-green">
                                            {{ $related->title }}
                                        </h3>
                                    </div>

                                    <div class="mt-4 pt-3 border-t border-[#eef2f4] flex items-center gap-2 text-[11.5px] font-medium text-brand-navy-muted">
                                        <span>{{ $related->formatted_date }}</span>
                                        <span aria-hidden="true">&middot;</span>
                                        <span>{{ $related->read_time }}</span>
                                    </div>
                                </div>
                            </a>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
