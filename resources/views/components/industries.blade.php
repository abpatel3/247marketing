@php
    $industries = \App\Models\Industry::active()
        ->orderBy('sort_order')
        ->orderBy('id')
        ->get();
@endphp

@if ($industries->isNotEmpty())
<section id="industries" class="pb-24 sm:pb-28 overflow-hidden">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div data-aos="fade-up">
            <h2 class="text-[32px] sm:text-[48px] font-extrabold leading-[1.15] lg:leading-14 tracking-[-0.72px] text-brand-navy">
                Industries we serve
            </h2>
        </div>
    </div>

    <div data-aos="fade-up" data-aos-delay="100" class="mt-10 w-full overflow-hidden">
        <div class="industries-slider">
            @foreach ($industries as $industry)
                <div>
                    <div class="relative h-107.5 w-full sm:w-[320px] overflow-hidden rounded-3xl shadow-[inset_0px_4px_14.8px_4px_rgba(0,0,0,0.25)]">
                        <img src="{{ $industry->image_url }}" alt="{{ $industry->title }}" class="size-full object-cover">
                    </div>
                </div>
                <div>
                    <article class="flex h-107.5 w-full sm:w-82.5 flex-col justify-between rounded-3xl border {{ $industry->border_color }} bg-linear-to-b from-[rgba(255,255,255,0.92)] via-[rgba(243,251,247,0.85)] to-[rgba(237,251,244,0.95)] p-7 backdrop-blur-md">
                        <div>
                            <h3 class="text-[24px] font-extrabold leading-7.5 tracking-[-0.36px] text-brand-navy">
                                {{ $industry->title }}
                            </h3>
                            <p class="mt-3 text-[15px] font-medium leading-6 text-brand-navy/90">
                                {{ $industry->description }}
                            </p>
                        </div>
                        <div>
                            <p class="text-[28px] font-extrabold leading-8 text-brand-navy">{{ $industry->number }}</p>
                            <p class="mt-1 text-[13px] font-semibold leading-4.5 text-brand-navy">{{ $industry->footer_text }}</p>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
