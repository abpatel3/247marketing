{{-- Right Sticky Sidebar for Guide Pages --}}
<aside class="w-full lg:w-[300px] shrink-0 lg:sticky lg:top-24 space-y-5">
    {{-- Table of Contents --}}
    <div class="rounded-[18px] border border-brand-border bg-white p-5">
        <p class="mb-3 text-[11px] font-bold uppercase tracking-[0.08em] text-brand-navy-muted">
            Table of Contents
        </p>
        <nav aria-label="Table of contents">
            <ul class="space-y-2.5">
                @foreach ($toc as $item)
                    <li>
                        <a href="#{{ $item['id'] }}" class="block text-[13px] font-medium text-brand-navy-muted hover:text-brand-dark-green transition-colors">
                            {{ $item['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>
    </div>

    {{-- More Guides --}}
    <div class="rounded-[18px] border border-brand-border bg-white p-5">
        <p class="mb-3 text-[11px] font-bold uppercase tracking-[0.08em] text-brand-navy-muted">
            More Guides
        </p>
        <div class="divide-y divide-brand-border">
            @foreach ($moreGuides as $related)
                <a href="{{ route($related['route']) }}" class="group block py-3 first:pt-1 last:pb-1">
                    <p class="text-[13px] font-semibold leading-snug text-brand-navy group-hover:text-brand-dark-green transition-colors">
                        {{ $related['title'] }}
                    </p>
                    <span class="mt-1 inline-block text-[10px] font-semibold uppercase tracking-[0.06em] text-brand-navy-muted/75">
                        {{ $related['category'] }}
                    </span>
                </a>
            @endforeach
        </div>
    </div>

    {{-- Book a Live Demo CTA --}}
    <div class="rounded-[18px] border border-[#ccefd9] bg-[#e9f8ef] p-5 space-y-3">
        <h3 class="text-[15px] font-bold text-brand-navy">
            Book a Live Demo
        </h3>
        <p class="text-[13px] leading-relaxed text-brand-navy-muted">
            {{ $demoCta }}
        </p>
        <a href="{{ route('contact.show') }}" class="inline-flex w-full items-center justify-center rounded-lg bg-brand-dark-green px-4 py-2.5 text-[13px] font-semibold text-white hover:bg-[#056d39] transition-colors">
            Book Demo
        </a>
    </div>
</aside>
