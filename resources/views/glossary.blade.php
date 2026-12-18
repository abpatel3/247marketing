@extends('layouts.app')

@section('title', 'Glossary - 247Marketing')

@section('content')
    @php
        $categories = [
            [
                'title' => 'Getting Started',
                'icon' => 'getting-starte.svg',
                'terms' => [
                    [
                        'name' => 'WhatsApp Business API',
                        'desc' => 'A solution that helps businesses communicate with customers at scale through WhatsApp, using messaging, automation, and integrations.',
                    ],
                    [
                        'name' => 'WhatsApp Business App',
                        'desc' => 'An app designed for small businesses to manage customer chats, share business information, and communicate directly with customers.',
                    ],
                    [
                        'name' => 'API Integration',
                        'desc' => 'Connecting WhatsApp with other business software to share information and simplify communication.',
                    ],
                ],
            ],
            [
                'title' => 'Messaging',
                'icon' => 'Messaging.svg',
                'terms' => [
                    [
                        'name' => 'Broadcast Message',
                        'desc' => 'A message sent to multiple opted-in contacts at once to share updates, announcements, or offers.',
                    ],
                    [
                        'name' => 'Message Template',
                        'desc' => "A pre-approved message format businesses use to initiate conversations or send messages outside the customer service window, following Meta's rules.",
                    ],
                    [
                        'name' => 'Interactive Messages',
                        'desc' => 'Messages with buttons or selectable options that let customers respond easily.',
                    ],
                    [
                        'name' => 'Transactional Messages',
                        'desc' => "Important updates related to a customer's activity, such as order confirmations, payment updates, and appointment reminders.",
                    ],
                ],
            ],
            [
                'title' => 'Automation',
                'icon' => 'Automation.svg',
                'terms' => [
                    [
                        'name' => 'WhatsApp Automation',
                        'desc' => 'Using predefined rules and workflows to send messages, manage follow-ups, and handle customer interactions automatically.',
                    ],
                    [
                        'name' => 'AI Chatbot',
                        'desc' => 'An AI-powered tool that understands customer queries and provides relevant responses automatically.',
                    ],
                    [
                        'name' => 'Drip Campaign',
                        'desc' => 'A planned series of messages sent to contacts over time based on their interests or actions.',
                    ],
                    [
                        'name' => 'WhatsApp Flows',
                        'desc' => 'A WhatsApp feature that allows businesses to create structured experiences within chats, such as forms, bookings, and information collection.',
                    ],
                ],
            ],
            [
                'title' => 'Marketing',
                'icon' => 'Marketing.svg',
                'terms' => [
                    [
                        'name' => 'Click-to-WhatsApp Ads',
                        'desc' => 'Facebook or Instagram ads that take interested users directly into a WhatsApp conversation with a business.',
                    ],
                    [
                        'name' => 'Customer Engagement',
                        'desc' => 'The interactions a business has with customers through messages, replies, updates, and other communication.',
                    ],
                    [
                        'name' => 'Lead Capture',
                        'desc' => 'Collecting potential customer details, such as names, phone numbers, and enquiry information.',
                    ],
                    [
                        'name' => 'Opt-in',
                        'desc' => "A customer's permission to receive messages from a business on WhatsApp.",
                    ],
                ],
            ],
            [
                'title' => 'Analytics',
                'icon' => 'Analytics.svg',
                'terms' => [
                    [
                        'name' => 'Campaign Analytics',
                        'desc' => 'Reports that help businesses understand campaign performance through delivery, read, click, and engagement metrics.',
                    ],
                    [
                        'name' => 'Delivery Report',
                        'desc' => 'A report showing the delivery status of messages sent through a WhatsApp campaign.',
                    ],
                ],
            ],
            [
                'title' => 'Business & Compliance',
                'icon' => 'Business-Compliance.svg',
                'terms' => [
                    [
                        'name' => 'Multi-Agent Inbox',
                        'desc' => 'A shared inbox where multiple team members can manage and respond to customer conversations.',
                    ],
                    [
                        'name' => 'Quick Replies',
                        'desc' => 'Pre-saved responses that help teams answer common customer questions faster.',
                    ],
                    [
                        'name' => 'Customer Service Window',
                        'desc' => "The 24-hour period after a customer's message during which a business can send free-form replies, subject to WhatsApp's messaging rules.",
                    ],
                ],
            ],
        ];
    @endphp

    {{-- Hero Banner --}}
    <section class="help-hero-bg -mt-20 pt-36 pb-20 sm:pt-40 sm:pb-24">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 data-aos="fade-up" class="text-[32px] sm:text-[42px] lg:text-[46px] font-bold leading-[1.2] tracking-[-0.02em] text-[#051c22]">
                Explore WhatsApp <span class="text-brand-dark-green">Marketing Terms,<br class="hidden sm:inline"> Features, and Concepts in Simple Language</span>
            </h1>
            <p data-aos="fade-up" data-aos-delay="60" class="mt-4 mx-auto max-w-185 text-[14.5px] sm:text-[15.5px] leading-[1.65] text-brand-navy-muted">
                Explore commonly used WhatsApp Business terms and understand how they help businesses connect with customers, automate conversations, and manage communication.
            </p>
        </div>
    </section>

    {{-- Glossary Categories --}}
    <section class="py-12 sm:py-16 lg:py-20 bg-white">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="divide-y divide-[#e8eff2]">
                @foreach ($categories as $index => $category)
                    <div class="{{ $index === 0 ? 'pb-11' : 'py-11' }} {{ $loop->last ? 'pb-0' : '' }}" data-aos="fade-up">
                        {{-- Category Header --}}
                        <div class="flex items-center justify-between gap-4 mb-6">
                            <div class="flex items-center gap-3">
                                <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#eefaf3] border border-brand-mint-badge">
                                    <img src="{{ asset('assets/glossary/' . $category['icon']) }}" alt="{{ $category['title'] }}" class="h-4.5 w-4.5 object-contain">
                                </span>
                                <h2 class="text-[20px] sm:text-[22px] font-bold text-brand-navy">
                                    {{ $category['title'] }}
                                </h2>
                            </div>

                            <span class="inline-flex shrink-0 items-center rounded-full bg-[#eefaf3] border border-brand-mint-badge px-3 py-1 text-[11.5px] font-semibold text-brand-dark-green">
                                {{ count($category['terms']) }} Terms
                            </span>
                        </div>

                        {{-- Term Cards Grid --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach ($category['terms'] as $term)
                                <div class="rounded-[14px] border border-brand-border bg-white p-6 transition-all duration-200 hover:border-brand-green/60 hover:bg-[#f7fbf9] hover:shadow-[0_6px_20px_rgba(0,59,82,0.05)]">
                                    <h3 class="text-[15.5px] font-bold text-brand-navy mb-2">
                                        {{ $term['name'] }}
                                    </h3>
                                    <p class="text-[13.5px] leading-[1.65] text-brand-navy-muted">
                                        {{ $term['desc'] }}
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
