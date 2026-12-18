@extends('layouts.app')

@section('title', 'WhatsApp Cloud API vs On-Premise API — 247Marketing Guides')

@section('content')
    <div class="bg-white py-10 sm:py-14 lg:py-16">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Page Header --}}
            <div class="mb-8 max-w-3xl" data-aos="fade-up">
                <h1 class="text-2xl sm:text-3xl lg:text-[38px] font-bold leading-[1.2] tracking-tight text-brand-navy">
                    WhatsApp Cloud API vs On-Premise API
                </h1>
            </div>

            {{-- 2-Column Layout --}}
            <div class="flex flex-col lg:flex-row items-start gap-8">
                {{-- Left Main Document Column --}}
                <article class="w-full flex-1 min-w-0 rounded-[18px] border border-brand-border bg-white p-6 sm:p-8 lg:p-10 space-y-9">
                    {{-- Intro Paragraph --}}
                    <p class="text-[15px] leading-relaxed text-brand-navy-muted">
                        WhatsApp Business API has evolved over time, changing how businesses connect and manage their messaging infrastructure. Understanding Cloud API and On-Premise API helps explain the current WhatsApp Business Platform.
                    </p>

                    {{-- Section 1: Understanding Both API Options --}}
                    <section id="cloud-vs-on-premise" class="scroll-mt-24 space-y-4">
                        <h2 class="text-xl sm:text-[22px] font-bold text-brand-navy">
                            Understanding Both API Options
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            {{-- Cloud API Card --}}
                            <div class="rounded-xl border border-[#b7e4c7] bg-[#e9f8ef] p-5 space-y-3">
                                <h3 class="text-[15px] font-bold text-brand-navy">
                                    What Is WhatsApp Cloud API?
                                </h3>
                                <p class="text-[13px] leading-relaxed text-brand-navy-muted">
                                    Cloud API is hosted and maintained by Meta. Businesses connect to it through a supported platform without needing to maintain their own WhatsApp API servers.
                                </p>
                                <p class="text-[10px] font-bold uppercase tracking-[0.06em] text-brand-dark-green">
                                    Key Characteristics:
                                </p>
                                <ul class="space-y-2">
                                    @foreach ([
                                        'Infrastructure hosted by Meta.',
                                        'No separate API server installation by the business.',
                                        'Platform-based integration.',
                                        'Meta-managed updates and infrastructure.',
                                    ] as $point)
                                        <li class="flex items-start gap-2 text-[13px] leading-relaxed text-brand-navy">
                                            <span class="mt-0.5 inline-flex h-4 w-4 shrink-0 items-center justify-center text-brand-dark-green">
                                                <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                    <path fill-rule="evenodd" d="M16.704 5.29a1 1 0 010 1.42l-7.2 7.2a1 1 0 01-1.415 0l-3.6-3.6a1 1 0 111.414-1.42l2.893 2.894 6.493-6.494a1 1 0 011.415 0z" clip-rule="evenodd" />
                                                </svg>
                                            </span>
                                            <span>{{ $point }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            {{-- On-Premise API Card --}}
                            <div class="rounded-xl border border-brand-border bg-[#f8fafb] p-5 space-y-3">
                                <h3 class="text-[15px] font-bold text-brand-navy">
                                    What Was On-Premise API?
                                </h3>
                                <p class="text-[13px] leading-relaxed text-brand-navy-muted">
                                    The On-Premise API was an older solution where businesses or their providers hosted the API infrastructure on their own servers.
                                </p>
                                <p class="text-[10px] font-bold uppercase tracking-[0.06em] text-brand-navy-muted/80">
                                    This required:
                                </p>
                                <ul class="space-y-2">
                                    @foreach ([
                                        'Server setup and maintenance.',
                                        'Infrastructure management.',
                                        'Software updates and security maintenance.',
                                        'Technical resources for scaling.',
                                    ] as $point)
                                        <li class="flex items-start gap-2 text-[13px] leading-relaxed text-brand-navy-muted">
                                            <span class="mt-0.5 inline-flex h-4 w-4 shrink-0 items-center justify-center text-brand-dark-green">
                                                <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                    <path fill-rule="evenodd" d="M16.704 5.29a1 1 0 010 1.42l-7.2 7.2a1 1 0 01-1.415 0l-3.6-3.6a1 1 0 111.414-1.42l2.893 2.894 6.493-6.494a1 1 0 011.415 0z" clip-rule="evenodd" />
                                                </svg>
                                            </span>
                                            <span>{{ $point }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </section>

                    {{-- Section 2: Cloud API vs On-Premise API --}}
                    <section id="side-by-side-comparison" class="scroll-mt-24 space-y-4">
                        <h2 class="text-xl sm:text-[22px] font-bold text-brand-navy">
                            Cloud API vs On-Premise API
                        </h2>
                        <div class="overflow-x-auto rounded-xl border border-brand-border">
                            <table class="w-full min-w-135 border-collapse text-left text-[13px]">
                                <thead>
                                    <tr class="border-b border-brand-mint-badge bg-[#e9f8ef]">
                                        <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-[0.06em] text-brand-dark-green">Feature</th>
                                        <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-[0.06em] text-brand-dark-green">Cloud API</th>
                                        <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-[0.06em] text-brand-dark-green">On-Premise API</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-brand-border bg-white">
                                    @foreach ([
                                        ['Hosting', 'Meta', 'Business or provider'],
                                        ['Infrastructure', 'Meta-managed', 'Self-managed'],
                                        ['Maintenance', 'Managed by Meta', 'Managed by business/provider'],
                                        ['Setup', 'Cloud-based connection', 'Server installation'],
                                        ['Current status', 'Supported option', 'Retired by Meta'],
                                    ] as $row)
                                        <tr class="hover:bg-[#f8fafb]/60">
                                            <td class="px-4 py-3.5 align-top font-bold text-brand-navy">{{ $row[0] }}</td>
                                            <td class="px-4 py-3.5 align-top text-brand-navy-muted">{{ $row[1] }}</td>
                                            <td class="px-4 py-3.5 align-top text-brand-navy-muted">{{ $row[2] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </section>

                    {{-- Section 3: Why Did Meta Move to Cloud API? --}}
                    <section id="why-meta-moved" class="scroll-mt-24 space-y-3">
                        <h2 class="text-xl sm:text-[22px] font-bold text-brand-navy">
                            Why Did Meta Move to Cloud API?
                        </h2>
                        <p class="text-[13px] sm:text-sm leading-relaxed text-brand-navy-muted">
                            Cloud infrastructure allows Meta to manage updates, security improvements and new capabilities centrally.
                        </p>
                        <p class="text-[13px] sm:text-sm leading-relaxed text-brand-navy-muted">
                            It also reduces the infrastructure and maintenance responsibilities previously required from businesses and providers.
                        </p>
                    </section>

                    {{-- Section 4: What Does This Mean for Businesses? --}}
                    <section id="what-this-means" class="scroll-mt-24 space-y-4">
                        <h2 class="text-xl sm:text-[22px] font-bold text-brand-navy">
                            What Does This Mean for Businesses?
                        </h2>
                        <div class="rounded-xl border border-brand-mint-badge border-l-4 border-l-brand-dark-green bg-brand-mint p-5 space-y-2.5">
                            <p class="text-[13px] leading-relaxed text-brand-navy">
                                <strong class="font-bold">Meta retired the On-Premise API in October 2025.</strong> Businesses starting with WhatsApp Business API should use the Cloud API.
                            </p>
                            <p class="text-[13px] leading-relaxed text-brand-navy-muted">
                                If your business was using the older infrastructure, you should review your migration requirements and confirm the current status of your number and account with your provider.
                            </p>
                        </div>
                    </section>

                    {{-- FAQ --}}
                    @include('guides._faq', [
                        'faqs' => [
                            [
                                'question' => 'Is the On-Premise API still available?',
                                'answer' => 'No. Meta retired the On-Premise API in October 2025.',
                            ],
                            [
                                'question' => 'Do businesses need their own servers for Cloud API?',
                                'answer' => 'No. Meta hosts the Cloud API infrastructure, and 247Marketing provides the complete dashboard on top of it.',
                            ],
                            [
                                'question' => 'Does 247Marketing use WhatsApp Cloud API?',
                                'answer' => 'Yes. 247Marketing connects directly to the official WhatsApp Cloud API for fast onboarding, reliable delivery, and instant access to new Meta features.',
                            ],
                        ],
                    ])
                </article>

                {{-- Right Sticky Sidebar --}}
                @include('guides._sidebar', [
                    'toc' => [
                        ['id' => 'cloud-vs-on-premise', 'label' => 'Cloud API vs On-Premise API'],
                        ['id' => 'side-by-side-comparison', 'label' => 'Side-by-Side Comparison'],
                        ['id' => 'why-meta-moved', 'label' => 'Why Did Meta Move to Cloud API?'],
                        ['id' => 'what-this-means', 'label' => 'What Does This Mean for Businesses?'],
                        ['id' => 'faq', 'label' => 'Frequently Asked Questions'],
                    ],
                    'moreGuides' => [
                        ['route' => 'guides.setup', 'category' => 'GETTING STARTED', 'title' => 'How to Set Up Your WhatsApp Business API'],
                        ['route' => 'guides.app-vs-api', 'category' => 'GETTING STARTED', 'title' => 'WhatsApp Business App vs API: Which One Is Right for You?'],
                        ['route' => 'guides.template-rejection', 'category' => 'TEMPLATES', 'title' => 'Why WhatsApp Message Templates Get Rejected'],
                    ],
                    'demoCta' => 'Connect to the modern WhatsApp Cloud API with 247Marketing without managing any servers.',
                ])
            </div>
        </div>
    </div>
@endsection
