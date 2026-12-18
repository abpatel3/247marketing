@extends('layouts.app')

@section('title', 'Official WhatsApp API - Connect Your Business to WhatsApp Business API | 247Marketing')

@section('content')
    {{-- Section 1: Hero Banner --}}
    <section class="help-hero-bg -mt-20 pt-36 pb-14 sm:pt-40 sm:pb-16">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                {{-- Left Hero Copy --}}
                <div class="lg:col-span-6" data-aos="fade-right">
                    <span class="inline-block rounded-full border border-[#ccefd9] bg-[#e9f8ef] px-3 py-1 text-[11px] font-bold uppercase tracking-[0.06em] text-brand-dark-green">
                        Official WhatsApp API
                    </span>
                    <h1 class="mt-3 text-3xl sm:text-4xl lg:text-[44px] font-bold leading-[1.15] tracking-tight text-brand-navy">
                        Connect Your Business to<br>
                        <span class="text-brand-dark-green">Official WhatsApp API.</span>
                    </h1>
                    <p class="mt-4 max-w-xl text-sm sm:text-[15px] leading-relaxed text-brand-navy-muted">
                        Scale customer conversations with Meta&rsquo;s official WhatsApp Business API. Send verified notifications, automate replies, manage team chats and build high-converting customer journeys from one platform.
                    </p>

                    <ul class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach ([
                            'Verified Business Profile',
                            'High-Delivery Messaging',
                            'Multi-Agent & Automation Ready',
                            'Official Meta Cloud API',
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
                            src="{{ asset('assets/products/official-whatsapp-api/hero-official-api.jpg') }}"
                            alt="Team managing Official WhatsApp Business API workflows on 247Marketing"
                            class="w-full h-65 sm:h-80 lg:h-85 rounded-[14px] object-cover"
                        >
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Section 2: More Than Just a Messaging App --}}
    <section class="bg-white py-14 sm:py-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-6" data-aos="fade-right">
                    <img
                        src="{{ asset('assets/products/official-whatsapp-api/multi-user-collage.png') }}"
                        alt="Team collaborating on Official WhatsApp Business API customer communication"
                        class="w-full h-auto"
                    >
                </div>

                <div class="lg:col-span-6 space-y-4" data-aos="fade-left" data-aos-delay="80">
                    <h2 class="text-2xl sm:text-3xl font-bold leading-tight tracking-tight text-brand-navy">
                        More Than Just a Messaging App
                    </h2>
                    <p class="text-base font-semibold text-brand-navy">
                        Built for growing teams that outgrew the standard WhatsApp Business app.
                    </p>
                    <p class="text-sm sm:text-[15px] leading-relaxed text-brand-navy-muted">
                        Unlock multi-user access, automated workflows, approved message templates and reliable API delivery without device limits or manual bottlenecks.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Section 3: Get Started with Official WhatsApp API in Three Simple Steps --}}
    <section class="bg-[#e9f8ef]/65 py-14 sm:py-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-xl text-center mb-10" data-aos="fade-up">
                <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-brand-navy">
                    Get Started with Official WhatsApp API in Three Simple Steps
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                @foreach ([
                    [
                        'step' => 'Step 01',
                        'title' => 'Connect Your Business Number',
                        'desc' => 'Verify your Meta Business account and link your dedicated phone number.',
                    ],
                    [
                        'step' => 'Step 02',
                        'title' => 'Set Up Templates & Workflows',
                        'desc' => 'Create approved message templates, automation rules and routing flows.',
                    ],
                    [
                        'step' => 'Step 03',
                        'title' => 'Go Live and Scale',
                        'desc' => 'Start sending notifications, handling support and tracking performance in real time.',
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

    {{-- Section 4: Everything You Need from the Official WhatsApp API --}}
    <section class="bg-white py-14 sm:py-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-xl text-center mb-10" data-aos="fade-up">
                <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-brand-navy">
                    Everything You Need from the Official WhatsApp API
                </h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach ([
                    [
                        'num' => '01',
                        'title' => 'Official Meta Cloud API',
                        'desc' => 'Direct, reliable connection hosted on Meta\'s official infrastructure.',
                        'icon' => 'bi_chat-right-dots.svg',
                    ],
                    [
                        'num' => '02',
                        'title' => 'Verified Business Identity',
                        'desc' => 'Build customer trust with an official business profile and display name.',
                        'icon' => 'akar-icons_people-group-1.svg',
                    ],
                    [
                        'num' => '03',
                        'title' => 'Template & Session Messaging',
                        'desc' => 'Send approved notifications and 24-hour interactive customer replies.',
                        'icon' => 'griddy-icons_email-open.svg',
                    ],
                    [
                        'num' => '04',
                        'title' => 'Multi-Agent Team Access',
                        'desc' => 'Allow multiple team members to handle chats from one WhatsApp number.',
                        'icon' => 'akar-icons_people-group.svg',
                    ],
                    [
                        'num' => '05',
                        'title' => 'Workflow & Bot Automation',
                        'desc' => 'Trigger instant replies, lead capture and routing flows automatically.',
                        'icon' => 'uix_test-automation.svg',
                    ],
                    [
                        'num' => '06',
                        'title' => 'Delivery & Read Analytics',
                        'desc' => 'Monitor sent, delivered, read and response metrics in one dashboard.',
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

    {{-- Section 5: Power Every Customer Touchpoint on WhatsApp --}}
    <section class="bg-[#f8fafb] py-14 sm:py-20 border-y border-brand-border">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-xl text-center mb-10" data-aos="fade-up">
                <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-brand-navy">
                    Power Every Customer Touchpoint on WhatsApp
                </h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                {{-- Left Interactive List --}}
                <div class="lg:col-span-6 space-y-3" data-aos="fade-right">
                    @foreach ([
                        [
                            'title' => 'Instant Lead Engagement',
                            'desc' => 'Respond to enquiries from ads, website widgets and QR codes in seconds.',
                            'caption' => 'Instant Lead Engagement — Respond to enquiries from ads, website widgets and QR codes in seconds.',
                            'active' => true,
                        ],
                        [
                            'title' => 'Transactional Alerts',
                            'desc' => 'Send order confirmations, shipping updates, invoices and OTPs automatically.',
                            'caption' => 'Transactional Alerts — Send order confirmations, shipping updates, invoices and OTPs automatically.',
                            'active' => false,
                        ],
                        [
                            'title' => 'Promotional Broadcasts',
                            'desc' => 'Reach opted-in customers with personalized offers and product launches.',
                            'caption' => 'Promotional Broadcasts — Reach opted-in customers with personalized offers and product launches.',
                            'active' => false,
                        ],
                        [
                            'title' => 'Customer Support Routing',
                            'desc' => 'Assign conversations to the right agent or department without delays.',
                            'caption' => 'Customer Support Routing — Assign conversations to the right agent or department without delays.',
                            'active' => false,
                        ],
                        [
                            'title' => 'Appointment & Renewal Reminders',
                            'desc' => 'Reduce no-shows with timely automated WhatsApp reminders.',
                            'caption' => 'Appointment & Renewal Reminders — Reduce no-shows with timely automated WhatsApp reminders.',
                            'active' => false,
                        ],
                    ] as $index => $touchpoint)
                        <button
                            type="button"
                            data-api-caption="{{ $touchpoint['caption'] }}"
                            aria-pressed="{{ $touchpoint['active'] ? 'true' : 'false' }}"
                            class="api-touchpoint-tab flex w-full items-start gap-3.5 rounded-2xl border {{ $touchpoint['active'] ? 'border-[#b7e4c7] bg-[#e9f8ef]' : 'border-brand-border bg-white hover:border-[#b7e4c7]' }} p-4 text-left transition-all cursor-pointer"
                        >
                            <span class="mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-md {{ $touchpoint['active'] ? 'bg-brand-dark-green text-white' : 'bg-[#e9f8ef] text-brand-dark-green' }} text-xs font-bold">
                                {{ sprintf('%02d', $index + 1) }}
                            </span>
                            <div>
                                <p class="text-sm font-bold text-brand-navy">{{ $touchpoint['title'] }}</p>
                                <p class="mt-0.5 text-xs leading-relaxed text-brand-navy-muted">{{ $touchpoint['desc'] }}</p>
                            </div>
                        </button>
                    @endforeach
                </div>

                {{-- Right Preview Card --}}
                <div class="lg:col-span-6" data-aos="fade-left" data-aos-delay="80">
                    <div class="rounded-[20px] border border-brand-border bg-white p-4 shadow-[0_14px_36px_rgba(0,59,82,0.06)]">
                        <img
                            src="{{ asset('assets/products/official-whatsapp-api/automation-workflows.jpg') }}"
                            alt="Official WhatsApp API customer touchpoints on 247Marketing"
                            class="w-full h-65 sm:h-77.5 rounded-[14px] object-cover"
                        >
                        <div id="api-touchpoint-caption" class="mt-3 rounded-xl border border-brand-mint-badge bg-brand-mint px-4 py-3 text-xs font-medium text-brand-navy">
                            Instant Lead Engagement &mdash; Respond to enquiries from ads, website widgets and QR codes in seconds.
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
                        Everything you need to know about getting started with the Official WhatsApp Business API on 247Marketing.
                    </p>
                </div>

                <div class="lg:col-span-8 space-y-3" data-aos="fade-left" data-aos-delay="60">
                    @foreach ([
                        [
                            'q' => 'What is the difference between WhatsApp Business App and Official WhatsApp API?',
                            'a' => 'The WhatsApp Business App is built for single-device, manual replies. The Official WhatsApp API enables multi-agent access, automated workflows, bulk template messaging, CRM integrations, and scalable delivery.',
                        ],
                        [
                            'q' => 'How long does it take to get Official WhatsApp API access?',
                            'a' => 'With 247Marketing\'s guided onboarding, most businesses can connect their Meta Business account and activate their WhatsApp API number within minutes.',
                        ],
                        [
                            'q' => 'Can multiple team members use the same WhatsApp number?',
                            'a' => 'Yes. Multiple sales and support agents can log in simultaneously and respond to customer conversations from one shared WhatsApp number.',
                        ],
                        [
                            'q' => 'Do I need Meta template approval before sending notifications?',
                            'a' => 'Yes. Business-initiated messages require Meta-approved templates, which you can create, submit, and manage directly inside 247Marketing.',
                        ],
                        [
                            'q' => 'Can I keep my existing business phone number?',
                            'a' => 'Yes. You can connect an existing phone number or register a dedicated new number for your Official WhatsApp Business API account.',
                        ],
                    ] as $index => $faq)
                        <div class="rounded-xl border border-brand-border bg-white overflow-hidden">
                            <button
                                type="button"
                                class="api-faq-trigger flex w-full items-center justify-between gap-4 px-5 py-4 text-left text-[15px] font-semibold text-brand-navy hover:bg-[#f8fafb] transition-colors cursor-pointer"
                                aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                            >
                                <span>{{ $faq['q'] }}</span>
                                <span class="api-faq-badge inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full {{ $index === 0 ? 'bg-brand-dark-green text-white' : 'bg-[#e9f8ef] text-brand-dark-green' }} text-sm font-bold">
                                    {{ $index === 0 ? '−' : '+' }}
                                </span>
                            </button>
                            <div class="api-faq-panel px-5 pb-4 text-sm leading-relaxed text-brand-navy-muted {{ $index === 0 ? '' : 'hidden' }}">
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
            const apiTabs = document.querySelectorAll('.api-touchpoint-tab');
            const apiCaption = document.getElementById('api-touchpoint-caption');

            apiTabs.forEach(function (tab) {
                tab.addEventListener('click', function () {
                    apiTabs.forEach(function (other) {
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

                    if (apiCaption) {
                        apiCaption.textContent = tab.getAttribute('data-api-caption') || '';
                    }
                });
            });

            document.querySelectorAll('.api-faq-trigger').forEach(function (button) {
                button.addEventListener('click', function () {
                    const expanded = button.getAttribute('aria-expanded') === 'true';
                    const panel = button.nextElementSibling;
                    const badge = button.querySelector('.api-faq-badge');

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
