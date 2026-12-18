@extends('layouts.app')

@section('title', 'Multi-Agent Inbox - Manage Customer Chats Together as a Team | 247Marketing')

@section('content')
    {{-- Section 1: Hero Banner --}}
    <section class="help-hero-bg -mt-20 pt-36 pb-14 sm:pt-40 sm:pb-16">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                {{-- Left Hero Copy --}}
                <div class="lg:col-span-6" data-aos="fade-right">
                    <span class="inline-block rounded-full border border-[#ccefd9] bg-[#e9f8ef] px-3 py-1 text-[11px] font-bold uppercase tracking-[0.06em] text-brand-dark-green">
                        Multi-Agent Inbox
                    </span>
                    <h1 class="mt-3 text-3xl sm:text-4xl lg:text-[44px] font-bold leading-[1.15] tracking-tight text-brand-navy">
                        Manage Customer Chats<br>
                        <span class="text-brand-dark-green">Together as a Team.</span>
                    </h1>
                    <p class="mt-4 max-w-xl text-sm sm:text-[15px] leading-relaxed text-brand-navy-muted">
                        Handle every WhatsApp conversation from one shared team inbox. Assign chats to the right agent, collaborate with internal notes, and reply faster without sharing phones or losing context.
                    </p>

                    <ul class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach ([
                            'One Number, Multiple Agents',
                            'Smart Chat Assignment',
                            'Internal Team Notes',
                            'Full Conversation History',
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
                            src="{{ asset('assets/products/multi-agent-inbox/hero-inbox.jpg') }}"
                            alt="Team collaborating on customer conversations in Multi-Agent Inbox"
                            class="w-full h-65 sm:h-80 lg:h-85 rounded-[14px] object-cover"
                        >
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Section 2: More Than Just One-Person Replies --}}
    <section class="bg-white py-14 sm:py-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-6" data-aos="fade-right">
                    <img
                        src="{{ asset('assets/products/multi-agent-inbox/inbox-collage.png') }}"
                        alt="Team managing shared WhatsApp customer inbox"
                        class="w-full h-auto"
                    >
                </div>

                <div class="lg:col-span-6 space-y-4" data-aos="fade-left" data-aos-delay="80">
                    <h2 class="text-2xl sm:text-3xl font-bold leading-tight tracking-tight text-brand-navy">
                        More Than Just One-Person Replies
                    </h2>
                    <p class="text-base font-semibold text-brand-navy">
                        Never let a customer enquiry slip through the cracks.
                    </p>
                    <p class="text-sm sm:text-[15px] leading-relaxed text-brand-navy-muted">
                        Give your sales, support, and operations teams a single workspace to view incoming messages, claim tickets, and respond promptly with full customer context.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Section 3: Collaborate on Customer Chats in Three Simple Steps --}}
    <section class="bg-[#e9f8ef]/65 py-14 sm:py-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-xl text-center mb-10" data-aos="fade-up">
                <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-brand-navy">
                    Collaborate on Customer Chats in Three Simple Steps
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                @foreach ([
                    [
                        'step' => 'Step 01',
                        'title' => 'Connect Your WhatsApp Number',
                        'desc' => 'Link your Official WhatsApp Business API number to your shared team inbox.',
                    ],
                    [
                        'step' => 'Step 02',
                        'title' => 'Invite & Assign Your Team',
                        'desc' => 'Add team members, set department roles, and route incoming chats automatically.',
                    ],
                    [
                        'step' => 'Step 03',
                        'title' => 'Reply & Resolve Faster',
                        'desc' => 'Respond with saved templates, leave private notes, and track resolution status.',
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

    {{-- Section 4: Everything You Need for Team Collaboration --}}
    <section class="bg-white py-14 sm:py-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-xl text-center mb-10" data-aos="fade-up">
                <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-brand-navy">
                    Everything You Need for Team Collaboration
                </h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach ([
                    [
                        'num' => '01',
                        'title' => 'Shared Team Inbox',
                        'desc' => 'Manage all incoming customer WhatsApp chats from one central dashboard.',
                        'icon' => 'akar-icons_people-group.svg',
                    ],
                    [
                        'num' => '02',
                        'title' => 'Auto & Manual Chat Routing',
                        'desc' => 'Assign conversations to specific agents or departments based on rules.',
                        'icon' => 'arcticons_samsung-flow.svg',
                    ],
                    [
                        'num' => '03',
                        'title' => 'Internal Notes & Mentions',
                        'desc' => 'Collaborate behind the scenes with private notes visible only to your team.',
                        'icon' => 'bi_chat-right-dots.svg',
                    ],
                    [
                        'num' => '04',
                        'title' => 'Quick Replies & Templates',
                        'desc' => 'Send consistent answers and approved templates in a single click.',
                        'icon' => 'griddy-icons_email-open.svg',
                    ],
                    [
                        'num' => '05',
                        'title' => 'Customer Profile Context',
                        'desc' => 'View contact tags, past enquiries, and conversation history beside every chat.',
                        'icon' => 'akar-icons_people-group-1.svg',
                    ],
                    [
                        'num' => '06',
                        'title' => 'Agent Performance Tracking',
                        'desc' => 'Monitor response times, open chats, and resolved conversations per agent.',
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

    {{-- Section 5: Built for Every Customer-Facing Team --}}
    <section class="bg-[#f8fafb] py-14 sm:py-20 border-y border-brand-border">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-xl text-center mb-10" data-aos="fade-up">
                <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-brand-navy">
                    Built for Every Customer-Facing Team
                </h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                {{-- Left Interactive List --}}
                <div class="lg:col-span-6 space-y-3" data-aos="fade-right">
                    @foreach ([
                        [
                            'title' => 'Sales Enquiries',
                            'desc' => 'Route hot leads to sales reps immediately and track follow-ups in one place.',
                            'caption' => 'Sales Enquiries — Route hot leads to sales reps immediately and track follow-ups in one place.',
                            'active' => true,
                        ],
                        [
                            'title' => 'Customer Support',
                            'desc' => 'Resolve tickets faster with shared visibility, status tags, and saved replies.',
                            'caption' => 'Customer Support — Resolve tickets faster with shared visibility, status tags, and saved replies.',
                            'active' => false,
                        ],
                        [
                            'title' => 'Order & Dispatch Desk',
                            'desc' => 'Coordinate delivery updates and buyer queries without switching devices.',
                            'caption' => 'Order & Dispatch Desk — Coordinate delivery updates and buyer queries without switching devices.',
                            'active' => false,
                        ],
                        [
                            'title' => 'Bot-to-Human Handover',
                            'desc' => 'Let automation handle routine questions and transfer complex chats to agents.',
                            'caption' => 'Bot-to-Human Handover — Let automation handle routine questions and transfer complex chats to agents.',
                            'active' => false,
                        ],
                        [
                            'title' => 'After-Hours Coverage',
                            'desc' => 'Keep enquiries organized with auto-acknowledgements and clear queue ownership.',
                            'caption' => 'After-Hours Coverage — Keep enquiries organized with auto-acknowledgements and clear queue ownership.',
                            'active' => false,
                        ],
                    ] as $index => $team)
                        <button
                            type="button"
                            data-inbox-caption="{{ $team['caption'] }}"
                            aria-pressed="{{ $team['active'] ? 'true' : 'false' }}"
                            class="inbox-team-tab flex w-full items-start gap-3.5 rounded-2xl border {{ $team['active'] ? 'border-[#b7e4c7] bg-[#e9f8ef]' : 'border-brand-border bg-white hover:border-[#b7e4c7]' }} p-4 text-left transition-all cursor-pointer"
                        >
                            <span class="mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-md {{ $team['active'] ? 'bg-brand-dark-green text-white' : 'bg-[#e9f8ef] text-brand-dark-green' }} text-xs font-bold">
                                {{ sprintf('%02d', $index + 1) }}
                            </span>
                            <div>
                                <p class="text-sm font-bold text-brand-navy">{{ $team['title'] }}</p>
                                <p class="mt-0.5 text-xs leading-relaxed text-brand-navy-muted">{{ $team['desc'] }}</p>
                            </div>
                        </button>
                    @endforeach
                </div>

                {{-- Right Preview Card --}}
                <div class="lg:col-span-6" data-aos="fade-left" data-aos-delay="80">
                    <div class="rounded-[20px] border border-brand-border bg-white p-4 shadow-[0_14px_36px_rgba(0,59,82,0.06)]">
                        <img
                            src="{{ asset('assets/products/multi-agent-inbox/inbox-team-handoff.jpg') }}"
                            alt="Multi-Agent Inbox team collaboration on 247Marketing"
                            class="w-full h-65 sm:h-77.5 rounded-[14px] object-cover"
                        >
                        <div id="inbox-team-caption" class="mt-3 rounded-xl border border-brand-mint-badge bg-brand-mint px-4 py-3 text-xs font-medium text-brand-navy">
                            Sales Enquiries &mdash; Route hot leads to sales reps immediately and track follow-ups in one place.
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
                        Everything you need to know about managing customer conversations together in the Multi-Agent Inbox.
                    </p>
                </div>

                <div class="lg:col-span-8 space-y-3" data-aos="fade-left" data-aos-delay="60">
                    @foreach ([
                        [
                            'q' => 'Can multiple agents use the same WhatsApp number at the same time?',
                            'a' => 'Yes. Multiple team members can log into the Multi-Agent Inbox simultaneously and reply to customers using your single Official WhatsApp Business API number.',
                        ],
                        [
                            'q' => 'Can incoming chats be assigned automatically?',
                            'a' => 'Yes. You can configure routing rules by department, availability, or customer tags, or manually reassign any conversation with one click.',
                        ],
                        [
                            'q' => 'Can team members add private internal notes?',
                            'a' => 'Yes. Agents can leave internal notes and mention teammates inside any chat thread without the customer seeing those messages.',
                        ],
                        [
                            'q' => 'Does Multi-Agent Inbox work with Flow Maker and AI chatbots?',
                            'a' => 'Yes. Automated flows and bots can handle initial enquiries and seamlessly hand over conversations to a human agent whenever needed.',
                        ],
                        [
                            'q' => 'Can managers track agent response and resolution times?',
                            'a' => 'Yes. You can view open, pending, and resolved conversations along with response metrics for each team member.',
                        ],
                    ] as $index => $faq)
                        <div class="rounded-xl border border-brand-border bg-white overflow-hidden">
                            <button
                                type="button"
                                class="inbox-faq-trigger flex w-full items-center justify-between gap-4 px-5 py-4 text-left text-[15px] font-semibold text-brand-navy hover:bg-[#f8fafb] transition-colors cursor-pointer"
                                aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                            >
                                <span>{{ $faq['q'] }}</span>
                                <span class="inbox-faq-badge inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full {{ $index === 0 ? 'bg-brand-dark-green text-white' : 'bg-[#e9f8ef] text-brand-dark-green' }} text-sm font-bold">
                                    {{ $index === 0 ? '−' : '+' }}
                                </span>
                            </button>
                            <div class="inbox-faq-panel px-5 pb-4 text-sm leading-relaxed text-brand-navy-muted {{ $index === 0 ? '' : 'hidden' }}">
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
            const inboxTabs = document.querySelectorAll('.inbox-team-tab');
            const inboxCaption = document.getElementById('inbox-team-caption');

            inboxTabs.forEach(function (tab) {
                tab.addEventListener('click', function () {
                    inboxTabs.forEach(function (other) {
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

                    if (inboxCaption) {
                        inboxCaption.textContent = tab.getAttribute('data-inbox-caption') || '';
                    }
                });
            });

            document.querySelectorAll('.inbox-faq-trigger').forEach(function (button) {
                button.addEventListener('click', function () {
                    const expanded = button.getAttribute('aria-expanded') === 'true';
                    const panel = button.nextElementSibling;
                    const badge = button.querySelector('.inbox-faq-badge');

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
