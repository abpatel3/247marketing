<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FaqController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $filter = (string) $request->query('filter', '');

        $faqs = Faq::query()
            ->when($search !== '', fn ($q) => $q->where(function ($sub) use ($search) {
                $sub->where('question', 'like', "%{$search}%")
                    ->orWhere('answer', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            }))
            ->when($filter === 'home', fn ($q) => $q->where('show_on_home', true))
            ->when($filter === 'active', fn ($q) => $q->where('is_active', true))
            ->when($filter === 'hidden', fn ($q) => $q->where('is_active', false))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(20)
            ->withQueryString();

        $stats = [
            'total' => Faq::count(),
            'home' => Faq::where('show_on_home', true)->count(),
            'active' => Faq::where('is_active', true)->count(),
            'hidden' => Faq::where('is_active', false)->count(),
        ];

        return view('admin.faqs.index', compact('faqs', 'stats', 'search', 'filter'));
    }

    public function create(): View
    {
        return view('admin.faqs.form', [
            'faq' => new Faq([
                'category' => 'GENERAL',
                'sort_order' => Faq::count() + 1,
                'show_on_home' => false,
                'is_active' => true,
            ]),
            'mode' => 'create',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateFaq($request);
        $faq = Faq::create($data);

        return redirect()
            ->route('admin.faqs.edit', $faq)
            ->with('status', 'FAQ created successfully.');
    }

    public function edit(Faq $faq): View
    {
        return view('admin.faqs.form', [
            'faq' => $faq,
            'mode' => 'edit',
        ]);
    }

    public function update(Request $request, Faq $faq): RedirectResponse
    {
        $data = $this->validateFaq($request);
        $faq->update($data);

        return redirect()
            ->route('admin.faqs.edit', $faq)
            ->with('status', 'FAQ updated successfully.');
    }

    public function destroy(Faq $faq): RedirectResponse
    {
        $faq->delete();

        return redirect()
            ->route('admin.faqs.index')
            ->with('status', 'FAQ deleted.');
    }

    public function toggleActive(Faq $faq): RedirectResponse
    {
        $faq->update(['is_active' => ! $faq->is_active]);

        return back()->with('status', $faq->is_active ? 'FAQ activated.' : 'FAQ hidden.');
    }

    public function toggleHome(Faq $faq): RedirectResponse
    {
        $faq->update(['show_on_home' => ! $faq->show_on_home]);

        return back()->with('status', $faq->show_on_home
            ? 'FAQ selected to show on Home Page.'
            : 'FAQ removed from Home Page.');
    }

    private function validateFaq(Request $request): array
    {
        $validated = $request->validate([
            'category' => ['required', 'string', 'max:80'],
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string', 'max:3000'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ]);

        return array_merge($validated, [
            'category' => strtoupper(trim($validated['category'])),
            'show_on_home' => $request->boolean('show_on_home'),
            'is_active' => $request->boolean('is_active'),
        ]);
    }
}
