<?php

use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\CaseStudyController as AdminCaseStudyController;
use App\Http\Controllers\Admin\ContactInquiryController as AdminContactInquiryController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\FaqController as AdminFaqController;
use App\Http\Controllers\Admin\IndustryController as AdminIndustryController;
use App\Http\Controllers\Admin\PageSeoController as AdminPageSeoController;
use App\Http\Controllers\Admin\PricingPlanController as AdminPricingPlanController;
use App\Http\Controllers\Admin\PromotionalPopupController as AdminPromotionalPopupController;
use App\Http\Controllers\Admin\SiteNotificationController as AdminSiteNotificationController;
use App\Http\Controllers\Admin\SiteSettingController as AdminSiteSettingController;
use App\Http\Controllers\Admin\SiteVisitController as AdminSiteVisitController;
use App\Http\Controllers\Admin\TestimonialController as AdminTestimonialController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CaseStudyController;
use App\Http\Middleware\EnsureUserIsAdmin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/guides', function () {
    return view('guides');
})->name('guides.show');

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
Route::get('/case-studies/{slug}', [CaseStudyController::class, 'show'])->name('case-studies.show');

Route::get('/sitemap.xml', function () {
    $urls = collect();
    $seen = [];

    $pushUrl = function (string $loc, ?string $lastmod = null, string $changefreq = 'weekly', float $priority = 0.8) use (&$urls, &$seen) {
        if (isset($seen[$loc])) {
            return;
        }
        $seen[$loc] = true;
        $urls->push(compact('loc', 'lastmod', 'changefreq', 'priority'));
    };

    // 1. All active Page SEO URLs (including newly added URL paths)
    \App\Models\PageSeo::active()
        ->where('include_in_sitemap', true)
        ->where(function ($q) {
            $q->whereNull('robots')->orWhere('robots', 'not like', 'noindex%');
        })
        ->orderByDesc('sitemap_priority')
        ->get()
        ->each(function ($page) use ($pushUrl) {
            $pushUrl(
                $page->canonical_url ?: $page->full_url,
                $page->updated_at?->toAtomString(),
                $page->url_path === '/' ? 'daily' : 'weekly',
                (float) ($page->sitemap_priority ?: 0.8)
            );
        });

    // 2. Published Blog Posts
    \App\Models\Blog::published()
        ->where(function ($q) {
            $q->whereNull('robots')->orWhere('robots', 'not like', 'noindex%');
        })
        ->orderByDesc('updated_at')
        ->get()
        ->each(function ($blog) use ($pushUrl) {
            $pushUrl($blog->effective_canonical_url, $blog->updated_at?->toAtomString(), 'monthly', 0.9);
        });

    // 3. Active Case Studies
    \App\Models\CaseStudy::active()
        ->where(function ($q) {
            $q->whereNull('robots')->orWhere('robots', 'not like', 'noindex%');
        })
        ->orderBy('sort_order')
        ->get()
        ->each(function ($cs) use ($pushUrl) {
            $pushUrl($cs->canonical_url ?: route('case-studies.show', $cs->slug), $cs->updated_at?->toAtomString(), 'monthly', 0.8);
        });

    // 4. Active Events
    \App\Models\Event::active()
        ->where(function ($q) {
            $q->whereNull('robots')->orWhere('robots', 'not like', 'noindex%');
        })
        ->orderByDesc('event_date')
        ->get()
        ->each(function ($event) use ($pushUrl) {
            $pushUrl($event->canonical_url ?: route('events.detail', $event->slug), $event->updated_at?->toAtomString(), 'monthly', 0.7);
        });

    return response()
        ->view('sitemap', ['urls' => $urls])
        ->header('Content-Type', 'application/xml');
})->name('sitemap');

