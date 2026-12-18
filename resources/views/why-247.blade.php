@extends('layouts.app')

@section('title', 'Why 24x7 - 247Marketing')

@section('content')
    @php
        $reasons = [
            [
                'num' => '01',
                'icon' => '1.svg',
                'title' => 'Everything in One Place',
                'desc' => 'Manage campaigns, customer conversations, contacts and automation from one platform. No need to jump between multiple tools.',
            ],
            [
                'num' => '02',
                'icon' => '2.svg',
                'title' => 'Smarter Customer Engagement',
                'desc' => 'Send personalized messages, share updates and stay connected with customers through WhatsApp.',
            ],
            [
                'num' => '03',
                'icon' => '3.svg',
                'title' => 'Less Manual Work',
                'desc' => 'Automate repetitive replies, follow-ups and customer interactions so your team can focus on what matters.',
            ],
            [
                'num' => '04',
                'icon' => '4.svg',
                'title' => 'Better Team Collaboration',
                'desc' => 'Let multiple team members manage customer conversations through a shared inbox without losing track of enquiries.',
            ],
            [
                'num' => '05',
                'icon' => '5.svg',
                'title' => 'More Organized Marketing',
                'desc' => 'Manage bulk campaigns, schedule follow-ups and organize your contacts to reach the right audience.',
            ],
            [
                'num' => '06',
                'icon' => '6.svg',
                'title' => 'Clear Campaign Insights',
                'desc' => 'Track message delivery, customer engagement and campaign performance to understand what is working.',
            ],
        ];

        $testimonials = [
            [
                'quote' => '“24x7Marketing has made customer communication much easier for our business. We can manage campaigns, send updates, and stay connected with customers from one platform.”',
                'name' => 'Karan Gohil',
                'role' => 'Marketing Manager',
                'img' => 'assets/figma/5bec2785-cb66-4601-a543-1cdd30690df8.png',
            ],
            [
                'quote' => '“The campaign management tools have simplified our marketing activities. Scheduling messages and tracking campaign performance is now much more convenient.”',
                'name' => 'Priya Faldu',
                'role' => 'Business Owner',
                'img' => 'assets/figma/5de7ff41-fe8d-46f7-9028-55b3cd0c93e3.png',
            ],
            [
                'quote' => '“Managing multiple customer conversations is much easier now. The shared inbox helps our team stay organized and respond to customer inquiries without missing important messages.”',
                'name' => 'Aarav Gohil',
                'role' => 'Customer Support Manager',
                'img' => 'assets/figma/3bcc5b2b-4c20-4b09-840a-5ae35e86a6f9.png',
            ],
            [
                'quote' => '“With automated WhatsApp follow-ups and Flow Maker, our team captures and qualifies leads 24/7 without manual effort.”',
                'name' => 'Rakshit Gadhvi',
                'role' => 'E-commerce Consultant',
                'img' => 'assets/figma/381eb758-7fb7-4dce-bc06-d23f34398521.png',
            ],
        ];
    @endphp

    {{-- Hero Banner + Top Stats Bar --}}
    <section class="help-hero-bg -mt-20 pt-36 pb-16 sm:pt-40 sm:pb-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 data-aos="fade-up" class="text-[32px] sm:text-[42px] lg:text-[46px] font-bold leading-[1.2] tracking-[-0.02em] text-[#051c22]">
                Turn WhatsApp Conversations<br class="hidden sm:inline"> into <span class="text-brand-dark-green">Business Growth.</span>
            </h1>
            <p data-aos="fade-up" data-aos-delay="60" class="mt-4 mx-auto max-w-150 text-[14.5px] sm:text-[15.5px] leading-[1.65] text-brand-navy-muted">
                Simplify customer communication with WhatsApp campaigns, smart automation and AI-powered conversations. Manage leads, engage customers and grow your business from one platform.
            </p>

            <div data-aos="fade-up" data-aos-delay="100" class="mt-7 flex flex-wrap items-center justify-center gap-3">
                <a href="{{ route('contact.show') }}" class="inline-flex items-center justify-center rounded-[10px] bg-brand-dark-green hover:bg-[#056d3a] px-5 py-2.5 text-[13px] font-semibold text-white transition-colors">
                    Book a Live Demo
                </a>
                <a href="#reasons" class="inline-flex items-center justify-center rounded-[10px] border border-brand-border bg-white hover:border-brand-green px-5 py-2.5 text-[13px] font-semibold text-brand-navy transition-colors">
                    Explore Features
                </a>
            </div>

            {{-- 4 Stat Strip --}}
            <div data-aos="fade-up" data-aos-delay="140" class="mt-12 rounded-2xl border border-brand-border bg-white shadow-[0_6px_24px_rgba(0,59,82,0.05)] grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x divide-[#e8eff2]">
                <div class="px-5 py-6 text-center">
                    <p class="text-[26px] sm:text-[30px] font-extrabold text-brand-navy leading-tight">0%</p>
                    <p class="mt-1 text-[12px] font-medium text-brand-navy-muted">Markup on Meta Rates</p>
                </div>
                <div class="px-5 py-6 text-center">
                    <p class="text-[26px] sm:text-[30px] font-extrabold text-brand-navy leading-tight">24/7</p>
                    <p class="mt-1 text-[12px] font-medium text-brand-navy-muted">Automated Customer Support</p>
                </div>
                <div class="px-5 py-6 text-center">
                    <p class="text-[26px] sm:text-[30px] font-extrabold text-brand-navy leading-tight">All-in-One</p>
                    <p class="mt-1 text-[12px] font-medium text-brand-navy-muted">Marketing &amp; Automation</p>
                </div>
                <div class="px-5 py-6 text-center">
                    <p class="text-[26px] sm:text-[30px] font-extrabold text-brand-navy leading-tight">100%</p>
                    <p class="mt-1 text-[12px] font-medium text-brand-navy-muted">Campaign Visibility</p>
                </div>
            </div>
        </div>
    </section>

    {{-- The Difference Section --}}
    <section class="py-14 sm:py-16 lg:py-20 bg-white">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-[760px] mx-auto" data-aos="fade-up">
                <span class="inline-flex items-center rounded-full bg-[#eefaf3] border border-brand-mint-badge px-3 py-1 text-[10.5px] font-bold uppercase tracking-[0.06em] text-brand-dark-green">
                    THE DIFFERENCE
                </span>
                <h2 class="mt-3.5 text-[28px] sm:text-[34px] font-extrabold leading-[1.2] tracking-[-0.4px] text-brand-navy">
                    Stop Losing Leads to Missed Messages and<br class="hidden sm:inline"> Delayed Replies
                </h2>
                <p class="mt-3 max-w-[560px] mx-auto text-[14px] leading-[1.65] text-brand-navy-muted">
                    Scattered chats and manual follow-ups make customer communication harder than it needs to be. Here's how 247Marketing brings everything together.
                </p>
            </div>

            <div class="mx-auto max-w-5xl grid grid-cols-1 lg:grid-cols-2 gap-6 mt-10" data-aos="fade-up" data-aos-delay="50">
                {{-- Without 24x7Marketing --}}
                <div class="rounded-2xl border border-brand-border bg-white p-7 shadow-[0_2px_10px_rgba(0,59,82,0.03)]">
                    <span class="inline-flex items-center rounded-md bg-[#f1f5f9] px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.06em] text-[#475569]">
                        WITHOUT 24x7MARKETING
                    </span>
                    <h3 class="mt-4 text-[18px] font-bold text-brand-navy">
                        Manual WhatsApp Management
                    </h3>
                    <ul class="mt-5 space-y-3.5 text-[13.5px] text-brand-navy-muted">
                        <li class="flex items-center gap-3">
                            <span class="inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#f1f5f9] text-[#94a3b8]">
                                <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="18" y1="6" x2="6" y2="18" />
                                    <line x1="6" y1="6" x2="18" y2="18" />
                                </svg>
                            </span>
                            <span>Customer chats spread across different phones.</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <span class="inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#f1f5f9] text-[#94a3b8]">
                                <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="18" y1="6" x2="6" y2="18" />
                                    <line x1="6" y1="6" x2="18" y2="18" />
                                </svg>
                            </span>
                            <span>Enquiries get missed when teams are busy.</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <span class="inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#f1f5f9] text-[#94a3b8]">
                                <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="18" y1="6" x2="6" y2="18" />
                                    <line x1="6" y1="6" x2="18" y2="18" />
                                </svg>
                            </span>
                            <span>Repetitive replies and follow-ups take time.</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <span class="inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#f1f5f9] text-[#94a3b8]">
                                <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="18" y1="6" x2="6" y2="18" />
                                    <line x1="6" y1="6" x2="18" y2="18" />
                                </svg>
                            </span>
                            <span>Campaign results are difficult to track in one place.</span>
                        </li>
                    </ul>
                </div>

                {{-- With 24x7 Marketing --}}
                <div class="rounded-2xl border border-brand-green/40 bg-brand-mint p-7 shadow-[0_2px_10px_rgba(0,59,82,0.03)]">
                    <span class="inline-flex items-center rounded-md bg-brand-dark-green px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.06em] text-white">
                        WITH 24x7 MARKETING
                    </span>
                    <h3 class="mt-4 text-[18px] font-bold text-brand-navy">
                        Organized, Automated Communication
                    </h3>
                    <ul class="mt-5 space-y-3.5 text-[13.5px] text-brand-navy">
                        <li class="flex items-center gap-3">
                            <span class="inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-brand-dark-green text-white">
                                <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12" />
                                </svg>
                            </span>
                            <span>Manage customer chats through a shared team inbox.</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <span class="inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-brand-dark-green text-white">
                                <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12" />
                                </svg>
                            </span>
                            <span>Respond faster with chatbots and automated replies.</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <span class="inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-brand-dark-green text-white">
                                <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12" />
                                </svg>
                            </span>
                            <span>Run targeted campaigns and automated follow-ups.</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <span class="inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-brand-dark-green text-white">
                                <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12" />
                                </svg>
                            </span>
                            <span>Track campaign activity through analytics.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- Six Reasons Businesses Choose 247Marketing --}}
    <section id="reasons" class="scroll-mt-24 py-14 sm:py-16 lg:py-20 border-t border-[#e8eff2] bg-[#f7faf9]">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-162.5 mx-auto" data-aos="fade-up">
                <h2 class="text-[28px] sm:text-[34px] font-extrabold leading-[1.2] tracking-[-0.4px] text-brand-navy">
                    Six Reasons Businesses Choose<br>247Marketing
                </h2>
                <p class="mt-3 text-[14px] leading-[1.65] text-brand-navy-muted">
                    Managing customer conversations, marketing campaigns and follow-ups can get complicated as your business grows. 247Marketing brings everything together so your team can work smarter and stay connected with customers.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 mt-10" data-aos="fade-up" data-aos-delay="50">
                @foreach ($reasons as $reason)
                    <div class="group rounded-2xl border border-brand-border bg-white p-6 transition-all duration-200 hover:border-[#86efac] hover:bg-linear-to-br hover:from-[#dbf5e7] hover:via-[#eaf9f1] hover:to-[#f5fcf8] hover:shadow-[0_10px_28px_rgba(6,130,69,0.08)]">
                        <div class="flex items-center justify-between mb-4">
                            <span class="inline-flex h-9 w-9 items-center justify-center rounded-[10px] bg-[#eefaf3] transition-colors duration-200 group-hover:bg-brand-mint-badge">
                                <img src="{{ asset('assets/why-247/' . $reason['icon']) }}" alt="{{ $reason['title'] }}" class="h-4.5 w-4.5 object-contain">
                            </span>
                            <span class="inline-flex items-center rounded-full border border-brand-border bg-[#f8fafc] px-2.5 py-0.5 text-[11px] font-bold text-brand-dark-green transition-colors duration-200 group-hover:border-brand-mint-badge group-hover:bg-white">
                                {{ $reason['num'] }}
                            </span>
                        </div>
                        <h3 class="text-[15.5px] font-bold text-brand-navy mb-1.5">
                            {{ $reason['title'] }}
                        </h3>
                        <p class="text-[13px] leading-[1.6] text-brand-navy-muted">
                            {{ $reason['desc'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Trusted by teams turning WhatsApp into growth + Bottom Stats --}}
    <section class="py-14 sm:py-16 lg:py-20 border-t border-[#e8eff2] bg-white">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-160" data-aos="fade-up">
                <h2 class="text-[28px] sm:text-[34px] font-bold leading-[1.2] tracking-[-0.02em] text-[#051c22]">
                    Trusted by teams turning WhatsApp into growth
                </h2>
                <p class="mt-2.5 text-[14px] leading-[1.6] text-brand-navy-muted">
                    See how businesses use 247Marketing to reply faster, organize team chats, and run measurable campaigns.
                </p>
            </div>

            <div class="why-testimonials-slider -mx-2.5 mt-8" data-aos="fade-up" data-aos-delay="50">
                @foreach ($testimonials as $item)
                    <div class="px-2.5">
                        <div class="flex min-h-62.5 flex-col justify-between rounded-2xl border border-brand-border bg-white p-6 shadow-[0_2px_12px_rgba(0,59,82,0.03)] transition-all duration-200 hover:border-[#bbf7d0] hover:bg-brand-mint hover:shadow-[0_8px_24px_rgba(6,130,69,0.06)]">
                            <div>
                                <div class="flex items-center gap-1 text-brand-dark-green mb-3.5" aria-label="5 out of 5 stars">
                                    @for ($i = 0; $i < 5; $i++)
                                        <svg class="h-3.5 w-3.5 fill-current" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                    @endfor
                                </div>
                                <p class="text-[13.5px] leading-[1.65] text-brand-navy-muted">
                                    {{ $item['quote'] }}
                                </p>
                            </div>

                            <div class="mt-6 pt-4 border-t border-[#e8eff2] flex items-center gap-3">
                                <img src="{{ asset($item['img']) }}" alt="{{ $item['name'] }}" class="h-10 w-10 rounded-full object-cover border border-brand-border">
                                <div>
                                    <p class="text-[13.5px] font-bold text-brand-navy">{{ $item['name'] }}</p>
                                    <p class="text-[11.5px] text-[#64748b]">{{ $item['role'] }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Bottom 4 Stat Cards --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mt-8" data-aos="fade-up" data-aos-delay="80">
                <div class="rounded-[14px] border border-brand-border bg-[#f7fbf9] p-6 text-center">
                    <p class="text-[28px] sm:text-[32px] font-extrabold text-brand-dark-green leading-tight">0%</p>
                    <p class="mt-1.5 text-[12px] font-medium text-brand-navy-muted">Markup on Meta Messaging Rates*</p>
                </div>
                <div class="rounded-[14px] border border-brand-border bg-[#f7fbf9] p-6 text-center">
                    <p class="text-[28px] sm:text-[32px] font-extrabold text-brand-dark-green leading-tight">100+</p>
                    <p class="mt-1.5 text-[12px] font-medium text-brand-navy-muted">Businesses Using 247Marketing</p>
                </div>
                <div class="rounded-[14px] border border-brand-border bg-[#f7fbf9] p-6 text-center">
                    <p class="text-[28px] sm:text-[32px] font-extrabold text-brand-dark-green leading-tight">1M+</p>
                    <p class="mt-1.5 text-[12px] font-medium text-brand-navy-muted">Messages Managed</p>
                </div>
                <div class="rounded-[14px] border border-brand-border bg-[#f7fbf9] p-6 text-center">
                    <p class="text-[28px] sm:text-[32px] font-extrabold text-brand-dark-green leading-tight">5K+</p>
                    <p class="mt-1.5 text-[12px] font-medium text-brand-navy-muted">Campaigns Created</p>
                </div>
            </div>
        </div>
    </section>
@endsection
