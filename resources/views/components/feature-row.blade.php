@props([
    'id' => null,
    'index' => 0,
    'title',
    'description',
    'items' => [],
    'reverse' => false,
    'bgTheme' => 'green',
    'ctaHref' => '#faq',
])

@php
    $cardBg = $bgTheme === 'blue' ? 'bg-brand-blue' : 'bg-brand-bright-green';
@endphp

<article @if($id) id="{{ $id }}" @endif
    data-stack-card
    data-stack-index="{{ $index }}"
    style="--stack-index: {{ $index }};"
    class="feature-stack-card grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_minmax(0,1.05fr)] items-stretch gap-8 lg:gap-10 rounded-4xl lg:rounded-[40px] border border-brand-navy/6 bg-brand-mint p-6 sm:p-8 lg:px-11 lg:py-10 shadow-[0_-4px_20px_rgba(0,59,82,0.05),0_14px_34px_rgba(0,59,82,0.08)] overflow-hidden will-change-transform origin-top">

    <!-- Text Column -->
    <div class="flex flex-col justify-between py-1 {{ $reverse ? 'lg:order-2' : 'lg:order-1' }}"
        data-aos="{{ $reverse ? 'fade-left' : 'fade-right' }}" data-aos-delay="60">
        <div class="flex flex-col gap-3.5">
            <h2 class="text-[26px] sm:text-[32px] font-extrabold leading-tight lg:leading-10 tracking-[-0.64px] text-brand-navy">
                {!! $title !!}
            </h2>

            <p class="text-[15px] sm:text-[15.5px] font-medium leading-6 text-brand-navy-muted">
                {{ $description }}
            </p>

            <ul class="mt-2 flex flex-col gap-2.5">
                @foreach ($items as $item)
                    <li class="flex items-center gap-3 rounded-[14px] border border-brand-navy/6 bg-white px-4.25 py-3.25">
                        <span class="inline-flex size-5.5 shrink-0 items-center justify-center rounded-full bg-brand-bright-green">
                            <img src="{{ asset('assets/figma/1530c161-2123-492d-8c46-f70719fbdb56.svg') }}" alt="" class="size-3.5">
                        </span>
                        <span class="text-[14px] font-bold leading-5 text-brand-navy">{{ $item }}</span>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="mt-7 lg:mt-8">
            <a href="{{ $ctaHref }}" class="inline-flex h-11 items-center gap-2 rounded-full bg-brand-navy px-5.5 text-[14px] font-bold text-white hover:bg-[#02506f] transition-colors group">
                <span>Learn more</span>
                <img src="{{ asset('assets/figma/74dd1662-b3ae-4e40-86a5-cd1b0f188a73.svg') }}" alt="" class="size-5 -rotate-90 transition-transform group-hover:translate-x-0.5">
            </a>
        </div>
    </div>

    <!-- Visual Mockup Column -->
    <div class="flex min-h-90 lg:min-h-120 items-center justify-center rounded-3xl lg:rounded-[28px] {{ $cardBg }} p-5 sm:p-7 overflow-hidden {{ $reverse ? 'lg:order-1' : 'lg:order-2' }}"
        data-aos="zoom-in" data-aos-delay="120">
        {{ $slot }}
    </div>
</article>
