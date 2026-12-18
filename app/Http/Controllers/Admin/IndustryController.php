<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Industry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class IndustryController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');

        $industries = Industry::query()
            ->when($search !== '', fn ($q) => $q->where(function ($sub) use ($search) {
                $sub->where('title', 'like', "%{$search}%")
                    ->orWhere('number', 'like', "%{$search}%")
                    ->orWhere('footer_text', 'like', "%{$search}%");
            }))
            ->when($status === 'active', fn ($q) => $q->where('is_active', true))
            ->when($status === 'inactive', fn ($q) => $q->where('is_active', false))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(20)
            ->withQueryString();

        $stats = [
            'total' => Industry::count(),
            'active' => Industry::where('is_active', true)->count(),
            'inactive' => Industry::where('is_active', false)->count(),
        ];

        return view('admin.industries.index', compact('industries', 'stats', 'search', 'status'));
    }

    public function create(): View
    {
        $nextNumber = str_pad((string) (Industry::count() + 1), 2, '0', STR_PAD_LEFT);

        return view('admin.industries.form', [
            'industry' => new Industry([
                'number' => $nextNumber,
                'border_color' => 'border-brand-green',
                'sort_order' => Industry::count() + 1,
                'is_active' => true,
            ]),
            'mode' => 'create',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateIndustry($request, true);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('industries', 'public');
        }

        $data['is_active'] = $request->boolean('is_active');
        $industry = Industry::create($data);

        return redirect()
            ->route('admin.industries.edit', $industry)
            ->with('status', 'Industry created successfully.');
    }

    public function edit(Industry $industry): View
    {
        return view('admin.industries.form', [
            'industry' => $industry,
            'mode' => 'edit',
        ]);
    }

    public function update(Request $request, Industry $industry): RedirectResponse
    {
        $data = $this->validateIndustry($request, false);

        if ($request->hasFile('image')) {
            if ($industry->image_path && ! str_starts_with($industry->image_path, 'assets/')) {
                Storage::disk('public')->delete($industry->image_path);
            }
            $data['image_path'] = $request->file('image')->store('industries', 'public');
        } else {
            unset($data['image_path']);
        }

        $data['is_active'] = $request->boolean('is_active');
        $industry->update($data);

        return redirect()
            ->route('admin.industries.edit', $industry)
            ->with('status', 'Industry updated successfully.');
    }

    public function destroy(Industry $industry): RedirectResponse
    {
        if ($industry->image_path && ! str_starts_with($industry->image_path, 'assets/')) {
            Storage::disk('public')->delete($industry->image_path);
        }

        $industry->delete();

        return redirect()
            ->route('admin.industries.index')
            ->with('status', 'Industry deleted.');
    }

    public function toggleActive(Industry $industry): RedirectResponse
    {
        $industry->update(['is_active' => ! $industry->is_active]);

        return back()->with('status', $industry->is_active ? 'Industry activated.' : 'Industry hidden.');
    }

    private function validateIndustry(Request $request, bool $isCreate): array
    {
        return $request->validate([
            'number' => ['required', 'string', 'max:10'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:1000'],
            'footer_text' => ['required', 'string', 'max:255'],
            'border_color' => ['required', 'in:border-brand-green,border-[#4bc879]'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'image' => [$isCreate ? 'required' : 'nullable', 'image', 'max:4096'],
        ]);
    }
}
