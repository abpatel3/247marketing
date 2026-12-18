@extends('layouts.app')

@section('title', "WhatsApp Messaging and India's DPDP Act — 247Marketing Guides")

@section('content')
    <div class="bg-white py-10 sm:py-14 lg:py-16">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Page Header --}}
            <div class="mb-8 max-w-3xl" data-aos="fade-up">
                <h1 class="text-2xl sm:text-3xl lg:text-[38px] font-bold leading-[1.2] tracking-tight text-brand-navy">
                    WhatsApp Messaging and India's DPDP Act
                </h1>
            </div>

            {{-- 2-Column Layout --}}
            <div class="flex flex-col lg:flex-row items-start gap-8">
                {{-- Left Main Document Column --}}
                <article class="w-full flex-1 min-w-0 rounded-[18px] border border-brand-border bg-white p-6 sm:p-8 lg:p-10 space-y-9">
                    {{-- Intro Paragraph --}}
                    <p class="text-[15px] leading-relaxed text-brand-navy-muted">
                        Businesses collect customer details such as names, phone numbers and communication preferences to provide services and send updates. India's Digital Personal Data Protection (DPDP) Act, 2023 establishes requirements for handling personal data. Businesses using WhatsApp for customer communication should understand their responsibilities around consent, data usage and privacy.
                    </p>

                    {{-- Section 1: What Is the DPDP Act? --}}
                    <section id="what-is-dpdp" class="scroll-mt-24 space-y-4">
                        <div class="space-y-1.5">
                            <h2 class="text-xl sm:text-[22px] font-bold text-brand-navy">
                                What Is the DPDP Act?
                            </h2>
                            <p class="text-sm leading-relaxed text-brand-navy-muted">
                                The Digital Personal Data Protection Act, 2023 is India's law governing the processing of digital personal data. It introduces important responsibilities for organizations that collect and use personal information.
                            </p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="rounded-xl border border-[#b7e4c7] bg-[#e9f8ef] p-5 transition-all duration-200 hover:border-[#00b65a]">
                                <h3 class="mb-1.5 text-[15px] font-bold text-brand-navy">
                                    Data Principal
                                </h3>
                                <p class="text-[13px] leading-relaxed text-brand-navy-muted">
                                    The individual whose personal data is being used.
                                </p>
                            </div>
                            <div class="rounded-xl border border-brand-border bg-[#f8fafb] p-5 transition-all duration-200 hover:border-[#b7e4c7] hover:bg-[#e9f8ef]">
                                <h3 class="mb-1.5 text-[15px] font-bold text-brand-navy">
                                    Data Fiduciary
                                </h3>
                                <p class="text-[13px] leading-relaxed text-brand-navy-muted">
                                    The organization that decides why and how personal data is processed.
                                </p>
                            </div>
                            <div class="rounded-xl border border-brand-border bg-[#f8fafb] p-5 transition-all duration-200 hover:border-[#b7e4c7] hover:bg-[#e9f8ef]">
                                <h3 class="mb-1.5 text-[15px] font-bold text-brand-navy">
                                    Data Processor
                                </h3>
                                <p class="text-[13px] leading-relaxed text-brand-navy-muted">
                                    An entity that processes personal data on behalf of a Data Fiduciary.
                                </p>
                            </div>
                        </div>
                    </section>

                    {{-- Section 2: Why Does It Matter & Understanding Consent --}}
                    <section id="why-it-matters" class="scroll-mt-24 space-y-4">
                        <h2 class="text-xl sm:text-[22px] font-bold text-brand-navy">
                            Why Does It Matter &amp; Understanding Consent
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            {{-- Left Card --}}
                            <div class="rounded-xl border border-brand-border bg-[#f8fafb] p-5 space-y-3">
                                <h3 class="text-[15px] font-bold text-brand-navy">
                                    Why Does It Matter for WhatsApp Businesses?
                                </h3>
                                <p class="text-[13px] leading-relaxed text-brand-navy-muted">
                                    When businesses collect phone numbers and use them for WhatsApp communication, they should consider how that personal data is collected, stored and used:
                                </p>
                                <ul class="space-y-2">
                                    @foreach ([
                                        'Collecting customer information for clear purposes.',
                                        'Obtaining appropriate consent.',
                                        'Keeping customer information secure.',
                                        'Respecting customer preferences.',
                                        'Providing a way to withdraw consent.',
                                    ] as $point)
                                        <li class="flex items-start gap-2.5 text-[13px] leading-relaxed text-brand-navy-muted">
                                            <span class="mt-0.5 inline-flex h-4 w-4 shrink-0 items-center justify-center rounded-full bg-white border border-brand-mint-badge text-brand-dark-green">
                                                <svg class="h-2.5 w-2.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                    <path fill-rule="evenodd" d="M16.704 5.29a1 1 0 010 1.42l-7.2 7.2a1 1 0 01-1.415 0l-3.6-3.6a1 1 0 111.414-1.42l2.893 2.894 6.493-6.494a1 1 0 011.415 0z" clip-rule="evenodd" />
                                                </svg>
                                            </span>
                                            <span>{{ $point }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            {{-- Right Card --}}
                            <div class="rounded-xl border border-[#b7e4c7] bg-[#e9f8ef] p-5 space-y-3">
                                <h3 class="text-[15px] font-bold text-brand-navy">
                                    Understanding Customer Consent
                                </h3>
                                <p class="text-[13px] leading-relaxed text-brand-navy-muted">
                                    Before sending promotional messages, businesses should obtain the required permission from customers. A good consent process should:
                                </p>
                                <ul class="space-y-2">
                                    @foreach ([
                                        'Clearly explain what messages customers will receive.',
                                        'Identify the purpose of collecting their information.',
                                        'Allow customers to actively provide consent.',
                                        'Maintain records of consent.',
                                        'Provide an easy way to withdraw consent.',
                                    ] as $point)
                                        <li class="flex items-start gap-2.5 text-[13px] leading-relaxed text-brand-navy">
                                            <span class="mt-0.5 inline-flex h-4 w-4 shrink-0 items-center justify-center rounded-full bg-white text-brand-dark-green">
                                                <svg class="h-2.5 w-2.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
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

                    {{-- Section 3: Example of WhatsApp Opt-in Message --}}
                    <section id="opt-in-example" class="scroll-mt-24 space-y-4">
                        <h2 class="text-xl sm:text-[22px] font-bold text-brand-navy">
                            Example of WhatsApp Opt-in Message
                        </h2>
                        <div class="rounded-xl border border-[#b7e4c7] bg-[#e9f8ef] p-5 space-y-3">
                            <div>
                                <span class="inline-block rounded bg-white px-2 py-0.5 text-[10px] font-bold uppercase tracking-[0.06em] text-brand-dark-green">
                                    Sample Message
                                </span>
                                <h3 class="mt-2 text-sm font-bold text-brand-navy">
                                    Customer Consent
                                </h3>
                            </div>
                            <div class="rounded-lg border border-brand-mint-badge bg-white p-4 text-[13px] font-medium leading-relaxed text-brand-navy">
                                <p>"Would you like to receive product updates, offers and important announcements from [Business Name] on WhatsApp?</p>
                                <p>You can opt out anytime by replying STOP."</p>
                            </div>
                            <p class="text-[11px] text-brand-navy-muted">
                                Sample wording only. Adapt it to your business, consent purpose and applicable legal requirements.
                            </p>
                        </div>
                    </section>

                    {{-- Section 4: Best Practices & How 247Marketing Fits In --}}
                    <section id="best-practices" class="scroll-mt-24 space-y-4">
                        <h2 class="text-xl sm:text-[22px] font-bold text-brand-navy">
                            Best Practices &amp; How 247Marketing Fits In
                        </h2>
                        <div class="space-y-4">
                            <div class="rounded-xl border border-brand-border bg-[#f8fafb] p-5">
                                <h3 class="mb-3 text-[15px] font-bold text-brand-navy">
                                    Best Practices for Businesses
                                </h3>
                                <ul class="space-y-2.5">
                                    @foreach ([
                                        'Avoid sending promotional messages to purchased or unknown contact lists.',
                                        'Keep customer data accurate and updated.',
                                        'Collect only the information needed for your stated purposes.',
                                        'Limit access to customer information.',
                                        'Respect opt-out requests.',
                                        'Review your privacy and data-handling practices regularly.',
                                    ] as $point)
                                        <li class="flex items-start gap-2.5 text-[13px] leading-relaxed text-brand-navy-muted">
                                            <span class="mt-0.5 inline-flex h-4 w-4 shrink-0 items-center justify-center rounded-full bg-white border border-brand-mint-badge text-brand-dark-green">
                                                <svg class="h-2.5 w-2.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                    <path fill-rule="evenodd" d="M16.704 5.29a1 1 0 010 1.42l-7.2 7.2a1 1 0 01-1.415 0l-3.6-3.6a1 1 0 111.414-1.42l2.893 2.894 6.493-6.494a1 1 0 011.415 0z" clip-rule="evenodd" />
                                                </svg>
                                            </span>
                                            <span>{{ $point }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <div class="rounded-xl border border-brand-mint-badge border-l-4 border-l-brand-dark-green bg-brand-mint p-5 space-y-2.5">
                                <p class="text-[13px] leading-relaxed text-brand-navy">
                                    <strong class="font-bold">How 247Marketing Fits In:</strong> 247Marketing helps businesses manage WhatsApp communication, customer contacts and campaigns through a centralized platform.
                                </p>
                                <p class="text-[13px] leading-relaxed text-brand-navy-muted">
                                    Businesses remain responsible for ensuring that their customer data collection, consent and messaging practices comply with applicable laws and WhatsApp policies.
                                </p>
                            </div>
                        </div>
                    </section>

                    {{-- FAQ --}}
                    @include('guides._faq', [
                        'faqs' => [
                            [
                                'question' => 'Does the DPDP Act apply to WhatsApp marketing?',
                                'answer' => "It may apply when businesses process individuals' digital personal data for WhatsApp communication, subject to the Act's scope and applicable provisions.",
                            ],
                            [
                                'question' => 'Can businesses send promotional messages without consent?',
                                'answer' => "No. Businesses should obtain clear opt-in consent before sending promotional WhatsApp messages, both under Meta's policies and DPDP principles.",
                            ],
                            [
                                'question' => 'Can customers withdraw their consent?',
                                'answer' => 'Yes. Customers must be able to opt out or withdraw consent easily, and businesses must honor opt-out requests promptly.',
                            ],
                            [
                                'question' => 'Does using 247Marketing automatically make a business DPDP compliant?',
                                'answer' => 'No single software tool guarantees full legal compliance on its own. 247Marketing provides opt-in tracking and contact management tools, while your business remains responsible for lawful data collection and privacy notices.',
                            ],
                        ],
                    ])
                </article>

                {{-- Right Sticky Sidebar --}}
                @include('guides._sidebar', [
                    'toc' => [
                        ['id' => 'what-is-dpdp', 'label' => 'What Is the DPDP Act?'],
                        ['id' => 'why-it-matters', 'label' => 'Why It Matters & Consent'],
                        ['id' => 'opt-in-example', 'label' => 'Example of WhatsApp Opt-in'],
                        ['id' => 'best-practices', 'label' => 'Best Practices & 247Marketing'],
                        ['id' => 'faq', 'label' => 'Frequently Asked Questions'],
                    ],
                    'moreGuides' => [
                        ['route' => 'guides.template-rejection', 'category' => 'TEMPLATES', 'title' => 'Why WhatsApp Message Templates Get Rejected'],
                        ['route' => 'guides.pricing', 'category' => 'PRICING', 'title' => 'Understanding WhatsApp Business API Pricing in India'],
                        ['route' => 'guides.setup', 'category' => 'GETTING STARTED', 'title' => 'How to Set Up Your WhatsApp Business API'],
                    ],
                    'demoCta' => 'See how 247Marketing helps you manage customer contacts, opt-ins, and campaigns from one platform.',
                ])
            </div>
        </div>
    </div>
@endsection
