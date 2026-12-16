{{-- "Special Offers for All Travelers" band, copied from escapesportugal.com: picnic photo with the "Get $1,000 Off" badge,
     navy panel, "Get Offer Now!" opens the quote form. The offer wording is the source's (listed in CONTENT_TO_CONFIRM.md). --}}
@php $oPhoto = \App\Models\Media::byStem('ep-offer'); @endphp
<section class="bg-white py-10 sm:py-14" aria-labelledby="offer-title">
    <div class="container-x">
        <div class="grid overflow-hidden rounded-xl bg-[#13284a] shadow-[0_10px_24px_rgb(0_0_0/0.25)] md:grid-cols-[0.95fr_1.25fr]">
            <div class="relative min-h-52">
                @if($oPhoto)<x-picture :path="$oPhoto->path" alt="" sizes="(min-width: 768px) 40vw, 100vw" class="absolute inset-0 h-full w-full object-cover"/>@endif
                <img src="{{ asset('images/site/offer-badge.webp') }}" alt="Get $1,000 off" width="160" height="160" loading="lazy" class="absolute right-0 top-1/2 h-auto w-32 -translate-y-1/2 translate-x-[40%] max-md:right-4 max-md:translate-x-0 sm:w-40">
            </div>
            <div class="px-6 py-8 text-white sm:px-12 sm:py-9 md:pl-24">
                <h2 id="offer-title" class="font-display text-[1.9rem] font-semibold leading-tight text-white sm:text-[2.6rem]">Special Offers for All Travelers</h2>
                <p class="mt-3 max-w-xl font-sans text-lg leading-relaxed">Save up to $1,000 on your 2026 autumn tour! Reserve by April 10th and secure your dream vacation. It’s time to explore Portugal!</p>
                <button type="button" class="btn btn-primary mt-6" data-title="Special Offers for All Travelers" @click="$store.modal.show({form:'header_modal', ...$el.dataset})">Get Offer Now!</button>
            </div>
        </div>
    </div>
</section>
