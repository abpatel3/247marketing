{{-- Frequently Asked Questions Accordion --}}
<section id="faq" class="scroll-mt-24 space-y-4 pt-2 border-t border-brand-border">
    <h2 class="text-xl sm:text-2xl font-bold text-brand-navy">
        Frequently Asked Questions
    </h2>
    <div class="space-y-3" data-guide-faq>
        @foreach ($faqs as $index => $faq)
            <div class="rounded-xl border border-brand-border bg-white overflow-hidden">
                <button
                    type="button"
                    class="guide-faq-trigger flex w-full items-center justify-between gap-4 px-5 py-4 text-left text-[15px] font-semibold text-brand-navy hover:bg-[#f8fafb] transition-colors cursor-pointer"
                    aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                >
                    <span>{{ $faq['question'] }}</span>
                    <svg class="guide-faq-icon h-5 w-5 shrink-0 text-brand-dark-green transition-transform duration-200 {{ $index === 0 ? 'rotate-180' : '' }}" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                    </svg>
                </button>
                <div class="guide-faq-panel px-5 pb-4 text-sm leading-relaxed text-brand-navy-muted {{ $index === 0 ? '' : 'hidden' }}">
                    {{ $faq['answer'] }}
                </div>
            </div>
        @endforeach
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.guide-faq-trigger').forEach(function (button) {
            button.addEventListener('click', function () {
                const expanded = button.getAttribute('aria-expanded') === 'true';
                const panel = button.nextElementSibling;
                const icon = button.querySelector('.guide-faq-icon');

                button.setAttribute('aria-expanded', expanded ? 'false' : 'true');
                if (panel) {
                    panel.classList.toggle('hidden', expanded);
                }
                if (icon) {
                    icon.classList.toggle('rotate-180', !expanded);
                }
            });
        });
    });
</script>
