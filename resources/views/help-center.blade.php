@extends('layouts.app')

@section('content')
@php
    $topics = [
        [
            'title' => 'Getting Started & Onboarding',
            'desc' => 'Create your workspace, invite team members, and complete your initial 247Marketing account setup.',
            'filter' => 'onboarding',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />',
        ],
        [
            'title' => 'Official WhatsApp Business API',
            'desc' => 'Connect your phone number, verify your Meta Business Portfolio, and configure your business profile.',
            'filter' => 'WhatsApp API',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h.008v.008H7.5V8.25Zm4.5 0h.008v.008H12V8.25Zm4.5 0h.008v.008H16.5V8.25ZM4.5 5.25h15A1.5 1.5 0 0 1 21 6.75v9a1.5 1.5 0 0 1-1.5 1.5H9.75L5.25 20.25v-3H4.5A1.5 1.5 0 0 1 3 15.75v-9a1.5 1.5 0 0 1 1.5-1.5Z"/>',
        ],
        [
            'title' => 'Flow Maker & Automation',
            'desc' => 'Build interactive WhatsApp journeys, keyword triggers, follow-up sequences, and AI Chatbot responses.',
            'filter' => 'Flow Maker',
            'icon' => '<circle cx="6" cy="6" r="2.25"/><circle cx="18" cy="6" r="2.25"/><circle cx="6" cy="18" r="2.25"/><path stroke-linecap="round" stroke-linejoin="round" d="M6 8.25v7.5M6 12h9a3 3 0 0 0 3-3V8.25"/>',
        ],
        [
            'title' => 'Bulk Messaging & Templates',
            'desc' => 'Submit WhatsApp message templates for approval, segment contact lists, and schedule campaigns.',
            'filter' => 'Templates',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75"/>',
        ],
        [
            'title' => 'Multi-Agent Inbox & Routing',
            'desc' => 'Assign incoming conversations, collaborate across departments, and manage customer chat history.',
            'filter' => 'Shared Inbox',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z"/>',
        ],
    ];

    $guides = [
        [
            'tag' => 'WHATSAPP API',
            'title' => 'How to Connect Your Number to the Official WhatsApp Business API',
            'desc' => 'Prepare your number, verify your Meta Business Portfolio, and link your API for messaging.',
        ],
        [
            'tag' => 'TEMPLATES',
            'title' => 'Writing WhatsApp Message Templates That Get Approved Quickly',
            'desc' => 'Learn the formatting, variable placeholders, and category rules for Marketing and Utility templates.',
        ],
        [
            'tag' => 'FLOW MAKER',
            'title' => 'Building Your First No-Code WhatsApp Lead Capture Flow',
            'desc' => 'Set up triggers, buttons, and conditional paths to qualify inquiries automatically.',
        ],
        [
            'tag' => 'SHARED INBOX',
            'title' => 'Setting Up Multi-Agent Chat Assignment & Team Handoffs',
            'desc' => 'Route sales and support conversations and collaborate with team members from one shared inbox.',
        ],
        [
            'tag' => 'AI CHATBOT',
            'title' => 'Training Your AI Chatbot with Product & Policy Knowledge',
            'desc' => 'Upload FAQs and business info so your chatbot delivers instant answers to customer questions 24/7.',
        ],
        [
            'tag' => 'ANALYTICS',
            'title' => 'Understanding Delivery, Read, and Click Reports in Your Dashboard',
            'desc' => 'Track campaign engagement and export performance summaries for your team.',
        ],
    ];

    $steps = [
        [
            'step' => 'Step 01',
            'title' => 'Complete WhatsApp Onboarding',
            'desc' => 'Submit your business details and connect your phone number to the Official WhatsApp Business API.',
            'highlight' => true,
        ],
        [
            'step' => 'Step 02',
            'title' => 'Set Up Templates & Inbox',
            'desc' => 'Prepare your approved message templates and invite your team to manage leads in the shared inbox.',
            'highlight' => false,
        ],
        [
            'step' => 'Step 03',
            'title' => 'Launch Automation & Campaigns',
            'desc' => 'Activate automated replies, publish your first Flow Maker journey, or schedule a broadcast.',
            'highlight' => false,
        ],
    ];
@endphp

