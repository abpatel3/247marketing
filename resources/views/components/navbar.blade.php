@php
    $siteSettings = \App\Models\SiteSetting::current();

    $productsMenu = [
        [
            'title' => 'Official WhatsApp API',
            'desc' => 'Connect your business to the official WhatsApp Business API.',
            'href' => route('products.official-whatsapp-api'),
            'icon' => 'bi_chat-right-dots.svg',
        ],
        [
            'title' => 'Flow Maker',
            'desc' => 'Build conversation flows visually.',
            'href' => route('products.flow-maker'),
            'icon' => 'arcticons_samsung-flow.svg',
        ],
        [
            'title' => 'Analytics Dashboard',
            'desc' => 'Track delivery, reads, replies and clicks.',
            'href' => route('products.analytics-dashboard'),
            'icon' => 'carbon_analytics.svg',
        ],
        [
            'title' => 'Lead Capture',
            'desc' => 'Turn website visitors into WhatsApp conversations.',
            'href' => route('products.lead-capture'),
            'icon' => 'akar-icons_people-group-1.svg',
        ],
        [
            'title' => 'Bulk Messaging',
            'desc' => 'Send personalized campaigns using approved templates.',
            'href' => route('products.bulk-messaging'),
            'icon' => 'griddy-icons_email-open.svg',
        ],
        [
            'title' => 'Voice Automation',
            'desc' => 'Automate routine voice interactions.',
            'href' => route('products.voice-automation'),
            'icon' => 'hugeicons_ai-voice-01.svg',
        ],
        [
            'title' => 'Multi-Agent Inbox',
            'desc' => 'Manage customer chats together as a team.',
            'href' => route('products.multi-agent-inbox'),
            'icon' => 'akar-icons_people-group.svg',
        ],
        [
            'title' => 'Email Automation',
            'desc' => 'Automate email follow-ups and updates.',
            'href' => route('products.email-automation'),
            'icon' => 'ic_outline-mark-email-read.svg',
        ],
        [
            'title' => 'AI Chatbot',
            'desc' => 'Give customers instant automated answers.',
            'href' => route('products.ai-chatbot'),
            'icon' => 'eos-icons_ai.svg',
        ],
        [
            'title' => 'WhatsApp Automation',
            'desc' => 'Set up replies and follow-up workflows.',
            'href' => route('products.whatsapp-automation'),
            'icon' => 'uix_test-automation.svg',
        ],
    ];

    $resourcesMenu = [
        [
            'title' => 'Docs',
            'desc' => 'API references, setup steps, and docs.',
            'href' => route('docs.show'),
            'icon' => 'material-symbols_docs-outline.svg',
        ],
        [
            'title' => 'Use Cases',
            'desc' => 'Real WhatsApp workflows across industries.',
            'href' => route('use-cases.show'),
            'icon' => 'basil_stack-outline.svg',
        ],
        [
            'title' => 'Guides',
            'desc' => 'Playbooks for WhatsApp campaigns.',
            'href' => route('guides.show'),
            'icon' => 'codicon_compass.svg',
        ],
        [
            'title' => 'Blogs',
            'desc' => 'Insights, product updates, and growth tips.',
            'href' => route('blog.index'),
            'icon' => 'uix-sharp_blog-post.svg',
        ],
        [
            'title' => 'About Us',
            'desc' => 'Meet our team, story, and company mission.',
            'href' => route('about.show'),
            'icon' => 'bi_people.svg',
        ],
        [
            'title' => 'Glossary',
            'desc' => 'Key WhatsApp API and marketing terms.',
            'href' => route('glossary.show'),
            'icon' => 'uix_glossary-dev.svg',
        ],
        [
            'title' => 'Why 24x7 Marketing',
            'desc' => 'See why businesses choose 247Marketing.',
            'href' => route('why247.show'),
            'icon' => 'uix-sharp_trust-badge.svg',
        ],
        [
            'title' => 'Brand Kit',
            'desc' => 'Logos, colors, and brand usage guidelines.',
            'href' => route('brand-kit.show'),
            'icon' => 'carbon_color-palette.svg',
        ],
        [
            'title' => 'Events',
            'desc' => 'Webinars, product demos, and tech expos.',
            'href' => route('events.show'),
            'icon' => 'ant-design_calendar-outlined.svg',
        ],
        [
            'title' => 'Templates',
            'desc' => 'Ready-to-use WhatsApp message templates.',
            'href' => route('templates.show'),
            'icon' => 'coolicons_layout-template-duocolor.svg',
        ],
    ];

    $solutionsMenu = [
        [
            'title' => 'Education',
            'desc' => 'Automate admissions & fee reminders.',
            'href' => route('solutions.education'),
            'icon' => 'qlementine-icons_education-16.svg',
        ],
        [
            'title' => 'Real Estate',
            'desc' => 'Qualify property leads & book site visits.',
            'href' => route('solutions.real-estate'),
            'icon' => 'clarity_building-line.svg',
        ],
        [
            'title' => 'Retail',
            'desc' => 'Recover carts & send order updates.',
            'href' => route('solutions.retail'),
            'icon' => 'uix_retail-unit.svg',
        ],
        [
            'title' => 'Travel',
            'desc' => 'Send itineraries & booking updates.',
            'href' => route('solutions.travel'),
            'icon' => 'clarity_airplane-line.svg',
        ],
    ];

    $toolsMenu = [
        [
            'title' => 'Link Generator',
            'desc' => 'Create click-to-chat WhatsApp links.',
            'href' => route('tools.link-generator'),
            'icon' => 'bi_link-45deg.svg',
        ],
        [
            'title' => 'Bulk Link Generator',
            'desc' => 'Create multiple WhatsApp links from CSV.',
            'href' => route('tools.bulk-link-generator'),
            'icon' => 'carbon_ibm-cloud-direct-link-2-dedicated.svg',
        ],
        [
            'title' => 'QR Code Generator',
            'desc' => 'Generate scannable WhatsApp QR codes.',
            'href' => route('tools.qr-code-generator'),
            'icon' => 'bx_qr-scan.svg',
        ],
        [
            'title' => 'Button Generator',
            'desc' => 'Design custom WhatsApp chat buttons.',
            'href' => route('tools.button-generator'),
            'icon' => 'boxicons_button-rounded.svg',
        ],
    ];
