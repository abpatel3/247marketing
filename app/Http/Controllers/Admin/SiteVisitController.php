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

        // Keep only 1 entry per user per page per day (latest row)
        $latestIds = SiteVisit::query()
            ->selectRaw('MAX(id) as id')
            ->groupBy('visit_date', 'visitor_hash', 'path');

        $visits = SiteVisit::query()
            ->whereIn('id', $latestIds)
            ->when($search !== '', fn ($q) => $q->where(function ($sub) use ($search) {
                $sub->where('ip_address', 'like', "%{$search}%")
                    ->orWhere('country', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('path', 'like', "%{$search}%")
                    ->orWhere('referrer', 'like', "%{$search}%");
            }))
            ->when(in_array($device, ['desktop', 'mobile', 'tablet'], true), fn ($q) => $q->where('device_type', $device))
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();

        $stats = [
            'total_real_users' => SiteVisit::distinct('visitor_hash')->count('visitor_hash'),
            'total_views' => SiteVisit::count(),
            'today_views' => SiteVisit::where('visit_date', now()->toDateString())->count(),
            'unique_ips' => SiteVisit::whereNotNull('ip_address')->distinct('ip_address')->count('ip_address'),
            'countries' => SiteVisit::whereNotNull('country')->where('country', '!=', '')->distinct('country')->count('country'),
        ];

        return view('admin.visitors.index', compact('visits', 'stats', 'search', 'device', 'perPage'));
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