Route::get('/llms.txt', function () {
    $settings = \App\Models\SiteSetting::current();
    $pages = \App\Models\PageSeo::active()->orderBy('group_name')->orderBy('page_name')->get()->groupBy('group_name');
    $blogs = \App\Models\Blog::published()->orderByDesc('published_at')->limit(10)->get();
    $caseStudies = \App\Models\CaseStudy::active()->orderBy('sort_order')->get();
    $events = \App\Models\Event::active()->orderByDesc('event_date')->limit(10)->get();
    $faqs = \App\Models\Faq::active()->orderBy('sort_order')->limit(15)->get();

    $lines = [
        '# 247Marketing',
        '',
        '> Official WhatsApp Business API & AI Automation platform by Webtual Technologies Pvt. Ltd. Zero markup on Meta conversation rates, bulk campaigns, no-code Flow Maker, AI Chatbot, multi-agent shared inbox, and live analytics.',
        '',
        '## Contact',
        '- Website: ' . url('/'),
        '- Email: ' . ($settings->support_email ?: 'support@24x7marketing.in'),
        '- Phone: ' . ($settings->phone_number ?: ''),
        '- Address: ' . ($settings->address ?: ''),
        '',
    ];

    foreach ($pages as $group => $groupPages) {
        $lines[] = "## {$group}";
        foreach ($groupPages as $p) {
            $desc = $p->meta_description ? ': ' . $p->meta_description : '';
            $lines[] = "- [{$p->page_name}]({$p->full_url}){$desc}";
        }
        $lines[] = '';
    }

    if ($caseStudies->isNotEmpty()) {
        $lines[] = '## Case Studies';
        foreach ($caseStudies as $cs) {
            $lines[] = "- [{$cs->title}](" . route('case-studies.show', $cs->slug) . "): {$cs->subtitle}";
        }
        $lines[] = '';
    }

    if ($blogs->isNotEmpty()) {
        $lines[] = '## Recent Blog Articles';
        foreach ($blogs as $b) {
            $lines[] = "- [{$b->title}](" . route('blog.show', $b->slug) . ')';
        }
        $lines[] = '';
    }

    if ($events->isNotEmpty()) {
        $lines[] = '## Events';
        foreach ($events as $ev) {
            $lines[] = "- [{$ev->title}](" . route('events.detail', $ev->slug) . ") — {$ev->event_date->format('F d, Y')}";
        }
        $lines[] = '';
    }

    if ($faqs->isNotEmpty()) {
        $lines[] = '## Frequently Asked Questions';
        foreach ($faqs as $faq) {
            $lines[] = "### {$faq->question}";
            $lines[] = trim(strip_tags($faq->answer));
            $lines[] = '';
        }
    }

    return response(implode("\n", $lines), 200)
        ->header('Content-Type', 'text/plain; charset=UTF-8');
})->name('llms.txt');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');

    Route::middleware(EnsureUserIsAdmin::class)->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::get('/', fn () => view('admin.dashboard'))->name('dashboard');
        Route::resource('blogs', AdminBlogController::class)->except(['show']);
        Route::patch('blogs/{blog}/toggle-publish', [AdminBlogController::class, 'togglePublish'])->name('blogs.toggle-publish');
        Route::post('blogs/upload-image', [AdminBlogController::class, 'uploadImage'])->name('blogs.upload-image');

        Route::resource('industries', AdminIndustryController::class)->except(['show']);
        Route::patch('industries/{industry}/toggle-active', [AdminIndustryController::class, 'toggleActive'])->name('industries.toggle-active');

        Route::resource('testimonials', AdminTestimonialController::class)->except(['show']);
        Route::patch('testimonials/{testimonial}/toggle-active', [AdminTestimonialController::class, 'toggleActive'])->name('testimonials.toggle-active');

        Route::get('pricing-plans', [AdminPricingPlanController::class, 'index'])->name('pricing-plans.index');
        Route::put('pricing-plans/source', [AdminPricingPlanController::class, 'updateSource'])->name('pricing-plans.source.update');

        Route::get('inquiries', [AdminContactInquiryController::class, 'index'])->name('inquiries.index');
        Route::patch('inquiries/{inquiry}/status', [AdminContactInquiryController::class, 'updateStatus'])->name('inquiries.status');
        Route::delete('inquiries/{inquiry}', [AdminContactInquiryController::class, 'destroy'])->name('inquiries.destroy');

        Route::get('site-notification', [AdminSiteNotificationController::class, 'edit'])->name('site-notification.edit');
        Route::put('site-notification', [AdminSiteNotificationController::class, 'update'])->name('site-notification.update');

        Route::get('promo-popup', [AdminPromotionalPopupController::class, 'edit'])->name('promo-popup.edit');
        Route::put('promo-popup', [AdminPromotionalPopupController::class, 'update'])->name('promo-popup.update');

        Route::get('general-settings', [AdminSiteSettingController::class, 'edit'])->name('general-settings.edit');
        Route::put('general-settings', [AdminSiteSettingController::class, 'update'])->name('general-settings.update');

        Route::get('crm-webhook', [\App\Http\Controllers\Admin\CrmWebhookController::class, 'edit'])->name('crm-webhook.edit');
        Route::put('crm-webhook', [\App\Http\Controllers\Admin\CrmWebhookController::class, 'update'])->name('crm-webhook.update');
        Route::post('crm-webhook/test', [\App\Http\Controllers\Admin\CrmWebhookController::class, 'test'])->name('crm-webhook.test');

        Route::resource('page-seos', AdminPageSeoController::class)->except(['show']);
        Route::patch('page-seos/{pageSeo}/toggle-active', [AdminPageSeoController::class, 'toggleActive'])->name('page-seos.toggle-active');

        Route::resource('faqs', AdminFaqController::class)->except(['show']);
        Route::patch('faqs/{faq}/toggle-active', [AdminFaqController::class, 'toggleActive'])->name('faqs.toggle-active');
        Route::patch('faqs/{faq}/toggle-home', [AdminFaqController::class, 'toggleHome'])->name('faqs.toggle-home');

        Route::resource('case-studies', AdminCaseStudyController::class)->except(['show']);
        Route::patch('case-studies/{caseStudy}/toggle-active', [AdminCaseStudyController::class, 'toggleActive'])->name('case-studies.toggle-active');

        Route::resource('events', AdminEventController::class)->except(['show']);
        Route::patch('events/{event}/toggle-active', [AdminEventController::class, 'toggleActive'])->name('events.toggle-active');

        Route::resource('users', AdminUserController::class)->except(['show']);

        Route::get('visitors', [AdminSiteVisitController::class, 'index'])->name('visitors.index');
        Route::delete('visitors/{visit}', [AdminSiteVisitController::class, 'destroy'])->name('visitors.destroy');

        Route::post('bulk-action', [\App\Http\Controllers\Admin\BulkActionController::class, 'handle'])->name('bulk-action');

        Route::get('clear-cache', function (Request $request) {
            \Illuminate\Support\Facades\Artisan::call('optimize:clear');

            $message = 'All caches (config, routes, views, events, cache) cleared successfully.';
            $referer = (string) $request->headers->get('referer', '');

            if ($referer !== '' && str_contains($referer, '/admin')) {
                return back()->with('status', $message);
            }

            return response(
                '<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><title>Cache Cleared | 247Marketing</title>'
                . '<style>body{font-family:system-ui,-apple-system,sans-serif;background:#f4fbf7;color:#003b52;display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0;padding:16px}'
                . '.card{background:#fff;border:1px solid #d2f6e5;border-radius:16px;padding:32px;max-width:460px;text-align:center;box-shadow:0 12px 32px rgba(0,59,82,0.06)}'
                . '.badge{display:inline-flex;align-items:center;justify-content:center;width:48px;height:48px;border-radius:999px;background:#e9f8ef;color:#068245;font-size:24px;margin-bottom:14px}'
                . 'h1{font-size:22px;margin:0 0 8px}p{font-size:14px;color:#2e5e71;margin:0 0 22px;line-height:1.6}'
                . 'a{display:inline-block;background:#068245;color:#fff;text-decoration:none;padding:10px 20px;border-radius:10px;font-size:13.5px;font-weight:600}'
                . 'a:hover{background:#056d39}</style></head><body>'
                . '<div class="card"><div class="badge">&#10003;</div><h1>Cache Cleared!</h1><p>' . e($message) . '</p>'
                . '<a href="' . e(route('admin.dashboard')) . '">&larr; Back to Admin Dashboard</a></div></body></html>',
                200
            )->header('Content-Type', 'text/html; charset=UTF-8');
        })->name('cache.clear');
    });
});