{{-- Hero Search Banner --}}
<section class="help-hero-bg border-b border-brand-border/60 -mt-20 pt-32 pb-16 sm:pt-36 sm:pb-20">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 data-aos="fade-up" class="text-[32px] sm:text-[44px] lg:text-[48px] font-extrabold leading-[1.15] tracking-[-0.72px] text-brand-navy">
            How Can We <span class="text-brand-dark-green">Help You Today?</span>
        </h1>
        <p data-aos="fade-up" data-aos-delay="60" class="mt-3 mx-auto max-w-135 text-[14.5px] sm:text-[15.5px] leading-6 text-brand-navy-muted">
            Browse setup guides, WhatsApp Business API walkthroughs, and step-by-step documentation for your 247Marketing workspace.
        </p>

        <form id="help-search-form" data-aos="fade-up" data-aos-delay="120" class="mt-7 mx-auto max-w-145">
            <div class="flex items-center gap-2 rounded-[14px] border border-brand-border bg-white p-1.5 shadow-elevation-md">
                <span class="pl-3 text-[#848484]">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35m1.85-5.15a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                    </svg>
                </span>
                <input
                    id="help-search-input"
                    type="search"
                    placeholder="Search guides, templates, WhatsApp API setup, or billing..."
                    aria-label="Search help center"
                    class="w-full bg-transparent py-2 text-[13.5px] text-brand-navy placeholder:text-[#848484] focus:outline-none">
                <button type="submit" class="shrink-0 rounded-[10px] bg-brand-dark-green px-5 py-2.5 text-[13.5px] font-bold text-white hover:bg-[#056d39] transition-colors cursor-pointer">
                    Search
                </button>
            </div>
        </form>

        <div data-aos="fade-up" data-aos-delay="160" class="mt-4 flex flex-wrap items-center justify-center gap-2 text-[12px]">
            <span class="text-brand-navy-muted">Popular topics:</span>
            @foreach (['WhatsApp API', 'Message Templates', 'Flow Maker', 'Shared Inbox'] as $chip)
                <button type="button" data-help-chip="{{ $chip }}" class="rounded-full border border-brand-border bg-white px-3 py-1 font-semibold text-brand-navy hover:border-brand-green hover:bg-brand-mint-card transition-colors cursor-pointer">
                    {{ $chip }}
                </button>
            @endforeach
        </div>
    </div>
</section>

{{-- Browse by Topic --}}
<section id="browse-topics" class="container mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-16">
    <div data-aos="fade-up" class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h2 class="text-[26px] sm:text-[32px] font-extrabold leading-[1.2] tracking-[-0.64px] text-brand-navy">
                Browse by Topic
            </h2>
            <p class="mt-1.5 text-[14px] text-brand-navy-muted">
                Everything you need to setup, launch, and manage WhatsApp communication on 247Marketing.
            </p>
        </div>

        <a href="{{ route('faqs.show') }}" class="inline-flex items-center justify-center rounded-[10px] border border-brand-border bg-white px-4 py-2 text-[13px] font-bold text-brand-navy hover:border-brand-green hover:bg-brand-mint-card transition-colors">
            View FAQs
        </a>
    </div>

    <div class="mt-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach ($topics as $index => $topic)
            <article
                data-help-searchable
                data-search-text="{{ strtolower($topic['title'] . ' ' . $topic['desc']) }}"
                data-aos="fade-up"
                data-aos-delay="{{ ($index % 3) * 60 }}"
                class="flex flex-col justify-between rounded-[20px] border border-brand-border bg-white p-6 transition-colors duration-200 hover:border-brand-green hover:bg-brand-mint-card/60">
                <div>
                    <span class="flex size-10 items-center justify-center rounded-xl bg-brand-mint-badge text-brand-dark-green">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            {!! $topic['icon'] !!}
                        </svg>
                    </span>
                    <h3 class="mt-4 text-[17px] font-bold leading-6 text-brand-navy">
                        {{ $topic['title'] }}
                    </h3>
                    <p class="mt-2 text-[13.5px] leading-5.25 text-brand-navy-muted">
                        {{ $topic['desc'] }}
                    </p>
                </div>

                <button type="button" data-help-chip="{{ $topic['filter'] }}" class="mt-5 inline-flex items-center gap-1.5 text-[13px] font-bold text-brand-dark-green hover:underline cursor-pointer">
                    <span>Explore guides</span>
                    <span aria-hidden="true">→</span>
                </button>
            </article>
        @endforeach
    </div>
</section>

