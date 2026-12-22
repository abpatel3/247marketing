@extends('layouts.admin')

@section('title', 'Industries - Admin | 247Marketing')

@section('content')
    <div class="flex flex-wrap items-center gap-3 mb-4">
        <h1 class="text-[22px] font-bold text-brand-navy">Industries we serve</h1>
        <a href="{{ route('admin.industries.create') }}" class="rounded-lg border border-brand-dark-green bg-white px-3 py-1 text-[12.5px] font-semibold text-brand-dark-green hover:bg-brand-dark-green hover:text-white transition-colors">
            Add New Industry
        </a>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-3 mb-3 text-[12.5px]">
        <div class="flex flex-wrap items-center gap-1.5 text-brand-navy-muted">
            <a href="{{ route('admin.industries.index') }}" class="{{ $status === '' ? 'font-bold text-brand-navy' : 'font-medium text-brand-dark-green hover:underline' }}">
                All <span class="text-brand-navy-muted font-normal">({{ $stats['total'] }})</span>
            </a>
            <span class="text-brand-border">|</span>
            <a href="{{ route('admin.industries.index', ['status' => 'active']) }}" class="{{ $status === 'active' ? 'font-bold text-brand-navy' : 'font-medium text-brand-dark-green hover:underline' }}">
                Active <span class="text-brand-navy-muted font-normal">({{ $stats['active'] }})</span>
            </a>
            <span class="text-brand-border">|</span>
            <a href="{{ route('admin.industries.index', ['status' => 'inactive']) }}" class="{{ $status === 'inactive' ? 'font-bold text-brand-navy' : 'font-medium text-brand-dark-green hover:underline' }}">
                Hidden <span class="text-brand-navy-muted font-normal">({{ $stats['inactive'] }})</span>
            </a>
        </div>

        <form method="GET" action="{{ route('admin.industries.index') }}" class="flex flex-wrap items-center gap-2">
            @if ($status !== '')
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <input
                type="search"
                name="q"
                value="{{ $search }}"
                placeholder="Search industries..."
                class="rounded-lg border border-brand-border bg-white px-3 py-1.5 text-[12.5px] text-brand-navy placeholder:text-brand-navy-muted/60 focus:border-brand-dark-green focus:outline-none"
            >
            <button type="submit" class="rounded-lg border border-brand-dark-green bg-[#eefaf3] px-3.5 py-1.5 text-[12.5px] font-semibold text-brand-dark-green hover:bg-brand-dark-green hover:text-white transition-colors cursor-pointer">
                Filter
            </button>
        </form>
    </div>

    @include('admin.partials.bulk-bar', ['resource' => 'industries', 'actions' => ['activate' => 'Set Active', 'hide' => 'Hide', 'delete' => 'Delete Selected']])

    <div class="overflow-hidden rounded-xl border border-brand-border bg-white shadow-[0_2px_12px_rgba(0,59,82,0.03)]">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-[13px]">
                <thead class="border-b border-brand-border bg-brand-mint text-[12.5px] font-bold text-brand-navy">
                    <tr>
                        <th class="px-4 py-3 w-10"><input type="checkbox" class="bulk-select-all h-4 w-4 rounded border-brand-border accent-brand-dark-green cursor-pointer" aria-label="Select all"></th>
                        <th class="px-4 py-3 w-16">Order</th>
                        <th class="px-4 py-3 w-20">Image</th>
                        <th class="px-4 py-3">Industry</th>
                        <th class="px-4 py-3">Footer Label</th>
                        <th class="px-4 py-3 w-24">Status</th>
                        <th class="px-4 py-3 w-44 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-brand-border/70">
                    @forelse ($industries as $industry)
                        <tr class="hover:bg-[#f6fbf9]/70 transition-colors">
                            <td class="px-4 py-3"><input type="checkbox" value="{{ $industry->getRouteKey() }}" class="bulk-row-check h-4 w-4 rounded border-brand-border accent-brand-dark-green cursor-pointer" aria-label="Select row"></td>
                            <td class="px-4 py-3 font-bold text-brand-navy">
                                {{ $industry->number }} <span class="text-xs font-normal text-brand-navy-muted">(#{{ $industry->sort_order }})</span>
                            </td>
                            <td class="px-4 py-3">
                                <img src="{{ $industry->image_url }}" alt="{{ $industry->title }}" class="h-12 w-10 rounded-lg object-cover border border-brand-border">
                            </td>
                            <td class="px-4 py-3">
                                <a href="{{ route('admin.industries.edit', $industry) }}" class="font-bold text-brand-navy hover:text-brand-dark-green">
                                    {{ $industry->title }}
                                </a>
                                <p class="mt-0.5 text-xs text-brand-navy-muted line-clamp-1">{{ $industry->description }}</p>
                            </td>
                            <td class="px-4 py-3 text-xs text-brand-navy-muted">{{ $industry->footer_text }}</td>
                            <td class="px-4 py-3">
                                <form method="POST" action="{{ route('admin.industries.toggle-active', $industry) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-bold cursor-pointer {{ $industry->is_active ? 'bg-[#e9f8ef] text-brand-dark-green' : 'bg-gray-100 text-gray-600' }}">
                                        {{ $industry->is_active ? 'Active' : 'Hidden' }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('admin.industries.edit', $industry) }}" class="text-xs font-semibold text-brand-dark-green hover:underline">Edit</a>
                                <form method="POST" action="{{ route('admin.industries.destroy', $industry) }}" class="inline" data-confirm="Delete this industry?" data-confirm-title="Delete Industry" data-confirm-btn="Delete">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-red-600 hover:underline cursor-pointer">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-sm text-brand-navy-muted">
                                No industries found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @include('admin.partials.pagination', ['paginator' => $industries])
@endsection
