@php
    $faqs = \App\Models\Faq::active()
        ->home()
        ->orderBy('sort_order')
        ->orderBy('id')
        ->get();
    $faqSupportEmail = \App\Models\SiteSetting::current()->support_email;
@endphp

@if ($faqs->isNotEmpty())
<section id="faq" class="container mx-auto px-4 sm:px-6 lg:px-8 pb-20 sm:pb-24">
    <div data-aos="fade-up" class="grid grid-cols-1 lg:grid-cols-[400px_minmax(0,1fr)] gap-10 lg:gap-16 rounded-4xl lg:rounded-[40px] border border-brand-border bg-white p-6 sm:p-10 lg:p-14.25">
        <!-- Left Intro & CTA -->
        <div class="flex flex-col justify-between gap-10">
            <div>
                <h2 class="text-[32px] sm:text-[44px] lg:text-[48px] font-extrabold leading-[1.15] lg:leading-14 tracking-[-0.72px] text-brand-navy">
                    Frequently Asked Questions
                </h2>
            </div>

            <div>
                <h3 class="text-[22px] font-bold leading-7.5 text-brand-navy">Still have a question?</h3>
                <p class="mt-2 text-[14px] leading-5.5 text-brand-navy-muted">
                    Can't find what you're looking for? Talk to our team.
                </p>
                <a href="mailto:{{ $faqSupportEmail }}" class="mt-5 inline-flex h-12 items-center justify-center rounded-full bg-brand-dark-green px-7 text-[16px] font-bold text-white hover:bg-[#056d39] transition-colors">
                    Contact us
                </a>
            </div>
        </div>

        <!-- Right Accordion -->
        <div class="flex flex-col gap-3">
            @foreach ($faqs as $index => $faq)
                @php
                    $isOpen = $index === 0;
                    $num = sprintf('%02d', $index + 1);
                @endphp
                <div data-faq-item class="rounded-2xl bg-brand-mint-card px-5 sm:px-6 py-5 transition-colors">
                    <button type="button" data-faq-trigger aria-expanded="{{ $isOpen ? 'true' : 'false' }}" class="flex w-full items-start text-left gap-3 cursor-pointer">
                        <span class="w-9 sm:w-12 shrink-0 text-[16px] font-semibold leading-6.5 text-[#4c7686]">{{ $num }}</span>
                        <span class="flex-1 text-[16px] sm:text-[18px] font-bold leading-6.5 text-[#03212c]">{{ $faq->question }}</span>
                        <span data-faq-icon class="shrink-0 pl-2 pt-0.5 transition-transform duration-200 {{ $isOpen ? 'rotate-180' : '' }}">
                            <img src="{{ asset('assets/figma/b61de824-1aa9-4c38-8813-464e05e1a8d9.svg') }}" alt="" class="size-6">
                        </span>
                    </button>

                    <div data-faq-content class="{{ $isOpen ? '' : 'hidden' }} mt-3 pl-9 sm:pl-12 pr-6 text-[15px] leading-6 text-brand-navy-muted">
                        {{ $faq->answer }}
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
