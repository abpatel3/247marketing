@extends('layouts.app')

@section('title', 'WhatsApp Button Generator - 247Marketing')

@section('content')
    {{-- Hero Banner --}}
    <section class="help-hero-bg -mt-20 pt-36 pb-14 sm:pt-40 sm:pb-16">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center" data-aos="fade-up">
            <h1 class="text-3xl sm:text-4xl lg:text-[44px] font-bold tracking-tight text-brand-navy">
                WhatsApp <span class="text-brand-dark-green">Button Generator</span>
            </h1>
            <p class="mx-auto mt-3 max-w-xl text-sm sm:text-[15px] leading-relaxed text-brand-navy-muted">
                Customize a lightweight WhatsApp chat button for your website, WordPress, or Shopify store in three simple steps.
            </p>
        </div>
    </section>

    {{-- Button Generator Card Section --}}
    <section class="bg-white py-12 sm:py-16">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-190 rounded-[20px] border border-brand-border bg-white shadow-[0_12px_36px_rgba(0,59,82,0.06)]" data-aos="fade-up" data-aos-delay="100">
                {{-- Step 1: Enter Number & Welcome Message --}}
                <div class="p-6 sm:p-8 border-b border-brand-border space-y-4">
                    <div class="flex items-center gap-2.5">
                        <span class="inline-flex h-6 w-6 items-center justify-center rounded-md bg-[#e9f8ef] text-xs font-bold text-brand-dark-green">
                            1
                        </span>
                        <h2 class="text-[15px] sm:text-base font-bold text-brand-navy">
                            Enter Number &amp; Welcome Message <span class="font-normal text-brand-navy-muted/70">(required)</span>
                        </h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-4">
                        <div class="sm:col-span-4">
                            <label for="btn-country" class="mb-1.5 block text-xs font-semibold text-brand-navy">
                                Country
                            </label>
                            <select
                                id="btn-country"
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
                            <label for="btn-phone" class="mb-1.5 block text-xs font-semibold text-brand-navy">
                                Phone number
                            </label>
                            <div class="flex items-center rounded-xl border border-brand-border bg-white overflow-hidden focus-within:border-brand-dark-green">
                                <span id="btn-dial-prefix" class="border-r border-brand-border bg-[#f8fafb] px-3.5 py-2.5 text-sm font-medium text-brand-navy-muted select-none">
                                    +91
                                </span>
                                <input
                                    id="btn-phone"
                                    type="tel"
                                    inputmode="numeric"
                                    value=""
                                    placeholder="8799313219"
                                    class="w-full px-3.5 py-2.5 text-sm text-brand-navy placeholder-brand-navy-muted/50 focus:outline-none"
                                >
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="btn-label" class="mb-1.5 block text-xs font-semibold text-brand-navy">
                                Button label
                            </label>
                            <input
                                id="btn-label"
                                type="text"
                                value=""
                                placeholder="Chat with us on WhatsApp"
                                class="w-full rounded-xl border border-brand-border bg-white px-3.5 py-2.5 text-sm text-brand-navy placeholder-brand-navy-muted/50 focus:border-brand-dark-green focus:outline-none"
                            >
                        </div>

                        <div>
                            <label for="btn-greeting" class="mb-1.5 block text-xs font-semibold text-brand-navy">
                                Pre-filled greeting
                            </label>
                            <input
                                id="btn-greeting"
                                type="text"
                                value=""
                                placeholder="Hi! I am visiting your website and would like to chat."
                                class="w-full rounded-xl border border-brand-border bg-white px-3.5 py-2.5 text-sm text-brand-navy placeholder-brand-navy-muted/50 focus:border-brand-dark-green focus:outline-none"
                            >
                        </div>
                    </div>
                </div>

                {{-- Step 2: Style Your Button --}}
                <div class="p-6 sm:p-8 border-b border-brand-border space-y-4">
                    <div class="flex items-center gap-2.5">
                        <span class="inline-flex h-6 w-6 items-center justify-center rounded-md bg-[#e9f8ef] text-xs font-bold text-brand-dark-green">
                            2
                        </span>
                        <h2 class="text-[15px] sm:text-base font-bold text-brand-navy">
                            Style Your Button
                        </h2>
                    </div>

                    <div>
                        <p class="mb-2 block text-xs font-semibold text-brand-navy">
                            Button color
                        </p>
                        <div class="flex items-center gap-2.5" role="radiogroup" aria-label="Button color">
                            @foreach ([
                                ['hex' => '#068245', 'label' => 'Forest Green', 'active' => true],
                                ['hex' => '#00b65a', 'label' => 'Brand Green', 'active' => false],
                                ['hex' => '#003b52', 'label' => 'Deep Navy', 'active' => false],
                                ['hex' => '#0f172a', 'label' => 'Charcoal', 'active' => false],
                            ] as $color)
                                <button
                                    type="button"
                                    data-btn-color="{{ $color['hex'] }}"
                                    aria-label="{{ $color['label'] }}"
                                    aria-pressed="{{ $color['active'] ? 'true' : 'false' }}"
                                    class="btn-color-swatch flex h-8 w-8 items-center justify-center rounded-lg border-2 {{ $color['active'] ? 'border-brand-navy ring-2 ring-brand-navy/20' : 'border-transparent' }} p-0.5 transition-all cursor-pointer"
                                >
                                    <span class="h-full w-full rounded-md" style="background-color: {{ $color['hex'] }};"></span>
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Step 3: Preview & Copy HTML Snippet --}}
                <div class="p-6 sm:p-8 bg-brand-mint/70 rounded-b-[20px] space-y-4">
                    <div class="flex items-center gap-2.5">
                        <span class="inline-flex h-6 w-6 items-center justify-center rounded-md bg-[#e9f8ef] text-xs font-bold text-brand-dark-green">
                            3
                        </span>
                        <h2 class="text-[15px] sm:text-base font-bold text-brand-navy">
                            Preview &amp; Copy HTML Snippet
                        </h2>
                    </div>

                    {{-- Website Button Preview --}}
                    <div class="rounded-xl border border-brand-border bg-white p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <h3 class="text-sm font-bold text-brand-navy">
                                Website Button Preview
                            </h3>
                            <p class="mt-0.5 text-xs text-brand-navy-muted">
                                Renders inline inside your page section or contact block.
                            </p>
                        </div>

                        <a
                            id="btn-live-preview"
                            href="#"
                            target="_blank"
                            rel="noopener noreferrer"
                            style="background-color: #068245;"
                            class="inline-flex items-center justify-center gap-2 rounded-full px-5 py-2.5 text-sm font-bold text-white shadow-sm hover:opacity-95 transition-opacity shrink-0"
                        >
                            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M12 2a9.9 9.9 0 0 0-8.48 15.02L2 22l5.12-1.46A9.9 9.9 0 1 0 12 2Zm5.17 13.86c-.22.61-1.27 1.17-1.76 1.24-.45.07-1.02.1-1.65-.1-.38-.12-.87-.28-1.5-.55-2.64-1.14-4.36-3.8-4.49-3.98-.13-.18-1.07-1.42-1.07-2.71 0-1.29.68-1.92.92-2.18.24-.26.52-.33.7-.33h.5c.16 0 .38-.06.59.45.22.52.74 1.81.81 1.94.07.13.11.29.02.47-.09.18-.13.29-.26.45-.13.16-.27.35-.39.47-.13.13-.26.27-.11.53.15.26.68 1.12 1.46 1.81 1.01.9 1.86 1.18 2.12 1.31.26.13.41.11.57-.07.15-.18.66-.77.83-1.03.17-.26.35-.22.59-.13.24.09 1.53.72 1.79.85.26.13.44.2.5.31.07.11.07.63-.15 1.24Z"/>
                            </svg>
                            <span id="btn-live-label">Chat with us on WhatsApp</span>
                        </a>
                    </div>

                    {{-- Dark HTML Code Box --}}
                    <div class="rounded-xl bg-[#002b3d] p-4 sm:p-5 overflow-x-auto">
                        <pre class="m-0"><code id="btn-html-snippet" class="block font-mono text-xs leading-relaxed text-brand-mint-badge whitespace-pre-wrap break-all"></code></pre>
                    </div>

                    {{-- Bottom Actions --}}
                    <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                        <p class="text-xs text-brand-navy-muted">
                            Paste directly into WordPress, Shopify, Webflow, or HTML.
                        </p>
                        <div class="flex items-center gap-2.5">
                            <button
                                id="btn-reset"
                                type="button"
                                class="px-2 py-2 text-xs font-medium text-brand-navy-muted hover:text-brand-navy transition-colors cursor-pointer"
                            >
                                Reset
                            </button>
                            <a
                                id="btn-test-link"
                                href="#"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="pointer-events-none opacity-50 inline-flex items-center justify-center rounded-lg border border-brand-border bg-white px-3.5 py-2 text-xs font-semibold text-brand-navy hover:border-brand-dark-green hover:text-brand-dark-green transition-colors"
                            >
                                <span>Test button</span>
                                <svg width="11" height="8" viewBox="71 2 11 7.5" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" class="ml-1 inline-block">
                                    <path d="M71.5282 6.30485V5.0291H79.2097L77.3872 3.2066L78.1634 2.43035L81.4034 5.67035L78.1634 8.91035L77.3872 8.1341L79.2164 6.30485H71.5282Z" fill="#003B52"/>
                                </svg>
                            </a>
                            <button
                                id="btn-copy-snippet"
                                type="button"
                                class="inline-flex items-center justify-center rounded-lg bg-brand-dark-green px-4 py-2 text-xs font-semibold text-white hover:bg-[#056d39] transition-colors cursor-pointer"
                            >
                                Copy HTML Snippet
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const countrySelect = document.getElementById('btn-country');
            const dialPrefix = document.getElementById('btn-dial-prefix');
            const phoneInput = document.getElementById('btn-phone');
            const labelInput = document.getElementById('btn-label');
            const greetingInput = document.getElementById('btn-greeting');
            const colorSwatches = document.querySelectorAll('.btn-color-swatch');
            const livePreview = document.getElementById('btn-live-preview');
            const liveLabel = document.getElementById('btn-live-label');
            const snippetCode = document.getElementById('btn-html-snippet');
            const testLink = document.getElementById('btn-test-link');
            const copySnippetBtn = document.getElementById('btn-copy-snippet');
            const resetBtn = document.getElementById('btn-reset');

            let selectedColor = '#068245';

            function escapeHtmlAttr(str) {
                return str
                    .replace(/&/g, '&amp;')
                    .replace(/"/g, '&quot;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;');
            }

            function updateButtonGenerator() {
                const countryCode = countrySelect.value;
                const cleanPhone = phoneInput.value.replace(/\D/g, '');
                const label = labelInput.value.trim() || 'Chat with us on WhatsApp';
                const greeting = greetingInput.value.trim();

                dialPrefix.textContent = '+' + countryCode;
                liveLabel.textContent = label;
                livePreview.style.backgroundColor = selectedColor;

                const hasPhone = cleanPhone.length > 0;
                const targetPhone = hasPhone ? cleanPhone : '8799313219';
                const baseUrl = 'https://wa.me/' + countryCode + targetPhone;
                const fullUrl = greeting ? baseUrl + '?text=' + encodeURIComponent(greeting) : baseUrl;

                if (hasPhone) {
                    livePreview.href = fullUrl;
                    testLink.href = fullUrl;
                    testLink.classList.remove('pointer-events-none', 'opacity-50');
                } else {
                    livePreview.href = '#';
                    testLink.href = '#';
                    testLink.classList.add('pointer-events-none', 'opacity-50');
                }

                const waIconSvg =
                    '<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" style="flex-shrink:0;">' +
                    '<path d="M12 2a9.9 9.9 0 0 0-8.48 15.02L2 22l5.12-1.46A9.9 9.9 0 1 0 12 2Zm5.17 13.86c-.22.61-1.27 1.17-1.76 1.24-.45.07-1.02.1-1.65-.1-.38-.12-.87-.28-1.5-.55-2.64-1.14-4.36-3.8-4.49-3.98-.13-.18-1.07-1.42-1.07-2.71 0-1.29.68-1.92.92-2.18.24-.26.52-.33.7-.33h.5c.16 0 .38-.06.59.45.22.52.74 1.81.81 1.94.07.13.11.29.02.47-.09.18-.13.29-.26.45-.13.16-.27.35-.39.47-.13.13-.26.27-.11.53.15.26.68 1.12 1.46 1.81 1.01.9 1.86 1.18 2.12 1.31.26.13.41.11.57-.07.15-.18.66-.77.83-1.03.17-.26.35-.22.59-.13.24.09 1.53.72 1.79.85.26.13.44.2.5.31.07.11.07.63-.15 1.24Z"/>' +
                    '</svg>';

                const snippet =
                    '<a href="' + (hasPhone ? fullUrl : 'https://wa.me/' + countryCode + 'YOUR_NUMBER' + (greeting ? '?text=' + encodeURIComponent(greeting) : '')) + '" target="_blank" rel="noopener"\n' +
                    '   style="display:inline-flex;align-items:center;gap:8px;padding:12px 22px;background:' + selectedColor + ';color:#ffffff;border-radius:999px;font-family:sans-serif;font-size:16px;font-weight:700;text-decoration:none;">\n' +
                    '  ' + waIconSvg + '\n' +
                    '  <span>' + escapeHtmlAttr(label) + '</span>\n' +
                    '</a>';

                snippetCode.textContent = snippet;
            }

            colorSwatches.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    selectedColor = btn.getAttribute('data-btn-color') || '#068245';
                    colorSwatches.forEach(function (other) {
                        other.classList.remove('border-brand-navy', 'ring-2', 'ring-brand-navy/20');
                        other.classList.add('border-transparent');
                        other.setAttribute('aria-pressed', 'false');
                    });
                    btn.classList.remove('border-transparent');
                    btn.classList.add('border-brand-navy', 'ring-2', 'ring-brand-navy/20');
                    btn.setAttribute('aria-pressed', 'true');
                    updateButtonGenerator();
                });
            });

            countrySelect.addEventListener('change', updateButtonGenerator);
            phoneInput.addEventListener('input', updateButtonGenerator);
            labelInput.addEventListener('input', updateButtonGenerator);
            greetingInput.addEventListener('input', updateButtonGenerator);

            livePreview.addEventListener('click', function (e) {
                if (!phoneInput.value.replace(/\D/g, '')) {
                    e.preventDefault();
                    phoneInput.focus();
                }
            });

            copySnippetBtn.addEventListener('click', function () {
                if (!phoneInput.value.replace(/\D/g, '')) {
                    phoneInput.focus();
                    return;
                }
                navigator.clipboard.writeText(snippetCode.textContent).then(function () {
                    const orig = copySnippetBtn.textContent;
                    copySnippetBtn.textContent = 'Copied!';
                    setTimeout(function () {
                        copySnippetBtn.textContent = orig;
                    }, 1800);
                });
            });

            resetBtn.addEventListener('click', function () {
                countrySelect.value = '91';
                phoneInput.value = '';
                labelInput.value = '';
                greetingInput.value = '';
                colorSwatches[0].click();
            });

            updateButtonGenerator();
        });
    </script>
@endsection
