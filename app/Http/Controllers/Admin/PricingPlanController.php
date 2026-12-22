<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MetaConversationRate;
use App\Models\PricingPlan;
use App\Models\SiteSetting;
use App\Services\PricingApiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PricingPlanController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $billing = (string) $request->query('billing', '');
        $forceRefresh = $request->boolean('refresh');

        $settings = SiteSetting::current();
        $pricingApiUrl = $settings->pricing_api_url ?: PricingApiService::DEFAULT_URL;
        $resolved = PricingApiService::resolve($forceRefresh);

        $allPlans = $resolved['plans'];
        $stats = [
            'total' => $allPlans->count(),
            'annual' => $allPlans->where('billing_cycle', 'annual')->count(),
            'monthly' => $allPlans->where('billing_cycle', 'monthly')->count(),
        ];

        $plans = $allPlans
            ->when($billing !== '' && in_array($billing, ['annual', 'monthly'], true), fn ($col) => $col->where('billing_cycle', $billing))
            ->when($search !== '', fn ($col) => $col->filter(function ($plan) use ($search) {
                $needle = mb_strtolower($search);

                return str_contains(mb_strtolower((string) $plan->name), $needle)
                    || str_contains(mb_strtolower((string) $plan->description), $needle);
            }))
            ->values();

        $metaRates = $resolved['metaRates'];
        $apiError = $resolved['apiError'];

        return view('admin.pricing-plans.index', compact('plans', 'stats', 'search', 'billing', 'metaRates', 'pricingApiUrl', 'apiError'));
    }

    public function updateSource(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'pricing_api_url' => ['required', 'url', 'max:500'],
        ]);

        $settings = SiteSetting::current();
        $settings->update([
            'pricing_source' => 'api',
            'pricing_api_url' => trim($validated['pricing_api_url']),
        ]);

        SiteSetting::flushCache();
        $fetched = PricingApiService::fetchFromApi($validated['pricing_api_url'], true);

        if ($fetched === null) {
            return back()->with('status', 'API URL saved, but could not reach API right now.');
        }

        return back()->with('status', 'Pricing synced from API (' . $fetched['plans']->count() . ' plans loaded).');
    }

    public function updateMetaRates(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['required', 'string', 'max:255'],
            'authentication_rate' => ['required', 'string', 'max:30'],
            'utility_rate' => ['required', 'string', 'max:30'],
            'marketing_rate' => ['required', 'string', 'max:30'],
        ]);

        MetaConversationRate::current()->update($data);

        return back()->with('status', 'Meta conversation rates updated.');
    }

    public function create(): View
    {
        return view('admin.pricing-plans.form', [
            'plan' => new PricingPlan([
                'billing_cycle' => 'annual',
                'period' => '/ year',
                'gst_note' => '+ 18% GST applicable',
                'cta_text' => 'Get it now',
                'features' => [],
                'sort_order' => PricingPlan::count() + 1,
                'is_active' => true,
            ]),
            'mode' => 'create',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatePlan($request);
        $plan = PricingPlan::create($data);

        return redirect()
            ->route('admin.pricing-plans.edit', $plan)
            ->with('status', 'Pricing plan created successfully.');
    }

    public function edit(PricingPlan $pricingPlan): View
    {
        return view('admin.pricing-plans.form', [
            'plan' => $pricingPlan,
            'mode' => 'edit',
        ]);
    }

    public function update(Request $request, PricingPlan $pricingPlan): RedirectResponse
    {
        $data = $this->validatePlan($request);
        $pricingPlan->update($data);

        return redirect()
            ->route('admin.pricing-plans.edit', $pricingPlan)
            ->with('status', 'Pricing plan updated successfully.');
    }

    public function destroy(PricingPlan $pricingPlan): RedirectResponse
    {
        $pricingPlan->delete();

        return redirect()
            ->route('admin.pricing-plans.index')
            ->with('status', 'Pricing plan deleted.');
    }

    public function toggleActive(PricingPlan $pricingPlan): RedirectResponse
    {
        $pricingPlan->update(['is_active' => ! $pricingPlan->is_active]);

        return back()->with('status', $pricingPlan->is_active ? 'Plan activated.' : 'Plan hidden.');
    }

    private function validatePlan(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'billing_cycle' => ['required', 'in:annual,monthly'],
            'price' => ['required', 'string', 'max:50'],
            'period' => ['required', 'string', 'max:50'],
            'gst_note' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:1000'],
            'features_text' => ['required', 'string'],
            'cta_text' => ['required', 'string', 'max:80'],
            'cta_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ]);

        $features = collect(preg_split('/\r\n|\r|\n/', $validated['features_text']))
            ->map(fn ($line) => trim((string) $line))
            ->filter()
            ->values()
            ->all();

        unset($validated['features_text']);

        return array_merge($validated, [
            'features' => $features,
            'is_recommended' => $request->boolean('is_recommended'),
            'is_active' => $request->boolean('is_active'),
        ]);
    }
}
