@extends('layouts.app')

@section('title', 'Analytics Dashboard - Track WhatsApp Campaign & Team Performance | 247Marketing')

@section('content')
    {{-- Section 1: Hero Banner --}}
    <section class="help-hero-bg -mt-20 pt-36 pb-14 sm:pt-40 sm:pb-16">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                {{-- Left Hero Copy --}}
                <div class="lg:col-span-6" data-aos="fade-right">
                    <span class="inline-block rounded-full border border-[#ccefd9] bg-[#e9f8ef] px-3 py-1 text-[11px] font-bold uppercase tracking-[0.06em] text-brand-dark-green">
                        Analytics Dashboard
                    </span>
                    <h1 class="mt-3 text-3xl sm:text-4xl lg:text-[44px] font-bold leading-[1.15] tracking-tight text-brand-navy">
                        Measure Every Campaign<br>
                        <span class="text-brand-dark-green">&amp; Team Performance.</span>
                    </h1>
                    <p class="mt-4 max-w-xl text-sm sm:text-[15px] leading-relaxed text-brand-navy-muted">
                        Get real-time visibility into your WhatsApp Business API campaigns, delivery rates, customer replies, and team response speed. Make data-backed decisions from one clean analytics dashboard.
                    </p>

                    <ul class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach ([
                            'Real-Time Delivery & Read Rates',
                            'Campaign Click & Conversion Tracking',
                            'Team Response Time Insights',
                            'Exportable Performance Reports',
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
                            src="{{ asset('assets/products/analytics-dashboard/hero-analytics.jpg') }}"
                            alt="Team reviewing WhatsApp Analytics Dashboard metrics on 247Marketing"
                            class="w-full h-65 sm:h-80 lg:h-85 rounded-[14px] object-cover"
                        >
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Section 2: More Than Just Message Counts --}}
    <section class="bg-white py-14 sm:py-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-6" data-aos="fade-right">
                    <img
                        src="{{ asset('assets/products/analytics-dashboard/analytics-collage.png') }}"
                        alt="Team analyzing WhatsApp campaign delivery and engagement reports"
                        class="w-full h-auto"
                    >
                </div>

                <div class="lg:col-span-6 space-y-4" data-aos="fade-left" data-aos-delay="80">
                    <h2 class="text-2xl sm:text-3xl font-bold leading-tight tracking-tight text-brand-navy">
                        More Than Just Message Counts
                    </h2>
                    <p class="text-base font-semibold text-brand-navy">
                        Know what drives replies, clicks, and conversions across every campaign.
                    </p>
                    <p class="text-sm sm:text-[15px] leading-relaxed text-brand-navy-muted">
                        Instead of guessing which templates or workflows perform best, track message delivery, customer engagement, and agent responsiveness in one unified view.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Section 3: Turn Campaign Data into Action in Three Simple Steps --}}
    <section class="bg-[#e9f8ef]/65 py-14 sm:py-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-xl text-center mb-10" data-aos="fade-up">
                <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-brand-navy">
                    Turn Campaign Data into Action in Three Simple Steps
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                @foreach ([
                    [
                        'step' => 'Step 01',
                        'title' => 'Connect Your Channels & Campaigns',
                        'desc' => 'Run your WhatsApp broadcasts, flows, and team inbox conversations on 247Marketing.',
                    ],
                    [
                        'step' => 'Step 02',
                        'title' => 'Monitor Real-Time Metrics',
                        'desc' => 'View delivery, read, reply, button-click, and failure breakdowns as they happen.',
                    ],
                    [
                        'step' => 'Step 03',
                        'title' => 'Optimize & Improve ROI',
                        'desc' => 'Compare template performance, refine timing, and export reports for your team.',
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

    {{-- Section 4: Everything You Need to Measure Performance --}}
    <section class="bg-white py-14 sm:py-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-xl text-center mb-10" data-aos="fade-up">
                <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-brand-navy">
                    Everything You Need to Measure Performance
                </h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach ([
                    [
                        'num' => '01',
                        'title' => 'Delivery & Read Analytics',
                        'desc' => 'Track sent, delivered, read, and failed counts for every WhatsApp message.',
                        'icon' => 'carbon_analytics.svg',
                    ],
                    [
                        'num' => '02',
                        'title' => 'Campaign Click Tracking',
                        'desc' => 'Measure CTA button taps, quick replies, and link engagement per broadcast.',
                        'icon' => 'griddy-icons_email-open.svg',
                    ],
                    [
                        'num' => '03',
                        'title' => 'Flow Drop-Off Insights',
                        'desc' => 'See where customers complete or exit automated WhatsApp journeys.',
                        'icon' => 'arcticons_samsung-flow.svg',
                    ],
                    [
                        'num' => '04',
                        'title' => 'Agent & Inbox Metrics',
                        'desc' => 'Monitor first-response time, resolution speed, and chat volume per agent.',
                        'icon' => 'akar-icons_people-group.svg',
                    ],
                    [
                        'num' => '05',
                        'title' => 'Template Performance Comparison',
                        'desc' => 'Compare open and reply rates across approved templates to find top performers.',
                        'icon' => 'bi_chat-right-dots.svg',
                    ],
                    [
                        'num' => '06',
                        'title' => 'Custom Date & Export Reports',
                        'desc' => 'Filter metrics by date range or campaign and download clean reports.',
                        'icon' => 'uix_test-automation.svg',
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

    {{-- Section 5: Insights That Help Every Team Grow --}}
    <section class="bg-[#f8fafb] py-14 sm:py-20 border-y border-brand-border">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-xl text-center mb-10" data-aos="fade-up">
                <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-brand-navy">
                    Insights That Help Every Team Grow
                </h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                {{-- Left Interactive List --}}
                <div class="lg:col-span-6 space-y-3" data-aos="fade-right">
                    @foreach ([
                        [
                            'title' => 'Broadcast Performance',
                            'desc' => 'Track how each WhatsApp campaign performs from delivery to customer reply.',
                            'caption' => 'Broadcast Performance — Track how each WhatsApp campaign performs from delivery to customer reply.',
                            'active' => true,
                        ],
                        [
                            'title' => 'Template Optimization',
                            'desc' => 'Identify high-converting message formats and replace low-engagement templates.',
                            'caption' => 'Template Optimization — Identify high-converting message formats and replace low-engagement templates.',
                            'active' => false,
                        ],
                        [
                            'title' => 'Lead & Funnel Tracking',
                            'desc' => 'Measure how many enquiries convert into qualified leads and bookings.',
                            'caption' => 'Lead & Funnel Tracking — Measure how many enquiries convert into qualified leads and bookings.',
                            'active' => false,
                        ],
                        [
                            'title' => 'Support SLA Monitoring',
                            'desc' => 'Ensure customer queries are answered quickly across your shared team inbox.',
                            'caption' => 'Support SLA Monitoring — Ensure customer queries are answered quickly across your shared team inbox.',
                            'active' => false,
                        ],
                        [
                            'title' => 'Weekly & Monthly Reporting',
                            'desc' => 'Share clear performance summaries with leadership and clients in seconds.',
                            'caption' => 'Weekly & Monthly Reporting — Share clear performance summaries with leadership and clients in seconds.',
                            'active' => false,
                        ],
                    ] as $index => $insight)
                        <button
                            type="button"
                            data-analytics-caption="{{ $insight['caption'] }}"
                            aria-pressed="{{ $insight['active'] ? 'true' : 'false' }}"
                            class="analytics-insight-tab flex w-full items-start gap-3.5 rounded-2xl border {{ $insight['active'] ? 'border-[#b7e4c7] bg-[#e9f8ef]' : 'border-brand-border bg-white hover:border-[#b7e4c7]' }} p-4 text-left transition-all cursor-pointer"
                        >
                            <span class="mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-md {{ $insight['active'] ? 'bg-brand-dark-green text-white' : 'bg-[#e9f8ef] text-brand-dark-green' }} text-xs font-bold">
                                {{ sprintf('%02d', $index + 1) }}
                            </span>
                            <div>
                                <p class="text-sm font-bold text-brand-navy">{{ $insight['title'] }}</p>
                                <p class="mt-0.5 text-xs leading-relaxed text-brand-navy-muted">{{ $insight['desc'] }}</p>
                            </div>
                        </button>
                    @endforeach
                </div>

                {{-- Right Preview Card --}}
                <div class="lg:col-span-6" data-aos="fade-left" data-aos-delay="80">
                    <div class="rounded-[20px] border border-brand-border bg-white p-4 shadow-[0_14px_36px_rgba(0,59,82,0.06)]">
                        <img
                            src="{{ asset('assets/products/analytics-dashboard/live-dashboard-reporting.jpg') }}"
                            alt="WhatsApp Analytics Dashboard reports on 247Marketing"
                            class="w-full h-65 sm:h-77.5 rounded-[14px] object-cover"
                        >
                        <div id="analytics-insight-caption" class="mt-3 rounded-xl border border-brand-mint-badge bg-brand-mint px-4 py-3 text-xs font-medium text-brand-navy">
                            Broadcast Performance &mdash; Track how each WhatsApp campaign performs from delivery to customer reply.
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
                        Everything you need to know about tracking campaigns, replies, and team performance on 247Marketing.
                    </p>
                </div>

                <div class="lg:col-span-8 space-y-3" data-aos="fade-left" data-aos-delay="60">
                    @foreach ([
                        [
                            'q' => 'What metrics can I track in the Analytics Dashboard?',
                            'a' => 'You can track sent, delivered, read, failed, replied, and button-click metrics for broadcasts, automated flows, and team inbox conversations.',
                        ],
                        [
                            'q' => 'Does it track delivery, read receipts, and failed messages?',
                            'a' => 'Yes. Every message status is updated in real time so you can inspect delivery rates, read counts, and reasons for any failed deliveries.',
                        ],
                        [
                            'q' => 'Can I measure button clicks and template replies?',
                            'a' => 'Yes. You can see which CTA buttons, quick replies, and approved WhatsApp templates generate the highest customer engagement.',
                        ],
                        [
                            'q' => 'Can I monitor team inbox response times?',
                            'a' => 'Yes. Team analytics help you track first-response times, resolution speed, and conversation volume across your agents.',
                        ],
                        [
                            'q' => 'Can I filter and export campaign reports?',
                            'a' => 'Yes. You can filter analytics by date range, campaign, or workflow and export structured reports whenever needed.',
                        ],
                    ] as $index => $faq)
                        <div class="rounded-xl border border-brand-border bg-white overflow-hidden">
                            <button
                                type="button"
                                class="analytics-faq-trigger flex w-full items-center justify-between gap-4 px-5 py-4 text-left text-[15px] font-semibold text-brand-navy hover:bg-[#f8fafb] transition-colors cursor-pointer"
                                aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                            >
                                <span>{{ $faq['q'] }}</span>
                                <span class="analytics-faq-badge inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full {{ $index === 0 ? 'bg-brand-dark-green text-white' : 'bg-[#e9f8ef] text-brand-dark-green' }} text-sm font-bold">
                                    {{ $index === 0 ? '−' : '+' }}
                                </span>
                            </button>
                            <div class="analytics-faq-panel px-5 pb-4 text-sm leading-relaxed text-brand-navy-muted {{ $index === 0 ? '' : 'hidden' }}">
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
            const insightTabs = document.querySelectorAll('.analytics-insight-tab');
            const insightCaption = document.getElementById('analytics-insight-caption');

            insightTabs.forEach(function (tab) {
                tab.addEventListener('click', function () {
                    insightTabs.forEach(function (other) {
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

                    if (insightCaption) {
                        insightCaption.textContent = tab.getAttribute('data-analytics-caption') || '';
                    }
                });
            });

            document.querySelectorAll('.analytics-faq-trigger').forEach(function (button) {
                button.addEventListener('click', function () {
                    const expanded = button.getAttribute('aria-expanded') === 'true';
                    const panel = button.nextElementSibling;
                    const badge = button.querySelector('.analytics-faq-badge');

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