Route::get('/guides/whatsapp-business-api-pricing-india', function () {
    return view('guides.whatsapp-business-api-pricing-india');
})->name('guides.pricing');

Route::get('/guides/how-to-set-up-whatsapp-business-api', function () {
    return view('guides.how-to-set-up-whatsapp-business-api');
})->name('guides.setup');

Route::get('/guides/whatsapp-business-app-vs-api', function () {
    return view('guides.whatsapp-business-app-vs-api');
})->name('guides.app-vs-api');

Route::get('/guides/whatsapp-cloud-api-vs-on-premise-api', function () {
    return view('guides.whatsapp-cloud-api-vs-on-premise-api');
})->name('guides.cloud-vs-onpremise');

Route::get('/guides/why-whatsapp-message-templates-get-rejected', function () {
    return view('guides.why-whatsapp-message-templates-get-rejected');
})->name('guides.template-rejection');

Route::get('/guides/whatsapp-messaging-india-dpdp-act', function () {
    return view('guides.whatsapp-messaging-india-dpdp-act');
})->name('guides.dpdp');

Route::get('/tools/link-generator', function () {
    return view('tools.link-generator');
})->name('tools.link-generator');

Route::get('/tools/qr-code-generator', function () {
    return view('tools.qr-code-generator');
})->name('tools.qr-code-generator');