@endphp

<header class="sticky top-0 z-50 px-4 pt-4 sm:px-6 lg:px-8">
    <nav class="relative container mx-auto rounded-2xl bg-white/95 backdrop-blur-md px-5 py-3 shadow-elevation-md border border-brand-border/60" aria-label="Main navigation">
        <div class="flex items-center justify-between gap-4">
            <div class="flex items-center gap-6 lg:gap-7">
                <a href="{{ url('/') }}" class="shrink-0 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-green rounded-lg" aria-label="247Marketing Home">
                    <img src="{{ asset('assets/figma/7ae08508-e54b-4398-947a-7c51e9a61817.png') }}" alt="24x7 Marketing" class="h-8.5 w-auto object-contain">
                </a>

                <ul class="hidden lg:flex items-center gap-5 xl:gap-6 text-[15px] font-medium text-[#848484]">
                    {{-- Solutions Mega-Dropdown --}}
                    <li>
                        <button type="button" data-dropdown-toggle="nav-solutions-panel" aria-expanded="false" class="inline-flex items-center gap-1 hover:text-brand-navy transition-colors cursor-pointer">
                            <span>Solutions</span>
                            <img src="{{ asset('assets/figma/a3df7107-d13e-4a93-8056-4e92fefda36c.svg') }}" alt="" class="size-5">
                        </button>
                        <div id="nav-solutions-panel" data-dropdown-panel class="hidden absolute left-1/2 -translate-x-1/2 top-full w-[min(700px,calc(100vw-2rem))] max-h-[calc(100vh-110px)] overflow-y-auto rounded-3xl bg-white p-3.5 sm:p-4 shadow-[0px_16px_40px_rgba(0,59,82,0.12)] border border-brand-border z-50">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-2.5 gap-y-1">
                                @foreach ($solutionsMenu as $item)
                                    <a href="{{ $item['href'] }}" class="group flex items-center justify-between gap-2.5 rounded-xl px-3 py-2 transition-colors duration-150 hover:bg-[#f2f5f6]">
                                        <div class="flex items-center gap-3 min-w-0">
                                            <span class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-brand-mint-badge transition-colors duration-150 group-hover:bg-brand-green">
                                                <img src="{{ asset('assets/solutions/' . $item['icon']) }}" alt="{{ $item['title'] }}" class="size-4.5 object-contain transition duration-150 group-hover:brightness-0 group-hover:invert">
                                            </span>
                                            <div class="min-w-0">
                                                <p class="text-[15px] font-bold leading-5 text-brand-navy">{{ $item['title'] }}</p>
                                                <p class="mt-0.5 text-[13px] font-normal leading-4.5 text-brand-navy-muted">{{ $item['desc'] }}</p>
                                            </div>
                                        </div>
                                        <svg class="size-4 shrink-0 text-brand-navy opacity-0 -translate-x-1 transition-all duration-150 group-hover:opacity-100 group-hover:translate-x-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                        </svg>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </li>

                    {{-- Resources Mega-Dropdown --}}
                    <li>
                        <button type="button" data-dropdown-toggle="nav-resources-panel" aria-expanded="false" class="inline-flex items-center gap-1 hover:text-brand-navy transition-colors cursor-pointer">
                            <span>Resources</span>
                            <img src="{{ asset('assets/figma/a3df7107-d13e-4a93-8056-4e92fefda36c.svg') }}" alt="" class="size-5">
                        </button>
                        <div id="nav-resources-panel" data-dropdown-panel class="hidden absolute left-1/2 -translate-x-1/2 top-full w-[min(780px,calc(100vw-2rem))] max-h-[calc(100vh-110px)] overflow-y-auto rounded-3xl bg-white p-4 sm:p-5 shadow-[0px_16px_40px_rgba(0,59,82,0.12)] border border-brand-border z-50">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-4 gap-y-1.5">
                                @foreach ($resourcesMenu as $item)
                                    <a href="{{ $item['href'] }}" class="group flex items-center justify-between gap-2.5 rounded-xl px-3 py-2 transition-colors duration-150 hover:bg-[#f2f5f6]">
                                        <div class="flex items-center gap-3 min-w-0">
                                            <span class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-brand-mint-badge transition-colors duration-150 group-hover:bg-brand-green">
                                                <img src="{{ asset('assets/resources/' . $item['icon']) }}" alt="{{ $item['title'] }}" class="size-4.5 object-contain transition duration-150 group-hover:brightness-0 group-hover:invert">
                                            </span>
                                            <div class="min-w-0">
                                                <p class="text-[15px] font-bold leading-5 text-brand-navy">{{ $item['title'] }}</p>
                                                <p class="mt-0.5 text-[13px] font-normal leading-4.5 text-brand-navy-muted">{{ $item['desc'] }}</p>
                                            </div>
                                        </div>
                                        <svg class="size-4 shrink-0 text-brand-navy opacity-0 -translate-x-1 transition-all duration-150 group-hover:opacity-100 group-hover:translate-x-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                        </svg>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </li>

                    {{-- Products Mega-Dropdown --}}
                    <li>
                        <button type="button" data-dropdown-toggle="nav-products-panel" aria-expanded="false" class="inline-flex items-center gap-1 hover:text-brand-navy transition-colors cursor-pointer">
                            <span>Products</span>
                            <img src="{{ asset('assets/figma/a3df7107-d13e-4a93-8056-4e92fefda36c.svg') }}" alt="" class="size-5">
                        </button>

                        <div id="nav-products-panel" data-dropdown-panel class="hidden absolute left-1/2 -translate-x-1/2 top-full w-[min(760px,calc(100vw-2rem))] max-h-[calc(100vh-110px)] overflow-y-auto rounded-3xl bg-white p-3.5 sm:p-4 shadow-[0px_16px_40px_rgba(0,59,82,0.12)] border border-brand-border z-50">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-2.5 gap-y-1">
                                @foreach ($productsMenu as $item)
                                    @php
                                        $productHref = str_starts_with($item['href'], '#') ? route('home') . $item['href'] : $item['href'];
                                    @endphp
                                    <a href="{{ $productHref }}" class="group flex items-center justify-between gap-2.5 rounded-xl px-3 py-2 transition-colors duration-150 hover:bg-[#f2f5f6]">
                                        <div class="flex items-center gap-3 min-w-0">
                                            <span class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-brand-mint-badge transition-colors duration-150 group-hover:bg-brand-green">
                                                <img src="{{ asset('assets/products/' . $item['icon']) }}" alt="{{ $item['title'] }}" class="size-4.5 object-contain transition duration-150 group-hover:brightness-0 group-hover:invert">
                                            </span>
                                            <div class="min-w-0">
                                                <p class="text-[15px] font-bold leading-5 text-brand-navy">{{ $item['title'] }}</p>
                                                <p class="mt-0.5 text-[13px] font-normal leading-4.5 text-brand-navy-muted">{{ $item['desc'] }}</p>
                                            </div>
                                        </div>
                                        <svg class="size-4 shrink-0 text-brand-navy opacity-0 -translate-x-1 transition-all duration-150 group-hover:opacity-100 group-hover:translate-x-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                        </svg>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </li>

                    {{-- Tools Mega-Dropdown --}}
                    <li>
                        <button type="button" data-dropdown-toggle="nav-tools-panel" aria-expanded="false" class="inline-flex items-center gap-1 hover:text-brand-navy transition-colors cursor-pointer">
                            <span>Tools</span>
                            <img src="{{ asset('assets/figma/a3df7107-d13e-4a93-8056-4e92fefda36c.svg') }}" alt="" class="size-5">
                        </button>
                        <div id="nav-tools-panel" data-dropdown-panel class="hidden absolute left-1/2 -translate-x-1/2 top-full w-[min(700px,calc(100vw-2rem))] max-h-[calc(100vh-110px)] overflow-y-auto rounded-3xl bg-white p-3.5 sm:p-4 shadow-[0px_16px_40px_rgba(0,59,82,0.12)] border border-brand-border z-50">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-2.5 gap-y-1">
                                @foreach ($toolsMenu as $item)
                                    <a href="{{ $item['href'] }}" class="group flex items-center justify-between gap-2.5 rounded-xl px-3 py-2 transition-colors duration-150 hover:bg-[#f2f5f6]">
                                        <div class="flex items-center gap-3 min-w-0">
                                            <span class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-brand-mint-badge transition-colors duration-150 group-hover:bg-brand-green">
                                                <img src="{{ asset('assets/tools/' . $item['icon']) }}" alt="{{ $item['title'] }}" class="size-4.5 object-contain transition duration-150 group-hover:brightness-0 group-hover:invert">
                                            </span>
                                            <div class="min-w-0">
                                                <p class="text-[15px] font-bold leading-5 text-brand-navy">{{ $item['title'] }}</p>
                                                <p class="mt-0.5 text-[13px] font-normal leading-4.5 text-brand-navy-muted">{{ $item['desc'] }}</p>
                                            </div>
                                        </div>
                                        <svg class="size-4 shrink-0 text-brand-navy opacity-0 -translate-x-1 transition-all duration-150 group-hover:opacity-100 group-hover:translate-x-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                        </svg>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </li>

                    <li>
                        <a href="{{ route('pricing.show') }}" class="hover:text-brand-navy transition-colors">Pricing</a>
                    </li>
                    <li>
                        <a href="{{ route('contact.show') }}" class="hover:text-brand-navy transition-colors whitespace-nowrap">Contact Us</a>
                    </li>
                </ul>
            </div>

            <div class="hidden lg:flex items-center gap-5">
                <a href="{{ $siteSettings->register_url }}" class="text-[15px] font-semibold text-black hover:text-brand-dark-green transition-colors">Register</a>
                <a href="{{ $siteSettings->login_url }}" class="inline-flex items-center justify-center rounded-[13px] bg-brand-dark-green px-5 py-2 text-[15px] font-semibold text-white hover:bg-[#056d39] transition-colors">
                    Login
                </a>
            </div>

            <button id="mobile-menu-toggle" type="button" aria-label="Toggle navigation menu" aria-expanded="false" class="lg:hidden inline-flex items-center justify-center rounded-xl border border-brand-border p-2 text-brand-navy hover:bg-brand-mint transition-colors cursor-pointer">
                <svg id="mobile-icon-open" class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <svg id="mobile-icon-close" class="hidden size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        @php
            $mobileGroups = [
                ['id' => 'm-solutions', 'label' => 'Solutions', 'folder' => 'solutions', 'items' => $solutionsMenu],
                ['id' => 'm-resources', 'label' => 'Resources', 'folder' => 'resources', 'items' => $resourcesMenu],
                ['id' => 'm-products', 'label' => 'Products', 'folder' => 'products', 'items' => $productsMenu],
                ['id' => 'm-tools', 'label' => 'Tools', 'folder' => 'tools', 'items' => $toolsMenu],
            ];
        @endphp

        <div id="mobile-menu" class="hidden lg:hidden mt-3 pt-3 border-t border-brand-border max-h-[calc(100dvh-96px)] overflow-y-auto overscroll-contain pr-1" style="-webkit-overflow-scrolling: touch;">
            <div class="space-y-1">
                @foreach ($mobileGroups as $group)
                    <div class="rounded-xl border border-transparent">
                        <button
                            type="button"
                            data-mobile-accordion="{{ $group['id'] }}"
                            aria-expanded="false"
                            aria-controls="{{ $group['id'] }}"
                            class="flex w-full items-center justify-between rounded-xl px-3 py-2.5 text-left text-[15px] font-semibold text-brand-navy hover:bg-brand-mint transition-colors cursor-pointer"
                        >
                            <span>{{ $group['label'] }}</span>
                            <svg data-mobile-chevron class="size-4 text-brand-navy-muted transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                            </svg>
                        </button>

                        <div id="{{ $group['id'] }}" data-mobile-accordion-panel class="hidden pb-2 pt-1 pl-2 pr-1 space-y-0.5">
                            @foreach ($group['items'] as $item)
                                @php
                                    $mobileHref = str_starts_with($item['href'], '#') ? route('home') . $item['href'] : $item['href'];
                                @endphp
                                <a href="{{ $mobileHref }}" class="flex items-center gap-3 rounded-xl px-2.5 py-2 hover:bg-[#f2f5f6] transition-colors">
                                    <span class="flex size-8.5 shrink-0 items-center justify-center rounded-lg bg-brand-mint-badge">
                                        <img src="{{ asset('assets/' . $group['folder'] . '/' . $item['icon']) }}" alt="{{ $item['title'] }}" class="size-4 object-contain">
                                    </span>
                                    <span class="min-w-0">
                                        <span class="block text-[13.5px] font-bold leading-tight text-brand-navy">{{ $item['title'] }}</span>
                                        <span class="block mt-0.5 text-[11.5px] leading-snug text-brand-navy-muted">{{ $item['desc'] }}</span>
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endforeach

                <a href="{{ route('pricing.show') }}" class="block rounded-xl px-3 py-2.5 text-[15px] font-semibold text-brand-navy hover:bg-brand-mint transition-colors">Pricing</a>
                <a href="{{ route('contact.show') }}" class="block rounded-xl px-3 py-2.5 text-[15px] font-semibold text-brand-navy hover:bg-brand-mint transition-colors">Contact Us</a>
            </div>

            <div class="mt-3 pt-3 pb-1 border-t border-brand-border flex items-center gap-3">
                <a href="{{ $siteSettings->register_url }}" class="flex-1 text-center rounded-[13px] border border-brand-border py-2.5 text-[15px] font-semibold text-brand-navy hover:bg-brand-mint transition-colors">Register</a>
                <a href="{{ $siteSettings->login_url }}" class="flex-1 text-center rounded-[13px] bg-brand-dark-green py-2.5 text-[15px] font-semibold text-white hover:bg-[#056d39] transition-colors">Login</a>
            </div>
        </div>
    </nav>
