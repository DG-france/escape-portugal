{{-- Numbered FAQ accordion in the /faqs look, for pages that show a short list (destination and travel style pages).
     Vars: $faqItems (collection), $faqHeading (section title). Nothing is shown when the list is empty. --}}
@if($faqItems->isNotEmpty())
<section class="bg-white py-16 sm:py-20" aria-labelledby="faq-list-title">
    <div class="container-x max-w-4xl">
        @include('partials.ep.title', ['eyebrow' => 'FAQs', 'title' => $faqHeading, 'id' => 'faq-list-title', 'serif' => true])
        <div class="mt-10 space-y-3">
            @foreach($faqItems as $fq)
                <details class="group rounded-lg border border-black/10 bg-white shadow-sm" @if($loop->first) open @endif>
                    <summary class="flex cursor-pointer list-none items-center gap-4 px-5 py-4 font-ui text-base font-semibold text-ink">
                        <span class="grid size-8 shrink-0 place-items-center rounded-full bg-brand-navy text-sm text-white">{{ $loop->iteration }}</span>
                        <span class="flex-1">{{ $fq->question }}</span>
                        <svg class="size-3 shrink-0 transition group-open:rotate-180" viewBox="0 0 10 6" fill="currentColor" aria-hidden="true"><path d="M0 0h10L5 6z"/></svg>
                    </summary>
                    <div class="ep-prose px-5 pb-5 pl-[4.25rem] text-[0.95rem] text-ink-soft">{!! $fq->answer !!}</div>
                </details>
            @endforeach
        </div>
    </div>
</section>
@endif
