@extends('layouts.admin')

@section('title', 'Contact Inquiries - Admin | 247Marketing')

@section('content')
    <div class="flex flex-wrap items-center gap-3 mb-4">
        <h1 class="text-[22px] font-bold text-brand-navy">Contact Inquiries</h1>
        <a href="{{ route('contact.show') }}" target="_blank" class="rounded-lg border border-brand-border bg-white px-3 py-1 text-[12.5px] font-semibold text-brand-navy hover:bg-brand-mint transition-colors">
            View Contact Form &nearr;
        </a>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-3 mb-3 text-[12.5px]">
        <div class="flex flex-wrap items-center gap-1.5 text-brand-navy-muted">
            <a href="{{ route('admin.inquiries.index') }}" class="{{ $status === '' ? 'font-bold text-brand-navy' : 'font-medium text-brand-dark-green hover:underline' }}">
                All <span class="text-brand-navy-muted font-normal">({{ $stats['total'] }})</span>
            </a>
            <span class="text-brand-border">|</span>
            <a href="{{ route('admin.inquiries.index', ['status' => 'new']) }}" class="{{ $status === 'new' ? 'font-bold text-brand-navy' : 'font-medium text-brand-dark-green hover:underline' }}">
                New <span class="text-brand-navy-muted font-normal">({{ $stats['new'] }})</span>
            </a>
            <span class="text-brand-border">|</span>
            <a href="{{ route('admin.inquiries.index', ['status' => 'contacted']) }}" class="{{ $status === 'contacted' ? 'font-bold text-brand-navy' : 'font-medium text-brand-dark-green hover:underline' }}">
                Contacted <span class="text-brand-navy-muted font-normal">({{ $stats['contacted'] }})</span>
            </a>
            <span class="text-brand-border">|</span>
            <a href="{{ route('admin.inquiries.index', ['status' => 'resolved']) }}" class="{{ $status === 'resolved' ? 'font-bold text-brand-navy' : 'font-medium text-brand-dark-green hover:underline' }}">
                Resolved <span class="text-brand-navy-muted font-normal">({{ $stats['resolved'] }})</span>
            </a>
        </div>

        <form method="GET" action="{{ route('admin.inquiries.index') }}" class="flex flex-wrap items-center gap-2">
            @if ($status !== '')
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <input
                type="search"
                name="q"
                value="{{ $search }}"
                placeholder="Search name, phone, email..."
                class="rounded-lg border border-brand-border bg-white px-3 py-1.5 text-[12.5px] text-brand-navy placeholder:text-brand-navy-muted/60 focus:border-brand-dark-green focus:outline-none"
            >
            <button type="submit" class="rounded-lg border border-brand-dark-green bg-[#eefaf3] px-3.5 py-1.5 text-[12.5px] font-semibold text-brand-dark-green hover:bg-brand-dark-green hover:text-white transition-colors cursor-pointer">
                Filter
            </button>
        </form>
    </div>

    <div class="overflow-hidden rounded-xl border border-brand-border bg-white shadow-[0_2px_12px_rgba(0,59,82,0.03)]">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-[13px]">
                <thead class="border-b border-brand-border bg-brand-mint text-[12.5px] font-bold text-brand-navy">
                    <tr>
                        <th class="px-4 py-3 w-36">Date</th>
                        <th class="px-4 py-3">Contact Details</th>
                        <th class="px-4 py-3">Topic</th>
                        <th class="px-4 py-3">Message</th>
                        <th class="px-4 py-3 w-36">Status</th>
                        <th class="px-4 py-3 w-24 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-brand-border/70">
                    @forelse ($inquiries as $inquiry)
                        <tr class="hover:bg-[#f6fbf9]/70 transition-colors align-top">
                            <td class="px-4 py-3 text-xs text-brand-navy-muted whitespace-nowrap">
                                {{ $inquiry->created_at->format('d M Y') }}<br>
                                <span class="text-[11px] opacity-75">{{ $inquiry->created_at->format('h:i A') }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <p class="font-bold text-brand-navy">{{ $inquiry->name }}</p>
                                <p class="text-xs text-brand-navy-muted">{{ $inquiry->phone }}</p>
                                @if ($inquiry->email)
                                    <p class="text-xs text-brand-dark-green">{{ $inquiry->email }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @if ($inquiry->topic)
                                    <span class="inline-flex rounded-full bg-[#e9f8ef] px-2.5 py-0.5 text-[11px] font-semibold text-brand-dark-green">
                                        {{ $inquiry->topic }}
                                    </span>
                                @else
                                    <span class="text-xs text-brand-navy-muted">—</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-xs leading-relaxed text-brand-navy max-w-md whitespace-pre-line">
                                {{ $inquiry->message ?: '—' }}
                            </td>
                            <td class="px-4 py-3">
                                <form method="POST" action="{{ route('admin.inquiries.status', $inquiry) }}">
                                    @csrf
                                    @method('PATCH')
                                    <select
                                        name="status"
                                        onchange="this.form.submit()"
                                        class="rounded-lg border border-brand-border bg-white px-2.5 py-1 text-xs font-semibold text-brand-navy focus:border-brand-dark-green focus:outline-none cursor-pointer"
                                    >
                                        <option value="new" {{ $inquiry->status === 'new' ? 'selected' : '' }}>New</option>
                                        <option value="contacted" {{ $inquiry->status === 'contacted' ? 'selected' : '' }}>Contacted</option>
                                        <option value="resolved" {{ $inquiry->status === 'resolved' ? 'selected' : '' }}>Resolved</option>
                                    </select>
                                </form>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <form method="POST" action="{{ route('admin.inquiries.destroy', $inquiry) }}" class="inline" onsubmit="return confirm('Delete this inquiry?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-red-600 hover:underline cursor-pointer">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-sm text-brand-navy-muted">
                                No contact inquiries yet. Submissions from the Contact Us page will appear here.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $inquiries->links() }}
    </div>
@endsection
