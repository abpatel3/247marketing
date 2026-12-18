@extends('layouts.admin')

@section('title', ($mode === 'create' ? 'Add Admin User' : 'Edit Admin User') . ' - Admin | 247Marketing')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <h1 class="text-[22px] font-bold text-brand-navy">
            {{ $mode === 'create' ? 'Add New Admin User' : 'Edit Admin: ' . $user->name }}
        </h1>
        <a href="{{ route('admin.users.index') }}" class="rounded-lg border border-brand-border bg-white px-3.5 py-1.5 text-[12.5px] font-semibold text-brand-navy hover:bg-brand-mint transition-colors">
            &larr; Back to Admin Users
        </a>
    </div>

    <form
        method="POST"
        action="{{ $mode === 'create' ? route('admin.users.store') : route('admin.users.update', $user) }}"
        class="max-w-2xl rounded-2xl border border-brand-border bg-white p-6 shadow-[0_2px_12px_rgba(0,59,82,0.03)] space-y-5"
    >
        @csrf
        @if ($mode === 'edit')
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1.5">Full Name</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1.5">Email Address</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1.5">
                    Password {{ $mode === 'edit' ? '(leave blank to keep current)' : '' }}
                </label>
                <input type="password" name="password" {{ $mode === 'create' ? 'required' : '' }} class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
                @error('password')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wide text-brand-navy mb-1.5">Confirm Password</label>
                <input type="password" name="password_confirmation" {{ $mode === 'create' ? 'required' : '' }} class="w-full rounded-lg border border-brand-border px-3 py-2 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none">
            </div>
        </div>

        <div class="rounded-xl border border-brand-border bg-[#f6fbf9] px-4 py-3">
            <label class="inline-flex items-center gap-2 text-sm font-semibold text-brand-navy cursor-pointer">
                <input type="checkbox" name="is_admin" value="1" {{ old('is_admin', $user->is_admin) ? 'checked' : '' }} class="h-4 w-4 rounded border-brand-border text-brand-dark-green focus:ring-brand-dark-green">
                <span>Grant Admin Panel Access</span>
            </label>
            @error('is_admin')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div class="pt-2 flex items-center gap-3">
            <button type="submit" class="rounded-xl bg-brand-dark-green px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#056d39] transition-colors cursor-pointer">
                {{ $mode === 'create' ? 'Create Admin User' : 'Save Changes' }}
            </button>
            <a href="{{ route('admin.users.index') }}" class="text-sm font-semibold text-brand-navy-muted hover:text-brand-navy">Cancel</a>
        </div>
    </form>
@endsection
