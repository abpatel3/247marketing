@extends('layouts.app')

@section('title', 'WhatsApp Link Generator - 247Marketing')

@section('content')
    {{-- Hero Banner --}}
    <section class="help-hero-bg -mt-20 pt-36 pb-14 sm:pt-40 sm:pb-16">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center" data-aos="fade-up">
            <h1 class="text-3xl sm:text-4xl lg:text-[44px] font-bold tracking-tight text-brand-navy">
                WhatsApp <span class="text-brand-dark-green">Link Generator</span>
            </h1>
            <p class="mx-auto mt-3 max-w-xl text-sm sm:text-[15px] leading-relaxed text-brand-navy-muted">
                Follow three quick steps below to create a ready-to-share click-to-chat link with a pre-filled welcome message.
            </p>
        </div>
    </section>

    {{-- Link Generator Card Section --}}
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
                            <label for="wa-country" class="mb-1.5 block text-xs font-semibold text-brand-navy">
                                Country
                            </label>
                            <select
                                id="wa-country"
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
                            <label for="wa-phone" class="mb-1.5 block text-xs font-semibold text-brand-navy">
                                Phone number
                            </label>
                            <div class="flex items-center rounded-xl border border-brand-border bg-white overflow-hidden focus-within:border-brand-dark-green">
                                <span id="wa-dial-prefix" class="border-r border-brand-border bg-[#f8fafb] px-3.5 py-2.5 text-sm font-medium text-brand-navy-muted select-none">
                                    +91
                                </span>
                                <input
                                    id="wa-phone"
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

                {{-- Step 2: Choose Template & Pre-Filled Message --}}
                <div class="p-6 sm:p-8 border-b border-brand-border space-y-4">
                    <div class="flex items-center gap-2.5">
                        <span class="inline-flex h-6 w-6 items-center justify-center rounded-md bg-[#e9f8ef] text-xs font-bold text-brand-dark-green">
                            2
                        </span>
                        <h2 class="text-[15px] sm:text-base font-bold text-brand-navy">
                            Choose Template &amp; Pre-Filled Message
                        </h2>
                    </div>

                    <div>
                        <label for="wa-template" class="mb-1.5 block text-xs font-semibold text-brand-navy">
                            Message template <span class="font-normal text-brand-navy-muted/70">(optional)</span>
                        </label>
                        <select
                            id="wa-template"
                            class="w-full rounded-xl border border-brand-border bg-white px-3.5 py-2.5 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none"
                        >
                            <option value="" selected>Select a message template (optional)</option>
                            <option value="Hi {name}! Thanks for your interest - do you have a couple of minutes to chat?">New lead follow-up</option>
                            <option value="Hello {name}, your order #{order_id} has been confirmed and will be shipped shortly.">Order confirmation</option>
                            <option value="Hi {name}, this is a quick reminder for your upcoming appointment on {date}.">Appointment reminder</option>
                            <option value="Hi team! I would like to learn more about your WhatsApp Business API plans.">Product inquiry</option>
                        </select>
                    </div>

                    <div class="relative">
                        <div class="mb-1.5 flex items-center justify-between gap-2">
                            <label for="wa-message" class="block text-xs font-semibold text-brand-navy">
                                Pre-filled message <span class="font-normal text-brand-navy-muted/70">(optional)</span>
                            </label>
                            <button
                                id="wa-emoji-toggle"
                                type="button"
                                class="inline-flex items-center gap-1 rounded-lg border border-brand-border bg-[#f8fafb] px-2.5 py-1 text-xs font-medium text-brand-navy hover:border-[#b7e4c7] hover:bg-[#e9f8ef] transition-colors cursor-pointer"
                            >
                                <span aria-hidden="true">😊</span>
                                <span>Emoji</span>
                            </button>
                        </div>

                        <div
                            id="wa-emoji-picker"
                            class="hidden absolute right-0 top-9 z-30 shadow-xl rounded-2xl overflow-hidden border border-brand-border bg-white"
                        >
                            <emoji-picker
                                id="wa-emoji-element"
                                class="light"
                                style="--border-color: #e0e7ea; --indicator-color: #068245; --input-border-color: #e0e7ea; --button-hover-background: #e9f8ef; --num-columns: 8;"
                            ></emoji-picker>
                        </div>

                        <textarea
                            id="wa-message"
                            rows="3"
                            placeholder="Hi {name}! Thanks for your interest - do you have a couple of minutes to chat?"
                            class="w-full rounded-xl border border-brand-border bg-white px-3.5 py-3 text-sm leading-relaxed text-brand-navy placeholder-brand-navy-muted/50 focus:border-brand-dark-green focus:outline-none"
                        ></textarea>
                    </div>
                </div>

                {{-- Step 3: Preview & Copy Your Link --}}
                <div class="p-6 sm:p-8 bg-brand-mint/70 rounded-b-[20px] space-y-4">
                    <div class="flex items-center gap-2.5">
                        <span class="inline-flex h-6 w-6 items-center justify-center rounded-md bg-[#e9f8ef] text-xs font-bold text-brand-dark-green">
                            3
                        </span>
                        <h2 class="text-[15px] sm:text-base font-bold text-brand-navy">
                            Preview &amp; Copy Your Link
                        </h2>
                    </div>

                    {{-- WhatsApp Chat Preview --}}
                    <div class="rounded-xl border border-brand-border bg-white p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center gap-4">
                        <div class="flex items-center gap-3 shrink-0">
                            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#00b65a] text-xs font-bold text-white">
                                247
                            </div>
                            <div>
                                <p id="wa-preview-number" class="text-sm font-bold text-brand-navy">
                                    +91 8799313219
                                </p>
                                <p class="text-[11px] text-brand-navy-muted">
                                    WhatsApp Chat Preview
                                </p>
                            </div>
                        </div>

                        <div id="wa-preview-message" class="flex-1 rounded-xl border border-[#ccefd9] bg-[#e9f8ef] px-4 py-3 text-[13px] leading-relaxed text-brand-navy">
                            Hi {name}! Thanks for your interest - do you have a couple of minutes to chat?
                        </div>
                    </div>

                    {{-- Generated Link & Actions --}}
                    <div class="rounded-xl border border-brand-border bg-white p-3.5 sm:p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <p id="wa-generated-link" class="min-w-0 flex-1 break-all text-xs sm:text-[13px] leading-relaxed text-brand-navy font-medium">
                            https://wa.me/918799313219?text=Hi%20%7Bname%7D!%20Thanks%20for%20your%20interest%20-%20do%20you%20have%20a%20couple%20of%20minutes%20to%20chat%3F
                        </p>
                        <div class="flex items-center gap-2.5 shrink-0">
                            <a
                                id="wa-open-chat"
                                href="https://wa.me/918799313219?text=Hi%20%7Bname%7D!%20Thanks%20for%20your%20interest%20-%20do%20you%20have%20a%20couple%20of%20minutes%20to%20chat%3F"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center justify-center rounded-lg border border-brand-border bg-white px-3.5 py-2 text-xs font-semibold text-brand-navy hover:border-brand-dark-green hover:text-brand-dark-green transition-colors"
                            >
                                Open chat &rarr;
                            </a>
                            <button
                                id="wa-copy-link"
                                type="button"
                                class="inline-flex items-center justify-center rounded-lg bg-brand-dark-green px-4 py-2 text-xs font-semibold text-white hover:bg-[#056d39] transition-colors cursor-pointer"
                            >
                                Copy Link
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const countrySelect = document.getElementById('wa-country');
            const dialPrefix = document.getElementById('wa-dial-prefix');
            const phoneInput = document.getElementById('wa-phone');
            const templateSelect = document.getElementById('wa-template');
            const messageInput = document.getElementById('wa-message');
            const emojiToggle = document.getElementById('wa-emoji-toggle');
            const emojiPicker = document.getElementById('wa-emoji-picker');
            const emojiElement = document.getElementById('wa-emoji-element');
            const previewNumber = document.getElementById('wa-preview-number');
            const previewMessage = document.getElementById('wa-preview-message');
            const generatedLink = document.getElementById('wa-generated-link');
            const openChatLink = document.getElementById('wa-open-chat');
            const copyButton = document.getElementById('wa-copy-link');

            function updateLink() {
                const countryCode = countrySelect.value;
                const cleanPhone = phoneInput.value.replace(/\D/g, '');
                const message = messageInput.value;

                dialPrefix.textContent = '+' + countryCode;
                previewNumber.textContent = cleanPhone
                    ? '+' + countryCode + ' ' + cleanPhone
                    : '+' + countryCode + ' XXXXXXXXXX';
                previewMessage.textContent = message.trim()
                    ? message
                    : 'Your pre-filled WhatsApp message will appear here...';

                if (!cleanPhone) {
                    generatedLink.textContent = 'Enter your WhatsApp number above to generate your link';
                    generatedLink.classList.add('text-brand-navy-muted/70');
                    generatedLink.classList.remove('text-brand-navy');
                    openChatLink.href = '#';
                    openChatLink.classList.add('pointer-events-none', 'opacity-50');
                    return;
                }

                const baseUrl = 'https://wa.me/' + countryCode + cleanPhone;
                const fullUrl = message.trim()
                    ? baseUrl + '?text=' + encodeURIComponent(message)
                    : baseUrl;

                generatedLink.textContent = fullUrl;
                generatedLink.classList.remove('text-brand-navy-muted/70');
                generatedLink.classList.add('text-brand-navy');
                openChatLink.href = fullUrl;
                openChatLink.classList.remove('pointer-events-none', 'opacity-50');
            }

            countrySelect.addEventListener('change', updateLink);
            phoneInput.addEventListener('input', updateLink);
            messageInput.addEventListener('input', updateLink);

            templateSelect.addEventListener('change', function () {
                if (templateSelect.value !== '') {
                    messageInput.value = templateSelect.value;
                } else {
                    messageInput.value = '';
                }
                updateLink();
            });

            emojiToggle.addEventListener('click', function (e) {
                e.stopPropagation();
                emojiPicker.classList.toggle('hidden');
            });

            if (emojiElement) {
                emojiElement.addEventListener('emoji-click', function (event) {
                    const emoji = event.detail?.unicode || '';
                    if (!emoji) return;

                    const start = messageInput.selectionStart ?? messageInput.value.length;
                    const end = messageInput.selectionEnd ?? messageInput.value.length;
                    const val = messageInput.value;

                    messageInput.value = val.slice(0, start) + emoji + val.slice(end);
                    messageInput.focus();
                    messageInput.setSelectionRange(start + emoji.length, start + emoji.length);
                    emojiPicker.classList.add('hidden');
                    updateLink();
                });
            }

            document.addEventListener('click', function (e) {
                if (!emojiPicker.contains(e.target) && e.target !== emojiToggle) {
                    emojiPicker.classList.add('hidden');
                }
            });

            copyButton.addEventListener('click', function () {
                const cleanPhone = phoneInput.value.replace(/\D/g, '');
                if (!cleanPhone) {
                    phoneInput.focus();
                    return;
                }
                const url = generatedLink.textContent.trim();
                navigator.clipboard.writeText(url).then(function () {
                    const originalText = copyButton.textContent;
                    copyButton.textContent = 'Copied!';
                    setTimeout(function () {
                        copyButton.textContent = originalText;
                    }, 1800);
                });
            });

            updateLink();
        });
    </script>
@endsection
