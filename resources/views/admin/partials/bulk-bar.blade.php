<form method="POST" action="{{ route('admin.bulk-action') }}" data-bulk-form data-resource="{{ $resource }}" class="mb-3 hidden items-center justify-between gap-3 rounded-xl border border-brand-green/40 bg-[#f4fbf7] px-3.5 py-2.5 shadow-[0_2px_10px_rgba(0,59,82,0.03)]">
    @csrf
    <input type="hidden" name="resource" value="{{ $resource }}">
    <div data-bulk-ids></div>

    <div class="flex flex-wrap items-center gap-2.5">
        <span class="inline-flex items-center gap-1.5 text-[12.5px] font-bold text-brand-dark-green">
            <span data-bulk-count class="inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-brand-dark-green px-1.5 text-[11px] font-bold text-white">0</span>
            selected
        </span>

        <select name="action" required class="rounded-lg border border-brand-border bg-white px-2.5 py-1.5 text-[12.5px] font-medium text-brand-navy focus:border-brand-dark-green focus:outline-none">
            <option value="">Choose bulk action...</option>
            @foreach ($actions as $value => $label)
                <option value="{{ $value }}">{{ $label }}</option>
            @endforeach
        </select>

        <button type="submit" class="rounded-lg bg-brand-dark-green px-3.5 py-1.5 text-[12.5px] font-semibold text-white hover:bg-[#056d39] transition-colors cursor-pointer">
            Apply
        </button>
    </div>

    <button type="button" data-bulk-clear class="text-[12px] font-semibold text-brand-navy-muted hover:text-brand-navy cursor-pointer">
        Clear
    </button>
</form>
