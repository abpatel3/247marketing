@extends('layouts.app')

@section('title', 'Brand Kit - 247Marketing')

@section('content')
    @php
        $primaryColors = [
            [
                'hex' => '#00C163',
                'name' => 'Vibrant Brand Green',
                'rgb' => 'RGB(0, 193, 99)',
                'desc' => 'Primary action highlights, main CTAs, badges, and interactive components.',
                'light_text' => true,
            ],
            [
                'hex' => '#003B52',
                'name' => 'Deep Ocean Teal',
                'rgb' => 'RGB(0, 59, 82)',
                'desc' => 'Display headings, primary typography, and high-contrast dark surfaces or badges.',
                'light_text' => true,
            ],
            [
                'hex' => '#068245',
                'name' => 'Primary Forest Emerald',
                'rgb' => 'RGB(6, 130, 69)',
                'desc' => 'Primary CTA hover states, footer brand background, and secondary highlights.',
                'light_text' => true,
            ],
        ];

        $secondaryColors = [
            [
                'hex' => '#EAFBF2',
                'name' => 'Soft Mint Tint',
                'desc' => 'Sections & subtle CTA banners.',
            ],
            [
                'hex' => '#F3FBF7',
                'name' => 'Surface Mint',
                'desc' => 'Alternating card backgrounds.',
            ],
            [
                'hex' => '#D9EAE0',
                'name' => 'Mint Border',
                'desc' => 'Card & subtle dividers.',
            ],
            [
                'hex' => '#4B6358',
                'name' => 'Muted Sage',
                'desc' => 'Paragraph & secondary copy.',
            ],
        ];
    @endphp

    {{-- Hero Banner --}}
    <section class="help-hero-bg -mt-20 pt-36 pb-20 sm:pt-40 sm:pb-24">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 data-aos="fade-up" class="text-[32px] sm:text-[42px] lg:text-[46px] font-bold leading-[1.2] tracking-[-0.02em] text-[#051c22]">
                24/7 Marketing <span class="text-brand-dark-green">Brand Assets &amp;<br class="hidden sm:inline"> Guidelines</span>
            </h1>
            <p data-aos="fade-up" data-aos-delay="60" class="mt-4 mx-auto max-w-165 text-[14.5px] sm:text-[15.5px] leading-[1.65] text-brand-navy-muted">
                Download official SVG and PNG logo variations, app marks, color palettes, and typography.
            </p>
        </div>
    </section>

    {{-- Official Logos & App Marks --}}
    <section class="py-14 sm:py-16 bg-white">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div data-aos="fade-up">
                <h2 class="text-[24px] sm:text-[28px] font-extrabold text-brand-navy">
                    Official Logos &amp; App Marks
                </h2>
                <p class="mt-1.5 max-w-115 text-[13.5px] leading-[1.6] text-brand-navy-muted">
                    Choose the right format for your background or context. Every asset is available in crisp vector SVG and high-resolution PNG.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8" data-aos="fade-up" data-aos-delay="50">
                {{-- Card 1: Primary Full Logo --}}
                <div class="overflow-hidden rounded-2xl border border-brand-border bg-white shadow-[0_2px_12px_rgba(0,59,82,0.03)] transition-all duration-200 hover:border-brand-green/60 hover:shadow-[0_8px_24px_rgba(0,59,82,0.06)]">
                    <div class="relative flex h-43.75 items-center justify-center border-b border-brand-border bg-white p-6">
                        <span class="absolute left-4 top-4 rounded-md bg-[#eefaf3] px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.06em] text-brand-dark-green">
                            PRIMARY / LIGHT
                        </span>
                        <img
                            src="{{ asset('assets/figma/7ae08508-e54b-4398-947a-7c51e9a61817.png') }}"
                            alt="247Marketing Primary Full Logo"
                            class="h-11 w-auto object-contain"
                        >
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-4 p-5">
                        <div>
                            <h3 class="text-[14.5px] font-bold text-brand-navy">Primary Full Logo</h3>
                            <p class="mt-0.5 text-[12px] text-brand-navy-muted">For white and custom light backgrounds</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="{{ asset('assets/247marketing-light.svg') }}" download="247marketing-logo.svg" class="inline-flex items-center gap-1.5 rounded-lg border border-brand-border bg-white px-3 py-1.5 text-[12px] font-semibold text-brand-navy transition-colors hover:border-brand-green hover:text-brand-dark-green">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                    <polyline points="7 10 12 15 17 10" />
                                    <line x1="12" y1="15" x2="12" y2="3" />
                                </svg>
                                SVG
                            </a>
                            <a href="{{ asset('assets/figma/7ae08508-e54b-4398-947a-7c51e9a61817.png') }}" download="247marketing-logo.png" class="inline-flex items-center gap-1.5 rounded-lg border border-brand-border bg-white px-3 py-1.5 text-[12px] font-semibold text-brand-navy transition-colors hover:border-brand-green hover:text-brand-dark-green">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                    <polyline points="7 10 12 15 17 10" />
                                    <line x1="12" y1="15" x2="12" y2="3" />
                                </svg>
                                PNG
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Card 2: White Logo --}}
                <div class="overflow-hidden rounded-2xl border border-brand-border bg-white shadow-[0_2px_12px_rgba(0,59,82,0.03)] transition-all duration-200 hover:border-brand-green/60 hover:shadow-[0_8px_24px_rgba(0,59,82,0.06)]">
                    <div class="relative flex h-43.75 items-center justify-center border-b border-brand-border bg-brand-navy p-6">
                        <span class="absolute left-4 top-4 rounded-md bg-white/10 px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.06em] text-white/90">
                            WHITE VERSION
                        </span>
                        <img
                            src="{{ asset('assets/247marketing-light.svg') }}"
                            alt="247Marketing White Logo"
                            class="h-11 w-auto object-contain"
                        >
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-4 p-5">
                        <div>
                            <h3 class="text-[14.5px] font-bold text-brand-navy">White Logo</h3>
                            <p class="mt-0.5 text-[12px] text-brand-navy-muted">For dark green, charcoal, or photo overlays</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="{{ asset('assets/247marketing-light.svg') }}" download="247marketing-white-logo.svg" class="inline-flex items-center gap-1.5 rounded-lg border border-brand-border bg-white px-3 py-1.5 text-[12px] font-semibold text-brand-navy transition-colors hover:border-brand-green hover:text-brand-dark-green">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                    <polyline points="7 10 12 15 17 10" />
                                    <line x1="12" y1="15" x2="12" y2="3" />
                                </svg>
                                SVG
                            </a>
                            <a href="{{ asset('assets/247marketing-light.svg') }}" download="247marketing-white-logo.svg" class="inline-flex items-center gap-1.5 rounded-lg border border-brand-border bg-white px-3 py-1.5 text-[12px] font-semibold text-brand-navy transition-colors hover:border-brand-green hover:text-brand-dark-green">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                    <polyline points="7 10 12 15 17 10" />
                                    <line x1="12" y1="15" x2="12" y2="3" />
                                </svg>
                                PNG
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Card 3: Standalone App Mark --}}
                <div class="overflow-hidden rounded-2xl border border-brand-border bg-white shadow-[0_2px_12px_rgba(0,59,82,0.03)] transition-all duration-200 hover:border-brand-green/60 hover:shadow-[0_8px_24px_rgba(0,59,82,0.06)]">
                    <div class="relative flex h-43.75 items-center justify-center border-b border-brand-border bg-[#eaf9f1] p-6">
                        <span class="absolute left-4 top-4 rounded-md bg-white px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.06em] text-brand-dark-green">
                            APP MARK
                        </span>
                        <svg id="brand-app-mark-svg" class="h-14 w-14" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M24 4C12.954 4 4 12.24 4 22.4c0 4.65 1.88 8.89 4.98 12.1L7 43l9.24-3.16C18.67 40.58 21.28 41 24 41c11.046 0 20-8.24 20-18.6C44 12.24 35.046 4 24 4Z" fill="#00C163" stroke="#003B52" stroke-width="2" />
                            <rect x="14" y="21" width="4" height="8" rx="1" fill="#FFFFFF" />
                            <rect x="21" y="17" width="4" height="12" rx="1" fill="#FFFFFF" />
                            <rect x="28" y="13" width="4" height="16" rx="1" fill="#FFFFFF" />
                            <path d="M13 30c6 1 13-1 20-7" stroke="#003B52" stroke-width="2" stroke-linecap="round" />
                        </svg>
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-4 p-5">
                        <div>
                            <h3 class="text-[14.5px] font-bold text-brand-navy">Standalone App Mark</h3>
                            <p class="mt-0.5 text-[12px] text-brand-navy-muted">For favicons, app icons, and social avatars</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="button" data-download-mark="svg" class="inline-flex items-center gap-1.5 rounded-lg border border-brand-border bg-white px-3 py-1.5 text-[12px] font-semibold text-brand-navy transition-colors hover:border-brand-green hover:text-brand-dark-green cursor-pointer">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                    <polyline points="7 10 12 15 17 10" />
                                    <line x1="12" y1="15" x2="12" y2="3" />
                                </svg>
                                SVG
                            </button>
                            <button type="button" data-download-mark="png" class="inline-flex items-center gap-1.5 rounded-lg border border-brand-border bg-white px-3 py-1.5 text-[12px] font-semibold text-brand-navy transition-colors hover:border-brand-green hover:text-brand-dark-green cursor-pointer">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                    <polyline points="7 10 12 15 17 10" />
                                    <line x1="12" y1="15" x2="12" y2="3" />
                                </svg>
                                PNG
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Color Variations --}}
    <section class="py-14 sm:py-16 border-t border-[#e8eff2] bg-white">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div data-aos="fade-up">
                <h2 class="text-[24px] sm:text-[28px] font-extrabold text-brand-navy">
                    Color Variations
                </h2>
                <p class="mt-1.5 max-w-120 text-[13.5px] leading-[1.6] text-brand-navy-muted">
                    Our core brand palette combines vibrant growth, deep ocean teal, and rich forest emerald. Click any hex badge to copy.
                </p>
            </div>

            {{-- Primary 3 Swatches --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mt-8" data-aos="fade-up" data-aos-delay="50">
                @foreach ($primaryColors as $color)
                    <div class="overflow-hidden rounded-[14px] border border-brand-border bg-white shadow-[0_2px_10px_rgba(0,59,82,0.03)] transition-all duration-200 hover:border-brand-green/60 hover:shadow-[0_8px_24px_rgba(0,59,82,0.06)]">
                        <div class="relative h-24 w-full" style="background-color: {{ $color['hex'] }};">
                            <button
                                type="button"
                                data-copy-hex="{{ $color['hex'] }}"
                                class="copy-hex-btn absolute bottom-3 left-4 rounded-md bg-white px-2.5 py-0.5 text-[11px] font-bold tracking-[0.04em] text-brand-navy shadow-sm transition-colors hover:bg-[#eefaf3] hover:text-brand-dark-green cursor-pointer"
                            >
                                {{ $color['hex'] }}
                            </button>
                        </div>
                        <div class="p-5">
                            <h3 class="text-[15px] font-bold text-brand-navy">{{ $color['name'] }}</h3>
                            <p class="mt-0.5 text-[11.5px] font-medium text-[#64748b]">{{ $color['rgb'] }}</p>
                            <p class="mt-2.5 text-[12.5px] leading-[1.55] text-brand-navy-muted">{{ $color['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Secondary 4 Swatches --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mt-5" data-aos="fade-up" data-aos-delay="80">
                @foreach ($secondaryColors as $color)
                    <div class="overflow-hidden rounded-[14px] border border-brand-border bg-white shadow-[0_2px_10px_rgba(0,59,82,0.03)] transition-all duration-200 hover:border-brand-green/60 hover:shadow-[0_8px_24px_rgba(0,59,82,0.06)]">
                        <div class="relative h-16 w-full border-b border-brand-border" style="background-color: {{ $color['hex'] }};">
                            <button
                                type="button"
                                data-copy-hex="{{ $color['hex'] }}"
                                class="copy-hex-btn absolute bottom-2.5 left-4 rounded-md bg-white px-2.5 py-0.5 text-[11px] font-bold tracking-[0.04em] text-brand-navy border border-brand-border transition-colors hover:border-brand-green hover:text-brand-dark-green cursor-pointer"
                            >
                                {{ $color['hex'] }}
                            </button>
                        </div>
                        <div class="p-4">
                            <h3 class="text-[14px] font-bold text-brand-navy">{{ $color['name'] }}</h3>
                            <p class="mt-1 text-[12px] leading-normal text-brand-navy-muted">{{ $color['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Manrope Typeface & Variable Spec --}}
    <section class="py-14 sm:py-16 border-t border-[#e8eff2] bg-white">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div data-aos="fade-up">
                <h2 class="text-[24px] sm:text-[28px] font-extrabold text-brand-navy">
                    Manrope Typeface &amp; Variable Spec
                </h2>
                <p class="mt-1.5 max-w-125 text-[13.5px] leading-[1.6] text-brand-navy-muted">
                    Manrope is our primary typeface across web, product UI, and marketing collateral—engineered for crisp geometric clarity.
                </p>
            </div>

            {{-- Specimen Card --}}
            <div class="mt-8 rounded-2xl border border-brand-border bg-[#f7fbf9] p-6 sm:p-8 flex flex-col md:flex-row md:items-center gap-6 md:gap-10" data-aos="fade-up" data-aos-delay="50">
                <div class="text-[44px] sm:text-[54px] font-extrabold leading-none tracking-[-0.02em] text-brand-dark-green shrink-0">
                    Aa Bb Cc
                </div>
                <div class="min-w-0">
                    <h3 class="text-[18px] font-bold text-brand-navy">Manrope</h3>
                    <p class="mt-1.5 text-[13.5px] leading-[1.6] text-brand-navy-muted">
                        A versatile geometric sans-serif typeface used for display headlines, UI controls, body copy, and tabular data across all our digital touchpoints.
                    </p>
                    <p class="mt-3 text-[11px] font-semibold tracking-[0.04em] text-[#4b6358] wrap-break-word">
                        ABCDEFGHIJKLMNOPQRSTUVWXYZ &bull; 1234567890 &bull; https://app.247marketing.in &bull; 0123456789
                    </p>
                </div>
            </div>

            {{-- 4 Spec Cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-5" data-aos="fade-up" data-aos-delay="80">
                <div class="rounded-[14px] border border-brand-border bg-white p-5 transition-all duration-200 hover:border-brand-green/60 hover:bg-[#f7fbf9]">
                    <p class="text-[10.5px] font-bold uppercase tracking-[0.06em] text-[#64748b]">FAMILY</p>
                    <p class="mt-1.5 text-[17px] font-extrabold text-brand-navy">Manrope</p>
                </div>
                <div class="rounded-[14px] border border-brand-border bg-white p-5 transition-all duration-200 hover:border-brand-green/60 hover:bg-[#f7fbf9]">
                    <p class="text-[10.5px] font-bold uppercase tracking-[0.06em] text-[#64748b]">STYLE</p>
                    <p class="mt-1.5 text-[17px] font-extrabold text-brand-navy">Variable</p>
                </div>
                <div class="rounded-[14px] border border-brand-border bg-white p-5 transition-all duration-200 hover:border-brand-green/60 hover:bg-[#f7fbf9]">
                    <p class="text-[10.5px] font-bold uppercase tracking-[0.06em] text-[#64748b]">WEIGHTS</p>
                    <p class="mt-1.5 text-[17px] font-extrabold text-brand-navy">200 - 800</p>
                </div>
                <div class="rounded-[14px] border border-brand-border bg-white p-5 transition-all duration-200 hover:border-brand-green/60 hover:bg-[#f7fbf9]">
                    <p class="text-[10.5px] font-bold uppercase tracking-[0.06em] text-[#64748b]">LICENSE</p>
                    <p class="mt-1.5 text-[17px] font-extrabold text-brand-navy">Open source</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Logo & Brand Usage Guidelines --}}
    <section class="py-14 sm:py-16 border-t border-[#e8eff2] bg-white">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <h2 data-aos="fade-up" class="text-[24px] sm:text-[28px] font-extrabold text-brand-navy">
                Logo &amp; Brand Usage Guidelines
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-7" data-aos="fade-up" data-aos-delay="50">
                {{-- Do Card --}}
                <div class="rounded-[14px] border border-brand-border bg-[#f7fbf9] p-6">
                    <div class="flex items-center gap-2.5 mb-4">
                        <span class="inline-flex h-6 w-6 items-center justify-center rounded-md bg-brand-mint-badge text-brand-dark-green">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12" />
                            </svg>
                        </span>
                        <h3 class="text-[15px] font-bold text-brand-navy">Do</h3>
                    </div>
                    <ul class="space-y-2.5 text-[13px] leading-[1.6] text-brand-navy-muted">
                        <li class="flex items-start gap-2.5">
                            <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-brand-green"></span>
                            <span>Maintain clear space equal to at least the height of the "24" mark around all sides of the logo.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-brand-green"></span>
                            <span>Use the Primary Logo on crisp white or soft mint backgrounds, and the White Version on dark surfaces.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-brand-green"></span>
                            <span>Use the Standalone App Mark when operating in square/avatar spaces or partner materials.</span>
                        </li>
                    </ul>
                </div>

                {{-- Don't Card --}}
                <div class="rounded-[14px] border border-brand-border bg-[#f7fbf9] p-6">
                    <div class="flex items-center gap-2.5 mb-4">
                        <span class="inline-flex h-6 w-6 items-center justify-center rounded-md bg-[#fee2e2] text-[#dc2626]">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="18" y1="6" x2="6" y2="18" />
                                <line x1="6" y1="6" x2="18" y2="18" />
                            </svg>
                        </span>
                        <h3 class="text-[15px] font-bold text-brand-navy">Don't</h3>
                    </div>
                    <ul class="space-y-2.5 text-[13px] leading-[1.6] text-brand-navy-muted">
                        <li class="flex items-start gap-2.5">
                            <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-[#ef4444]"></span>
                            <span>Do not stretch, skew, rotate, or alter the proportions of the 247 wordmark or mark.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-[#ef4444]"></span>
                            <span>Do not recolor the logo mark outside the approved emerald, white, or dark brand-teal colors.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-[#ef4444]"></span>
                            <span>Do not place the logo over busy, low-contrast photography or unapproved metallic backgrounds.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.copy-hex-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const hex = this.dataset.copyHex;
                    if (!navigator.clipboard) return;
                    navigator.clipboard.writeText(hex).then(() => {
                        const original = this.textContent.trim();
                        this.textContent = 'Copied!';
                        setTimeout(() => {
                            this.textContent = original;
                        }, 1200);
                    });
                });
            });

            document.querySelectorAll('[data-download-mark]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const type = this.dataset.downloadMark;
                    const svgEl = document.getElementById('brand-app-mark-svg');
                    if (!svgEl) return;

                    const serializer = new XMLSerializer();
                    const svgStr = serializer.serializeToString(svgEl);

                    if (type === 'svg') {
                        const blob = new Blob([svgStr], { type: 'image/svg+xml;charset=utf-8' });
                        const url = URL.createObjectURL(blob);
                        const a = document.createElement('a');
                        a.href = url;
                        a.download = '247marketing-app-mark.svg';
                        a.click();
                        URL.revokeObjectURL(url);
                    } else if (type === 'png') {
                        const img = new Image();
                        const svgBlob = new Blob([svgStr], { type: 'image/svg+xml;charset=utf-8' });
                        const url = URL.createObjectURL(svgBlob);
                        img.onload = function () {
                            const canvas = document.createElement('canvas');
                            canvas.width = 512;
                            canvas.height = 512;
                            const ctx = canvas.getContext('2d');
                            ctx.drawImage(img, 0, 0, 512, 512);
                            URL.revokeObjectURL(url);
                            const a = document.createElement('a');
                            a.href = canvas.toDataURL('image/png');
                            a.download = '247marketing-app-mark.png';
                            a.click();
                        };
                        img.src = url;
                    }
                });
            });
        });
    </script>
@endpush
