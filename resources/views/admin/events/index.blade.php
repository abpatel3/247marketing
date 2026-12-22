@extends('layouts.admin')

@section('title', 'Events - Admin | 247Marketing')

@section('content')
    <div class="flex flex-wrap items-center gap-3 mb-4">
        <h1 class="text-[22px] font-normal text-[#1d2327]">Events</h1>
        <a href="{{ route('admin.events.create') }}" class="rounded-lg border border-brand-dark-green bg-white px-3 py-1 text-[12.5px] font-semibold text-brand-dark-green hover:bg-brand-dark-green hover:text-white transition-colors">
            Add New Event
        </a>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-3 mb-3 text-[12.5px]">
        <div class="flex flex-wrap items-center gap-1.5 text-brand-navy-muted">
            <a href="{{ route('admin.events.index') }}" class="{{ $type === '' ? 'font-bold text-brand-navy' : 'font-medium text-brand-dark-green hover:underline' }}">
                All <span class="text-brand-navy-muted font-normal">({{ $stats['total'] }})</span>
            </a>
            <span class="text-brand-border">|</span>
            <a href="{{ route('admin.events.index', ['type' => 'upcoming']) }}" class="{{ $type === 'upcoming' ? 'font-bold text-brand-navy' : 'font-medium text-brand-dark-green hover:underline' }}">
                Upcoming <span class="text-brand-navy-muted font-normal">({{ $stats['upcoming'] }})</span>
            </a>
            <span class="text-brand-border">|</span>
            <a href="{{ route('admin.events.index', ['type' => 'past']) }}" class="{{ $type === 'past' ? 'font-bold text-brand-navy' : 'font-medium text-brand-dark-green hover:underline' }}">
                Past <span class="text-brand-navy-muted font-normal">({{ $stats['past'] }})</span>
            </a>
        </div>

        <form method="GET" action="{{ route('admin.events.index') }}" class="flex flex-wrap items-center gap-2">
            @if ($type !== '')
                <input type="hidden" name="type" value="{{ $type }}">
            @endif
            <input
                type="search"
                name="q"
                value="{{ $search }}"
                placeholder="Search events..."
                class="rounded-lg border border-brand-border bg-white px-3 py-1.5 text-[12.5px] text-brand-navy placeholder:text-brand-navy-muted/60 focus:border-brand-dark-green focus:outline-none"
            >
            <button type="submit" class="rounded-lg border border-brand-dark-green bg-[#eefaf3] px-3.5 py-1.5 text-[12.5px] font-semibold text-brand-dark-green hover:bg-brand-dark-green hover:text-white transition-colors cursor-pointer">
                Filter
            </button>
        </form>
    </div>

    @include('admin.partials.bulk-bar', ['resource' => 'events', 'actions' => ['activate' => 'Set Active', 'hide' => 'Hide', 'delete' => 'Delete Selected']])

    <div class="overflow-hidden rounded-xl border border-brand-border bg-white shadow-[0_2px_12px_rgba(0,59,82,0.03)]">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-[13px]">
                <thead class="border-b border-brand-border bg-brand-mint text-[12.5px] font-semibold text-brand-navy">
                    <tr>
                        <th class="px-4 py-3 w-10"><input type="checkbox" class="bulk-select-all h-4 w-4 rounded border-brand-border accent-brand-dark-green cursor-pointer" aria-label="Select all"></th>
                        <th class="px-4 py-3 w-28">Date</th>
                        <th class="px-4 py-3">Event</th>
                        <th class="px-4 py-3 w-28">Type</th>
                        <th class="px-4 py-3 w-24">Status</th>
                        <th class="px-4 py-3 w-40 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-brand-border/70">
                    @forelse ($events as $event)
                        <tr class="hover:bg-[#f6fbf9]/70 transition-colors">
                            <td class="px-4 py-3"><input type="checkbox" value="{{ $event->getRouteKey() }}" class="bulk-row-check h-4 w-4 rounded border-brand-border accent-brand-dark-green cursor-pointer" aria-label="Select row"></td>
                            <td class="px-4 py-3 text-xs font-semibold text-brand-navy whitespace-nowrap">
                                {{ $event->event_date->format('d M Y') }}
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2 mb-0.5">
                                    <span class="rounded-full bg-[#e9f8ef] px-2 py-0.5 text-[10px] font-semibold text-brand-dark-green">{{ $event->badge }}</span>
                                    @if ($event->is_featured)
                                        <span class="rounded-full bg-brand-navy px-2 py-0.5 text-[10px] font-semibold text-white">Featured</span>
                                    @endif
                                </div>
                                <a href="{{ route('admin.events.edit', $event) }}" class="font-semibold text-brand-navy hover:text-brand-dark-green">
                                    {{ $event->title }}
                                </a>
                                <p class="text-xs text-brand-navy-muted">{{ $event->location_meta }}</p>
                            </td>
                            <td class="px-4 py-3 capitalize text-xs font-medium text-brand-navy">{{ $event->status_type }}</td>
                            <td class="px-4 py-3">
                                <form method="POST" action="{{ route('admin.events.toggle-active', $event) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-semibold cursor-pointer {{ $event->is_active ? 'bg-[#e9f8ef] text-brand-dark-green' : 'bg-gray-100 text-gray-600' }}">
                                        {{ $event->is_active ? 'Active' : 'Hidden' }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('admin.events.edit', $event) }}" class="text-xs font-semibold text-brand-dark-green hover:underline">Edit</a>
                                <form method="POST" action="{{ route('admin.events.destroy', $event) }}" class="inline" data-confirm="Delete this event?" data-confirm-title="Delete Event" data-confirm-btn="Delete">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-red-600 hover:underline cursor-pointer">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-sm text-brand-navy-muted">
                                No events found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @include('admin.partials.pagination', ['paginator' => $events])
@endsection
