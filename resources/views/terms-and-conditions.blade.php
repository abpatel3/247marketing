@extends('layouts.app')

@section('title', 'Terms & Conditions - 247Marketing')

@section('content')
    <section class="py-12 sm:py-16 bg-white">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Header --}}
            <div class="pb-7 mb-9 border-b border-brand-border" data-aos="fade-up">
                <h1 class="text-[36px] sm:text-[42px] font-bold tracking-[-0.02em] text-brand-navy leading-[1.15]">
                    247Marketing Terms &amp; Conditions
                </h1>
                <div class="mt-4 flex flex-wrap items-center gap-2.5 text-[12.5px] font-medium text-brand-navy-muted">
                    <span class="inline-flex items-center rounded-full bg-white border border-brand-border px-3.5 py-1">
                        Last Updated: December 1, 2026
                    </span>
                    <span class="inline-flex items-center rounded-full bg-white border border-brand-border px-3.5 py-1">
                        95% Target Annual Availability
                    </span>
                    <span class="inline-flex items-center rounded-full bg-white border border-brand-border px-3.5 py-1">
                        Jurisdiction: Ahmedabad, Gujarat, India
                    </span>
                </div>
            </div>

            {{-- Main 2-Column Layout --}}
            <div class="flex flex-col lg:flex-row gap-7 items-start">
                {{-- Left Sticky TOC Sidebar --}}
                <aside class="w-full lg:w-65 shrink-0 lg:sticky lg:top-24" data-aos="fade-right">
                    <div class="bg-white rounded-[14px] border border-brand-border p-5 shadow-[0_2px_12px_rgba(0,59,82,0.03)] lg:max-h-[calc(100vh-115px)] lg:flex lg:flex-col">
                        <p class="text-[11px] font-bold uppercase tracking-[0.06em] text-brand-navy mb-3.5 shrink-0">
                            CONTENTS (43 SECTIONS)
                        </p>
                        <nav aria-label="Terms and Conditions Table of Contents" class="lg:overflow-y-auto lg:pr-1.5" style="scrollbar-width: thin; scrollbar-color: #cbd5e1 transparent;">
                            <ul class="space-y-1.5 text-[12.5px] text-brand-navy-muted">
                                <li><a href="#section-01" class="block py-0.5 hover:text-brand-dark-green transition-colors">1. Introduction &amp; Acceptance</a></li>
                                <li><a href="#section-02" class="block py-0.5 hover:text-brand-dark-green transition-colors">2. Definitions</a></li>
                                <li><a href="#section-03" class="block py-0.5 hover:text-brand-dark-green transition-colors">3. Eligibility &amp; Registration</a></li>
                                <li><a href="#section-04" class="block py-0.5 hover:text-brand-dark-green transition-colors">4. Scope of Services</a></li>
                                <li><a href="#section-05" class="block py-0.5 hover:text-brand-dark-green transition-colors">5. Subscription Term &amp; Renewal</a></li>
                                <li><a href="#section-06" class="block py-0.5 hover:text-brand-dark-green transition-colors">6. Software License &amp; Access</a></li>
                                <li><a href="#section-07" class="block py-0.5 hover:text-brand-dark-green transition-colors">7. Acceptable Use &amp; Restrictions</a></li>
                                <li><a href="#section-08" class="block py-0.5 hover:text-brand-dark-green transition-colors">8. Client Responsibilities</a></li>
                                <li><a href="#section-09" class="block py-0.5 hover:text-brand-dark-green transition-colors">9. Client Data Ownership</a></li>
                                <li><a href="#section-10" class="block py-0.5 hover:text-brand-dark-green transition-colors">10. Confidentiality &amp; Non-Disclosure</a></li>
                                <li><a href="#section-11" class="block py-0.5 hover:text-brand-dark-green transition-colors">11. Data Protection &amp; Privacy</a></li>
                                <li><a href="#section-12" class="block py-0.5 hover:text-brand-dark-green transition-colors">12. WhatsApp &amp; Meta Services</a></li>
                                <li><a href="#section-13" class="block py-0.5 hover:text-brand-dark-green transition-colors">13. Third-Party &amp; Data Residency</a></li>
                                <li><a href="#section-14" class="block py-0.5 hover:text-brand-dark-green transition-colors">14. Fees, Payments &amp; Taxes</a></li>
                                <li><a href="#section-15" class="block py-0.5 hover:text-brand-dark-green transition-colors">15. Pricing Changes</a></li>
                                <li><a href="#section-16" class="block py-0.5 hover:text-brand-dark-green transition-colors">16. Cancellation &amp; Refund Policy</a></li>
                                <li><a href="#section-17" class="block py-0.5 hover:text-brand-dark-green transition-colors">17. Service Availability &amp; SLAs</a></li>
                                <li><a href="#section-18" class="block py-0.5 hover:text-brand-dark-green transition-colors">18. Technical Support &amp; Maintenance</a></li>
                                <li><a href="#section-19" class="block py-0.5 hover:text-brand-dark-green transition-colors">19. Data Security</a></li>
                                <li><a href="#section-20" class="block py-0.5 hover:text-brand-dark-green transition-colors">20. Security Incidents &amp; Breach</a></li>
                                <li><a href="#section-21" class="block py-0.5 hover:text-brand-dark-green transition-colors">21. Retention, Export &amp; Deletion</a></li>
                                <li><a href="#section-22" class="block py-0.5 hover:text-brand-dark-green transition-colors">22. Mutual Confidentiality</a></li>
                                <li><a href="#section-23" class="block py-0.5 hover:text-brand-dark-green transition-colors">23. Intellectual Property Rights</a></li>
                                <li><a href="#section-24" class="block py-0.5 hover:text-brand-dark-green transition-colors">24. Client Name &amp; Logo Usage</a></li>
                                <li><a href="#section-25" class="block py-0.5 hover:text-brand-dark-green transition-colors">25. Feedback &amp; Improvements</a></li>
                                <li><a href="#section-26" class="block py-0.5 hover:text-brand-dark-green transition-colors">26. Beta &amp; Experimental Features</a></li>
                                <li><a href="#section-27" class="block py-0.5 hover:text-brand-dark-green transition-colors">27. Disclaimer of Warranties</a></li>
                                <li><a href="#section-28" class="block py-0.5 hover:text-brand-dark-green transition-colors">28. Suspension of Services</a></li>
                                <li><a href="#section-29" class="block py-0.5 hover:text-brand-dark-green transition-colors">29. Termination</a></li>
                                <li><a href="#section-30" class="block py-0.5 hover:text-brand-dark-green transition-colors">30. Indemnification</a></li>
                                <li><a href="#section-31" class="block py-0.5 hover:text-brand-dark-green transition-colors">31. Limitation of Liability</a></li>
                                <li><a href="#section-32" class="block py-0.5 hover:text-brand-dark-green transition-colors">32. Force Majeure</a></li>
                                <li><a href="#section-33" class="block py-0.5 hover:text-brand-dark-green transition-colors">33. NDAs &amp; DPAs</a></li>
                                <li><a href="#section-34" class="block py-0.5 hover:text-brand-dark-green transition-colors">34. Assignment &amp; Subcontracting</a></li>
                                <li><a href="#section-35" class="block py-0.5 hover:text-brand-dark-green transition-colors">35. Relationship Between Parties</a></li>
                                <li><a href="#section-36" class="block py-0.5 hover:text-brand-dark-green transition-colors">36. Governing Law &amp; Arbitration</a></li>
                                <li><a href="#section-37" class="block py-0.5 hover:text-brand-dark-green transition-colors">37. Notices &amp; Communications</a></li>
                                <li><a href="#section-38" class="block py-0.5 hover:text-brand-dark-green transition-colors">38. Entire Agreement &amp; Precedence</a></li>
                                <li><a href="#section-39" class="block py-0.5 hover:text-brand-dark-green transition-colors">39. Changes to These Terms</a></li>
                                <li><a href="#section-40" class="block py-0.5 hover:text-brand-dark-green transition-colors">40. Severability &amp; Waiver</a></li>
                                <li><a href="#section-41" class="block py-0.5 hover:text-brand-dark-green transition-colors">41. Survival of Obligations</a></li>
                                <li><a href="#section-42" class="block py-0.5 hover:text-brand-dark-green transition-colors">42. Contact &amp; Grievance Redressal</a></li>
                                <li><a href="#section-43" class="block py-0.5 hover:text-brand-dark-green transition-colors">43. Data Confidentiality Commitment</a></li>
                            </ul>
                        </nav>

                        <div class="mt-5 pt-4 border-t border-brand-border shrink-0 text-[12px] leading-[1.6] text-brand-navy-muted">
                            <p class="font-bold text-brand-navy">Legal Notices:</p>
                            <a href="mailto:support@247marketing.in" class="text-brand-dark-green font-medium hover:underline">
                                support@247marketing.in
                            </a>
                        </div>
                    </div>
                </aside>

                {{-- Right Document Content Card --}}
                <div class="flex-1 min-w-0 bg-white rounded-[18px] border border-brand-border p-6 sm:p-8 lg:p-10 shadow-[0_4px_20px_rgba(0,59,82,0.04)]" data-aos="fade-up">
                    <div class="divide-y divide-[#e8eff2]">

                        {{-- 01 --}}
                        <article id="section-01" class="scroll-mt-24 pb-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">01</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">INTRODUCTION AND ACCEPTANCE</h2>
                            </div>
                            <p class="text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                These Terms and Conditions constitute a legally binding agreement between <strong class="text-brand-navy">Webtual Technologies Pvt. Ltd.</strong> (Registered Office: H-302, SG Business Hub, SG Highway, Near Gota Bridge, Ognaj, Ahmedabad - 380060, Gujarat, India) and the Client accessing or subscribing to the 247Marketing SaaS platform. These Terms constitute an electronic record under the Information Technology Act, 2000, and shall be read together with our Privacy Policy.
                            </p>
                        </article>

                        {{-- 02 --}}
                        <article id="section-02" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">02</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">DEFINITIONS</h2>
                            </div>
                            <p class="text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                Key defined terms include <strong class="text-brand-navy">Company</strong> (Webtual Technologies Pvt. Ltd.), <strong class="text-brand-navy">Platform</strong> (247Marketing website, web/mobile apps, APIs, dashboards, integrations), <strong class="text-brand-navy">Client</strong>, <strong class="text-brand-navy">Authorized User</strong>, <strong class="text-brand-navy">Client Data</strong>, <strong class="text-brand-navy">Personal Data</strong>, <strong class="text-brand-navy">Confidential Information</strong>, <strong class="text-brand-navy">Subscription Fees</strong>, <strong class="text-brand-navy">Usage Fees</strong>, <strong class="text-brand-navy">Wallet</strong>, <strong class="text-brand-navy">Third-Party Services</strong>, <strong class="text-brand-navy">Applicable Law</strong>, and <strong class="text-brand-navy">Business Day</strong> (days other than Saturday, Sunday, or public holidays in Ahmedabad, Gujarat).
                            </p>
                        </article>

                        {{-- 03 --}}
                        <article id="section-03" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">03</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">ELIGIBILITY AND ACCOUNT REGISTRATION</h2>
                            </div>
                            <p class="text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                Clients must be legally capable of entering into binding agreements and provide accurate registration and onboarding details. The Company may request verification documents for business, identity, WABA registration, fraud prevention, or payment verification.
                            </p>
                        </article>

                        {{-- 04 --}}
                        <article id="section-04" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">04</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">SCOPE OF SERVICES</h2>
                            </div>
                            <p class="text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                Depending on the selected subscription plan, 247Marketing provides WhatsApp Business messaging, bulk marketing campaigns, contact management, shared team inbox, CRM, message template management, automated replies and chatbots, workflow automation, campaign scheduling, segmentation, analytics, API access, integrations, and AI-powered functionalities.
                            </p>
                        </article>

                        {{-- 05 --}}
                        <article id="section-05" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">05</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">SUBSCRIPTION TERM AND RENEWAL</h2>
                            </div>
                            <p class="text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                Subscriptions commence on the date specified in the order or activation notice and remain valid for the purchased term. 247Marketing does not offer a free trial unless expressly agreed in writing. Automatic renewal, where enabled, is subject to payment mandates and may be disabled before the renewal date.
                            </p>
                        </article>

                        {{-- 06 --}}
                        <article id="section-06" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">06</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">SOFTWARE LICENSE AND ACCESS RIGHTS</h2>
                            </div>
                            <p class="text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                The Company grants the Client a limited, non-exclusive, non-transferable, non-sublicensable right to access and use the hosted SaaS Platform during the subscription period. The Client acquires no ownership of Platform source code, architecture, or Company IP.
                            </p>
                        </article>

                        {{-- 07 --}}
                        <article id="section-07" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">07</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">ACCEPTABLE USE AND RESTRICTIONS</h2>
                            </div>
                            <p class="text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                Clients shall use the Platform solely for lawful business purposes and shall not resell/sublicense without written authorization, reverse engineer, circumvent security, upload malware, conduct unauthorized security testing, send fraudulent/phishing/unsolicited messages, use scraped or unlawfully obtained contact lists, or violate Meta/WhatsApp policies.
                            </p>
                        </article>

                        {{-- 08 --}}
                        <article id="section-08" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">08</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">CLIENT RESPONSIBILITIES</h2>
                            </div>
                            <p class="text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                Clients are responsible for accurate account information, securing credentials, managing authorized users, protecting registered SIMs/OTPs, obtaining customer opt-in consents, honoring opt-out requests, complying with privacy and Meta policies, and maintaining sufficient Wallet balances.
                            </p>
                        </article>

                        {{-- 09 --}}
                        <article id="section-09" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">09</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">CLIENT DATA OWNERSHIP</h2>
                            </div>
                            <p class="text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                All rights in Client Data—including customer databases, contact lists, phone numbers, WhatsApp conversations, CRM records, campaign records, reports, and automation workflows—remain exclusively with the Client. The Company receives only a limited license to process Client Data to deliver and support contracted services.
                            </p>
                        </article>

                        {{-- 10 --}}
                        <article id="section-10" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">10</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">CLIENT DATA CONFIDENTIALITY AND NON-DISCLOSURE</h2>
                            </div>
                            <p class="text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                The Company shall not sell, rent, trade, or share Client Data with competitors, advertisers, data brokers, or other Clients, nor use Client contacts for independent marketing. Logical data separation and restricted employee access apply, and Client Data is never used to train AI/ML models without explicit written authorization. Confidentiality survives termination.
                            </p>
                        </article>

                        {{-- 11 --}}
                        <article id="section-11" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">11</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">DATA PROTECTION AND PRIVACY</h2>
                            </div>
                            <p class="text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                Personal Data is processed under the IT Act, 2000 and DPDP Act, 2023. The Client generally acts as Data Fiduciary/Controller for Client Data and the Company acts as Data Processor, engaging authorized sub-processors under strict confidentiality obligations.
                            </p>
                        </article>

                        {{-- 12 --}}
                        <article id="section-12" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">12</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">WHATSAPP BUSINESS PLATFORM AND META SERVICES</h2>
                            </div>
                            <p class="text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                WhatsApp messaging relies on Meta's WhatsApp Cloud API. Business verification, template approvals, messaging limits, and account status are determined by Meta. The Company does not guarantee message delivery, read rates, or specific marketing outcomes.
                            </p>
                        </article>

                        {{-- 13 --}}
                        <article id="section-13" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">13</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">THIRD-PARTY SERVICES AND DATA RESIDENCY</h2>
                            </div>
                            <p class="text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                Data processed through Meta/WhatsApp and third-party cloud or AI providers may be stored or processed outside India. India-only data residency is not guaranteed unless expressly agreed in writing and technically supported.
                            </p>
                        </article>

                        {{-- 14 --}}
                        <article id="section-14" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">14</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">FEES, PAYMENTS AND TAXES</h2>
                            </div>
                            <p class="text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                Subscription Fees are payable in advance and non-refundable unless agreed in writing or required by law. Usage Fees apply to WhatsApp/Meta messages, APIs, and AI features via a non-refundable prepaid Wallet (or approved postpaid terms payable by the 5th of the following month). All Fees exclude GST and taxes; overdue amounts may attract up to 2% per month (24% p.a.) late charges.
                            </p>
                        </article>

                        {{-- 15 --}}
                        <article id="section-15" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">15</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">PRICING CHANGES</h2>
                            </div>
                            <p class="text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                The Company may revise Subscription and Usage Fees due to Meta/WhatsApp pricing changes, infrastructure costs, or regulatory updates. Revised Subscription Fees apply from the next renewal period, while third-party usage revisions apply from their effective date.
                            </p>
                        </article>

                        {{-- 16 --}}
                        <article id="section-16" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">16</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">CANCELLATION AND REFUND POLICY</h2>
                            </div>
                            <p class="text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                Cancellations take effect at the end of the current paid period. Subscription Fees, Wallet recharges, and incurred third-party charges are non-refundable, subject to mandatory statutory rights and applicable SLA service credits.
                            </p>
                        </article>

                        {{-- 17 --}}
                        <article id="section-17" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">17</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">SERVICE AVAILABILITY AND SERVICE LEVELS</h2>
                            </div>
                            <p class="text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                Unless otherwise agreed in an Enterprise SLA, the Company aims for a minimum annual Platform availability of <strong class="text-brand-navy">95%</strong>, excluding scheduled/emergency maintenance, Meta/WhatsApp outages, third-party or telecom failures, client-side issues, and force majeure. Eligible SLA shortfalls may receive service credits toward future invoices.
                            </p>
                        </article>

                        {{-- 18 --}}
                        <article id="section-18" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">18</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">TECHNICAL SUPPORT AND MAINTENANCE</h2>
                            </div>
                            <p class="text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                Standard technical support is provided during communicated business hours for troubleshooting, onboarding, integrations, and messaging errors. Dedicated account management and guaranteed response times are available under separate commercial agreements.
                            </p>
                        </article>

                        {{-- 19 --}}
                        <article id="section-19" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">19</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">DATA SECURITY</h2>
                            </div>
                            <p class="text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                The Company maintains technical and organizational safeguards including secure protocols, role-based access controls, logical data separation, security logging, backups, vulnerability management, and encryption where appropriate.
                            </p>
                        </article>

                        {{-- 20 --}}
                        <article id="section-20" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">20</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">SECURITY INCIDENTS AND DATA BREACH NOTIFICATION</h2>
                            </div>
                            <p class="text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                Upon becoming aware of a personal data breach affecting Client Data, the Company will investigate, contain, preserve evidence, and notify affected Clients and authorities without undue delay as required by law and contract.
                            </p>
                        </article>

                        {{-- 21 --}}
                        <article id="section-21" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">21</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">DATA RETENTION, EXPORT AND DELETION</h2>
                            </div>
                            <p class="text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                Upon termination or expiration, the Client may submit a written data export request within <strong class="text-brand-navy">30 calendar days</strong>. Following the export window, Client Data may be deleted per retention procedures, subject to temporary backup retention and statutory tax/legal obligations.
                            </p>
                        </article>

                        {{-- 22 --}}
                        <article id="section-22" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">22</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">MUTUAL CONFIDENTIALITY</h2>
                            </div>
                            <p class="text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                Both parties shall protect each other's Confidential Information using reasonable safeguards, restrict access on a need-to-know basis, and refrain from unauthorized disclosure even after termination.
                            </p>
                        </article>

                        {{-- 23 --}}
                        <article id="section-23" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">23</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">INTELLECTUAL PROPERTY RIGHTS</h2>
                            </div>
                            <p class="text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                All IP in the 247Marketing Platform remains the exclusive property of Webtual Technologies Pvt. Ltd. or its licensors. The Client retains all existing rights in Client Data, trademarks, logos, and proprietary materials.
                            </p>
                        </article>

                        {{-- 24 --}}
                        <article id="section-24" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">24</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">CLIENT NAME, LOGO AND MARKETING AUTHORIZATION</h2>
                            </div>
                            <p class="text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                The Company shall not use the Client's name, logo, testimonials, or case studies in external promotional materials without the Client's prior written authorization, which may be withdrawn upon written notice.
                            </p>
                        </article>

                        {{-- 25 --}}
                        <article id="section-25" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">25</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">FEEDBACK AND PRODUCT IMPROVEMENTS</h2>
                            </div>
                            <p class="text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                The Company may use non-confidential feedback and feature suggestions to improve the Platform without additional compensation, without disclosing Client Confidential Information.
                            </p>
                        </article>

                        {{-- 26 --}}
                        <article id="section-26" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">26</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">BETA FEATURES AND EXPERIMENTAL SERVICES</h2>
                            </div>
                            <p class="text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                Beta or experimental features are provided on an "as available" basis and are not subject to standard availability commitments, though confidentiality and data protection obligations still apply.
                            </p>
                        </article>

                        {{-- 27 --}}
                        <article id="section-27" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">27</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">DISCLAIMER OF WARRANTIES</h2>
                            </div>
                            <p class="text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                Except as expressly stated, the Platform is provided "as is" and "as available." The Company does not warrant uninterrupted error-free operation, Meta approvals, message delivery, or specific campaign results.
                            </p>
                        </article>

                        {{-- 28 --}}
                        <article id="section-28" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">28</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">SUSPENSION OF SERVICES</h2>
                            </div>
                            <p class="text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                The Company may suspend or restrict access for unpaid Fees, material breach, Meta/WhatsApp policy violations, unlawful/fraudulent activity, spam, or security risks, with immediate suspension permitted to prevent material harm.
                            </p>
                        </article>

                        {{-- 29 --}}
                        <article id="section-29" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">29</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">TERMINATION</h2>
                            </div>
                            <p class="text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                Clients may terminate before the renewal date (effective at the end of the paid period). The Company may terminate for uncured material breach (10 days' notice), non-payment, unlawful activity, or legal/security risk. Upon termination, outstanding valid Fees remain payable and the 30-day data export window applies.
                            </p>
                        </article>

                        {{-- 30 --}}
                        <article id="section-30" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">30</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">INDEMNIFICATION</h2>
                            </div>
                            <p class="text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                The Client indemnifies the Company against third-party claims arising from Client breach, unlawful messaging, missing customer consents, or IP infringement in Client content. The Company defends the Client against qualifying third-party Indian IP infringement claims regarding the unmodified Platform.
                            </p>
                        </article>

                        {{-- 31 --}}
                        <article id="section-31" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">31</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">LIMITATION OF LIABILITY</h2>
                            </div>
                            <p class="text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                Neither party is liable for indirect, incidental, special, punitive, or consequential damages. Unless otherwise agreed in writing, the Company's aggregate liability is capped at total Fees paid by the Client in the preceding <strong class="text-brand-navy">12 months</strong>, excluding fraud, wilful misconduct, deliberate unauthorized data exploitation, or non-excludable statutory liability.
                            </p>
                        </article>

                        {{-- 32 --}}
                        <article id="section-32" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">32</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">FORCE MAJEURE</h2>
                            </div>
                            <p class="text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                Neither party is liable for delays caused by events beyond reasonable control (natural disasters, war, government restrictions, telecom/internet failures, third-party outages). If continuing beyond 15 consecutive days, parties may discuss adjustments or termination.
                            </p>
                        </article>

                        {{-- 33 --}}
                        <article id="section-33" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">33</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">NON-DISCLOSURE AGREEMENTS AND DATA PROCESSING AGREEMENTS</h2>
                            </div>
                            <p class="text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                Enterprise Clients may execute mutual NDAs, DPAs, Information Security Agreements, SLAs, or Enterprise Service Agreements, which prevail within their scope where they provide greater Client Data protection.
                            </p>
                        </article>

                        {{-- 34 --}}
                        <article id="section-34" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">34</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">ASSIGNMENT AND SUBCONTRACTING</h2>
                            </div>
                            <p class="text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                The Company may engage bound sub-processors/contractors and may assign rights in connection with a merger or restructuring where successors maintain equivalent data protections. Clients may not assign without written consent.
                            </p>
                        </article>

                        {{-- 35 --}}
                        <article id="section-35" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">35</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">RELATIONSHIP BETWEEN PARTIES</h2>
                            </div>
                            <p class="text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                The Company and Client are independent contracting parties; nothing creates a partnership, joint venture, agency, franchise, or employment relationship.
                            </p>
                        </article>

                        {{-- 36 --}}
                        <article id="section-36" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">36</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">GOVERNING LAW AND DISPUTE RESOLUTION</h2>
                            </div>
                            <p class="text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                Governed by the laws of India. Unresolved disputes (after 30 days of good-faith discussion) may be referred to sole-arbitrator arbitration under the Arbitration and Conciliation Act, 1996, with seat and venue in <strong class="text-brand-navy">Ahmedabad, Gujarat, India</strong> (English language), and courts in Ahmedabad having jurisdiction.
                            </p>
                        </article>

                        {{-- 37 --}}
                        <article id="section-37" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">37</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">NOTICES AND COMMUNICATIONS</h2>
                            </div>
                            <p class="text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                Official notices to the Company must be sent to designated contact channels; notices to Clients may be delivered via registered email, account notifications, or platform announcements.
                            </p>
                        </article>

                        {{-- 38 --}}
                        <article id="section-38" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">38</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">ENTIRE AGREEMENT AND ORDER OF PRECEDENCE</h2>
                            </div>
                            <p class="text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                Order of precedence: (1) Executed NDAs/DPAs/Enterprise Agreements, (2) Executed Service Orders/SOWs/SLAs, (3) These Terms and Conditions, (4) Privacy Policy and published policies—with greater Client Data protections prevailing.
                            </p>
                        </article>

                        {{-- 39 --}}
                        <article id="section-39" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">39</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">CHANGES TO THESE TERMS AND CONDITIONS</h2>
                            </div>
                            <p class="text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                Updated Terms are published on the official 247Marketing website with an updated effective date and material changes are communicated where practicable. Revisions never retrospectively authorize commercial exploitation of previously collected Client Data.
                            </p>
                        </article>

                        {{-- 40 --}}
                        <article id="section-40" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">40</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">SEVERABILITY AND WAIVER</h2>
                            </div>
                            <p class="text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                If any provision is held invalid or unenforceable, remaining provisions continue in effect. Failure or delay in enforcing a provision does not constitute a permanent waiver.
                            </p>
                        </article>

                        {{-- 41 --}}
                        <article id="section-41" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">41</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">SURVIVAL OF OBLIGATIONS</h2>
                            </div>
                            <p class="text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                Client Data ownership, confidentiality, data protection, retention/deletion, IP rights, accrued payments, indemnification, limitation of liability, and governing law/dispute resolution survive termination.
                            </p>
                        </article>

                        {{-- 42 --}}
                        <article id="section-42" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">42</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">CONTACT INFORMATION AND GRIEVANCE REDRESSAL</h2>
                            </div>
                            <p class="text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                <strong class="text-brand-navy">Webtual Technologies Pvt. Ltd.</strong> (Product: 247Marketing) — H-302, SG Business Hub, SG Highway, Near Gota Bridge, Ognaj, Ahmedabad - 380060, Gujarat, India. Email: <a href="mailto:support@247marketing.in" class="font-bold text-brand-navy hover:text-brand-dark-green hover:underline">support@247marketing.in</a>.
                            </p>
                        </article>

                        {{-- 43 --}}
                        <article id="section-43" class="scroll-mt-24 pt-7">
                            <div class="flex items-center gap-3 mb-4">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">43</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">OUR COMMITMENT TO CLIENT DATA CONFIDENTIALITY</h2>
                            </div>
                            <div class="rounded-xl bg-brand-mint border border-brand-mint-badge p-6 space-y-2.5 text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                <ul class="list-disc pl-5 space-y-2">
                                    <li>Your customer data remains yours — we never sell your customer databases or share them with competitors.</li>
                                    <li>We never use your customer contacts for our own independent marketing or commercially exploit Client Data.</li>
                                    <li>We maintain strict confidentiality safeguards, respect data export/deletion rights, and support mutual NDAs and DPAs.</li>
                                </ul>
                                <p class="pt-1 font-bold text-brand-dark-green">
                                    Your Data. Your Ownership. Your Privacy. Our Commitment.
                                </p>
                            </div>
                        </article>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
