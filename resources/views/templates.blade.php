@extends('layouts.app')

@section('title', 'Templates - 247Marketing')

@section('content')
    @php
        $industries = [
            [
                'title' => 'Education & EdTech',
                'desc' => 'Admission updates, enquiry follow-ups, class reminders, fee notifications, exam schedules, and course announcements for schools, colleges, and online learning platforms.',
                'cta' => 'Explore Education Templates',
            ],
            [
                'title' => 'Retail & D2C',
                'desc' => 'Order confirmations, shipping and delivery updates, COD checks, payment reminders, and cart-recovery messages for online stores and D2C brands.',
                'cta' => 'Explore Retail Templates',
            ],
            [
                'title' => 'Travel & Hospitality',
                'desc' => 'Booking confirmations, itinerary updates, travel reminders, hotel check-in details, and reservation notifications for travel agencies, hotels, and hospitality businesses.',
                'cta' => 'Explore Travel Templates',
            ],
            [
                'title' => 'Real Estate',
                'desc' => 'Property enquiry responses, site visit confirmations, appointment reminders, project updates, and follow-up messages for real estate agents and property businesses.',
                'cta' => 'Explore Real Estate Templates',
            ],
        ];
    @endphp

    {{-- Hero Banner --}}
    <section class="help-hero-bg -mt-20 pt-36 pb-20 sm:pt-40 sm:pb-24">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 data-aos="fade-up" class="text-[32px] sm:text-[42px] lg:text-[46px] font-bold leading-[1.2] tracking-[-0.02em] text-[#051c22]">
                Ready-to-Use Templates <span class="text-brand-dark-green">for Every<br class="hidden sm:inline"> Business</span>
            </h1>
            <p data-aos="fade-up" data-aos-delay="60" class="mt-4 mx-auto max-w-160 text-[14.5px] sm:text-[15.5px] leading-[1.65] text-brand-navy-muted">
                Explore WhatsApp message templates designed for different industries. Find the right messages to connect with customers, share updates, and manage everyday business communication.
            </p>
        </div>
    </section>

    {{-- Browse by Industry --}}
    <section class="py-14 sm:py-16 lg:py-20 bg-white">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <h2 data-aos="fade-up" class="text-[24px] sm:text-[26px] font-extrabold text-brand-navy">
                Browse by Industry
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-7" data-aos="fade-up" data-aos-delay="50">
                @foreach ($industries as $item)
                    <div class="group flex flex-col justify-between rounded-2xl border border-brand-border bg-white p-7 shadow-[0_2px_12px_rgba(0,59,82,0.03)] transition-all duration-200 hover:border-brand-green/60 hover:bg-[#f7fbf9] hover:shadow-[0_8px_24px_rgba(0,59,82,0.06)]">
                        <div>
                            <h3 class="text-[18px] font-bold text-brand-navy">
                                {{ $item['title'] }}
                            </h3>
                            <p class="mt-2.5 text-[13.5px] leading-[1.65] text-brand-navy-muted">
                                {{ $item['desc'] }}
                            </p>
                        </div>

                        <div class="mt-7 pt-4 border-t border-[#e8eff2] flex justify-end">
                            <a href="{{ route('contact.show') }}" class="inline-flex items-center gap-1.5 text-[12.5px] font-semibold text-brand-dark-green transition-colors group-hover:text-brand-navy">
                                <span>{{ $item['cta'] }}</span>
                                <span aria-hidden="true" class="transition-transform duration-150 group-hover:translate-x-0.5">&rarr;</span>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
