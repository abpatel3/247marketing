@php
    $testimonials = \App\Models\Testimonial::active()
        ->orderBy('sort_order')
        ->orderBy('id')
        ->get();
@endphp

@if ($testimonials->isNotEmpty())
<section id="testimonials" class="pb-24 sm:pb-28 overflow-hidden">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div data-aos="fade-up">
            <h2 class="text-[32px] sm:text-[48px] font-extrabold leading-[1.15] text-brand-navy">
                What our customers say
            </h2>
        </div>
    </div>

    <div data-aos="fade-up" data-aos-delay="100" class="mt-10 w-full overflow-hidden">
        <div class="testimonials-slider">
            @foreach ($testimonials as $item)
                <div>
                    <article class="flex h-136 w-full sm:w-[384px] flex-col overflow-hidden rounded-3xl border border-brand-border bg-white shadow-[0px_1px_2px_0px_rgba(0,59,82,0.08)]">
                        <div class="relative h-65 w-full shrink-0 overflow-hidden bg-white">
                            <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="size-full object-cover object-top">
                            <div class="absolute inset-x-0 bottom-0 h-25 bg-linear-to-b from-transparent to-white"></div>
                        </div>

                        <div class="flex flex-1 flex-col justify-between px-6 pb-6 -mt-4 relative z-10">
                            <div>
                                <span class="block text-[40px] font-extrabold leading-8 text-brand-green">“</span>
                                <p class="mt-3 text-[15.5px] font-medium leading-6.25 text-brand-navy">
                                    {{ $item->quote }}
                                </p>
                            </div>

                            <div class="border-t border-brand-border pt-4">
                                <p class="text-[16px] font-bold leading-6 text-brand-navy">{{ $item->name }}</p>
                                <p class="text-[14px] leading-5.5 text-brand-navy-muted">{{ $item->role }}</p>
                            </div>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
