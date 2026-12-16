{{-- "Real Reviews / What Travelers Are Saying About Our Tours", copied from escapesportugal.com: white cards on grey with
     stars, the review, the name and the source's date line ("3 days ago", stored in testimonials.source). Only active
     reviews; nothing is shown when there are none. Optional $reviewItems (collection) overrides the general list. --}}
@php $rvItems = $reviewItems ?? \App\Models\Testimonial::forPage(); @endphp
@if($rvItems->isNotEmpty())
<section class="bg-brand-mist py-16 sm:py-24" aria-labelledby="reviews-title">
    <div class="container-x">
        @include('partials.ep.title', ['eyebrow' => 'Real Reviews', 'title' => $reviewsTitle ?? 'What Travelers Are Saying About Our Tours', 'id' => 'reviews-title'])
        <ul class="mt-10 flex snap-x snap-mandatory gap-5 overflow-x-auto pb-2 md:grid md:grid-cols-3 md:overflow-visible" data-carousel="sm">
            @foreach($rvItems as $rv)
                <li class="flex w-[85%] shrink-0 snap-start flex-col rounded-2xl border border-black/5 bg-white p-5 sm:w-[60%] md:w-auto">
                    <p class="text-sm tracking-wide text-[#f0a323]" aria-label="5 out of 5 stars">★★★★★</p>
                    <p class="mt-5 flex-1 font-ui text-[0.95rem] leading-relaxed text-[#333]">{{ $rv->quote }}</p>
                    <p class="mt-6 flex items-baseline justify-between gap-3 border-t border-black/10 pt-6">
                        <span class="font-ui font-semibold text-[#111]">{{ $rv->name }}</span>
                        @if($rv->source)<span class="text-xs text-ink-soft">{{ $rv->source }}</span>@endif
                    </p>
                </li>
            @endforeach
        </ul>
    </div>
</section>
@endif
