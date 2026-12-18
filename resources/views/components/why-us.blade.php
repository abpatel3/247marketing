@php
    $reasons = [
        [
            'num' => '01',
            'title' => 'Boost Sales',
            'desc' => 'Turn more conversations into customers with personalized WhatsApp campaigns. Reach your audience directly, promote offers, and drive more sales opportunities.',
            'icon' => 'assets/figma/8000d7df-2834-43d7-93a1-624746e84ee1.svg',
            'highlight' => false,
        ],
        [
            'num' => '02',
            'title' => 'Strengthen Relationships',
            'desc' => 'Make every interaction meaningful with personalized messages and real-time conversations. Keep customers engaged, build loyalty, and encourage repeat business.',
            'icon' => 'assets/figma/49216468-0634-4fca-bfb0-f5a99aa563b3.svg',
            'highlight' => true,
        ],
        [
            'num' => '03',
            'title' => 'Build Brand Trust',
            'desc' => 'Build customer confidence with the official WhatsApp Business API and verified Green Tick. Establish a credible brand presence and make every interaction feel more trustworthy.',
            'icon' => 'assets/figma/e5221fcf-9d4d-4abe-ae02-ec3d8639ebc9.svg',
            'highlight' => false,
        ],
        [
            'num' => '04',
            'title' => 'Increase Customer Satisfaction',
            'desc' => 'Keep customers happy with faster responses and seamless support. Manage conversations through a multi-agent inbox and make sure every inquiry gets attention.',
            'icon' => 'assets/figma/7543cf20-dccf-42a1-822e-a8e96e6ab378.svg',
            'highlight' => false,
        ],
        [
            'num' => '05',
            'title' => 'Lower Marketing Costs',
            'desc' => 'Reach more customers without stretching your marketing budget. Run targeted WhatsApp campaigns and manage customer communication more efficiently from one platform.',
            'icon' => 'assets/figma/3d07de3b-7a33-461a-bd1b-c4a65207d2cf.svg',
            'highlight' => false,
        ],
        [
            'num' => '06',
            'title' => 'Reduce Manual Efforts',
            'desc' => 'Automate repetitive tasks with intelligent chatbots and smart workflows. Handle customer queries and follow-ups around the clock while your team focuses on closing deals.',
            'icon' => 'assets/figma/3004e82c-0ef9-496e-bbec-cc9ba8983f87.svg',
            'highlight' => false,
        ],
    ];
@endphp

<section id="why-us" class="container mx-auto px-4 sm:px-6 lg:px-8 pb-20 sm:pb-24">
    <div data-aos="fade-up">
        <h2 class="text-[32px] sm:text-[48px] font-extrabold leading-[1.15] lg:leading-14 tracking-[-0.72px] text-brand-navy">
            Why 24x7 Marketing?
        </h2>
    </div>

    <div class="mt-10 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($reasons as $index => $reason)
            <article data-aos="fade-up" data-aos-delay="{{ ($index % 3) * 70 }}"
                class="flex flex-col justify-between rounded-3xl border border-brand-border bg-white hover:border-brand-green hover:bg-brand-green/[0.07] transition-colors duration-200 p-6 min-h-57">
                <div>
                    <div class="flex h-6 w-6 items-center justify-center">
                        <img src="{{ asset($reason['icon']) }}" alt="" class="max-h-6 max-w-6 w-auto h-auto object-contain">
                    </div>
                    <p class="mt-3 text-[12px] font-bold leading-4 text-[#007f41]">{{ $reason['num'] }}</p>
                    <h3 class="mt-1.5 text-[18px] font-bold leading-6.5 text-brand-navy">{{ $reason['title'] }}</h3>
                </div>
                <p class="mt-2.5 text-[14px] leading-5.5 text-brand-navy-muted">
                    {{ $reason['desc'] }}
                </p>
            </article>
        @endforeach
    </div>
</section>
