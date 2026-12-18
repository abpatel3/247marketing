@extends('layouts.app')

@section('title', 'Use Cases - WhatsApp Use Cases for Every Industry | 247Marketing')

@section('content')
    {{-- Section 1: Hero Banner --}}
    <section class="help-hero-bg -mt-20 pt-36 pb-14 sm:pt-40 sm:pb-16">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="mx-auto max-w-4xl text-3xl sm:text-4xl lg:text-[44px] font-extrabold leading-[1.18] tracking-tight text-brand-navy" data-aos="fade-up">
                WhatsApp Use Cases for Every Stage of<br class="hidden sm:inline">
                <span class="text-brand-dark-green">Customer Communication</span>
            </h1>
            <p class="mx-auto mt-4 max-w-2xl text-sm sm:text-[15px] leading-relaxed text-brand-navy-muted" data-aos="fade-up" data-aos-delay="80">
                Explore how businesses across Education &amp; EdTech, Retail &amp; D2C, Real Estate, and Travel &amp; Hospitality use 247Marketing to automate enquiries, send timely updates, and build lasting customer relationships.
            </p>
        </div>
    </section>

    {{-- Section 2: Choose an Industry Use Case --}}
    <section class="bg-white py-14 sm:py-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-xl text-center mb-12" data-aos="fade-up">
                <h2 class="text-2xl sm:text-3xl lg:text-[34px] font-extrabold tracking-tight text-brand-navy">
                    Choose an Industry <span class="text-brand-dark-green">Use Case</span>
                </h2>
                <p class="mt-2.5 text-sm leading-relaxed text-brand-navy-muted">
                    Click any industry below to view its dedicated page, workflows, and WhatsApp communication use cases.
                </p>
            </div>

            @php
                $caseStudies = \App\Models\CaseStudy::active()
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->get();
            @endphp

            <div class="mx-auto max-w-5xl grid grid-cols-1 md:grid-cols-2 gap-7 lg:gap-8">
                @foreach ($caseStudies as $index => $item)
                    <a
                        href="{{ route('case-studies.show', $item->slug) }}"
                        class="group flex flex-col justify-between overflow-hidden rounded-3xl border border-[#ccefd9] bg-[#f4fbf7] transition-all duration-200 hover:-translate-y-0.5 hover:border-brand-green hover:bg-[#eaf9f1] hover:shadow-[0_14px_34px_rgba(0,59,82,0.08)]"
                        data-aos="fade-up"
                        data-aos-delay="{{ ($index % 2) * 80 }}"
                    >
                        <div>
                            <div class="relative overflow-hidden bg-[#e9f8ef]">
                                <img
                                    src="{{ $item->hero_image_url }}"
                                    alt="{{ $item->badge }}"
                                    class="h-56 sm:h-60 w-full object-cover transition-transform duration-300 group-hover:scale-[1.03]"
                                >
                                <span class="absolute top-3.5 left-3.5 inline-flex items-center rounded-full bg-white/95 px-3 py-1 text-[11px] font-bold text-brand-dark-green shadow-sm">
                                    {{ $item->badge }}
                                </span>
                            </div>

                            <div class="px-6 pt-5 pb-4">
                                <h3 class="text-[18px] sm:text-[19px] font-extrabold leading-snug text-brand-navy">
                                    {{ $item->title }}
                                </h3>
                                <p class="mt-2 text-[13.5px] leading-relaxed text-brand-navy-muted">
                                    {{ $item->subtitle }}
                                </p>
                            </div>
                        </div>

                        <div class="px-6 pb-5 pt-2">
                            <div class="border-t border-[#d7eee0] pt-4">
                                <span class="inline-flex items-center gap-1.5 text-[13px] font-bold text-brand-dark-green group-hover:gap-2.5 transition-all">
                                    <span>View {{ $item->badge }} Use Cases</span>
                                    <span aria-hidden="true">&rarr;</span>
                                </span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endsection
