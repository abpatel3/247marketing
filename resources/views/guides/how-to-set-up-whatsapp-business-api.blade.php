@extends('layouts.app')

@section('title', 'How to Set Up Your WhatsApp Business API — 247Marketing Guides')

@section('content')
    <div class="bg-white py-10 sm:py-14 lg:py-16">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Page Header --}}
            <div class="mb-8 max-w-3xl" data-aos="fade-up">
                <h1 class="text-2xl sm:text-3xl lg:text-[38px] font-bold leading-[1.2] tracking-tight text-brand-navy">
                    How to Set Up Your WhatsApp Business API
                </h1>
            </div>

            {{-- 2-Column Layout --}}
            <div class="flex flex-col lg:flex-row items-start gap-8">
                {{-- Left Main Document Column --}}
                <article class="w-full flex-1 min-w-0 rounded-[18px] border border-brand-border bg-white p-6 sm:p-8 lg:p-10 space-y-9">
                    {{-- Intro Paragraph --}}
                    <p class="text-[15px] leading-relaxed text-brand-navy-muted">
                        The WhatsApp Business API allows businesses to manage customer communication through connected platforms like 247Marketing. Before sending messages or launching campaigns, you need to connect your WhatsApp Business account.
                    </p>

                    {{-- Section 1: What Do You Need Before Starting? --}}
                    <section id="what-do-you-need" class="scroll-mt-24 space-y-4">
                        <div class="space-y-1.5">
                            <h2 class="text-xl sm:text-[22px] font-bold text-brand-navy">
                                What Do You Need Before Starting?
                            </h2>
                            <p class="text-sm text-brand-navy-muted">
                                Keep these details ready:
                            </p>
                        </div>

                        <ul class="space-y-3 rounded-xl border border-[#b7e4c7] bg-[#e9f8ef] p-5">
                            @foreach ([
                                'A Meta Business account.',
                                'A phone number that can receive an OTP.',
                                'Your business name and relevant business details.',
                                'Access to the Meta account with administrator permissions.',
                                'A website or other business information, where required for verification.',
                            ] as $point)
                                <li class="flex items-start gap-3 text-[13px] sm:text-sm leading-relaxed text-brand-navy">
                                    <span class="mt-0.5 inline-flex h-4 w-4 shrink-0 items-center justify-center text-brand-dark-green">
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M16.704 5.29a1 1 0 010 1.42l-7.2 7.2a1 1 0 01-1.415 0l-3.6-3.6a1 1 0 111.414-1.42l2.893 2.894 6.493-6.494a1 1 0 011.415 0z" clip-rule="evenodd" />
                                        </svg>
                                    </span>
                                    <span>{{ $point }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </section>

                    {{-- Section 2: Steps to Connect WhatsApp Business API --}}
                    <section id="steps-to-connect" class="scroll-mt-24 space-y-4">
                        <h2 class="text-xl sm:text-[22px] font-bold text-brand-navy">
                            Steps to Connect WhatsApp Business API
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="rounded-xl border border-[#b7e4c7] bg-[#e9f8ef] p-5 transition-all duration-200 hover:border-[#00b65a]">
                                <span class="mb-2.5 inline-block rounded bg-white px-2 py-0.5 text-[10px] font-bold tracking-wide text-brand-dark-green">
                                    STEP 1
                                </span>
                                <h3 class="mb-1.5 text-[15px] font-bold text-brand-navy">
                                    Start the Connection
                                </h3>
                                <p class="text-[13px] leading-relaxed text-brand-navy-muted">
                                    Open your WhatsApp integration setup in the supported 247Marketing onboarding flow.
                                </p>
                            </div>

                            @foreach ([
                                [
                                    'step' => 'STEP 2',
                                    'title' => 'Sign in to Meta',
                                    'description' => 'Log in using your Meta account and select your business portfolio.',
                                ],
                                [
                                    'step' => 'STEP 3',
                                    'title' => 'Select or Create a WhatsApp Business Account',
                                    'description' => 'Choose an existing WhatsApp Business Account or create one during the setup process.',
                                ],
                                [
                                    'step' => 'STEP 4',
                                    'title' => 'Add Your Phone Number',
                                    'description' => 'Enter your business number and complete verification using the available OTP method.',
                                ],
                                [
                                    'step' => 'STEP 5',
                                    'title' => 'Set Your Business Display Name',
                                    'description' => 'Choose the business name that customers will see when communicating with your business. Meta reviews display names according to its guidelines.',
                                ],
                                [
                                    'step' => 'STEP 6',
                                    'title' => 'Complete the Connection',
                                    'description' => 'Finish the onboarding process and check whether your WhatsApp number is successfully connected.',
                                ],
                            ] as $item)
                                <div class="rounded-xl border border-brand-border bg-[#f8fafb] p-5 transition-all duration-200 hover:border-[#b7e4c7] hover:bg-[#e9f8ef]">
                                    <span class="mb-2.5 inline-block rounded bg-[#e9f8ef] px-2 py-0.5 text-[10px] font-bold tracking-wide text-brand-dark-green">
                                        {{ $item['step'] }}
                                    </span>
                                    <h3 class="mb-1.5 text-[15px] font-bold text-brand-navy">
                                        {{ $item['title'] }}
                                    </h3>
                                    <p class="text-[13px] leading-relaxed text-brand-navy-muted">
                                        {{ $item['description'] }}
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    </section>

                    {{-- Section 3: Important Things to Remember --}}
                    <section id="important-things" class="scroll-mt-24 space-y-4">
                        <h2 class="text-xl sm:text-[22px] font-bold text-brand-navy">
                            Important Things to Remember
                        </h2>
                        <ul class="space-y-3 rounded-xl border border-brand-border bg-[#f8fafb] p-5">
                            @foreach ([
                                'Use a phone number that you control.',
                                'Make sure your Meta account has the required permissions.',
                                'Keep your business information accurate.',
                                'Complete any verification steps requested by Meta.',
                                'Follow WhatsApp messaging and opt-in policies.',
                            ] as $point)
                                <li class="flex items-start gap-3 text-[13px] sm:text-sm leading-relaxed text-brand-navy-muted">
                                    <span class="mt-0.5 inline-flex h-4 w-4 shrink-0 items-center justify-center rounded-full bg-[#00b65a] text-white">
                                        <svg class="h-2.5 w-2.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M16.704 5.29a1 1 0 010 1.42l-7.2 7.2a1 1 0 01-1.415 0l-3.6-3.6a1 1 0 111.414-1.42l2.893 2.894 6.493-6.494a1 1 0 011.415 0z" clip-rule="evenodd" />
                                        </svg>
                                    </span>
                                    <span>{{ $point }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </section>

                    {{-- FAQ --}}
                    @include('guides._faq', [
                        'faqs' => [
                            [
                                'question' => 'Can I use my existing WhatsApp number?',
                                'answer' => "Depending on the number's current setup and Meta's supported onboarding options, you may be able to migrate it or use coexistence.",
                            ],
                            [
                                'question' => 'How long does the setup take?',
                                'answer' => "Connecting your number through Meta's embedded signup typically takes 10 to 15 minutes once your Meta Business account and phone number are ready.",
                            ],
                            [
                                'question' => 'Do I need a verified business account?',
                                'answer' => 'You can start testing and messaging immediately with initial limits, while completing Meta Business Verification unlocks higher daily messaging tiers and Official Business Account eligibility.',
                            ],
                        ],
                    ])
                </article>

                {{-- Right Sticky Sidebar --}}
                @include('guides._sidebar', [
                    'toc' => [
                        ['id' => 'what-do-you-need', 'label' => 'What Do You Need Before Starting?'],
                        ['id' => 'steps-to-connect', 'label' => 'Steps to Connect WhatsApp Business API'],
                        ['id' => 'important-things', 'label' => 'Important Things to Remember'],
                        ['id' => 'faq', 'label' => 'Frequently Asked Questions'],
                    ],
                    'moreGuides' => [
                        ['route' => 'guides.pricing', 'category' => 'PRICING', 'title' => 'Understanding WhatsApp Business API Pricing in India'],
                        ['route' => 'guides.app-vs-api', 'category' => 'GETTING STARTED', 'title' => 'WhatsApp Business App vs API: Which One Is Right for You?'],
                        ['route' => 'guides.cloud-vs-onpremise', 'category' => 'GETTING STARTED', 'title' => 'WhatsApp Cloud API vs On-Premise API'],
                    ],
                    'demoCta' => 'Get a guided walkthrough of WhatsApp Business API onboarding and setup in 247Marketing.',
                ])
            </div>
        </div>
    </div>
@endsection
