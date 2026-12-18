@extends('layouts.app')

@section('title', 'Retail Solutions - 247Marketing')

@section('content')
    {{-- Hero Banner --}}
    <section class="help-hero-bg -mt-20 pt-36 pb-14 sm:pt-40 sm:pb-16">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                {{-- Left Hero Copy --}}
                <div class="lg:col-span-6" data-aos="fade-right">
                    <h1 class="text-3xl sm:text-4xl lg:text-[44px] font-bold leading-[1.15] tracking-tight text-brand-navy">
                        Boost <span class="text-brand-dark-green">Retail Sales</span> with<br>
                        247Marketing WhatsApp<br>
                        Automation
                    </h1>
                    <p class="mt-4 max-w-xl text-sm sm:text-[15px] leading-relaxed text-brand-navy-muted">
                        Automate product recommendations, order alerts, and cart recovery on WhatsApp to turn one-time shoppers into loyal repeat buyers.
                    </p>

                    <ul class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach ([
                            'Abandoned Cart Recovery',
                            'Order & Delivery Alerts',
                            'Product Catalog Sharing',
                            'Customer Support',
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
                            src="{{ asset('assets/solutions/retail/hero-retail.jpg') }}"
                            alt="Retail store owner managing WhatsApp customer orders and catalog"
                            class="w-full h-65 sm:h-80 lg:h-85 rounded-[14px] object-cover object-top"
                        >
                    </div>
                </div>
            </div>

            {{-- 4 KPI Metric Cards --}}
            <div class="mt-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4" data-aos="fade-up" data-aos-delay="150">
                @foreach ([
                    ['value' => '74%', 'label' => 'Customer Engagement', 'badge' => 'Verified'],
                    ['value' => '2.1x', 'label' => 'Repeat Purchases', 'badge' => 'Retention'],
                    ['value' => '62%', 'label' => 'Faster Response Time', 'badge' => 'Automation'],
                    ['value' => '3.8x', 'label' => 'Campaign Conversions', 'badge' => 'ROI'],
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

    {{-- Section 2: Turn Every Customer Interaction Into a Shopping Opportunity --}}
    <section class="bg-white py-14 sm:py-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-xl mb-10" data-aos="fade-up">
                <h2 class="text-2xl sm:text-3xl lg:text-[36px] font-bold leading-tight tracking-tight text-brand-navy">
                    Turn Every Customer Interaction Into a Shopping Opportunity
                </h2>
            </div>

            <div class="space-y-6">
                {{-- Row 1: Image Left, Content Right --}}
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch" data-aos="fade-up">
                    <div class="lg:col-span-6 relative overflow-hidden rounded-[20px] border border-brand-border min-h-67.5 sm:min-h-75">
                        <img
                            src="{{ asset('assets/solutions/retail/product-discovery.jpg') }}"
                            alt="Share New Arrivals and Instant Offers on WhatsApp"
                            class="h-full w-full object-cover object-top"
                        >
                        <div class="absolute bottom-3.5 left-3.5 right-3.5 rounded-xl bg-white/95 backdrop-blur-sm px-4 py-2.5 text-xs font-semibold text-brand-navy shadow-sm">
                            Share New Arrivals &amp; Instant Offers on WhatsApp
                        </div>
                    </div>

                    <div class="lg:col-span-6 rounded-[20px] border border-brand-mint-badge bg-brand-mint p-6 sm:p-8 flex flex-col justify-center">
                        <span class="text-[11px] font-bold uppercase tracking-[0.08em] text-brand-dark-green">
                            01. Product Discovery &amp; Sales
                        </span>
                        <h3 class="mt-2 text-xl sm:text-2xl font-bold text-brand-navy">
                            Showcase Products That Customers Love
                        </h3>
                        <p class="mt-2 text-sm leading-relaxed text-brand-navy-muted">
                            Share product catalogs, collections and special offers directly on WhatsApp to drive faster buying decisions.
                        </p>
                        <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div class="rounded-xl border border-brand-border bg-white p-4">
                                <h4 class="text-sm font-bold text-brand-navy">Product Catalogs</h4>
                                <p class="mt-1 text-xs leading-relaxed text-brand-navy-muted">
                                    Share curated collections and product cards inside WhatsApp chat.
                                </p>
                            </div>
                            <div class="rounded-xl border border-brand-border bg-white p-4">
                                <h4 class="text-sm font-bold text-brand-navy">Promotional Campaigns</h4>
                                <p class="mt-1 text-xs leading-relaxed text-brand-navy-muted">
                                    Send flash sale alerts, seasonal discounts, and restock notifications.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Row 2: Content Left, Image Right --}}
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch" data-aos="fade-up">
                    <div class="lg:col-span-6 order-2 lg:order-1 rounded-[20px] border border-brand-mint-badge bg-brand-mint p-6 sm:p-8 flex flex-col justify-center">
                        <span class="text-[11px] font-bold uppercase tracking-[0.08em] text-brand-dark-green">
                            02. Order &amp; Delivery Updates
                        </span>
                        <h3 class="mt-2 text-xl sm:text-2xl font-bold text-brand-navy">
                            Keep Customers Updated at Every Step
                        </h3>
                        <p class="mt-2 text-sm leading-relaxed text-brand-navy-muted">
                            Automate order confirmations, shipping alerts, and delivery notifications directly through WhatsApp.
                        </p>
                        <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div class="rounded-xl border border-brand-border bg-white p-4">
                                <h4 class="text-sm font-bold text-brand-navy">Order Confirmations</h4>
                                <p class="mt-1 text-xs leading-relaxed text-brand-navy-muted">
                                    Send instant order receipts and COD verification prompts.
                                </p>
                            </div>
                            <div class="rounded-xl border border-brand-border bg-white p-4">
                                <h4 class="text-sm font-bold text-brand-navy">Delivery Notifications</h4>
                                <p class="mt-1 text-xs leading-relaxed text-brand-navy-muted">
                                    Share real-time dispatch and live tracking updates automatically.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-6 order-1 lg:order-2 relative overflow-hidden rounded-[20px] border border-brand-border min-h-67.5 sm:min-h-75">
                        <img
                            src="{{ asset('assets/solutions/retail/order-updates.jpg') }}"
                            alt="Automated Order Confirmations and Live Delivery Tracking"
                            class="h-full w-full object-cover object-top"
                        >
                        <div class="absolute bottom-3.5 left-3.5 right-3.5 rounded-xl bg-white/95 backdrop-blur-sm px-4 py-2.5 text-xs font-semibold text-brand-navy shadow-sm">
                            Automated Order Confirmations &amp; Live Delivery Tracking
                        </div>
                    </div>
                </div>

                {{-- Row 3: Image Left, Content Right --}}
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch" data-aos="fade-up">
                    <div class="lg:col-span-6 relative overflow-hidden rounded-[20px] border border-brand-border min-h-67.5 sm:min-h-75">
                        <img
                            src="{{ asset('assets/solutions/retail/customer-experience.jpg') }}"
                            alt="Instant Size, Stock and Return Support on WhatsApp"
                            class="h-full w-full object-cover object-top"
                        >
                        <div class="absolute bottom-3.5 left-3.5 right-3.5 rounded-xl bg-white/95 backdrop-blur-sm px-4 py-2.5 text-xs font-semibold text-brand-navy shadow-sm">
                            Instant Size, Stock &amp; Return Support on WhatsApp
                        </div>
                    </div>

                    <div class="lg:col-span-6 rounded-[20px] border border-brand-mint-badge bg-brand-mint p-6 sm:p-8 flex flex-col justify-center">
                        <span class="text-[11px] font-bold uppercase tracking-[0.08em] text-brand-dark-green">
                            03. Customer Experience
                        </span>
                        <h3 class="mt-2 text-xl sm:text-2xl font-bold text-brand-navy">
                            Build Stronger Relationships with Shoppers
                        </h3>
                        <p class="mt-2 text-sm leading-relaxed text-brand-navy-muted">
                            Assist customers with product questions, sizing help, and after-sales support inside one WhatsApp thread.
                        </p>
                        <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div class="rounded-xl border border-brand-border bg-white p-4">
                                <h4 class="text-sm font-bold text-brand-navy">Personalized Recommendations</h4>
                                <p class="mt-1 text-xs leading-relaxed text-brand-navy-muted">
                                    Suggest matching items and bestsellers based on buyer intent.
                                </p>
                            </div>
                            <div class="rounded-xl border border-brand-border bg-white p-4">
                                <h4 class="text-sm font-bold text-brand-navy">In-Store &amp; Post-Purchase Help</h4>
                                <p class="mt-1 text-xs leading-relaxed text-brand-navy-muted">
                                    Answer return, exchange, and store availability queries instantly.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Row 4: Content Left, Image Right --}}
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch" data-aos="fade-up">
                    <div class="lg:col-span-6 order-2 lg:order-1 rounded-[20px] border border-brand-mint-badge bg-brand-mint p-6 sm:p-8 flex flex-col justify-center">
                        <span class="text-[11px] font-bold uppercase tracking-[0.08em] text-brand-dark-green">
                            04. Retention &amp; Loyalty
                        </span>
                        <h3 class="mt-2 text-xl sm:text-2xl font-bold text-brand-navy">
                            Turn First-Time Buyers into Loyal Customers
                        </h3>
                        <p class="mt-2 text-sm leading-relaxed text-brand-navy-muted">
                            Re-engage past shoppers with targeted offers, VIP previews, and automated feedback requests.
                        </p>
                        <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div class="rounded-xl border border-brand-border bg-white p-4">
                                <h4 class="text-sm font-bold text-brand-navy">Repeat Purchase Campaigns</h4>
                                <p class="mt-1 text-xs leading-relaxed text-brand-navy-muted">
                                    Re-engage customers with replenishment and festive collection alerts.
                                </p>
                            </div>
                            <div class="rounded-xl border border-brand-border bg-white p-4">
                                <h4 class="text-sm font-bold text-brand-navy">Feedback &amp; Reviews</h4>
                                <p class="mt-1 text-xs leading-relaxed text-brand-navy-muted">
                                    Collect post-delivery ratings and product reviews effortlessly.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-6 order-1 lg:order-2 relative overflow-hidden rounded-[20px] border border-brand-border min-h-67.5 sm:min-h-75">
                        <img
                            src="{{ asset('assets/solutions/retail/retention-loyalty.jpg') }}"
                            alt="VIP Previews, Festive Drops and Repeat Purchase Reminders"
                            class="h-full w-full object-cover object-top"
                        >
                        <div class="absolute bottom-3.5 left-3.5 right-3.5 rounded-xl bg-white/95 backdrop-blur-sm px-4 py-2.5 text-xs font-semibold text-brand-navy shadow-sm">
                            VIP Previews, Festive Drops &amp; Repeat Purchase Reminders
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Section 3: Powerful WhatsApp Features for Retail Brands --}}
    <section class="bg-[#f8fafb] py-14 sm:py-20 border-y border-brand-border">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mb-10" data-aos="fade-up">
                <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-brand-navy">
                    Powerful WhatsApp Features for Retail Brands
                </h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach ([
                    [
                        'title' => 'Click-to-WhatsApp Ads',
                        'desc' => 'Turn interested shoppers into direct WhatsApp conversations.',
                        'icon' => 'SVG.svg',
                    ],
                    [
                        'title' => 'Campaigns',
                        'desc' => 'Promote seasonal collections, flash sales, and new arrivals.',
                        'icon' => 'uix-sharp_campaign.svg',
                    ],
                    [
                        'title' => 'Drip Marketing',
                        'desc' => 'Nurture shoppers with automated follow-ups and cart reminders.',
                        'icon' => 'hugeicons_ai-auto-rotate.svg',
                    ],
                    [
                        'title' => 'WhatsApp Flows',
                        'desc' => 'Collect sizing, address, and order details via interactive forms.',
                        'icon' => 'flow.svg',
                    ],
                    [
                        'title' => 'AI Chatbot',
                        'desc' => 'Answer product, shipping, and return questions automatically.',
                        'icon' => 'eos-icons_ai.svg',
                    ],
                    [
                        'title' => 'Shared Team Inbox',
                        'desc' => 'Let sales and support teams manage shopper chats together.',
                        'icon' => 'akar-icons_people-group.svg',
                    ],
                ] as $index => $feature)
                    <div
                        class="group rounded-2xl border border-brand-border bg-white p-6 transition-all duration-200 hover:-translate-y-0.5 hover:border-brand-green hover:bg-brand-mint/50 hover:shadow-[0_12px_30px_rgba(0,59,82,0.06)]"
                        data-aos="fade-up"
                        data-aos-delay="{{ ($index % 3) * 80 }}"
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

    {{-- Section 4: Ready-to-Use Retail Bots --}}
    <section class="bg-white py-14 sm:py-20 overflow-hidden">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mb-10" data-aos="fade-up">
                <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-brand-navy">
                    Ready-to-Use Retail Bots
                </h2>
                <p class="mt-2 text-sm sm:text-[15px] leading-relaxed text-brand-navy-muted">
                    Start automating shopper interactions with pre-built WhatsApp bot concepts designed for retail brands.
                </p>
            </div>

            @php
                $retailBots = [
                    [
                        'badge' => 'Product Discovery',
                        'image' => asset('assets/solutions/retail/bot-product-recommendation.png'),
                        'title' => 'Product Recommendation Bot',
                        'desc' => 'Suggest curated products and collections based on shopper preferences.',
                    ],
                    [
                        'badge' => 'Order Tracking',
                        'image' => asset('assets/solutions/retail/bot-order-tracking.png'),
                        'title' => 'Order Tracking Bot',
                        'desc' => 'Provide instant order status, dispatch updates, and delivery tracking.',
                    ],
                    [
                        'badge' => 'Cart & Checkout',
                        'image' => asset('assets/solutions/retail/bot-abandoned-cart.png'),
                        'title' => 'Abandoned Cart Bot',
                        'desc' => 'Recover dropped checkouts with timely reminders and quick checkout links.',
                    ],
                ];
            @endphp

            <div class="solution-bots-slider -mx-3" data-aos="fade-up" data-aos-delay="80">
                @foreach (array_merge($retailBots, $retailBots) as $bot)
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
