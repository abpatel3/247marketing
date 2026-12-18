<section class="relative overflow-hidden pt-10 sm:pt-14 pb-10">
    <!-- Ambient Green Glow -->
    <div aria-hidden="true" class="pointer-events-none absolute -top-24 left-1/2 -translate-x-1/2 h-162.5 w-225 rounded-full bg-[radial-gradient(circle,rgba(0,193,99,0.16)_0%,rgba(0,193,99,0)_70%)] blur-2xl"></div>

    <div class="container relative mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mx-auto flex max-w-175 flex-col items-center text-center">
            <!-- Meta Business Partner Badge -->
            <div data-aos="fade-down" class="inline-flex flex-wrap items-center justify-center gap-2.5 sm:gap-3 rounded-2xl border border-brand-green bg-white px-4 sm:px-5 py-2.5 shadow-elevation-md">
                <span class="inline-flex size-7 items-center justify-center rounded-full bg-[#0866ff]">
                    <img src="{{ asset('assets/figma/3c12fbe5-a88a-40bd-9ebb-4c7a380b6142.svg') }}" alt="Meta" class="size-4">
                </span>
                <span class="text-[12px] font-semibold leading-4.5 text-black">Meta Business Partner</span>
                <img src="{{ asset('assets/figma/b1efd380-328a-433b-a6ab-9aaf3fdbd41e.svg') }}" alt="" class="hidden sm:block h-5 w-px">
                <span class="text-[12px] font-semibold leading-4.5 text-black">Official WhatsApp Business API</span>
            </div>

            <!-- Hero Heading -->
            <h1 data-aos="fade-up" data-aos-delay="80" class="mt-7 text-[36px] sm:text-[52px] lg:text-[64px] font-bold leading-[1.12] lg:leading-18 tracking-[-1.28px] text-black">
                WhatsApp marketing<br>
                that <span class="text-brand-teal">runs itself.</span>
            </h1>

            <!-- Hero Subtitle -->
            <p data-aos="fade-up" data-aos-delay="140" class="mt-5 max-w-135 text-[15px] sm:text-[16px] font-medium leading-6.5 text-black">
                Bulk campaigns smart auto-replies, a multi-agent inbox and live analytics - the all-in-one platform 1,000+ brands use to grow revenue up to 7x.
            </p>

            <!-- Hero CTAs -->
            @php
                $heroSettings = \App\Models\SiteSetting::current();
            @endphp
            <div data-aos="fade-up" data-aos-delay="200" class="mt-7 flex flex-wrap items-center justify-center gap-3">
                <a href="{{ $heroSettings->start_trial_url }}" class="inline-flex h-11.5 min-w-39 items-center justify-center gap-1.5 rounded-[14px] bg-brand-dark-green px-5 text-[14px] font-bold text-white shadow-elevation-md hover:bg-[#056d39] transition-all hover:-translate-y-0.5">
                    <span>Start Free Trial</span>
                    <img src="{{ asset('assets/figma/0f81c23e-0e16-465e-a0ca-348941ef7297.svg') }}" alt="" class="size-4.25">
                </a>
                <a href="{{ $heroSettings->book_demo_url }}" class="inline-flex h-11.5 min-w-39 items-center justify-center gap-1.5 rounded-[14px] bg-white px-5 text-[14px] font-bold text-black shadow-elevation-md border border-brand-border/70 hover:bg-brand-mint transition-all hover:-translate-y-0.5">
                    <img src="{{ asset('assets/figma/20970b5d-01a2-4c95-908b-4ddc5d03bf7c.svg') }}" alt="" class="size-4.25">
                    <span>Book free demo</span>
                </a>
            </div>

            <!-- Trust Ticks -->
            <div data-aos="fade-up" data-aos-delay="260" class="mt-7 flex flex-wrap items-center justify-center gap-x-5 gap-y-2 text-[14px] text-black">
                <div class="inline-flex items-center gap-1.5">
                    <img src="{{ asset('assets/figma/7afce00f-6e7e-4a11-b5be-d37537a1cb87.svg') }}" alt="" class="size-4.25">
                    <span>Zero hidden charges</span>
                </div>
                <div class="inline-flex items-center gap-1.5">
                    <img src="{{ asset('assets/figma/7afce00f-6e7e-4a11-b5be-d37537a1cb87.svg') }}" alt="" class="size-4.25">
                    <span>Quick &amp; easy setup</span>
                </div>
                <div class="inline-flex items-center gap-1.5">
                    <img src="{{ asset('assets/figma/7afce00f-6e7e-4a11-b5be-d37537a1cb87.svg') }}" alt="" class="size-4.25">
                    <span>No credit card required</span>
                </div>
            </div>
        </div>

        <!-- Hero Dashboard Mockup -->
        <div data-aos="zoom-in" data-aos-delay="180" class="mt-10 sm:mt-12 mx-auto max-w-282.75">
            <img src="{{ asset('assets/figma/6ec17932-1ffd-4d64-b9b7-e3e088bdfea6.png') }}" alt="247Marketing Dashboard Preview" class="w-full h-auto object-contain">
        </div>
    </div>
</section>
