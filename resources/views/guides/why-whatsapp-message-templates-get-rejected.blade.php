@extends('layouts.app')

@section('title', 'Why WhatsApp Message Templates Get Rejected — 247Marketing Guides')

@section('content')
    <div class="bg-white py-10 sm:py-14 lg:py-16">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Page Header --}}
            <div class="mb-8 max-w-3xl" data-aos="fade-up">
                <h1 class="text-2xl sm:text-3xl lg:text-[38px] font-bold leading-[1.2] tracking-tight text-brand-navy">
                    Why WhatsApp Message Templates Get Rejected
                </h1>
            </div>

            {{-- 2-Column Layout --}}
            <div class="flex flex-col lg:flex-row items-start gap-8">
                {{-- Left Main Document Column --}}
                <article class="w-full flex-1 min-w-0 rounded-[18px] border border-brand-border bg-white p-6 sm:p-8 lg:p-10 space-y-9">
                    {{-- Intro Paragraph --}}
                    <p class="text-[15px] leading-relaxed text-brand-navy-muted">
                        WhatsApp message templates allow businesses to send approved messages to customers outside the customer service window. However, Meta reviews every submitted template to ensure it follows the applicable content and formatting guidelines. Understanding common rejection reasons can help you prepare better templates.
                    </p>

                    {{-- Section 1: Common Reasons for Template Rejection --}}
                    <section id="common-reasons" class="scroll-mt-24 space-y-4">
                        <h2 class="text-xl sm:text-[22px] font-bold text-brand-navy">
                            Common Reasons for Template Rejection
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            {{-- Card 1 --}}
                            <div class="rounded-xl border border-[#b7e4c7] bg-[#e9f8ef] p-5 transition-all duration-200 hover:border-[#00b65a]">
                                <div class="mb-3 inline-flex h-7 w-7 items-center justify-center rounded-md bg-[#00b65a] text-xs font-bold text-white">
                                    1
                                </div>
                                <h3 class="mb-1.5 text-[15px] font-bold text-brand-navy">
                                    Incorrect Template Category
                                </h3>
                                <p class="text-[13px] leading-relaxed text-brand-navy-muted">
                                    A promotional message submitted under the Utility category may be rejected or reclassified as Marketing.
                                </p>
                            </div>

                            {{-- Card 2 --}}
                            <div class="rounded-xl border border-brand-border bg-[#f8fafb] p-5 transition-all duration-200 hover:border-[#b7e4c7] hover:bg-[#e9f8ef]">
                                <div class="mb-3 inline-flex h-7 w-7 items-center justify-center rounded-md bg-[#00b65a] text-xs font-bold text-white">
                                    2
                                </div>
                                <h3 class="mb-1.5 text-[15px] font-bold text-brand-navy">
                                    Incorrect Variable Placement
                                </h3>
                                <p class="text-[13px] leading-relaxed text-brand-navy-muted">
                                    Variables such as <code class="rounded bg-[#e9f8ef] px-1.5 py-0.5 text-xs font-semibold text-brand-dark-green">&#123;&#123;1&#125;&#125;</code> should have meaningful text around them. Avoid placing multiple placeholders together without context.
                                </p>
                            </div>

                            @foreach ([
                                [
                                    'number' => '3',
                                    'title' => 'Missing Sample Values',
                                    'description' => 'Meta may require sample values for the variables used in your template. Always provide realistic examples during submission.',
                                ],
                                [
                                    'number' => '4',
                                    'title' => 'Promotional Content in Utility Messages',
                                    'description' => 'Avoid adding discounts, offers or promotional content to messages intended only for transactional updates.',
                                ],
                                [
                                    'number' => '5',
                                    'title' => 'Policy Violations',
                                    'description' => 'Content that does not follow WhatsApp Business and Commerce policies may be rejected.',
                                ],
                                [
                                    'number' => '6',
                                    'title' => 'Formatting Issues',
                                    'description' => 'Excessive emojis, unusual formatting, misleading links or unclear message content can affect approval.',
                                ],
                            ] as $item)
                                <div class="rounded-xl border border-brand-border bg-[#f8fafb] p-5 transition-all duration-200 hover:border-[#b7e4c7] hover:bg-[#e9f8ef]">
                                    <div class="mb-3 inline-flex h-7 w-7 items-center justify-center rounded-md bg-[#00b65a] text-xs font-bold text-white">
                                        {{ $item['number'] }}
                                    </div>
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

                    {{-- Section 2: How to Prepare and Fix Templates --}}
                    <section id="better-templates" class="scroll-mt-24 space-y-4">
                        <h2 class="text-xl sm:text-[22px] font-bold text-brand-navy">
                            How to Prepare and Fix Templates
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="rounded-xl border border-[#b7e4c7] bg-[#e9f8ef] p-5">
                                <h3 class="mb-3 text-[15px] font-bold text-brand-navy">
                                    How to Create Better Templates
                                </h3>
                                <ul class="space-y-2.5">
                                    @foreach ([
                                        'Select the correct template category.',
                                        'Keep the message clear and relevant.',
                                        'Use variables with meaningful context.',
                                        'Add realistic sample values.',
                                        'Avoid unnecessary formatting.',
                                        'Review the complete message before submission.',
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

                            <div class="rounded-xl border border-brand-border bg-[#f8fafb] p-5">
                                <h3 class="mb-3 text-[15px] font-bold text-brand-navy">
                                    What to Do If Your Template Gets Rejected?
                                </h3>
                                <ul class="space-y-2.5">
                                    @foreach ([
                                        'Check the rejection reason in your template status.',
                                        'Review the content and selected category.',
                                        'Correct the specific issue.',
                                        'Update the template and submit it again.',
                                        "Wait for Meta's review and approval.",
                                    ] as $point)
                                        <li class="flex items-start gap-2.5 text-[13px] leading-relaxed text-brand-navy-muted">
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

                    {{-- Section 3: How 247Marketing Helps --}}
                    <section id="how-247marketing-helps" class="scroll-mt-24 space-y-4">
                        <h2 class="text-xl sm:text-[22px] font-bold text-brand-navy">
                            How 247Marketing Helps
                        </h2>
                        <div class="rounded-xl border border-brand-mint-badge border-l-4 border-l-brand-dark-green bg-brand-mint p-5 space-y-2.5">
                            <p class="text-[13px] leading-relaxed text-brand-navy-muted">
                                247Marketing provides tools to create and manage WhatsApp message templates through its platform. Businesses can organize their templates and manage their campaign communication more efficiently.
                            </p>
                            <p class="text-[13px] leading-relaxed text-brand-navy">
                                <strong class="font-bold">Note:</strong> Template approval decisions are made by Meta, not by 247Marketing.
                            </p>
                        </div>
                    </section>

                    {{-- FAQ --}}
                    @include('guides._faq', [
                        'faqs' => [
                            [
                                'question' => 'How long does template approval take?',
                                'answer' => "Approval time depends on Meta's review process. It may take minutes or longer in some cases.",
                            ],
                            [
                                'question' => 'Can I edit a rejected template?',
                                'answer' => "Yes. You can update the rejected template's content, variables, or category and resubmit it for review.",
                            ],
                            [
                                'question' => 'Can I use promotional content in Utility templates?',
                                'answer' => 'No. Any message containing offers, discounts, or upsells must be submitted under the Marketing category or Meta will reject or recategorize it.',
                            ],
                        ],
                    ])
                </article>

                {{-- Right Sticky Sidebar --}}
                @include('guides._sidebar', [
                    'toc' => [
                        ['id' => 'common-reasons', 'label' => 'Common Reasons for Rejection'],
                        ['id' => 'better-templates', 'label' => 'Better Templates & Resubmission'],
                        ['id' => 'how-247marketing-helps', 'label' => 'How 247Marketing Helps'],
                        ['id' => 'faq', 'label' => 'Frequently Asked Questions'],
                    ],
                    'moreGuides' => [
                        ['route' => 'guides.dpdp', 'category' => 'COMPLIANCE', 'title' => "WhatsApp Messaging and India's DPDP Act"],
                        ['route' => 'guides.pricing', 'category' => 'PRICING', 'title' => 'Understanding WhatsApp Business API Pricing in India'],
                        ['route' => 'guides.setup', 'category' => 'GETTING STARTED', 'title' => 'How to Set Up Your WhatsApp Business API'],
                    ],
                    'demoCta' => 'See how to create, categorize, and manage your WhatsApp message templates inside 247Marketing.',
                ])
            </div>
        </div>
    </div>
@endsection
