<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MetaConversationRate;
use App\Models\PricingPlan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PricingPlanController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $billing = (string) $request->query('billing', '');

        $plans = PricingPlan::query()
            ->when($search !== '', fn ($q) => $q->where(function ($sub) use ($search) {
                $sub->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            }))
            ->when(in_array($billing, ['annual', 'monthly'], true), fn ($q) => $q->where('billing_cycle', $billing))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(20)
            ->withQueryString();

        $stats = [
            'total' => PricingPlan::count(),
            'annual' => PricingPlan::where('billing_cycle', 'annual')->count(),
            'monthly' => PricingPlan::where('billing_cycle', 'monthly')->count(),
        ];

        $metaRates = MetaConversationRate::current();

        return view('admin.pricing-plans.index', compact('plans', 'stats', 'search', 'billing', 'metaRates'));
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
