@extends('layouts.app')

@section('title', 'Understanding WhatsApp Business API Pricing in India — 247Marketing Guides')

@section('content')
    <div class="bg-white py-10 sm:py-14 lg:py-16">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Page Header --}}
            <div class="mb-8 max-w-3xl" data-aos="fade-up">
                <h1 class="text-2xl sm:text-3xl lg:text-[38px] font-bold leading-[1.2] tracking-tight text-brand-navy">
                    Understanding WhatsApp Business API Pricing in India
                </h1>
            </div>

            {{-- 2-Column Layout --}}
            <div class="flex flex-col lg:flex-row items-start gap-8">
                {{-- Left Main Document Column --}}
                <article class="w-full flex-1 min-w-0 rounded-[18px] border border-brand-border bg-white p-6 sm:p-8 lg:p-10 space-y-9">
                    {{-- Intro Paragraph --}}
                    <p class="text-[15px] leading-relaxed text-brand-navy-muted">
                        WhatsApp Business API helps businesses communicate with customers at scale, but understanding its pricing is important before starting. Your total cost generally depends on Meta's messaging charges and the platform you use to manage your communication.
                    </p>

                    {{-- Section 1: What Makes Up the Cost? --}}
                    <section id="what-makes-up-the-cost" class="scroll-mt-24 space-y-4">
                        <div class="space-y-1.5">
                            <h2 class="text-xl sm:text-[22px] font-bold text-brand-navy">
                                What Makes Up the Cost?
                            </h2>
                            <p class="text-sm text-brand-navy-muted">
                                There are two main cost components:
                            </p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="rounded-xl border border-[#b7e4c7] bg-[#e9f8ef] p-5 transition-all duration-200 hover:border-[#00b65a]">
                                <div class="mb-3 inline-flex h-7 w-7 items-center justify-center rounded-md bg-[#00b65a] text-xs font-bold text-white">
                                    1
                                </div>
                                <h3 class="mb-1.5 text-[15px] font-bold text-brand-navy">
                                    Meta Messaging Charges
                                </h3>
                                <p class="text-[13px] leading-relaxed text-brand-navy-muted">
                                    Meta charges businesses for eligible WhatsApp messages based on factors such as the message category and recipient's country.
                                </p>
                            </div>
                            <div class="rounded-xl border border-brand-border bg-[#f8fafb] p-5 transition-all duration-200 hover:border-[#b7e4c7] hover:bg-[#e9f8ef]">
                                <div class="mb-3 inline-flex h-7 w-7 items-center justify-center rounded-md bg-[#00b65a] text-xs font-bold text-white">
                                    2
                                </div>
                                <h3 class="mb-1.5 text-[15px] font-bold text-brand-navy">
                                    Platform Subscription
                                </h3>
                                <p class="text-[13px] leading-relaxed text-brand-navy-muted">
                                    A platform like 247Marketing provides tools to manage WhatsApp campaigns, automation, customer conversations and analytics. Platform subscription charges are separate from Meta's messaging fees.
                                </p>
                            </div>
                        </div>
                    </section>

                    {{-- Section 2: Understanding Message Categories --}}
                    <section id="understanding-message-categories" class="scroll-mt-24 space-y-4">
                        <div class="space-y-1.5">
                            <h2 class="text-xl sm:text-[22px] font-bold text-brand-navy">
                                Understanding Message Categories
                            </h2>
                            <p class="text-sm text-brand-navy-muted">
                                WhatsApp Business API templates are divided into three main categories:
                            </p>
                        </div>

                        <div class="overflow-x-auto rounded-xl border border-brand-border">
                            <table class="w-full min-w-135 border-collapse text-left text-[13px]">
                                <thead>
                                    <tr class="border-b border-brand-mint-badge bg-[#e9f8ef]">
                                        <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-[0.06em] text-brand-dark-green">Category</th>
                                        <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-[0.06em] text-brand-dark-green">Purpose</th>
                                        <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-[0.06em] text-brand-dark-green">Example</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-brand-border bg-white">
                                    <tr class="hover:bg-[#f8fafb]/60">
                                        <td class="px-4 py-3.5 align-top font-bold text-brand-navy">Marketing</td>
                                        <td class="px-4 py-3.5 align-top text-brand-navy-muted">Promotional communication</td>
                                        <td class="px-4 py-3.5 align-top text-brand-navy-muted">Offers, product launches and discounts.</td>
                                    </tr>
                                    <tr class="hover:bg-[#f8fafb]/60">
                                        <td class="px-4 py-3.5 align-top font-bold text-brand-navy">Utility</td>
                                        <td class="px-4 py-3.5 align-top text-brand-navy-muted">Transaction-related updates</td>
                                        <td class="px-4 py-3.5 align-top text-brand-navy-muted">Order confirmations and delivery updates.</td>
                                    </tr>
                                    <tr class="hover:bg-[#f8fafb]/60">
                                        <td class="px-4 py-3.5 align-top font-bold text-brand-navy">Authentication</td>
                                        <td class="px-4 py-3.5 align-top text-brand-navy-muted">Identity verification</td>
                                        <td class="px-4 py-3.5 align-top text-brand-navy-muted">OTPs and login codes.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <p class="text-[13px] text-brand-navy-muted">
                            Each category follows its applicable Meta pricing rules.
                        </p>
                    </section>

                    {{-- Section 3: Understanding the 24-Hour Customer Service Window --}}
                    <section id="customer-service-window" class="scroll-mt-24 space-y-4">
                        <h2 class="text-xl sm:text-[22px] font-bold text-brand-navy">
                            Understanding the 24-Hour Customer Service Window
                        </h2>
                        <div class="rounded-xl border border-brand-mint-badge border-l-4 border-l-brand-dark-green bg-brand-mint p-5 space-y-2">
                            <p class="text-[13px] font-bold text-brand-navy">
                                When a customer sends your business a message, a 24-hour customer service window opens.
                            </p>
                            <p class="text-[13px] leading-relaxed text-brand-navy-muted">
                                During this period, businesses can respond using free-form messages without requiring an approved template. Applicable Meta charges and exemptions should always be checked against the current pricing policy.
                            </p>
                        </div>
                    </section>

                    {{-- Section 4: What Should You Check Before Choosing a Platform? --}}
                    <section id="what-to-check" class="scroll-mt-24 space-y-4">
                        <h2 class="text-xl sm:text-[22px] font-bold text-brand-navy">
                            What Should You Check Before Choosing a Platform?
                        </h2>
                        <ul class="space-y-3 rounded-xl border border-brand-border bg-[#f8fafb] p-5">
                            @foreach ([
                                'Meta messaging charges and applicable taxes.',
                                'Platform subscription and additional fees.',
                                'Whether any markup is added to Meta charges.',
                                'Team member or agent pricing.',
                                'Available campaign and automation features.',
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
                                'question' => 'Is WhatsApp Business API free?',
                                'answer' => "Access to Meta's Cloud API does not have a separate hosting fee, but applicable message charges and platform subscription costs may apply.",
                            ],
                            [
                                'question' => "Does 247Marketing's subscription include Meta messaging charges?",
                                'answer' => "No. 247Marketing's subscription covers the platform, team inbox, campaigns, and automation tools. Meta messaging charges are billed separately at standard Meta rates with 0% platform markup.",
                            ],
                            [
                                'question' => 'Are all WhatsApp messages charged equally?',
                                'answer' => "No. Meta pricing varies by message category (Marketing, Utility, Authentication) and recipient country, while replies inside an active 24-hour customer service window follow Meta's service messaging rules.",
                            ],
                        ],
                    ])
                </article>

                {{-- Right Sticky Sidebar --}}
                @include('guides._sidebar', [
                    'toc' => [
                        ['id' => 'what-makes-up-the-cost', 'label' => 'What Makes Up the Cost?'],
                        ['id' => 'understanding-message-categories', 'label' => 'Understanding Message Categories'],
                        ['id' => 'customer-service-window', 'label' => '24-Hour Customer Service Window'],
                        ['id' => 'what-to-check', 'label' => 'What to Check Before Choosing a Platform'],
                        ['id' => 'faq', 'label' => 'Frequently Asked Questions'],
                    ],
                    'moreGuides' => [
                        ['route' => 'guides.setup', 'category' => 'GETTING STARTED', 'title' => 'How to Set Up Your WhatsApp Business API'],
                        ['route' => 'guides.app-vs-api', 'category' => 'GETTING STARTED', 'title' => 'WhatsApp Business App vs API: Which One Is Right for You?'],
                        ['route' => 'guides.template-rejection', 'category' => 'TEMPLATES', 'title' => 'Why WhatsApp Message Templates Get Rejected'],
                    ],
                    'demoCta' => 'See how 247Marketing helps you manage WhatsApp campaigns, automation, and pricing with clarity.',
                ])
            </div>
        </div>
    </div>
@endsection
