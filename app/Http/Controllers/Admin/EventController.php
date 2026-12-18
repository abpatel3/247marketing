<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $type = (string) $request->query('type', '');

        $events = Event::query()
            ->when($search !== '', fn ($q) => $q->where(function ($sub) use ($search) {
                $sub->where('title', 'like', "%{$search}%")
                    ->orWhere('badge', 'like', "%{$search}%")
                    ->orWhere('location_meta', 'like', "%{$search}%");
            }))
            ->when(in_array($type, ['upcoming', 'past'], true), fn ($q) => $q->where('status_type', $type))
            ->orderBy('sort_order')
            ->orderBy('event_date')
            ->paginate(20)
            ->withQueryString();

        $stats = [
            'total' => Event::count(),
            'upcoming' => Event::where('status_type', 'upcoming')->count(),
            'past' => Event::where('status_type', 'past')->count(),
        ];

        return view('admin.events.index', compact('events', 'stats', 'search', 'type'));
    }

    public function create(): View
    {
        return view('admin.events.form', [
            'event' => new Event([
                'status_type' => 'upcoming',
                'badge' => 'LIVE WEBINAR',
                'event_date' => now()->addWeeks(2)->format('Y-m-d'),
                'cta_text' => 'Get More',
                'sort_order' => Event::count() + 1,
                'is_active' => true,
            ]),
            'mode' => 'create',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateEvent($request);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('events', 'public');
        }

        if ($request->hasFile('gallery_files')) {
            $uploaded = [];
            foreach ($request->file('gallery_files') as $file) {
                $uploaded[] = $file->store('events/gallery', 'public');
            }
            $data['gallery_images'] = $uploaded;
        }

        $event = Event::create($data);

        return redirect()
            ->route('admin.events.edit', $event)
            ->with('status', 'Event created successfully.');
    }

    public function edit(Event $event): View
    {
        return view('admin.events.form', [
            'event' => $event,
            'mode' => 'edit',
        ]);
    }

    public function update(Request $request, Event $event): RedirectResponse
    {
        $data = $this->validateEvent($request, $event);

        if ($request->hasFile('image')) {
            if ($event->image_path && ! str_starts_with($event->image_path, 'assets/')) {
                Storage::disk('public')->delete($event->image_path);
            }
            $data['image_path'] = $request->file('image')->store('events', 'public');
        }

        $existingGallery = collect($request->input('existing_gallery', []))
            ->filter(fn ($p) => is_string($p) && trim($p) !== '')
            ->values()
            ->all();

        if ($request->hasFile('gallery_files')) {
            foreach ($request->file('gallery_files') as $file) {
                $existingGallery[] = $file->store('events/gallery', 'public');
            }
        }
        $data['gallery_images'] = $existingGallery;

        $event->update($data);

        return redirect()
            ->route('admin.events.edit', $event)
            ->with('status', 'Event updated successfully.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        if ($event->image_path && ! str_starts_with($event->image_path, 'assets/')) {
            Storage::disk('public')->delete($event->image_path);
        }

        $event->delete();

        return redirect()
            ->route('admin.events.index')
            ->with('status', 'Event deleted.');
    }

    public function toggleActive(Event $event): RedirectResponse
    {
        $event->update(['is_active' => ! $event->is_active]);

        return back()->with('status', $event->is_active ? 'Event activated.' : 'Event hidden.');
    }

    private function validateEvent(Request $request, ?Event $event = null): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:160',
                Rule::unique('events', 'slug')->ignore($event?->id),
            ],
            'status_type' => ['required', 'in:upcoming,past'],
            'badge' => ['required', 'string', 'max:80'],
            'event_date' => ['required', 'date'],
            'time_label' => ['nullable', 'string', 'max:80'],
            'location_meta' => ['nullable', 'string', 'max:150'],
            'location_short' => ['nullable', 'string', 'max:120'],
            'booth_label' => ['nullable', 'string', 'max:120'],
            'visitors_badge' => ['nullable', 'string', 'max:120'],
            'venue' => ['nullable', 'string', 'max:255'],
            'host_name' => ['nullable', 'string', 'max:120'],
            'host_note' => ['nullable', 'string', 'max:180'],
            'description' => ['required', 'string', 'max:1200'],
            'overview' => ['nullable', 'string'],
            'takeaways_heading' => ['nullable', 'string', 'max:255'],
            'numbers_heading' => ['nullable', 'string', 'max:255'],
            'gallery_heading' => ['nullable', 'string', 'max:255'],
            'resources_heading' => ['nullable', 'string', 'max:255'],
            'sidebar_cta_title' => ['nullable', 'string', 'max:255'],
            'sidebar_cta_desc' => ['nullable', 'string', 'max:500'],
            'sidebar_cta_btn' => ['nullable', 'string', 'max:80'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'focus_keyword' => ['nullable', 'string', 'max:120'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'meta_keywords' => ['nullable', 'string', 'max:255'],
            'canonical_url' => ['nullable', 'string', 'max:255'],
            'robots' => ['nullable', 'string', 'max:60'],
            'cta_text' => ['required', 'string', 'max:80'],
            'cta_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'max:4096'],
            'gallery_files.*' => ['nullable', 'image', 'max:4096'],
        ]);

        $slug = trim((string) ($validated['slug'] ?? ''));
        $validated['slug'] = $slug !== '' ? Str::slug($slug) : Str::slug($validated['title']);
        $validated['badge'] = strtoupper(trim($validated['badge']));
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_active'] = $request->boolean('is_active');
        $validated['show_takeaways'] = $request->boolean('show_takeaways');
        $validated['show_numbers'] = $request->boolean('show_numbers');
        $validated['show_gallery'] = $request->boolean('show_gallery');
        $validated['show_resources'] = $request->boolean('show_resources');

        $tTitles = $request->input('takeaway_titles', []);
        $tDescs = $request->input('takeaway_descs', []);
        $takeaways = [];
        foreach ($tTitles as $i => $t) {
            $t = trim((string) $t);
            $d = trim((string) ($tDescs[$i] ?? ''));
            if ($t !== '' || $d !== '') {
                $takeaways[] = ['title' => $t, 'desc' => $d];
            }
        }
        $validated['takeaways'] = $takeaways;

        $nValues = $request->input('number_values', []);
        $nLabels = $request->input('number_labels', []);
        $nDescs = $request->input('number_descs', []);
        $numbers = [];
        foreach ($nValues as $i => $v) {
            $v = trim((string) $v);
            $l = trim((string) ($nLabels[$i] ?? ''));
            $d = trim((string) ($nDescs[$i] ?? ''));
            if ($v !== '' || $l !== '' || $d !== '') {
                $numbers[] = ['value' => $v, 'label' => $l, 'desc' => $d];
            }
        }
        $validated['numbers'] = $numbers;

        $resourcePoints = collect($request->input('resource_points', []))
            ->map(fn ($p) => trim((string) $p))
            ->filter(fn ($p) => $p !== '')
            ->values()
            ->all();
        $validated['resources_items'] = $resourcePoints;

        $validated['takeaways_heading'] = trim((string) ($validated['takeaways_heading'] ?? '')) ?: 'Three Key Takeaways from the Showcase';
        $validated['numbers_heading'] = trim((string) ($validated['numbers_heading'] ?? '')) ?: 'Expo by the Numbers';
        $validated['gallery_heading'] = trim((string) ($validated['gallery_heading'] ?? '')) ?: 'Photos from the Event';
        $validated['resources_heading'] = trim((string) ($validated['resources_heading'] ?? '')) ?: 'Resources Shared at the Booth';
        $validated['sidebar_cta_title'] = trim((string) ($validated['sidebar_cta_title'] ?? '')) ?: 'Missed us at the Event?';
        $validated['sidebar_cta_btn'] = trim((string) ($validated['sidebar_cta_btn'] ?? '')) ?: 'Book a 1-on-1 Demo';
        $validated['robots'] = trim((string) ($validated['robots'] ?? '')) ?: 'index, follow';

        return $validated;
    }
}
