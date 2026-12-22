@extends('layouts.admin')

@section('title', 'Testimonials - Admin | 247Marketing')

@section('content')
    <div class="flex flex-wrap items-center gap-3 mb-4">
        <h1 class="text-[22px] font-bold text-brand-navy">What our customers say</h1>
        <a href="{{ route('admin.testimonials.create') }}" class="rounded-lg border border-brand-dark-green bg-white px-3 py-1 text-[12.5px] font-semibold text-brand-dark-green hover:bg-brand-dark-green hover:text-white transition-colors">
            Add New Testimonial
        </a>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-3 mb-3 text-[12.5px]">
        <div class="flex flex-wrap items-center gap-1.5 text-brand-navy-muted">
            <a href="{{ route('admin.testimonials.index') }}" class="{{ $status === '' ? 'font-bold text-brand-navy' : 'font-medium text-brand-dark-green hover:underline' }}">
                All <span class="text-brand-navy-muted font-normal">({{ $stats['total'] }})</span>
            </a>
            <span class="text-brand-border">|</span>
            <a href="{{ route('admin.testimonials.index', ['status' => 'active']) }}" class="{{ $status === 'active' ? 'font-bold text-brand-navy' : 'font-medium text-brand-dark-green hover:underline' }}">
                Active <span class="text-brand-navy-muted font-normal">({{ $stats['active'] }})</span>
            </a>
            <span class="text-brand-border">|</span>
            <a href="{{ route('admin.testimonials.index', ['status' => 'inactive']) }}" class="{{ $status === 'inactive' ? 'font-bold text-brand-navy' : 'font-medium text-brand-dark-green hover:underline' }}">
                Hidden <span class="text-brand-navy-muted font-normal">({{ $stats['inactive'] }})</span>
            </a>
        </div>

        <form method="GET" action="{{ route('admin.testimonials.index') }}" class="flex flex-wrap items-center gap-2">
            @if ($status !== '')
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <input
                type="search"
                name="q"
                value="{{ $search }}"
                placeholder="Search testimonials..."
                class="rounded-lg border border-brand-border bg-white px-3 py-1.5 text-[12.5px] text-brand-navy placeholder:text-brand-navy-muted/60 focus:border-brand-dark-green focus:outline-none"
            >
            <button type="submit" class="rounded-lg border border-brand-dark-green bg-[#eefaf3] px-3.5 py-1.5 text-[12.5px] font-semibold text-brand-dark-green hover:bg-brand-dark-green hover:text-white transition-colors cursor-pointer">
                Filter
            </button>
        </form>
    </div>

    @include('admin.partials.bulk-bar', ['resource' => 'testimonials', 'actions' => ['activate' => 'Set Active', 'hide' => 'Hide', 'delete' => 'Delete Selected']])

    <div class="overflow-hidden rounded-xl border border-brand-border bg-white shadow-[0_2px_12px_rgba(0,59,82,0.03)]">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-[13px]">
                <thead class="border-b border-brand-border bg-brand-mint text-[12.5px] font-bold text-brand-navy">
                    <tr>
                        <th class="px-4 py-3 w-10"><input type="checkbox" class="bulk-select-all h-4 w-4 rounded border-brand-border accent-brand-dark-green cursor-pointer" aria-label="Select all"></th>
                        <th class="px-4 py-3 w-16">Order</th>
                        <th class="px-4 py-3 w-20">Photo</th>
                        <th class="px-4 py-3">Customer</th>
                        <th class="px-4 py-3">Quote</th>
                        <th class="px-4 py-3 w-24">Status</th>
                        <th class="px-4 py-3 w-44 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-brand-border/70">
                    @forelse ($testimonials as $testimonial)
                        <tr class="hover:bg-[#f6fbf9]/70 transition-colors">
                            <td class="px-4 py-3"><input type="checkbox" value="{{ $testimonial->getRouteKey() }}" class="bulk-row-check h-4 w-4 rounded border-brand-border accent-brand-dark-green cursor-pointer" aria-label="Select row"></td>
                            <td class="px-4 py-3 font-bold text-brand-navy">#{{ $testimonial->sort_order }}</td>
                            <td class="px-4 py-3">
                                <img src="{{ $testimonial->image_url }}" alt="{{ $testimonial->name }}" class="h-12 w-12 rounded-lg object-cover object-top border border-brand-border">
                            </td>
                            <td class="px-4 py-3">
                                <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="font-bold text-brand-navy hover:text-brand-dark-green">
                                    {{ $testimonial->name }}
                                </a>
                                <p class="text-xs text-brand-navy-muted">{{ $testimonial->role }}</p>
                            </td>
                            <td class="px-4 py-3 text-xs text-brand-navy-muted max-w-md">
                                <p class="line-clamp-2">{{ $testimonial->quote }}</p>
                            </td>
                            <td class="px-4 py-3">
                                <form method="POST" action="{{ route('admin.testimonials.toggle-active', $testimonial) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-bold cursor-pointer {{ $testimonial->is_active ? 'bg-[#e9f8ef] text-brand-dark-green' : 'bg-gray-100 text-gray-600' }}">
                                        {{ $testimonial->is_active ? 'Active' : 'Hidden' }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="text-xs font-semibold text-brand-dark-green hover:underline">Edit</a>
                                <form method="POST" action="{{ route('admin.testimonials.destroy', $testimonial) }}" class="inline" data-confirm="Delete this testimonial?" data-confirm-title="Delete Testimonial" data-confirm-btn="Delete">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-red-600 hover:underline cursor-pointer">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-sm text-brand-navy-muted">
                                No testimonials found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @include('admin.partials.pagination', ['paginator' => $testimonials])
@endsection
