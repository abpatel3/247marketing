<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\CaseStudy;
use App\Models\ContactInquiry;
use App\Models\Event;
use App\Models\Faq;
use App\Models\Industry;
use App\Models\PageSeo;
use App\Models\PricingPlan;
use App\Models\SiteVisit;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BulkActionController extends Controller
{
    public function handle(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'resource' => ['required', 'string'],
            'action' => ['required', 'string'],
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['required', 'string'],
        ]);

        $map = [
            'blogs' => ['model' => Blog::class, 'encrypted' => true, 'status_col' => 'is_published'],
            'case-studies' => ['model' => CaseStudy::class, 'encrypted' => true, 'status_col' => 'is_active'],
            'events' => ['model' => Event::class, 'encrypted' => true, 'status_col' => 'is_active'],
            'faqs' => ['model' => Faq::class, 'encrypted' => true, 'status_col' => 'is_active'],
            'industries' => ['model' => Industry::class, 'encrypted' => true, 'status_col' => 'is_active'],
            'testimonials' => ['model' => Testimonial::class, 'encrypted' => true, 'status_col' => 'is_active'],
            'pricing-plans' => ['model' => PricingPlan::class, 'encrypted' => true, 'status_col' => 'is_active'],
            'page-seos' => ['model' => PageSeo::class, 'encrypted' => true, 'status_col' => 'is_active'],
            'inquiries' => ['model' => ContactInquiry::class, 'encrypted' => true, 'status_col' => 'status'],
            'users' => ['model' => User::class, 'encrypted' => true, 'status_col' => null],
            'visitors' => ['model' => SiteVisit::class, 'encrypted' => false, 'status_col' => null],
        ];

        $resource = $validated['resource'];
        if (! isset($map[$resource])) {
            return back()->with('status', 'Invalid bulk resource.');
        }

        $config = $map[$resource];
        $modelClass = $config['model'];
        $ids = [];

        foreach ($validated['ids'] as $raw) {
            if ($config['encrypted']) {
                $decoded = $modelClass::decryptRouteKey($raw);
                if ($decoded !== null && ctype_digit((string) $decoded)) {
                    $ids[] = (int) $decoded;
                }
            } elseif (ctype_digit((string) $raw)) {
                $ids[] = (int) $raw;
            }
        }

        $ids = array_values(array_unique($ids));
        if ($ids === []) {
            return back()->with('status', 'No valid items selected.');
        }

        $action = $validated['action'];
        $query = $modelClass::whereIn('id', $ids);

        if ($resource === 'visitors' && $action === 'delete') {
            $selected = SiteVisit::whereIn('id', $ids)->get(['visit_date', 'visitor_hash', 'path']);
            $deletedRows = 0;

            foreach ($selected as $row) {
                $deletedRows += SiteVisit::where('visit_date', $row->visit_date)
                    ->where('visitor_hash', $row->visitor_hash)
                    ->where('path', $row->path)
                    ->delete();
            }

            return back()->with('status', "{$selected->count()} visitor log(s) deleted ({$deletedRows} record(s) removed).");
        }

        if ($resource === 'users' && $action === 'delete') {
            $currentId = $request->user()?->id;
            $ids = array_values(array_filter($ids, fn ($id) => $id !== $currentId));
            if ($ids === []) {
                return back()->with('status', 'You cannot delete your own logged-in admin account.');
            }
            $count = $modelClass::whereIn('id', $ids)->delete();

            return back()->with('status', "{$count} admin user(s) deleted.");
        }

        $statusCol = $config['status_col'];

        $message = match ($action) {
            'delete' => (function () use ($query) {
                $count = $query->delete();

                return "{$count} item(s) deleted.";
            })(),
            'activate' => $statusCol === 'is_active'
                ? ($query->update(['is_active' => true]) . ' item(s) set to Active.')
                : 'Action not allowed.',
            'hide' => $statusCol === 'is_active'
                ? ($query->update(['is_active' => false]) . ' item(s) hidden.')
                : 'Action not allowed.',
            'publish' => $statusCol === 'is_published'
                ? ($query->update(['is_published' => true, 'published_at' => now()]) . ' post(s) published.')
                : 'Action not allowed.',
            'draft' => $statusCol === 'is_published'
                ? ($query->update(['is_published' => false]) . ' post(s) moved to Draft.')
                : 'Action not allowed.',
            'mark_new' => $statusCol === 'status'
                ? ($query->update(['status' => 'new']) . ' inquiry(ies) marked as New.')
                : 'Action not allowed.',
            'mark_contacted' => $statusCol === 'status'
                ? ($query->update(['status' => 'contacted']) . ' inquiry(ies) marked as Contacted.')
                : 'Action not allowed.',
            'mark_resolved' => $statusCol === 'status'
                ? ($query->update(['status' => 'resolved']) . ' inquiry(ies) marked as Resolved.')
                : 'Action not allowed.',
            default => 'Action not allowed.',
        };

        return back()->with('status', $message);
    }
}
