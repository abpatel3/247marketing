@extends('layouts.app')

@section('title', 'Privacy Policy - 247Marketing')

@section('content')
    <section class="py-12 sm:py-16 bg-white">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Header --}}
            <div class="pb-7 mb-7 border-b border-brand-border" data-aos="fade-up">
                <h1 class="text-[36px] sm:text-[42px] font-bold tracking-[-0.02em] text-brand-navy leading-[1.15]">
                    247Marketing Privacy Policy
                </h1>
                <div class="mt-4 flex flex-wrap items-center gap-2.5 text-[12.5px] font-medium text-brand-navy-muted">
                    <span class="inline-flex items-center rounded-full bg-white border border-brand-border px-3.5 py-1">
                        Last Updated: December 1, 2026
                    </span>
                    <span class="inline-flex items-center rounded-full bg-white border border-brand-border px-3.5 py-1">
                        Your Data. Your Ownership. Your Privacy.
                    </span>
                    <span class="inline-flex items-center rounded-full bg-white border border-brand-border px-3.5 py-1">
                        IT Act 2000 &amp; DPDP Act 2023
                    </span>
                </div>
            </div>

            {{-- 4 Summary Cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-9" data-aos="fade-up" data-aos-delay="50">
                <div class="bg-white rounded-[14px] border border-brand-border p-5 shadow-[0_2px_10px_rgba(0,59,82,0.03)]">
                    <h2 class="text-[14px] font-bold text-brand-navy mb-1.5">100% Client Ownership</h2>
                    <p class="text-[12.5px] leading-[1.6] text-brand-navy-muted">
                        All rights in customer databases, contact lists, and WhatsApp conversations remain exclusively yours.
                    </p>
                </div>
                <div class="bg-white rounded-[14px] border border-brand-border p-5 shadow-[0_2px_10px_rgba(0,59,82,0.03)]">
                    <h2 class="text-[14px] font-bold text-brand-navy mb-1.5">Zero Selling or Sharing</h2>
                    <p class="text-[12.5px] leading-[1.6] text-brand-navy-muted">
                        We never sell, rent, trade, or share Client Customer Data with competitors, advertisers, or data brokers.
                    </p>
                </div>
                <div class="bg-white rounded-[14px] border border-brand-border p-5 shadow-[0_2px_10px_rgba(0,59,82,0.03)]">
                    <h2 class="text-[14px] font-bold text-brand-navy mb-1.5">No Unauthorized AI Training</h2>
                    <p class="text-[12.5px] leading-[1.6] text-brand-navy-muted">
                        We never use your customer conversations or uploaded documents to train AI/ML models without written consent.
                    </p>
                </div>
                <div class="bg-white rounded-[14px] border border-brand-border p-5 shadow-[0_2px_10px_rgba(0,59,82,0.03)]">
                    <h2 class="text-[14px] font-bold text-brand-navy mb-1.5">NDA &amp; DPA Ready</h2>
                    <p class="text-[12.5px] leading-[1.6] text-brand-navy-muted">
                        Enterprise clients can execute dedicated Non-Disclosure and Data Processing Agreements.
                    </p>
                </div>
            </div>

            {{-- Main 2-Column Layout --}}
            <div class="flex flex-col lg:flex-row gap-7 items-start">
                {{-- Left Sticky TOC Sidebar --}}
                <aside class="w-full lg:w-65 shrink-0 lg:sticky lg:top-24" data-aos="fade-right">
                    <div class="bg-white rounded-[14px] border border-brand-border p-5 shadow-[0_2px_12px_rgba(0,59,82,0.03)] lg:max-h-[calc(100vh-115px)] lg:flex lg:flex-col">
                        <p class="text-[11px] font-bold uppercase tracking-[0.06em] text-brand-navy mb-3.5 shrink-0">
                            CONTENTS (31 SECTIONS)
                        </p>
                        <nav aria-label="Privacy Policy Table of Contents" class="lg:overflow-y-auto lg:pr-1.5" style="scrollbar-width: thin; scrollbar-color: #cbd5e1 transparent;">
                            <ul class="space-y-1.5 text-[12.5px] text-brand-navy-muted">
                                <li><a href="#section-01" class="block py-0.5 hover:text-brand-dark-green transition-colors">1. Introduction</a></li>
                                <li><a href="#section-02" class="block py-0.5 hover:text-brand-dark-green transition-colors">2. Scope and Applicability</a></li>
                                <li><a href="#section-03" class="block py-0.5 hover:text-brand-dark-green transition-colors">3. Definitions</a></li>
                                <li><a href="#section-04" class="block py-0.5 hover:text-brand-dark-green transition-colors">4. Client Data Ownership</a></li>
                                <li><a href="#section-05" class="block py-0.5 hover:text-brand-dark-green transition-colors">5. Confidentiality &amp; Non-Disclosure</a></li>
                                <li><a href="#section-06" class="block py-0.5 hover:text-brand-dark-green transition-colors">6. Information We Collect</a></li>
                                <li><a href="#section-07" class="block py-0.5 hover:text-brand-dark-green transition-colors">7. Purpose of Processing</a></li>
                                <li><a href="#section-08" class="block py-0.5 hover:text-brand-dark-green transition-colors">8. Data Processing Roles</a></li>
                                <li><a href="#section-09" class="block py-0.5 hover:text-brand-dark-green transition-colors">9. Sharing &amp; Disclosure</a></li>
                                <li><a href="#section-10" class="block py-0.5 hover:text-brand-dark-green transition-colors">10. WhatsApp &amp; Meta Cloud API</a></li>
                                <li><a href="#section-11" class="block py-0.5 hover:text-brand-dark-green transition-colors">11. Data Security &amp; Protection</a></li>
                                <li><a href="#section-12" class="block py-0.5 hover:text-brand-dark-green transition-colors">12. Employee Access</a></li>
                                <li><a href="#section-13" class="block py-0.5 hover:text-brand-dark-green transition-colors">13. Data Retention</a></li>
                                <li><a href="#section-14" class="block py-0.5 hover:text-brand-dark-green transition-colors">14. Access, Export &amp; Deletion</a></li>
                                <li><a href="#section-15" class="block py-0.5 hover:text-brand-dark-green transition-colors">15. Security Incidents &amp; Breach</a></li>
                                <li><a href="#section-16" class="block py-0.5 hover:text-brand-dark-green transition-colors">16. Third-Party Services</a></li>
                                <li><a href="#section-17" class="block py-0.5 hover:text-brand-dark-green transition-colors">17. Cookies &amp; Tracking</a></li>
                                <li><a href="#section-18" class="block py-0.5 hover:text-brand-dark-green transition-colors">18. Non-Personal Information</a></li>
                                <li><a href="#section-19" class="block py-0.5 hover:text-brand-dark-green transition-colors">19. Location Information</a></li>
                                <li><a href="#section-20" class="block py-0.5 hover:text-brand-dark-green transition-colors">20. Client Responsibilities</a></li>
                                <li><a href="#section-21" class="block py-0.5 hover:text-brand-dark-green transition-colors">21. Individual Privacy Rights</a></li>
                                <li><a href="#section-22" class="block py-0.5 hover:text-brand-dark-green transition-colors">22. Marketing &amp; Opt-Out</a></li>
                                <li><a href="#section-23" class="block py-0.5 hover:text-brand-dark-green transition-colors">23. International Transfers</a></li>
                                <li><a href="#section-24" class="block py-0.5 hover:text-brand-dark-green transition-colors">24. Children's Privacy</a></li>
                                <li><a href="#section-25" class="block py-0.5 hover:text-brand-dark-green transition-colors">25. NDAs &amp; DPAs</a></li>
                                <li><a href="#section-26" class="block py-0.5 hover:text-brand-dark-green transition-colors">26. Business Transfers</a></li>
                                <li><a href="#section-27" class="block py-0.5 hover:text-brand-dark-green transition-colors">27. Limitation of Liability</a></li>
                                <li><a href="#section-28" class="block py-0.5 hover:text-brand-dark-green transition-colors">28. Policy Changes</a></li>
                                <li><a href="#section-29" class="block py-0.5 hover:text-brand-dark-green transition-colors">29. Governing Law</a></li>
                                <li><a href="#section-30" class="block py-0.5 hover:text-brand-dark-green transition-colors">30. Grievance Redressal</a></li>
                                <li><a href="#section-31" class="block py-0.5 hover:text-brand-dark-green transition-colors">31. Our Commitment</a></li>
                            </ul>
                        </nav>

                        <div class="mt-5 pt-4 border-t border-brand-border shrink-0 text-[12px] leading-[1.6] text-brand-navy-muted">
                            <p class="font-bold text-brand-navy">Privacy Team:</p>
                            <p>Webtual Technologies Pvt. Ltd.</p>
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
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">INTRODUCTION</h2>
                            </div>
                            <div class="space-y-3 text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                <p>
                                    Thank you for choosing 247Marketing, a product owned and operated by Webtual Technologies Pvt. Ltd. (hereinafter referred to as the "Company," "247Marketing," "we," "our," or "us").
                                </p>
                                <p>
                                    247Marketing is committed to protecting the privacy, security, confidentiality and integrity of information entrusted to us by our clients, users and business partners. We recognize that customer databases, business communications and marketing information are valuable and confidential business assets.
                                </p>
                                <p>
                                    This Privacy Policy describes how we collect, process, use, store, protect, retain and disclose information in connection with our website, applications, software-as-a-service platform, APIs, integrations and related services. <strong class="text-brand-navy">Our Commitment: Your Data. Your Ownership. Your Privacy.</strong>
                                </p>
                            </div>
                        </article>

                        {{-- 02 --}}
                        <article id="section-02" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">02</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">SCOPE AND APPLICABILITY</h2>
                            </div>
                            <div class="space-y-3 text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                <p>
                                    This Privacy Policy applies to the 247Marketing website and associated subdomains, the SaaS platform, web and mobile applications, WhatsApp Business messaging and marketing services, CRM and communication services, APIs, automation tools, third-party integrations, and registered clients, authorized employees, administrators, and platform users.
                                </p>
                                <p>
                                    We process information in accordance with applicable laws and regulations, including, where applicable and in force:
                                </p>
                                <ul class="list-disc pl-5 space-y-1">
                                    <li>The Information Technology Act, 2000 and applicable information technology and data protection rules.</li>
                                    <li>The Digital Personal Data Protection Act, 2023 and The Digital Personal Data Protection Rules, 2025.</li>
                                    <li>Other applicable national and international privacy and data protection requirements.</li>
                                </ul>
                            </div>
                        </article>

                        {{-- 03 --}}
                        <article id="section-03" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">03</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">DEFINITIONS</h2>
                            </div>
                            <div class="space-y-3 text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                <div>
                                    <p class="font-bold text-brand-navy">3.1 Client</p>
                                    <p>Any individual, company, organization, business entity or authorized representative who registers for, subscribes to or uses the services provided by 247Marketing.</p>
                                </div>
                                <div>
                                    <p class="font-bold text-brand-navy">3.2 Client Account Information</p>
                                    <p>Information provided for account registration, subscription management, billing, verification, customer support and administration of the services.</p>
                                </div>
                                <div>
                                    <p class="font-bold text-brand-navy">3.3 Client Customer Data</p>
                                    <p>Information uploaded, imported, submitted, generated or processed by a Client through the 247Marketing platform in connection with its business activities, including customer databases, contact lists, names, phone numbers, email addresses, WhatsApp conversations, message templates, CRM records, documents, media files, campaign analytics, custom fields, tags, and automation workflows.</p>
                                </div>
                                <div>
                                    <p class="font-bold text-brand-navy">3.4 Personal Data &amp; 3.5 Third-Party Service Providers</p>
                                    <p>Personal Data means information relating to an identified or identifiable individual under applicable law. Third-Party Service Providers are authorized organizations providing infrastructure, hosting, messaging, payment processing, security, or technical support necessary for operating 247Marketing.</p>
                                </div>
                            </div>
                        </article>

                        {{-- 04 --}}
                        <article id="section-04" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">04</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">CLIENT DATA OWNERSHIP</h2>
                            </div>
                            <div class="space-y-3 text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                <p>
                                    All rights in Client Customer Data uploaded, imported, submitted, generated or processed by a Client through the 247Marketing platform remain with the respective Client or applicable rights holder. 247Marketing does not acquire ownership rights over a Client's customer databases, contact lists, communications or confidential business information.
                                </p>
                                <p>
                                    The Client grants 247Marketing a limited authorization to access, store, transmit and process Client Customer Data solely for providing, maintaining, securing and supporting requested services and fulfilling applicable legal obligations.
                                </p>
                            </div>
                        </article>

                        {{-- 05 --}}
                        <article id="section-05" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">05</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">CLIENT DATA CONFIDENTIALITY AND NON-DISCLOSURE</h2>
                            </div>
                            <div class="space-y-3 text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                <div>
                                    <p class="font-bold text-brand-navy">5.1 Non-Selling &amp; 5.2 Non-Sharing of Client Data</p>
                                    <p>247Marketing shall not sell, rent, lease, trade, license or commercially distribute Client Customer Data to any individual, organization, advertiser, marketing agency, data broker or third party, nor share it with other clients, competitors, or lead-generation companies.</p>
                                </div>
                                <div>
                                    <p class="font-bold text-brand-navy">5.3 No Independent Marketing &amp; 5.4 No Cross-Client Data Sharing</p>
                                    <p>247Marketing shall not use Client Customer Data for its own independent marketing, advertising, or lead generation, nor make one Client's data available to other clients. We maintain logical data separation and access controls.</p>
                                </div>
                                <div>
                                    <p class="font-bold text-brand-navy">5.5 Artificial Intelligence and Machine Learning</p>
                                    <p>247Marketing shall not use Client Customer Data, confidential business information, customer conversations or uploaded documents to train artificial intelligence or machine learning models without explicit written authorization from the Client.</p>
                                </div>
                                <div>
                                    <p class="font-bold text-brand-navy">5.6 Continuing Confidentiality &amp; 5.7 Priority</p>
                                    <p>Confidentiality obligations continue after cancellation, expiration, or termination. In any inconsistency relating to Client Customer Data protection, the protections in this section prevail.</p>
                                </div>
                            </div>
                        </article>

                        {{-- 06 --}}
                        <article id="section-06" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">06</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">INFORMATION WE COLLECT</h2>
                            </div>
                            <div class="space-y-3 text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                <div>
                                    <p class="font-bold text-brand-navy">6.1 Client Account Information</p>
                                    <p>Name, company/organization name, business email, contact number, business address, GST and tax details, subscription/billing info, credentials, authorized user info, business verification details, and support communications.</p>
                                </div>
                                <div>
                                    <p class="font-bold text-brand-navy">6.2 Client Customer Data</p>
                                    <p>Contact lists, marketing campaigns, WhatsApp messages, conversations, templates, customer profiles, automation workflows, reports, integrations, and stored media processed under Client instructions.</p>
                                </div>
                                <div>
                                    <p class="font-bold text-brand-navy">6.3 Technical and Usage Information &amp; 6.4 Payment Information</p>
                                    <p>IP address, browser/OS/device info, login timestamps, usage and security logs, API metadata, cookies, billing references, invoices, and payment status (with authorized payment gateways governed by their own policies).</p>
                                </div>
                            </div>
                        </article>

                        {{-- 07 --}}
                        <article id="section-07" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">07</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">PURPOSE OF INFORMATION COLLECTION AND PROCESSING</h2>
                            </div>
                            <div class="space-y-3 text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                <p>
                                    We process information to create and manage accounts, deliver subscribed services and WhatsApp campaigns, manage workflows and integrations, process payments, provide support, maintain security, prevent fraud, resolve disputes, and comply with law. Client Account Information may be used for product updates and service announcements (with opt-out available for non-essential promotions).
                                </p>
                            </div>
                        </article>

                        {{-- 08 --}}
                        <article id="section-08" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">08</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">DATA PROCESSING ROLES AND RESPONSIBILITIES</h2>
                            </div>
                            <div class="space-y-3 text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                <p>
                                    For Client Customer Data, the Client generally acts as the Data Fiduciary or Data Controller, and 247Marketing acts as a Data Processor or service provider. For account registration, billing, website administration, and security, 247Marketing may act as a Data Fiduciary or Data Controller.
                                </p>
                            </div>
                        </article>

                        {{-- 09 --}}
                        <article id="section-09" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">09</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">INFORMATION SHARING AND AUTHORIZED DISCLOSURE</h2>
                            </div>
                            <div class="space-y-2.5 text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                <p>Disclosures are strictly limited to what is reasonably necessary for:</p>
                                <p><strong class="text-brand-navy">9.1 Service Delivery:</strong> Cloud hosting, WhatsApp Business Platform / Meta services, database storage, payment processing, security monitoring, and authorized technical support under confidentiality obligations.</p>
                                <p><strong class="text-brand-navy">9.2 Client Authorization:</strong> Third-party integrations explicitly enabled by the Client.</p>
                                <p><strong class="text-brand-navy">9.3 Legal &amp; Regulatory Requirements:</strong> Valid court orders, laws, or government requests (with Client notice where legally permitted).</p>
                                <p><strong class="text-brand-navy">9.4 Security &amp; Fraud Prevention:</strong> Investigating fraud or security incidents as legally permitted.</p>
                            </div>
                        </article>

                        {{-- 10 --}}
                        <article id="section-10" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">10</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">WHATSAPP BUSINESS PLATFORM AND META CLOUD API</h2>
                            </div>
                            <div class="space-y-3 text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                <p>
                                    247Marketing provides messaging services through Meta's WhatsApp Cloud API. Information transmitted to Meta/WhatsApp (business phone numbers, WABA IDs, sender/recipient numbers, message content/media, templates, delivery/read status) is subject to Meta and WhatsApp terms and may be processed outside India. 247Marketing does not guarantee India-only data residency for Meta infrastructure unless expressly agreed in writing.
                                </p>
                            </div>
                        </article>

                        {{-- 11 --}}
                        <article id="section-11" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">11</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">DATA SECURITY AND PROTECTION</h2>
                            </div>
                            <div class="space-y-3 text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                <p>
                                    We implement technical, administrative, and organizational safeguards including secure communication protocols, authentication and role-based access controls, logical separation of Client data, restricted administrative access, security monitoring, backups, vulnerability remediation, employee confidentiality obligations, and encryption where appropriate.
                                </p>
                            </div>
                        </article>

                        {{-- 12 --}}
                        <article id="section-12" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">12</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">EMPLOYEE ACCESS AND CONFIDENTIALITY</h2>
                            </div>
                            <div class="space-y-3 text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                <p>
                                    Access to Client Customer Data is restricted to authorized personnel for legitimate support, maintenance, security, incident investigation, or legal compliance. Personnel are bound by strict confidentiality obligations and prohibited from unauthorized access or commercial misuse.
                                </p>
                            </div>
                        </article>

                        {{-- 13 --}}
                        <article id="section-13" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">13</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">DATA RETENTION</h2>
                            </div>
                            <div class="space-y-3 text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                <p>
                                    Information is retained only as long as reasonably necessary to provide contracted services, maintain active accounts, fulfill contractual/legal obligations, maintain backups, and resolve disputes. Information no longer required is securely deleted or irreversibly anonymized.
                                </p>
                            </div>
                        </article>

                        {{-- 14 --}}
                        <article id="section-14" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">14</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">DATA ACCESS, EXPORT, CORRECTION AND DELETION</h2>
                            </div>
                            <div class="space-y-3 text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                <p>
                                    Subject to applicable laws and verification, Clients may request access, correction, export, or deletion of Client Customer Data, account deletion, or withdrawal of consent. Upon termination, Clients may request export or deletion, subject to statutory tax, accounting, fraud-prevention, and backup retention requirements.
                                </p>
                            </div>
                        </article>

                        {{-- 15 --}}
                        <article id="section-15" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">15</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">SECURITY INCIDENTS AND DATA BREACH NOTIFICATION</h2>
                            </div>
                            <div class="space-y-3 text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                <p>
                                    In the event of a confirmed personal data breach affecting Client Customer Data, 247Marketing will investigate, contain and mitigate the incident, preserve evidence, implement corrective measures, and notify affected Clients and competent authorities without undue delay as required by law and contract.
                                </p>
                            </div>
                        </article>

                        {{-- 16 --}}
                        <article id="section-16" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">16</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">THIRD-PARTY SERVICES AND INTEGRATIONS</h2>
                            </div>
                            <div class="space-y-3 text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                <p>
                                    External integrations enabled by a Client are governed by the respective third party's privacy policies and terms. Sub-processors engaged by 247Marketing are bound by confidentiality and data protection obligations and are prohibited from using Client Customer Data for unrelated marketing.
                                </p>
                            </div>
                        </article>

                        {{-- 17 --}}
                        <article id="section-17" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">17</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">COOKIES AND TRACKING TECHNOLOGIES</h2>
                            </div>
                            <div class="space-y-3 text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                <p>
                                    We use essential, functional, and analytical cookies to maintain authenticated sessions, remember preferences, monitor performance, and prevent fraud. Users can manage cookie preferences in browser settings; 247Marketing never discloses Client Customer Data to advertising networks via cookies.
                                </p>
                            </div>
                        </article>

                        {{-- 18 --}}
                        <article id="section-18" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">18</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">NON-PERSONAL AND ANONYMIZED INFORMATION</h2>
                            </div>
                            <div class="space-y-3 text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                <p>
                                    Aggregated and genuinely anonymized statistical information may be used for platform performance monitoring, infrastructure optimization, and product development, without identifying individual users, Clients, or their customers.
                                </p>
                            </div>
                        </article>

                        {{-- 19 --}}
                        <article id="section-19" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">19</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">LOCATION INFORMATION</h2>
                            </div>
                            <div class="space-y-3 text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                <p>
                                    Approximate location may be derived from IP addresses for security, fraud prevention, and service delivery. Precise location is processed only with appropriate authorization and is never sold or commercially exploited.
                                </p>
                            </div>
                        </article>

                        {{-- 20 --}}
                        <article id="section-20" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">20</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">CLIENT RESPONSIBILITIES</h2>
                            </div>
                            <div class="space-y-3 text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                <p>
                                    Clients are responsible for obtaining lawful customer consents/permissions, maintaining accurate data, complying with privacy laws and WhatsApp/Meta policies, honoring opt-out requests, protecting account credentials, and managing authorized user access.
                                </p>
                            </div>
                        </article>

                        {{-- 21 --}}
                        <article id="section-21" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">21</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">INDIVIDUAL PRIVACY RIGHTS</h2>
                            </div>
                            <div class="space-y-3 text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                <p>
                                    Individuals may have rights to access, correct, or erase Personal Data, withdraw consent, seek grievance redressal, or nominate another individual under applicable law. Where 247Marketing processes data on behalf of a Client, individuals should ordinarily contact the relevant Client.
                                </p>
                            </div>
                        </article>

                        {{-- 22 --}}
                        <article id="section-22" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">22</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">MARKETING COMMUNICATIONS AND OPT-OUT</h2>
                            </div>
                            <div class="space-y-3 text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                <p>
                                    Registered account holders may receive product updates, feature announcements, and offers, with opt-out available for non-essential promotional communications. Essential security and transactional notices continue where necessary.
                                </p>
                            </div>
                        </article>

                        {{-- 23 --}}
                        <article id="section-23" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">23</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">INTERNATIONAL DATA TRANSFERS</h2>
                            </div>
                            <div class="space-y-3 text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                <p>
                                    Information may be stored or processed in India or other jurisdictions where authorized cloud, Meta/WhatsApp, backup, or support infrastructure operates, in accordance with applicable legal and contractual safeguards.
                                </p>
                            </div>
                        </article>

                        {{-- 24 --}}
                        <article id="section-24" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">24</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">CHILDREN'S PRIVACY</h2>
                            </div>
                            <div class="space-y-3 text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                <p>
                                    247Marketing is intended for business and professional use and is not directed toward children. Clients processing children's Personal Data must comply with applicable parental/guardian consent laws.
                                </p>
                            </div>
                        </article>

                        {{-- 25 --}}
                        <article id="section-25" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">25</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">NON-DISCLOSURE AGREEMENTS AND DATA PROCESSING AGREEMENTS</h2>
                            </div>
                            <div class="space-y-3 text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                <p>
                                    Webtual Technologies Pvt. Ltd. may enter into mutual NDAs, DPAs, Confidentiality Agreements, Information Security Agreements, or Enterprise Service Agreements. Where a signed agreement provides greater protection for Client Customer Data, its provisions prevail.
                                </p>
                            </div>
                        </article>

                        {{-- 26 --}}
                        <article id="section-26" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">26</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">BUSINESS TRANSFERS AND CORPORATE RESTRUCTURING</h2>
                            </div>
                            <div class="space-y-3 text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                <p>
                                    In a merger, acquisition, or restructuring, any successor receiving Client Customer Data must maintain equivalent confidentiality, security, and data protection obligations, without authorizing unrelated marketing or data sales.
                                </p>
                            </div>
                        </article>

                        {{-- 27 --}}
                        <article id="section-27" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">27</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">LIMITATION OF LIABILITY</h2>
                            </div>
                            <div class="space-y-3 text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                <p>
                                    Liability relating to the use of 247Marketing is governed by the applicable Terms and Conditions and service agreements, without excluding any statutory data protection obligations or binding confidentiality commitments that cannot lawfully be excluded.
                                </p>
                            </div>
                        </article>

                        {{-- 28 --}}
                        <article id="section-28" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">28</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">CHANGES TO THIS PRIVACY POLICY</h2>
                            </div>
                            <div class="space-y-3 text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                <p>
                                    We may revise this Privacy Policy to reflect legal, functional, or infrastructure updates. Material changes affecting Client Customer Data will be communicated as required by law or contract, and shall never retroactively authorize commercial exploitation of previously collected data.
                                </p>
                            </div>
                        </article>

                        {{-- 29 --}}
                        <article id="section-29" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">29</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">GOVERNING LAW</h2>
                            </div>
                            <div class="space-y-3 text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                <p>
                                    This Privacy Policy is governed by and interpreted in accordance with the applicable laws of India, without restricting any statutory rights or complaint mechanisms.
                                </p>
                            </div>
                        </article>

                        {{-- 30 --}}
                        <article id="section-30" class="scroll-mt-24 py-7">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">30</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">QUERIES, COMPLAINTS AND GRIEVANCE REDRESSAL</h2>
                            </div>
                            <div class="space-y-3 text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                <p>
                                    For questions, complaints, or privacy requests, please contact our <strong class="text-brand-navy">Privacy and Grievance Redressal Team</strong>:
                                </p>
                                <div class="space-y-1 text-[13.5px] text-brand-navy-muted">
                                    <p><strong class="text-brand-navy">Company:</strong> Webtual Technologies Pvt. Ltd. (Product: 247Marketing)</p>
                                    <p><strong class="text-brand-navy">Email:</strong> <a href="mailto:support@247marketing.in" class="text-brand-dark-green font-medium hover:underline">support@247marketing.in</a></p>
                                    <p><strong class="text-brand-navy">Website:</strong> <a href="https://www.247marketing.in/" target="_blank" rel="noopener" class="text-brand-dark-green font-medium hover:underline">https://www.247marketing.in/</a></p>
                                </div>
                            </div>
                        </article>

                        {{-- 31 --}}
                        <article id="section-31" class="scroll-mt-24 pt-7">
                            <div class="flex items-center gap-3 mb-4">
                                <span class="inline-flex h-6 px-2 shrink-0 items-center justify-center rounded-[5px] bg-brand-mint-badge text-[11px] font-bold text-brand-dark-green">31</span>
                                <h2 class="text-[14.5px] font-bold uppercase tracking-[0.03em] text-brand-navy">OUR COMMITMENT TO CLIENT DATA PRIVACY</h2>
                            </div>
                            <div class="rounded-xl bg-brand-mint border border-brand-mint-badge p-6 space-y-2 text-[13.5px] leading-[1.7] text-brand-navy-muted">
                                <p>Your customer data remains yours — we do not sell your customer database.</p>
                                <p>We do not share your customer database with competitors or unauthorized third parties.</p>
                                <p>We do not use your customer contacts for our own marketing or commercially exploit confidential Client information.</p>
                                <p>We respect applicable data access, export, and deletion rights and support mutual NDAs and DPAs.</p>
                                <p class="pt-2 font-bold text-brand-dark-green">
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
