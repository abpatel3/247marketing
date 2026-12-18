<section id="features" class="relative overflow-x-clip mx-auto px-4 sm:px-6 lg:px-8 pt-6 sm:pt-10 pb-20 sm:pb-28 sm:-mt-100">
    <div id="features-stack-wrapper" class="container relative mx-auto">
        <!-- Background "Features" watermark matching Figma (Manrope Medium, 387px, #000000 9%) -->
        <div id="features-watermark" aria-hidden="true" class="pointer-events-none select-none hidden lg:flex items-center justify-center absolute inset-x-0 top-0 z-0 h-140">
            <span class="block font-medium text-[387px] leading-none tracking-normal text-black/9 whitespace-nowrap">
                Features
            </span>
        </div>

        <div class="relative z-10 flex flex-col gap-8 lg:gap-16">

        {{-- Section 01: Official WhatsApp API --}}
        <x-feature-row
            id="feature-api"
            :index="0"
            title="Connect Your Business with the<br class='hidden sm:inline'> Official WhatsApp API"
            description="Access the official WhatsApp Business API with 0% platform markup. Communicate with customers through a reliable, scalable messaging platform."
            :items="['Official WhatsApp Business API access', '0% platform markup', 'Simplified API onboarding']"
            bgTheme="green"
            :reverse="false"
            :cta-href="route('products.official-whatsapp-api')"
        >
            <div class="w-full max-w-115 rounded-[20px] border border-brand-border bg-white p-5 sm:p-6.25 shadow-card-mockup flex flex-col gap-3.5">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2.5">
                        <span class="flex size-8.5 items-center justify-center rounded-full bg-brand-mint-badge text-[12px] font-extrabold text-brand-navy">YB</span>
                        <div>
                            <p class="text-[14px] font-bold leading-4.5 text-brand-navy">Your business</p>
                            <p class="text-[12px] leading-4.5 text-brand-navy-muted">Official API Account</p>
                        </div>
                    </div>
                    <span class="rounded-full bg-brand-mint-badge px-2.5 py-0.75 text-[12px] font-bold text-brand-navy">Connected</span>
                </div>

                <div class="flex flex-col gap-2">
                    <div class="flex items-center justify-between rounded-xl border border-brand-border bg-white px-3.25 py-2.75">
                        <span class="text-[13px] font-semibold text-brand-navy">1. Connect number</span>
                        <span class="rounded-full bg-brand-mint-badge px-2.5 py-0.75 text-[12px] font-bold text-brand-navy">Done</span>
                    </div>
                    <div class="flex items-center justify-between rounded-xl border border-brand-border bg-white px-3.25 py-2.75">
                        <span class="text-[13px] font-semibold text-brand-navy">2. Verify business</span>
                        <span class="rounded-full bg-brand-mint-badge px-2.5 py-0.75 text-[12px] font-bold text-brand-navy">Done</span>
                    </div>
                    <div class="flex items-center justify-between rounded-xl border border-brand-border bg-white px-3.25 py-2.75">
                        <span class="text-[13px] font-semibold text-brand-navy-muted">3. Start messaging</span>
                        <span class="rounded-full bg-[#f2f5f6] px-2.5 py-0.75 text-[12px] font-bold text-brand-navy-muted">Ready</span>
                    </div>
                </div>

                <div class="flex items-center justify-between rounded-xl bg-brand-mint-soft px-3.25 py-2.75 ring-highlight-mint">
                    <span class="text-[13px] font-bold text-brand-navy">Platform markup: 0%</span>
                    <span class="rounded-full bg-brand-mint-badge px-2.5 py-0.75 text-[12px] font-bold text-brand-navy">Direct Meta billing</span>
                </div>
            </div>
        </x-feature-row>

        {{-- Section 02: Analytics Dashboard --}}
        <x-feature-row
            id="feature-analytics"
            :index="1"
            title="Turn Campaign Data Into Better<br class='hidden sm:inline'> Decisions"
            description="Monitor campaign performance with real-time insights. Track customer engagement and understand what works best for your audience."
            :items="['Track message delivery and reads', 'Monitor replies and clicks', 'Optimize campaigns with performance insights']"
            bgTheme="blue"
            :reverse="true"
            :cta-href="route('products.analytics-dashboard')"
        >
            <div class="w-full max-w-120 rounded-[20px] border border-brand-border bg-white p-5 sm:p-5.75 shadow-card-mockup flex flex-col gap-3.5">
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                    <div class="rounded-xl border border-brand-border p-2.75">
                        <p class="text-[11px] text-brand-navy-muted">Delivered</p>
                        <p class="text-[16px] font-extrabold text-brand-navy">98%</p>
                    </div>
                    <div class="rounded-xl border border-brand-border p-2.75">
                        <p class="text-[11px] text-brand-navy-muted">Read</p>
                        <p class="text-[16px] font-extrabold text-brand-navy">84%</p>
                    </div>
                    <div class="rounded-xl bg-brand-mint-soft p-2.75 ring-highlight-mint">
                        <p class="text-[11px] font-bold text-[#007f41]">Replied</p>
                        <p class="text-[16px] font-extrabold text-brand-navy">42%</p>
                    </div>
                    <div class="rounded-xl border border-brand-border p-2.75">
                        <p class="text-[11px] text-brand-navy-muted">Clicked</p>
                        <p class="text-[16px] font-extrabold text-brand-navy">29%</p>
                    </div>
                </div>

                <div class="rounded-[14px] bg-[#f2f5f6] p-3">
                    <div class="relative h-17 w-full overflow-hidden">
                        <img src="{{ asset('assets/figma/993b6d5e-43ec-4f95-97f5-861ce8d65f1c.svg') }}" alt="Campaign analytics trend" class="h-full w-full object-contain">
                    </div>
                </div>

                <div class="flex flex-col gap-1.75">
                    <div class="flex items-center gap-2.5">
                        <span class="w-20.5 shrink-0 text-[12px] font-semibold text-brand-navy">Campaign A</span>
                        <div class="h-2 flex-1 rounded-full bg-[#f2f5f6] overflow-hidden">
                            <div class="h-full w-[82%] rounded-full bg-brand-green"></div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <span class="w-20.5 shrink-0 text-[12px] font-semibold text-brand-navy">Campaign B</span>
                        <div class="h-2 flex-1 rounded-full bg-[#f2f5f6] overflow-hidden">
                            <div class="h-full w-[64%] rounded-full bg-brand-blue"></div>
                        </div>
                    </div>
                </div>
            </div>
        </x-feature-row>

        {{-- Section 03: Bulk Messaging --}}
        <x-feature-row
            id="feature-bulk"
            :index="2"
            title="Reach Thousands of Customers at<br class='hidden sm:inline'> Once"
            description="Create personalized WhatsApp campaigns and send messages to large audiences using approved templates. Schedule broadcasts and manage campaigns from one dashboard."
            :items="['Send personalized bulk messages', 'Schedule campaigns in advance', 'Manage approved message templates']"
            bgTheme="green"
            :reverse="false"
            :cta-href="route('products.bulk-messaging')"
        >
            <div class="w-full max-w-112.5 rounded-[20px] border border-brand-border bg-white p-5 sm:p-6.25 shadow-card-mockup flex flex-col gap-3.5">
                <div class="flex items-center justify-between">
                    <p class="text-[14px] font-bold text-brand-navy">Campaign Builder</p>
                    <span class="rounded-full bg-brand-mint-badge px-2.5 py-0.75 text-[12px] font-bold text-brand-navy">All contacts</span>
                </div>

                <div class="rounded-[14px] border border-brand-mint-badge bg-brand-mint-soft p-3.75 flex flex-col gap-1.5">
                    <div class="flex items-center justify-between">
                        <span class="text-[12px] font-bold text-brand-navy">Template Preview</span>
                        <span class="rounded-full bg-brand-mint-badge px-2.5 py-0.75 text-[12px] font-bold text-brand-navy">Approved</span>
                    </div>
                    <p class="text-[12px] leading-4.5 text-brand-navy-muted">Hi Customer A, your seasonal offer is ready. Tap below to explore.</p>
                </div>

                <div class="flex items-center justify-between rounded-xl bg-white px-3.25 py-2.75 ring-highlight-mint">
                    <span class="text-[13px] font-bold text-brand-navy">Schedule</span>
                    <span class="text-[12px] text-brand-navy-muted">DD/MM/YYYY · 00:00</span>
                </div>

                <div class="flex h-9.5 items-center justify-center rounded-full bg-brand-green text-[13px] font-bold text-brand-navy">
                    Schedule campaign
                </div>
            </div>
        </x-feature-row>

        {{-- Section 04: Multi-Agent Inbox --}}
        <x-feature-row
            id="feature-inbox"
            :index="3"
            title="Every Customer Chat, One Shared<br class='hidden sm:inline'> Inbox"
            description="Let multiple team members manage customer conversations through a shared inbox. Assign chats, coordinate replies, and keep customer communication organized."
            :items="['Multiple agents, one WhatsApp number', 'Assign and manage conversations', 'Keep customer interactions organized']"
            bgTheme="blue"
            :reverse="true"
            :cta-href="route('products.multi-agent-inbox')"
        >
            <div class="w-full max-w-120 rounded-[20px] border border-brand-border bg-white p-5 sm:p-5.75 shadow-card-mockup flex flex-col gap-2.5">
                <div class="flex items-center justify-between pb-1">
                    <p class="text-[14px] font-bold text-brand-navy">Shared Inbox</p>
                    <span class="rounded-full bg-brand-mint-badge px-2.5 py-1 text-[12px] font-bold text-brand-navy ring-highlight-mint">Assigned to Agent 1 ▾</span>
                </div>

                <div class="flex items-center justify-between rounded-xl border border-brand-border bg-white px-3.25 py-2.75">
                    <div class="flex items-center gap-2.5">
                        <span class="flex size-8.5 items-center justify-center rounded-full bg-brand-mint-badge text-[12px] font-extrabold text-brand-navy">CA</span>
                        <div>
                            <p class="text-[13px] font-bold text-brand-navy">Customer A</p>
                            <p class="text-[12px] text-brand-navy-muted">Order status inquiry</p>
                        </div>
                    </div>
                    <span class="rounded-full bg-brand-mint-badge px-2.5 py-0.75 text-[12px] font-bold text-brand-navy">Agent 1</span>
                </div>

                <div class="flex items-center justify-between rounded-xl border border-brand-border bg-white px-3.25 py-2.75">
                    <div class="flex items-center gap-2.5">
                        <span class="flex size-8.5 items-center justify-center rounded-full bg-brand-mint-badge text-[12px] font-extrabold text-brand-navy">CB</span>
                        <div>
                            <p class="text-[13px] font-bold text-brand-navy">Customer B</p>
                            <p class="text-[12px] text-brand-navy-muted">Pricing question</p>
                        </div>
                    </div>
                    <span class="rounded-full bg-[#cfeffb] px-2.5 py-0.75 text-[12px] font-bold text-brand-navy">Agent 2</span>
                </div>

                <div class="rounded-xl border border-brand-border bg-[#f2f5f6] px-3.25 py-2.75">
                    <p class="text-[11px] font-bold text-[#007f41]">Internal note</p>
                    <p class="text-[12px] text-brand-navy-muted">Agent 1: Customer A requested callback at 00:00.</p>
                </div>
            </div>
        </x-feature-row>

        {{-- Section 05: AI Chatbot --}}
        <x-feature-row
            id="feature-chatbot"
            :index="4"
            title="Give Customers Instant Answers,<br class='hidden sm:inline'> 24/7"
            description="Automate customer conversations with intelligent chatbots that respond to queries and keep interactions moving, even outside business hours."
            :items="['Instant automated responses', 'Handle frequently asked questions', 'Stay available around the clock']"
            bgTheme="green"
            :reverse="false"
            :cta-href="route('products.ai-chatbot')"
        >
            <div class="w-full max-w-95 rounded-3xl border border-brand-border bg-white p-5.25 shadow-card-mockup flex flex-col gap-3">
                <div class="flex items-center gap-2.5 border-b border-brand-border pb-2.75">
                    <span class="flex size-8.5 items-center justify-center rounded-full bg-brand-mint-badge text-[12px] font-extrabold text-brand-navy">YB</span>
                    <div>
                        <p class="text-[13px] font-bold text-brand-navy">Your business</p>
                        <p class="text-[11px] font-semibold text-[#007f41]">Online 24/7</p>
                    </div>
                </div>

                <div class="flex justify-end">
                    <div class="rounded-[14px] bg-[#f2f5f6] px-3.25 py-2.5 text-[12px] text-brand-navy">
                        What are your support hours?
                    </div>
                </div>

                <div class="rounded-[14px] border border-brand-mint-badge bg-brand-mint-soft p-3 flex flex-col gap-2">
                    <div>
                        <span class="inline-block rounded-full bg-brand-mint-badge px-2.5 py-0.75 text-[12px] font-bold text-brand-navy ring-highlight-mint">Auto-reply</span>
                    </div>
                    <p class="text-[12px] leading-4.25 text-brand-navy">
                        Our team is available around the clock. How can we help today?
                    </p>
                </div>
            </div>
        </x-feature-row>

        {{-- Section 06: Flow Maker --}}
        <x-feature-row
            id="feature-flow"
            :index="5"
            title="Build Smarter Customer Journeys<br class='hidden sm:inline'> Without Complexity"
            description="Create customized conversation paths using a visual flow builder. Guide customers through automated interactions based on their responses."
            :items="['Design visual conversation flows', 'Create interactive customer journeys', 'Automate responses and actions']"
            bgTheme="blue"
            :reverse="true"
            :cta-href="route('products.flow-maker')"
        >
            <div class="w-full max-w-105 flex flex-col items-center gap-2.5">
                <div class="flex w-55 items-center justify-between rounded-[20px] border border-brand-border bg-white px-4.25 py-3.25 shadow-card-mockup">
                    <span class="text-[13px] font-bold text-brand-navy">Trigger</span>
                    <span class="rounded-full bg-brand-mint-badge px-2.5 py-0.75 text-[12px] font-bold text-brand-navy">Keyword</span>
                </div>

                <div class="h-3.5 w-0.5 bg-brand-navy"></div>

                <div class="w-65 rounded-[20px] bg-white px-4.25 py-3.75 ring-highlight-mint">
                    <p class="text-[13px] font-bold text-brand-navy">Question</p>
                    <p class="text-[12px] text-brand-navy-muted">How can we assist you?</p>
                </div>

                <img src="{{ asset('assets/figma/cd18587c-2496-4dc1-859a-45683c77fb26.svg') }}" alt="" class="h-6 w-60">

                <div class="flex items-center gap-5">
                    <div class="w-35 rounded-[20px] border border-brand-border bg-white px-3.25 py-2.75 text-center shadow-card-mockup">
                        <span class="text-[13px] font-bold text-brand-navy">Option A</span>
                    </div>
                    <div class="w-35 rounded-[20px] border border-brand-border bg-white px-3.25 py-2.75 text-center shadow-card-mockup">
                        <span class="text-[13px] font-bold text-brand-navy">Option B</span>
                    </div>
                </div>

                <div class="w-75 flex justify-start pl-17.25">
                    <div class="h-3.5 w-0.5 bg-brand-navy"></div>
                </div>

                <div class="w-75 flex justify-start">
                    <div class="flex w-45 items-center justify-between rounded-[20px] border border-brand-border bg-white px-3.75 py-2.75 shadow-card-mockup">
                        <span class="text-[13px] font-bold text-brand-navy">Action</span>
                        <span class="rounded-full bg-brand-mint-badge px-2.5 py-0.75 text-[12px] font-bold text-brand-navy">Send reply</span>
                    </div>
                </div>
            </div>
        </x-feature-row>

        {{-- Section 07: Lead Capture --}}
        <x-feature-row
            id="feature-leads"
            :index="6"
            title="Turn Customer Interest Into<br class='hidden sm:inline'> Qualified Leads"
            description="Capture inquiries from your website and WhatsApp interactions. Bring potential customers into your communication workflow for timely follow-ups."
            :items="['Capture leads from website visitors', 'Connect visitors directly to WhatsApp', 'Follow up with potential customers']"
            bgTheme="green"
            :reverse="false"
            :cta-href="route('products.lead-capture')"
        >
            <div class="w-full max-w-97.5 flex flex-col items-center gap-4">
                <div class="w-full overflow-hidden rounded-[20px] border border-brand-border bg-white shadow-card-mockup">
                    <div class="flex items-center gap-1.5 border-b border-brand-border bg-[#f2f5f6] px-3.5 py-2.5">
                        <span class="size-2 rounded-full bg-brand-border"></span>
                        <span class="size-2 rounded-full bg-brand-border"></span>
                        <span class="size-2 rounded-full bg-brand-border"></span>
                    </div>
                    <div class="flex items-center justify-between p-4.5">
                        <div>
                            <p class="text-[13px] font-bold text-brand-navy">Website Visitor</p>
                            <p class="text-[12px] text-brand-navy-muted">Product inquiry</p>
                        </div>
                        <span class="rounded-full bg-brand-green px-3.5 py-2 text-[12px] font-bold text-white">Chat on WhatsApp</span>
                    </div>
                </div>

                <img src="{{ asset('assets/figma/dddca45b-b979-4cc1-a16c-f6b33ee0205a.svg') }}" alt="" class="size-6">

                <div class="flex w-full items-center justify-between rounded-[20px] bg-white px-4.75 py-4.75 ring-highlight-mint">
                    <div class="flex items-center gap-3">
                        <span class="flex size-8.5 items-center justify-center rounded-full bg-brand-mint-badge text-[12px] font-extrabold text-brand-navy">CA</span>
                        <div>
                            <p class="text-[14px] font-bold text-brand-navy">Customer A</p>
                            <p class="text-[12px] text-brand-navy-muted">Captured from page</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <span class="rounded-full bg-[#f2f5f6] px-2.5 py-0.75 text-[12px] font-bold text-brand-navy-muted">Website</span>
                        <span class="rounded-full bg-brand-mint-badge px-2.5 py-0.75 text-[12px] font-bold text-brand-navy">New</span>
                    </div>
                </div>
            </div>
        </x-feature-row>

        {{-- Section 08: Voice Automation --}}
        <x-feature-row
            id="feature-voice"
            :index="7"
            title="Make Customer Communication<br class='hidden sm:inline'> More Efficient with Voice"
            description="Simplify voice-based customer interactions through automation. Reduce repetitive communication and help your team manage customer inquiries efficiently."
            :items="['Automate routine voice interactions', 'Deliver consistent voice responses', 'Reduce manual call handling']"
            bgTheme="blue"
            :reverse="true"
            :cta-href="route('products.voice-automation')"
        >
            <div class="w-full max-w-102.5 rounded-[20px] border border-brand-border bg-white p-5 sm:p-5.75 shadow-card-mockup flex flex-col gap-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="flex size-8.5 items-center justify-center rounded-full bg-brand-mint-badge text-[12px] font-extrabold text-brand-navy">VB</span>
                        <div>
                            <p class="text-[13px] font-bold text-brand-navy">Voice Bot</p>
                            <p class="text-[11px] text-brand-navy-muted">Active</p>
                        </div>
                    </div>
                    <span class="rounded-full bg-brand-mint-badge px-2.5 py-0.75 text-[12px] font-bold text-brand-navy ring-highlight-mint">Automated call</span>
                </div>

                <div class="flex h-16 items-center justify-center gap-1.5 rounded-[14px] bg-[#f2f5f6]">
                    <span class="w-1 h-3.5 rounded-full bg-brand-navy"></span>
                    <span class="w-1 h-7 rounded-full bg-brand-green"></span>
                    <span class="w-1 h-10 rounded-full bg-brand-green"></span>
                    <span class="w-1 h-5.5 rounded-full bg-brand-navy"></span>
                    <span class="w-1 h-8.5 rounded-full bg-brand-green"></span>
                    <span class="w-1 h-11 rounded-full bg-brand-green"></span>
                    <span class="w-1 h-6.5 rounded-full bg-brand-navy"></span>
                    <span class="w-1 h-4.5 rounded-full bg-brand-green"></span>
                </div>

                <div class="flex flex-col gap-2">
                    <div class="rounded-xl border border-brand-border bg-white px-3.25 py-2.5 text-[12px] text-brand-navy-muted">
                        <strong class="text-brand-navy">Caller:</strong> Check my order status
                    </div>
                    <div class="rounded-xl border border-brand-mint-badge bg-brand-mint-soft px-3.25 py-2.5 text-[12px] text-brand-navy-muted">
                        <strong class="text-brand-navy">Voice Bot:</strong> Your order is out for delivery
                    </div>
                </div>
            </div>
        </x-feature-row>

        {{-- Section 09: Email Automation --}}
        <x-feature-row
            id="feature-email"
            :index="8"
            title="Make Every Email Follow-Up Count"
            description="Automate email communication to keep customers informed and engaged. Streamline routine messages and follow-ups without managing every interaction manually."
            :items="['Trigger automated email sequences', 'Send timely customer updates', 'Keep email communication consistent']"
            bgTheme="green"
            :reverse="false"
            :cta-href="route('products.email-automation')"
        >
            <div class="w-full max-w-97.5 flex flex-col items-center">
                <div class="flex w-full items-center justify-between rounded-2xl border border-brand-border bg-white px-4.75 py-3.75 shadow-card-mockup">
                    <div class="flex items-center gap-3">
                        <span class="rounded-full bg-brand-mint-badge px-2.5 py-0.75 text-[11px] font-bold text-brand-navy">Step 1</span>
                        <span class="text-[13px] font-bold text-brand-navy">Lead Captured</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-[12px] text-brand-navy-muted">Active</span>
                        <span class="inline-flex h-5 w-9 items-center justify-end rounded-full bg-brand-green p-0.5">
                            <span class="size-4 rounded-full bg-white"></span>
                        </span>
                    </div>
                </div>

                <div class="h-4 w-0.5 bg-brand-navy"></div>

                <div class="flex w-full items-center justify-between rounded-2xl bg-white px-4.75 py-4.25 ring-highlight-mint">
                    <div class="flex items-center gap-3">
                        <span class="rounded-full bg-brand-mint-badge px-2.5 py-0.75 text-[11px] font-bold text-brand-navy">Email</span>
                        <div>
                            <p class="text-[13px] font-bold text-brand-navy">Welcome</p>
                            <p class="text-[12px] text-brand-navy-muted">Sent automatically</p>
                        </div>
                    </div>
                    <span class="rounded-full bg-brand-mint-badge px-2.5 py-0.75 text-[11px] font-bold text-brand-navy">Delivered</span>
                </div>

                <div class="h-4 w-0.5 bg-brand-navy"></div>

                <div class="flex w-full items-center justify-between rounded-2xl border border-brand-border bg-white px-4.75 py-3.75 shadow-card-mockup">
                    <div class="flex items-center gap-3">
                        <span class="rounded-full bg-[#f2f5f6] px-2.5 py-0.75 text-[11px] font-bold text-brand-navy-muted">Step 3</span>
                        <span class="text-[13px] font-bold text-brand-navy">Follow-up</span>
                    </div>
                    <span class="rounded-full bg-brand-mint-badge px-2.5 py-0.75 text-[11px] font-bold text-brand-navy">Scheduled</span>
                </div>
            </div>
        </x-feature-row>

        {{-- Section 10: WhatsApp Automation --}}
        <x-feature-row
            id="feature-whatsapp-automation"
            :index="9"
            title="Automate Conversations That Keep<br class='hidden sm:inline'> Business Moving"
            description="Create automated workflows for customer interactions, replies, and follow-ups. Keep communication running while your team focuses on important conversations."
            :items="['Automate customer replies', 'Trigger workflow actions', 'Keep conversations moving 24/7']"
            bgTheme="blue"
            :reverse="true"
            :cta-href="route('products.whatsapp-automation')"
        >
            <div class="w-full max-w-105 rounded-[20px] border border-brand-border bg-white p-5 sm:p-5.75 shadow-card-mockup flex flex-col gap-3">
                <div class="flex items-center justify-between pb-1">
                    <p class="text-[14px] font-bold text-brand-navy">Workflow Rules</p>
                    <span class="rounded-full bg-brand-mint-badge px-2.5 py-0.75 text-[12px] font-bold text-brand-navy">Running</span>
                </div>

                <div class="flex items-center justify-between rounded-xl border border-brand-border bg-white px-3.25 py-2.75">
                    <span class="text-[13px] font-semibold text-brand-navy">Welcome message on new inquiry</span>
                    <span class="inline-flex h-5 w-9 items-center justify-end rounded-full bg-brand-green p-0.5">
                        <span class="size-4 rounded-full bg-white"></span>
                    </span>
                </div>

                <div class="flex items-center justify-between rounded-xl bg-brand-mint-soft px-3.25 py-2.75 ring-highlight-mint">
                    <span class="text-[13px] font-bold text-brand-navy">Auto follow-up after 24h</span>
                    <span class="inline-flex h-5 w-9 items-center justify-end rounded-full bg-brand-green p-0.5">
                        <span class="size-4 rounded-full bg-white"></span>
                    </span>
                </div>

                <div class="flex items-center justify-between rounded-xl border border-brand-border bg-white px-3.25 py-2.75">
                    <span class="text-[13px] font-semibold text-brand-navy">Order confirmation</span>
                    <span class="inline-flex h-5 w-9 items-center justify-end rounded-full bg-brand-green p-0.5">
                        <span class="size-4 rounded-full bg-white"></span>
                    </span>
                </div>
            </div>
        </x-feature-row>

        </div>
    </div>
</section>
