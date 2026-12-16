{{-- The four round navy icons under the hero, as on escapesportugal.com. featuresLayout 'row' (tour type pages: icon
     left of the text, compact) or 'centered' (About Us: bigger, centred). The two pages word the texts differently. --}}
@php
    $fCentered = ($featuresLayout ?? 'row') === 'centered';
    $fItems = $fCentered ? [
        ['Timeless Culture & Coastal Beauty', 'Historic cities, golden beaches, and authentic local life in one journey.'],
        ['Slow Travel, Rich Experiences', 'Savor food, wine, and traditions at a relaxed, soulful pace.'],
        ['Affordable Luxury In Europe', 'World-class experiences without the high European price tag.'],
        ['Seamless Journeys, Local Insight', 'Thoughtfully curated routes guided by local expertise.'],
    ] : [
        ['Timeless Culture & Coastal Beauty', 'Explore ancient villages and golden shores at your own pace.'],
        ['Slow Travel, Rich Experiences', 'Savor food, wine, and traditions at a relaxed, soulful pace.'],
        ['Affordable Luxury In Europe', 'Historic cities, golden beaches, and authentic local life in one journey.'],
        ['Seamless Journeys, Local Insight', 'Thoughtfully curated routes guided by local expertise.'],
    ];
@endphp
<section class="bg-white {{ $fCentered ? 'py-16 sm:py-24' : 'py-8' }}" aria-label="Why travel Portugal with us">
    <ul class="container-x grid grid-cols-2 gap-x-6 gap-y-8 lg:grid-cols-4">
        @foreach($fItems as $n => [$fTitle, $fText])
            <li class="{{ $fCentered ? 'text-center' : 'flex flex-col items-center gap-3 text-center sm:flex-row sm:items-start sm:text-left' }}">
                <img src="{{ asset('images/site/feature-'.($n + 1).'.png') }}" alt="" width="94" height="94" loading="lazy"
                     class="{{ $fCentered ? 'mx-auto size-24' : 'size-[4.5rem] shrink-0' }}">
                <div class="{{ $fCentered ? 'mx-auto mt-6 max-w-[15rem]' : 'sm:pl-4' }}">
                    <h3 class="font-serif font-bold leading-tight text-ink {{ $fCentered ? 'text-[1.35rem]' : 'text-lg' }}">{{ $fTitle }}</h3>
                    <p class="mt-1.5 font-alt text-[0.95rem] leading-snug text-[#666] {{ $fCentered ? 'mt-4' : '' }}">{{ $fText }}</p>
                </div>
            </li>
        @endforeach
    </ul>
</section>
