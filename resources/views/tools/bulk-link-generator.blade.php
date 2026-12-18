@extends('layouts.app')

@section('title', 'WhatsApp Bulk Link Generator - 247Marketing')

@section('content')
    {{-- Hero Banner --}}
    <section class="help-hero-bg -mt-20 pt-36 pb-14 sm:pt-40 sm:pb-16">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center" data-aos="fade-up">
            <h1 class="text-3xl sm:text-4xl lg:text-[44px] font-bold tracking-tight text-brand-navy">
                WhatsApp <span class="text-brand-dark-green">Bulk Link Generator</span>
            </h1>
            <p class="mx-auto mt-3 max-w-xl text-sm sm:text-[15px] leading-relaxed text-brand-navy-muted">
                Paste a list of contacts, personalize one shared message, and generate dozens of click-to-chat links in seconds.
            </p>
        </div>
    </section>

    {{-- Bulk Link Generator Card Section --}}
    <section class="bg-white py-12 sm:py-16">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-190 rounded-[20px] border border-brand-border bg-white shadow-[0_12px_36px_rgba(0,59,82,0.06)]" data-aos="fade-up" data-aos-delay="100">
                {{-- Step 1: Paste Your Contact Numbers --}}
                <div class="p-6 sm:p-8 border-b border-brand-border">
                    <div class="flex items-center gap-2.5">
                        <span class="inline-flex h-6 w-6 items-center justify-center rounded-md bg-[#e9f8ef] text-xs font-bold text-brand-dark-green">
                            1
                        </span>
                        <h2 class="text-[15px] sm:text-base font-bold text-brand-navy">
                            Paste Your Contact Numbers
                        </h2>
                    </div>

                    <div class="mt-4 grid grid-cols-1 sm:grid-cols-12 gap-4">
                        <div class="sm:col-span-4">
                            <label for="bulk-country" class="mb-1.5 block text-xs font-semibold text-brand-navy">
                                Default country
                            </label>
                            <select
                                id="bulk-country"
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
                            <p class="mt-2 text-[11px] leading-relaxed text-brand-navy-muted/80">
                                Applied to numbers without a country code.
                            </p>
                        </div>

                        <div class="sm:col-span-8">
                            <label for="bulk-contacts" class="mb-1.5 block text-xs font-semibold text-brand-navy">
                                Contact list (Name or Number per line)
                            </label>
                            <textarea
                                id="bulk-contacts"
                                rows="4"
                                placeholder="Aarav Mehta, 9876543210&#10;Priya Sharma, 9123456789&#10;Rohan Kapoor, 9988776655&#10;Neha Verma, 9765432100"
                                class="w-full rounded-xl border border-brand-border bg-white px-3.5 py-2.5 font-mono text-xs leading-relaxed text-brand-navy placeholder-brand-navy-muted/50 focus:border-brand-dark-green focus:outline-none"
                            ></textarea>
                        </div>
                    </div>
                </div>

                {{-- Step 2: Write Your Personalized Message --}}
                <div class="p-6 sm:p-8 border-b border-brand-border space-y-3.5">
                    <div class="flex items-center gap-2.5">
                        <span class="inline-flex h-6 w-6 items-center justify-center rounded-md bg-[#e9f8ef] text-xs font-bold text-brand-dark-green">
                            2
                        </span>
                        <h2 class="text-[15px] sm:text-base font-bold text-brand-navy">
                            Write Your Personalized Message
                        </h2>
                    </div>

                    <textarea
                        id="bulk-message"
                        rows="3"
                        placeholder="Hi &#123;&#123;name&#125;&#125;, your 24/7 Marketing onboarding slot is ready. Reply here to confirm!"
                        class="w-full rounded-xl border border-brand-border bg-white px-3.5 py-3 text-sm leading-relaxed text-brand-navy placeholder-brand-navy-muted/50 focus:border-brand-dark-green focus:outline-none"
                    ></textarea>

                    <div class="flex flex-wrap items-center gap-2">
                        <button
                            id="bulk-insert-name"
                            type="button"
                            class="inline-flex items-center rounded-lg border border-brand-mint-badge bg-brand-mint px-3 py-1.5 text-xs font-semibold text-brand-dark-green hover:bg-[#e9f8ef] transition-colors cursor-pointer"
                        >
                            + Insert &#123;&#123;name&#125;&#125;
                        </button>
                        <button
                            type="button"
                            data-bulk-preset="Hi &#123;&#123;name&#125;&#125;, thanks for your interest in 24/7 Marketing! Do you have a couple of minutes to chat?"
                            class="bulk-preset-btn inline-flex items-center rounded-lg border border-brand-mint-badge bg-brand-mint px-3 py-1.5 text-xs font-semibold text-brand-dark-green hover:bg-[#e9f8ef] transition-colors cursor-pointer"
                        >
                            + Lead Follow-Up
                        </button>
                        <button
                            type="button"
                            data-bulk-preset="Hello &#123;&#123;name&#125;&#125;, your order has been dispatched and is on the way!"
                            class="bulk-preset-btn inline-flex items-center rounded-lg border border-brand-mint-badge bg-brand-mint px-3 py-1.5 text-xs font-semibold text-brand-dark-green hover:bg-[#e9f8ef] transition-colors cursor-pointer"
                        >
                            + Order Dispatch
                        </button>
                    </div>
                </div>

                {{-- Step 3: Generated Link Queue --}}
                <div class="p-6 sm:p-8 bg-brand-mint/70 rounded-b-[20px] space-y-4">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2.5">
                            <span class="inline-flex h-6 w-6 items-center justify-center rounded-md bg-[#e9f8ef] text-xs font-bold text-brand-dark-green">
                                3
                            </span>
                            <h2 class="text-[15px] sm:text-base font-bold text-brand-navy">
                                Generated Link Queue
                            </h2>
                        </div>
                        <span id="bulk-ready-badge" class="text-[11px] font-medium text-brand-navy-muted">
                            0 Links Ready
                        </span>
                    </div>

                    {{-- Queue List --}}
                    <div id="bulk-queue-list" class="max-h-85 overflow-y-auto space-y-3 pr-1"></div>

                    {{-- Footer Summary & Actions --}}
                    <div class="rounded-xl border border-brand-border bg-white px-4 py-3 flex flex-wrap items-center justify-between gap-3">
                        <span id="bulk-summary-text" class="text-xs font-semibold text-brand-navy">
                            0 personalized wa.me links ready
                        </span>
                        <div class="flex items-center gap-2.5">
                            <button
                                id="bulk-reset"
                                type="button"
                                class="px-2 py-1.5 text-xs font-medium text-brand-navy-muted hover:text-brand-navy transition-colors cursor-pointer"
                            >
                                Reset
                            </button>
                            <button
                                id="bulk-copy-csv"
                                type="button"
                                class="inline-flex items-center justify-center rounded-lg border border-brand-border bg-white px-3.5 py-1.5 text-xs font-semibold text-brand-navy hover:border-brand-dark-green hover:text-brand-dark-green transition-colors cursor-pointer"
                            >
                                Copy CSV
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const countrySelect = document.getElementById('bulk-country');
            const contactsInput = document.getElementById('bulk-contacts');
            const messageInput = document.getElementById('bulk-message');
            const insertNameBtn = document.getElementById('bulk-insert-name');
            const presetButtons = document.querySelectorAll('.bulk-preset-btn');
            const queueList = document.getElementById('bulk-queue-list');
            const readyBadge = document.getElementById('bulk-ready-badge');
            const summaryText = document.getElementById('bulk-summary-text');
            const resetBtn = document.getElementById('bulk-reset');
            const copyCsvBtn = document.getElementById('bulk-copy-csv');

            let currentItems = [];

            function escapeHtml(str) {
                return str
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            function parseContacts(raw, defaultCountryCode) {
                const lines = raw.split(/\r?\n/);
                const parsed = [];

                lines.forEach(function (line) {
                    const trimmed = line.trim();
                    if (!trimmed) return;

                    let name = '';
                    let rawPhone = '';

                    if (trimmed.includes(',')) {
                        const parts = trimmed.split(',');
                        name = parts[0].trim();
                        rawPhone = parts.slice(1).join('').trim();
                    } else if (trimmed.includes('\t')) {
                        const parts = trimmed.split('\t');
                        name = parts[0].trim();
                        rawPhone = parts.slice(1).join('').trim();
                    } else {
                        rawPhone = trimmed;
                    }

                    const digits = rawPhone.replace(/\D/g, '');
                    if (!digits) return;

                    let fullDigits = digits;
                    if (!rawPhone.startsWith('+') && digits.length <= 10) {
                        fullDigits = defaultCountryCode + digits;
                    }

                    parsed.push({
                        name: name || 'Contact',
                        displayPhone: '+' + fullDigits,
                        digits: fullDigits,
                    });
                });

                return parsed;
            }

            function renderQueue() {
                const defaultCountry = countrySelect.value;
                const contacts = parseContacts(contactsInput.value, defaultCountry);
                const template = messageInput.value;

                currentItems = contacts.map(function (contact) {
                    const personalizedMsg = template.replace(/\{\{\s*name\s*\}\}/gi, contact.name).trim();
                    const baseUrl = 'https://wa.me/' + contact.digits;
                    const url = personalizedMsg
                        ? baseUrl + '?text=' + encodeURIComponent(personalizedMsg)
                        : baseUrl;

                    return {
                        name: contact.name,
                        displayPhone: contact.displayPhone,
                        url: url,
                    };
                });

                const count = currentItems.length;
                readyBadge.textContent = count + (count === 1 ? ' Link Ready' : ' Links Ready');
                summaryText.textContent = count + (count === 1 ? ' personalized wa.me link ready' : ' personalized wa.me links ready');

                if (count === 0) {
                    queueList.innerHTML =
                        '<div class="rounded-xl border border-dashed border-[#ccefd9] bg-white p-6 text-center text-xs leading-relaxed text-brand-navy-muted">' +
                        'Paste contact numbers above (one per line, optionally as <span class="font-semibold text-brand-navy">Name, Number</span>) to generate your WhatsApp link queue.' +
                        '</div>';
                    return;
                }

                queueList.innerHTML = currentItems
                    .map(function (item, idx) {
                        return (
                            '<div class="rounded-xl border border-brand-border bg-white p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">' +
                                '<div class="min-w-0 flex-1">' +
                                    '<div class="flex flex-wrap items-center gap-2">' +
                                        '<span class="text-sm font-bold text-brand-navy">' + escapeHtml(item.name) + '</span>' +
                                        '<span class="rounded-full bg-[#e9f8ef] px-2.5 py-0.5 text-[11px] font-semibold text-brand-dark-green">' + escapeHtml(item.displayPhone) + '</span>' +
                                    '</div>' +
                                    '<p class="mt-1.5 break-all text-xs leading-relaxed text-brand-navy-muted">' + escapeHtml(item.url) + '</p>' +
                                '</div>' +
                                '<div class="flex items-center gap-2 shrink-0">' +
                                    '<button type="button" data-copy-index="' + idx + '" class="bulk-row-copy rounded-lg border border-[#b7e4c7] bg-[#e9f8ef] px-3 py-1.5 text-xs font-semibold text-brand-dark-green hover:bg-[#d2f6e5] transition-colors cursor-pointer">Copy</button>' +
                                    '<a href="' + escapeHtml(item.url) + '" target="_blank" rel="noopener noreferrer" class="rounded-lg border border-brand-border bg-white px-3 py-1.5 text-xs font-semibold text-brand-navy hover:border-brand-dark-green hover:text-brand-dark-green transition-colors">Test &rarr;</a>' +
                                '</div>' +
                            '</div>'
                        );
                    })
                    .join('');

                queueList.querySelectorAll('.bulk-row-copy').forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        const index = Number(btn.getAttribute('data-copy-index'));
                        const item = currentItems[index];
                        if (!item) return;

                        navigator.clipboard.writeText(item.url).then(function () {
                            const orig = btn.textContent;
                            btn.textContent = 'Copied!';
                            setTimeout(function () {
                                btn.textContent = orig;
                            }, 1600);
                        });
                    });
                });
            }

            countrySelect.addEventListener('change', renderQueue);
            contactsInput.addEventListener('input', renderQueue);
            messageInput.addEventListener('input', renderQueue);

            insertNameBtn.addEventListener('click', function () {
                const token = '{' + '{name}' + '}';
                const start = messageInput.selectionStart ?? messageInput.value.length;
                const end = messageInput.selectionEnd ?? messageInput.value.length;
                const val = messageInput.value;

                messageInput.value = val.slice(0, start) + token + val.slice(end);
                messageInput.focus();
                messageInput.setSelectionRange(start + token.length, start + token.length);
                renderQueue();
            });

            presetButtons.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    messageInput.value = btn.getAttribute('data-bulk-preset') || '';
                    messageInput.focus();
                    renderQueue();
                });
            });

            resetBtn.addEventListener('click', function () {
                countrySelect.value = '91';
                contactsInput.value = '';
                messageInput.value = '';
                renderQueue();
            });

            copyCsvBtn.addEventListener('click', function () {
                if (currentItems.length === 0) {
                    contactsInput.focus();
                    return;
                }

                const rows = [['Name', 'Phone', 'WhatsApp Link']];
                currentItems.forEach(function (item) {
                    rows.push([item.name, item.displayPhone, item.url]);
                });

                const tsv = rows
                    .map(function (cols) {
                        return cols
                            .map(function (col) {
                                return String(col).replace(/[\t\r\n]+/g, ' ');
                            })
                            .join('\t');
                    })
                    .join('\n');

                const htmlRows = rows
                    .map(function (cols, rowIndex) {
                        const tag = rowIndex === 0 ? 'th' : 'td';
                        return (
                            '<tr>' +
                            cols
                                .map(function (col, colIndex) {
                                    const style = colIndex === 1 && rowIndex > 0 ? ' style="mso-number-format:\'\\@\';"' : '';
                                    return '<' + tag + style + '>' + escapeHtml(String(col)) + '</' + tag + '>';
                                })
                                .join('') +
                            '</tr>'
                        );
                    })
                    .join('');
                const html = '<table>' + htmlRows + '</table>';

                function showCopied() {
                    const orig = copyCsvBtn.textContent;
                    copyCsvBtn.textContent = 'Copied!';
                    setTimeout(function () {
                        copyCsvBtn.textContent = orig;
                    }, 1800);
                }

                if (window.ClipboardItem && navigator.clipboard.write) {
                    const item = new ClipboardItem({
                        'text/html': new Blob([html], { type: 'text/html' }),
                        'text/plain': new Blob([tsv], { type: 'text/plain' }),
                    });
                    navigator.clipboard.write([item]).then(showCopied).catch(function () {
                        navigator.clipboard.writeText(tsv).then(showCopied);
                    });
                } else {
                    navigator.clipboard.writeText(tsv).then(showCopied);
                }
            });

            renderQueue();
        });
    </script>
@endsection
