@extends('layouts.admin')

@section('title', 'Page SEO Manager - Admin | 247Marketing')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <div>
            <h1 class="text-[22px] font-normal text-[#1d2327]">Page SEO &amp; AEO Manager</h1>
            <p class="mt-0.5 text-[13px] text-brand-navy-muted">
                Manage Meta Title, Description, Keywords, Robots, OpenGraph, and Schema for any existing or new URL path.
            </p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('sitemap') }}" target="_blank" class="rounded-lg border border-brand-border bg-white px-3.5 py-2 text-[12.5px] font-semibold text-brand-navy hover:bg-brand-mint transition-colors">
                sitemap.xml &nearr;
            </a>
            <a href="{{ route('llms.txt') }}" target="_blank" class="rounded-lg border border-brand-border bg-white px-3.5 py-2 text-[12.5px] font-semibold text-brand-navy hover:bg-brand-mint transition-colors">
                llms.txt &nearr;
            </a>
            <a href="{{ route('admin.page-seos.create') }}" class="rounded-lg bg-brand-dark-green px-4 py-2 text-[13px] font-semibold text-white hover:bg-[#056d39] transition-colors">
                + Add Page SEO
            </a>
        </div>
    </div>

    {{-- Summary Stats --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
        <div class="rounded-xl border border-brand-border bg-white p-4 shadow-[0_2px_10px_rgba(0,59,82,0.03)]">
            <p class="text-[11px] font-bold uppercase tracking-wide text-brand-navy-muted">Total Pages</p>
            <p class="mt-1 text-2xl font-bold text-brand-navy">{{ $stats['total'] }}</p>
        </div>
        <div class="rounded-xl border border-brand-border bg-white p-4 shadow-[0_2px_10px_rgba(0,59,82,0.03)]">
            <p class="text-[11px] font-bold uppercase tracking-wide text-brand-navy-muted">Active SEO</p>
            <p class="mt-1 text-2xl font-bold text-brand-dark-green">{{ $stats['active'] }}</p>
        </div>
        <div class="rounded-xl border border-brand-border bg-white p-4 shadow-[0_2px_10px_rgba(0,59,82,0.03)]">
            <p class="text-[11px] font-bold uppercase tracking-wide text-brand-navy-muted">In sitemap.xml</p>
            <p class="mt-1 text-2xl font-bold text-brand-navy">{{ $stats['in_sitemap'] }}</p>
        </div>
        <div class="rounded-xl border border-brand-border bg-white p-4 shadow-[0_2px_10px_rgba(0,59,82,0.03)]">
            <p class="text-[11px] font-bold uppercase tracking-wide text-brand-navy-muted">Missing Description</p>
            <p class="mt-1 text-2xl font-bold {{ $stats['missing_desc'] > 0 ? 'text-amber-600' : 'text-brand-dark-green' }}">{{ $stats['missing_desc'] }}</p>
        </div>
    </div>

    {{-- Filters --}}
    <form method="GET" action="{{ route('admin.page-seos.index') }}" class="flex flex-wrap items-center gap-2.5 mb-4">
        <input
            type="text"
            name="q"
            value="{{ $search }}"
            placeholder="Search page name, URL path, title, keyword..."
            class="w-full sm:w-72 rounded-lg border border-brand-border bg-white px-3 py-1.5 text-[13px] text-brand-navy focus:border-brand-dark-green focus:outline-none"
        >
        <select name="group" class="rounded-lg border border-brand-border bg-white px-3 py-1.5 text-[13px] text-brand-navy focus:border-brand-dark-green focus:outline-none">
            <option value="">All Groups</option>
            @foreach ($groups as $g)
                <option value="{{ $g }}" {{ $group === $g ? 'selected' : '' }}>{{ $g }}</option>
            @endforeach
        </select>
        <button type="submit" class="rounded-lg border border-brand-dark-green bg-white px-3.5 py-1.5 text-[12.5px] font-semibold text-brand-dark-green hover:bg-brand-dark-green hover:text-white transition-colors cursor-pointer">
            Filter
        </button>
        @if ($search !== '' || $group !== '')
            <a href="{{ route('admin.page-seos.index') }}" class="text-xs font-semibold text-brand-navy-muted hover:text-brand-navy">Clear</a>
        @endif
    </form>

    @include('admin.partials.bulk-bar', ['resource' => 'page-seos', 'actions' => ['activate' => 'Set Active', 'hide' => 'Hide', 'delete' => 'Delete Selected']])

    {{-- Table --}}
    <div class="rounded-xl border border-brand-border bg-white shadow-[0_2px_10px_rgba(0,59,82,0.03)] overflow-x-auto">
        <table class="w-full min-w-[820px] text-left text-[13px]">
            <thead class="border-b border-brand-border bg-brand-mint text-[11px] font-bold uppercase tracking-wide text-brand-navy">
                <tr>
                    <th class="px-4 py-3 w-10"><input type="checkbox" class="bulk-select-all h-4 w-4 rounded border-brand-border accent-brand-dark-green cursor-pointer" aria-label="Select all"></th>
                    <th class="px-4 py-3">Page / URL Path</th>
                    <th class="px-4 py-3">Group</th>
                    <th class="px-4 py-3">Meta Title</th>
                    <th class="px-4 py-3">Schema</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-brand-border">
                @forelse ($pages as $page)
                    <tr class="hover:bg-[#f8fbf9] transition-colors">
                        <td class="px-4 py-3"><input type="checkbox" value="{{ $page->getRouteKey() }}" class="bulk-row-check h-4 w-4 rounded border-brand-border accent-brand-dark-green cursor-pointer" aria-label="Select row"></td>
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.page-seos.edit', $page) }}" class="font-semibold text-brand-navy hover:text-brand-dark-green">
                                {{ $page->page_name }}
                            </a>
                            <div class="mt-0.5 text-[11.5px] text-[#006621]">
                                <a href="{{ $page->full_url }}" target="_blank" class="hover:underline">
                                    {{ $page->url_path === '/' ? '/' : '/' . $page->url_path }}
                                </a>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-flex rounded-full bg-[#eefaf3] px-2.5 py-0.5 text-[11px] font-semibold text-brand-dark-green">
                                {{ $page->group_name }}
                            </span>
                        </td>
                        <td class="px-4 py-3 max-w-xs">
                            <p class="truncate text-brand-navy" title="{{ $page->meta_title }}">
                                {{ $page->meta_title ?: '—' }}
                            </p>
                            <p class="truncate text-[11.5px] text-brand-navy-muted mt-0.5" title="{{ $page->meta_description }}">
                                {{ $page->meta_description ? \Illuminate\Support\Str::limit($page->meta_description, 65) : 'No description set' }}
                            </p>
                        </td>
                        <td class="px-4 py-3 text-[12px] text-brand-navy-muted">
                            {{ $page->schema_type }}
                        </td>
                        <td class="px-4 py-3">
                            <form method="POST" action="{{ route('admin.page-seos.toggle-active', $page) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="inline-flex items-center rounded-full px-2.5 py-0.5 text-[11px] font-semibold cursor-pointer {{ $page->is_active ? 'bg-[#e9f8ef] text-[#068245]' : 'bg-gray-100 text-gray-500' }}">
                                    {{ $page->is_active ? 'Active' : 'Off' }}
                                </button>
                            </form>
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                            <a href="{{ route('admin.page-seos.edit', $page) }}" class="text-xs font-semibold text-brand-dark-green hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.page-seos.destroy', $page) }}" class="inline" data-confirm="Delete this Page SEO entry?" data-confirm-title="Delete Page SEO" data-confirm-btn="Delete">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-red-600 hover:underline cursor-pointer">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-10 text-center text-brand-navy-muted">
                            No Page SEO entries found. Click <strong>+ Add Page SEO</strong> to add one.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @include('admin.partials.pagination', ['paginator' => $pages])
@endsection