</header>

<script>
    (function () {
        const initMobileNav = function () {
            const toggle = document.getElementById('mobile-menu-toggle');
            const menu = document.getElementById('mobile-menu');
            const iconOpen = document.getElementById('mobile-icon-open');
            const iconClose = document.getElementById('mobile-icon-close');
            const header = toggle ? toggle.closest('header') : null;

            if (!toggle || !menu || toggle.dataset.navBound === '1') return;
            toggle.dataset.navBound = '1';

            function setMenuOpen(open) {
                menu.classList.toggle('hidden', !open);
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                if (iconOpen) iconOpen.classList.toggle('hidden', open);
                if (iconClose) iconClose.classList.toggle('hidden', !open);
                document.body.classList.toggle('overflow-hidden', open && window.innerWidth < 1024);
            }

            toggle.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                setMenuOpen(menu.classList.contains('hidden'));
            });

            menu.querySelectorAll('[data-mobile-accordion]').forEach(function (btn) {
                btn.addEventListener('click', function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    const targetId = btn.getAttribute('data-mobile-accordion');
                    const panel = document.getElementById(targetId);
                    if (!panel) return;
                    const willOpen = panel.classList.contains('hidden');

                    menu.querySelectorAll('[data-mobile-accordion-panel]').forEach(function (p) {
                        p.classList.add('hidden');
                    });
                    menu.querySelectorAll('[data-mobile-accordion]').forEach(function (b) {
                        b.setAttribute('aria-expanded', 'false');
                        const ch = b.querySelector('[data-mobile-chevron]');
                        if (ch) ch.classList.remove('rotate-180');
                    });

                    if (willOpen) {
                        panel.classList.remove('hidden');
                        btn.setAttribute('aria-expanded', 'true');
                        const ch = btn.querySelector('[data-mobile-chevron]');
                        if (ch) ch.classList.add('rotate-180');
                        setTimeout(function () {
                            btn.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
                        }, 50);
                    }
                });
            });

            document.addEventListener('click', function (e) {
                if (!menu.classList.contains('hidden') && header && !header.contains(e.target)) {
                    setMenuOpen(false);
                }
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && !menu.classList.contains('hidden')) {
                    setMenuOpen(false);
                }
            });

            window.addEventListener('resize', function () {
                if (window.innerWidth >= 1024 && !menu.classList.contains('hidden')) {
                    setMenuOpen(false);
                }
            });
        };

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initMobileNav);
        } else {
            initMobileNav();
        }
    })();
</script>
