@extends('layouts.admin')

@section('title', 'Dashboard - Admin | 247Marketing')

@section('content')
    @php
        $days = (int) request('days', 14);
        if (! in_array($days, [7, 14, 30], true)) {
            $days = 14;
        }

        $startDate = now()->subDays($days - 1)->startOfDay();
        $today = now()->toDateString();

        $todayUnique = \App\Models\SiteVisit::excludeInternal()
            ->whereDate('visit_date', $today)
            ->distinct('visitor_hash')
            ->count('visitor_hash');

        $sevenDayUnique = \App\Models\SiteVisit::excludeInternal()
            ->where('visit_date', '>=', now()->subDays(6)->toDateString())
            ->distinct('visitor_hash')
            ->count('visitor_hash');

        $thirtyDayUnique = \App\Models\SiteVisit::excludeInternal()
            ->where('visit_date', '>=', now()->subDays(29)->toDateString())
            ->distinct('visitor_hash')
            ->count('visitor_hash');

        $periodPageViews = (int) \App\Models\SiteVisit::excludeInternal()
            ->where('visit_date', '>=', $startDate->toDateString())
            ->sum('visit_count');

        $dailyRows = \App\Models\SiteVisit::excludeInternal()
            ->selectRaw('visit_date, COUNT(DISTINCT visitor_hash) as unique_visitors, SUM(visit_count) as page_views')
            ->where('visit_date', '>=', $startDate->toDateString())
            ->groupBy('visit_date')
            ->orderBy('visit_date')
            ->get()
            ->keyBy(fn ($r) => $r->visit_date->format('Y-m-d'));

        $chartLabels = [];
        $chartUnique = [];
        $chartViews = [];

        for ($i = $days - 1; $i >= 0; $i--) {
            $d = now()->subDays($i);
            $key = $d->format('Y-m-d');
            $row = $dailyRows->get($key);
            $chartLabels[] = $d->format('d M');
            $chartUnique[] = $row ? (int) $row->unique_visitors : 0;
            $chartViews[] = $row ? (int) $row->page_views : 0;
        }

        $topPages = \App\Models\SiteVisit::query()
            ->selectRaw('path, COUNT(DISTINCT visitor_hash) as visitors, COUNT(*) as views')
            ->where('visit_date', '>=', $startDate->toDateString())
            ->groupBy('path')
            ->orderByDesc('visitors')
            ->limit(6)
            ->get();

        $deviceCounts = \App\Models\SiteVisit::query()
            ->selectRaw('device_type, COUNT(DISTINCT visitor_hash) as visitors')
            ->where('visit_date', '>=', $startDate->toDateString())
            ->groupBy('device_type')
            ->pluck('visitors', 'device_type');

        $stats = [
            [
                'label' => 'Blog Posts',
                'count' => \App\Models\Blog::count(),
                'sub' => \App\Models\Blog::where('is_published', true)->count() . ' published',
                'href' => route('admin.blogs.index'),
            ],
            [
                'label' => 'Case Studies',
                'count' => \App\Models\CaseStudy::count(),
                'sub' => \App\Models\CaseStudy::where('is_active', true)->count() . ' active',
                'href' => route('admin.case-studies.index'),
            ],
            [
                'label' => 'New Inquiries',
                'count' => \App\Models\ContactInquiry::where('status', 'new')->count(),
                'sub' => \App\Models\ContactInquiry::count() . ' total leads',
                'href' => route('admin.inquiries.index'),
            ],
            [
                'label' => 'Pricing Plans',
                'count' => \App\Models\PricingPlan::count(),
                'sub' => \App\Models\PricingPlan::where('is_active', true)->count() . ' active plans',
                'href' => route('admin.pricing-plans.index'),
            ],
            [
                'label' => 'Industries',
                'count' => \App\Models\Industry::count(),
                'sub' => \App\Models\Industry::where('is_active', true)->count() . ' on home page',
                'href' => route('admin.industries.index'),
            ],
            [
                'label' => 'Testimonials',
                'count' => \App\Models\Testimonial::count(),
                'sub' => \App\Models\Testimonial::where('is_active', true)->count() . ' active',
                'href' => route('admin.testimonials.index'),
            ],
            [
                'label' => 'FAQs',
                'count' => \App\Models\Faq::count(),
                'sub' => \App\Models\Faq::where('show_on_home', true)->count() . ' on home page',
                'href' => route('admin.faqs.index'),
            ],
        ];

        $recentInquiries = \App\Models\ContactInquiry::latest()->take(5)->get();
        $siteNotice = \App\Models\SiteNotification::current();
        $promoPopup = \App\Models\PromotionalPopup::current();
        $isPromoLive = $promoPopup->is_active && (bool) $promoPopup->image_path;
    @endphp

    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <div>
            <h1 class="text-[23px] font-normal tracking-normal text-[#1d2327]">Dashboard</h1>
            <p class="text-[13px] text-[#50575e] mt-0.5">Manage your 247Marketing website content, real visitor analytics, leads, and notifications from one place.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.blogs.create') }}" class="rounded-xl bg-brand-dark-green px-4 py-2 text-[12.5px] font-semibold text-white hover:bg-[#056d39] transition-colors">
                + New Post
            </a>
            <a href="{{ route('admin.case-studies.create') }}" class="rounded-xl border border-brand-dark-green bg-white px-4 py-2 text-[12.5px] font-semibold text-brand-dark-green hover:bg-[#eefaf3] transition-colors">
                + New Case Study
            </a>
        </div>
    </div>

    {{-- Real-User Visitor Analytics Chart Section --}}
    <div class="mb-6 rounded-2xl border border-brand-border bg-white shadow-[0_2px_12px_rgba(0,59,82,0.03)] overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-brand-border bg-brand-mint px-5 py-3.5">
            <div class="flex items-center gap-2.5">
                <h2 class="text-sm font-bold text-brand-navy">Real Website Visitors</h2>
                <span class="inline-flex items-center gap-1 rounded-full bg-[#e9f8ef] border border-[#b7e4c7] px-2.5 py-0.5 text-[10.5px] font-bold text-brand-dark-green">
                    <span class="h-1.5 w-1.5 rounded-full bg-brand-dark-green"></span>
                    Bots &amp; Crawlers Filtered
                </span>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.visitors.index') }}" class="rounded-lg border border-brand-dark-green bg-white px-3 py-1 text-xs font-semibold text-brand-dark-green hover:bg-brand-dark-green hover:text-white transition-colors">
                    View IP Logs &rarr;
                </a>
                <div class="inline-flex items-center rounded-lg border border-brand-border bg-white p-0.5 text-xs font-semibold">
                    @foreach ([7 => '7 Days', 14 => '14 Days', 30 => '30 Days'] as $dOpt => $dLabel)
                        <a
                            href="{{ route('admin.dashboard', ['days' => $dOpt]) }}"
                            class="rounded-md px-3 py-1 transition-colors {{ $days === $dOpt ? 'bg-brand-dark-green text-white' : 'text-brand-navy hover:bg-[#f6fbf9]' }}"
                        >
                            {{ $dLabel }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Visitor KPI Strip --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-brand-border border-b border-brand-border">
            <div class="p-4 sm:px-5">
                <p class="text-[11px] font-medium uppercase tracking-wide text-[#646970]">Today's Real Visitors</p>
                <p class="mt-1 text-2xl font-semibold text-[#1d2327]">{{ number_format($todayUnique) }}</p>
            </div>
            <div class="p-4 sm:px-5">
                <p class="text-[11px] font-medium uppercase tracking-wide text-[#646970]">Last 7 Days (Unique)</p>
                <p class="mt-1 text-2xl font-semibold text-[#1d2327]">{{ number_format($sevenDayUnique) }}</p>
            </div>
            <div class="p-4 sm:px-5">
                <p class="text-[11px] font-medium uppercase tracking-wide text-[#646970]">Last 30 Days (Unique)</p>
                <p class="mt-1 text-2xl font-semibold text-[#1d2327]">{{ number_format($thirtyDayUnique) }}</p>
            </div>
            <div class="p-4 sm:px-5">
                <p class="text-[11px] font-medium uppercase tracking-wide text-[#646970]">{{ $days }}-Day Page Views</p>
                <p class="mt-1 text-2xl font-semibold text-brand-dark-green">{{ number_format($periodPageViews) }}</p>
            </div>
        </div>

        {{-- Chart + Top Pages Split --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 p-5 items-start">
            <div class="lg:col-span-8">
                <div class="relative h-72 w-full">
                    <canvas id="realVisitorsChart"></canvas>
                </div>
            </div>

            <div class="lg:col-span-4 space-y-4">
                <div class="rounded-xl border border-brand-border bg-[#f8fafb] p-4">
                    <p class="text-xs font-bold uppercase tracking-wide text-brand-navy mb-2.5">Top Pages ({{ $days }}d)</p>
                    <div class="space-y-2 text-xs">
                        @forelse ($topPages as $tp)
                            <div class="flex items-center justify-between gap-2">
                                <span class="truncate font-semibold text-brand-navy">{{ $tp->path }}</span>
                                <span class="shrink-0 rounded-full bg-white border border-brand-border px-2 py-0.5 font-bold text-brand-dark-green">
                                    {{ $tp->visitors }} {{ $tp->visitors === 1 ? 'user' : 'users' }}
                                </span>
                            </div>
                        @empty
                            <p class="text-brand-navy-muted">Visits will appear here as real users browse your site.</p>
                        @endforelse
                    </div>
                </div>

                <div class="rounded-xl border border-brand-border bg-[#f8fafb] p-4">
                    <p class="text-xs font-bold uppercase tracking-wide text-brand-navy mb-2.5">Devices ({{ $days }}d)</p>
                    <div class="grid grid-cols-3 gap-2 text-center text-xs">
                        <div class="rounded-lg bg-white border border-brand-border p-2">
                            <p class="text-brand-navy-muted">Desktop</p>
                            <p class="mt-0.5 text-sm font-extrabold text-brand-navy">{{ (int) ($deviceCounts['desktop'] ?? 0) }}</p>
                        </div>
                        <div class="rounded-lg bg-white border border-brand-border p-2">
                            <p class="text-brand-navy-muted">Mobile</p>
                            <p class="mt-0.5 text-sm font-extrabold text-brand-navy">{{ (int) ($deviceCounts['mobile'] ?? 0) }}</p>
                        </div>
                        <div class="rounded-lg bg-white border border-brand-border p-2">
                            <p class="text-brand-navy-muted">Tablet</p>
                            <p class="mt-0.5 text-sm font-extrabold text-brand-navy">{{ (int) ($deviceCounts['tablet'] ?? 0) }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Overview Metric Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        @foreach ($stats as $card)
            <a href="{{ $card['href'] }}" class="group rounded-xl border border-[#c3c4c7]/70 bg-white p-5 shadow-2xs transition-all hover:border-brand-green hover:bg-[#f6fbf9]">
                <p class="text-[11.5px] font-medium uppercase tracking-wide text-[#646970]">{{ $card['label'] }}</p>
                <p class="mt-2 text-[26px] font-semibold leading-none text-[#1d2327]">{{ $card['count'] }}</p>
                <p class="mt-2 text-xs font-medium text-brand-dark-green">{{ $card['sub'] }} &rarr;</p>
            </a>
        @endforeach

        {{-- Live Alerts Summary Card --}}
        <a href="{{ route('admin.site-notification.edit') }}" class="group rounded-xl border border-[#c3c4c7]/70 bg-white p-5 shadow-2xs transition-all hover:border-brand-green hover:bg-[#f6fbf9]">
            <p class="text-[11.5px] font-medium uppercase tracking-wide text-[#646970]">Live Banners</p>
            <div class="mt-2.5 space-y-1.5 text-xs font-semibold">
                <div class="flex items-center justify-between">
                    <span class="text-brand-navy">Site Notice</span>
                    <span class="rounded-full px-2 py-0.5 text-[10px] font-bold {{ $siteNotice->is_active ? 'bg-red-500 text-white' : 'bg-gray-100 text-gray-600' }}">
                        {{ $siteNotice->is_active ? 'LIVE' : 'OFF' }}
                    </span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-brand-navy">Promo Popup</span>
                    <span class="rounded-full px-2 py-0.5 text-[10px] font-bold {{ $isPromoLive ? 'bg-brand-green text-white' : 'bg-gray-100 text-gray-600' }}">
                        {{ $isPromoLive ? 'LIVE' : 'OFF' }}
                    </span>
                </div>
            </div>
        </a>
    </div>

    {{-- Bottom 2-Column Activity + Quick Controls --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        {{-- Recent Inquiries --}}
        <div class="lg:col-span-8 rounded-2xl border border-brand-border bg-white shadow-[0_2px_12px_rgba(0,59,82,0.03)] overflow-hidden">
            <div class="flex items-center justify-between border-b border-brand-border bg-brand-mint px-5 py-3.5">
                <h2 class="text-sm font-bold text-brand-navy">Recent Contact Inquiries</h2>
                <a href="{{ route('admin.inquiries.index') }}" class="text-xs font-bold text-brand-dark-green hover:underline">View All &rarr;</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-[13px]">
                    <thead class="border-b border-brand-border/70 text-[11.5px] font-bold uppercase tracking-wide text-brand-navy-muted">
                        <tr>
                            <th class="px-5 py-2.5">Lead</th>
                            <th class="px-5 py-2.5">Topic</th>
                            <th class="px-5 py-2.5">Status</th>
                            <th class="px-5 py-2.5 text-right">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-brand-border/60">
                        @forelse ($recentInquiries as $inq)
                            <tr class="hover:bg-[#f6fbf9]/70">
                                <td class="px-5 py-3">
                                    <p class="font-bold text-brand-navy">{{ $inq->name }}</p>
                                    <p class="text-xs text-brand-navy-muted">{{ $inq->phone }}</p>
                                </td>
                                <td class="px-5 py-3 text-xs font-semibold text-brand-dark-green">{{ $inq->topic ?: 'General' }}</td>
                                <td class="px-5 py-3">
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-bold capitalize {{ $inq->status === 'new' ? 'bg-[#e9f8ef] text-brand-dark-green' : 'bg-gray-100 text-gray-600' }}">
                                        {{ $inq->status }}
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-right text-xs text-brand-navy-muted">{{ $inq->created_at->format('d M, h:i A') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-6 text-center text-xs text-brand-navy-muted">
                                    No inquiries yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Quick Settings Links --}}
        <div class="lg:col-span-4 rounded-2xl border border-brand-border bg-white shadow-[0_2px_12px_rgba(0,59,82,0.03)] overflow-hidden">
            <div class="border-b border-brand-border bg-brand-mint px-5 py-3.5">
                <h2 class="text-sm font-bold text-brand-navy">Quick Configuration</h2>
            </div>
            <div class="divide-y divide-brand-border/60 text-[13px]">
                <a href="{{ route('admin.general-settings.edit') }}" class="flex items-center justify-between px-5 py-3.5 hover:bg-[#f6fbf9] transition-colors">
                    <span class="font-semibold text-brand-navy">Header Links, Contact &amp; Socials</span>
                    <span class="text-brand-dark-green">&rarr;</span>
                </a>
                <a href="{{ route('admin.pricing-plans.index') }}" class="flex items-center justify-between px-5 py-3.5 hover:bg-[#f6fbf9] transition-colors">
                    <span class="font-semibold text-brand-navy">Pricing Plans &amp; Meta Rates</span>
                    <span class="text-brand-dark-green">&rarr;</span>
                </a>
                <a href="{{ route('admin.site-notification.edit') }}" class="flex items-center justify-between px-5 py-3.5 hover:bg-[#f6fbf9] transition-colors">
                    <span class="font-semibold text-brand-navy">Marquee Outage / Maintenance Alert</span>
                    <span class="text-brand-dark-green">&rarr;</span>
                </a>
                <a href="{{ route('admin.promo-popup.edit') }}" class="flex items-center justify-between px-5 py-3.5 hover:bg-[#f6fbf9] transition-colors">
                    <span class="font-semibold text-brand-navy">Promotional Offer Popup</span>
                    <span class="text-brand-dark-green">&rarr;</span>
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ctx = document.getElementById('realVisitorsChart');
            if (!ctx || typeof Chart === 'undefined') return;

            const labels = @json($chartLabels);
            const uniqueData = @json($chartUnique);
            const viewsData = @json($chartViews);

            const gradient = ctx.getContext('2d').createLinearGradient(0, 0, 0, 260);
            gradient.addColorStop(0, 'rgba(6, 130, 69, 0.25)');
            gradient.addColorStop(1, 'rgba(6, 130, 69, 0.0)');

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Unique Real Visitors',
                            data: uniqueData,
                            borderColor: '#068245',
                            backgroundColor: gradient,
                            borderWidth: 2.5,
                            tension: 0.35,
                            fill: true,
                            pointRadius: 3.5,
                            pointBackgroundColor: '#068245',
                        },
                        {
                            label: 'Page Views',
                            data: viewsData,
                            borderColor: '#003b52',
                            backgroundColor: 'transparent',
                            borderWidth: 2,
                            borderDash: [5, 4],
                            tension: 0.35,
                            fill: false,
                            pointRadius: 2.5,
                            pointBackgroundColor: '#003b52',
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        mode: 'index',
                        intersect: false,
                    },
                    plugins: {
                        legend: {
                            position: 'top',
                            align: 'end',
                            labels: {
                                usePointStyle: true,
                                boxWidth: 8,
                                color: '#003b52',
                                font: { weight: '600', size: 12 }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0,
                                color: '#436370',
                                font: { size: 11 }
                            },
                            grid: {
                                color: 'rgba(224, 231, 234, 0.6)'
                            }
                        },
                        x: {
                            ticks: {
                                color: '#436370',
                                font: { size: 11 }
                            },
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        });
    </script>
@endsection
