@extends('layouts.app')

@section('title', 'Blog - WhatsApp Marketing Playbooks & Growth Insights | 247Marketing')
@section('meta_description', 'Practical strategies on re-engaging stalled leads, automating peak-hour support, and turning WhatsApp conversations into predictable revenue.')

@push('head')
    <link rel="canonical" href="{{ route('blog.index') }}">
    <meta name="robots" content="index, follow">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="247Marketing">
    <meta property="og:title" content="WhatsApp Marketing Playbooks &amp; Growth Insights | 247Marketing">
    <meta property="og:description" content="Practical strategies on re-engaging stalled leads, automating peak-hour support, and turning WhatsApp conversations into predictable revenue.">
    <meta property="og:url" content="{{ route('blog.index') }}">
    @if ($featuredArticle)
        <meta property="og:image" content="{{ $featuredArticle->image_url }}">
    @endif
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="WhatsApp Marketing Playbooks &amp; Growth Insights | 247Marketing">
    <meta name="twitter:description" content="Practical strategies on re-engaging stalled leads, automating peak-hour support, and turning WhatsApp conversations into predictable revenue.">
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'Blog',
            'name' => '247Marketing Blog — WhatsApp Marketing Playbooks & Growth Insights',
            'url' => route('blog.index'),
            'publisher' => [
                '@type' => 'Organization',
                'name' => '247Marketing',
                'url' => url('/'),
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endpush

@section('content')
    {{-- Hero Banner + Category Filters --}}
    <section class="bg-white -mt-20 pt-36 pb-10 sm:pt-40 sm:pb-12">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 data-aos="fade-up" class="mx-auto max-w-190 text-[32px] sm:text-[42px] lg:text-[46px] font-bold leading-[1.18] tracking-[-0.02em] text-[#051c22]">
                WhatsApp Marketing Playbooks &amp; Growth Insights
            </h1>
            <p data-aos="fade-up" data-aos-delay="50" class="mt-3.5 mx-auto max-w-165 text-[14px] sm:text-[15px] leading-[1.65] text-brand-navy-muted">
                Practical strategies on re-engaging stalled leads, automating peak-hour support, and turning WhatsApp conversations into predictable revenue.
            </p>

            {{-- Category Filter Pills --}}
            <div data-aos="fade-up" data-aos-delay="100" class="mt-7 flex flex-wrap items-center justify-center gap-2.5" role="tablist" aria-label="Filter articles by category">
                @foreach ($categories as $category)
                    @php
                        $isAll = $category === 'All';
                    @endphp
                    <button
                        type="button"
                        data-blog-filter="{{ $category }}"
                        aria-pressed="{{ $isAll ? 'true' : 'false' }}"
                        class="blog-filter-btn rounded-full border px-4 py-1.5 text-[12.5px] font-semibold transition-all duration-150 cursor-pointer {{ $isAll ? 'bg-brand-dark-green text-white border-brand-dark-green shadow-[0_4px_12px_rgba(6,130,69,0.2)]' : 'bg-white text-brand-navy-muted border-brand-border hover:border-[#86efac] hover:text-brand-navy' }}"
                    >
                        {{ $isAll ? "All Articles ({$totalCount})" : $category }}
                    </button>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Featured Playbook + Articles Grid --}}
    <section class="pt-4 pb-16 sm:pb-20 lg:pb-24 bg-white">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Featured Playbook Card --}}
            @if ($featuredArticle)
                <article
                    data-blog-card
                    data-blog-category="{{ $featuredArticle->category }}"
                    data-aos="fade-up"
                    class="group mb-10 overflow-hidden rounded-2xl border border-brand-border bg-white shadow-[0_4px_20px_rgba(0,59,82,0.04)] transition-all duration-200 hover:border-[#86efac] hover:bg-linear-to-br hover:from-[#dbf5e7] hover:via-[#eaf9f1] hover:to-[#f5fcf8] hover:shadow-[0_10px_28px_rgba(6,130,69,0.08)]"
                >
                    <a href="{{ route('blog.show', $featuredArticle->slug) }}" class="grid grid-cols-1 lg:grid-cols-12 items-stretch">
                        <div class="relative lg:col-span-6 overflow-hidden bg-[#eefaf3] min-h-60 sm:min-h-75">
                            <img
                                src="{{ $featuredArticle->image_url }}"
                                alt="{{ $featuredArticle->title }}"
                                class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.02]"
                            >
                            <span class="absolute top-4 left-4 inline-flex items-center rounded-full bg-brand-green px-3 py-1 text-[10.5px] font-bold uppercase tracking-[0.06em] text-white shadow-sm">
                                Featured Playbook
                            </span>
                        </div>

                        <div class="lg:col-span-6 flex flex-col justify-center p-6 sm:p-8 lg:p-10">
                            <div class="flex flex-wrap items-center gap-2.5">
                                <span class="inline-flex items-center rounded-full bg-[#eefaf3] border border-brand-mint-badge px-2.5 py-0.5 text-[11px] font-semibold text-brand-dark-green">
                                    {{ $featuredArticle->category }}
                                </span>
                                <span class="text-[12px] font-medium text-brand-navy-muted">
                                    {{ $featuredArticle->read_time }}
                                </span>
                            </div>

                            <h2 class="mt-4 text-[21px] sm:text-[25px] font-bold leading-[1.3] tracking-[-0.01em] text-brand-navy transition-colors group-hover:text-brand-dark-green">
                                {{ $featuredArticle->title }}
                            </h2>

                            <p class="mt-3 text-[13.5px] sm:text-[14px] leading-[1.65] text-brand-navy-muted">
                                {{ $featuredArticle->excerpt }}
                            </p>

                            <div class="mt-6 inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand-dark-green">
                                <span>Read Full Article</span>
                                <span aria-hidden="true" class="transition-transform duration-150 group-hover:translate-x-0.5">&rarr;</span>
                            </div>
                        </div>
                    </a>
                </article>
            @endif

            {{-- Articles Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" data-aos="fade-up" data-aos-delay="60">
                @foreach ($articles as $article)
                    <article
                        data-blog-card
                        data-blog-category="{{ $article->category }}"
                        class="group flex flex-col overflow-hidden rounded-2xl border border-brand-border bg-white shadow-[0_2px_12px_rgba(0,59,82,0.03)] transition-all duration-200 hover:border-[#86efac] hover:bg-linear-to-br hover:from-[#dbf5e7] hover:via-[#eaf9f1] hover:to-[#f5fcf8] hover:shadow-[0_10px_28px_rgba(6,130,69,0.08)]"
                    >
                        <a href="{{ route('blog.show', $article->slug) }}" class="flex h-full flex-col">
                            <div class="aspect-16/10 w-full overflow-hidden bg-[#eefaf3]">
                                <img
                                    src="{{ $article->image_url }}"
                                    alt="{{ $article->title }}"
                                    loading="lazy"
                                    class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.03]"
                                >
                            </div>

                            <div class="flex flex-1 flex-col justify-between p-5 sm:p-6">
                                <div>
                                    <div class="flex flex-wrap items-center gap-2.5">
                                        <span class="inline-flex items-center rounded-full bg-[#eefaf3] border border-brand-mint-badge px-2.5 py-0.5 text-[11px] font-semibold text-brand-dark-green">
                                            {{ $article->category }}
                                        </span>
                                        <span class="text-[11.5px] font-medium text-brand-navy-muted">
                                            {{ $article->read_time }}
                                        </span>
                                    </div>

                                    <h3 class="mt-3.5 text-[16.5px] sm:text-[17.5px] font-bold leading-[1.35] text-brand-navy transition-colors group-hover:text-brand-dark-green">
                                        {{ $article->title }}
                                    </h3>

                                    <p class="mt-2.5 text-[13px] leading-[1.62] text-brand-navy-muted">
                                        {{ $article->excerpt }}
                                    </p>
                                </div>

                                <div class="mt-5 pt-3.5 border-t border-[#e8eff2] flex items-center justify-between">
                                    <span class="inline-flex items-center gap-1.5 text-[12.5px] font-semibold text-brand-dark-green">
                                        <span>Read Article</span>
                                        <span aria-hidden="true" class="transition-transform duration-150 group-hover:translate-x-0.5">&rarr;</span>
                                    </span>
                                </div>
                            </div>
                        </a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const filterButtons = document.querySelectorAll('[data-blog-filter]');
            const blogCards = document.querySelectorAll('[data-blog-card]');

            if (!filterButtons.length || !blogCards.length) return;

            const activeClasses = ['bg-brand-dark-green', 'text-white', 'border-brand-dark-green', 'shadow-[0_4px_12px_rgba(6,130,69,0.2)]'];
            const inactiveClasses = ['bg-white', 'text-brand-navy-muted', 'border-brand-border', 'hover:border-[#86efac]', 'hover:text-brand-navy'];

            filterButtons.forEach((btn) => {
                btn.addEventListener('click', () => {
                    const selected = btn.getAttribute('data-blog-filter');

                    filterButtons.forEach((b) => {
                        const isMatch = b === btn;
                        b.setAttribute('aria-pressed', isMatch ? 'true' : 'false');
                        if (isMatch) {
                            b.classList.remove(...inactiveClasses);
                            b.classList.add(...activeClasses);
                        } else {
                            b.classList.remove(...activeClasses);
                            b.classList.add(...inactiveClasses);
                        }
                    });

                    blogCards.forEach((card) => {
                        const category = card.getAttribute('data-blog-category');
                        const show = selected === 'All' || category === selected;
                        card.classList.toggle('hidden', !show);
                    });
                });
            });
        });
    </script>
@endsection
