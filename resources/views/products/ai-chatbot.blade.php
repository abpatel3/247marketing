@extends('layouts.app')

@section('title', 'AI Chatbot - Give Customers Instant AI-Powered Answers | 247Marketing')

@section('content')
    {{-- Section 1: Hero Banner --}}
    <section class="help-hero-bg -mt-20 pt-36 pb-14 sm:pt-40 sm:pb-16">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                {{-- Left Hero Copy --}}
                <div class="lg:col-span-6" data-aos="fade-right">
                    <span class="inline-block rounded-full border border-[#ccefd9] bg-[#e9f8ef] px-3 py-1 text-[11px] font-bold uppercase tracking-[0.06em] text-brand-dark-green">
                        AI Chatbot
                    </span>
                    <h1 class="mt-3 text-3xl sm:text-4xl lg:text-[44px] font-bold leading-[1.15] tracking-tight text-brand-navy">
                        Give Customers Instant<br>
                        <span class="text-brand-dark-green">AI-Powered Answers.</span>
                    </h1>
                    <p class="mt-4 max-w-xl text-sm sm:text-[15px] leading-relaxed text-brand-navy-muted">
                        Automate customer support, product enquiries, and lead qualification 24/7 on WhatsApp. Train your AI Chatbot on your business knowledge so every visitor gets fast, accurate, human-like replies.
                    </p>

                    <ul class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach ([
                            '24/7 Instant Responses',
                            'Trained on Business FAQs',
                            'Smart Lead Qualification',
                            'Seamless Agent Handover',
                        ] as $item)
                            <li class="flex items-center gap-2.5 text-[13px] sm:text-sm font-medium text-brand-navy">
                                <span class="inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#00b65a] text-white">
                                    <svg class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M16.704 5.29a1 1 0 010 1.42l-7.2 7.2a1 1 0 01-1.415 0l-3.6-3.6a1 1 0 111.414-1.42l2.893 2.894 6.493-6.494a1 1 0 011.415 0z" clip-rule="evenodd" />
                                    </svg>
                                </span>
                                <span>{{ $item }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <div class="mt-7 flex flex-wrap items-center gap-3.5">
                        <a href="{{ \App\Models\SiteSetting::current()->start_trial_url }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-dark-green px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-[#056d39] transition-colors">
                            Start Free Trial &rarr;
                        </a>
                        <a href="{{ \App\Models\SiteSetting::current()->book_demo_url }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-brand-border bg-white px-5 py-3 text-sm font-semibold text-brand-navy hover:border-brand-dark-green hover:text-brand-dark-green transition-colors">
                            <svg class="h-3.5 w-3.5 text-brand-dark-green" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path d="M6.3 2.84A1.5 1.5 0 004 4.11v11.78a1.5 1.5 0 002.3 1.27l9.344-5.891a1.5 1.5 0 000-2.538L6.3 2.84z" />
                            </svg>
                            Book free demo
                        </a>
                    </div>
                </div>

                {{-- Right Hero Image --}}
                <div class="lg:col-span-6" data-aos="fade-left" data-aos-delay="100">
                    <div class="rounded-[20px] border border-brand-border bg-white p-2.5 shadow-[0_18px_45px_rgba(0,59,82,0.08)]">
                        <img
                            src="{{ asset('assets/products/ai-chatbot/hero-ai-chatbot.jpg') }}"
                            alt="Team configuring AI Chatbot workflows on 247Marketing"
                            class="w-full h-65 sm:h-80 lg:h-85 rounded-[14px] object-cover"
                        >
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Section 2: More Than Just Keyword Replies --}}
    <section class="bg-white py-14 sm:py-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-6" data-aos="fade-right">
                    <img
                        src="{{ asset('assets/products/ai-chatbot/ai-chatbot-collage.png') }}"
                        alt="AI Chatbot handling natural customer conversations on WhatsApp"
                        class="w-full h-auto"
                    >
                </div>

                <div class="lg:col-span-6 space-y-4" data-aos="fade-left" data-aos-delay="80">
                    <h2 class="text-2xl sm:text-3xl font-bold leading-tight tracking-tight text-brand-navy">
                        More Than Just Keyword Replies
                    </h2>
                    <p class="text-base font-semibold text-brand-navy">
                        Understand customer intent, not just exact button clicks.
                    </p>
                    <p class="text-sm sm:text-[15px] leading-relaxed text-brand-navy-muted">
                        Instead of forcing users through rigid menus, your AI Chatbot answers natural questions, recommends relevant options, and passes qualified conversations to your team when needed.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Section 3: Launch Your AI Chatbot in Three Simple Steps --}}
    <section class="bg-[#e9f8ef]/65 py-14 sm:py-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-xl text-center mb-10" data-aos="fade-up">
                <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-brand-navy">
                    Launch Your AI Chatbot in Three Simple Steps
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                @foreach ([
                    [
                        'step' => 'Step 01',
                        'title' => 'Add Your Business Knowledge',
                        'desc' => 'Upload FAQs, product details, or website pages to train your chatbot.',
                    ],
                    [
                        'step' => 'Step 02',
                        'title' => 'Set Tone & Handover Rules',
                        'desc' => 'Customize how your bot responds and when it should transfer chats to a human agent.',
                    ],
                    [
                        'step' => 'Step 03',
                        'title' => 'Activate on WhatsApp',
                        'desc' => 'Go live 24/7 and monitor customer questions and resolution quality.',
                    ],
                ] as $index => $item)
                    <div
                        class="rounded-2xl border border-brand-border bg-white p-6 transition-all duration-200 hover:-translate-y-0.5 hover:border-brand-green hover:bg-brand-mint/60 hover:shadow-[0_12px_30px_rgba(0,59,82,0.06)]"
                        data-aos="fade-up"
                        data-aos-delay="{{ $index * 80 }}"
                    >
                        <span class="inline-block rounded bg-[#e9f8ef] px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-[0.06em] text-brand-dark-green">
                            {{ $item['step'] }}
                        </span>
                        <h3 class="mt-3 text-base font-bold text-brand-navy">
                            {{ $item['title'] }}
                        </h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-brand-navy-muted">
                            {{ $item['desc'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Section 4: Everything You Need for Smarter Conversations --}}
    <section class="bg-white py-14 sm:py-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-xl text-center mb-10" data-aos="fade-up">
                <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-brand-navy">
                    Everything You Need for Smarter Conversations
                </h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach ([
                    [
                        'num' => '01',
                        'title' => 'Intent-Based AI Replies',
                        'desc' => 'Understand natural customer questions and reply accurately in seconds.',
                        'icon' => 'eos-icons_ai.svg',
                    ],
                    [
                        'num' => '02',
                        'title' => 'Knowledge Base Training',
                        'desc' => 'Ground responses in your own FAQs, policies, and service details.',
                        'icon' => 'bi_chat-right-dots.svg',
                    ],
                    [
                        'num' => '03',
                        'title' => '24/7 Automated Support',
                        'desc' => 'Answer common customer queries day and night without wait times.',
                        'icon' => 'uix_test-automation.svg',
                    ],
                    [
                        'num' => '04',
                        'title' => 'Lead Capture & Qualification',
                        'desc' => 'Collect names, requirements, and contact details before routing to sales.',
                        'icon' => 'akar-icons_people-group-1.svg',
                    ],
                    [
                        'num' => '05',
                        'title' => 'Human Agent Handover',
                        'desc' => 'Escalate complex or high-priority chats to your Multi-Agent Inbox seamlessly.',
                        'icon' => 'akar-icons_people-group.svg',
                    ],
                    [
                        'num' => '06',
                        'title' => 'Conversation Insights',
                        'desc' => 'Track top customer questions, resolution rates, and bot performance.',
                        'icon' => 'carbon_analytics.svg',
                    ],
                ] as $index => $card)
                    <div
                        class="group relative rounded-2xl border border-brand-border bg-white p-6 transition-all duration-200 hover:-translate-y-0.5 hover:border-[#b7e4c7] hover:bg-[#e9f8ef]/70 hover:shadow-[0_12px_30px_rgba(0,59,82,0.06)]"
                        data-aos="fade-up"
                        data-aos-delay="{{ ($index % 3) * 80 }}"
                    >
                        <span class="absolute top-5 right-5 text-lg font-extrabold text-brand-navy/10 select-none">
                            {{ $card['num'] }}
                        </span>
                        <div class="mb-4 inline-flex h-10 w-10 items-center justify-center rounded-xl bg-[#e9f8ef] p-2 transition-colors duration-200 group-hover:bg-brand-dark-green">
                            <img
                                src="{{ asset('assets/products/' . $card['icon']) }}"
                                alt="{{ $card['title'] }}"
                                class="h-5 w-5 object-contain transition-all duration-200 group-hover:brightness-0 group-hover:invert"
                            >
                        </div>
                        <h3 class="text-base font-bold text-brand-navy">
                            {{ $card['title'] }}
                        </h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-brand-navy-muted">
                            {{ $card['desc'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Section 5: Automate Every Common Customer Conversation --}}
    <section class="bg-[#f8fafb] py-14 sm:py-20 border-y border-brand-border">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-xl text-center mb-10" data-aos="fade-up">
                <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-brand-navy">
                    Automate Every Common Customer Conversation
                </h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                {{-- Left Interactive List --}}
                <div class="lg:col-span-6 space-y-3" data-aos="fade-right">
                    @foreach ([
                        [
                            'title' => 'Product & Pricing Enquiries',
                            'desc' => 'Answer questions about features, plans, availability, and specifications instantly.',
                            'caption' => 'Product & Pricing Enquiries — Answer questions about features, plans, availability, and specifications instantly.',
                            'active' => true,
                        ],
                        [
                            'title' => '24/7 Customer Support',
                            'desc' => 'Resolve routine order, policy, and troubleshooting queries automatically.',
                            'caption' => '24/7 Customer Support — Resolve routine order, policy, and troubleshooting queries automatically.',
                            'active' => false,
                        ],
                        [
                            'title' => 'Lead Qualification',
                            'desc' => 'Ask qualifying questions and capture buyer intent before sales follow-ups.',
                            'caption' => 'Lead Qualification — Ask qualifying questions and capture buyer intent before sales follow-ups.',
                            'active' => false,
                        ],
                        [
                            'title' => 'Booking & Demo Scheduling',
                            'desc' => 'Guide interested prospects toward booking consultations or product demos.',
                            'caption' => 'Booking & Demo Scheduling — Guide interested prospects toward booking consultations or product demos.',
                            'active' => false,
                        ],
                        [
                            'title' => 'Smart Team Escalation',
                            'desc' => 'Transfer conversations to the right team member with full chat context.',
                            'caption' => 'Smart Team Escalation — Transfer conversations to the right team member with full chat context.',
                            'active' => false,
                        ],
                    ] as $index => $usecase)
                        <button
                            type="button"
                            data-bot-caption="{{ $usecase['caption'] }}"
                            aria-pressed="{{ $usecase['active'] ? 'true' : 'false' }}"
                            class="bot-usecase-tab flex w-full items-start gap-3.5 rounded-2xl border {{ $usecase['active'] ? 'border-[#b7e4c7] bg-[#e9f8ef]' : 'border-brand-border bg-white hover:border-[#b7e4c7]' }} p-4 text-left transition-all cursor-pointer"
                        >
                            <span class="mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-md {{ $usecase['active'] ? 'bg-brand-dark-green text-white' : 'bg-[#e9f8ef] text-brand-dark-green' }} text-xs font-bold">
                                {{ sprintf('%02d', $index + 1) }}
                            </span>
                            <div>
                                <p class="text-sm font-bold text-brand-navy">{{ $usecase['title'] }}</p>
                                <p class="mt-0.5 text-xs leading-relaxed text-brand-navy-muted">{{ $usecase['desc'] }}</p>
                            </div>
                        </button>
                    @endforeach
                </div>

                {{-- Right Preview Card --}}
                <div class="lg:col-span-6" data-aos="fade-left" data-aos-delay="80">
                    <div class="rounded-[20px] border border-brand-border bg-white p-4 shadow-[0_14px_36px_rgba(0,59,82,0.06)]">
                        <img
                            src="{{ asset('assets/products/ai-chatbot/ai-chatbot-team.jpg') }}"
                            alt="AI Chatbot customer conversations on 247Marketing"
                            class="w-full h-65 sm:h-77.5 rounded-[14px] object-cover"
                        >
                        <div id="bot-usecase-caption" class="mt-3 rounded-xl border border-brand-mint-badge bg-brand-mint px-4 py-3 text-xs font-medium text-brand-navy">
                            Product &amp; Pricing Enquiries &mdash; Answer questions about features, plans, availability, and specifications instantly.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Section 6: Frequently Asked Questions --}}
    <section class="bg-white py-14 sm:py-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <div class="lg:col-span-4" data-aos="fade-right">
                    <h2 class="text-2xl sm:text-3xl font-bold leading-tight tracking-tight text-brand-navy">
                        Frequently Asked Questions
                    </h2>
                    <p class="mt-2.5 text-sm leading-relaxed text-brand-navy-muted">
                        Everything you need to know about automating WhatsApp conversations with the AI Chatbot.
                    </p>
                </div>

                <div class="lg:col-span-8 space-y-3" data-aos="fade-left" data-aos-delay="60">
                    @foreach ([
                        [
                            'q' => 'How does the AI Chatbot learn about my business?',
                            'a' => 'You can train the AI Chatbot using your FAQs, product details, and business information so its answers stay accurate and aligned with your brand.',
                        ],
                        [
                            'q' => 'Can the AI Chatbot hand over chats to a human agent?',
                            'a' => 'Yes. Whenever a customer asks a complex question or requests human support, the chatbot transfers the conversation to your Multi-Agent Inbox with full context.',
                        ],
                        [
                            'q' => 'Does it work 24/7 on my Official WhatsApp API number?',
                            'a' => 'Yes. Your AI Chatbot responds around the clock on WhatsApp so customers receive instant answers even outside business hours.',
                        ],
                        [
                            'q' => 'Can the chatbot qualify leads before passing them to sales?',
                            'a' => 'Yes. It can collect names, budgets, product interests, and contact details before routing qualified leads to your sales team.',
                        ],
                        [
                            'q' => 'Can I combine the AI Chatbot with Flow Maker workflows?',
                            'a' => 'Yes. You can pair AI-powered replies with structured Flow Maker journeys and buttons for guided bookings, forms, and follow-ups.',
                        ],
                    ] as $index => $faq)
                        <div class="rounded-xl border border-brand-border bg-white overflow-hidden">
                            <button
                                type="button"
                                class="bot-faq-trigger flex w-full items-center justify-between gap-4 px-5 py-4 text-left text-[15px] font-semibold text-brand-navy hover:bg-[#f8fafb] transition-colors cursor-pointer"
                                aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                            >
                                <span>{{ $faq['q'] }}</span>
                                <span class="bot-faq-badge inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full {{ $index === 0 ? 'bg-brand-dark-green text-white' : 'bg-[#e9f8ef] text-brand-dark-green' }} text-sm font-bold">
                                    {{ $index === 0 ? '−' : '+' }}
                                </span>
                            </button>
                            <div class="bot-faq-panel px-5 pb-4 text-sm leading-relaxed text-brand-navy-muted {{ $index === 0 ? '' : 'hidden' }}">
                                {{ $faq['a'] }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const botTabs = document.querySelectorAll('.bot-usecase-tab');
            const botCaption = document.getElementById('bot-usecase-caption');

            botTabs.forEach(function (tab) {
                tab.addEventListener('click', function () {
                    botTabs.forEach(function (other) {
                        other.classList.remove('border-[#b7e4c7]', 'bg-[#e9f8ef]');
                        other.classList.add('border-brand-border', 'bg-white');
                        other.setAttribute('aria-pressed', 'false');
                        const badge = other.querySelector('span');
                        if (badge) {
                            badge.classList.remove('bg-brand-dark-green', 'text-white');
                            badge.classList.add('bg-[#e9f8ef]', 'text-brand-dark-green');
                        }
                    });

                    tab.classList.remove('border-brand-border', 'bg-white');
                    tab.classList.add('border-[#b7e4c7]', 'bg-[#e9f8ef]');
                    tab.setAttribute('aria-pressed', 'true');
                    const activeBadge = tab.querySelector('span');
                    if (activeBadge) {
                        activeBadge.classList.remove('bg-[#e9f8ef]', 'text-brand-dark-green');
                        activeBadge.classList.add('bg-brand-dark-green', 'text-white');
                    }

                    if (botCaption) {
                        botCaption.textContent = tab.getAttribute('data-bot-caption') || '';
                    }
                });
            });

            document.querySelectorAll('.bot-faq-trigger').forEach(function (button) {
                button.addEventListener('click', function () {
                    const expanded = button.getAttribute('aria-expanded') === 'true';
                    const panel = button.nextElementSibling;
                    const badge = button.querySelector('.bot-faq-badge');

                    button.setAttribute('aria-expanded', expanded ? 'false' : 'true');
                    if (panel) {
                        panel.classList.toggle('hidden', expanded);
                    }
                    if (badge) {
                        badge.textContent = expanded ? '+' : '−';
                        badge.classList.toggle('bg-brand-dark-green', !expanded);
                        badge.classList.toggle('text-white', !expanded);
                        badge.classList.toggle('bg-[#e9f8ef]', expanded);
                        badge.classList.toggle('text-brand-dark-green', expanded);
                    }
                });
            });
        });
    </script>
@endsection
