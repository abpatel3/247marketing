<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - 247Marketing')</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .wp-admin-body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif !important;
            font-size: 13px;
            line-height: 1.45;
            -webkit-font-smoothing: subpixel-antialiased;
        }
        .wp-admin-body h1 {
            font-weight: 400;
            letter-spacing: -0.01em;
        }
        .wp-admin-body h2, .wp-admin-body h3 {
            font-weight: 600;
        }
        .wp-admin-body aside nav a {
            font-weight: 400;
        }
        .wp-admin-body aside nav a.bg-brand-dark-green {
            font-weight: 600;
        }
        .wp-admin-body table th {
            font-weight: 600;
        }
    </style>
</head>
<body class="wp-admin-body min-h-screen bg-[#f0f0f1] text-[#1d2327]">
    {{-- Top Admin Bar --}}
    <header class="sticky top-0 z-50 flex h-14 items-center justify-between bg-brand-navy px-4 text-[13px] text-white shadow-sm border-b border-white/10">
        <div class="flex items-center gap-3">
            <button type="button" id="wp-mobile-menu-btn" class="lg:hidden rounded-lg px-2 py-1 hover:bg-[#004c69] cursor-pointer" aria-label="Toggle menu">
                &#9776;
            </button>
            <a href="{{ route('admin.dashboard') }}" class="flex items-center rounded-lg px-2 py-1 hover:bg-[#004c69] transition-colors lg:w-48" aria-label="247Marketing Admin">
                <img src="{{ asset('assets/247marketing-light.svg') }}" alt="247Marketing" class="h-8 sm:h-9 w-auto max-w-full object-contain">
            </a>
            <span class="hidden sm:inline-block h-5 w-px bg-white/15"></span>
            <a href="{{ route('home') }}" target="_blank" class="hidden sm:inline-flex items-center gap-1 rounded-lg px-2.5 py-1 text-white/85 hover:bg-[#004c69] hover:text-[#6ee7b7] transition-colors">
                <span>Visit Site</span>
                <span aria-hidden="true">&nearr;</span>
            </a>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('admin.cache.clear') }}" class="inline-flex items-center gap-1.5 rounded-lg border border-white/15 bg-white/5 px-2.5 py-1 text-xs font-semibold text-white/90 hover:bg-brand-dark-green hover:border-brand-dark-green hover:text-white transition-colors" title="Clear config, route, view, and app cache">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                <span class="hidden sm:inline">Clear Cache</span>
            </a>
            <span class="hidden md:inline text-white/75">Signed in as <strong class="font-semibold text-white">{{ auth()->user()->name ?? 'Admin' }}</strong></span>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="rounded-lg border border-white/15 px-3 py-1 text-xs font-semibold text-white/90 hover:bg-[#004c69] hover:text-white transition-colors cursor-pointer">
                    Log Out
                </button>
            </form>
        </div>
    </header>

    <div class="flex min-h-[calc(100vh-3.5rem)]">
        {{-- Unified Brand Navy Left Sidebar (fixed/sticky on desktop) --}}
        <aside id="wp-sidebar" class="fixed inset-y-14 left-0 z-40 w-56 -translate-x-full bg-brand-navy text-white transition-transform duration-200 lg:sticky lg:top-14 lg:h-[calc(100vh-3.5rem)] lg:self-start lg:translate-x-0 shrink-0 border-r border-[#002b3d] overflow-y-auto">
            <nav class="py-3 px-2.5 text-[13px] space-y-3.5" aria-label="Admin navigation">
                {{-- Overview --}}
                <div class="space-y-1">
                    <p class="px-3 text-[10px] font-bold uppercase tracking-[0.08em] text-white/45 mb-1.5">Overview</p>
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 font-semibold transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-brand-dark-green text-white shadow-xs' : 'text-white/80 hover:bg-[#004c69] hover:text-white' }}">
                        <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('admin.visitors.index') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 font-semibold transition-colors {{ request()->routeIs('admin.visitors.*') ? 'bg-brand-dark-green text-white shadow-xs' : 'text-white/80 hover:bg-[#004c69] hover:text-white' }}">
                        <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>Visitor Logs (IP)</span>
                    </a>
                </div>

                {{-- Content --}}
                <div class="space-y-1">
                    <p class="px-3 text-[10px] font-bold uppercase tracking-[0.08em] text-white/45 mb-1.5">Content</p>
                    <a href="{{ route('admin.blogs.index') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 font-semibold transition-colors {{ request()->routeIs('admin.blogs.*') ? 'bg-brand-dark-green text-white shadow-xs' : 'text-white/80 hover:bg-[#004c69] hover:text-white' }}">
                        <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                        </svg>
                        <span>Blog Posts</span>
                    </a>
                    @if (request()->routeIs('admin.blogs.*'))
                        <div class="ml-3 pl-3 border-l border-white/15 space-y-0.5 py-1 text-[12px]">
                            <a href="{{ route('admin.blogs.index') }}" class="block rounded-lg px-2.5 py-1 {{ request()->routeIs('admin.blogs.index') && ! request()->has('status') ? 'font-semibold text-[#6ee7b7]' : 'text-white/70 hover:text-white' }}">All Posts</a>
                            <a href="{{ route('admin.blogs.create') }}" class="block rounded-lg px-2.5 py-1 {{ request()->routeIs('admin.blogs.create') ? 'font-semibold text-[#6ee7b7]' : 'text-white/70 hover:text-white' }}">Add New Post</a>
                            <a href="{{ route('admin.blogs.index', ['status' => 'published']) }}" class="block rounded-lg px-2.5 py-1 {{ request('status') === 'published' ? 'font-semibold text-[#6ee7b7]' : 'text-white/70 hover:text-white' }}">Published</a>
                            <a href="{{ route('admin.blogs.index', ['status' => 'draft']) }}" class="block rounded-lg px-2.5 py-1 {{ request('status') === 'draft' ? 'font-semibold text-[#6ee7b7]' : 'text-white/70 hover:text-white' }}">Drafts</a>
                        </div>
                    @endif

                    <a href="{{ route('admin.case-studies.index') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 font-semibold transition-colors {{ request()->routeIs('admin.case-studies.*') ? 'bg-brand-dark-green text-white shadow-xs' : 'text-white/80 hover:bg-[#004c69] hover:text-white' }}">
                        <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>Case Studies</span>
                    </a>

                    <a href="{{ route('admin.events.index') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 font-semibold transition-colors {{ request()->routeIs('admin.events.*') ? 'bg-brand-dark-green text-white shadow-xs' : 'text-white/80 hover:bg-[#004c69] hover:text-white' }}">
                        <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <span>Events</span>
                    </a>

                    <a href="{{ route('admin.faqs.index') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 font-semibold transition-colors {{ request()->routeIs('admin.faqs.*') ? 'bg-brand-dark-green text-white shadow-xs' : 'text-white/80 hover:bg-[#004c69] hover:text-white' }}">
                        <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>FAQs</span>
                    </a>
                </div>

                {{-- Website & Leads --}}
                <div class="space-y-1">
                    <p class="px-3 text-[10px] font-bold uppercase tracking-[0.08em] text-white/45 mb-1.5">Website &amp; Leads</p>

                    <a href="{{ route('admin.industries.index') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 font-semibold transition-colors {{ request()->routeIs('admin.industries.*') ? 'bg-brand-dark-green text-white shadow-xs' : 'text-white/80 hover:bg-[#004c69] hover:text-white' }}">
                        <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                        <span>Industries</span>
                    </a>

                    <a href="{{ route('admin.testimonials.index') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 font-semibold transition-colors {{ request()->routeIs('admin.testimonials.*') ? 'bg-brand-dark-green text-white shadow-xs' : 'text-white/80 hover:bg-[#004c69] hover:text-white' }}">
                        <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                        </svg>
                        <span>Testimonials</span>
                    </a>

                    <a href="{{ route('admin.pricing-plans.index') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 font-semibold transition-colors {{ request()->routeIs('admin.pricing-plans.*') ? 'bg-brand-dark-green text-white shadow-xs' : 'text-white/80 hover:bg-[#004c69] hover:text-white' }}">
                        <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Pricing Plans</span>
                    </a>

                    @php
                        $newInquiriesCount = \App\Models\ContactInquiry::where('status', 'new')->count();
                    @endphp
                    <a href="{{ route('admin.inquiries.index') }}" class="flex items-center justify-between gap-2 rounded-xl px-3 py-2 font-semibold transition-colors {{ request()->routeIs('admin.inquiries.*') ? 'bg-brand-dark-green text-white shadow-xs' : 'text-white/80 hover:bg-[#004c69] hover:text-white' }}">
                        <span class="flex items-center gap-2.5">
                            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <span>Inquiries</span>
                        </span>
                        @if ($newInquiriesCount > 0)
                            <span class="rounded-full bg-brand-green px-2 py-0.5 text-[10.5px] font-bold text-white">{{ $newInquiriesCount }}</span>
                        @endif
                    </a>
                </div>

                {{-- Configuration --}}
                <div class="space-y-1">
                    <p class="px-3 text-[10px] font-bold uppercase tracking-[0.08em] text-white/45 mb-1.5">Settings</p>

                    @php
                        $isNoticeLive = \App\Models\SiteNotification::current()->is_active;
                        $promoPopupRecord = \App\Models\PromotionalPopup::current();
                        $isPromoLive = $promoPopupRecord->is_active && (bool) $promoPopupRecord->image_path;
                        $crmSettings = \App\Models\SiteSetting::current();
                        $isCrmLive = $crmSettings->crm_webhook_enabled && filled($crmSettings->crm_webhook_url);
                    @endphp

                    <a href="{{ route('admin.site-notification.edit') }}" class="flex items-center justify-between gap-2 rounded-xl px-3 py-2 font-semibold transition-colors {{ request()->routeIs('admin.site-notification.*') ? 'bg-brand-dark-green text-white shadow-xs' : 'text-white/80 hover:bg-[#004c69] hover:text-white' }}">
                        <span class="flex items-center gap-2.5">
                            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                            </svg>
                            <span>Site Notice</span>
                        </span>
                        @if ($isNoticeLive)
                            <span class="rounded-full bg-red-500 px-2 py-0.5 text-[10px] font-bold uppercase text-white">LIVE</span>
                        @endif
                    </a>

                    <a href="{{ route('admin.promo-popup.edit') }}" class="flex items-center justify-between gap-2 rounded-xl px-3 py-2 font-semibold transition-colors {{ request()->routeIs('admin.promo-popup.*') ? 'bg-brand-dark-green text-white shadow-xs' : 'text-white/80 hover:bg-[#004c69] hover:text-white' }}">
                        <span class="flex items-center gap-2.5">
                            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span>Promo Popup</span>
                        </span>
                        @if ($isPromoLive)
                            <span class="rounded-full bg-brand-green px-2 py-0.5 text-[10px] font-bold uppercase text-white">LIVE</span>
                        @endif
                    </a>

                    <a href="{{ route('admin.general-settings.edit') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 font-semibold transition-colors {{ request()->routeIs('admin.general-settings.*') ? 'bg-brand-dark-green text-white shadow-xs' : 'text-white/80 hover:bg-[#004c69] hover:text-white' }}">
                        <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>General Details</span>
                    </a>

                    <a href="{{ route('admin.crm-webhook.edit') }}" class="flex items-center justify-between gap-2 rounded-xl px-3 py-2 font-semibold transition-colors {{ request()->routeIs('admin.crm-webhook.*') ? 'bg-brand-dark-green text-white shadow-xs' : 'text-white/80 hover:bg-[#004c69] hover:text-white' }}">
                        <span class="flex items-center gap-2.5">
                            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                            <span>CRM Webhook</span>
                        </span>
                        @if ($isCrmLive)
                            <span class="rounded-full bg-brand-green px-2 py-0.5 text-[10px] font-bold uppercase text-white">LIVE</span>
                        @endif
                    </a>

                    <a href="{{ route('admin.page-seos.index') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 font-semibold transition-colors {{ request()->routeIs('admin.page-seos.*') ? 'bg-brand-dark-green text-white shadow-xs' : 'text-white/80 hover:bg-[#004c69] hover:text-white' }}">
                        <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
                        </svg>
                        <span>Page SEO &amp; AEO</span>
                    </a>

                    <a href="{{ route('admin.users.index') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 font-semibold transition-colors {{ request()->routeIs('admin.users.*') ? 'bg-brand-dark-green text-white shadow-xs' : 'text-white/80 hover:bg-[#004c69] hover:text-white' }}">
                        <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <span>Admin Users</span>
                    </a>
                </div>
            </nav>
        </aside>

        {{-- Main Workspace --}}
        <main class="flex-1 min-w-0 p-5 sm:p-7">
            @if (session('status'))
                <div data-auto-dismiss class="mb-5 flex items-center justify-between rounded-xl border border-brand-green/50 bg-[#eefaf3] px-4 py-3 text-[13px] font-medium text-brand-navy shadow-2xs transition-all duration-300">
                    <span>{{ session('status') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" class="text-brand-navy-muted hover:text-brand-navy cursor-pointer">&times;</button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    {{-- Custom Action Confirmation Modal --}}
    <div id="admin-confirm-modal" class="fixed inset-0 z-[120] hidden items-center justify-center bg-[#002838]/55 p-4 backdrop-blur-[2px]" role="dialog" aria-modal="true" aria-labelledby="admin-confirm-title">
        <div class="w-full max-w-[400px] rounded-2xl border border-brand-border bg-white p-6 shadow-[0_24px_60px_rgba(0,40,56,0.24)]">
            <div class="flex items-start gap-3.5">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-red-50 text-red-600">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </div>
                <div class="min-w-0 flex-1">
                    <h3 id="admin-confirm-title" class="text-[16px] font-bold text-brand-navy leading-snug">Confirm Action</h3>
                    <p id="admin-confirm-message" class="mt-1 text-[13px] leading-relaxed text-brand-navy-muted">Are you sure you want to continue?</p>
                </div>
            </div>
            <div class="mt-5 flex items-center justify-end gap-2.5">
                <button type="button" id="admin-confirm-cancel" class="rounded-xl border border-brand-border bg-white px-4 py-2 text-[13px] font-semibold text-brand-navy hover:bg-[#f6f7f7] transition-colors cursor-pointer">
                    Cancel
                </button>
                <button type="button" id="admin-confirm-ok" class="rounded-xl bg-red-600 px-4 py-2 text-[13px] font-semibold text-white hover:bg-red-700 shadow-xs transition-colors cursor-pointer">
                    Delete
                </button>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('wp-mobile-menu-btn')?.addEventListener('click', () => {
            document.getElementById('wp-sidebar')?.classList.toggle('-translate-x-full');
        });

        // Global AJAX form submission handler for Admin Panel (no full page reload)
        (function () {
            const mainEl = document.querySelector('main');
            if (!mainEl) return;

            const confirmModal = document.getElementById('admin-confirm-modal');
            const confirmTitle = document.getElementById('admin-confirm-title');
            const confirmMessage = document.getElementById('admin-confirm-message');
            const confirmOk = document.getElementById('admin-confirm-ok');
            const confirmCancel = document.getElementById('admin-confirm-cancel');
            let pendingConfirmResolve = null;

            function openConfirmModal(message, title = 'Confirm Action', btnText = 'Delete') {
                if (!confirmModal) return Promise.resolve(true);
                confirmTitle.textContent = title;
                confirmMessage.textContent = message;
                confirmOk.textContent = btnText;
                confirmModal.classList.remove('hidden');
                confirmModal.classList.add('flex');
                confirmOk.focus();

                return new Promise(resolve => {
                    pendingConfirmResolve = resolve;
                });
            }

            function closeConfirmModal(result) {
                if (!confirmModal) return;
                confirmModal.classList.add('hidden');
                confirmModal.classList.remove('flex');
                if (pendingConfirmResolve) {
                    const resolve = pendingConfirmResolve;
                    pendingConfirmResolve = null;
                    resolve(result);
                }
            }

            confirmOk?.addEventListener('click', () => closeConfirmModal(true));
            confirmCancel?.addEventListener('click', () => closeConfirmModal(false));
            confirmModal?.addEventListener('click', (e) => {
                if (e.target === confirmModal) closeConfirmModal(false);
            });
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && confirmModal && !confirmModal.classList.contains('hidden')) {
                    closeConfirmModal(false);
                }
            });

            function scheduleAutoDismiss(container = document) {
                container.querySelectorAll('[data-auto-dismiss]').forEach(el => {
                    if (el.dataset.dismissScheduled) return;
                    el.dataset.dismissScheduled = '1';
                    setTimeout(() => {
                        el.style.opacity = '0';
                        el.style.transform = 'translateY(-4px)';
                        setTimeout(() => el.remove(), 300);
                    }, 2000);
                });
            }

            scheduleAutoDismiss(mainEl);

            function showToast(message, type = 'success') {
                document.getElementById('admin-ajax-toast')?.remove();
                const toast = document.createElement('div');
                toast.id = 'admin-ajax-toast';
                toast.className = 'fixed bottom-5 right-5 z-[100] max-w-sm rounded-xl border px-4 py-3 text-[13px] font-semibold shadow-lg transition-all duration-300 ' +
                    (type === 'error'
                        ? 'border-red-200 bg-red-50 text-red-700'
                        : 'border-brand-green/50 bg-[#eefaf3] text-brand-navy');
                toast.textContent = message;
                document.body.appendChild(toast);
                setTimeout(() => {
                    toast.style.opacity = '0';
                    setTimeout(() => toast.remove(), 300);
                }, 2000);
            }

            function showValidationErrors(errors) {
                document.getElementById('admin-ajax-errors')?.remove();
                const box = document.createElement('div');
                box.id = 'admin-ajax-errors';
                box.className = 'mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-[13px] text-red-700';
                const list = Object.values(errors || {}).flat();
                const itemsHtml = list.map(msg => `<li>${String(msg).replace(/</g, '&lt;').replace(/>/g, '&gt;')}</li>`).join('');
                box.innerHTML = `<div class="flex items-start justify-between gap-3"><div><p class="font-bold mb-1">Please fix the following errors:</p><ul class="list-disc pl-5 space-y-0.5">${itemsHtml}</ul></div><button type="button" onclick="this.closest('#admin-ajax-errors').remove()" class="text-red-500 hover:text-red-800 cursor-pointer text-base leading-none">&times;</button></div>`;
                mainEl.prepend(box);
                box.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }

            function runInlineScripts(container) {
                container.querySelectorAll('script').forEach(oldScript => {
                    const newScript = document.createElement('script');
                    for (const attr of oldScript.attributes) {
                        newScript.setAttribute(attr.name, attr.value);
                    }
                    newScript.textContent = oldScript.textContent;
                    oldScript.replaceWith(newScript);
                });
            }

            async function ajaxLoadGet(url, restoreFocus = null) {
                try {
                    const res = await fetch(url, {
                        method: 'GET',
                        headers: { 'X-Requested-With': 'XMLHttpRequest' },
                        redirect: 'follow',
                    });

                    if (res.redirected && res.url.includes('/admin/login')) {
                        window.location.href = res.url;
                        return;
                    }

                    if (!res.ok) {
                        showToast(`Failed to load (${res.status}).`, 'error');
                        return;
                    }

                    const html = await res.text();
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    const nextMain = doc.querySelector('main');

                    if (!nextMain) {
                        window.location.href = url;
                        return;
                    }

                    mainEl.innerHTML = nextMain.innerHTML;
                    runInlineScripts(mainEl);
                    scheduleAutoDismiss(mainEl);

                    // Sync sidebar badges (e.g. Inquiries count, LIVE pills)
                    const nextSidebarNav = doc.querySelector('#wp-sidebar nav');
                    const curSidebarNav = document.querySelector('#wp-sidebar nav');
                    if (nextSidebarNav && curSidebarNav) {
                        curSidebarNav.innerHTML = nextSidebarNav.innerHTML;
                    }

                    if (doc.title) {
                        document.title = doc.title;
                    }

                    if (restoreFocus && restoreFocus.name) {
                        const nextInput = mainEl.querySelector(`form input[name="${CSS.escape(restoreFocus.name)}"]`);
                        if (nextInput) {
                            nextInput.focus();
                            if (typeof restoreFocus.start === 'number' && typeof nextInput.setSelectionRange === 'function') {
                                try {
                                    nextInput.setSelectionRange(restoreFocus.start, restoreFocus.end);
                                } catch (_) {}
                            }
                        }
                    }

                    // Keep browser URL clean (strip query params like ?q=...&status=...)
                    if (window.location.search) {
                        window.history.replaceState({}, '', window.location.pathname);
                    }
                } catch (err) {
                    showToast('Network error while filtering.', 'error');
                }
            }

            // Live search debounce on Admin GET filter forms (no page reload, no ?q= in URL)
            let searchDebounceTimer = null;
            document.addEventListener('input', function (e) {
                const input = e.target;
                if (!(input instanceof HTMLInputElement)) return;
                if (!mainEl.contains(input)) return;
                const form = input.closest('form');
                if (!form || form.hasAttribute('data-no-ajax')) return;
                if ((form.getAttribute('method') || 'GET').toUpperCase() !== 'GET') return;
                if (input.name !== 'q' && input.name !== 'search') return;

                clearTimeout(searchDebounceTimer);
                searchDebounceTimer = setTimeout(() => {
                    const params = new URLSearchParams(new FormData(form));
                    for (const [k, v] of [...params.entries()]) {
                        if (v === '') params.delete(k);
                    }
                    const base = (form.getAttribute('action') || window.location.pathname).split('?')[0];
                    const targetUrl = params.toString() ? `${base}?${params.toString()}` : base;
                    ajaxLoadGet(targetUrl, {
                        name: input.name,
                        start: input.selectionStart,
                        end: input.selectionEnd,
                    });
                }, 300);
            });

            // Intercept same-page filter tabs & pagination links (?status=..., ?page=..., etc.) via AJAX
            document.addEventListener('click', function (e) {
                const link = e.target.closest('a[href]');
                if (!link || !mainEl.contains(link)) return;
                if (link.hasAttribute('data-no-ajax') || link.target === '_blank') return;

                const href = link.getAttribute('href') || '';
                if (!href.includes('?')) return;

                let parsed;
                try {
                    parsed = new URL(href, window.location.origin);
                } catch (_) {
                    return;
                }

                if (parsed.origin !== window.location.origin) return;
                if (parsed.pathname !== window.location.pathname) return;

                e.preventDefault();
                ajaxLoadGet(parsed.toString());
            });

            // Bulk Selection & Bulk Action Sync (delegated so it works after AJAX swaps)
            function syncBulkBar() {
                const form = mainEl.querySelector('[data-bulk-form]');
                if (!form) return;
                const rowChecks = [...mainEl.querySelectorAll('.bulk-row-check')];
                const checked = rowChecks.filter(cb => cb.checked);
                const selectAll = mainEl.querySelector('.bulk-select-all');
                const countEl = form.querySelector('[data-bulk-count]');
                const idsWrap = form.querySelector('[data-bulk-ids]');

                if (countEl) countEl.textContent = String(checked.length);
                if (selectAll) {
                    selectAll.checked = rowChecks.length > 0 && checked.length === rowChecks.length;
                    selectAll.indeterminate = checked.length > 0 && checked.length < rowChecks.length;
                }
                if (idsWrap) {
                    idsWrap.innerHTML = '';
                    checked.forEach(cb => {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 'ids[]';
                        input.value = cb.value;
                        idsWrap.appendChild(input);
                    });
                }
                if (checked.length > 0) {
                    form.classList.remove('hidden');
                    form.classList.add('flex');
                } else {
                    form.classList.add('hidden');
                    form.classList.remove('flex');
                }
            }

            document.addEventListener('change', function (e) {
                const target = e.target;
                if (!(target instanceof HTMLInputElement)) return;
                if (!mainEl.contains(target)) return;

                if (target.classList.contains('bulk-select-all')) {
                    mainEl.querySelectorAll('.bulk-row-check').forEach(cb => {
                        cb.checked = target.checked;
                    });
                    syncBulkBar();
                } else if (target.classList.contains('bulk-row-check')) {
                    syncBulkBar();
                }
            });

            document.addEventListener('click', function (e) {
                const clearBtn = e.target.closest('[data-bulk-clear]');
                if (!clearBtn || !mainEl.contains(clearBtn)) return;
                mainEl.querySelectorAll('.bulk-row-check, .bulk-select-all').forEach(cb => {
                    cb.checked = false;
                    cb.indeterminate = false;
                });
                syncBulkBar();
            });

            document.addEventListener('submit', async function (e) {
                const form = e.target;
                if (!(form instanceof HTMLFormElement)) return;
                if (!mainEl.contains(form)) return;
                if (form.hasAttribute('data-no-ajax')) return;

                if (form.hasAttribute('data-bulk-form')) {
                    syncBulkBar();
                    const actionVal = form.querySelector('select[name="action"]')?.value || '';
                    const count = mainEl.querySelectorAll('.bulk-row-check:checked').length;
                    if (count === 0) {
                        e.preventDefault();
                        showToast('Please select at least one item.', 'error');
                        return;
                    }
                    if (!actionVal) {
                        e.preventDefault();
                        showToast('Please choose a bulk action.', 'error');
                        return;
                    }
                    if (actionVal === 'delete') {
                        form.setAttribute('data-confirm', `Are you sure you want to delete ${count} selected item(s)?`);
                        form.setAttribute('data-confirm-title', 'Confirm Bulk Delete');
                        form.setAttribute('data-confirm-btn', `Delete (${count})`);
                    } else {
                        form.removeAttribute('data-confirm');
                        form.removeAttribute('data-confirm-title');
                        form.removeAttribute('data-confirm-btn');
                    }
                }

                const method = (form.getAttribute('method') || 'GET').toUpperCase();
                if (method === 'GET') {
                    e.preventDefault();
                    clearTimeout(searchDebounceTimer);
                    const params = new URLSearchParams(new FormData(form));
                    for (const [k, v] of [...params.entries()]) {
                        if (v === '') params.delete(k);
                    }
                    const base = (form.getAttribute('action') || window.location.pathname).split('?')[0];
                    const targetUrl = params.toString() ? `${base}?${params.toString()}` : base;
                    await ajaxLoadGet(targetUrl);
                    return;
                }

                const action = form.getAttribute('action') || window.location.href;
                if (action.includes('/admin/logout')) return;

                e.preventDefault();

                // Show custom confirmation popup instead of native browser confirm()
                if (form.hasAttribute('data-confirm')) {
                    const confirmed = await openConfirmModal(
                        form.getAttribute('data-confirm') || 'Are you sure you want to continue?',
                        form.getAttribute('data-confirm-title') || 'Confirm Action',
                        form.getAttribute('data-confirm-btn') || 'Delete'
                    );
                    if (!confirmed) return;
                }

                document.getElementById('admin-ajax-errors')?.remove();

                const submitter = e.submitter || form.querySelector('button[type="submit"], input[type="submit"]');
                const originalText = submitter ? (submitter.tagName === 'BUTTON' ? submitter.innerHTML : submitter.value) : '';
                if (submitter) {
                    submitter.disabled = true;
                    submitter.classList.add('opacity-70', 'cursor-wait');
                }

                try {
                    const formData = new FormData(form);
                    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

                    const res = await fetch(action, {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                            ...(csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : {}),
                        },
                        body: formData,
                        redirect: 'follow',
                    });

                    if (res.redirected && res.url.includes('/admin/login')) {
                        window.location.href = res.url;
                        return;
                    }

                    const contentType = res.headers.get('content-type') || '';

                    if (res.status === 422 && contentType.includes('application/json')) {
                        const data = await res.json();
                        showValidationErrors(data.errors);
                        showToast(data.message || 'Validation failed.', 'error');
                        return;
                    }

                    if (res.status === 419) {
                        showToast('Session expired. Refreshing page...', 'error');
                        setTimeout(() => window.location.reload(), 1200);
                        return;
                    }

                    if (!res.ok) {
                        showToast(`Request failed (${res.status}). Please try again.`, 'error');
                        return;
                    }

                    if (contentType.includes('application/json')) {
                        const data = await res.json();
                        showToast(data.message || 'Saved successfully.');
                        return;
                    }

                    const html = await res.text();
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    const nextMain = doc.querySelector('main');

                    if (!nextMain) {
                        window.location.href = res.url || window.location.href;
                        return;
                    }

                    mainEl.innerHTML = nextMain.innerHTML;
                    runInlineScripts(mainEl);
                    scheduleAutoDismiss(mainEl);

                    // Sync sidebar badges (e.g. Inquiries count, LIVE pills)
                    const nextSidebarNav = doc.querySelector('#wp-sidebar nav');
                    const curSidebarNav = document.querySelector('#wp-sidebar nav');
                    if (nextSidebarNav && curSidebarNav) {
                        curSidebarNav.innerHTML = nextSidebarNav.innerHTML;
                    }

                    if (res.url && res.url !== window.location.href) {
                        window.history.pushState({}, '', res.url);
                    }
                    if (doc.title) {
                        document.title = doc.title;
                    }

                    const statusEl = mainEl.querySelector('[class*="bg-[#eefaf3]"] span');
                    showToast(statusEl ? statusEl.textContent.trim() : 'Saved successfully.');
                } catch (err) {
                    showToast('Network error. Falling back to normal submit...', 'error');
                    form.setAttribute('data-no-ajax', 'true');
                    form.submit();
                } finally {
                    if (submitter && submitter.isConnected) {
                        submitter.disabled = false;
                        submitter.classList.remove('opacity-70', 'cursor-wait');
                        if (submitter.tagName === 'BUTTON') {
                            submitter.innerHTML = originalText;
                        } else {
                            submitter.value = originalText;
                        }
                    }
                }
            });
        })();
    </script>
</body>
</html>
