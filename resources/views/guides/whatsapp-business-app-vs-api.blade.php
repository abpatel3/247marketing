@extends('layouts.app')

@section('title', 'WhatsApp Business App vs API: Which One Is Right for You? — 247Marketing Guides')

@section('content')
    <div class="bg-white py-10 sm:py-14 lg:py-16">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Page Header --}}
            <div class="mb-8 max-w-3xl" data-aos="fade-up">
                <h1 class="text-2xl sm:text-3xl lg:text-[38px] font-bold leading-[1.2] tracking-tight text-brand-navy">
                    WhatsApp Business App vs API: Which One Is Right for You?
                </h1>
            </div>

            {{-- 2-Column Layout --}}
            <div class="flex flex-col lg:flex-row items-start gap-8">
                {{-- Left Main Document Column --}}
                <article class="w-full flex-1 min-w-0 rounded-[18px] border border-brand-border bg-white p-6 sm:p-8 lg:p-10 space-y-9">
                    {{-- Intro Paragraph --}}
                    <p class="text-[15px] leading-relaxed text-brand-navy-muted">
                        WhatsApp offers different solutions for businesses depending on their communication needs. The WhatsApp Business App is designed for direct, manual communication, while the WhatsApp Business API supports businesses that need more advanced communication tools.
                    </p>

                    {{-- Section 1: Understanding the Difference --}}
                    <section id="understanding-the-difference" class="scroll-mt-24 space-y-4">
                        <h2 class="text-xl sm:text-[22px] font-bold text-brand-navy">
                            Understanding the Difference
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            {{-- Business App Card --}}
                            <div class="rounded-xl border border-brand-border bg-[#f8fafb] p-5 space-y-3">
                                <h3 class="text-[15px] font-bold text-brand-navy">
                                    WhatsApp Business App
                                </h3>
                                <p class="text-[13px] leading-relaxed text-brand-navy-muted">
                                    The WhatsApp Business App is suitable for small businesses that manage customer conversations directly from a mobile device.
                                </p>
                                <p class="text-[10px] font-bold uppercase tracking-[0.06em] text-brand-navy-muted/80">
                                    It offers features such as:
                                </p>
                                <ul class="space-y-2">
                                    @foreach ([
                                        'Business profile and product catalogue.',
                                        'Quick replies and greeting messages.',
                                        'Labels for organizing chats.',
                                        'Basic customer communication.',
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

                            {{-- Business API Card --}}
                            <div class="rounded-xl border border-[#b7e4c7] bg-[#e9f8ef] p-5 space-y-3">
                                <h3 class="text-[15px] font-bold text-brand-navy">
                                    WhatsApp Business API
                                </h3>
                                <p class="text-[13px] leading-relaxed text-brand-navy-muted">
                                    The WhatsApp Business API is designed for businesses that need to manage communication at a larger scale through a connected software platform.
                                </p>
                                <p class="text-[10px] font-bold uppercase tracking-[0.06em] text-brand-dark-green">
                                    With 247Marketing, businesses can use:
                                </p>
                                <ul class="space-y-2">
                                    @foreach ([
                                        'WhatsApp marketing campaigns.',
                                        'Automated customer interactions.',
                                        'AI chatbot functionality.',
                                        'Shared team inbox.',
                                        'Campaign analytics and reporting.',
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
                        </div>
                    </section>

                    {{-- Section 2: App vs API: Quick Comparison --}}
                    <section id="quick-comparison" class="scroll-mt-24 space-y-4">
                        <h2 class="text-xl sm:text-[22px] font-bold text-brand-navy">
                            App vs API: Quick Comparison
                        </h2>
                        <div class="overflow-x-auto rounded-xl border border-brand-border">
                            <table class="w-full min-w-135 border-collapse text-left text-[13px]">
                                <thead>
                                    <tr class="border-b border-brand-mint-badge bg-[#e9f8ef]">
                                        <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-[0.06em] text-brand-dark-green">Feature</th>
                                        <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-[0.06em] text-brand-dark-green">Business App</th>
                                        <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-[0.06em] text-brand-dark-green">Business API</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-brand-border bg-white">
                                    @foreach ([
                                        ['Usage', 'Mobile application', 'Connected platform'],
                                        ['Team communication', 'Limited device support', 'Shared team access through a platform'],
                                        ['Campaigns', 'Basic broadcasts', 'Scalable campaign tools'],
                                        ['Automation', 'Basic replies', 'Advanced automation'],
                                        ['Chatbot', 'Not built in as a full platform feature', 'Supported through connected tools'],
                                        ['Analytics', 'Basic', 'Platform-based reporting'],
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

                    {{-- Section 3: When Should You Choose Each Option? --}}
                    <section id="which-one-should-you-choose" class="scroll-mt-24 space-y-4">
                        <h2 class="text-xl sm:text-[22px] font-bold text-brand-navy">
                            When Should You Choose Each Option?
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="rounded-xl border border-brand-border bg-[#f8fafb] p-5">
                                <h3 class="mb-3 text-[15px] font-bold text-brand-navy">
                                    Choose the Business App if:
                                </h3>
                                <ul class="space-y-2.5">
                                    @foreach ([
                                        'You manage customer messages yourself.',
                                        'Your communication volume is low.',
                                        'You need basic business messaging tools.',
                                        "You don't require advanced automation.",
                                    ] as $point)
                                        <li class="flex items-start gap-2.5 text-[13px] leading-relaxed text-brand-navy-muted">
                                            <span class="mt-0.5 inline-flex h-4 w-4 shrink-0 items-center justify-center rounded-full bg-[#00b65a] text-white">
                                                <svg class="h-2.5 w-2.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                    <path fill-rule="evenodd" d="M16.704 5.29a1 1 0 010 1.42l-7.2 7.2a1 1 0 01-1.415 0l-3.6-3.6a1 1 0 111.414-1.42l2.893 2.894 6.493-6.494a1 1 0 011.415 0z" clip-rule="evenodd" />
                                                </svg>
                                            </span>
                                            <span>{{ $point }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <div class="rounded-xl border border-[#b7e4c7] bg-[#e9f8ef] p-5">
                                <h3 class="mb-3 text-[15px] font-bold text-brand-navy">
                                    Consider the API if:
                                </h3>
                                <ul class="space-y-2.5">
                                    @foreach ([
                                        'Multiple team members handle customer conversations.',
                                        'You regularly send marketing campaigns.',
                                        'You want to automate repetitive customer interactions.',
                                        'You need centralized contact management and reporting.',
                                    ] as $point)
                                        <li class="flex items-start gap-2.5 text-[13px] leading-relaxed text-brand-navy">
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

                    {{-- FAQ --}}
                    @include('guides._faq', [
                        'faqs' => [
                            [
                                'question' => 'Is the WhatsApp Business App free?',
                                'answer' => "Yes, the app is free to download and use, subject to WhatsApp's applicable terms.",
                            ],
                            [
                                'question' => 'Is the API a separate mobile application?',
                                'answer' => 'No. The WhatsApp Business API has no standalone mobile app of its own; instead, it connects to a messaging platform like 247Marketing.',
                            ],
                            [
                                'question' => 'Can I use the same number for both?',
                                'answer' => 'No, a single phone number cannot run simultaneously on both the standard WhatsApp Business App and the WhatsApp Business API unless supported via Meta coexistence or after migrating the number.',
                            ],
                        ],
                    ])
                </article>

                {{-- Right Sticky Sidebar --}}
                @include('guides._sidebar', [
                    'toc' => [
                        ['id' => 'understanding-the-difference', 'label' => 'Understanding the Difference'],
                        ['id' => 'quick-comparison', 'label' => 'App vs API: Quick Comparison'],
                        ['id' => 'which-one-should-you-choose', 'label' => 'Which One Should You Choose?'],
                        ['id' => 'faq', 'label' => 'Frequently Asked Questions'],
                    ],
                    'moreGuides' => [
                        ['route' => 'guides.setup', 'category' => 'GETTING STARTED', 'title' => 'How to Set Up Your WhatsApp Business API'],
                        ['route' => 'guides.cloud-vs-onpremise', 'category' => 'GETTING STARTED', 'title' => 'WhatsApp Cloud API vs On-Premise API'],
                        ['route' => 'guides.pricing', 'category' => 'PRICING', 'title' => 'Understanding WhatsApp Business API Pricing in India'],
                    ],
                    'demoCta' => 'Move beyond manual mobile replies with campaigns, automation, and a shared team inbox.',
                ])
            </div>
        </div>
    </div>
@endsection
