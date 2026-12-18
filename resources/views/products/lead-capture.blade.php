@extends('layouts.app')

@section('title', 'Lead Capture - Turn Website Visitors into WhatsApp Conversations | 247Marketing')

@section('content')
    {{-- Section 1: Hero Banner --}}
    <section class="help-hero-bg -mt-20 pt-36 pb-14 sm:pt-40 sm:pb-16">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                {{-- Left Hero Copy --}}
                <div class="lg:col-span-6" data-aos="fade-right">
                    <span class="inline-block rounded-full border border-[#ccefd9] bg-[#e9f8ef] px-3 py-1 text-[11px] font-bold uppercase tracking-[0.06em] text-brand-dark-green">
                        Lead Capture
                    </span>
                    <h1 class="mt-3 text-3xl sm:text-4xl lg:text-[44px] font-bold leading-[1.15] tracking-tight text-brand-navy">
                        Turn Website Visitors into<br>
                        <span class="text-brand-dark-green">WhatsApp Conversations.</span>
                    </h1>
                    <p class="mt-4 max-w-xl text-sm sm:text-[15px] leading-relaxed text-brand-navy-muted">
                        Capture high-intent leads directly from your website, landing pages, QR codes, and ads into WhatsApp. Collect buyer details automatically and start personalized conversations the moment prospects show interest.
                    </p>

                    <ul class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach ([
                            'Click-to-WhatsApp Widgets',
                            'Automated Lead Qualification',
                            'Instant Enquiry Capture',
                            'Direct Sales Team Routing',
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
                            src="{{ asset('assets/products/lead-capture/hero-lead-capture.jpg') }}"
                            alt="Team capturing and qualifying WhatsApp leads on 247Marketing"
                            class="w-full h-65 sm:h-80 lg:h-85 rounded-[14px] object-cover"
                        >
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Section 2: More Than Just Static Contact Forms --}}
    <section class="bg-white py-14 sm:py-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-6" data-aos="fade-right">
                    <img
                        src="{{ asset('assets/products/lead-capture/lead-capture-collage.png') }}"
                        alt="Converting website visitors into WhatsApp leads"
                        class="w-full h-auto"
                    >
                </div>

                <div class="lg:col-span-6 space-y-4" data-aos="fade-left" data-aos-delay="80">
                    <h2 class="text-2xl sm:text-3xl font-bold leading-tight tracking-tight text-brand-navy">
                        More Than Just Static Contact Forms
                    </h2>
                    <p class="text-base font-semibold text-brand-navy">
                        Engage prospects while their interest is highest.
                    </p>
                    <p class="text-sm sm:text-[15px] leading-relaxed text-brand-navy-muted">
                        Long web forms slow buyers down. Let visitors start a WhatsApp chat in one tap, capture their requirements automatically, and route qualified leads straight to your team.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Section 3: Capture & Qualify Leads in Three Simple Steps --}}
    <section class="bg-[#e9f8ef]/65 py-14 sm:py-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-xl text-center mb-10" data-aos="fade-up">
                <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-brand-navy">
                    Capture &amp; Qualify Leads in Three Simple Steps
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                @foreach ([
                    [
                        'step' => 'Step 01',
                        'title' => 'Add Your Entry Points',
                        'desc' => 'Place WhatsApp chat buttons, links, or QR codes across your website and campaigns.',
                    ],
                    [
                        'step' => 'Step 02',
                        'title' => 'Collect Key Buyer Details',
                        'desc' => 'Automatically greet visitors and gather their name, requirement, and preferences.',
                    ],
                    [
                        'step' => 'Step 03',
                        'title' => 'Route & Follow Up Fast',
                        'desc' => 'Send qualified leads to your sales team and trigger timely WhatsApp follow-ups.',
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

    {{-- Section 4: Everything You Need to Capture More Leads --}}
    <section class="bg-white py-14 sm:py-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-xl text-center mb-10" data-aos="fade-up">
                <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-brand-navy">
                    Everything You Need to Capture More Leads
                </h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach ([
                    [
                        'num' => '01',
                        'title' => 'Website Chat Widgets',
                        'desc' => 'Add branded click-to-WhatsApp buttons to convert site visitors into chats.',
                        'icon' => 'bi_chat-right-dots.svg',
                    ],
                    [
                        'num' => '02',
                        'title' => 'Interactive Lead Forms',
                        'desc' => 'Gather names, phone numbers, budgets, and requirements right inside WhatsApp.',
                        'icon' => 'akar-icons_people-group-1.svg',
                    ],
                    [
                        'num' => '03',
                        'title' => 'QR & Link Entry Points',
                        'desc' => 'Capture offline and social media leads using scannable QR codes and short links.',
                        'icon' => 'arcticons_samsung-flow.svg',
                    ],
                    [
                        'num' => '04',
                        'title' => 'Instant Auto-Greeting',
                        'desc' => 'Reply to every new enquiry within seconds, 24 hours a day.',
                        'icon' => 'uix_test-automation.svg',
                    ],
                    [
                        'num' => '05',
                        'title' => 'Smart Lead Routing',
                        'desc' => 'Assign incoming prospects to the right sales rep in your Multi-Agent Inbox.',
                        'icon' => 'akar-icons_people-group.svg',
                    ],
                    [
                        'num' => '06',
                        'title' => 'Source & Conversion Tracking',
                        'desc' => 'See which campaigns, pages, and entry points bring the best leads.',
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

    {{-- Section 5: Capture Leads Across Every Channel --}}
    <section class="bg-[#f8fafb] py-14 sm:py-20 border-y border-brand-border">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-xl text-center mb-10" data-aos="fade-up">
                <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-brand-navy">
                    Capture Leads Across Every Channel
                </h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                {{-- Left Interactive List --}}
                <div class="lg:col-span-6 space-y-3" data-aos="fade-right">
                    @foreach ([
                        [
                            'title' => 'Website Enquiries',
                            'desc' => 'Turn product and pricing page visitors into live WhatsApp conversations.',
                            'caption' => 'Website Enquiries — Turn product and pricing page visitors into live WhatsApp conversations.',
                            'active' => true,
                        ],
                        [
                            'title' => 'Ad Campaign Leads',
                            'desc' => 'Connect Click-to-WhatsApp ads to instant automated qualification flows.',
                            'caption' => 'Ad Campaign Leads — Connect Click-to-WhatsApp ads to instant automated qualification flows.',
                            'active' => false,
                        ],
                        [
                            'title' => 'Event & Storefront QR',
                            'desc' => 'Capture walk-in, brochure, and event leads with scannable WhatsApp QR codes.',
                            'caption' => 'Event & Storefront QR — Capture walk-in, brochure, and event leads with scannable WhatsApp QR codes.',
                            'active' => false,
                        ],
                        [
                            'title' => 'Demo & Quote Requests',
                            'desc' => 'Collect project scope and preferred time slots before your sales call.',
                            'caption' => 'Demo & Quote Requests — Collect project scope and preferred time slots before your sales call.',
                            'active' => false,
                        ],
                        [
                            'title' => 'Automated Lead Nurturing',
                            'desc' => 'Follow up with warm prospects using scheduled WhatsApp updates.',
                            'caption' => 'Automated Lead Nurturing — Follow up with warm prospects using scheduled WhatsApp updates.',
                            'active' => false,
                        ],
                    ] as $index => $channel)
                        <button
                            type="button"
                            data-lead-caption="{{ $channel['caption'] }}"
                            aria-pressed="{{ $channel['active'] ? 'true' : 'false' }}"
                            class="lead-channel-tab flex w-full items-start gap-3.5 rounded-2xl border {{ $channel['active'] ? 'border-[#b7e4c7] bg-[#e9f8ef]' : 'border-brand-border bg-white hover:border-[#b7e4c7]' }} p-4 text-left transition-all cursor-pointer"
                        >
                            <span class="mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-md {{ $channel['active'] ? 'bg-brand-dark-green text-white' : 'bg-[#e9f8ef] text-brand-dark-green' }} text-xs font-bold">
                                {{ sprintf('%02d', $index + 1) }}
                            </span>
                            <div>
                                <p class="text-sm font-bold text-brand-navy">{{ $channel['title'] }}</p>
                                <p class="mt-0.5 text-xs leading-relaxed text-brand-navy-muted">{{ $channel['desc'] }}</p>
                            </div>
                        </button>
                    @endforeach
                </div>

                {{-- Right Preview Card --}}
                <div class="lg:col-span-6" data-aos="fade-left" data-aos-delay="80">
                    <div class="rounded-[20px] border border-brand-border bg-white p-4 shadow-[0_14px_36px_rgba(0,59,82,0.06)]">
                        <img
                            src="{{ asset('assets/products/lead-capture/lead-capture-team.jpg') }}"
                            alt="WhatsApp Lead Capture workflows on 247Marketing"
                            class="w-full h-65 sm:h-77.5 rounded-[14px] object-cover"
                        >
                        <div id="lead-channel-caption" class="mt-3 rounded-xl border border-brand-mint-badge bg-brand-mint px-4 py-3 text-xs font-medium text-brand-navy">
                            Website Enquiries &mdash; Turn product and pricing page visitors into live WhatsApp conversations.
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
                        Everything you need to know about capturing and qualifying leads on WhatsApp with 247Marketing.
                    </p>
                </div>

                <div class="lg:col-span-8 space-y-3" data-aos="fade-left" data-aos-delay="60">
                    @foreach ([
                        [
                            'q' => 'How does WhatsApp Lead Capture work?',
                            'a' => 'Visitors click your website WhatsApp button, link, or QR code to start a chat where an automated flow collects their name, contact info, and requirements.',
                        ],
                        [
                            'q' => 'Can I add a WhatsApp button to my existing website?',
                            'a' => 'Yes. You can generate a custom click-to-chat button or widget and embed it on any website or landing page in minutes.',
                        ],
                        [
                            'q' => 'Can it qualify leads before assigning them to sales?',
                            'a' => 'Yes. You can ask qualifying questions such as budget, location, or service type and automatically route qualified leads to the right agent.',
                        ],
                        [
                            'q' => 'Does it work with Click-to-WhatsApp ads and QR codes?',
                            'a' => 'Yes. Any prospect messaging you from Meta ads, social links, or printed QR codes can trigger your automated lead capture flow.',
                        ],
                        [
                            'q' => 'Where are captured lead details stored?',
                            'a' => 'All captured lead details and chat histories are saved in your 247Marketing contact profile and Multi-Agent Inbox for instant follow-up.',
                        ],
                    ] as $index => $faq)
                        <div class="rounded-xl border border-brand-border bg-white overflow-hidden">
                            <button
                                type="button"
                                class="lead-faq-trigger flex w-full items-center justify-between gap-4 px-5 py-4 text-left text-[15px] font-semibold text-brand-navy hover:bg-[#f8fafb] transition-colors cursor-pointer"
                                aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                            >
                                <span>{{ $faq['q'] }}</span>
                                <span class="lead-faq-badge inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full {{ $index === 0 ? 'bg-brand-dark-green text-white' : 'bg-[#e9f8ef] text-brand-dark-green' }} text-sm font-bold">
                                    {{ $index === 0 ? '−' : '+' }}
                                </span>
                            </button>
                            <div class="lead-faq-panel px-5 pb-4 text-sm leading-relaxed text-brand-navy-muted {{ $index === 0 ? '' : 'hidden' }}">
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
            const leadTabs = document.querySelectorAll('.lead-channel-tab');
            const leadCaption = document.getElementById('lead-channel-caption');

            leadTabs.forEach(function (tab) {
                tab.addEventListener('click', function () {
                    leadTabs.forEach(function (other) {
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

                    if (leadCaption) {
                        leadCaption.textContent = tab.getAttribute('data-lead-caption') || '';
                    }
                });
            });

            document.querySelectorAll('.lead-faq-trigger').forEach(function (button) {
                button.addEventListener('click', function () {
                    const expanded = button.getAttribute('aria-expanded') === 'true';
                    const panel = button.nextElementSibling;
                    const badge = button.querySelector('.lead-faq-badge');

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
