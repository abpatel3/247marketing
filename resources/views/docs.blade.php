@extends('layouts.app')

@section('title', 'Docs - 247Marketing Documents')

@section('content')
    @php
        $sections = [
            [
                'heading' => '01. Getting Started',
                'subtitle' => 'Start with the essentials to set up your 247Marketing account.',
                'items' => [
                    [
                        'title' => 'Account Setup',
                        'desc' => 'Create your workspace and configure your business details.',
                        'icon' => 'hugeicons_setup-01.svg',
                    ],
                    [
                        'title' => 'WhatsApp Integration',
                        'desc' => 'Connect your WhatsApp Business API account.',
                        'icon' => 'iconmind_integration-outline-thin.svg',
                    ],
                    [
                        'title' => 'Dashboard Overview',
                        'desc' => 'Explore your dashboard and understand its key sections.',
                        'icon' => 'boxicons_dashboard-alt.svg',
                    ],
                ],
            ],
            [
                'heading' => '02. Campaign Management',
                'subtitle' => 'Create and manage WhatsApp marketing campaigns to reach your audience.',
                'items' => [
                    [
                        'title' => 'Campaigns',
                        'desc' => 'Create, customize and send WhatsApp campaigns.',
                        'icon' => 'uix-sharp_campaign.svg',
                    ],
                    [
                        'title' => 'Bulk Messaging',
                        'desc' => 'Send messages to multiple contacts at once.',
                        'icon' => 'griddy-icons_email-open.svg',
                    ],
                    [
                        'title' => 'Drip Campaigns',
                        'desc' => 'Schedule automated follow-up messages.',
                        'icon' => 'hugeicons_ai-auto-rotate.svg',
                    ],
                    [
                        'title' => 'Templates',
                        'desc' => 'Create and manage WhatsApp message templates.',
                        'icon' => 'andrsrxn_template.svg',
                    ],
                ],
            ],
            [
                'heading' => '03. Automation & Chatbots',
                'subtitle' => 'Automate customer interactions and make communication more efficient.',
                'items' => [
                    [
                        'title' => 'WhatsApp Automation',
                        'desc' => 'Set up automated responses and communication workflows.',
                        'icon' => 'streamline-plump_cog-automation.svg',
                    ],
                    [
                        'title' => 'AI Chatbot',
                        'desc' => 'Handle customer queries through automated conversations.',
                        'icon' => 'eos-icons_ai.svg',
                    ],
                    [
                        'title' => 'Flow Maker',
                        'desc' => 'Create interactive WhatsApp flows to collect customer information.',
                        'icon' => 'Frame 2018776296.svg',
                    ],
                    [
                        'title' => 'Automation Rules',
                        'desc' => 'Configure triggers and actions for automated interactions.',
                        'icon' => 'uix_test-automation.svg',
                    ],
                ],
            ],
            [
                'heading' => '04. Inbox & Contact Management',
                'subtitle' => 'Manage customer conversations, contacts and leads from one place.',
                'items' => [
                    [
                        'title' => 'Team Inbox',
                        'desc' => 'Manage all customer conversations in a shared inbox.',
                        'icon' => 'akar-icons_people-group.svg',
                    ],
                    [
                        'title' => 'Multi-Agent Management',
                        'desc' => 'Assign conversations to team members.',
                        'icon' => 'fluent-mdl2_recruitment-management.svg',
                    ],
                    [
                        'title' => 'Contact Management',
                        'desc' => 'Import, organize and manage customer contacts.',
                        'icon' => 'fluent-mdl2_contact-card-settings.svg',
                    ],
                    [
                        'title' => 'Lead Capture',
                        'desc' => 'Capture and manage potential customer enquiries.',
                        'icon' => 'uix-sharp_lead-filter.svg',
                    ],
                ],
            ],
            [
                'heading' => '05. Analytics & Reporting',
                'subtitle' => 'Track your marketing activities and understand campaign performance.',
                'items' => [
                    [
                        'title' => 'Analytics Dashboard',
                        'desc' => 'View important campaign and communication metrics.',
                        'icon' => 'carbon_analytics.svg',
                    ],
                    [
                        'title' => 'Delivery Reports',
                        'desc' => 'Monitor sent, delivered and failed messages.',
                        'icon' => 'carbon_report.svg',
                    ],
                    [
                        'title' => 'Campaign Performance',
                        'desc' => 'Review engagement and campaign results.',
                        'icon' => 'uix_performance-chart.svg',
                    ],
                ],
            ],
            [
                'heading' => '06. Account & Support',
                'subtitle' => 'Manage your account and get assistance whenever needed.',
                'items' => [
                    [
                        'title' => 'Account Settings',
                        'desc' => 'Update your profile and business preferences.',
                        'icon' => 'ant-design_setting-outlined.svg',
                    ],
                    [
                        'title' => 'Team Management',
                        'desc' => 'Manage team members and their access.',
                        'icon' => 'ix_user-management-settings.svg',
                    ],
                    [
                        'title' => 'Troubleshooting',
                        'desc' => 'Find help with common platform issues.',
                        'icon' => 'clarity_error-line.svg',
                    ],
                    [
                        'title' => 'Customer Support',
                        'desc' => 'Connect with our support team for assistance.',
                        'icon' => 'bx_support.svg',
                    ],
                ],
            ],
        ];
    @endphp

    {{-- Hero Search Banner --}}
    <section class="help-hero-bg -mt-20 pt-36 pb-16 sm:pt-40 sm:pb-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 data-aos="fade-up" class="text-[32px] sm:text-[42px] lg:text-[46px] font-bold leading-[1.18] tracking-[-0.02em] text-[#051c22]">
                247Marketing <span class="text-brand-dark-green">Documents</span>
            </h1>
            <p data-aos="fade-up" data-aos-delay="40" class="mt-2.5 text-[14.5px] sm:text-[15.5px] font-bold text-[#051c22]">
                Everything You Need to Know About 24x7Marketing
            </p>
            <p data-aos="fade-up" data-aos-delay="80" class="mt-2 mx-auto max-w-150 text-[13.5px] sm:text-[14.5px] leading-[1.65] text-brand-navy-muted">
                Get familiar with 247Marketing and learn how to manage WhatsApp campaigns, automate conversations and simplify customer communication.
            </p>

            <form id="docs-search-form" data-aos="fade-up" data-aos-delay="120" class="mt-7 mx-auto max-w-135">
                <div class="flex items-center gap-2 rounded-xl border border-brand-border bg-white p-1.5 shadow-[0_6px_20px_rgba(0,59,82,0.05)]">
                    <span class="pl-3 text-[#848484]">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35m1.85-5.15a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                        </svg>
                    </span>
                    <input
                        id="docs-search-input"
                        type="search"
                        placeholder="Search documentation guides, campaigns, automation, inbox..."
                        class="w-full bg-transparent py-2 text-[13px] text-brand-navy placeholder:text-[#848484] focus:outline-none"
                    >
                    <button
                        type="submit"
                        class="shrink-0 rounded-[9px] bg-brand-dark-green hover:bg-[#056d3a] px-4 py-2 text-[12.5px] font-semibold text-white transition-colors cursor-pointer"
                    >
                        Search
                    </button>
                </div>
            </form>
        </div>
    </section>

    {{-- Documentation Categories --}}
    <section class="py-12 sm:py-16 lg:py-20 bg-white">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="divide-y divide-[#e8eff2]">
                @foreach ($sections as $index => $section)
                    <div class="docs-section {{ $index === 0 ? 'pb-12' : 'py-12' }} {{ $loop->last ? 'pb-0' : '' }}" data-aos="fade-up">
                        <div class="mb-6">
                            <h2 class="text-[22px] sm:text-[24px] font-bold text-brand-navy">
                                {{ $section['heading'] }}
                            </h2>
                            <p class="mt-1 text-[13.5px] text-brand-navy-muted">
                                {{ $section['subtitle'] }}
                            </p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                            @foreach ($section['items'] as $item)
                                <a
                                    href="{{ route('help.show') }}"
                                    data-doc-card
                                    data-doc-search="{{ strtolower($item['title'] . ' ' . $item['desc'] . ' ' . $section['heading']) }}"
                                    class="group block rounded-2xl border border-brand-border bg-white p-6 transition-all duration-200 hover:border-[#86efac] hover:bg-linear-to-br hover:from-[#dbf5e7] hover:via-[#eaf9f1] hover:to-[#f5fcf8] hover:shadow-[0_10px_28px_rgba(6,130,69,0.08)]"
                                >
                                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-[10px] bg-[#eefaf3] transition-colors duration-200 group-hover:bg-brand-mint-badge">
                                        <img
                                            src="{{ asset('assets/docs/' . rawurlencode($item['icon'])) }}"
                                            alt="{{ $item['title'] }}"
                                            class="h-4.5 w-4.5 object-contain"
                                        >
                                    </span>
                                    <h3 class="mt-4 text-[15.5px] font-bold text-brand-navy">
                                        {{ $item['title'] }}
                                    </h3>
                                    <p class="mt-1.5 text-[13px] leading-[1.6] text-brand-navy-muted">
                                        {{ $item['desc'] }}
                                    </p>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <div id="docs-empty-state" class="hidden rounded-2xl border border-brand-border bg-[#f7fbf9] p-10 text-center">
                <p class="text-[16px] font-bold text-brand-navy">No matching documentation found</p>
                <p class="mt-1.5 text-[13.5px] text-brand-navy-muted">Try another keyword such as campaigns, automation, inbox, or templates.</p>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('docs-search-form');
            const input = document.getElementById('docs-search-input');
            const sections = document.querySelectorAll('.docs-section');
            const emptyState = document.getElementById('docs-empty-state');

            function filterDocs() {
                const query = (input.value || '').trim().toLowerCase();
                let totalVisible = 0;

                sections.forEach(function (section) {
                    const cards = section.querySelectorAll('[data-doc-card]');
                    let sectionVisible = 0;

                    cards.forEach(function (card) {
                        const haystack = card.dataset.docSearch || '';
                        const match = !query || haystack.includes(query);
                        card.classList.toggle('hidden', !match);
                        if (match) {
                            sectionVisible++;
                            totalVisible++;
                        }
                    });

                    section.classList.toggle('hidden', sectionVisible === 0);
                });

                emptyState.classList.toggle('hidden', totalVisible > 0);
            }

            if (form && input) {
                form.addEventListener('submit', function (e) {
                    e.preventDefault();
                    filterDocs();
                });
                input.addEventListener('input', filterDocs);
            }
        });
    </script>
@endpush
