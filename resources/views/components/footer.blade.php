<footer id="footer" class="bg-[#1e8248] text-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-10">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-[300px_repeat(3,minmax(0,1fr))] gap-10 pb-12 border-b border-white/18">
            <!-- Brand & Direct Contact -->
            <div>
                <a href="{{ url('/') }}" class="inline-flex items-center" aria-label="247Marketing Home">
                    <img src="{{ asset('assets/247marketing-light.svg') }}" alt="24x7 Marketing" class="h-8.5 w-auto object-contain">
                </a>

                <p class="mt-4 text-[14px] leading-5.5 text-white/84">
                    Official WhatsApp Business API &amp; AI automation platform by Webtual Technologies Pvt. Ltd.
                </p>

                @php
                    $footerSettings = \App\Models\SiteSetting::current();
                @endphp
                <div class="mt-5 flex flex-col gap-2 text-[13.5px] font-semibold">
                    <a href="mailto:{{ $footerSettings->support_email }}" class="hover:underline">{{ $footerSettings->support_email }}</a>
                    <a href="{{ $footerSettings->phone_href }}" class="hover:underline">{{ $footerSettings->phone_number }}</a>
                </div>

                <div class="mt-7">
                    <p class="text-[13px] font-bold text-white/90">Trusted platforms</p>
                    <div class="mt-3 flex items-center gap-4">
                        <img src="{{ asset('assets/figma/6acb4555-b533-48be-9190-54eac5bec6ec.png') }}" alt="Meta Business Partner" class="h-14 w-auto object-contain">
                        <img src="{{ asset('assets/figma/f1b68e7d-0cf4-4ca7-b3ad-336e87e38d01.png') }}" alt="GDPR Certified" class="h-17 w-auto object-contain">
                    </div>
                </div>
            </div>

            <!-- Products -->
            <div>
                <h3 class="text-[14.5px] font-bold leading-5.5 text-white">Products</h3>
                <ul class="mt-4 flex flex-col gap-3 text-[14px] leading-5.25 text-white/82">
                    <li><a href="{{ route('products.official-whatsapp-api') }}" class="hover:text-white transition-colors">Official WhatsApp API</a></li>
                    <li><a href="{{ route('products.flow-maker') }}" class="hover:text-white transition-colors">Flow Maker</a></li>
                    <li><a href="{{ route('products.analytics-dashboard') }}" class="hover:text-white transition-colors">Analytics Dashboard</a></li>
                    <li><a href="{{ route('products.lead-capture') }}" class="hover:text-white transition-colors">Lead Capture</a></li>
                    <li><a href="{{ route('products.bulk-messaging') }}" class="hover:text-white transition-colors">Bulk Messaging</a></li>
                    <li><a href="{{ route('products.voice-automation') }}" class="hover:text-white transition-colors">Voice Automation</a></li>
                    <li><a href="{{ route('products.multi-agent-inbox') }}" class="hover:text-white transition-colors">Multi-Agent Inbox</a></li>
                    <li><a href="{{ route('products.email-automation') }}" class="hover:text-white transition-colors">Email Automation</a></li>
                    <li><a href="{{ route('products.ai-chatbot') }}" class="hover:text-white transition-colors">AI Chatbot</a></li>
                    <li><a href="{{ route('products.whatsapp-automation') }}" class="hover:text-white transition-colors">WhatsApp Automation</a></li>
                </ul>
            </div>

            <!-- Resources -->
            <div>
                <h3 class="text-[14.5px] font-bold leading-5.5 text-white">Resources</h3>
                <ul class="mt-4 flex flex-col gap-3 text-[14px] leading-5.25 text-white/82">
                    <li><a href="{{ route('docs.show') }}" class="hover:text-white transition-colors">Docs</a></li>
                    <li><a href="{{ route('guides.show') }}" class="hover:text-white transition-colors">Guides</a></li>
                    <li><a href="{{ route('why247.show') }}" class="hover:text-white transition-colors">Why 24x7</a></li>
                    <li><a href="{{ route('events.show') }}" class="hover:text-white transition-colors">Events</a></li>
                    <li><a href="{{ route('use-cases.show') }}" class="hover:text-white transition-colors">Use Cases</a></li>
                    <li><a href="{{ route('glossary.show') }}" class="hover:text-white transition-colors">Glossary</a></li>
                    <li><a href="{{ route('templates.show') }}" class="hover:text-white transition-colors">Templates</a></li>
                    <li><a href="{{ route('brand-kit.show') }}" class="hover:text-white transition-colors">Brand Kit</a></li>
                </ul>
            </div>

            <!-- Company -->
            <div>
                <h3 class="text-[14.5px] font-bold leading-5.5 text-white">Company</h3>
                <ul class="mt-4 flex flex-col gap-3 text-[14px] leading-5.25 text-white/82">
                    <li><a href="{{ route('about.show') }}" class="hover:text-white transition-colors">About Us</a></li>
                    <li><a href="{{ route('contact.show') }}" class="hover:text-white transition-colors">Contact Us</a></li>
                    <li><a href="{{ route('blog.index') }}" class="hover:text-white transition-colors">Blog</a></li>
                    <li><a href="{{ route('faqs.show') }}" class="hover:text-white transition-colors">FAQs</a></li>
                    <li><a href="{{ route('pricing.show') }}" class="hover:text-white transition-colors">Pricing</a></li>
                    <li><a href="{{ route('terms.show') }}" class="hover:text-white transition-colors">Terms &amp; Conditions</a></li>
                    <li><a href="{{ route('privacy.show') }}" class="hover:text-white transition-colors">Privacy Policy</a></li>
                    <li><a href="{{ route('refund.show') }}" class="hover:text-white transition-colors">Refund Policy</a></li>
                </ul>
            </div>
        </div>

        <!-- Bottom Bar -->
        <div class="pt-7 flex flex-col sm:flex-row items-center justify-between gap-4">
            <p class="text-[13.5px] font-medium text-white/84 text-center sm:text-left">
                © 2026 24x7Marketing. All rights reserved. A Product Of : <strong class="font-bold text-white">Webtual Technologies.</strong>
            </p>

            <div class="flex items-center gap-4">
                <a href="{{ $footerSettings->google_play_url ?: '#footer' }}" @if($footerSettings->google_play_url) target="_blank" rel="noopener noreferrer" @endif class="border-r border-white/22 pr-4 text-[13px] font-bold text-white hover:underline">
                    Get it on Google Play
                </a>
                <div class="flex items-center gap-2.5">
                    <a href="{{ $footerSettings->facebook_url ?: '#footer' }}" @if($footerSettings->facebook_url) target="_blank" rel="noopener noreferrer" @endif aria-label="Facebook" class="flex size-8 items-center justify-center rounded-[7px] border border-white/24 hover:bg-white/10 transition-colors">
                        <img src="{{ asset('assets/figma/9b523d65-d7ad-45d8-bf92-daa503108a79.svg') }}" alt="Facebook" class="size-3.75">
                    </a>
                    <a href="{{ $footerSettings->youtube_url ?: '#footer' }}" @if($footerSettings->youtube_url) target="_blank" rel="noopener noreferrer" @endif aria-label="YouTube" class="flex size-8 items-center justify-center rounded-[7px] border border-white/24 hover:bg-white/10 transition-colors">
                        <img src="{{ asset('assets/figma/7396273f-4f35-471a-a1cf-959e8b30c453.svg') }}" alt="YouTube" class="size-3.75">
                    </a>
                    <a href="{{ $footerSettings->instagram_url ?: '#footer' }}" @if($footerSettings->instagram_url) target="_blank" rel="noopener noreferrer" @endif aria-label="Instagram" class="flex size-8 items-center justify-center rounded-[7px] border border-white/24 hover:bg-white/10 transition-colors">
                        <img src="{{ asset('assets/figma/cbe44646-b53d-48a1-972e-145775e1b56d.svg') }}" alt="Instagram" class="size-3.75">
                    </a>
                </div>
            </div>
        </div>
    </div>
</footer>
