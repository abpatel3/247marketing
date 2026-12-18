@extends('layouts.app')

@section('title', 'Education Solutions - 247Marketing')

@section('content')
    {{-- Hero Banner --}}
    <section class="help-hero-bg -mt-20 pt-36 pb-14 sm:pt-40 sm:pb-16">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                {{-- Left Hero Copy --}}
                <div class="lg:col-span-6" data-aos="fade-right">
                    <h1 class="text-3xl sm:text-4xl lg:text-[44px] font-bold leading-[1.15] tracking-tight text-brand-navy">
                        Boost <span class="text-brand-dark-green">Student Enrollments</span><br>
                        with 247Marketing<br>
                        WhatsApp Automation
                    </h1>
                    <p class="mt-4 max-w-xl text-sm sm:text-[15px] leading-relaxed text-brand-navy-muted">
                        Simplify student communication with instant responses, automated admission enquiries, course updates and personalized follow-ups. Keep students and parents informed throughout their learning journey.
                    </p>

                    <ul class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach ([
                            'Automated Admission Enquiries',
                            'Course & Fee Updates',
                            'Payment & Class Reminders',
                            'Multi-Agent Inbox',
                        ] as $item)
                            <li class="flex items-center gap-2.5 text-[13px] sm:text-sm font-medium text-brand-navy">
                                <span class="inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#00b65a] text-white">
                                    <svg class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M16.704 5.29a1 1 0 010 1.42l-7.2 7.2a1 1 0 01-1.415 0l-3.6-3.6a1 1 0 111.414-1.42l2.893 2.894 6.493-6.494a1 1 0 011.415 0z" clip-rule="evenodd" />
                                    </svg>
                                </span>
                                <span>{{ $item }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <div class="mt-7 flex flex-wrap items-center gap-3.5">
                        <a href="{{ route('contact.show') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-dark-green px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-[#056d39] transition-colors">
                            Start Free Trial &rarr;
                        </a>
                        <a href="{{ route('contact.show') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-brand-border bg-white px-5 py-3 text-sm font-semibold text-brand-navy hover:border-brand-dark-green hover:text-brand-dark-green transition-colors">
                            <svg class="h-3.5 w-3.5 text-brand-dark-green" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path d="M6.3 2.84A1.5 1.5 0 004 4.11v11.78a1.5 1.5 0 002.3 1.27l9.344-5.891a1.5 1.5 0 000-2.538L6.3 2.84z" />
                            </svg>
                            Book free demo
                        </a>
                    </div>
                </div>

                {{-- Right Hero Image --}}
                <div class="lg:col-span-6" data-aos="fade-left" data-aos-delay="100">
                    <div class="rounded-[20px] border border-brand-border bg-white p-2.5 shadow-[0_18px_45px_rgba(0,59,82,0.08)]">
                        <img
                            src="{{ asset('assets/solutions/education/hero-education.jpg') }}"
                            alt="Student using WhatsApp automation for admissions and course updates"
                            class="w-full h-65 sm:h-80 lg:h-85 rounded-[14px] object-cover object-top"
                        >
                    </div>
                </div>
            </div>

            {{-- 4 KPI Metric Cards --}}
            <div class="mt-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4" data-aos="fade-up" data-aos-delay="150">
                @foreach ([
                    ['value' => '2.4x', 'label' => 'Student Enquiries', 'badge' => 'Verified'],
                    ['value' => '64%', 'label' => 'Faster Response Time', 'badge' => 'Team Speed'],
                    ['value' => '48%', 'label' => 'Admission Follow-ups', 'badge' => 'Automated'],
                    ['value' => '72%', 'label' => 'Customer Engagement', 'badge' => '6 Months'],
                ] as $stat)
                    <div class="flex items-center justify-between gap-3 rounded-2xl border border-brand-border bg-white p-5 shadow-[0_6px_20px_rgba(0,59,82,0.04)]">
                        <div>
                            <p class="text-2xl sm:text-[28px] font-extrabold tracking-tight text-brand-navy">
                                {{ $stat['value'] }}
                            </p>
                            <p class="mt-0.5 text-xs font-medium text-brand-navy-muted">
                                {{ $stat['label'] }}
                            </p>
                        </div>
                        <span class="shrink-0 rounded-full border border-[#ccefd9] bg-[#e9f8ef] px-2.5 py-1 text-[11px] font-semibold text-brand-dark-green">
                            {{ $stat['badge'] }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Section 2: Connect with Students from First Enquiry to Enrollment --}}
    <section class="bg-white py-14 sm:py-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-xl mb-10" data-aos="fade-up">
                <h2 class="text-2xl sm:text-3xl lg:text-[36px] font-bold leading-tight tracking-tight text-brand-navy">
                    Connect with Students from First Enquiry to Enrollment
                </h2>
            </div>

            <div class="space-y-6">
                {{-- Row 1: Image Left, Content Right --}}
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch" data-aos="fade-up">
                    <div class="lg:col-span-6 relative overflow-hidden rounded-[20px] border border-brand-border min-h-67.5 sm:min-h-75">
                        <img
                            src="{{ asset('assets/solutions/education/admissions.jpg') }}"
                            alt="Instant Admission Replies and Course Brochures on WhatsApp"
                            class="h-full w-full object-cover"
                        >
                        <div class="absolute bottom-3.5 left-3.5 right-3.5 rounded-xl bg-white/95 backdrop-blur-sm px-4 py-2.5 text-xs font-semibold text-brand-navy shadow-sm">
                            Instant Admission Replies &amp; Course Brochures on WhatsApp
                        </div>
                    </div>

                    <div class="lg:col-span-6 rounded-[20px] border border-brand-mint-badge bg-brand-mint p-6 sm:p-8 flex flex-col justify-center">
                        <span class="text-[11px] font-bold uppercase tracking-[0.08em] text-brand-dark-green">
                            01. Admissions &amp; Enquiries
                        </span>
                        <h3 class="mt-2 text-xl sm:text-2xl font-bold text-brand-navy">
                            Turn Student Enquiries into Admissions
                        </h3>
                        <p class="mt-2 text-sm leading-relaxed text-brand-navy-muted">
                            Respond to prospective students, share course details and guide them through the admission process.
                        </p>
                        <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div class="rounded-xl border border-brand-border bg-white p-4">
                                <h4 class="text-sm font-bold text-brand-navy">Course Enquiries</h4>
                                <p class="mt-1 text-xs leading-relaxed text-brand-navy-muted">
                                    Share syllabus, eligibility, and fee brochures automatically in chat.
                                </p>
                            </div>
                            <div class="rounded-xl border border-brand-border bg-white p-4">
                                <h4 class="text-sm font-bold text-brand-navy">Admission Assistance</h4>
                                <p class="mt-1 text-xs leading-relaxed text-brand-navy-muted">
                                    Guide applicants step-by-step from counseling to form submission.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Row 2: Content Left, Image Right --}}
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch" data-aos="fade-up">
                    <div class="lg:col-span-6 order-2 lg:order-1 rounded-[20px] border border-brand-mint-badge bg-brand-mint p-6 sm:p-8 flex flex-col justify-center">
                        <span class="text-[11px] font-bold uppercase tracking-[0.08em] text-brand-dark-green">
                            02. Student Support
                        </span>
                        <h3 class="mt-2 text-xl sm:text-2xl font-bold text-brand-navy">
                            Keep Students &amp; Parents Informed
                        </h3>
                        <p class="mt-2 text-sm leading-relaxed text-brand-navy-muted">
                            Share important announcements, class schedules and academic updates directly through WhatsApp.
                        </p>
                        <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div class="rounded-xl border border-brand-border bg-white p-4">
                                <h4 class="text-sm font-bold text-brand-navy">Class Notifications</h4>
                                <p class="mt-1 text-xs leading-relaxed text-brand-navy-muted">
                                    Send instant timetable shifts, batch timings, and exam room alerts.
                                </p>
                            </div>
                            <div class="rounded-xl border border-brand-border bg-white p-4">
                                <h4 class="text-sm font-bold text-brand-navy">Academic Updates</h4>
                                <p class="mt-1 text-xs leading-relaxed text-brand-navy-muted">
                                    Keep parents updated on attendance, results, and milestone dates.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-6 order-1 lg:order-2 relative overflow-hidden rounded-[20px] border border-brand-border min-h-67.5 sm:min-h-75">
                        <img
                            src="{{ asset('assets/solutions/education/student-support.jpg') }}"
                            alt="Live Class Schedules, Notices and Parent Alerts in One Chat"
                            class="h-full w-full object-cover"
                        >
                        <div class="absolute bottom-3.5 left-3.5 right-3.5 rounded-xl bg-white/95 backdrop-blur-sm px-4 py-2.5 text-xs font-semibold text-brand-navy shadow-sm">
                            Live Class Schedules, Notices &amp; Parent Alerts in One Chat
                        </div>
                    </div>
                </div>

                {{-- Row 3: Image Left, Content Right --}}
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch" data-aos="fade-up">
                    <div class="lg:col-span-6 relative overflow-hidden rounded-[20px] border border-brand-border min-h-67.5 sm:min-h-75">
                        <img
                            src="{{ asset('assets/solutions/education/learning-engagement.jpg') }}"
                            alt="Study Guides, Assignments and Batch Reminders Automated"
                            class="h-full w-full object-cover"
                        >
                        <div class="absolute bottom-3.5 left-3.5 right-3.5 rounded-xl bg-white/95 backdrop-blur-sm px-4 py-2.5 text-xs font-semibold text-brand-navy shadow-sm">
                            Study Guides, Assignments &amp; Batch Reminders Automated
                        </div>
                    </div>

                    <div class="lg:col-span-6 rounded-[20px] border border-brand-mint-badge bg-brand-mint p-6 sm:p-8 flex flex-col justify-center">
                        <span class="text-[11px] font-bold uppercase tracking-[0.08em] text-brand-dark-green">
                            03. Learning &amp; Engagement
                        </span>
                        <h3 class="mt-2 text-xl sm:text-2xl font-bold text-brand-navy">
                            Make Learning Communication Easier
                        </h3>
                        <p class="mt-2 text-sm leading-relaxed text-brand-navy-muted">
                            Keep learners connected with course reminders, study resources and important learning updates.
                        </p>
                        <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div class="rounded-xl border border-brand-border bg-white p-4">
                                <h4 class="text-sm font-bold text-brand-navy">Study Material</h4>
                                <p class="mt-1 text-xs leading-relaxed text-brand-navy-muted">
                                    Deliver PDF notes, recorded lectures, and practice links directly.
                                </p>
                            </div>
                            <div class="rounded-xl border border-brand-border bg-white p-4">
                                <h4 class="text-sm font-bold text-brand-navy">Course Reminders</h4>
                                <p class="mt-1 text-xs leading-relaxed text-brand-navy-muted">
                                    Automate live session alerts and assignment deadline nudges.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Row 4: Content Left, Image Right --}}
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch" data-aos="fade-up">
                    <div class="lg:col-span-6 order-2 lg:order-1 rounded-[20px] border border-brand-mint-badge bg-brand-mint p-6 sm:p-8 flex flex-col justify-center">
                        <span class="text-[11px] font-bold uppercase tracking-[0.08em] text-brand-dark-green">
                            04. Retention &amp; Follow-Ups
                        </span>
                        <h3 class="mt-2 text-xl sm:text-2xl font-bold text-brand-navy">
                            Build Lasting Student Relationships
                        </h3>
                        <p class="mt-2 text-sm leading-relaxed text-brand-navy-muted">
                            Re-engage interested students, follow up on incomplete applications and share upcoming course opportunities.
                        </p>
                        <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div class="rounded-xl border border-brand-border bg-white p-4">
                                <h4 class="text-sm font-bold text-brand-navy">Automated Follow-ups</h4>
                                <p class="mt-1 text-xs leading-relaxed text-brand-navy-muted">
                                    Nudge incomplete applications and pending seat confirmations on time.
                                </p>
                            </div>
                            <div class="rounded-xl border border-brand-border bg-white p-4">
                                <h4 class="text-sm font-bold text-brand-navy">Course Promotions</h4>
                                <p class="mt-1 text-xs leading-relaxed text-brand-navy-muted">
                                    Announce new cohorts, scholarships, and certification batches.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-6 order-1 lg:order-2 relative overflow-hidden rounded-[20px] border border-brand-border min-h-67.5 sm:min-h-75">
                        <img
                            src="{{ asset('assets/solutions/education/retention-followups.jpg') }}"
                            alt="Automated Follow-ups and Upcoming Batch Promotions"
                            class="h-full w-full object-cover"
                        >
                        <div class="absolute bottom-3.5 left-3.5 right-3.5 rounded-xl bg-white/95 backdrop-blur-sm px-4 py-2.5 text-xs font-semibold text-brand-navy shadow-sm">
                            Automated Follow-ups &amp; Upcoming Batch Promotions
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Section 3: Powerful WhatsApp Features for Education Providers --}}
    <section class="bg-[#f8fafb] py-14 sm:py-20 border-y border-brand-border">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mb-10" data-aos="fade-up">
                <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-brand-navy">
                    Powerful WhatsApp Features for Education Providers
                </h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach ([
                    [
                        'title' => 'Click-to-WhatsApp Ads',
                        'desc' => 'Turn interested students into direct WhatsApp enquiries.',
                        'icon' => 'SVG.svg',
                    ],
                    [
                        'title' => 'Campaigns',
                        'desc' => 'Promote courses, admissions and upcoming batches.',
                        'icon' => 'uix-sharp_campaign.svg',
                    ],
                    [
                        'title' => 'Drip Marketing',
                        'desc' => 'Nurture prospective students with automated messages.',
                        'icon' => 'hugeicons_ai-auto-rotate.svg',
                    ],
                    [
                        'title' => 'WhatsApp Flows',
                        'desc' => 'Collect student details through interactive forms.',
                        'icon' => 'flow.svg',
                    ],
                    [
                        'title' => 'AI Chatbot',
                        'desc' => 'Answer common admission and course enquiries automatically.',
                        'icon' => 'eos-icons_ai.svg',
                    ],
                    [
                        'title' => 'Shared Team Inbox',
                        'desc' => 'Let admission and support teams manage conversations together.',
                        'icon' => 'akar-icons_people-group.svg',
                    ],
                ] as $index => $feature)
                    <div
                        class="group rounded-2xl border border-brand-border bg-white p-6 transition-all duration-200 hover:-translate-y-0.5 hover:border-brand-green hover:bg-brand-mint/50 hover:shadow-[0_12px_30px_rgba(0,59,82,0.06)]"
                        data-aos="fade-up"
                        data-aos-delay="{{ ($index % 3) * 80 }}"
                    >
                        <div class="mb-4 inline-flex h-10 w-10 items-center justify-center rounded-xl bg-[#e9f8ef] p-2">
                            <img
                                src="{{ asset('assets/solutions/education/icons/' . $feature['icon']) }}"
                                alt="{{ $feature['title'] }}"
                                class="h-5 w-5 object-contain"
                            >
                        </div>
                        <h3 class="text-base font-bold text-brand-navy">
                            {{ $feature['title'] }}
                        </h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-brand-navy-muted">
                            {{ $feature['desc'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Section 4: Ready-to-Use Education Bots --}}
    <section class="bg-white py-14 sm:py-20 overflow-hidden">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mb-10" data-aos="fade-up">
                <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-brand-navy">
                    Ready-to-Use Education Bots
                </h2>
                <p class="mt-2 text-sm sm:text-[15px] leading-relaxed text-brand-navy-muted">
                    Start automating student interactions with pre-built WhatsApp bot concepts designed for education providers.
                </p>
            </div>

            @php
                $educationBots = [
                    [
                        'badge' => 'Admissions',
                        'image' => asset('assets/solutions/education/bot-admission-enquiry.png'),
                        'title' => 'Admission Enquiry Bot',
                        'desc' => 'Answer admission questions and guide students through enrollment.',
                    ],
                    [
                        'badge' => 'Course Guidance',
                        'image' => asset('assets/solutions/education/bot-course-recommendation.png'),
                        'title' => 'Course Recommendation Bot',
                        'desc' => 'Recommend courses based on student interests and learning goals.',
                    ],
                    [
                        'badge' => 'Fee & Payments',
                        'image' => asset('assets/solutions/education/bot-fee-reminder.png'),
                        'title' => 'Fee Reminder Bot',
                        'desc' => 'Send timely fee reminders and payment updates to students.',
                    ],
                ];
            @endphp

            <div class="solution-bots-slider -mx-3" data-aos="fade-up" data-aos-delay="80">
                @foreach (array_merge($educationBots, $educationBots) as $bot)
                    <div class="px-3">
                        <div class="group rounded-[18px] border border-brand-border bg-white p-5 transition-all duration-200 hover:border-brand-green hover:shadow-[0_14px_32px_rgba(0,59,82,0.06)]">
                            <span class="inline-block rounded-full bg-[#e9f8ef] px-2.5 py-0.5 text-[11px] font-semibold text-brand-dark-green">
                                {{ $bot['badge'] }}
                            </span>

                            <div class="mt-3 overflow-hidden rounded-xl border border-brand-border bg-[#f8fafb]">
                                <img
                                    src="{{ $bot['image'] }}"
                                    alt="{{ $bot['title'] }}"
                                    class="w-full h-auto object-cover"
                                >
                            </div>

                            <h3 class="mt-4 text-base font-bold text-brand-navy">
                                {{ $bot['title'] }}
                            </h3>
                            <p class="mt-1 text-xs sm:text-[13px] leading-relaxed text-brand-navy-muted">
                                {{ $bot['desc'] }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
