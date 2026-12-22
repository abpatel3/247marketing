<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageSeo;
use App\Support\AssetUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PageSeoController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $group = trim((string) $request->query('group', ''));

        $pages = PageSeo::query()
            ->when($search !== '', fn ($q) => $q->where(function ($sub) use ($search) {
                $sub->where('page_name', 'like', "%{$search}%")
                    ->orWhere('url_path', 'like', "%{$search}%")
                    ->orWhere('meta_title', 'like', "%{$search}%")
                    ->orWhere('focus_keyword', 'like', "%{$search}%");
            }))
            ->when($group !== '', fn ($q) => $q->where('group_name', $group))
            ->orderBy('group_name')
            ->orderBy('page_name')
            ->paginate(15)
            ->withQueryString();

        $groups = PageSeo::query()->distinct()->orderBy('group_name')->pluck('group_name');

        $stats = [
            'total' => PageSeo::count(),
            'active' => PageSeo::where('is_active', true)->count(),
            'in_sitemap' => PageSeo::where('is_active', true)->where('include_in_sitemap', true)->count(),
            'missing_desc' => PageSeo::whereNull('meta_description')->orWhere('meta_description', '')->count(),
        ];

        return view('admin.page-seos.index', compact('pages', 'groups', 'stats', 'search', 'group'));
    }

    public function create(): View
    {
        return view('admin.page-seos.form', [
            'pageSeo' => new PageSeo([
                'group_name' => 'Products',
                'robots' => 'index, follow',
                'schema_type' => 'WebPage',
                'sitemap_priority' => 0.8,
                'include_in_sitemap' => true,
                'is_active' => true,
            ]),
            'mode' => 'create',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatePageSeo($request);

        if ($request->hasFile('og_image_file')) {
            $data['og_image'] = AssetUpload::save($request->file('og_image_file'), 'seo');
        }

        $pageSeo = PageSeo::create($data);

        return redirect()
            ->route('admin.page-seos.edit', $pageSeo)
            ->with('status', 'Page SEO added successfully. It is now active for /' . ltrim($pageSeo->url_path, '/') . ' and included in sitemap.xml.');
    }

    public function edit(PageSeo $pageSeo): View
    {
        return view('admin.page-seos.form', [
            'pageSeo' => $pageSeo,
            'mode' => 'edit',
        ]);
    }

    public function update(Request $request, PageSeo $pageSeo): RedirectResponse
    {
        $data = $this->validatePageSeo($request, $pageSeo);

        if ($request->boolean('remove_og_image')) {
            AssetUpload::delete($pageSeo->og_image);
            $data['og_image'] = null;
        } elseif ($request->hasFile('og_image_file')) {
            AssetUpload::delete($pageSeo->og_image);
            $data['og_image'] = AssetUpload::save($request->file('og_image_file'), 'seo');
        }

        $pageSeo->update($data);

        return redirect()
            ->route('admin.page-seos.edit', $pageSeo)
            ->with('status', 'Page SEO updated successfully.');
    }

    public function destroy(PageSeo $pageSeo): RedirectResponse
    {
        AssetUpload::delete($pageSeo->og_image);
        $pageSeo->delete();

        return redirect()
            ->route('admin.page-seos.index')
            ->with('status', 'Page SEO entry deleted.');
    }

    public function toggleActive(PageSeo $pageSeo): RedirectResponse
    {
        $pageSeo->update(['is_active' => ! $pageSeo->is_active]);

        return back()->with('status', $pageSeo->is_active ? 'Page SEO enabled.' : 'Page SEO disabled.');
    }

    private function validatePageSeo(Request $request, ?PageSeo $pageSeo = null): array
    {
        $normalizedPath = PageSeo::normalizePath($request->input('url_path'));
        $request->merge(['url_path' => $normalizedPath]);

        $validated = $request->validate([
            'page_name' => ['required', 'string', 'max:120'],
            'group_name' => ['required', 'string', 'max:60'],
            'url_path' => [
                'required',
                'string',
                'max:255',
                Rule::unique('page_seos', 'url_path')->ignore($pageSeo?->id),
            ],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'meta_keywords' => ['nullable', 'string', 'max:255'],
            'focus_keyword' => ['nullable', 'string', 'max:120'],
            'canonical_url' => ['nullable', 'string', 'max:255'],
            'robots' => ['nullable', 'string', 'max:60'],
            'schema_type' => ['required', 'string', 'max:60'],
            'sitemap_priority' => ['required', 'numeric', 'min:0.1', 'max:1.0'],
            'og_image_file' => ['nullable', 'image', 'max:4096'],
        ]);

        $validated['robots'] = trim((string) ($validated['robots'] ?? '')) ?: 'index, follow';
        $validated['include_in_sitemap'] = $request->boolean('include_in_sitemap');
        $validated['is_active'] = $request->boolean('is_active');

        unset($validated['og_image_file']);

        return $validated;
    }
}