{{-- Popular Setup Guides --}}
<section id="popular-guides" class="bg-brand-mint py-14 sm:py-16">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div data-aos="fade-up">
            <h2 class="text-[26px] sm:text-[32px] font-extrabold leading-[1.2] tracking-[-0.64px] text-brand-navy">
                Popular Setup Guides
            </h2>
            <p class="mt-1.5 text-[14px] text-brand-navy-muted">
                Step-by-step articles to help your team get up and running smoothly.
            </p>
        </div>

        <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-5">
            @foreach ($guides as $index => $guide)
                <a
                    href="{{ route('faqs.show') }}"
                    data-help-searchable
                    data-search-text="{{ strtolower($guide['tag'] . ' ' . $guide['title'] . ' ' . $guide['desc']) }}"
                    data-aos="fade-up"
                    data-aos-delay="{{ ($index % 2) * 60 }}"
                    class="group flex items-start justify-between gap-4 rounded-[20px] border border-brand-border bg-white p-6 transition-colors duration-200 hover:border-brand-green hover:bg-brand-mint-card/60">
                    <div>
                        <span class="inline-block rounded-full bg-brand-mint-badge px-2.5 py-0.5 text-[10.5px] font-extrabold uppercase tracking-[0.06em] text-brand-dark-green">
                            {{ $guide['tag'] }}
                        </span>
                        <h3 class="mt-3 text-[16px] font-bold leading-5.75 text-brand-navy group-hover:text-brand-dark-green transition-colors">
                            {{ $guide['title'] }}
                        </h3>
                        <p class="mt-1.5 text-[13.5px] leading-5.25 text-brand-navy-muted">
                            {{ $guide['desc'] }}
                        </p>
                    </div>
                    <span class="flex size-8 shrink-0 items-center justify-center rounded-full bg-brand-mint-badge text-brand-dark-green transition-colors group-hover:bg-brand-green group-hover:text-white">
                        →
                    </span>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- New to 247Marketing? Start Here + CTA --}}
<section class="container mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-16">
    <div data-aos="fade-up">
        <h2 class="text-[26px] sm:text-[32px] font-extrabold leading-[1.2] tracking-[-0.64px] text-brand-navy">
            New to 247Marketing? Start Here
        </h2>
        <p class="mt-1.5 text-[14px] text-brand-navy-muted">
            Follow these three steps to launch your first WhatsApp workflow.
        </p>
    </div>

    <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-5">
        @foreach ($steps as $index => $item)
            <article data-aos="fade-up" data-aos-delay="{{ $index * 70 }}"
                class="rounded-[20px] border border-brand-border bg-white p-6 transition-colors duration-200 hover:border-brand-green hover:bg-brand-mint-card/60">
                <span class="inline-block rounded-full bg-brand-mint-badge px-2.5 py-0.5 text-[11px] font-bold text-brand-dark-green">
                    {{ $item['step'] }}
                </span>
                <h3 class="mt-3 text-[17px] font-bold leading-6 text-brand-navy">
                    {{ $item['title'] }}
                </h3>
                <p class="mt-2 text-[13.5px] leading-5.25 text-brand-navy-muted">
                    {{ $item['desc'] }}
                </p>
            </article>
        @endforeach
    </div>

    {{-- Bottom Green CTA Banner --}}
    <div data-aos="fade-up" class="mt-14 sm:mt-16 rounded-3xl bg-[rgba(14,159,77,1)] px-7 py-9 sm:px-10 sm:py-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
        <div class="max-w-140">
            <h2 class="text-[24px] sm:text-[28px] font-extrabold leading-tight text-white">
                Still Need Help From Our Team?
            </h2>
            <p class="mt-2 text-[14px] leading-5.5 text-white/90">
                Reach out to our support specialists for onboarding assistance, template reviews, or troubleshooting inside your workspace.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3 shrink-0">
            <a href="{{ route('contact.show') }}" class="inline-flex h-11 items-center justify-center rounded-xl bg-white px-5 text-[14px] font-bold text-brand-navy hover:bg-brand-mint transition-colors">
                Contact Support
            </a>
            <a href="{{ route('contact.show') }}" class="inline-flex h-11 items-center justify-center rounded-xl border border-white/35 bg-white/15 px-5 text-[14px] font-bold text-white hover:bg-white/25 transition-colors">
                Book Free Demo
            </a>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('help-search-form');
        const input = document.getElementById('help-search-input');
        const cards = Array.from(document.querySelectorAll('[data-help-searchable]'));
        const chips = document.querySelectorAll('[data-help-chip]');

        const filterHelp = (raw) => {
            const query = (raw || '').trim().toLowerCase();
            cards.forEach((card) => {
                const text = card.getAttribute('data-search-text') || '';
                card.classList.toggle('hidden', Boolean(query) && !text.includes(query));
            });
        };

        if (input) {
            input.addEventListener('input', () => filterHelp(input.value));
        }
        if (form && input) {
            form.addEventListener('submit', (e) => {
                e.preventDefault();
                filterHelp(input.value);
                document.getElementById('browse-topics')?.scrollIntoView({ behavior: 'smooth' });
            });
        }
        chips.forEach((chip) => {
            chip.addEventListener('click', () => {
                const val = chip.getAttribute('data-help-chip') || '';
                if (input) input.value = val;
                filterHelp(val);
                document.getElementById('popular-guides')?.scrollIntoView({ behavior: 'smooth' });
            });
        });
    });
</script>
@endsection
