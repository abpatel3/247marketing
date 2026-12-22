@php
    $promoPopup = \App\Models\PromotionalPopup::current();
    $promoCaptcha = ($promoPopup->is_active && $promoPopup->image_url) ? \App\Support\FormCaptcha::challenge('promo') : null;
@endphp

@if ($promoPopup->is_active && $promoPopup->image_url)
    <div
        id="promo-popup-overlay"
        class="fixed inset-0 z-100 hidden items-center justify-center bg-black/65 p-5 sm:p-8 backdrop-blur-[3px]"
        role="dialog"
        aria-modal="true"
        aria-label="Promotional Offer"
    >
        <div id="promo-popup-dialog" class="relative w-full max-w-[660px] transition-all duration-200">
            {{-- Floating Close Button (never covers banner artwork) --}}
            <button
                type="button"
                id="promo-popup-close"
                aria-label="Close popup"
                class="absolute -top-3.5 -right-3.5 z-30 flex h-9 w-9 items-center justify-center rounded-full border border-brand-border bg-white text-brand-navy shadow-[0_6px_18px_rgba(0,0,0,0.22)] hover:bg-red-50 hover:text-red-600 transition-colors cursor-pointer"
            >
                <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                    <path d="M18 6L6 18M6 6l12 12" />
                </svg>
            </button>

            <div class="overflow-hidden rounded-[22px] bg-white ring-1 ring-black/10 shadow-[0_28px_70px_rgba(0,0,0,0.38)]">
                {{-- Step 1: Promotional Image --}}
                <div id="promo-step-image" class="cursor-pointer group relative bg-white">
                    <img
                        src="{{ $promoPopup->image_url }}"
                        alt="{{ $promoPopup->form_title }}"
                        class="block w-full max-h-[82vh] object-contain transition-transform duration-300 group-hover:scale-[1.01]"
                    >
                </div>

                {{-- Step 2: Lead Form --}}
                <div id="promo-step-form" class="hidden p-6 sm:p-8">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <span class="inline-block rounded-full bg-[#e9f8ef] px-2.5 py-0.5 text-[10.5px] font-bold uppercase tracking-[0.06em] text-brand-dark-green">
                                Special Offer
                            </span>
                            <h3 class="mt-2 text-xl sm:text-2xl font-extrabold text-brand-navy leading-tight">{{ $promoPopup->form_title }}</h3>
                            <p class="mt-1 text-xs sm:text-[13px] leading-relaxed text-brand-navy-muted">{{ $promoPopup->form_subtitle }}</p>
                        </div>
                    </div>

                    <form id="promo-popup-form" class="mt-5 space-y-3.5">
                        {{-- Invisible honeypot field for spam bots --}}
                        <div class="hidden" aria-hidden="true">
                            <input type="text" name="website_url" tabindex="-1" autocomplete="off">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-brand-navy mb-1">Your Name *</label>
                            <input
                                type="text"
                                name="name"
                                required
                                placeholder="e.g. Aarav Patel"
                                class="w-full rounded-xl border border-brand-border bg-[#f8fafb] px-3.5 py-2.5 text-sm text-brand-navy focus:border-brand-green focus:bg-white focus:outline-none"
                            >
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-brand-navy mb-1">Phone Number *</label>
                            <input
                                type="tel"
                                name="phone"
                                required
                                placeholder="+91 98765 43210"
                                class="w-full rounded-xl border border-brand-border bg-[#f8fafb] px-3.5 py-2.5 text-sm text-brand-navy focus:border-brand-green focus:bg-white focus:outline-none"
                            >
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-brand-navy mb-1">Message</label>
                            <textarea
                                name="message"
                                rows="3"
                                placeholder="Tell us about your requirement..."
                                class="w-full rounded-xl border border-brand-border bg-[#f8fafb] px-3.5 py-2.5 text-sm text-brand-navy focus:border-brand-green focus:bg-white focus:outline-none"
                            ></textarea>
                        </div>

                        {{-- Security Math Check (CAPTCHA) --}}
                        <div class="flex items-center justify-between gap-2.5 rounded-xl border border-brand-border bg-[#f8fafb] px-3.5 py-2.5">
                            <label for="promo-captcha" class="text-xs font-semibold text-brand-navy">
                                Security Check: <span id="promo-captcha-question" class="rounded bg-white px-1.5 py-0.5 font-bold text-brand-dark-green border border-brand-border">{{ $promoCaptcha['question'] ?? '' }}</span> = ? *
                            </label>
                            <input
                                id="promo-captcha"
                                type="number"
                                name="captcha_answer"
                                inputmode="numeric"
                                required
                                placeholder="Ans"
                                class="w-20 rounded-lg border border-brand-border bg-white px-2.5 py-1.5 text-center text-xs font-bold text-brand-navy focus:border-brand-green focus:outline-none"
                            >
                        </div>

                        <p id="promo-form-error" class="hidden text-xs font-medium text-red-600"></p>

                        <div class="pt-1 flex items-center gap-3">
                            <button
                                type="button"
                                id="promo-back-to-image"
                                class="rounded-xl border border-brand-border px-4 py-3 text-xs font-semibold text-brand-navy hover:bg-[#f8fafb] transition-colors cursor-pointer"
                            >
                                &larr; Back
                            </button>
                            <button
                                type="submit"
                                id="promo-form-submit"
                                class="flex-1 rounded-xl bg-brand-dark-green hover:bg-[#056d39] px-5 py-3 text-sm font-semibold text-white shadow-sm transition-colors cursor-pointer"
                            >
                                Submit Details
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Step 3: Thank You State --}}
                <div id="promo-step-thanks" class="hidden p-7 sm:p-8 text-center">
                    <div class="mx-auto flex h-13 w-13 items-center justify-center rounded-full bg-[#e9f8ef] text-brand-dark-green">
                        <svg class="h-6.5 w-6.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12" />
                        </svg>
                    </div>
                    <h3 class="mt-4 text-xl sm:text-2xl font-extrabold text-brand-navy">{{ $promoPopup->thank_you_title }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-brand-navy-muted">{{ $promoPopup->thank_you_message }}</p>
                    <button
                        type="button"
                        id="promo-thanks-close"
                        class="mt-6 inline-flex items-center justify-center rounded-xl bg-brand-dark-green px-7 py-2.5 text-sm font-semibold text-white hover:bg-[#056d39] transition-colors cursor-pointer"
                    >
                        Done
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const STORAGE_KEY = '247m_promo_popup_state';
            const ONE_DAY_MS = 24 * 60 * 60 * 1000;
            const REOPEN_DELAY_MS = 3 * 60 * 1000; // 3 minutes

            const overlay = document.getElementById('promo-popup-overlay');
            const dialog = document.getElementById('promo-popup-dialog');
            const closeBtn = document.getElementById('promo-popup-close');
            const backBtn = document.getElementById('promo-back-to-image');
            const thanksCloseBtn = document.getElementById('promo-thanks-close');
            const stepImage = document.getElementById('promo-step-image');
            const stepForm = document.getElementById('promo-step-form');
            const stepThanks = document.getElementById('promo-step-thanks');
            const form = document.getElementById('promo-popup-form');
            const errorEl = document.getElementById('promo-form-error');
            const submitBtn = document.getElementById('promo-form-submit');

            let reopenTimer = null;

            function readState() {
                try {
                    const raw = localStorage.getItem(STORAGE_KEY);
                    if (!raw) return null;
                    const parsed = JSON.parse(raw);
                    if (!parsed.expiresAt || Date.now() > parsed.expiresAt) {
                        localStorage.removeItem(STORAGE_KEY);
                        return null;
                    }
                    return parsed;
                } catch (e) {
                    return null;
                }
            }

            function writeState(status) {
                try {
                    const existing = readState();
                    const expiresAt = existing && existing.expiresAt ? existing.expiresAt : (Date.now() + ONE_DAY_MS);
                    localStorage.setItem(STORAGE_KEY, JSON.stringify({
                        status: status,
                        updatedAt: Date.now(),
                        expiresAt: expiresAt,
                    }));
                } catch (e) {}
            }

            function setDialogWidth(mode) {
                if (mode === 'image') {
                    dialog.classList.remove('max-w-md');
                    dialog.classList.add('max-w-[660px]');
                } else {
                    dialog.classList.remove('max-w-[660px]');
                    dialog.classList.add('max-w-md');
                }
            }

            function showPopup() {
                setDialogWidth('image');
                stepImage.classList.remove('hidden');
                stepForm.classList.add('hidden');
                stepThanks.classList.add('hidden');
                overlay.classList.remove('hidden');
                overlay.classList.add('flex');
            }

            function hidePopup() {
                overlay.classList.add('hidden');
                overlay.classList.remove('flex');
            }

            function handleDismissWithoutSubmit() {
                hidePopup();
                const current = readState();
                if (current && current.status === 'submitted') {
                    return;
                }
                writeState('dismissed');
                clearTimeout(reopenTimer);
                reopenTimer = setTimeout(function () {
                    const latest = readState();
                    if (!latest || latest.status !== 'submitted') {
                        showPopup();
                    }
                }, REOPEN_DELAY_MS);
            }

            const state = readState();
            if (!state) {
                setTimeout(showPopup, 1500);
            } else if (state.status === 'dismissed') {
                const elapsed = Date.now() - (state.updatedAt || 0);
                const remaining = Math.max(0, REOPEN_DELAY_MS - elapsed);
                reopenTimer = setTimeout(function () {
                    const latest = readState();
                    if (!latest || latest.status !== 'submitted') {
                        showPopup();
                    }
                }, remaining);
            }

            stepImage.addEventListener('click', function () {
                setDialogWidth('form');
                stepImage.classList.add('hidden');
                stepForm.classList.remove('hidden');
            });

            backBtn.addEventListener('click', function () {
                setDialogWidth('image');
                stepForm.classList.add('hidden');
                stepImage.classList.remove('hidden');
            });

            closeBtn.addEventListener('click', handleDismissWithoutSubmit);
            overlay.addEventListener('click', function (e) {
                if (e.target === overlay) {
                    handleDismissWithoutSubmit();
                }
            });

            thanksCloseBtn.addEventListener('click', function () {
                hidePopup();
            });

            form.addEventListener('submit', async function (e) {
                e.preventDefault();
                errorEl.classList.add('hidden');
                submitBtn.disabled = true;
                submitBtn.textContent = 'Submitting...';

                try {
                    const formData = new FormData(form);
                    const response = await fetch('{{ route("promo-popup.submit") }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                        },
                        body: formData,
                    });

                    if (!response.ok) {
                        const errData = await response.json().catch(() => ({}));
                        if (errData.captcha_question) {
                            const qEl = document.getElementById('promo-captcha-question');
                            const aEl = document.getElementById('promo-captcha');
                            if (qEl) qEl.textContent = errData.captcha_question;
                            if (aEl) aEl.value = '';
                        }
                        throw new Error(errData.message || 'Please check your details and try again.');
                    }

                    writeState('submitted');
                    clearTimeout(reopenTimer);
                    stepForm.classList.add('hidden');
                    stepThanks.classList.remove('hidden');
                    form.reset();
                } catch (err) {
                    errorEl.textContent = err.message;
                    errorEl.classList.remove('hidden');
                } finally {
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Submit Details';
                }
            });
        });
    </script>
@endif
