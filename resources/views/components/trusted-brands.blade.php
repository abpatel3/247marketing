@php
    $topBrands = [
        ['name' => 'AEC', 'img' => 'assets/figma/c82e1cbd-783b-4573-8d8b-6adb6e830c86.png'],
        ['name' => 'Virtual', 'img' => 'assets/figma/cb0348b3-65b8-4baa-976e-c92b7f51655c.png'],
    ];

    $bottomBrands = [
        ['name' => 'Badhaai Ho', 'img' => 'assets/figma/9b4fc5be-48c2-4eba-ba2e-b3d62ced2425.png', 'pos' => 'lg:translate-y-6 lg:mr-6'],
        ['name' => 'Knote', 'img' => 'assets/figma/f68258c5-2d2a-4985-a2bd-25a82f1ed8cb.png', 'pos' => 'lg:-translate-y-2 lg:mr-20'],
        ['name' => 'Upeya', 'img' => 'assets/figma/3c754487-381f-42fd-8aee-c5257a2682e0.png', 'pos' => 'lg:-translate-y-2 lg:ml-20'],
        ['name' => 'GEw', 'img' => 'assets/figma/39349b85-ce05-40b4-aa7f-28ea6e4ff8ab.png', 'pos' => 'lg:translate-y-6 lg:ml-6'],
    ];

    $pills = [
        ['label' => 'Campaigns', 'icon' => 'assets/figma/709c3693-7e68-4e8b-9e75-94ab751d9f5c.svg', 'href' => '#feature-bulk'],
        ['label' => 'Automation', 'icon' => 'assets/figma/519a4b3a-1f04-4d89-8c22-9d0cd1cc8692.svg', 'href' => '#feature-whatsapp-automation'],
        ['label' => 'Shared Inbox', 'icon' => 'assets/figma/164be72b-1006-479a-b6ca-596554d69694.svg', 'href' => '#feature-inbox'],
        ['label' => 'Analytics', 'icon' => 'assets/figma/1d2b0ece-0b61-4c0a-b2eb-9eef80337d47.svg', 'href' => '#feature-analytics'],
    ];
@endphp

<section class="relative overflow-hidden pt-8 pb-12 sm:pt-14 sm:pb-144">
    <!-- Background Arcs -->
    <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-6 sm:-top-16 flex justify-center">
        <img src="{{ asset('assets/figma/61399a53-acba-4e5a-94a0-cd7b2874b38c.svg') }}" alt="" class="w-310.75 max-w-none opacity-90">
    </div>

    <!-- Ambient Green Glow Behind Stats & Pills -->
    <div aria-hidden="true" class="pointer-events-none absolute left-1/2 top-[44%] -translate-x-1/2 h-130 w-190 rounded-full bg-[radial-gradient(circle,rgba(0,193,99,0.14)_0%,rgba(0,193,99,0)_70%)] blur-2xl"></div>

    <div class="container relative mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Floating Brand Logos (Matched to Concentric Arcs) -->
        <div data-aos="fade-up" class="mx-auto max-w-[1120px] pt-4 sm:pt-6 space-y-5 sm:space-y-6">
            {{-- Top Row: 2 Cards on Outer Arc --}}
            <div class="grid grid-cols-2 gap-4 sm:gap-20 max-w-[540px] mx-auto justify-items-center">
                @foreach ($topBrands as $index => $brand)
                    <div data-aos="zoom-in" data-aos-delay="{{ $index * 60 }}" class="flex h-24 sm:h-26.25 w-full max-w-50.75 items-center justify-center rounded-[20px] bg-white p-4 shadow-elevation-md border border-brand-border/50">
                        <img src="{{ asset($brand['img']) }}" alt="{{ $brand['name'] }}" class="max-h-17.5 w-auto object-contain">
                    </div>
                @endforeach
            </div>

            {{-- Bottom Row: Outer-Left, Inner-Left, wide center gap, Inner-Right, Outer-Right --}}
            <div class="grid grid-cols-2 gap-4 sm:gap-6 lg:flex lg:items-center lg:justify-center lg:gap-0 justify-items-center">
                @foreach ($bottomBrands as $index => $brand)
                    <div data-aos="zoom-in" data-aos-delay="{{ ($index + 2) * 60 }}" class="{{ $brand['pos'] }} flex h-24 sm:h-26.25 w-full max-w-50.75 lg:w-[203px] items-center justify-center rounded-[20px] bg-white p-4 shadow-elevation-md border border-brand-border/50">
                        <img src="{{ asset($brand['img']) }}" alt="{{ $brand['name'] }}" class="max-h-17.5 w-auto object-contain">
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Metrics Row (Compact & Centered Inside Inner Arc) -->
        <div data-aos="fade-up" data-aos-delay="120" class="mx-auto mt-14 sm:mt-16 max-w-[540px] grid grid-cols-1 sm:grid-cols-3 gap-8 sm:gap-4 text-center">
            <div>
                <p class="text-[44px] sm:text-[64px] font-extrabold leading-[1.12] tracking-[-1.28px] text-brand-teal">1,000+</p>
                <p class="mt-2 text-[18px] sm:text-[22px] font-normal leading-7.5 text-[#3f3e3e]">Brand Trust Us</p>
            </div>
            <div>
                <p class="text-[44px] sm:text-[64px] font-extrabold leading-[1.12] tracking-[-1.28px] text-brand-teal">57</p>
                <p class="mt-2 text-[18px] sm:text-[22px] font-normal leading-7.5 text-[#3f3e3e]">Countries</p>
            </div>
            <div>
                <p class="text-[44px] sm:text-[64px] font-extrabold leading-[1.12] tracking-[-1.28px] text-brand-teal">0%</p>
                <p class="mt-2 text-[18px] sm:text-[22px] font-normal leading-7.5 text-[#3f3e3e]">API Markup</p>
            </div>
        </div>

        <!-- Section Heading -->
        <div data-aos="fade-up" data-aos-delay="160" class="mt-12 text-center">
            <h2 class="text-[28px] sm:text-[38px] lg:text-[44px] font-extrabold leading-tight lg:leading-14 tracking-[-0.66px] text-brand-dark-green">
                Trusted by businesses that run<br class="hidden sm:inline">
                WhatsApp on 24x7 Marketing
            </h2>
        </div>

        <!-- Feature Quick Pills -->
        <div data-aos="fade-up" data-aos-delay="220" class="mt-8 flex flex-wrap items-center justify-center gap-4 sm:gap-5">
            @foreach ($pills as $pill)
                <a href="{{ $pill['href'] }}" class="inline-flex h-10 items-center gap-2.5 rounded-xl bg-white px-4 shadow-elevation-md border border-brand-border/50 text-[15px] sm:text-[16px] font-semibold text-black hover:border-brand-green hover:-translate-y-0.5 transition-all">
                    <img src="{{ asset($pill['icon']) }}" alt="" class="size-4.25">
                    <span>{{ $pill['label'] }}</span>
                </a>
            @endforeach
        </div>
    </div>
</section>
