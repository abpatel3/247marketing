@extends('layouts.app')

@section('title', 'Cancellation & Refund Policy - 247Marketing')

@section('content')
    <section class="py-12 sm:py-16 bg-white">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Header --}}
            <div class="pb-7 mb-7 border-b border-brand-border" data-aos="fade-up">
                <h1 class="text-[36px] sm:text-[42px] font-bold tracking-[-0.02em] text-brand-navy leading-[1.15]">
                    Cancellation &amp; Refund Policy
                </h1>
                <div class="mt-4 flex flex-wrap items-center gap-2.5 text-[12.5px] font-medium text-brand-navy-muted">
                    <span class="inline-flex items-center rounded-full bg-white border border-brand-border px-3.5 py-1">
                        Last Updated: December 1, 2026
                    </span>
                    <span class="inline-flex items-center rounded-full bg-white border border-brand-border px-3.5 py-1">
                        Transparency. Trust. Data Confidentiality.
                    </span>
                    <span class="inline-flex items-center rounded-full bg-white border border-brand-border px-3.5 py-1">
                        Governing Law: India
                    </span>
                </div>
            </div>

            {{-- 4 Summary Cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-9" data-aos="fade-up" data-aos-delay="50">
                <div class="bg-white rounded-[14px] border border-brand-border p-5 shadow-[0_2px_10px_rgba(0,59,82,0.03)]">
                    <h2 class="text-[14px] font-bold text-brand-navy mb-1.5">Subscription Fees</h2>
                    <p class="text-[12.5px] leading-[1.6] text-brand-navy-muted">
                        Payable in advance and non-refundable once activated, across monthly, quarterly, annual, and enterprise plans.
                    </p>
                </div>
                <div class="bg-white rounded-[14px] border border-brand-border p-5 shadow-[0_2px_10px_rgba(0,59,82,0.03)]">
                    <h2 class="text-[14px] font-bold text-brand-navy mb-1.5">Prepaid Wallet</h2>
                    <p class="text-[12.5px] leading-[1.6] text-brand-navy-muted">
                        Wallet recharges are non-refundable, non-transferable, and redeemable only for eligible platform services.
                    </p>
                </div>
                <div class="bg-white rounded-[14px] border border-brand-border p-5 shadow-[0_2px_10px_rgba(0,59,82,0.03)]">
                    <h2 class="text-[14px] font-bold text-brand-navy mb-1.5">Billing Error Protection</h2>
                    <p class="text-[12.5px] leading-[1.6] text-brand-navy-muted">
                        Verified duplicate, unauthorized, or incorrect charges are investigated and refunded to the original method.
                    </p>
                </div>
                <div class="bg-white rounded-[14px] border border-brand-border p-5 shadow-[0_2px_10px_rgba(0,59,82,0.03)]">
                    <h2 class="text-[14px] font-bold text-brand-navy mb-1.5">30-Day Data Export</h2>
                    <p class="text-[12.5px] leading-[1.6] text-brand-navy-muted">
                        Clients may request a written export of available Client Data within 30 calendar days after termination.
                    </p>
                </div>
            </div>

            {{-- Main 2-Column Layout --}}
            <div class="flex flex-col lg:flex-row gap-7 items-start">
                {{-- Left Sticky TOC Sidebar --}}
                <aside class="w-full lg:w-65 shrink-0 lg:sticky lg:top-24" data-aos="fade-right">
                    <div class="bg-white rounded-[14px] border border-brand-border p-5 shadow-[0_2px_12px_rgba(0,59,82,0.03)] lg:max-h-[calc(100vh-115px)] lg:flex lg:flex-col">
                        <p class="text-[11px] font-bold uppercase tracking-[0.06em] text-brand-navy mb-3.5 shrink-0">
                            CONTENTS (21 SECTIONS)
                        </p>
                        <nav aria-label="Cancellation and Refund Policy Table of Contents" class="lg:overflow-y-auto lg:pr-1.5" style="scrollbar-width: thin; scrollbar-color: #cbd5e1 transparent;">
                            <ul class="space-y-1.5 text-[12.5px] text-brand-navy-muted">
                                <li><a href="#section-01" class="block py-0.5 hover:text-brand-dark-green transition-colors">1. Introduction</a></li>
                                <li><a href="#section-02" class="block py-0.5 hover:text-brand-dark-green transition-colors">2. Free Trial &amp; Demo</a></li>
                                <li><a href="#section-03" class="block py-0.5 hover:text-brand-dark-green transition-colors">3. Subscription Fees</a></li>
                                <li><a href="#section-04" class="block py-0.5 hover:text-brand-dark-green transition-colors">4. Wallet Recharge Policy</a></li>
                                <li><a href="#section-05" class="block py-0.5 hover:text-brand-dark-green transition-colors">5. WhatsApp &amp; Meta Charges</a></li>
                                <li><a href="#section-06" class="block py-0.5 hover:text-brand-dark-green transition-colors">6. Third-Party Charges</a></li>
                                <li><a href="#section-07" class="block py-0.5 hover:text-brand-dark-green transition-colors">7. Professional Services</a></li>
                                <li><a href="#section-08" class="block py-0.5 hover:text-brand-dark-green transition-colors">8. Technical Issues &amp; SLA</a></li>
                                <li><a href="#section-09" class="block py-0.5 hover:text-brand-dark-green transition-colors">9. Marketing Performance</a></li>
                                <li><a href="#section-10" class="block py-0.5 hover:text-brand-dark-green transition-colors">10. Unauthorized / Duplicate</a></li>
                                <li><a href="#section-11" class="block py-0.5 hover:text-brand-dark-green transition-colors">11. Subscription Cancellation</a></li>
                                <li><a href="#section-12" class="block py-0.5 hover:text-brand-dark-green transition-colors">12. Auto-Renewal Cancellation</a></li>
                                <li><a href="#section-13" class="block py-0.5 hover:text-brand-dark-green transition-colors">13. Suspension or Termination</a></li>
                                <li><a href="#section-14" class="block py-0.5 hover:text-brand-dark-green transition-colors">14. Exceptional Refunds</a></li>
                                <li><a href="#section-15" class="block py-0.5 hover:text-brand-dark-green transition-colors">15. Refund Request Procedure</a></li>
                                <li><a href="#section-16" class="block py-0.5 hover:text-brand-dark-green transition-colors">16. Refund Processing</a></li>
                                <li><a href="#section-17" class="block py-0.5 hover:text-brand-dark-green transition-colors">17. Disputes &amp; Chargebacks</a></li>
                                <li><a href="#section-18" class="block py-0.5 hover:text-brand-dark-green transition-colors">18. Data Confidentiality</a></li>
                                <li><a href="#section-19" class="block py-0.5 hover:text-brand-dark-green transition-colors">19. Policy Amendments</a></li>
                                <li><a href="#section-20" class="block py-0.5 hover:text-brand-dark-green transition-colors">20. Statutory Rights</a></li>
                                <li><a href="#section-21" class="block py-0.5 hover:text-brand-dark-green transition-colors">21. Contact Information</a></li>
                            </ul>
                        </nav>

                        <div class="mt-5 pt-4 border-t border-brand-border shrink-0 text-[12px] leading-[1.6] text-brand-navy-muted">
                            <p class="font-bold text-brand-navy">Billing Support:</p>
                            <a href="mailto:support@247marketing.in" class="text-brand-dark-green font-medium hover:underline">
                                support@247marketing.in
                            </a>
                            <p>Ahmedabad 380060, Gujarat</p>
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
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">INTRODUCTION</h2>
                            </div>
                            <div class="space-y-3 text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                <p>
                                    At 247Marketing, a product owned and operated by Webtual Technologies Pvt. Ltd. (the "Company"), this Cancellation and Refund Policy establishes the terms governing subscription payments, wallet recharges, usage-based charges, service cancellations, and refund requests. This Policy shall be read together with our Terms and Conditions and Privacy Policy.
                                </p>
                            </div>
                        </article>

                        {{-- 02 --}}
                        <article id="section-02" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">02</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">FREE TRIAL AND PRODUCT DEMONSTRATION</h2>
                            </div>
                            <div class="space-y-3 text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                <p>
                                    247Marketing does not offer a free trial unless expressly authorized under a separate written promotional or commercial arrangement. Prospective Clients may request product demonstrations, feature explanations, sales consultations, service previews, plan details, and technical consultations before purchasing.
                                </p>
                            </div>
                        </article>

                        {{-- 03 --}}
                        <article id="section-03" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">03</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">SUBSCRIPTION FEES</h2>
                            </div>
                            <div class="space-y-3 text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                <p>
                                    All Subscription Fees are payable in advance according to the selected plan (monthly, quarterly, half-yearly, annual, enterprise, customized plans, additional user licenses, or add-ons) and are non-refundable once activated, except where expressly agreed in writing or required by law. Refunds are not ordinarily provided for partial usage, unused periods, change of mind, lack of usage, or voluntary cancellation before expiry.
                                </p>
                            </div>
                        </article>

                        {{-- 04 --}}
                        <article id="section-04" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">04</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">WALLET RECHARGE POLICY</h2>
                            </div>
                            <div class="space-y-3 text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                <p>
                                    Unless required by law or expressly agreed in writing, all Wallet recharges are non-refundable, non-transferable between unrelated Client accounts, and cannot be withdrawn as cash or exchanged for monetary refunds. Promotional credits and bonus balances have no cash redemption value.
                                </p>
                            </div>
                        </article>

                        {{-- 05 --}}
                        <article id="section-05" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">05</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">WHATSAPP AND META MESSAGING CHARGES</h2>
                            </div>
                            <div class="space-y-3 text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                <p>
                                    Charges incurred for WhatsApp messaging and Meta services are generally non-refundable. 247Marketing shall not ordinarily provide refunds for circumstances arising from Meta account restrictions/suspensions, template rejections, business verification or display name rejections, changes in messaging limits or Meta pricing, low delivery/read rates, or customer blocks/opt-outs. Incorrectly charged unsuccessful transactions will be investigated and corrected where warranted.
                                </p>
                            </div>
                        </article>

                        {{-- 06 --}}
                        <article id="section-06" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">06</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">THIRD-PARTY SERVICE CHARGES</h2>
                            </div>
                            <div class="space-y-3 text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                <p>
                                    Charges already incurred for authorized third-party services (Meta/WhatsApp, AI services, API usage, email/notification services, integrations, cloud infrastructure, payment processing, and external licenses) are generally non-refundable and subject to the respective provider's terms.
                                </p>
                            </div>
                        </article>

                        {{-- 07 --}}
                        <article id="section-07" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">07</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">NON-REFUNDABLE PROFESSIONAL SERVICES</h2>
                            </div>
                            <div class="space-y-3 text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                <p>
                                    Fees for delivered professional services—including account setup and onboarding, WABA configuration, technical integrations, custom development, data migration, chatbot configuration, workflow automation, campaign/template setup, training, digital marketing, SEO, and dedicated support—are non-refundable unless otherwise specified in a written agreement.
                                </p>
                            </div>
                        </article>

                        {{-- 08 --}}
                        <article id="section-08" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">08</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">TECHNICAL ISSUES, SERVICE INTERRUPTIONS AND DATA LOSS</h2>
                            </div>
                            <div class="space-y-3 text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                <p>
                                    Temporary technical issues, delayed delivery, scheduled maintenance, or third-party outages do not automatically entitle Clients to monetary refunds. Where applicable, the Company may provide technical assistance, service restoration, reasonable data recovery assistance, extensions, or SLA service credits applied toward future invoices.
                                </p>
                            </div>
                        </article>

                        {{-- 09 --}}
                        <article id="section-09" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">09</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">MARKETING PERFORMANCE AND BUSINESS RESULTS</h2>
                            </div>
                            <div class="space-y-3 text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                <p>
                                    247Marketing provides technology and communication tools and does not guarantee specific sales, revenue, lead generation, response rates, conversion rates, ROI, or Meta account/template approvals. Dissatisfaction with marketing performance does not by itself constitute grounds for a refund.
                                </p>
                            </div>
                        </article>

                        {{-- 10 --}}
                        <article id="section-10" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">10</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">UNAUTHORIZED, DUPLICATE OR INCORRECT CHARGES</h2>
                            </div>
                            <div class="space-y-3 text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                <p>
                                    Clients who identify unauthorized, fraudulent, duplicate, or incorrect transactions should notify the Company promptly. Where an investigation confirms an error or unauthorized transaction, the Company will provide an appropriate refund or billing correction in accordance with applicable law and payment provider rules.
                                </p>
                            </div>
                        </article>

                        {{-- 11 --}}
                        <article id="section-11" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">11</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">SUBSCRIPTION CANCELLATION</h2>
                            </div>
                            <div class="space-y-3 text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                <p>
                                    Clients may request cancellation at any time through account functionality or by contacting support. Unless otherwise agreed, cancellation takes effect at the end of the current paid period, future renewal charges cease, and no prorated refund is issued for voluntarily unused periods. Cancellation does not automatically constitute a data deletion request.
                                </p>
                            </div>
                        </article>

                        {{-- 12 --}}
                        <article id="section-12" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">12</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">AUTOMATIC RENEWAL CANCELLATION</h2>
                            </div>
                            <div class="space-y-3 text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                <p>
                                    Where automatic renewal is enabled, Clients must disable it or submit cancellation requests before the next scheduled billing date. Successfully authorized renewal payments are generally non-refundable except in cases of verified billing errors or unauthorized charges.
                                </p>
                            </div>
                        </article>

                        {{-- 13 --}}
                        <article id="section-13" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">13</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">ACCOUNT SUSPENSION OR TERMINATION</h2>
                            </div>
                            <div class="space-y-3 text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                <p>
                                    Where a Client's account is suspended or terminated due to Terms violations, illegal/fraudulent activities, unauthorized messaging/spam, Meta policy violations, security violations, or non-payment, the Client is not ordinarily entitled to a refund of Subscription Fees, Wallet recharges, or service fees.
                                </p>
                            </div>
                        </article>

                        {{-- 14 --}}
                        <article id="section-14" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">14</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">EXCEPTIONAL REFUND REQUESTS</h2>
                            </div>
                            <div class="space-y-3 text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                <p>
                                    Refund requests may be considered case-by-case for verified duplicate payments, incorrect billing amounts, confirmed unauthorized transactions, verified payment processing errors, Company-attributable failure to activate a purchased service, or where required by law or written agreement.
                                </p>
                            </div>
                        </article>

                        {{-- 15 --}}
                        <article id="section-15" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">15</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">REFUND REQUEST PROCEDURE</h2>
                            </div>
                            <div class="space-y-3 text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                <p>
                                    To submit a refund or billing correction request, email <a href="mailto:support@247marketing.in" class="font-bold text-brand-navy hover:text-brand-dark-green hover:underline">support@247marketing.in</a> with:
                                </p>
                                <ul class="list-disc pl-5 space-y-1">
                                    <li>Registered Client/Company name, registered email address, and registered mobile number.</li>
                                    <li>Invoice number (if available), payment transaction ID, transaction date, and amount paid.</li>
                                    <li>Reason for requesting a refund along with relevant payment receipts or supporting documents.</li>
                                </ul>
                            </div>
                        </article>

                        {{-- 16 --}}
                        <article id="section-16" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">16</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">REFUND PROCESSING</h2>
                            </div>
                            <div class="space-y-3 text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                <p>
                                    Approved refunds are initiated through the original payment method wherever technically possible. Processing timelines depend on payment gateways, banking institutions, and card providers, and any legally applicable refund deadlines take precedence.
                                </p>
                            </div>
                        </article>

                        {{-- 17 --}}
                        <article id="section-17" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">17</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">PAYMENT DISPUTES AND CHARGEBACKS</h2>
                            </div>
                            <div class="space-y-3 text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                <p>
                                    Clients are encouraged to contact the Company directly to resolve billing discrepancies before initiating a chargeback. Fraudulent or deliberately abusive chargeback attempts may result in account restrictions or legal action, without restricting lawful dispute rights for unauthorized transactions.
                                </p>
                            </div>
                        </article>

                        {{-- 18 --}}
                        <article id="section-18" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">18</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">CLIENT DATA CONFIDENTIALITY FOLLOWING CANCELLATION</h2>
                            </div>
                            <div class="space-y-3 text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                <p>
                                    Cancellation, termination, or rejection of a refund request never affects our confidentiality obligations: 247Marketing never sells Client databases, shares data with competitors, or uses customer contacts for independent marketing. Clients may submit a written request for an export of available Client Data within <strong class="text-brand-navy">30 calendar days</strong> following subscription termination or expiration.
                                </p>
                            </div>
                        </article>

                        {{-- 19 --}}
                        <article id="section-19" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">19</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">POLICY AMENDMENTS</h2>
                            </div>
                            <div class="space-y-3 text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                <p>
                                    The Company may update this Policy to reflect legal, pricing, payment processing, Meta/WhatsApp, or operational changes. Amendments are published with an updated effective date and do not retrospectively remove accrued statutory or contractual refund rights.
                                </p>
                            </div>
                        </article>

                        {{-- 20 --}}
                        <article id="section-20" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">20</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">LEGAL COMPLIANCE AND STATUTORY RIGHTS</h2>
                            </div>
                            <div class="space-y-3 text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                <p>
                                    This Policy is governed by applicable laws of India and does not exclude any mandatory consumer protection or statutory remedies. Where a mutually executed service agreement provides specific refund or SLA credit terms, those provisions prevail within their scope.
                                </p>
                            </div>
                        </article>

                        {{-- 21 --}}
                        <article id="section-21" class="scroll-mt-24 pt-7">
                            <div class="flex items-center gap-3 mb-4">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">21</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">CONTACT INFORMATION</h2>
                            </div>
                            <div class="rounded-xl bg-brand-mint border border-brand-mint-badge p-6 space-y-2 text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                <p><strong class="text-brand-navy">Company:</strong> Webtual Technologies Pvt. Ltd. (Product: 247Marketing)</p>
                                <p><strong class="text-brand-navy">Registered Office:</strong> H-302, SG Business Hub, SG Highway, Near Gota Bridge, Ognaj, Ahmedabad - 380060, Gujarat, India.</p>
                                <p>
                                    <strong class="text-brand-navy">Email:</strong> <a href="mailto:support@247marketing.in" class="text-brand-dark-green font-medium hover:underline">support@247marketing.in</a>
                                    <span class="mx-2 text-[#94a3b8]">|</span>
                                    <strong class="text-brand-navy">Website:</strong> <a href="https://www.247marketing.in/" target="_blank" rel="noopener" class="text-brand-dark-green font-medium hover:underline">https://www.247marketing.in/</a>
                                </p>
                            </div>
                        </article>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
