@extends('layouts.admin')

@section('title', 'Real Visitor Logs (IP & Location) - Admin | 247Marketing')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <div>
            <h1 class="text-[22px] font-normal text-[#1d2327]">Real Visitor Logs (IP &amp; Location)</h1>
            <p class="mt-0.5 text-[13px] text-brand-navy-muted">
                Every real human visit with IP address, city/country, page opened, repeat count, device, referrer, and timestamp. Bots &amp; excluded IPs (<span class="font-mono text-[12px]">{{ implode(', ', $excludedIps) }}</span>) are filtered out.
            </p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="rounded-lg border border-brand-border bg-white px-3.5 py-2 text-[12.5px] font-semibold text-brand-navy hover:bg-brand-mint transition-colors">
            &larr; Back to Dashboard
        </a>
    </div>

    {{-- KPI Summary --}}
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-5">
        <div class="rounded-xl border border-brand-green/40 bg-[#f4fbf7] p-4 shadow-[0_2px_10px_rgba(0,59,82,0.03)]">
            <p class="text-[11px] font-bold uppercase tracking-wide text-brand-dark-green">Total Real Users</p>
            <p class="mt-1 text-2xl font-bold text-brand-dark-green">{{ number_format($stats['total_real_users']) }}</p>
        </div>
        <div class="rounded-xl border border-brand-border bg-white p-4 shadow-[0_2px_10px_rgba(0,59,82,0.03)]">
            <p class="text-[11px] font-bold uppercase tracking-wide text-brand-navy-muted">Total Real Views</p>
            <p class="mt-1 text-2xl font-bold text-brand-navy">{{ number_format($stats['total_views']) }}</p>
        </div>
        <div class="rounded-xl border border-brand-border bg-white p-4 shadow-[0_2px_10px_rgba(0,59,82,0.03)]">
            <p class="text-[11px] font-bold uppercase tracking-wide text-brand-navy-muted">Today's Views</p>
            <p class="mt-1 text-2xl font-bold text-brand-dark-green">{{ number_format($stats['today_views']) }}</p>
        </div>
        <div class="rounded-xl border border-brand-border bg-white p-4 shadow-[0_2px_10px_rgba(0,59,82,0.03)]">
            <p class="text-[11px] font-bold uppercase tracking-wide text-brand-navy-muted">Unique IP Addresses</p>
            <p class="mt-1 text-2xl font-bold text-brand-navy">{{ number_format($stats['unique_ips']) }}</p>
        </div>
        <div class="rounded-xl border border-brand-border bg-white p-4 shadow-[0_2px_10px_rgba(0,59,82,0.03)]">
            <p class="text-[11px] font-bold uppercase tracking-wide text-brand-navy-muted">Locations / Countries</p>
            <p class="mt-1 text-2xl font-bold text-brand-navy">{{ number_format($stats['countries']) }}</p>
        </div>
    </div>

    {{-- Filters --}}
    <div class="mb-4 rounded-xl border border-brand-border bg-white p-3 shadow-[0_2px_10px_rgba(0,59,82,0.03)]">
        <form method="GET" action="{{ route('admin.visitors.index') }}" class="flex flex-wrap sm:flex-nowrap items-center gap-2.5">
            <input
                type="text"
                name="q"
                value="{{ $search }}"
                placeholder="Search IP, city, country, page, referrer..."
                class="flex-1 min-w-0 rounded-lg border border-brand-border bg-[#f8fafb] px-3.5 py-2 text-[13px] text-brand-navy focus:border-brand-dark-green focus:bg-white focus:outline-none"
            >
            <select name="device" class="shrink-0 rounded-lg border border-brand-border bg-white px-3 py-2 text-[13px] text-brand-navy focus:border-brand-dark-green focus:outline-none">
                <option value="">All Devices</option>
                <option value="desktop" {{ $device === 'desktop' ? 'selected' : '' }}>Desktop</option>
                <option value="mobile" {{ $device === 'mobile' ? 'selected' : '' }}>Mobile</option>
                <option value="tablet" {{ $device === 'tablet' ? 'selected' : '' }}>Tablet</option>
            </select>
            <select name="per_page" aria-label="Rows per page" class="shrink-0 rounded-lg border border-brand-border bg-white px-3 py-2 text-[13px] text-brand-navy focus:border-brand-dark-green focus:outline-none">
                @foreach ([10, 15, 25, 50, 100] as $size)
                    <option value="{{ $size }}" {{ $perPage === $size ? 'selected' : '' }}>{{ $size }} / page</option>
                @endforeach
            </select>
            <button type="submit" class="shrink-0 rounded-lg bg-brand-dark-green px-4 py-2 text-[13px] font-semibold text-white hover:bg-[#056d39] transition-colors cursor-pointer">
                Filter
            </button>
            @if ($search !== '' || $device !== '')
                <a href="{{ route('admin.visitors.index') }}" class="shrink-0 px-2 text-xs font-semibold text-brand-navy-muted hover:text-brand-navy">Clear</a>
            @endif
        </form>
    </div>

    @include('admin.partials.bulk-bar', ['resource' => 'visitors', 'actions' => ['delete' => 'Delete Selected']])

    {{-- Table --}}
    <div class="rounded-xl border border-brand-border bg-white shadow-[0_2px_10px_rgba(0,59,82,0.03)] overflow-x-auto">
        <table class="w-full min-w-[820px] text-left text-[13px]">
            <thead class="border-b border-brand-border bg-brand-mint text-[11px] font-bold uppercase tracking-wide text-brand-navy">
                <tr>
                    <th class="px-4 py-3 w-10"><input type="checkbox" class="bulk-select-all h-4 w-4 rounded border-brand-border accent-brand-dark-green cursor-pointer" aria-label="Select all"></th>
                    <th class="px-4 py-3">IP Address</th>
                    <th class="px-4 py-3">Location</th>
                    <th class="px-4 py-3">Page Visited</th>
                    <th class="px-4 py-3">Repeats</th>
                    <th class="px-4 py-3">Device</th>
                    <th class="px-4 py-3">Referrer</th>
                    <th class="px-4 py-3 text-right">Date &amp; Time</th>
                    <th class="px-4 py-3 w-20 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-brand-border">
                @forelse ($visits as $visit)
                    <tr class="hover:bg-[#f8fbf9] transition-colors">
                        <td class="px-4 py-3"><input type="checkbox" value="{{ $visit->id }}" class="bulk-row-check h-4 w-4 rounded border-brand-border accent-brand-dark-green cursor-pointer" aria-label="Select row"></td>
                        <td class="px-4 py-3 font-mono text-[12.5px] font-semibold text-brand-navy whitespace-nowrap">
                            {{ $visit->ip_address ?: 'Legacy (not stored)' }}
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <span class="inline-flex items-center gap-1.5 text-brand-navy">
                                <span class="h-1.5 w-1.5 rounded-full {{ $visit->country ? 'bg-brand-dark-green' : 'bg-gray-300' }}"></span>
                                {{ $visit->location_label }}
                            </span>
                        </td>
                        <td class="px-4 py-3 max-w-xs">
                            <a href="{{ url($visit->path) }}" target="_blank" class="block truncate font-medium text-brand-dark-green hover:underline" title="{{ $visit->path }}">
                                {{ $visit->path }}
                            </a>
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            @php
                                $pageVisits = max(1, (int) ($visit->visit_count ?? 1));
                                $ipSummary = $visit->ip_address ? ($ipTotals[$visit->ip_address] ?? null) : null;
                            @endphp
                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $pageVisits > 1 ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-[#f2f5f6] text-brand-navy-muted' }}">
                                {{ $pageVisits }}&times; {{ $pageVisits > 1 ? 'Repeat' : 'New' }}
                            </span>
                            @if ($ipSummary && (int) $ipSummary->total_visits > $pageVisits)
                                <p class="mt-0.5 text-[10.5px] text-brand-navy-muted">
                                    {{ $ipSummary->total_visits }} total &middot; {{ $ipSummary->total_days }}d
                                </p>
                            @endif
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <span class="inline-flex rounded-full bg-[#eefaf3] px-2.5 py-0.5 text-[11px] font-semibold capitalize text-brand-dark-green">
                                {{ $visit->device_type }}
                            </span>
                        </td>
                        <td class="px-4 py-3 max-w-[200px] truncate text-[12px] text-brand-navy-muted" title="{{ $visit->referrer }}">
                            {{ $visit->referrer ?: 'Direct' }}
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap text-[12px] text-brand-navy-muted">
                            {{ $visit->created_at?->format('d M Y, h:i A') }}
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <form method="POST" action="{{ route('admin.visitors.destroy', $visit) }}" class="inline" data-confirm="Delete this visitor log?" data-confirm-title="Delete Visitor Log" data-confirm-btn="Delete">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-[12.5px] font-semibold text-red-600 hover:underline cursor-pointer">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="px-4 py-10 text-center text-brand-navy-muted">
                            No visitor logs found yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @include('admin.partials.pagination', ['paginator' => $visits])
@endsection
