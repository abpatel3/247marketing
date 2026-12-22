@extends('layouts.admin')

@section('title', 'Admin Users - Admin | 247Marketing')

@section('content')
    <div class="flex flex-wrap items-center gap-3 mb-4">
        <h1 class="text-[22px] font-bold text-brand-navy">Admin Users</h1>
        <a href="{{ route('admin.users.create') }}" class="rounded-lg border border-brand-dark-green bg-white px-3 py-1 text-[12.5px] font-semibold text-brand-dark-green hover:bg-brand-dark-green hover:text-white transition-colors">
            Add New Admin
        </a>
    </div>

    @if ($errors->any())
        <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs font-semibold text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="flex flex-wrap items-center justify-between gap-3 mb-3 text-[12.5px]">
        <div class="text-brand-navy-muted font-medium">
            Total Users: <strong class="text-brand-navy">{{ $stats['total'] }}</strong> &bull;
            Admins: <strong class="text-brand-dark-green">{{ $stats['admins'] }}</strong>
        </div>

        <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-wrap items-center gap-2">
            <input
                type="search"
                name="q"
                value="{{ $search }}"
                placeholder="Search name or email..."
                class="rounded-lg border border-brand-border bg-white px-3 py-1.5 text-[12.5px] text-brand-navy placeholder:text-brand-navy-muted/60 focus:border-brand-dark-green focus:outline-none"
            >
            <button type="submit" class="rounded-lg border border-brand-dark-green bg-[#eefaf3] px-3.5 py-1.5 text-[12.5px] font-semibold text-brand-dark-green hover:bg-brand-dark-green hover:text-white transition-colors cursor-pointer">
                Filter
            </button>
        </form>
    </div>

    @include('admin.partials.bulk-bar', ['resource' => 'users', 'actions' => ['delete' => 'Delete Selected']])

    <div class="overflow-hidden rounded-xl border border-brand-border bg-white shadow-[0_2px_12px_rgba(0,59,82,0.03)]">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-[13px]">
                <thead class="border-b border-brand-border bg-brand-mint text-[12.5px] font-bold text-brand-navy">
                    <tr>
                        <th class="px-4 py-3 w-10"><input type="checkbox" class="bulk-select-all h-4 w-4 rounded border-brand-border accent-brand-dark-green cursor-pointer" aria-label="Select all"></th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3 w-28">Role</th>
                        <th class="px-4 py-3 w-36">Created</th>
                        <th class="px-4 py-3 w-36 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-brand-border/70">
                    @forelse ($users as $u)
                        <tr class="hover:bg-[#f6fbf9]/70 transition-colors">
                            <td class="px-4 py-3">@if ($u->id !== auth()->id())<input type="checkbox" value="{{ $u->getRouteKey() }}" class="bulk-row-check h-4 w-4 rounded border-brand-border accent-brand-dark-green cursor-pointer" aria-label="Select row">@endif</td>
                            <td class="px-4 py-3 font-bold text-brand-navy">
                                <a href="{{ route('admin.users.edit', $u) }}" class="hover:text-brand-dark-green">{{ $u->name }}</a>
                                @if ($u->id === auth()->id())
                                    <span class="ml-1.5 rounded-full bg-[#eef5f8] px-2 py-0.5 text-[10px] font-bold text-brand-navy">You</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-brand-navy-muted">{{ $u->email }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $u->is_admin ? 'bg-[#e9f8ef] text-brand-dark-green' : 'bg-gray-100 text-gray-600' }}">
                                    {{ $u->is_admin ? 'Admin' : 'Standard' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-xs text-brand-navy-muted">{{ $u->created_at?->format('d M Y') }}</td>
                            <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('admin.users.edit', $u) }}" class="text-xs font-semibold text-brand-dark-green hover:underline">Edit</a>
                                @if ($u->id !== auth()->id())
                                    <form method="POST" action="{{ route('admin.users.destroy', $u) }}" class="inline" data-confirm="Delete this admin user?" data-confirm-title="Delete Admin User" data-confirm-btn="Delete">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-semibold text-red-600 hover:underline cursor-pointer">Delete</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-sm text-brand-navy-muted">
                                No users found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @include('admin.partials.pagination', ['paginator' => $users])
@endsection
