<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BlogController extends Controller
{
    private const DEFAULT_CATEGORIES = [
        'Re-Engagement',
        'Automation & AI',
        'Sales & Growth',
        'Team & Inbox',
    ];

    private const ALLOWED_HTML = '<p><br><h2><h3><strong><b><em><i><u><a><ul><ol><li><blockquote><img><figure><figcaption><pre><code><hr>';

    public function index(Request $request): View
    {
        $query = Blog::query()->orderByDesc('is_featured')->orderByDesc('published_at')->orderByDesc('id');

        $status = (string) $request->query('status', '');
        if ($status === 'published') {
            $query->where('is_published', true);
        } elseif ($status === 'draft') {
            $query->where('is_published', false);
        } elseif ($status === 'featured') {
            $query->where('is_featured', true);
        }

        $category = (string) $request->query('category', '');
        if ($category !== '') {
            $query->where('category', $category);
        }

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        $blogs = $query->paginate(12)->withQueryString();

        return view('admin.blogs.index', [
            'blogs' => $blogs,
            'search' => $search,
            'status' => $status,
            'selectedCategory' => $category,
            'categories' => $this->categoryOptions(),
            'stats' => [
                'total' => Blog::count(),
                'published' => Blog::where('is_published', true)->count(),
                'drafts' => Blog::where('is_published', false)->count(),
                'featured' => Blog::where('is_featured', true)->count(),
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.blogs.form', [
            'blog' => new Blog([
                'published_at' => now()->toDateString(),
                'cta_title' => 'Personalize at Scale',
                'cta_desc' => 'Connect your Official WhatsApp Business API in minutes with dynamic variables and automated flows.',
                'robots' => 'index, follow',
                'is_published' => true,
            ]),
            'categories' => $this->categoryOptions(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateBlog($request);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('blog', 'public');
            $data['image'] = 'storage/' . $path;
        }

        if ($data['is_featured']) {
            Blog::where('is_featured', true)->update(['is_featured' => false]);
        }

        $blog = Blog::create($data);

        return redirect()
            ->route('admin.blogs.edit', $blog)
            ->with('status', $blog->is_published ? 'Post published.' : 'Post saved as draft.');
    }

    public function edit(Blog $blog): View
    {
        return view('admin.blogs.form', [
            'blog' => $blog,
            'categories' => $this->categoryOptions(),
        ]);
    }

    public function update(Request $request, Blog $blog): RedirectResponse
    {
        $data = $this->validateBlog($request, $blog);

        if ($request->boolean('remove_image')) {
            $this->deleteStoredImage($blog->image);
            $data['image'] = null;
        } elseif ($request->hasFile('image')) {
            $this->deleteStoredImage($blog->image);
            $path = $request->file('image')->store('blog', 'public');
            $data['image'] = 'storage/' . $path;
        } else {
            unset($data['image']);
        }

        if ($data['is_featured']) {
            Blog::where('id', '!=', $blog->id)->where('is_featured', true)->update(['is_featured' => false]);
        }

        $blog->update($data);

        return redirect()
            ->route('admin.blogs.edit', $blog)
            ->with('status', 'Post updated.');
    }

    public function destroy(Blog $blog): RedirectResponse
    {
        $this->deleteStoredImage($blog->image);
        $blog->delete();

        return redirect()
            ->route('admin.blogs.index')
            ->with('status', 'Post moved to trash and deleted.');
    }

    public function togglePublish(Blog $blog): RedirectResponse
    {
        $blog->update(['is_published' => ! $blog->is_published]);

        return back()->with('status', $blog->is_published ? 'Post published.' : 'Post reverted to draft.');
    }

    public function uploadImage(Request $request): JsonResponse
    {
        $request->validate([
            'upload' => ['required_without:image', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'image' => ['required_without:upload', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
        ]);

        $file = $request->file('upload') ?? $request->file('image');
        $path = $file->store('blog/inline', 'public');

        return response()->json([
            'url' => asset('storage/' . $path),
        ]);
    }

    private function categoryOptions(): array
    {
        return collect(self::DEFAULT_CATEGORIES)
            ->merge(Blog::query()->distinct()->pluck('category'))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    private function validateBlog(Request $request, ?Blog $blog = null): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('blogs', 'slug')->ignore($blog?->id),
            ],
            'category' => ['required', 'string', 'max:80'],
            'published_at' => ['nullable', 'date'],
            'excerpt' => ['required', 'string', 'max:600'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'intro_text' => ['nullable', 'string'],
            'content' => ['required_without:intro_text', 'nullable', 'string'],
            'sections' => ['nullable', 'array'],
            'sections.*.heading' => ['nullable', 'string', 'max:255'],
            'sections.*.body' => ['nullable', 'string'],
            'cta_title' => ['nullable', 'string', 'max:120'],
            'cta_desc' => ['nullable', 'string', 'max:400'],
            'meta_title' => ['nullable', 'string', 'max:120'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'focus_keyword' => ['nullable', 'string', 'max:100'],
            'meta_keywords' => ['nullable', 'string', 'max:255'],
            'canonical_url' => ['nullable', 'url', 'max:500'],
            'robots' => ['nullable', 'in:index, follow,noindex, follow,noindex, nofollow'],
        ]);

        $slug = Str::slug(($validated['slug'] ?? '') ?: $validated['title']);
        if (! $blog) {
            $slug = $this->ensureUniqueSlug($slug);
        }

        if (filled($validated['content'] ?? null)) {
            [$intro, $sections] = $this->parseSingleContent((string) $validated['content']);
        } else {
            $intro = $this->splitParagraphs((string) ($validated['intro_text'] ?? ''));
            $sections = collect($validated['sections'] ?? [])
                ->filter(fn ($s) => filled(strip_tags((string) ($s['heading'] ?? ''))) || filled(strip_tags((string) ($s['body'] ?? ''))))
                ->map(function ($s, $idx) {
                    $heading = trim((string) ($s['heading'] ?? 'Section ' . ($idx + 1)));

                    return [
                        'id' => Str::slug($heading) ?: 'section-' . ($idx + 1),
                        'heading' => $heading,
                        'paragraphs' => $this->splitParagraphs((string) ($s['body'] ?? '')),
                    ];
                })
                ->values()
                ->all();
        }

        $isPublished = $request->input('action') === 'draft'
            ? false
            : ($request->input('action') === 'publish' ? true : $request->boolean('is_published'));

        $readTime = $this->calculateReadTime($validated['title'], $intro, $sections);

        return [
            'title' => $validated['title'],
            'slug' => $slug,
            'category' => trim($validated['category']),
            'read_time' => $readTime,
            'published_at' => $validated['published_at'] ?? now()->toDateString(),
            'excerpt' => trim($validated['excerpt']),
            'intro' => $intro,
            'sections' => $sections,
            'cta_title' => trim((string) ($validated['cta_title'] ?? 'Personalize at Scale')) ?: 'Personalize at Scale',
            'cta_desc' => trim((string) ($validated['cta_desc'] ?? '')) ?: 'Connect your Official WhatsApp Business API in minutes with dynamic variables and automated flows.',
            'meta_title' => filled($validated['meta_title'] ?? null) ? trim($validated['meta_title']) : null,
            'meta_description' => filled($validated['meta_description'] ?? null) ? trim($validated['meta_description']) : null,
            'focus_keyword' => filled($validated['focus_keyword'] ?? null) ? trim($validated['focus_keyword']) : null,
            'meta_keywords' => filled($validated['meta_keywords'] ?? null) ? trim($validated['meta_keywords']) : null,
            'canonical_url' => filled($validated['canonical_url'] ?? null) ? trim($validated['canonical_url']) : null,
            'robots' => $validated['robots'] ?? 'index, follow',
            'is_featured' => $request->boolean('is_featured'),
            'is_published' => $isPublished,
        ];
    }

    private function calculateReadTime(string $title, array $intro, array $sections): string
    {
        $text = $title . ' ' . implode(' ', $intro);

        foreach ($sections as $section) {
            $text .= ' ' . ($section['heading'] ?? '') . ' ' . implode(' ', $section['paragraphs'] ?? []);
        }

        $wordCount = str_word_count(strip_tags($text));
        $minutes = max(1, (int) ceil($wordCount / 200));

        return "{$minutes} min read";
    }

    private function parseSingleContent(string $html): array
    {
        $clean = strip_tags(trim($html), self::ALLOWED_HTML);
        $parts = preg_split('/(<h2\b[^>]*>.*?<\/h2>)/is', $clean, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY);

        $intro = [];
        $sections = [];
        $currentHeading = null;
        $idx = 0;

        foreach ($parts as $part) {
            if (preg_match('/^<h2\b[^>]*>(.*?)<\/h2>$/is', $part, $match)) {
                $currentHeading = trim(html_entity_decode(strip_tags($match[1]), ENT_QUOTES | ENT_HTML5));
                if ($currentHeading !== '') {
                    $idx++;
                    $sections[] = [
                        'id' => Str::slug($currentHeading) ?: 'section-' . $idx,
                        'heading' => $currentHeading,
                        'paragraphs' => [],
                    ];
                }
                continue;
            }

            $blocks = $this->splitParagraphs($part);
            if ($currentHeading === null || empty($sections)) {
                $intro = array_merge($intro, $blocks);
            } else {
                $lastIndex = count($sections) - 1;
                $sections[$lastIndex]['paragraphs'] = array_merge($sections[$lastIndex]['paragraphs'], $blocks);
            }
        }

        return [$intro, $sections];
    }

    private function splitParagraphs(string $text): array
    {
        $clean = strip_tags(trim($text), self::ALLOWED_HTML);
        if ($clean === '') {
            return [];
        }

        // If the editor produced block HTML (<p>, <h3>, <ul>, <ol>, <blockquote>, <pre>, <figure>, <img>, <hr>), split top-level blocks cleanly
        if (preg_match('/<(p|h3|ul|ol|blockquote|pre|figure|img|hr)\b/i', $clean)) {
            preg_match_all('/<(p|h3|ul|ol|blockquote|pre|figure)\b[^>]*>.*?<\/\1>|<(?:img|hr)\b[^>]*\/?>/is', $clean, $matches);
            if (! empty($matches[0])) {
                return collect($matches[0])
                    ->map(fn ($block) => trim($block))
                    ->filter(fn ($block) => preg_match('/^<(img|hr)\b/i', $block) || trim(strip_tags($block, '<img>')) !== '')
                    ->values()
                    ->all();
            }
        }

        return collect(preg_split("/\r\n\r\n|\n\n|\r\r/", $clean))
            ->map(fn ($p) => trim(preg_replace("/\s+/", ' ', $p)))
            ->filter()
            ->values()
            ->all();
    }

    private function ensureUniqueSlug(string $baseSlug): string
    {
        $slug = $baseSlug ?: 'blog-post';
        $counter = 2;

        while (Blog::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    private function deleteStoredImage(?string $imagePath): void
    {
        if ($imagePath && str_starts_with($imagePath, 'storage/')) {
            Storage::disk('public')->delete(substr($imagePath, strlen('storage/')));
        }
    }
}
