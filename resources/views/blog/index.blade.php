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

                            <div class="mt-6 inline-flex items-center gap-1.5 text-[13px] font-semibold text-[#006E36]">
                                <span>Read Full Article</span>
                                <svg aria-hidden="true" width="12" height="10" viewBox="92 2.5 11.5 7.5" fill="none" xmlns="http://www.w3.org/2000/svg" class="transition-transform duration-150 group-hover:translate-x-0.5">
                                    <path d="M92.1186 7.00539V5.58789H100.654L98.6286 3.56289L99.4911 2.70039L103.091 6.30039L99.4911 9.90039L98.6286 9.03789L100.661 7.00539H92.1186Z" fill="#006E36"/>
                                </svg>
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
                                    <span class="inline-flex items-center transition-transform duration-150 group-hover:translate-x-0.5" aria-label="Read Article">
                                        <svg width="104" height="12" viewBox="0 0 104 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M-0.000781298 11.0254V0.22539H4.46172C4.56672 0.22539 4.70172 0.23039 4.86672 0.24039C5.03172 0.24539 5.18422 0.26039 5.32422 0.28539C5.94922 0.38039 6.46422 0.58789 6.86922 0.90789C7.27922 1.22789 7.58172 1.63289 7.77672 2.12289C7.97672 2.60789 8.07672 3.14789 8.07672 3.74289C8.07672 4.62289 7.85422 5.38039 7.40922 6.01539C6.96422 6.64539 6.28172 7.03539 5.36172 7.18539L4.58922 7.25289H1.80672V11.0254H-0.000781298ZM6.20172 11.0254L4.07172 6.63039L5.90922 6.22539L8.24922 11.0254H6.20172ZM1.80672 5.56539H4.38672C4.48672 5.56539 4.59922 5.56039 4.72422 5.55039C4.84922 5.54039 4.96422 5.52039 5.06922 5.49039C5.36922 5.41539 5.60422 5.28289 5.77422 5.09289C5.94922 4.90289 6.07172 4.68789 6.14172 4.44789C6.21672 4.20789 6.25422 3.97289 6.25422 3.74289C6.25422 3.51289 6.21672 3.27789 6.14172 3.03789C6.07172 2.79289 5.94922 2.57539 5.77422 2.38539C5.60422 2.19539 5.36922 2.06289 5.06922 1.98789C4.96422 1.95789 4.84922 1.94039 4.72422 1.93539C4.59922 1.92539 4.48672 1.92039 4.38672 1.92039H1.80672V5.56539ZM13.5841 11.2504C12.7641 11.2504 12.0441 11.0729 11.4241 10.7179C10.8041 10.3629 10.3191 9.87039 9.96906 9.24039C9.62406 8.61039 9.45156 7.88539 9.45156 7.06539C9.45156 6.18039 9.62156 5.41289 9.96156 4.76289C10.3016 4.10789 10.7741 3.60039 11.3791 3.24039C11.9841 2.88039 12.6841 2.70039 13.4791 2.70039C14.3191 2.70039 15.0316 2.89789 15.6166 3.29289C16.2066 3.68289 16.6441 4.23539 16.9291 4.95039C17.2141 5.66539 17.3216 6.50789 17.2516 7.47789H15.4591V6.81789C15.4541 5.93789 15.2991 5.29539 14.9941 4.89039C14.6891 4.48539 14.2091 4.28289 13.5541 4.28289C12.8141 4.28289 12.2641 4.51289 11.9041 4.97289C11.5441 5.42789 11.3641 6.09539 11.3641 6.97539C11.3641 7.79539 11.5441 8.43039 11.9041 8.88039C12.2641 9.33039 12.7891 9.55539 13.4791 9.55539C13.9241 9.55539 14.3066 9.45789 14.6266 9.26289C14.9516 9.06289 15.2016 8.77539 15.3766 8.40039L17.1616 8.94039C16.8516 9.67039 16.3716 10.2379 15.7216 10.6429C15.0766 11.0479 14.3641 11.2504 13.5841 11.2504ZM10.7941 7.47789V6.11289H16.3666V7.47789H10.7941ZM21.0435 11.2504C20.4585 11.2504 19.9635 11.1404 19.5585 10.9204C19.1535 10.6954 18.846 10.3979 18.636 10.0279C18.431 9.65789 18.3285 9.25039 18.3285 8.80539C18.3285 8.41539 18.3935 8.06539 18.5235 7.75539C18.6535 7.44039 18.8535 7.17039 19.1235 6.94539C19.3935 6.71539 19.7435 6.52789 20.1735 6.38289C20.4985 6.27789 20.8785 6.18289 21.3135 6.09789C21.7535 6.01289 22.2285 5.93539 22.7385 5.86539C23.2535 5.79039 23.791 5.71039 24.351 5.62539L23.706 5.99289C23.711 5.43289 23.586 5.02039 23.331 4.75539C23.076 4.49039 22.646 4.35789 22.041 4.35789C21.676 4.35789 21.3235 4.44289 20.9835 4.61289C20.6435 4.78289 20.406 5.07539 20.271 5.49039L18.621 4.97289C18.821 4.28789 19.201 3.73789 19.761 3.32289C20.326 2.90789 21.086 2.70039 22.041 2.70039C22.761 2.70039 23.3935 2.81789 23.9385 3.05289C24.4885 3.28789 24.896 3.67289 25.161 4.20789C25.306 4.49289 25.3935 4.78539 25.4235 5.08539C25.4535 5.38039 25.4685 5.70289 25.4685 6.05289V11.0254H23.886V9.27039L24.1485 9.55539C23.7835 10.1404 23.356 10.5704 22.866 10.8454C22.381 11.1154 21.7735 11.2504 21.0435 11.2504ZM21.4035 9.81039C21.8135 9.81039 22.1635 9.73789 22.4535 9.59289C22.7435 9.44789 22.9735 9.27039 23.1435 9.06039C23.3185 8.85039 23.436 8.65289 23.496 8.46789C23.591 8.23789 23.6435 7.97539 23.6535 7.68039C23.6685 7.38039 23.676 7.13789 23.676 6.95289L24.231 7.11789C23.686 7.20289 23.2185 7.27789 22.8285 7.34289C22.4385 7.40789 22.1035 7.47039 21.8235 7.53039C21.5435 7.58539 21.296 7.64789 21.081 7.71789C20.871 7.79289 20.6935 7.88039 20.5485 7.98039C20.4035 8.08039 20.291 8.19539 20.211 8.32539C20.136 8.45539 20.0985 8.60789 20.0985 8.78289C20.0985 8.98289 20.1485 9.16039 20.2485 9.31539C20.3485 9.46539 20.4935 9.58539 20.6835 9.67539C20.8785 9.76539 21.1185 9.81039 21.4035 9.81039ZM30.6686 11.2504C29.9236 11.2504 29.2736 11.0629 28.7186 10.6879C28.1636 10.3129 27.7336 9.80289 27.4286 9.15789C27.1236 8.51289 26.9711 7.78539 26.9711 6.97539C26.9711 6.15539 27.1236 5.42539 27.4286 4.78539C27.7386 4.14039 28.1761 3.63289 28.7411 3.26289C29.3061 2.88789 29.9711 2.70039 30.7361 2.70039C31.5061 2.70039 32.1511 2.88789 32.6711 3.26289C33.1961 3.63289 33.5936 4.14039 33.8636 4.78539C34.1336 5.43039 34.2686 6.16039 34.2686 6.97539C34.2686 7.78039 34.1336 8.50789 33.8636 9.15789C33.5936 9.80289 33.1911 10.3129 32.6561 10.6879C32.1211 11.0629 31.4586 11.2504 30.6686 11.2504ZM30.9461 9.63039C31.4311 9.63039 31.8211 9.52039 32.1161 9.30039C32.4161 9.07539 32.6336 8.76289 32.7686 8.36289C32.9086 7.96289 32.9786 7.50039 32.9786 6.97539C32.9786 6.44539 32.9086 5.98289 32.7686 5.58789C32.6336 5.18789 32.4211 4.87789 32.1311 4.65789C31.8411 4.43289 31.4661 4.32039 31.0061 4.32039C30.5211 4.32039 30.1211 4.44039 29.8061 4.68039C29.4911 4.91539 29.2586 5.23539 29.1086 5.64039C28.9586 6.04039 28.8836 6.48539 28.8836 6.97539C28.8836 7.47039 28.9561 7.92039 29.1011 8.32539C29.2511 8.72539 29.4786 9.04289 29.7836 9.27789C30.0886 9.51289 30.4761 9.63039 30.9461 9.63039ZM32.9786 11.0254V5.34039H32.7536V0.22539H34.5761V11.0254H32.9786ZM38.9318 11.0254L42.3368 0.22539H44.9843L48.3893 11.0254H46.5293L43.4393 1.33539H43.8443L40.7918 11.0254H38.9318ZM40.8293 8.68539V6.99789H46.4993V8.68539H40.8293ZM49.7453 11.0254V2.92539H51.3428V4.89789L51.1478 4.64289C51.2478 4.37289 51.3803 4.12789 51.5453 3.90789C51.7153 3.68289 51.9178 3.49789 52.1528 3.35289C52.3528 3.21789 52.5728 3.11289 52.8128 3.03789C53.0578 2.95789 53.3078 2.91039 53.5628 2.89539C53.8178 2.87539 54.0653 2.88539 54.3053 2.92539V4.61289C54.0653 4.54289 53.7878 4.52039 53.4728 4.54539C53.1628 4.57039 52.8828 4.65789 52.6328 4.80789C52.3828 4.94289 52.1778 5.11539 52.0178 5.32539C51.8628 5.53539 51.7478 5.77539 51.6728 6.04539C51.5978 6.31039 51.5603 6.59789 51.5603 6.90789V11.0254H49.7453ZM60.484 11.0254C59.949 11.1254 59.424 11.1679 58.909 11.1529C58.399 11.1429 57.9415 11.0504 57.5365 10.8754C57.1315 10.6954 56.824 10.4129 56.614 10.0279C56.429 9.67789 56.3315 9.32039 56.3215 8.95539C56.3115 8.59039 56.3065 8.17789 56.3065 7.71789V0.67539H58.1065V7.61289C58.1065 7.93789 58.109 8.22289 58.114 8.46789C58.124 8.71289 58.1765 8.91289 58.2715 9.06789C58.4515 9.36789 58.739 9.53539 59.134 9.57039C59.529 9.60539 59.979 9.58539 60.484 9.51039V11.0254ZM54.8365 4.34289V2.92539H60.484V4.34289H54.8365ZM62.3758 1.69539V0.0378904H64.1833V1.69539H62.3758ZM62.3758 11.0254V2.92539H64.1833V11.0254H62.3758ZM69.9474 11.2504C69.1124 11.2504 68.3999 11.0654 67.8099 10.6954C67.2199 10.3204 66.7674 9.81039 66.4524 9.16539C66.1424 8.52039 65.9849 7.79039 65.9799 6.97539C65.9849 6.14539 66.1474 5.41039 66.4674 4.77039C66.7924 4.12539 67.2524 3.62039 67.8474 3.25539C68.4424 2.88539 69.1499 2.70039 69.9699 2.70039C70.8899 2.70039 71.6674 2.93289 72.3024 3.39789C72.9424 3.85789 73.3599 4.48789 73.5549 5.28789L71.7549 5.77539C71.6149 5.34039 71.3824 5.00289 71.0574 4.76289C70.7324 4.51789 70.3624 4.39539 69.9474 4.39539C69.4774 4.39539 69.0899 4.50789 68.7849 4.73289C68.4799 4.95289 68.2549 5.25789 68.1099 5.64789C67.9649 6.03789 67.8924 6.48039 67.8924 6.97539C67.8924 7.74539 68.0649 8.36789 68.4099 8.84289C68.7549 9.31789 69.2674 9.55539 69.9474 9.55539C70.4274 9.55539 70.8049 9.44539 71.0799 9.22539C71.3599 9.00539 71.5699 8.68789 71.7099 8.27289L73.5549 8.68539C73.3049 9.51039 72.8674 10.1454 72.2424 10.5904C71.6174 11.0304 70.8524 11.2504 69.9474 11.2504ZM74.9881 11.0254V0.00039053H76.7956V11.0254H74.9881ZM82.7247 11.2504C81.9047 11.2504 81.1847 11.0729 80.5647 10.7179C79.9447 10.3629 79.4597 9.87039 79.1097 9.24039C78.7647 8.61039 78.5922 7.88539 78.5922 7.06539C78.5922 6.18039 78.7622 5.41289 79.1022 4.76289C79.4422 4.10789 79.9147 3.60039 80.5197 3.24039C81.1247 2.88039 81.8247 2.70039 82.6197 2.70039C83.4597 2.70039 84.1722 2.89789 84.7572 3.29289C85.3472 3.68289 85.7847 4.23539 86.0697 4.95039C86.3547 5.66539 86.4622 6.50789 86.3922 7.47789H84.5997V6.81789C84.5947 5.93789 84.4397 5.29539 84.1347 4.89039C83.8297 4.48539 83.3497 4.28289 82.6947 4.28289C81.9547 4.28289 81.4047 4.51289 81.0447 4.97289C80.6847 5.42789 80.5047 6.09539 80.5047 6.97539C80.5047 7.79539 80.6847 8.43039 81.0447 8.88039C81.4047 9.33039 81.9297 9.55539 82.6197 9.55539C83.0647 9.55539 83.4472 9.45789 83.7672 9.26289C84.0922 9.06289 84.3422 8.77539 84.5172 8.40039L86.3022 8.94039C85.9922 9.67039 85.5122 10.2379 84.8622 10.6429C84.2172 11.0479 83.5047 11.2504 82.7247 11.2504ZM79.9347 7.47789V6.11289H85.5072V7.47789H79.9347ZM92.1186 7.00539V5.58789H100.654L98.6286 3.56289L99.4911 2.70039L103.091 6.30039L99.4911 9.90039L98.6286 9.03789L100.661 7.00539H92.1186Z" fill="#006E36"/>
                                        </svg>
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
