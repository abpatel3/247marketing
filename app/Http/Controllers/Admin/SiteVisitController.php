<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteVisit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteVisitController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $device = trim((string) $request->query('device', ''));
        $perPage = (int) $request->query('per_page', 15);
        if (! in_array($perPage, [10, 15, 25, 50, 100], true)) {
            $perPage = 15;
        }

        // Keep only 1 entry per user per page per day (latest row), excluding owner/internal IPs
        $latestIds = SiteVisit::excludeInternal()
            ->selectRaw('MAX(id) as id')
            ->groupBy('visit_date', 'visitor_hash', 'path');

        $visits = SiteVisit::excludeInternal()
            ->whereIn('id', $latestIds)
            ->when($search !== '', fn ($q) => $q->where(function ($sub) use ($search) {
                $sub->where('ip_address', 'like', "%{$search}%")
                    ->orWhere('country', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('path', 'like', "%{$search}%")
                    ->orWhere('referrer', 'like', "%{$search}%");
            }))
            ->when(in_array($device, ['desktop', 'mobile', 'tablet'], true), fn ($q) => $q->where('device_type', $device))
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();

        // Total repeat visits per IP across all pages & days
        $ipsOnPage = $visits->getCollection()->pluck('ip_address')->filter()->unique()->values();
        $ipTotals = $ipsOnPage->isNotEmpty()
            ? SiteVisit::excludeInternal()
                ->whereIn('ip_address', $ipsOnPage)
                ->selectRaw('ip_address, SUM(visit_count) as total_visits, COUNT(DISTINCT visit_date) as total_days')
                ->groupBy('ip_address')
                ->get()
                ->keyBy('ip_address')
            : collect();

        $baseQuery = SiteVisit::excludeInternal();
        $stats = [
            'total_real_users' => (clone $baseQuery)->distinct('visitor_hash')->count('visitor_hash'),
            'total_views' => (int) (clone $baseQuery)->sum('visit_count'),
            'today_views' => (int) (clone $baseQuery)->where('visit_date', now()->toDateString())->sum('visit_count'),
            'unique_ips' => (clone $baseQuery)->whereNotNull('ip_address')->distinct('ip_address')->count('ip_address'),
            'countries' => (clone $baseQuery)->whereNotNull('country')->where('country', '!=', '')->distinct('country')->count('country'),
        ];

        $excludedIps = SiteVisit::EXCLUDED_IPS;

        return view('admin.visitors.index', compact('visits', 'stats', 'search', 'device', 'perPage', 'ipTotals', 'excludedIps'));
    }

    public function destroy(SiteVisit $visit): RedirectResponse
    {
        SiteVisit::where('visit_date', $visit->visit_date)
            ->where('visitor_hash', $visit->visitor_hash)
            ->where('path', $visit->path)
            ->delete();

        return back()->with('status', 'Visitor log deleted.');
    }
}
