@php
    $costCards = [
        [
            'num' => '01.',
            'metric' => '10.8 HRS',
            'label' => 'DELAYED RESPONSES',
            'desc' => 'Average time customers wait for a response.',
            'icon' => 'assets/figma/e08305c6-a6a0-48db-b242-d63d5505b8f7.svg',
            'iconBg' => 'bg-brand-mint-soft',
            'highlight' => false,
        ],
        [
            'num' => '02.',
            'metric' => '45%',
            'label' => 'MISSED OPPORTUNITIES',
            'desc' => "Customer enquiries that don't receive timely follow-ups.",
            'icon' => 'assets/figma/9037a5af-ca6f-4a7d-817b-e7a43d28f73f.svg',
            'iconBg' => 'bg-[#e8f7fd]',
            'highlight' => true,
        ],
        [
            'num' => '03.',
            'metric' => '48%',
            'label' => 'MANUAL FOLLOW-UPS',
            'desc' => 'Time teams spend managing repetitive customer communication.',
            'icon' => 'assets/figma/89977c6e-fcb1-4268-9366-ec74c84fb34f.svg',
            'iconBg' => 'bg-brand-mint-soft',
            'highlight' => false,
        ],
        [
            'num' => '04.',
            'metric' => '44%',
            'label' => 'LOST CONVERSATIONS',
            'desc' => 'Potential customers lost due to inconsistent communication.',
            'icon' => 'assets/figma/50ca2b32-df53-4bcc-8820-a915fc4c02e2.svg',
            'iconBg' => 'bg-[#e8f7fd]',
            'highlight' => false,
        ],
    ];
@endphp

<section class="container mx-auto px-4 sm:px-6 lg:px-8 pb-20 sm:pb-24">
    <div data-aos="fade-up" class="max-w-170">
        <h2 class="text-[32px] sm:text-[42px] font-extrabold leading-[1.2] lg:leading-12.5 tracking-[-0.84px] text-brand-navy">
            The Hidden Cost of Disconnected Customer Communication
        </h2>
    </div>

    <div class="mt-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach ($costCards as $index => $card)
            <article data-aos="fade-up" data-aos-delay="{{ $index * 70 }}"
                class="flex flex-col justify-between rounded-3xl border border-brand-border bg-white hover:border-brand-green hover:bg-brand-mint-card transition-colors duration-200 px-7.25 pt-8.25 pb-11">
                <div>
                    <div class="flex items-center justify-between">
                        <span class="text-[13px] font-bold tracking-[0.78px] text-brand-navy">{{ $card['num'] }}</span>
                        <span class="flex size-11 items-center justify-center rounded-[14px] {{ $card['iconBg'] }}">
                            <img src="{{ asset($card['icon']) }}" alt="" class="size-6">
                        </span>
                    </div>

                    <div class="mt-9 flex flex-col gap-3.5">
                        <p class="text-[40px] sm:text-[48px] font-extrabold leading-12.5 tracking-[-1.1px] text-brand-navy">
                            {{ $card['metric'] }}
                        </p>
                        <div class="h-1 w-8 rounded-full bg-brand-navy"></div>
                    </div>
                </div>

                <div class="mt-6 flex flex-col gap-2">
                    <h3 class="text-[13px] font-bold uppercase tracking-[1.04px] text-brand-navy">
                        {{ $card['label'] }}
                    </h3>
                    <p class="text-[15px] leading-6 text-brand-navy">
                        {{ $card['desc'] }}
                    </p>
                </div>
            </article>
        @endforeach
    </div>
</section>
