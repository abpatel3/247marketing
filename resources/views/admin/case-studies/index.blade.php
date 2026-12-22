@extends('layouts.admin')

@section('title', 'Case Studies - Admin | 247Marketing')

@section('content')
    <div class="flex flex-wrap items-center gap-3 mb-4">
        <h1 class="text-[22px] font-bold text-brand-navy">Case Studies</h1>
        <a href="{{ route('admin.case-studies.create') }}" class="rounded-lg border border-brand-dark-green bg-white px-3 py-1 text-[12.5px] font-semibold text-brand-dark-green hover:bg-brand-dark-green hover:text-white transition-colors">
            Add New Case Study
        </a>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-3 mb-3 text-[12.5px]">
        <div class="flex flex-wrap items-center gap-1.5 text-brand-navy-muted">
            <a href="{{ route('admin.case-studies.index') }}" class="{{ $status === '' ? 'font-bold text-brand-navy' : 'font-medium text-brand-dark-green hover:underline' }}">
                All <span class="text-brand-navy-muted font-normal">({{ $stats['total'] }})</span>
            </a>
            <span class="text-brand-border">|</span>
            <a href="{{ route('admin.case-studies.index', ['status' => 'active']) }}" class="{{ $status === 'active' ? 'font-bold text-brand-navy' : 'font-medium text-brand-dark-green hover:underline' }}">
                Active <span class="text-brand-navy-muted font-normal">({{ $stats['active'] }})</span>
            </a>
            <span class="text-brand-border">|</span>
            <a href="{{ route('admin.case-studies.index', ['status' => 'inactive']) }}" class="{{ $status === 'inactive' ? 'font-bold text-brand-navy' : 'font-medium text-brand-dark-green hover:underline' }}">
                Hidden <span class="text-brand-navy-muted font-normal">({{ $stats['inactive'] }})</span>
            </a>
        </div>

        <form method="GET" action="{{ route('admin.case-studies.index') }}" class="flex flex-wrap items-center gap-2">
            @if ($status !== '')
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <input
                type="search"
                name="q"
                value="{{ $search }}"
                placeholder="Search case studies..."
                class="rounded-lg border border-brand-border bg-white px-3 py-1.5 text-[12.5px] text-brand-navy placeholder:text-brand-navy-muted/60 focus:border-brand-dark-green focus:outline-none"
            >
            <button type="submit" class="rounded-lg border border-brand-dark-green bg-[#eefaf3] px-3.5 py-1.5 text-[12.5px] font-semibold text-brand-dark-green hover:bg-brand-dark-green hover:text-white transition-colors cursor-pointer">
                Filter
            </button>
        </form>
    </div>

    @include('admin.partials.bulk-bar', ['resource' => 'case-studies', 'actions' => ['activate' => 'Set Active', 'hide' => 'Hide', 'delete' => 'Delete Selected']])

    <div class="overflow-hidden rounded-xl border border-brand-border bg-white shadow-[0_2px_12px_rgba(0,59,82,0.03)]">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-[13px]">
                <thead class="border-b border-brand-border bg-brand-mint text-[12.5px] font-bold text-brand-navy">
                    <tr>
                        <th class="px-4 py-3 w-10"><input type="checkbox" class="bulk-select-all h-4 w-4 rounded border-brand-border accent-brand-dark-green cursor-pointer" aria-label="Select all"></th>
                        <th class="px-4 py-3 w-16">Order</th>
                        <th class="px-4 py-3 w-20">Image</th>
                        <th class="px-4 py-3">Case Study</th>
                        <th class="px-4 py-3">Slug</th>
                        <th class="px-4 py-3 w-24">Status</th>
                        <th class="px-4 py-3 w-44 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-brand-border/70">
                    @forelse ($caseStudies as $cs)
                        <tr class="hover:bg-[#f6fbf9]/70 transition-colors">
                            <td class="px-4 py-3"><input type="checkbox" value="{{ $cs->getRouteKey() }}" class="bulk-row-check h-4 w-4 rounded border-brand-border accent-brand-dark-green cursor-pointer" aria-label="Select row"></td>
                            <td class="px-4 py-3 font-bold text-brand-navy">#{{ $cs->sort_order }}</td>
                            <td class="px-4 py-3">
                                <img src="{{ $cs->hero_image_url }}" alt="{{ $cs->title }}" class="h-12 w-16 rounded-lg object-cover border border-brand-border">
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-block rounded-full bg-[#e9f8ef] px-2 py-0.5 text-[10px] font-bold text-brand-dark-green mb-1">{{ $cs->badge }}</span>
                                <div>
                                    <a href="{{ route('admin.case-studies.edit', $cs) }}" class="font-bold text-brand-navy hover:text-brand-dark-green">
                                        {{ $cs->title }}
                                    </a>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-xs text-brand-navy-muted">/case-studies/{{ $cs->slug }}</td>
                            <td class="px-4 py-3">
                                <form method="POST" action="{{ route('admin.case-studies.toggle-active', $cs) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-bold cursor-pointer {{ $cs->is_active ? 'bg-[#e9f8ef] text-brand-dark-green' : 'bg-gray-100 text-gray-600' }}">
                                        {{ $cs->is_active ? 'Active' : 'Hidden' }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('case-studies.show', $cs->slug) }}" target="_blank" class="text-xs font-semibold text-brand-navy hover:underline">View</a>
                                <a href="{{ route('admin.case-studies.edit', $cs) }}" class="text-xs font-semibold text-brand-dark-green hover:underline">Edit</a>
                                <form method="POST" action="{{ route('admin.case-studies.destroy', $cs) }}" class="inline" data-confirm="Delete this case study?" data-confirm-title="Delete Case Study" data-confirm-btn="Delete">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-red-600 hover:underline cursor-pointer">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-sm text-brand-navy-muted">
                                No case studies found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @include('admin.partials.pagination', ['paginator' => $caseStudies])
@endsection
