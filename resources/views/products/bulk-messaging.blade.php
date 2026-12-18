@extends('layouts.app')

@section('title', 'Bulk Messaging - Reach More Customers with WhatsApp Campaigns | 247Marketing')

@section('content')
    {{-- Section 1: Hero Banner --}}
    <section class="help-hero-bg -mt-20 pt-36 pb-14 sm:pt-40 sm:pb-16">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                {{-- Left Hero Copy --}}
                <div class="lg:col-span-6" data-aos="fade-right">
                    <span class="inline-block rounded-full border border-[#ccefd9] bg-[#e9f8ef] px-3 py-1 text-[11px] font-bold uppercase tracking-[0.06em] text-brand-dark-green">
                        Bulk Messaging
                    </span>
                    <h1 class="mt-3 text-3xl sm:text-4xl lg:text-[44px] font-bold leading-[1.15] tracking-tight text-brand-navy">
                        Reach More Customers<br>
                        with <span class="text-brand-dark-green">WhatsApp Campaigns.</span>
                    </h1>
                    <p class="mt-4 max-w-xl text-sm sm:text-[15px] leading-relaxed text-brand-navy-muted">
                        Share product updates, special offers and important announcements with your audience. Create personalized WhatsApp campaigns and manage your business communication from one place.
                    </p>

                    <ul class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach ([
                            'Personalized Bulk Campaigns',
                            'Approved Message Templates',
                            'Scheduled Campaigns',
                            'Campaign Performance Reports',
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
                            src="{{ asset('assets/products/bulk-messaging/hero-bulk-messaging.jpg') }}"
                            alt="Team managing WhatsApp bulk messaging campaigns on 247Marketing"
                            class="w-full h-65 sm:h-80 lg:h-85 rounded-[14px] object-cover"
                        >
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Section 2: More Than Just Sending Messages in Bulk --}}
    <section class="bg-white py-14 sm:py-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-6" data-aos="fade-right">
                    <img
                        src="{{ asset('assets/products/bulk-messaging/more-than-bulk-collage.png') }}"
                        alt="Team organizing contacts and planning WhatsApp campaigns"
                        class="w-full h-auto"
                    >
                </div>

                <div class="lg:col-span-6 space-y-4" data-aos="fade-left" data-aos-delay="80">
                    <h2 class="text-2xl sm:text-3xl font-bold leading-tight tracking-tight text-brand-navy">
                        More Than Just Sending Messages in Bulk
                    </h2>
                    <p class="text-base font-semibold text-brand-navy">
                        Make every campaign feel relevant to the people receiving it.
                    </p>
                    <p class="text-sm sm:text-[15px] leading-relaxed text-brand-navy-muted">
                        Organize your contacts, personalize your messages and share useful updates that encourage customers to respond.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Section 3: Launch Your WhatsApp Campaign in Three Simple Steps --}}
    <section class="bg-[#e9f8ef]/65 py-14 sm:py-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-xl text-center mb-10" data-aos="fade-up">
                <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-brand-navy">
                    Launch Your WhatsApp Campaign in Three Simple Steps
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                @foreach ([
                    [
                        'step' => 'Step 01',
                        'title' => 'Choose Your Audience',
                        'desc' => 'Select or upload the contacts you want to reach.',
                    ],
                    [
                        'step' => 'Step 02',
                        'title' => 'Create Your Message',
                        'desc' => 'Choose an approved template and personalize it with your campaign content.',
                    ],
                    [
                        'step' => 'Step 03',
                        'title' => 'Send and Track',
                        'desc' => 'Launch your campaign and monitor its delivery and engagement.',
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

    {{-- Section 4: Everything You Need to Run Better Campaigns --}}
    <section class="bg-white py-14 sm:py-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-xl text-center mb-10" data-aos="fade-up">
                <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-brand-navy">
                    Everything You Need to Run Better Campaigns
                </h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach ([
                    [
                        'num' => '01',
                        'title' => 'Personalized Messages',
                        'desc' => 'Add customer details to make your communication more relevant.',
                        'icon' => 'boxicons_message-circle-dots.svg',
                    ],
                    [
                        'num' => '02',
                        'title' => 'Template Management',
                        'desc' => 'Organize and use your approved WhatsApp message templates.',
                        'icon' => 'bx_collection.svg',
                    ],
                    [
                        'num' => '03',
                        'title' => 'Campaign Scheduling',
                        'desc' => 'Plan campaigns around important dates and business activities.',
                        'icon' => 'andrsrxn_flow-x.svg',
                    ],
                    [
                        'num' => '04',
                        'title' => 'Rich Media Messaging',
                        'desc' => 'Share supported images, videos, documents and interactive content.',
                        'icon' => 'mdi_gate-xor.svg',
                    ],
                    [
                        'num' => '05',
                        'title' => 'Contact Segmentation',
                        'desc' => 'Organize your audience for more relevant communication.',
                        'icon' => 'fluent-mdl2_follow-user.svg',
                    ],
                    [
                        'num' => '06',
                        'title' => 'Campaign Reports',
                        'desc' => 'Monitor delivery and available engagement information.',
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
                                src="{{ asset('assets/products/bulk-messaging/icons/' . $card['icon']) }}"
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

    {{-- Section 5: Make Every Campaign Count --}}
    <section class="bg-[#f8fafb] py-14 sm:py-20 border-y border-brand-border">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-xl text-center mb-10" data-aos="fade-up">
                <span class="inline-block rounded-full border border-[#ccefd9] bg-[#e9f8ef] px-3 py-1 text-[11px] font-bold uppercase tracking-[0.06em] text-brand-dark-green">
                    What You Can Do
                </span>
                <h2 class="mt-3 text-2xl sm:text-3xl font-bold tracking-tight text-brand-navy">
                    Make Every Campaign Count
                </h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                {{-- Left Interactive List --}}
                <div class="lg:col-span-6 space-y-3" data-aos="fade-right">
                    @foreach ([
                        [
                            'title' => 'Product Launches',
                            'desc' => 'Introduce new products and collections to your customers.',
                            'caption' => 'Product Launches — Introduce new products and collections to your customers.',
                            'active' => true,
                        ],
                        [
                            'title' => 'Offers & Discounts',
                            'desc' => 'Share seasonal deals and promotional updates.',
                            'caption' => 'Offers & Discounts — Share seasonal deals and promotional updates.',
                            'active' => false,
                        ],
                        [
                            'title' => 'Event Invitations',
                            'desc' => 'Inform customers about upcoming events and special occasions.',
                            'caption' => 'Event Invitations — Inform customers about upcoming events and special occasions.',
                            'active' => false,
                        ],
                        [
                            'title' => 'Order & Payment Updates',
                            'desc' => 'Share important transactional information.',
                            'caption' => 'Order & Payment Updates — Share important transactional information.',
                            'active' => false,
                        ],
                        [
                            'title' => 'Customer Re-engagement',
                            'desc' => 'Reach out to existing customers with relevant updates and offers.',
                            'caption' => 'Customer Re-engagement — Reach out to existing customers with relevant updates and offers.',
                            'active' => false,
                        ],
                    ] as $index => $campaign)
                        <button
                            type="button"
                            data-campaign-caption="{{ $campaign['caption'] }}"
                            aria-pressed="{{ $campaign['active'] ? 'true' : 'false' }}"
                            class="bulk-campaign-tab flex w-full items-start gap-3.5 rounded-2xl border {{ $campaign['active'] ? 'border-[#b7e4c7] bg-[#e9f8ef]' : 'border-brand-border bg-white hover:border-[#b7e4c7]' }} p-4 text-left transition-all cursor-pointer"
                        >
                            <span class="mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-md {{ $campaign['active'] ? 'bg-brand-dark-green text-white' : 'bg-[#e9f8ef] text-brand-dark-green' }} text-xs font-bold">
                                {{ sprintf('%02d', $index + 1) }}
                            </span>
                            <div>
                                <p class="text-sm font-bold text-brand-navy">{{ $campaign['title'] }}</p>
                                <p class="mt-0.5 text-xs leading-relaxed text-brand-navy-muted">{{ $campaign['desc'] }}</p>
                            </div>
                        </button>
                    @endforeach
                </div>

                {{-- Right Preview Card --}}
                <div class="lg:col-span-6" data-aos="fade-left" data-aos-delay="80">
                    <div class="rounded-[20px] border border-brand-border bg-white p-4 shadow-[0_14px_36px_rgba(0,59,82,0.06)]">
                        <img
                            src="{{ asset('assets/products/bulk-messaging/campaign-count.png') }}"
                            alt="Team launching WhatsApp bulk campaigns on 247Marketing"
                            class="w-full h-65 sm:h-77.5 rounded-[14px] object-cover"
                        >
                        <div id="bulk-campaign-caption" class="mt-3 rounded-xl border border-brand-mint-badge bg-brand-mint px-4 py-3 text-xs font-medium text-brand-navy">
                            Product Launches &mdash; Introduce new products and collections to your customers.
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
                        Everything you need to know about running WhatsApp Bulk Messaging campaigns on 247Marketing.
                    </p>
                </div>

                <div class="lg:col-span-8 space-y-3" data-aos="fade-left" data-aos-delay="60">
                    @foreach ([
                        [
                            'q' => 'How do WhatsApp bulk campaigns work?',
                            'a' => 'Select your audience, pick an approved WhatsApp template, personalize the message, and send or schedule your campaign from one place.',
                        ],
                        [
                            'q' => 'Do I need approved message templates?',
                            'a' => 'Yes. Business-initiated WhatsApp campaigns use Meta-approved message templates to keep delivery reliable and compliant.',
                        ],
                        [
                            'q' => 'Can I personalize messages for each customer?',
                            'a' => 'Yes. You can insert customer fields such as names, order details, or custom attributes into your campaign templates.',
                        ],
                        [
                            'q' => 'Can I schedule campaigns in advance?',
                            'a' => 'Yes. You can schedule your WhatsApp campaigns for specific dates and times to match product launches, offers, or events.',
                        ],
                        [
                            'q' => 'Can I track campaign delivery and engagement?',
                            'a' => 'Yes. Campaign reports let you monitor sent, delivered, read, and engagement metrics from your dashboard.',
                        ],
                    ] as $index => $faq)
                        <div class="rounded-xl border border-brand-border bg-white overflow-hidden">
                            <button
                                type="button"
                                class="bulk-faq-trigger flex w-full items-center justify-between gap-4 px-5 py-4 text-left text-[15px] font-semibold text-brand-navy hover:bg-[#f8fafb] transition-colors cursor-pointer"
                                aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                            >
                                <span>{{ $faq['q'] }}</span>
                                <span class="bulk-faq-badge inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full {{ $index === 0 ? 'bg-brand-dark-green text-white' : 'bg-[#e9f8ef] text-brand-dark-green' }} text-sm font-bold">
                                    {{ $index === 0 ? '−' : '+' }}
                                </span>
                            </button>
                            <div class="bulk-faq-panel px-5 pb-4 text-sm leading-relaxed text-brand-navy-muted {{ $index === 0 ? '' : 'hidden' }}">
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
            const campaignTabs = document.querySelectorAll('.bulk-campaign-tab');
            const campaignCaption = document.getElementById('bulk-campaign-caption');

            campaignTabs.forEach(function (tab) {
                tab.addEventListener('click', function () {
                    campaignTabs.forEach(function (other) {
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

                    if (campaignCaption) {
                        campaignCaption.textContent = tab.getAttribute('data-campaign-caption') || '';
                    }
                });
            });

            document.querySelectorAll('.bulk-faq-trigger').forEach(function (button) {
                button.addEventListener('click', function () {
                    const expanded = button.getAttribute('aria-expanded') === 'true';
                    const panel = button.nextElementSibling;
                    const badge = button.querySelector('.bulk-faq-badge');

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
