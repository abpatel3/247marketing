@php
    $siteNotice = \App\Models\SiteNotification::current();

    $noticeStyles = [
        'danger' => [
            'bar' => 'bg-[#991b1b] text-white border-[#7f1d1d]',
            'badge' => 'bg-white text-[#991b1b]',
        ],
        'warning' => [
            'bar' => 'bg-[#b45309] text-white border-[#92400e]',
            'badge' => 'bg-white text-[#92400e]',
        ],
        'maintenance' => [
            'bar' => 'bg-[#003b52] text-white border-[#002b3d]',
            'badge' => 'bg-[#00c163] text-white',
        ],
        'info' => [
            'bar' => 'bg-brand-dark-green text-white border-[#056d39]',
            'badge' => 'bg-white text-brand-dark-green',
        ],
    ];

    $style = $noticeStyles[$siteNotice->type] ?? $noticeStyles['warning'];
@endphp

@if ($siteNotice->is_active && trim($siteNotice->message) !== '')
    <div class="relative z-60 border-b {{ $style['bar'] }} overflow-hidden" role="region" aria-label="Site status notification">
        <div class="flex items-center h-9.5">
            {{-- Fixed Left Status Badge --}}
            <div class="shrink-0 pl-3 sm:pl-5 pr-3 flex items-center gap-2 z-10 h-full bg-inherit">
                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-[0.06em] {{ $style['badge'] }}">
                    <span class="h-1.5 w-1.5 rounded-full bg-current animate-pulse"></span>
                    {{ $siteNotice->badge_text }}
                </span>
            </div>

            {{-- Scrolling Marquee Track --}}
            <div class="flex-1 overflow-hidden relative">
                <div class="site-notice-marquee flex w-max items-center gap-12 whitespace-nowrap text-[13px] font-semibold">
                    @for ($i = 0; $i < 4; $i++)
                        <span class="inline-flex items-center gap-3">
                            <span>{{ $siteNotice->message }}</span>
                            @if ($siteNotice->link_text && $siteNotice->link_url)
                                <a href="{{ $siteNotice->link_url }}" class="underline underline-offset-2 font-bold hover:opacity-85">
                                    {{ $siteNotice->link_text }} &rarr;
                                </a>
                            @endif
                            <span class="opacity-45">&bull;</span>
                        </span>
                    @endfor
                </div>
            </div>
        </div>
    </div>

    <style>
        @keyframes siteNoticeScroll {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        .site-notice-marquee {
            animation: siteNoticeScroll 28s linear infinite;
        }
        .site-notice-marquee:hover {
            animation-play-state: paused;
        }
    </style>
@endif
