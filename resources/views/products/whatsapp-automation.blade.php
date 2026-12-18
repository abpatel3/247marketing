@extends('layouts.app')

@section('title', 'WhatsApp Automation - Automate Replies, Alerts & Follow-Ups | 247Marketing')

@section('content')
    {{-- Section 1: Hero Banner --}}
    <section class="help-hero-bg -mt-20 pt-36 pb-14 sm:pt-40 sm:pb-16">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                {{-- Left Hero Copy --}}
                <div class="lg:col-span-6" data-aos="fade-right">
                    <span class="inline-block rounded-full border border-[#ccefd9] bg-[#e9f8ef] px-3 py-1 text-[11px] font-bold uppercase tracking-[0.06em] text-brand-dark-green">
                        WhatsApp Automation
                    </span>
                    <h1 class="mt-3 text-3xl sm:text-4xl lg:text-[44px] font-bold leading-[1.15] tracking-tight text-brand-navy">
                        Automate Replies, Alerts<br>
                        <span class="text-brand-dark-green">&amp; Customer Follow-Ups.</span>
                    </h1>
                    <p class="mt-4 max-w-xl text-sm sm:text-[15px] leading-relaxed text-brand-navy-muted">
                        Save hours of manual messaging with rule-based WhatsApp automation. Trigger instant welcomes, order updates, appointment reminders, and follow-up sequences automatically from one platform.
                    </p>

                    <ul class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach ([
                            'Instant Auto-Replies',
                            'Event-Triggered Messages',
                            'Scheduled Follow-Up Sequences',
                            '24/7 Customer Engagement',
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
                            src="{{ asset('assets/products/whatsapp-automation/hero-whatsapp-automation.jpg') }}"
                            alt="Team building automated WhatsApp workflows on 247Marketing"
                            class="w-full h-65 sm:h-80 lg:h-85 rounded-[14px] object-cover"
                        >
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Section 2: More Than Just Out-of-Office Replies --}}
    <section class="bg-white py-14 sm:py-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-6" data-aos="fade-right">
                    <img
                        src="{{ asset('assets/products/whatsapp-automation/automation-collage.png') }}"
                        alt="Automated WhatsApp notifications and follow-up workflows"
                        class="w-full h-auto"
                    >
                </div>

                <div class="lg:col-span-6 space-y-4" data-aos="fade-left" data-aos-delay="80">
                    <h2 class="text-2xl sm:text-3xl font-bold leading-tight tracking-tight text-brand-navy">
                        More Than Just Out-of-Office Replies
                    </h2>
                    <p class="text-base font-semibold text-brand-navy">
                        Deliver the right WhatsApp message at the exact moment it matters.
                    </p>
                    <p class="text-sm sm:text-[15px] leading-relaxed text-brand-navy-muted">
                        Combine keyword triggers, timed follow-ups, and automated status notifications so customers stay informed and your team focuses on high-value conversations.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Section 3: Automate Your WhatsApp Workflows in Three Simple Steps --}}
    <section class="bg-[#e9f8ef]/65 py-14 sm:py-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-xl text-center mb-10" data-aos="fade-up">
                <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-brand-navy">
                    Automate Your WhatsApp Workflows in Three Simple Steps
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                @foreach ([
                    [
                        'step' => 'Step 01',
                        'title' => 'Choose Your Trigger',
                        'desc' => 'Select a customer message, keyword, form submission, or business event.',
                    ],
                    [
                        'step' => 'Step 02',
                        'title' => 'Set Rules & Messages',
                        'desc' => 'Configure approved templates, reply branches, delays, and team routing.',
                    ],
                    [
                        'step' => 'Step 03',
                        'title' => 'Activate & Monitor',
                        'desc' => 'Turn on your automation and track delivery, replies, and completions.',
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

    {{-- Section 4: Everything You Need for Hands-Free Messaging --}}
    <section class="bg-white py-14 sm:py-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-xl text-center mb-10" data-aos="fade-up">
                <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-brand-navy">
                    Everything You Need for Hands-Free Messaging
                </h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach ([
                    [
                        'num' => '01',
                        'title' => 'Keyword & Welcome Triggers',
                        'desc' => 'Send instant, helpful replies the moment a customer messages you.',
                        'icon' => 'uix_test-automation.svg',
                    ],
                    [
                        'num' => '02',
                        'title' => 'Drip & Follow-Up Sequences',
                        'desc' => 'Schedule multi-step WhatsApp check-ins and reminders automatically.',
                        'icon' => 'arcticons_samsung-flow.svg',
                    ],
                    [
                        'num' => '03',
                        'title' => 'Order & Payment Alerts',
                        'desc' => 'Trigger confirmations, shipping updates, and payment reminders automatically.',
                        'icon' => 'griddy-icons_email-open.svg',
                    ],
                    [
                        'num' => '04',
                        'title' => 'AI & Flow Integration',
                        'desc' => 'Pair rule-based triggers with Flow Maker journeys and AI Chatbot replies.',
                        'icon' => 'eos-icons_ai.svg',
                    ],
                    [
                        'num' => '05',
                        'title' => 'Smart Team Escalation',
                        'desc' => 'Route conversations to human agents whenever personal assistance is needed.',
                        'icon' => 'akar-icons_people-group.svg',
                    ],
                    [
                        'num' => '06',
                        'title' => 'Automation Analytics',
                        'desc' => 'Monitor trigger volume, completion rates, and customer engagement.',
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

    {{-- Section 5: Automate Key Customer Journeys Effortlessly --}}
    <section class="bg-[#f8fafb] py-14 sm:py-20 border-y border-brand-border">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-xl text-center mb-10" data-aos="fade-up">
                <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-brand-navy">
                    Automate Key Customer Journeys Effortlessly
                </h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                {{-- Left Interactive List --}}
                <div class="lg:col-span-6 space-y-3" data-aos="fade-right">
                    @foreach ([
                        [
                            'title' => 'Instant Welcome Replies',
                            'desc' => 'Greet new contacts immediately and guide them to the right option.',
                            'caption' => 'Instant Welcome Replies — Greet new contacts immediately and guide them to the right option.',
                            'active' => true,
                        ],
                        [
                            'title' => 'Abandoned Enquiry Follow-Up',
                            'desc' => 'Re-engage prospects who asked for pricing or details and did not reply.',
                            'caption' => 'Abandoned Enquiry Follow-Up — Re-engage prospects who asked for pricing or details and did not reply.',
                            'active' => false,
                        ],
                        [
                            'title' => 'Appointment Confirmations',
                            'desc' => 'Send booking confirmations and timely reminders to reduce no-shows.',
                            'caption' => 'Appointment Confirmations — Send booking confirmations and timely reminders to reduce no-shows.',
                            'active' => false,
                        ],
                        [
                            'title' => 'Post-Purchase Updates',
                            'desc' => 'Keep buyers updated on order status, invoices, and delivery milestones.',
                            'caption' => 'Post-Purchase Updates — Keep buyers updated on order status, invoices, and delivery milestones.',
                            'active' => false,
                        ],
                        [
                            'title' => 'Renewal & Reactivation',
                            'desc' => 'Remind existing customers about upcoming renewals, offers, and check-ins.',
                            'caption' => 'Renewal & Reactivation — Remind existing customers about upcoming renewals, offers, and check-ins.',
                            'active' => false,
                        ],
                    ] as $index => $workflow)
                        <button
                            type="button"
                            data-wa-caption="{{ $workflow['caption'] }}"
                            aria-pressed="{{ $workflow['active'] ? 'true' : 'false' }}"
                            class="wa-workflow-tab flex w-full items-start gap-3.5 rounded-2xl border {{ $workflow['active'] ? 'border-[#b7e4c7] bg-[#e9f8ef]' : 'border-brand-border bg-white hover:border-[#b7e4c7]' }} p-4 text-left transition-all cursor-pointer"
                        >
                            <span class="mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-md {{ $workflow['active'] ? 'bg-brand-dark-green text-white' : 'bg-[#e9f8ef] text-brand-dark-green' }} text-xs font-bold">
                                {{ sprintf('%02d', $index + 1) }}
                            </span>
                            <div>
                                <p class="text-sm font-bold text-brand-navy">{{ $workflow['title'] }}</p>
                                <p class="mt-0.5 text-xs leading-relaxed text-brand-navy-muted">{{ $workflow['desc'] }}</p>
                            </div>
                        </button>
                    @endforeach
                </div>

                {{-- Right Preview Card --}}
                <div class="lg:col-span-6" data-aos="fade-left" data-aos-delay="80">
                    <div class="rounded-[20px] border border-brand-border bg-white p-4 shadow-[0_14px_36px_rgba(0,59,82,0.06)]">
                        <img
                            src="{{ asset('assets/products/whatsapp-automation/automation-engine.jpg') }}"
                            alt="WhatsApp Automation workflows on 247Marketing"
                            class="w-full h-65 sm:h-77.5 rounded-[14px] object-cover"
                        >
                        <div id="wa-workflow-caption" class="mt-3 rounded-xl border border-brand-mint-badge bg-brand-mint px-4 py-3 text-xs font-medium text-brand-navy">
                            Instant Welcome Replies &mdash; Greet new contacts immediately and guide them to the right option.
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
                        Everything you need to know about automating WhatsApp messages, alerts, and follow-ups on 247Marketing.
                    </p>
                </div>

                <div class="lg:col-span-8 space-y-3" data-aos="fade-left" data-aos-delay="60">
                    @foreach ([
                        [
                            'q' => 'What can I automate with WhatsApp Automation?',
                            'a' => 'You can automate welcome messages, keyword-based replies, appointment reminders, order updates, payment alerts, and multi-step follow-up sequences.',
                        ],
                        [
                            'q' => 'Can automated messages run 24/7?',
                            'a' => 'Yes. Once activated, your WhatsApp automation rules run continuously so customers receive instant replies and updates at any hour.',
                        ],
                        [
                            'q' => 'Do automated alerts use approved WhatsApp templates?',
                            'a' => 'Yes. Business-initiated notifications and follow-up reminders use Meta-approved templates, while replies inside the 24-hour window can use free-form or interactive messages.',
                        ],
                        [
                            'q' => 'Can an automated conversation be handed over to a human agent?',
                            'a' => 'Yes. You can configure rules to route any conversation to your Multi-Agent Inbox whenever a customer needs live assistance.',
                        ],
                        [
                            'q' => 'Can I combine WhatsApp Automation with Flow Maker and Email Automation?',
                            'a' => 'Yes. All automation modules on 247Marketing work together so you can build complete multi-step customer journeys across WhatsApp and email.',
                        ],
                    ] as $index => $faq)
                        <div class="rounded-xl border border-brand-border bg-white overflow-hidden">
                            <button
                                type="button"
                                class="wa-faq-trigger flex w-full items-center justify-between gap-4 px-5 py-4 text-left text-[15px] font-semibold text-brand-navy hover:bg-[#f8fafb] transition-colors cursor-pointer"
                                aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                            >
                                <span>{{ $faq['q'] }}</span>
                                <span class="wa-faq-badge inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full {{ $index === 0 ? 'bg-brand-dark-green text-white' : 'bg-[#e9f8ef] text-brand-dark-green' }} text-sm font-bold">
                                    {{ $index === 0 ? '−' : '+' }}
                                </span>
                            </button>
                            <div class="wa-faq-panel px-5 pb-4 text-sm leading-relaxed text-brand-navy-muted {{ $index === 0 ? '' : 'hidden' }}">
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
            const waTabs = document.querySelectorAll('.wa-workflow-tab');
            const waCaption = document.getElementById('wa-workflow-caption');

            waTabs.forEach(function (tab) {
                tab.addEventListener('click', function () {
                    waTabs.forEach(function (other) {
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

                    if (waCaption) {
                        waCaption.textContent = tab.getAttribute('data-wa-caption') || '';
                    }
                });
            });

            document.querySelectorAll('.wa-faq-trigger').forEach(function (button) {
                button.addEventListener('click', function () {
                    const expanded = button.getAttribute('aria-expanded') === 'true';
                    const panel = button.nextElementSibling;
                    const badge = button.querySelector('.wa-faq-badge');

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
