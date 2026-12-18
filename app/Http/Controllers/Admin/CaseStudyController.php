<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CaseStudy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CaseStudyController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');

        $caseStudies = CaseStudy::query()
            ->when($search !== '', fn ($q) => $q->where(function ($sub) use ($search) {
                $sub->where('title', 'like', "%{$search}%")
                    ->orWhere('badge', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            }))
            ->when($status === 'active', fn ($q) => $q->where('is_active', true))
            ->when($status === 'inactive', fn ($q) => $q->where('is_active', false))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(20)
            ->withQueryString();

        $stats = [
            'total' => CaseStudy::count(),
            'active' => CaseStudy::where('is_active', true)->count(),
            'inactive' => CaseStudy::where('is_active', false)->count(),
        ];

        return view('admin.case-studies.index', compact('caseStudies', 'stats', 'search', 'status'));
    }

    public function create(): View
    {
        return view('admin.case-studies.form', [
            'caseStudy' => new CaseStudy([
                'sections' => [['heading' => '', 'body' => '']],
                'workflows' => [['label' => '', 'description' => '']],
                'faqs' => [['q' => '', 'a' => '']],
                'cta_title' => 'Automate Your Business at Scale',
                'faq_heading' => 'Frequently Asked Questions',
                'faq_box_title' => 'Need a custom workflow?',
                'sort_order' => CaseStudy::count() + 1,
                'is_active' => true,
            ]),
            'mode' => 'create',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateCaseStudy($request);

        if ($request->hasFile('hero_image_file')) {
            $data['hero_image'] = $request->file('hero_image_file')->store('case-studies', 'public');
        }

        $caseStudy = CaseStudy::create($data);

        return redirect()
            ->route('admin.case-studies.edit', $caseStudy)
            ->with('status', 'Case Study created successfully.');
    }

    public function edit(CaseStudy $caseStudy): View
    {
        return view('admin.case-studies.form', [
            'caseStudy' => $caseStudy,
            'mode' => 'edit',
        ]);
    }

    public function update(Request $request, CaseStudy $caseStudy): RedirectResponse
    {
        $data = $this->validateCaseStudy($request, $caseStudy);

        if ($request->hasFile('hero_image_file')) {
            if ($caseStudy->hero_image && ! str_starts_with($caseStudy->hero_image, 'assets/')) {
                Storage::disk('public')->delete($caseStudy->hero_image);
            }
            $data['hero_image'] = $request->file('hero_image_file')->store('case-studies', 'public');
        }

        $caseStudy->update($data);

        return redirect()
            ->route('admin.case-studies.edit', $caseStudy)
            ->with('status', 'Case Study updated successfully.');
    }

    public function destroy(CaseStudy $caseStudy): RedirectResponse
    {
        if ($caseStudy->hero_image && ! str_starts_with($caseStudy->hero_image, 'assets/')) {
            Storage::disk('public')->delete($caseStudy->hero_image);
        }

        $caseStudy->delete();

        return redirect()
            ->route('admin.case-studies.index')
            ->with('status', 'Case Study deleted.');
    }

    public function toggleActive(CaseStudy $caseStudy): RedirectResponse
    {
        $caseStudy->update(['is_active' => ! $caseStudy->is_active]);

        return back()->with('status', $caseStudy->is_active ? 'Case Study activated.' : 'Case Study hidden.');
    }

    private function validateCaseStudy(Request $request, ?CaseStudy $caseStudy = null): array
    {
        $validated = $request->validate([
            'badge' => ['required', 'string', 'max:80'],
            'slug' => [
                'nullable',
                'string',
                'max:150',
                Rule::unique('case_studies', 'slug')->ignore($caseStudy?->id),
            ],
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['required', 'string', 'max:1000'],
            'intro' => ['nullable', 'string'],
            'content' => ['nullable', 'string'],
            'workflows_heading' => ['nullable', 'string', 'max:255'],
            'workflows_intro' => ['nullable', 'string', 'max:500'],
            'cta_title' => ['required', 'string', 'max:255'],
            'cta_description' => ['nullable', 'string', 'max:500'],
            'faq_heading' => ['required', 'string', 'max:255'],
            'faq_subtitle' => ['nullable', 'string', 'max:500'],
            'faq_box_title' => ['required', 'string', 'max:255'],
            'faq_box_desc' => ['nullable', 'string', 'max:500'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'focus_keyword' => ['nullable', 'string', 'max:150'],
            'meta_keywords' => ['nullable', 'string', 'max:255'],
            'canonical_url' => ['nullable', 'string', 'max:255'],
            'robots' => ['nullable', 'string', 'max:50'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'hero_image_file' => ['nullable', 'image', 'max:4096'],
        ]);

        $validated['robots'] = $validated['robots'] ?: 'index, follow';

        $slug = trim((string) ($validated['slug'] ?? ''));
        $validated['slug'] = $slug !== '' ? Str::slug($slug) : Str::slug($validated['badge']);

        $faqQs = $request->input('faq_questions', []);
        $faqAs = $request->input('faq_answers', []);
        $faqs = [];
        foreach ($faqQs as $i => $q) {
            $q = trim((string) $q);
            $a = trim((string) ($faqAs[$i] ?? ''));
            if ($q !== '' || $a !== '') {
                $faqs[] = ['q' => $q, 'a' => $a];
            }
        }

        $validated['faqs'] = $faqs;
        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }
}
