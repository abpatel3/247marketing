@extends('layouts.admin')

@section('title', 'Posts - Admin | 247Marketing')

@section('content')
    <div class="flex flex-wrap items-center gap-3 mb-4">
        <h1 class="text-[22px] font-bold text-brand-navy">Posts</h1>
        <a href="{{ route('admin.blogs.create') }}" class="rounded-lg border border-brand-dark-green bg-white px-3 py-1 text-[12.5px] font-semibold text-brand-dark-green hover:bg-brand-dark-green hover:text-white transition-colors">
            Add New Post
        </a>
    </div>

    {{-- Status Filter Links --}}
    <div class="flex flex-wrap items-center justify-between gap-3 mb-3 text-[12.5px]">
        <div class="flex flex-wrap items-center gap-1.5 text-brand-navy-muted">
            <a href="{{ route('admin.blogs.index') }}" class="{{ $status === '' ? 'font-bold text-brand-navy' : 'font-medium text-brand-dark-green hover:underline' }}">
                All <span class="text-brand-navy-muted font-normal">({{ $stats['total'] }})</span>
            </a>
            <span class="text-brand-border">|</span>
            <a href="{{ route('admin.blogs.index', ['status' => 'published']) }}" class="{{ $status === 'published' ? 'font-bold text-brand-navy' : 'font-medium text-brand-dark-green hover:underline' }}">
                Published <span class="text-brand-navy-muted font-normal">({{ $stats['published'] }})</span>
            </a>
            <span class="text-brand-border">|</span>
            <a href="{{ route('admin.blogs.index', ['status' => 'draft']) }}" class="{{ $status === 'draft' ? 'font-bold text-brand-navy' : 'font-medium text-brand-dark-green hover:underline' }}">
                Drafts <span class="text-brand-navy-muted font-normal">({{ $stats['drafts'] }})</span>
            </a>
            <span class="text-brand-border">|</span>
            <a href="{{ route('admin.blogs.index', ['status' => 'featured']) }}" class="{{ $status === 'featured' ? 'font-bold text-brand-navy' : 'font-medium text-brand-dark-green hover:underline' }}">
                Featured <span class="text-brand-navy-muted font-normal">({{ $stats['featured'] }})</span>
            </a>
        </div>

        <form method="GET" action="{{ route('admin.blogs.index') }}" class="flex flex-wrap items-center gap-2">
            @if ($status !== '')
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <select name="category" class="rounded-lg border border-brand-border bg-white px-2.5 py-1.5 text-[12.5px] text-brand-navy focus:border-brand-dark-green focus:outline-none">
                <option value="">All Categories</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat }}" {{ $selectedCategory === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                @endforeach
            </select>
            <input
                type="search"
                name="q"
                value="{{ $search }}"
                placeholder="Search posts..."
                class="rounded-lg border border-brand-border bg-white px-3 py-1.5 text-[12.5px] text-brand-navy placeholder:text-brand-navy-muted/60 focus:border-brand-dark-green focus:outline-none"
            >
            <button type="submit" class="rounded-lg border border-brand-dark-green bg-[#eefaf3] px-3.5 py-1.5 text-[12.5px] font-semibold text-brand-dark-green hover:bg-brand-dark-green hover:text-white transition-colors cursor-pointer">
                Filter
            </button>
        </form>
    </div>

    {{-- Posts Table --}}
    @include('admin.partials.bulk-bar', ['resource' => 'blogs', 'actions' => ['publish' => 'Publish', 'draft' => 'Move to Draft', 'delete' => 'Delete Selected']])

    <div class="overflow-hidden rounded-xl border border-brand-border bg-white shadow-[0_2px_12px_rgba(0,59,82,0.03)]">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-[13px]">
                <thead class="border-b border-brand-border bg-brand-mint text-[12.5px] font-bold text-brand-navy">
                    <tr>
                        <th class="px-4 py-3 w-10"><input type="checkbox" class="bulk-select-all h-4 w-4 rounded border-brand-border accent-brand-dark-green cursor-pointer" aria-label="Select all"></th>
                        <th class="px-4 py-3">Title</th>
                        <th class="px-4 py-3">Categories</th>
                        <th class="px-4 py-3">Read Time</th>
                        <th class="px-4 py-3">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#eef2f4]">
                    @forelse ($blogs as $index => $blog)
                        <tr class="group {{ $index % 2 === 0 ? 'bg-white' : 'bg-[#f9fcfb]' }} hover:bg-[#eefaf3]/70 transition-colors">
                            <td class="px-4 py-3.5 align-top"><input type="checkbox" value="{{ $blog->getRouteKey() }}" class="bulk-row-check mt-1 h-4 w-4 rounded border-brand-border accent-brand-dark-green cursor-pointer" aria-label="Select row"></td>
                            <td class="px-4 py-3.5 align-top">
                                <div class="flex items-start gap-3">
                                    <img src="{{ $blog->image_url }}" alt="{{ $blog->title }}" class="mt-0.5 h-11 w-16 shrink-0 rounded-lg border border-brand-border object-cover">
                                    <div>
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <a href="{{ route('admin.blogs.edit', $blog) }}" class="text-[13.5px] font-bold text-brand-navy hover:text-brand-dark-green transition-colors">
                                                {{ $blog->title }}
                                            </a>
                                            @if (! $blog->is_published)
                                                <span class="rounded-full bg-amber-50 border border-amber-200 px-2 py-0.5 text-[10.5px] font-semibold text-amber-700">Draft</span>
                                            @endif
                                            @if ($blog->is_featured)
                                                <span class="rounded-full bg-brand-green px-2 py-0.5 text-[10px] font-bold uppercase text-white">
                                                    Featured
                                                </span>
                                            @endif
                                        </div>

                                        {{-- Quick Row Actions --}}
                                        <div class="mt-1 flex flex-wrap items-center gap-1.5 text-[12px] text-brand-navy-muted opacity-85 group-hover:opacity-100">
                                            <a href="{{ route('admin.blogs.edit', $blog) }}" class="font-medium text-brand-dark-green hover:underline">Edit</a>
                                            <span class="text-brand-border">|</span>
                                            <form method="POST" action="{{ route('admin.blogs.toggle-publish', $blog) }}" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="font-medium text-brand-dark-green hover:underline cursor-pointer">
                                                    {{ $blog->is_published ? 'Move to Draft' : 'Publish' }}
                                                </button>
                                            </form>
                                            @if ($blog->is_published)
                                                <span class="text-brand-border">|</span>
                                                <a href="{{ route('blog.show', $blog->slug) }}" target="_blank" class="font-medium text-brand-dark-green hover:underline">View</a>
                                            @endif
                                            <span class="text-brand-border">|</span>
                                            <form method="POST" action="{{ route('admin.blogs.destroy', $blog) }}" class="inline" data-confirm="Permanently delete this post?" data-confirm-title="Delete Blog Post" data-confirm-btn="Delete">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="font-medium text-red-600 hover:underline cursor-pointer">Trash</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 align-top">
                                <a href="{{ route('admin.blogs.index', ['category' => $blog->category]) }}" class="inline-flex items-center rounded-full bg-[#eefaf3] border border-brand-mint-badge px-2.5 py-0.5 text-[11.5px] font-semibold text-brand-dark-green hover:bg-brand-mint-badge transition-colors">
                                    {{ $blog->category }}
                                </a>
                            </td>
                            <td class="px-4 py-3.5 align-top text-brand-navy-muted">
                                {{ $blog->read_time }}
                            </td>
                            <td class="px-4 py-3.5 align-top text-[12.5px] text-brand-navy-muted">
                                <div class="font-medium text-brand-navy">{{ $blog->is_published ? 'Published' : 'Last Modified' }}</div>
                                <div>{{ $blog->formatted_date }}</div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-brand-navy-muted">
                                No posts found. <a href="{{ route('admin.blogs.create') }}" class="font-semibold text-brand-dark-green hover:underline">Add your first post</a>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    @include('admin.partials.pagination', ['paginator' => $blogs])
@endsection
