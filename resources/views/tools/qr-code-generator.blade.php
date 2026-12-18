@extends('layouts.app')

@section('title', 'WhatsApp QR Code Generator - 247Marketing')

@section('content')
    {{-- Hero Banner --}}
    <section class="help-hero-bg -mt-20 pt-36 pb-14 sm:pt-40 sm:pb-16">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center" data-aos="fade-up">
            <h1 class="text-3xl sm:text-4xl lg:text-[44px] font-bold tracking-tight text-brand-navy">
                WhatsApp <span class="text-brand-dark-green">QR Code Generator</span>
            </h1>
            <p class="mx-auto mt-3 max-w-xl text-sm sm:text-[15px] leading-relaxed text-brand-navy-muted">
                Create a branded, print-ready WhatsApp QR code in three quick steps for packaging, store counters, and event booths.
            </p>
        </div>
    </section>

    {{-- QR Code Generator Card Section --}}
    <section class="bg-white py-12 sm:py-16">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-190 rounded-[20px] border border-brand-border bg-white shadow-[0_12px_36px_rgba(0,59,82,0.06)]" data-aos="fade-up" data-aos-delay="100">
                {{-- Step 1: Enter Your WhatsApp Number --}}
                <div class="p-6 sm:p-8 border-b border-brand-border">
                    <div class="flex items-center gap-2.5">
                        <span class="inline-flex h-6 w-6 items-center justify-center rounded-md bg-[#e9f8ef] text-xs font-bold text-brand-dark-green">
                            1
                        </span>
                        <h2 class="text-[15px] sm:text-base font-bold text-brand-navy">
                            Enter Your WhatsApp Number <span class="font-normal text-brand-navy-muted/70">(required)</span>
                        </h2>
                    </div>

                    <div class="mt-4 grid grid-cols-1 sm:grid-cols-12 gap-4">
                        <div class="sm:col-span-4">
                            <label for="qr-country" class="mb-1.5 block text-xs font-semibold text-brand-navy">
                                Country
                            </label>
                            <select
                                id="qr-country"
                                class="w-full rounded-xl border border-brand-border bg-white px-3.5 py-2.5 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none"
                            >
                                <option value="91" selected>India +91</option>
                                <option value="1">United States +1</option>
                                <option value="44">United Kingdom +44</option>
                                <option value="971">UAE +971</option>
                                <option value="65">Singapore +65</option>
                                <option value="61">Australia +61</option>
                                <option value="49">Germany +49</option>
                            </select>
                        </div>

                        <div class="sm:col-span-8">
                            <label for="qr-phone" class="mb-1.5 block text-xs font-semibold text-brand-navy">
                                Phone number
                            </label>
                            <div class="flex items-center rounded-xl border border-brand-border bg-white overflow-hidden focus-within:border-brand-dark-green">
                                <span id="qr-dial-prefix" class="border-r border-brand-border bg-[#f8fafb] px-3.5 py-2.5 text-sm font-medium text-brand-navy-muted select-none">
                                    +91
                                </span>
                                <input
                                    id="qr-phone"
                                    type="tel"
                                    inputmode="numeric"
                                    value=""
                                    placeholder="8799313219"
                                    class="w-full px-3.5 py-2.5 text-sm text-brand-navy placeholder-brand-navy-muted/50 focus:outline-none"
                                >
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Step 2: Customize Scan Message & QR Style --}}
                <div class="p-6 sm:p-8 border-b border-brand-border space-y-5">
                    <div class="flex items-center gap-2.5">
                        <span class="inline-flex h-6 w-6 items-center justify-center rounded-md bg-[#e9f8ef] text-xs font-bold text-brand-dark-green">
                            2
                        </span>
                        <h2 class="text-[15px] sm:text-base font-bold text-brand-navy">
                            Customize Scan Message &amp; QR Style <span class="font-normal text-brand-navy-muted/70">(optional)</span>
                        </h2>
                    </div>

                    <div>
                        <label for="qr-message" class="mb-1.5 block text-xs font-semibold text-brand-navy">
                            Pre-filled scan message
                        </label>
                        <textarea
                            id="qr-message"
                            rows="3"
                            placeholder="Hi 247 Marketing! I scanned your QR code and would like to get started."
                            class="w-full rounded-xl border border-brand-border bg-white px-3.5 py-3 text-sm leading-relaxed text-brand-navy placeholder-brand-navy-muted/50 focus:border-brand-dark-green focus:outline-none"
                        ></textarea>
                    </div>

                    <div>
                        <p class="mb-2 block text-xs font-semibold text-brand-navy">
                            QR Code Color
                        </p>
                        <div class="flex items-center gap-2.5" role="radiogroup" aria-label="QR Code Color">
                            @foreach ([
                                ['hex' => '#003b52', 'label' => 'Deep Navy', 'active' => true],
                                ['hex' => '#068245', 'label' => 'Forest Green', 'active' => false],
                                ['hex' => '#00b65a', 'label' => 'Brand Green', 'active' => false],
                                ['hex' => '#0f172a', 'label' => 'Charcoal', 'active' => false],
                            ] as $color)
                                <button
                                    type="button"
                                    data-qr-color="{{ $color['hex'] }}"
                                    aria-label="{{ $color['label'] }}"
                                    aria-pressed="{{ $color['active'] ? 'true' : 'false' }}"
                                    class="qr-color-btn flex h-8 w-8 items-center justify-center rounded-lg border-2 {{ $color['active'] ? 'border-brand-navy ring-2 ring-brand-navy/20' : 'border-transparent' }} p-0.5 transition-all cursor-pointer"
                                >
                                    <span class="h-full w-full rounded-md" style="background-color: {{ $color['hex'] }};"></span>
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Step 3: Preview & Copy Your QR Code --}}
                <div class="p-6 sm:p-8 bg-brand-mint/70 rounded-b-[20px] space-y-4">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2.5">
                            <span class="inline-flex h-6 w-6 items-center justify-center rounded-md bg-[#e9f8ef] text-xs font-bold text-brand-dark-green">
                                3
                            </span>
                            <h2 class="text-[15px] sm:text-base font-bold text-brand-navy">
                                Preview &amp; Copy Your QR Code
                            </h2>
                        </div>
                        <span class="text-[11px] font-medium text-brand-navy-muted/80">
                            Vector SVG
                        </span>
                    </div>

                    <div class="rounded-xl border border-brand-border bg-white p-5 flex flex-col sm:flex-row items-center gap-6">
                        {{-- Left QR Box --}}
                        <div class="rounded-xl border border-brand-border bg-[#f8fafb] p-4 flex flex-col items-center justify-center shrink-0">
                            <div class="relative flex h-37 w-37 items-center justify-center rounded-lg bg-white p-2 border border-brand-border">
                                <div id="qr-svg-container" class="h-full w-full [&>svg]:h-full [&>svg]:w-full"></div>
                                <div class="pointer-events-none absolute inset-0 flex items-center justify-center">
                                    <span class="flex h-7 w-7 items-center justify-center rounded-md bg-[#00b65a] text-white shadow-sm ring-2 ring-white">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path d="M12 2a9.9 9.9 0 0 0-8.48 15.02L2 22l5.12-1.46A9.9 9.9 0 1 0 12 2Zm5.17 13.86c-.22.61-1.27 1.17-1.76 1.24-.45.07-1.02.1-1.65-.1-.38-.12-.87-.28-1.5-.55-2.64-1.14-4.36-3.8-4.49-3.98-.13-.18-1.07-1.42-1.07-2.71 0-1.29.68-1.92.92-2.18.24-.26.52-.33.7-.33h.5c.16 0 .38-.06.59.45.22.52.74 1.81.81 1.94.07.13.11.29.02.47-.09.18-.13.29-.26.45-.13.16-.27.35-.39.47-.13.13-.26.27-.11.53.15.26.68 1.12 1.46 1.81 1.01.9 1.86 1.18 2.12 1.31.26.13.41.11.57-.07.15-.18.66-.77.83-1.03.17-.26.35-.22.59-.13.24.09 1.53.72 1.79.85.26.13.44.2.5.31.07.11.07.63-.15 1.24Z"/>
                                        </svg>
                                    </span>
                                </div>
                            </div>
                            <p class="mt-2.5 text-[11px] font-medium text-brand-navy-muted">
                                Scan to chat on WhatsApp
                            </p>
                        </div>

                        {{-- Right Details & Actions --}}
                        <div class="flex-1 min-w-0 w-full space-y-3">
                            <div>
                                <h3 class="text-sm font-bold text-brand-navy">
                                    Print-Ready WhatsApp QR Code
                                </h3>
                                <p class="mt-1 text-xs leading-relaxed text-brand-navy-muted">
                                    Scales cleanly to any print or screen size without losing sharpness. Encodes your official wa.me link directly.
                                </p>
                            </div>

                            <div class="rounded-lg border border-brand-border bg-[#f8fafb] px-3.5 py-2.5">
                                <p id="qr-generated-link" class="break-all text-xs leading-relaxed text-brand-navy-muted/70">
                                    Enter your WhatsApp number above to generate your QR code
                                </p>
                            </div>

                            <div class="flex flex-wrap items-center gap-2.5 pt-1">
                                <button
                                    id="qr-copy-svg"
                                    type="button"
                                    class="inline-flex items-center justify-center rounded-lg bg-brand-dark-green px-4 py-2 text-xs font-semibold text-white hover:bg-[#056d39] transition-colors cursor-pointer"
                                >
                                    Copy QR SVG
                                </button>
                                <button
                                    id="qr-copy-link"
                                    type="button"
                                    class="inline-flex items-center justify-center rounded-lg border border-brand-border bg-white px-3.5 py-2 text-xs font-semibold text-brand-navy hover:border-brand-dark-green hover:text-brand-dark-green transition-colors cursor-pointer"
                                >
                                    Copy Link
                                </button>
                                <a
                                    id="qr-test-link"
                                    href="#"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="pointer-events-none opacity-50 inline-flex items-center justify-center rounded-lg border border-brand-border bg-white px-3.5 py-2 text-xs font-semibold text-brand-navy hover:border-brand-dark-green hover:text-brand-dark-green transition-colors"
                                >
                                    <span>Test</span>
                                    <svg width="11" height="8" viewBox="71 2 11 7.5" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" class="ml-1 inline-block">
                                        <path d="M71.5282 6.30485V5.0291H79.2097L77.3872 3.2066L78.1634 2.43035L81.4034 5.67035L78.1634 8.91035L77.3872 8.1341L79.2164 6.30485H71.5282Z" fill="#003B52"/>
                                    </svg>
                                </a>
                                <button
                                    id="qr-reset"
                                    type="button"
                                    class="px-2 py-2 text-xs font-medium text-brand-navy-muted hover:text-brand-navy transition-colors cursor-pointer"
                                >
                                    Reset
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const countrySelect = document.getElementById('qr-country');
            const dialPrefix = document.getElementById('qr-dial-prefix');
            const phoneInput = document.getElementById('qr-phone');
            const messageInput = document.getElementById('qr-message');
            const colorButtons = document.querySelectorAll('.qr-color-btn');
            const svgContainer = document.getElementById('qr-svg-container');
            const generatedLink = document.getElementById('qr-generated-link');
            const copySvgButton = document.getElementById('qr-copy-svg');
            const copyLinkButton = document.getElementById('qr-copy-link');
            const testLink = document.getElementById('qr-test-link');
            const resetButton = document.getElementById('qr-reset');

            let selectedColor = '#003b52';
            let currentSvgMarkup = '';

            async function updateQrCode() {
                const countryCode = countrySelect.value;
                const cleanPhone = phoneInput.value.replace(/\D/g, '');
                const message = messageInput.value;

                dialPrefix.textContent = '+' + countryCode;

                const hasPhone = cleanPhone.length > 0;
                const baseUrl = 'https://wa.me/' + countryCode + (hasPhone ? cleanPhone : '8799313219');
                const qrTargetUrl = message.trim()
                    ? baseUrl + '?text=' + encodeURIComponent(message)
                    : baseUrl;

                if (hasPhone) {
                    generatedLink.textContent = qrTargetUrl;
                    generatedLink.classList.remove('text-brand-navy-muted/70');
                    generatedLink.classList.add('text-brand-navy');
                    testLink.href = qrTargetUrl;
                    testLink.classList.remove('pointer-events-none', 'opacity-50');
                } else {
                    generatedLink.textContent = 'Enter your WhatsApp number above to generate your QR code';
                    generatedLink.classList.add('text-brand-navy-muted/70');
                    generatedLink.classList.remove('text-brand-navy');
                    testLink.href = '#';
                    testLink.classList.add('pointer-events-none', 'opacity-50');
                }

                if (typeof window.generateQrSvg === 'function') {
                    try {
                        currentSvgMarkup = await window.generateQrSvg(qrTargetUrl, selectedColor);
                        svgContainer.innerHTML = currentSvgMarkup;
                    } catch (err) {
                        console.error('QR generation failed:', err);
                    }
                }
            }

            colorButtons.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    selectedColor = btn.getAttribute('data-qr-color') || '#003b52';
                    colorButtons.forEach(function (other) {
                        other.classList.remove('border-brand-navy', 'ring-2', 'ring-brand-navy/20');
                        other.classList.add('border-transparent');
                        other.setAttribute('aria-pressed', 'false');
                    });
                    btn.classList.remove('border-transparent');
                    btn.classList.add('border-brand-navy', 'ring-2', 'ring-brand-navy/20');
                    btn.setAttribute('aria-pressed', 'true');
                    updateQrCode();
                });
            });

            countrySelect.addEventListener('change', updateQrCode);
            phoneInput.addEventListener('input', updateQrCode);
            messageInput.addEventListener('input', updateQrCode);

            copySvgButton.addEventListener('click', function () {
                if (!phoneInput.value.replace(/\D/g, '')) {
                    phoneInput.focus();
                    return;
                }
                if (!currentSvgMarkup) return;
                navigator.clipboard.writeText(currentSvgMarkup).then(function () {
                    const original = copySvgButton.textContent;
                    copySvgButton.textContent = 'Copied SVG!';
                    setTimeout(function () {
                        copySvgButton.textContent = original;
                    }, 1800);
                });
            });

            copyLinkButton.addEventListener('click', function () {
                if (!phoneInput.value.replace(/\D/g, '')) {
                    phoneInput.focus();
                    return;
                }
                navigator.clipboard.writeText(generatedLink.textContent.trim()).then(function () {
                    const original = copyLinkButton.textContent;
                    copyLinkButton.textContent = 'Copied!';
                    setTimeout(function () {
                        copyLinkButton.textContent = original;
                    }, 1800);
                });
            });

            resetButton.addEventListener('click', function () {
                countrySelect.value = '91';
                phoneInput.value = '';
                messageInput.value = '';
                colorButtons[0].click();
            });

            updateQrCode();
        });
    </script>
@endsection