Route::get('/tools/bulk-link-generator', function () {
    return view('tools.bulk-link-generator');
})->name('tools.bulk-link-generator');

Route::get('/tools/button-generator', function () {
    return view('tools.button-generator');
})->name('tools.button-generator');

Route::get('/solutions/education', function () {
    return view('solutions.education');
})->name('solutions.education');

Route::get('/solutions/retail', function () {
    return view('solutions.retail');
})->name('solutions.retail');

Route::get('/solutions/real-estate', function () {
    return view('solutions.real-estate');
})->name('solutions.real-estate');

Route::get('/solutions/travel', function () {
    return view('solutions.travel');
})->name('solutions.travel');

Route::get('/products/official-whatsapp-api', function () {
    return view('products.official-whatsapp-api');
})->name('products.official-whatsapp-api');

Route::get('/products/flow-maker', function () {
    return view('products.flow-maker');
})->name('products.flow-maker');

Route::get('/products/analytics-dashboard', function () {
    return view('products.analytics-dashboard');
})->name('products.analytics-dashboard');

Route::get('/products/multi-agent-inbox', function () {
    return view('products.multi-agent-inbox');
})->name('products.multi-agent-inbox');

Route::get('/products/ai-chatbot', function () {
    return view('products.ai-chatbot');
})->name('products.ai-chatbot');

Route::get('/products/lead-capture', function () {
    return view('products.lead-capture');
})->name('products.lead-capture');

Route::get('/products/whatsapp-automation', function () {
    return view('products.whatsapp-automation');
})->name('products.whatsapp-automation');

Route::get('/products/bulk-messaging', function () {
    return view('products.bulk-messaging');
})->name('products.bulk-messaging');

Route::get('/products/email-automation', function () {
    return view('products.email-automation');
})->name('products.email-automation');

Route::get('/products/voice-automation', function () {
    return view('products.voice-automation');
})->name('products.voice-automation');

Route::get('/docs', function () {
    return view('docs');
})->name('docs.show');

Route::get('/why-247', function () {
    return view('why-247');
})->name('why247.show');

Route::get('/templates', function () {
    return view('templates');
})->name('templates.show');

Route::get('/use-cases', function () {
    return view('use-cases');
})->name('use-cases.show');

Route::get('/events', function () {
    return view('events');
})->name('events.show');

Route::get('/events/{slug}', function (string $slug) {
    $event = \App\Models\Event::active()->where('slug', $slug)->firstOrFail();

    return view('events.show', compact('event'));
})->name('events.detail');

Route::get('/brand-kit', function () {
    return view('brand-kit');
})->name('brand-kit.show');

Route::get('/glossary', function () {
    return view('glossary');
})->name('glossary.show');

Route::get('/about-us', function () {
    return view('about');
})->name('about.show');

Route::get('/pricing', function () {
    return view('pricing');
})->name('pricing.show');

Route::get('/terms-and-conditions', function () {
    return view('terms-and-conditions');
})->name('terms.show');

Route::get('/refund-policy', function () {
    return view('refund-policy');
})->name('refund.show');

Route::get('/privacy-policy', function () {
    return view('privacy-policy');
})->name('privacy.show');

Route::get('/help-center', function () {
    return view('help-center');
})->name('help.show');

Route::get('/faqs', function () {
    return view('faqs');
})->name('faqs.show');

Route::get('/contact', function () {
    return view('contact');
})->name('contact.show');

