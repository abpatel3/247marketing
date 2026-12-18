<?php

use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\CaseStudyController as AdminCaseStudyController;
use App\Http\Controllers\Admin\ContactInquiryController as AdminContactInquiryController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\FaqController as AdminFaqController;
use App\Http\Controllers\Admin\IndustryController as AdminIndustryController;
use App\Http\Controllers\Admin\PricingPlanController as AdminPricingPlanController;
use App\Http\Controllers\Admin\PromotionalPopupController as AdminPromotionalPopupController;
use App\Http\Controllers\Admin\SiteNotificationController as AdminSiteNotificationController;
use App\Http\Controllers\Admin\SiteSettingController as AdminSiteSettingController;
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
    $blogs = \App\Models\Blog::published()
        ->where('robots', 'not like', 'noindex%')
        ->orderByDesc('updated_at')
        ->get();

    $staticUrls = [
        route('home'),
        route('blog.index'),
        route('guides.show'),
        route('pricing.show'),
        route('about.show'),
        route('contact.show'),
        route('faqs.show'),
        route('help.show'),
        route('use-cases.show'),
    ];

    \App\Models\CaseStudy::active()
        ->where(function ($q) {
            $q->whereNull('robots')->orWhere('robots', 'not like', 'noindex%');
        })
        ->orderBy('sort_order')
        ->pluck('slug')
        ->each(function ($slug) use (&$staticUrls) {
            $staticUrls[] = route('case-studies.show', $slug);
        });

    return response()
        ->view('sitemap', ['staticUrls' => $staticUrls, 'blogs' => $blogs])
        ->header('Content-Type', 'application/xml');
})->name('sitemap');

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

        Route::put('pricing-plans/meta-rates', [AdminPricingPlanController::class, 'updateMetaRates'])->name('pricing-plans.meta-rates.update');
        Route::resource('pricing-plans', AdminPricingPlanController::class)->except(['show']);
        Route::patch('pricing-plans/{pricingPlan}/toggle-active', [AdminPricingPlanController::class, 'toggleActive'])->name('pricing-plans.toggle-active');

        Route::get('inquiries', [AdminContactInquiryController::class, 'index'])->name('inquiries.index');
        Route::patch('inquiries/{inquiry}/status', [AdminContactInquiryController::class, 'updateStatus'])->name('inquiries.status');
        Route::delete('inquiries/{inquiry}', [AdminContactInquiryController::class, 'destroy'])->name('inquiries.destroy');

        Route::get('site-notification', [AdminSiteNotificationController::class, 'edit'])->name('site-notification.edit');
        Route::put('site-notification', [AdminSiteNotificationController::class, 'update'])->name('site-notification.update');

        Route::get('promo-popup', [AdminPromotionalPopupController::class, 'edit'])->name('promo-popup.edit');
        Route::put('promo-popup', [AdminPromotionalPopupController::class, 'update'])->name('promo-popup.update');

        Route::get('general-settings', [AdminSiteSettingController::class, 'edit'])->name('general-settings.edit');
        Route::put('general-settings', [AdminSiteSettingController::class, 'update'])->name('general-settings.update');

        Route::resource('faqs', AdminFaqController::class)->except(['show']);
        Route::patch('faqs/{faq}/toggle-active', [AdminFaqController::class, 'toggleActive'])->name('faqs.toggle-active');
        Route::patch('faqs/{faq}/toggle-home', [AdminFaqController::class, 'toggleHome'])->name('faqs.toggle-home');

        Route::resource('case-studies', AdminCaseStudyController::class)->except(['show']);
        Route::patch('case-studies/{caseStudy}/toggle-active', [AdminCaseStudyController::class, 'toggleActive'])->name('case-studies.toggle-active');

        Route::resource('events', AdminEventController::class)->except(['show']);
        Route::patch('events/{event}/toggle-active', [AdminEventController::class, 'toggleActive'])->name('events.toggle-active');

        Route::resource('users', AdminUserController::class)->except(['show']);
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
    $validated = $request->validate([
        'topic' => ['nullable', 'string', 'max:100'],
        'name' => ['required', 'string', 'max:120'],
        'phone' => ['required', 'string', 'max:30'],
        'email' => ['nullable', 'email', 'max:150'],
        'message' => ['nullable', 'string', 'max:2000'],
    ]);

    \App\Models\ContactInquiry::create([
        'topic' => $validated['topic'] ?? null,
        'name' => $validated['name'],
        'phone' => $validated['phone'],
        'email' => $validated['email'] ?? null,
        'message' => $validated['message'] ?? null,
        'status' => 'new',
        'ip_address' => $request->ip(),
    ]);

    return back()->with('contact_success', 'Thank you, ' . $validated['name'] . '! Our team will reach out within one business day.');
})->name('contact.submit');

Route::post('/promo-popup/submit', function (Request $request) {
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:120'],
        'phone' => ['required', 'string', 'max:30'],
        'message' => ['nullable', 'string', 'max:2000'],
    ]);

    \App\Models\ContactInquiry::create([
        'topic' => 'Promo Popup',
        'name' => $validated['name'],
        'phone' => $validated['phone'],
        'message' => $validated['message'] ?? null,
        'status' => 'new',
        'ip_address' => $request->ip(),
    ]);

    return response()->json(['ok' => true]);
})->name('promo-popup.submit');

Route::post('/track-visit', function (Request $request) {
    $ua = $request->userAgent();

    // Reject bots, crawlers, and headless automation browsers
    if ($request->boolean('webdriver') || \App\Models\SiteVisit::isBotUserAgent($ua)) {
        return response()->json(['tracked' => false], 204);
    }

    $path = '/' . ltrim((string) $request->input('path', '/'), '/');
    if (str_starts_with($path, '/admin')) {
        return response()->json(['tracked' => false], 204);
    }

    $today = now()->toDateString();
    $visitorHash = hash('sha256', ($request->ip() ?? '0.0.0.0') . '|' . $ua . '|' . $today);

    \App\Models\SiteVisit::create([
        'visit_date' => $today,
        'visitor_hash' => $visitorHash,
        'path' => \Illuminate\Support\Str::limit($path, 255, ''),
        'referrer' => \Illuminate\Support\Str::limit((string) $request->input('referrer', ''), 255, '') ?: null,
        'device_type' => \App\Models\SiteVisit::detectDevice($ua),
    ]);

    return response()->json(['tracked' => true]);
})->name('track.visit');
