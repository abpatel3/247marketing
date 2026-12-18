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
    <header class="sticky top-0 z-50 flex h-12 items-center justify-between bg-brand-navy px-4 text-[13px] text-white shadow-sm border-b border-white/10">
        <div class="flex items-center gap-3">
            <button type="button" id="wp-mobile-menu-btn" class="lg:hidden rounded-lg px-2 py-1 hover:bg-[#004c69] cursor-pointer" aria-label="Toggle menu">
                &#9776;
            </button>
            <a href="{{ route('admin.dashboard') }}" class="flex items-center rounded-lg px-2 py-1 hover:bg-[#004c69] transition-colors" aria-label="247Marketing Admin">
                <img src="{{ asset('assets/247marketing-light.svg') }}" alt="247Marketing" class="h-6.5 w-auto object-contain">
            </a>
            <span class="hidden sm:inline-block h-4 w-px bg-white/15"></span>
            <a href="{{ route('admin.blogs.create') }}" class="hidden sm:inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1 text-white/90 hover:bg-[#004c69] hover:text-[#6ee7b7] transition-colors">
                <span class="text-[15px] leading-none font-bold text-brand-green">+</span>
                <span>New Post</span>
            </a>
            <a href="{{ route('admin.case-studies.create') }}" class="hidden md:inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1 text-white/90 hover:bg-[#004c69] hover:text-[#6ee7b7] transition-colors">
                <span class="text-[15px] leading-none font-bold text-brand-green">+</span>
                <span>New Case Study</span>
            </a>
            <a href="{{ route('home') }}" target="_blank" class="hidden sm:inline-flex items-center gap-1 rounded-lg px-2.5 py-1 text-white/85 hover:bg-[#004c69] hover:text-[#6ee7b7] transition-colors">
                <span>Visit Site</span>
                <span aria-hidden="true">&nearr;</span>
            </a>
        </div>

        <div class="flex items-center gap-3">
            <span class="hidden sm:inline text-white/75">Signed in as <strong class="font-semibold text-white">{{ auth()->user()->name ?? 'Admin' }}</strong></span>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="rounded-lg border border-white/15 px-3 py-1 text-xs font-semibold text-white/90 hover:bg-[#004c69] hover:text-white transition-colors cursor-pointer">
                    Log Out
                </button>
            </form>
        </div>
    </header>

    <div class="flex min-h-[calc(100vh-3rem)]">
        {{-- Unified Brand Navy Left Sidebar (fixed/sticky on desktop) --}}
        <aside id="wp-sidebar" class="fixed inset-y-12 left-0 z-40 w-56 -translate-x-full bg-brand-navy text-white transition-transform duration-200 lg:sticky lg:top-12 lg:h-[calc(100vh-3rem)] lg:self-start lg:translate-x-0 shrink-0 border-r border-[#002b3d] overflow-y-auto">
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
                <div class="mb-5 flex items-center justify-between rounded-xl border border-brand-green/50 bg-[#eefaf3] px-4 py-3 text-[13px] font-medium text-brand-navy shadow-2xs">
                    <span>{{ session('status') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" class="text-brand-navy-muted hover:text-brand-navy cursor-pointer">&times;</button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        document.getElementById('wp-mobile-menu-btn')?.addEventListener('click', () => {
            document.getElementById('wp-sidebar')?.classList.toggle('-translate-x-full');
        });
    </script>
</body>
</html>
