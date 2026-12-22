@extends('layouts.app')

@section('content')
<section class="bg-white py-12 sm:py-16 lg:py-20">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">

        {{-- Left Column: Heading, Intro & Contact Cards --}}
        <div class="lg:col-span-6" data-aos="fade-right">
            <h1 class="text-[32px] sm:text-[42px] lg:text-[46px] font-extrabold leading-[1.15] tracking-[-0.72px] text-brand-navy">
                Let’s Talk About Scaling<br class="hidden sm:inline">
                Your WhatsApp Growth
            </h1>

            <p class="mt-4 max-w-130 text-[15px] sm:text-[16px] leading-6.5 text-brand-navy-muted">
                We are dedicated to helping businesses thrive with smart, data-driven marketing strategies. Our team works around the clock to deliver measurable results through innovative digital campaigns.
            </p>

            <div class="mt-8 flex flex-col gap-4 max-w-139.5">
                {{-- We're at --}}
                <div class="flex items-start gap-4 rounded-[18px] border border-brand-border bg-white p-5 shadow-[0_4px_14px_rgba(0,59,82,0.04)] transition-colors hover:border-brand-green">
                    <span class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-brand-mint-badge text-brand-dark-green">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                        </svg>
                    </span>
                    @php
                        $contactSettings = \App\Models\SiteSetting::current();
                    @endphp
                    <div>
                        <h2 class="text-[14px] font-bold leading-5 text-brand-navy">We're at</h2>
                        <p class="mt-1 text-[13.5px] leading-5.25 text-brand-navy-muted">
                            {{ $contactSettings->address }}
                        </p>
                    </div>
                </div>

                {{-- Email Us --}}
                <div class="flex items-start gap-4 rounded-[18px] border border-brand-border bg-white p-5 shadow-[0_4px_14px_rgba(0,59,82,0.04)] transition-colors hover:border-brand-green">
                    <span class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-brand-mint-badge text-brand-dark-green">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                        </svg>
                    </span>
                    <div>
                        <h2 class="text-[14px] font-bold leading-5 text-brand-navy">Email Us</h2>
                        <p class="mt-1 text-[13.5px] leading-5.25 text-brand-navy-muted">
                            Support: <a href="mailto:{{ $contactSettings->support_email }}" class="hover:text-brand-dark-green hover:underline">{{ $contactSettings->support_email }}</a>
                        </p>
                        <p class="text-[13.5px] leading-5.25 text-brand-navy-muted">
                            Legal &amp; General: <a href="mailto:{{ $contactSettings->general_email }}" class="hover:text-brand-dark-green hover:underline">{{ $contactSettings->general_email }}</a>
                        </p>
                    </div>
                </div>

                {{-- Contact Us --}}
                <div class="flex items-start gap-4 rounded-[18px] border border-brand-border bg-white p-5 shadow-[0_4px_14px_rgba(0,59,82,0.04)] transition-colors hover:border-brand-green">
                    <span class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-brand-mint-badge text-brand-dark-green">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                        </svg>
                    </span>
                    <div>
                        <h2 class="text-[14px] font-bold leading-5 text-brand-navy">Contact Us (9 AM - 6 PM)</h2>
                        <p class="mt-1 text-[13.5px] leading-5.25 text-brand-navy-muted">
                            Sales: <a href="{{ $contactSettings->phone_href }}" class="hover:text-brand-dark-green hover:underline">{{ $contactSettings->phone_number }}</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Column: Send Us a Message Form Card --}}
        <div class="lg:col-span-6" data-aos="fade-left" data-aos-delay="80">
            <div class="rounded-3xl border border-brand-border bg-white p-6 sm:p-8 shadow-[0_4px_14px_rgba(0,59,82,0.04)]">
                <h2 class="text-[22px] sm:text-[24px] font-extrabold leading-7.5 text-brand-navy">
                    Send Us a Message
                </h2>
                <p class="mt-1 text-[13px] leading-5 text-brand-navy-muted">
                    Share your details and our team will reach out within one business day.
                </p>

                @if (session('contact_success'))
                    <div class="mt-4 rounded-xl border border-brand-green bg-brand-mint-card px-4 py-3 text-[13.5px] font-semibold text-brand-dark-green">
                        {{ session('contact_success') }}
                    </div>
                @endif

                @php
                    $topics = ['Sales & Demo', 'WhatsApp API Onboarding', 'Technical Support', 'Billing & Enterprise'];
                    $selectedTopic = old('topic', 'Sales & Demo');
                    $contactCaptcha = \App\Support\FormCaptcha::challenge('contact');
                @endphp

                <form method="POST" action="{{ route('contact.submit') }}" class="mt-5 space-y-4">
                    @csrf
                    <input type="hidden" name="topic" id="contact-topic-input" value="{{ $selectedTopic }}">
                    {{-- Invisible honeypot field for spam bots --}}
                    <div class="hidden" aria-hidden="true">
                        <label for="contact-website-url">Website</label>
                        <input id="contact-website-url" name="website_url" type="text" tabindex="-1" autocomplete="off">
                    </div>

                    {{-- Topic Pills --}}
                    <div class="flex flex-wrap gap-2" role="radiogroup" aria-label="Inquiry topic">
                        @foreach ($topics as $topic)
                            @php $isActive = $selectedTopic === $topic; @endphp
                            <button
                                type="button"
                                data-topic-pill="{{ $topic }}"
                                class="rounded-full border px-3.5 py-1.5 text-[12px] font-semibold transition-colors cursor-pointer {{ $isActive ? 'border-brand-green bg-brand-mint-card text-brand-dark-green' : 'border-brand-border bg-white text-brand-navy-muted hover:border-brand-green' }}">
                                {{ $topic }}
                            </button>
                        @endforeach
                    </div>

                    {{-- Name & Phone --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-1">
                        <div>
                            <label for="contact-name" class="block text-[12px] font-bold text-brand-navy">
                                Your Name <span class="text-brand-dark-green">*</span>
                            </label>
                            <input
                                id="contact-name"
                                name="name"
                                type="text"
                                required
                                value="{{ old('name') }}"
                                placeholder="e.g. Aarav Patel"
                                class="mt-1.5 w-full rounded-xl border border-brand-border bg-[#F2F5F6] px-4 py-3 text-[14px] text-brand-navy placeholder:text-[#848484] focus:border-brand-green focus:bg-white focus:outline-none transition-colors">
                            @error('name')
                                <p class="mt-1 text-[12px] text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="contact-phone" class="block text-[12px] font-bold text-brand-navy">
                                Your Phone <span class="text-brand-dark-green">*</span>
                            </label>
                            <input
                                id="contact-phone"
                                name="phone"
                                type="tel"
                                required
                                value="{{ old('phone') }}"
                                placeholder="+91 98765 43210"
                                class="mt-1.5 w-full rounded-xl border border-brand-border bg-[#F2F5F6] px-4 py-3 text-[14px] text-brand-navy placeholder:text-[#848484] focus:border-brand-green focus:bg-white focus:outline-none transition-colors">
                            @error('phone')
                                <p class="mt-1 text-[12px] text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Business Email --}}
                    <div>
                        <label for="contact-email" class="block text-[12px] font-bold text-brand-navy">
                            Business Email
                        </label>
                        <input
                            id="contact-email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            placeholder="you@company.com"
                            class="mt-1.5 w-full rounded-xl border border-brand-border bg-[#F2F5F6] px-4 py-3 text-[14px] text-brand-navy placeholder:text-[#848484] focus:border-brand-green focus:bg-white focus:outline-none transition-colors">
                        @error('email')
                            <p class="mt-1 text-[12px] text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Message --}}
                    <div>
                        <label for="contact-message" class="block text-[12px] font-bold text-brand-navy">
                            Your message
                        </label>
                        <textarea
                            id="contact-message"
                            name="message"
                            rows="4"
                            placeholder="Tell us about your business, monthly messaging volume, or how we can help..."
                            class="mt-1.5 w-full rounded-xl border border-brand-border bg-[#F2F5F6] px-4 py-3 text-[14px] text-brand-navy placeholder:text-[#848484] focus:border-brand-green focus:bg-white focus:outline-none transition-colors resize-y">{{ old('message') }}</textarea>
                        @error('message')
                            <p class="mt-1 text-[12px] text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Security Math Check (CAPTCHA) --}}
                    <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-brand-border bg-[#F2F5F6] px-4 py-3">
                        <label for="contact-captcha" class="text-[12.5px] font-bold text-brand-navy">
                            Security Check: What is <span class="rounded-md bg-white px-2 py-0.5 text-brand-dark-green border border-brand-border">{{ $contactCaptcha['question'] }}</span> ? <span class="text-brand-dark-green">*</span>
                        </label>
                        <input
                            id="contact-captcha"
                            name="captcha_answer"
                            type="number"
                            inputmode="numeric"
                            required
                            placeholder="Answer"
                            class="w-24 rounded-lg border border-brand-border bg-white px-3 py-2 text-center text-[14px] font-bold text-brand-navy focus:border-brand-green focus:outline-none">
                        @error('captcha_answer')
                            <p class="w-full text-[12px] font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button
                        type="submit"
                        class="mt-2 inline-flex h-12 w-full items-center justify-center rounded-full bg-brand-green px-6 text-[15px] font-bold text-white hover:bg-brand-dark-green transition-colors cursor-pointer">
                        Send Message
                    </button>

                    <p class="text-center text-[12px] text-[#848484]">
                        By submitting, you agree to our <a href="{{ route('privacy.show') }}" class="underline hover:text-brand-navy">Privacy Policy</a>. Your data stays confidential.
                    </p>
                </form>
            </div>
        </div>

    </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const topicInput = document.getElementById('contact-topic-input');
        const topicPills = document.querySelectorAll('[data-topic-pill]');
        if (!topicInput || !topicPills.length) return;

        topicPills.forEach((pill) => {
            pill.addEventListener('click', () => {
                const value = pill.getAttribute('data-topic-pill');
                topicInput.value = value;
                topicPills.forEach((p) => {
                    const active = p === pill;
                    p.classList.toggle('border-brand-green', active);
                    p.classList.toggle('bg-brand-mint-card', active);
                    p.classList.toggle('text-brand-dark-green', active);
                    p.classList.toggle('border-brand-border', !active);
                    p.classList.toggle('bg-white', !active);
                    p.classList.toggle('text-brand-navy-muted', !active);
                });
            });
        });
    });
</script>
@endsection
