@extends('layouts.app')

@section('title', 'Travel & Hospitality Solutions - 247Marketing')

@section('content')
    {{-- Hero Banner --}}
    <section class="help-hero-bg -mt-20 pt-36 pb-14 sm:pt-40 sm:pb-16">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                {{-- Left Hero Copy --}}
                <div class="lg:col-span-6" data-aos="fade-right">
                    <h1 class="text-3xl sm:text-4xl lg:text-[44px] font-bold leading-[1.15] tracking-tight text-brand-navy">
                        Boost travel bookings by <span class="text-brand-dark-green">76%</span> with 24x7Marketing<br>
                        WhatsApp Automation
                    </h1>
                    <p class="mt-4 max-w-xl text-sm sm:text-[15px] leading-relaxed text-brand-navy-muted">
                        Turn travel inquiries into confirmed bookings with instant itinerary sharing, automated trip updates, and 24/7 WhatsApp concierge support.
                    </p>

                    <ul class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach ([
                            'Automated Travel Enquiries',
                            'WhatsApp Booking Updates',
                            'Instant Itinerary Sharing',
                            '24/7 Travel Support',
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
                        <a href="{{ route('contact.show') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-dark-green px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-[#056d39] transition-colors">
                            Start Free Trial &rarr;
                        </a>
                        <a href="{{ route('contact.show') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-brand-border bg-white px-5 py-3 text-sm font-semibold text-brand-navy hover:border-brand-dark-green hover:text-brand-dark-green transition-colors">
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
                            src="{{ asset('assets/solutions/travel/hero-travel.jpg') }}"
                            alt="Travel advisor managing WhatsApp bookings and itineraries"
                            class="w-full h-65 sm:h-80 lg:h-85 rounded-[14px] object-cover object-top"
                        >
                    </div>
                </div>
            </div>

            {{-- 3 KPI Metric Cards --}}
            <div class="mt-10 grid grid-cols-1 sm:grid-cols-3 gap-4" data-aos="fade-up" data-aos-delay="150">
                @foreach ([
                    ['value' => '63%', 'label' => 'Booking Inquiries', 'badge' => 'Verified'],
                    ['value' => '43%', 'label' => 'Conversions Boost', 'badge' => 'Travel Leads'],
                    ['value' => '65%', 'label' => 'Traveler Retention', 'badge' => '6 Months'],
                ] as $stat)
                    <div class="flex items-center justify-between gap-3 rounded-2xl border border-brand-border bg-white p-5 shadow-[0_6px_20px_rgba(0,59,82,0.04)]">
                        <div>
                            <p class="text-2xl sm:text-[28px] font-extrabold tracking-tight text-brand-navy">
                                {{ $stat['value'] }}
                            </p>
                            <p class="mt-0.5 text-xs font-medium text-brand-navy-muted">
                                {{ $stat['label'] }}
                            </p>
                        </div>
                        <span class="shrink-0 rounded-full border border-[#ccefd9] bg-[#e9f8ef] px-2.5 py-1 text-[11px] font-semibold text-brand-dark-green">
                            {{ $stat['badge'] }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Section 2: Guide travelers from inspiration to return flight --}}
    <section class="bg-white py-14 sm:py-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-xl mb-10" data-aos="fade-up">
                <h2 class="text-2xl sm:text-3xl lg:text-[36px] font-bold leading-tight tracking-tight text-brand-navy">
                    Guide travelers from inspiration to return flight
                </h2>
            </div>

            <div class="space-y-6">
                {{-- Row 1: Image Left, Content Right --}}
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch" data-aos="fade-up">
                    <div class="lg:col-span-6 relative overflow-hidden rounded-[20px] border border-brand-border min-h-70 sm:min-h-80">
                        <img
                            src="{{ asset('assets/solutions/travel/discovery-booking.jpg') }}"
                            alt="Instant Holiday Quotes and Interactive Package Previews"
                            class="h-full w-full object-cover"
                        >
                        <div class="absolute bottom-3.5 left-3.5 right-3.5 rounded-xl bg-white/95 backdrop-blur-sm px-4 py-2.5 text-xs font-semibold text-brand-navy shadow-sm">
                            Instant Holiday Quotes &amp; Interactive Package Previews
                        </div>
                    </div>

                    <div class="lg:col-span-6 rounded-[20px] border border-brand-mint-badge bg-brand-mint p-6 sm:p-8 flex flex-col justify-center">
                        <span class="text-[11px] font-bold uppercase tracking-[0.08em] text-brand-dark-green">
                            01. Discovery &amp; Booking
                        </span>
                        <h3 class="mt-2 text-xl sm:text-2xl font-bold text-brand-navy">
                            Craft memorable journeys &amp; delight travelers minus the complexity
                        </h3>
                        <p class="mt-2 text-sm leading-relaxed text-brand-navy-muted">
                            Assist holidaymakers from initial destination discovery to instant package booking on WhatsApp.
                        </p>
                        <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div class="rounded-xl border border-brand-border bg-white p-3.5">
                                <h4 class="text-xs sm:text-sm font-bold text-brand-navy">Visual Itinerary Catalogs</h4>
                                <p class="mt-1 text-xs leading-relaxed text-brand-navy-muted">
                                    Share curated holiday packages with photos and pricing in chat.
                                </p>
                            </div>
                            <div class="rounded-xl border border-brand-border bg-white p-3.5">
                                <h4 class="text-xs sm:text-sm font-bold text-brand-navy">Instant Quote &amp; Availability</h4>
                                <p class="mt-1 text-xs leading-relaxed text-brand-navy-muted">
                                    Respond automatically with custom trip dates and pricing tiers.
                                </p>
                            </div>
                            <div class="rounded-xl border border-brand-border bg-white p-3.5">
                                <h4 class="text-xs sm:text-sm font-bold text-brand-navy">Multi-Language Support</h4>
                                <p class="mt-1 text-xs leading-relaxed text-brand-navy-muted">
                                    Guide international and domestic travelers in their preferred language.
                                </p>
                            </div>
                            <div class="rounded-xl border border-brand-border bg-white p-3.5">
                                <h4 class="text-xs sm:text-sm font-bold text-brand-navy">One-Tap Package Booking</h4>
                                <p class="mt-1 text-xs leading-relaxed text-brand-navy-muted">
                                    Collect traveler details and payment links directly inside WhatsApp.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Row 2: Content Left, Image Right --}}
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch" data-aos="fade-up">
                    <div class="lg:col-span-6 order-2 lg:order-1 rounded-[20px] border border-brand-mint-badge bg-brand-mint p-6 sm:p-8 flex flex-col justify-center">
                        <span class="text-[11px] font-bold uppercase tracking-[0.08em] text-brand-dark-green">
                            02. 24/7 Traveler Support
                        </span>
                        <h3 class="mt-2 text-xl sm:text-2xl font-bold text-brand-navy">
                            Support travelers every mile &amp; make planning effortless
                        </h3>
                        <p class="mt-2 text-sm leading-relaxed text-brand-navy-muted">
                            Deliver boarding alerts, visa checklists, and 24/7 emergency concierge assistance right in chat.
                        </p>
                        <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div class="rounded-xl border border-brand-border bg-white p-3.5">
                                <h4 class="text-xs sm:text-sm font-bold text-brand-navy">Live Flight &amp; Weather Alerts</h4>
                                <p class="mt-1 text-xs leading-relaxed text-brand-navy-muted">
                                    Send real-time gate changes, delays, and departure reminders.
                                </p>
                            </div>
                            <div class="rounded-xl border border-brand-border bg-white p-3.5">
                                <h4 class="text-xs sm:text-sm font-bold text-brand-navy">Digital Visa Checklists</h4>
                                <p class="mt-1 text-xs leading-relaxed text-brand-navy-muted">
                                    Deliver document checklists and downloadable travel PDFs.
                                </p>
                            </div>
                            <div class="rounded-xl border border-brand-border bg-white p-3.5">
                                <h4 class="text-xs sm:text-sm font-bold text-brand-navy">Local Transport &amp; Pickup</h4>
                                <p class="mt-1 text-xs leading-relaxed text-brand-navy-muted">
                                    Share driver contact info, cab numbers, and pickup pins.
                                </p>
                            </div>
                            <div class="rounded-xl border border-brand-border bg-white p-3.5">
                                <h4 class="text-xs sm:text-sm font-bold text-brand-navy">24/7 Emergency Concierge</h4>
                                <p class="mt-1 text-xs leading-relaxed text-brand-navy-muted">
                                    Route urgent traveler queries to on-duty support agents instantly.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-6 order-1 lg:order-2 relative overflow-hidden rounded-[20px] border border-brand-border min-h-70 sm:min-h-80">
                        <img
                            src="{{ asset('assets/solutions/travel/traveler-support.jpg') }}"
                            alt="24/7 On-Trip Concierge, Visa Checklists and Flight Alerts"
                            class="h-full w-full object-cover object-top"
                        >
                        <div class="absolute bottom-3.5 left-3.5 right-3.5 rounded-xl bg-white/95 backdrop-blur-sm px-4 py-2.5 text-xs font-semibold text-brand-navy shadow-sm">
                            24/7 On-Trip Concierge, Visa Checklists &amp; Flight Alerts
                        </div>
                    </div>
                </div>

                {{-- Row 3: Image Left, Content Right --}}
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch" data-aos="fade-up">
                    <div class="lg:col-span-6 relative overflow-hidden rounded-[20px] border border-brand-border min-h-70 sm:min-h-80">
                        <img
                            src="{{ asset('assets/solutions/travel/trip-planning.jpg') }}"
                            alt="Instant Confirmations, Digital Travel Vault and Alerts in One Chat"
                            class="h-full w-full object-cover"
                        >
                        <div class="absolute bottom-3.5 left-3.5 right-3.5 rounded-xl bg-white/95 backdrop-blur-sm px-4 py-2.5 text-xs font-semibold text-brand-navy shadow-sm">
                            Instant Confirmations, Digital Travel Vault &amp; Alerts in One Chat
                        </div>
                    </div>

                    <div class="lg:col-span-6 rounded-[20px] border border-brand-mint-badge bg-brand-mint p-6 sm:p-8 flex flex-col justify-center">
                        <span class="text-[11px] font-bold uppercase tracking-[0.08em] text-brand-dark-green">
                            03. Trip Planning
                        </span>
                        <h3 class="mt-2 text-xl sm:text-2xl font-bold text-brand-navy">
                            Make travel planning effortless
                        </h3>
                        <p class="mt-2 text-sm leading-relaxed text-brand-navy-muted">
                            Keep travelers organized with booking confirmations, weather forecasts, and local activity guides.
                        </p>
                        <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div class="rounded-xl border border-brand-border bg-white p-3.5">
                                <h4 class="text-xs sm:text-sm font-bold text-brand-navy">Instant Booking Confirmations</h4>
                                <p class="mt-1 text-xs leading-relaxed text-brand-navy-muted">
                                    Send hotel vouchers, PNR numbers, and booking IDs automatically.
                                </p>
                            </div>
                            <div class="rounded-xl border border-brand-border bg-white p-3.5">
                                <h4 class="text-xs sm:text-sm font-bold text-brand-navy">Digital Document Vault</h4>
                                <p class="mt-1 text-xs leading-relaxed text-brand-navy-muted">
                                    Collect passport copies, IDs, and boarding passes in one thread.
                                </p>
                            </div>
                            <div class="rounded-xl border border-brand-border bg-white p-3.5">
                                <h4 class="text-xs sm:text-sm font-bold text-brand-navy">Weather &amp; Packing Alerts</h4>
                                <p class="mt-1 text-xs leading-relaxed text-brand-navy-muted">
                                    Share destination weather updates 48 hours before departure.
                                </p>
                            </div>
                            <div class="rounded-xl border border-brand-border bg-white p-3.5">
                                <h4 class="text-xs sm:text-sm font-bold text-brand-navy">Local Recommendations</h4>
                                <p class="mt-1 text-xs leading-relaxed text-brand-navy-muted">
                                    Suggest must-visit attractions, dining spots, and day tours.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Row 4: Content Left, Image Right --}}
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch" data-aos="fade-up">
                    <div class="lg:col-span-6 order-2 lg:order-1 rounded-[20px] border border-brand-mint-badge bg-brand-mint p-6 sm:p-8 flex flex-col justify-center">
                        <span class="text-[11px] font-bold uppercase tracking-[0.08em] text-brand-dark-green">
                            04. Promotions &amp; Re-Engagement
                        </span>
                        <h3 class="mt-2 text-xl sm:text-2xl font-bold text-brand-navy">
                            Spark interest among future travelers
                        </h3>
                        <p class="mt-2 text-sm leading-relaxed text-brand-navy-muted">
                            Re-engage past travelers with seasonal getaway deals, early-bird discounts, and curated packages.
                        </p>
                        <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div class="rounded-xl border border-brand-border bg-white p-3.5">
                                <h4 class="text-xs sm:text-sm font-bold text-brand-navy">Personalized Getaway Deals</h4>
                                <p class="mt-1 text-xs leading-relaxed text-brand-navy-muted">
                                    Broadcast tailored domestic and international holiday offers.
                                </p>
                            </div>
                            <div class="rounded-xl border border-brand-border bg-white p-3.5">
                                <h4 class="text-xs sm:text-sm font-bold text-brand-navy">Time-Sensitive Flash Drops</h4>
                                <p class="mt-1 text-xs leading-relaxed text-brand-navy-muted">
                                    Fill last-minute seats and long-weekend inventory quickly.
                                </p>
                            </div>
                            <div class="rounded-xl border border-brand-border bg-white p-3.5">
                                <h4 class="text-xs sm:text-sm font-bold text-brand-navy">Group &amp; Honeymoon Offers</h4>
                                <p class="mt-1 text-xs leading-relaxed text-brand-navy-muted">
                                    Segment travelers by interest for higher repeat bookings.
                                </p>
                            </div>
                            <div class="rounded-xl border border-brand-border bg-white p-3.5">
                                <h4 class="text-xs sm:text-sm font-bold text-brand-navy">Direct Click-to-Book</h4>
                                <p class="mt-1 text-xs leading-relaxed text-brand-navy-muted">
                                    Connect promotional broadcasts directly to your booking bot.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-6 order-1 lg:order-2 relative overflow-hidden rounded-[20px] border border-brand-border min-h-70 sm:min-h-80">
                        <img
                            src="{{ asset('assets/solutions/travel/travel-promotions.jpg') }}"
                            alt="Targeted Holiday Campaigns and Seasonal Escape Drops"
                            class="h-full w-full object-cover object-top"
                        >
                        <div class="absolute bottom-3.5 left-3.5 right-3.5 rounded-xl bg-white/95 backdrop-blur-sm px-4 py-2.5 text-xs font-semibold text-brand-navy shadow-sm">
                            Targeted Holiday Campaigns &amp; Seasonal Escape Drops
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Section 3: Powerful features for travel businesses --}}
    <section class="bg-[#f8fafb] py-14 sm:py-20 border-y border-brand-border">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mb-10" data-aos="fade-up">
                <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-brand-navy">
                    Powerful features for travel businesses
                </h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach ([
                    [
                        'title' => 'Click-to-WhatsApp Ads',
                        'desc' => 'Convert ad clicks directly into WhatsApp conversations. Start engaging travelers with instant package options right from your ads.',
                        'icon' => 'SVG.svg',
                        'span' => 'sm:col-span-2',
                    ],
                    [
                        'title' => 'Campaign',
                        'desc' => 'Send personalized messages to thousands of customers at once.',
                        'icon' => 'uix-sharp_campaign.svg',
                        'span' => '',
                    ],
                    [
                        'title' => 'Drip Marketing',
                        'desc' => 'Nurture leads with automated follow-ups.',
                        'icon' => 'hugeicons_ai-auto-rotate.svg',
                        'span' => '',
                    ],
                    [
                        'title' => 'Flows',
                        'desc' => 'Create custom conversation paths with a visual flow builder.',
                        'icon' => 'flow.svg',
                        'span' => '',
                    ],
                    [
                        'title' => 'Chatbot',
                        'desc' => 'Automate 24/7 replies with intelligent bots.',
                        'icon' => 'eos-icons_ai.svg',
                        'span' => '',
                    ],
                    [
                        'title' => 'Shared Team Inbox',
                        'desc' => 'Collaborate with your team seamlessly in one unified inbox.',
                        'icon' => 'akar-icons_people-group.svg',
                        'span' => '',
                    ],
                    [
                        'title' => 'AI Rewrite',
                        'desc' => 'Enhance messages with AI-powered writing suggestions.',
                        'icon' => 'eos-icons_ai.svg',
                        'span' => '',
                    ],
                ] as $index => $feature)
                    <div
                        class="group {{ $feature['span'] }} rounded-2xl border border-brand-border bg-white p-6 transition-all duration-200 hover:-translate-y-0.5 hover:border-brand-green hover:bg-brand-mint/50 hover:shadow-[0_12px_30px_rgba(0,59,82,0.06)]"
                        data-aos="fade-up"
                        data-aos-delay="{{ ($index % 4) * 70 }}"
                    >
                        <div class="mb-4 inline-flex h-10 w-10 items-center justify-center rounded-xl bg-[#e9f8ef] p-2">
                            <img
                                src="{{ asset('assets/solutions/education/icons/' . $feature['icon']) }}"
                                alt="{{ $feature['title'] }}"
                                class="h-5 w-5 object-contain"
                            >
                        </div>
                        <h3 class="text-base font-bold text-brand-navy">
                            {{ $feature['title'] }}
                        </h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-brand-navy-muted">
                            {{ $feature['desc'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Section 4: Ready-to-use bot templates --}}
    <section class="bg-white py-14 sm:py-20 overflow-hidden">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mb-10" data-aos="fade-up">
                <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-brand-navy">
                    Ready-to-use bot templates
                </h2>
                <p class="mt-2 text-sm sm:text-[15px] leading-relaxed text-brand-navy-muted">
                    Start automating traveler interactions with pre-built WhatsApp bot templates designed for travel businesses.
                </p>
            </div>

            @php
                $travelBots = [
                    [
                        'badge' => 'Transport & Rentals',
                        'image' => asset('assets/solutions/travel/bot-vehicle-rental.png'),
                        'title' => 'Local Vehicle Rental Bot',
                        'desc' => 'Help travelers find and book the perfect rental vehicle for their journey.',
                    ],
                    [
                        'badge' => 'Tours & Activities',
                        'image' => asset('assets/solutions/travel/bot-adventure-travel.png'),
                        'title' => 'Adventure Travel Bot',
                        'desc' => 'Recommend thrilling adventure packages based on traveler preferences.',
                    ],
                    [
                        'badge' => 'Travel Insights',
                        'image' => asset('assets/solutions/travel/bot-destination-reviews.png'),
                        'title' => 'Travel Destination Reviews Bot',
                        'desc' => 'Share authentic reviews and insights about popular travel destinations.',
                    ],
                ];
            @endphp

            <div class="solution-bots-slider -mx-3" data-aos="fade-up" data-aos-delay="80">
                @foreach (array_merge($travelBots, $travelBots) as $bot)
                    <div class="px-3">
                        <div class="group rounded-[18px] border border-brand-border bg-white p-5 transition-all duration-200 hover:border-brand-green hover:shadow-[0_14px_32px_rgba(0,59,82,0.06)]">
                            <span class="inline-block rounded-full bg-[#e9f8ef] px-2.5 py-0.5 text-[11px] font-semibold text-brand-dark-green">
                                {{ $bot['badge'] }}
                            </span>

                            <div class="mt-3 overflow-hidden rounded-xl border border-brand-border bg-[#f8fafb]">
                                <img
                                    src="{{ $bot['image'] }}"
                                    alt="{{ $bot['title'] }}"
                                    class="w-full h-auto object-cover"
                                >
                            </div>

                            <h3 class="mt-4 text-base font-bold text-brand-navy">
                                {{ $bot['title'] }}
                            </h3>
                            <p class="mt-1 text-xs sm:text-[13px] leading-relaxed text-brand-navy-muted">
                                {{ $bot['desc'] }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