Route::post('/contact', function (Request $request) {
    // Silent honeypot trap for automated spam bots
    if (filled($request->input('website_url'))) {
        return back()->with('contact_success', 'Thank you! Our team will reach out within one business day.');
    }

    $validated = $request->validate([
        'topic' => ['nullable', 'string', 'max:100'],
        'name' => ['required', 'string', 'max:120'],
        'phone' => ['required', 'string', 'max:30'],
        'email' => ['nullable', 'email', 'max:150'],
        'message' => ['nullable', 'string', 'max:2000'],
        'captcha_answer' => ['required', 'integer'],
    ]);

    if (! \App\Support\FormCaptcha::verify('contact', $validated['captcha_answer'])) {
        return back()
            ->withInput()
            ->withErrors(['captcha_answer' => 'Incorrect security answer. Please solve the new math question and try again.']);
    }

    $inquiry = \App\Models\ContactInquiry::create([
        'topic' => $validated['topic'] ?? null,
        'name' => $validated['name'],
        'phone' => $validated['phone'],
        'email' => $validated['email'] ?? null,
        'message' => $validated['message'] ?? null,
        'status' => 'new',
        'ip_address' => $request->ip(),
    ]);

    \App\Services\CrmWebhookService::send($inquiry, 'Contact Form');

    return back()->with('contact_success', 'Thank you, ' . $validated['name'] . '! Our team will reach out within one business day.');
})->middleware('throttle:5,1')->name('contact.submit');

Route::post('/promo-popup/submit', function (Request $request) {
    // Silent honeypot trap for automated spam bots
    if (filled($request->input('website_url'))) {
        return response()->json(['ok' => true]);
    }

    $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
        'name' => ['required', 'string', 'max:120'],
        'phone' => ['required', 'string', 'max:30'],
        'message' => ['nullable', 'string', 'max:2000'],
        'captcha_answer' => ['required', 'integer'],
    ]);

    if ($validator->fails()) {
        return response()->json([
            'message' => $validator->errors()->first(),
            'errors' => $validator->errors(),
            'captcha_question' => \App\Support\FormCaptcha::challenge('promo')['question'],
        ], 422);
    }

    $validated = $validator->validated();

    if (! \App\Support\FormCaptcha::verify('promo', $validated['captcha_answer'])) {
        return response()->json([
            'message' => 'Incorrect security answer. Please solve the new math question.',
            'captcha_question' => \App\Support\FormCaptcha::challenge('promo')['question'],
        ], 422);
    }

    $inquiry = \App\Models\ContactInquiry::create([
        'topic' => 'Promo Popup',
        'name' => $validated['name'],
        'phone' => $validated['phone'],
        'message' => $validated['message'] ?? null,
        'status' => 'new',
        'ip_address' => $request->ip(),
    ]);

    \App\Services\CrmWebhookService::send($inquiry, 'Promo Popup');

    return response()->json(['ok' => true]);
})->middleware('throttle:5,1')->name('promo-popup.submit');

Route::post('/track-visit', function (Request $request) {
    $ua = $request->userAgent();
    $ip = $request->ip();

    // Ignore owner/internal IPs completely
    if (\App\Models\SiteVisit::isExcludedIp($ip)) {
        return response()->json(['tracked' => false, 'reason' => 'excluded_ip'], 204);
    }

    // Strict bot, crawler, AI-bot, prefetch, and headless browser filtering
    if (\App\Models\SiteVisit::isBotRequest($request)) {
        return response()->json(['tracked' => false, 'reason' => 'bot'], 204);
    }

    $path = '/' . ltrim((string) $request->input('path', '/'), '/');
    if (str_starts_with($path, '/admin')) {
        return response()->json(['tracked' => false], 204);
    }

    $today = now()->toDateString();
    $visitorHash = hash('sha256', ($ip ?? '0.0.0.0') . '|' . $ua . '|' . $today);
    $limitedPath = \Illuminate\Support\Str::limit($path, 255, '');

    // Keep 1 row per user per page per day, incrementing visit_count on repeat visits
    $existing = \App\Models\SiteVisit::where('visit_date', $today)
        ->where('visitor_hash', $visitorHash)
        ->where('path', $limitedPath)
        ->first();

    if ($existing) {
        $existing->increment('visit_count');
        $existing->touch();

        return response()->json(['tracked' => false, 'repeat' => true, 'visit_count' => $existing->visit_count]);
    }

    $location = \App\Models\SiteVisit::lookupLocation($ip);

    \App\Models\SiteVisit::create([
        'visit_date' => $today,
        'visitor_hash' => $visitorHash,
        'ip_address' => $ip,
        'country' => $location['country'],
        'city' => $location['city'],
        'path' => $limitedPath,
        'referrer' => \Illuminate\Support\Str::limit((string) $request->input('referrer', ''), 255, '') ?: null,
        'device_type' => \App\Models\SiteVisit::detectDevice($ua),
        'visit_count' => 1,
    ]);

    return response()->json(['tracked' => true]);
})->middleware('throttle:60,1')->name('track.visit');
