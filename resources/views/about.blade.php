@extends('layouts.app')

@section('title', 'About Us - 247Marketing')

@section('content')
    {{-- Hero Banner --}}
    <section class="help-hero-bg border-b border-brand-border/60 -mt-20 pt-32 pb-16 sm:pt-36 sm:pb-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 data-aos="fade-up" class="text-[34px] sm:text-[42px] lg:text-[46px] font-extrabold leading-[1.15] tracking-[-0.72px] text-brand-navy">
                About <span class="text-brand-dark-green">24x7 Marketing</span>
            </h1>
            <p data-aos="fade-up" data-aos-delay="60" class="mt-3.5 mx-auto max-w-150 text-[14.5px] sm:text-[15.5px] leading-[1.65] text-brand-navy-muted">
                Make customer communication easier with WhatsApp marketing and automation tools. From sending campaigns to managing conversations, 24x7 Marketing brings everything together in one place.
            </p>
        </div>
    </section>

    {{-- Making WhatsApp Marketing Easier + Stats --}}
    <section class="py-14 sm:py-16 lg:py-20 bg-white">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                <div class="lg:col-span-6" data-aos="fade-right">
                    <div class="overflow-hidden rounded-[18px] border border-brand-border shadow-[0_8px_28px_rgba(0,59,82,0.08)]">
                        <img
                            src="{{ asset('assets/about-team.png') }}"
                            alt="247Marketing team collaborating on WhatsApp marketing campaigns"
                            class="w-full h-auto object-cover"
                        >
                    </div>
                </div>

                <div class="lg:col-span-6" data-aos="fade-left">
                    <h2 class="text-[26px] sm:text-[32px] font-extrabold leading-[1.22] tracking-[-0.4px] text-brand-navy">
                        Making WhatsApp Marketing Easier for Every Business
                    </h2>
                    <div class="mt-4 space-y-3.5 text-[14.5px] leading-[1.7] text-brand-navy-muted">
                        <p>
                            Managing customer conversations shouldn't mean switching between multiple tools or handling everything manually.
                        </p>
                        <p>
                            That's why we built 247Marketing. It brings WhatsApp campaigns, automation, AI chatbots, and team communication together, helping businesses stay connected with customers and manage everything from one place.
                        </p>
                        <p>
                            247Marketing helps businesses make the most of WhatsApp Business API with transparent Meta rates and no additional platform markup.
                        </p>
                    </div>
                </div>
            </div>

            {{-- 4 Stat Cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-12" data-aos="fade-up">
                <div class="rounded-[14px] border border-brand-border bg-[#f7fbf9] p-6 text-center">
                    <p class="text-[28px] sm:text-[32px] font-extrabold text-brand-navy leading-tight">1M+</p>
                    <p class="mt-1.5 text-[12.5px] font-medium text-brand-navy-muted">Messages Delivered Monthly</p>
                </div>
                <div class="rounded-[14px] border border-brand-border bg-[#f7fbf9] p-6 text-center">
                    <p class="text-[28px] sm:text-[32px] font-extrabold text-brand-navy leading-tight">24/7</p>
                    <p class="mt-1.5 text-[12.5px] font-medium text-brand-navy-muted">Automated Replies &amp; Flows</p>
                </div>
                <div class="rounded-[14px] border border-brand-border bg-[#f7fbf9] p-6 text-center">
                    <p class="text-[28px] sm:text-[32px] font-extrabold text-brand-navy leading-tight">0%</p>
                    <p class="mt-1.5 text-[12.5px] font-medium text-brand-navy-muted">Platform Markup on Meta Rates</p>
                </div>
                <div class="rounded-[14px] border border-brand-border bg-[#f7fbf9] p-6 text-center">
                    <p class="text-[28px] sm:text-[32px] font-extrabold text-brand-navy leading-tight">1 Platform</p>
                    <p class="mt-1.5 text-[12.5px] font-medium text-brand-navy-muted">All-in-One WhatsApp Marketing</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Everything You Need to Manage WhatsApp Better --}}
    <section class="pb-14 sm:pb-16 lg:pb-20 bg-white">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-160 mx-auto" data-aos="fade-up">
                <h2 class="text-[28px] sm:text-[36px] font-extrabold leading-[1.2] tracking-[-0.5px] text-brand-navy">
                    Everything You Need to<br>Manage <span class="text-brand-green">WhatsApp Better</span>
                </h2>
                <p class="mt-3 text-[14.5px] leading-[1.65] text-brand-navy-muted">
                    From your first customer enquiry to ongoing conversations, get the tools you need to save time, stay organized, and make every interaction count.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 mt-10" data-aos="fade-up" data-aos-delay="50">
                {{-- Card 1 --}}
                <div class="rounded-[14px] border border-brand-border bg-white p-6 transition-all duration-200 hover:border-brand-green hover:bg-brand-green/[0.07] hover:shadow-[0_8px_24px_rgba(0,59,82,0.06)]">
                    <div class="inline-flex h-9 w-9 items-center justify-center rounded-[10px] bg-brand-mint-badge text-brand-dark-green mb-4">
                        <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9" />
                            <polyline points="12 7 12 12 15 14" />
                        </svg>
                    </div>
                    <h3 class="text-[15.5px] font-bold text-brand-navy mb-1.5">Save Time, Reply Faster</h3>
                    <p class="text-[13px] leading-[1.6] text-brand-navy-muted">
                        Automate common questions, order updates, and follow-ups so your team spends less time on repetitive tasks.
                    </p>
                </div>

                {{-- Card 2 --}}
                <div class="rounded-[14px] border border-brand-border bg-white p-6 transition-all duration-200 hover:border-brand-green hover:bg-brand-green/[0.07] hover:shadow-[0_8px_24px_rgba(0,59,82,0.06)]">
                    <div class="inline-flex h-9 w-9 items-center justify-center rounded-[10px] bg-brand-mint-badge text-brand-dark-green mb-4">
                        <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="12" y1="2" x2="12" y2="22" />
                            <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                        </svg>
                    </div>
                    <h3 class="text-[15.5px] font-bold text-brand-navy mb-1.5">Transparent Meta Pricing</h3>
                    <p class="text-[13px] leading-[1.6] text-brand-navy-muted">
                        Pay for Meta WhatsApp conversation rates directly with no additional platform markup.
                    </p>
                </div>

                {{-- Card 3 --}}
                <div class="rounded-[14px] border border-brand-border bg-white p-6 transition-all duration-200 hover:border-brand-green hover:bg-brand-green/[0.07] hover:shadow-[0_8px_24px_rgba(0,59,82,0.06)]">
                    <div class="inline-flex h-9 w-9 items-center justify-center rounded-[10px] bg-brand-mint-badge text-brand-dark-green mb-4">
                        <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 3v18h18" />
                            <path d="m19 9-5 5-4-4-3 3" />
                        </svg>
                    </div>
                    <h3 class="text-[15.5px] font-bold text-brand-navy mb-1.5">Make Smarter Decisions</h3>
                    <p class="text-[13px] leading-[1.6] text-brand-navy-muted">
                        See how your campaigns are performing with reports on delivery, reads, replies, and engagement.
                    </p>
                </div>

                {{-- Card 4 --}}
                <div class="rounded-[14px] border border-brand-border bg-white p-6 transition-all duration-200 hover:border-brand-green hover:bg-brand-green/[0.07] hover:shadow-[0_8px_24px_rgba(0,59,82,0.06)]">
                    <div class="inline-flex h-9 w-9 items-center justify-center rounded-[10px] bg-brand-mint-badge text-brand-dark-green mb-4">
                        <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="18" cy="5" r="3" />
                            <circle cx="6" cy="12" r="3" />
                            <circle cx="18" cy="19" r="3" />
                            <line x1="8.59" y1="13.51" x2="15.42" y2="17.49" />
                            <line x1="15.41" y1="6.51" x2="8.59" y2="10.49" />
                        </svg>
                    </div>
                    <h3 class="text-[15.5px] font-bold text-brand-navy mb-1.5">Easy for Every Team</h3>
                    <p class="text-[13px] leading-[1.6] text-brand-navy-muted">
                        Create workflows and manage campaigns without needing coding or technical expertise.
                    </p>
                </div>

                {{-- Card 5 --}}
                <div class="rounded-[14px] border border-brand-border bg-white p-6 transition-all duration-200 hover:border-brand-green hover:bg-brand-green/[0.07] hover:shadow-[0_8px_24px_rgba(0,59,82,0.06)]">
                    <div class="inline-flex h-9 w-9 items-center justify-center rounded-[10px] bg-brand-mint-badge text-brand-dark-green mb-4">
                        <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                            <path d="m9 12 2 2 4-4" />
                        </svg>
                    </div>
                    <h3 class="text-[15.5px] font-bold text-brand-navy mb-1.5">Official API &amp; Data Privacy</h3>
                    <p class="text-[13px] leading-[1.6] text-brand-navy-muted">
                        Connect through the official WhatsApp Business API and manage customer communication through a dedicated platform.
                    </p>
                </div>

                {{-- Card 6 --}}
                <div class="rounded-[14px] border border-brand-border bg-white p-6 transition-all duration-200 hover:border-brand-green hover:bg-brand-green/[0.07] hover:shadow-[0_8px_24px_rgba(0,59,82,0.06)]">
                    <div class="inline-flex h-9 w-9 items-center justify-center rounded-[10px] bg-brand-mint-badge text-brand-dark-green mb-4">
                        <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="22 7 13.5 15.5 8.5 10.5 2 17" />
                            <polyline points="16 7 22 7 22 13" />
                        </svg>
                    </div>
                    <h3 class="text-[15.5px] font-bold text-brand-navy mb-1.5">Grow Along With Your Business</h3>
                    <p class="text-[13px] leading-[1.6] text-brand-navy-muted">
                        Manage more conversations, campaigns, and team members as your business needs grow.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- What our customers say (Reused Slick Slider Component) --}}
    <x-testimonials />
@endsection
