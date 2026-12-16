{{-- "Why travel with us / Why Choose Escapes Portugal?" band of the home page, copied from escapesportugal.com: seven white
     cards (4 + 3, centred) with navy icon tiles (gold line icons, the source's motifs) on the shaded cliff photo. Swipe row below md.
     whyLayout 'about' (About Us): the same seven points on a rounded navy band, white icons why-1..7.png, Playfair title. --}}
@php
    $wcPhoto = \App\Models\Media::byStem('ep-why-band');
    $wcItems = [
        ['globe', 'Curated Journeys', 'Every tour highlights Portugal’s best — from hidden villages to iconic coastal landmarks.'],
        ['sparkle', 'Local Insights', 'Our team shares authentic recommendations, cultural depth, and real insider access.'],
        ['adjust', 'Tailored for You', 'Choose from self-drive, chauffeur-driven, or coach tours designed around your travel style.'],
        ['diamond', 'Exceptional Value', 'Flexible options across boutique, premium, and comfort levels for smart travel planning.'],
        ['calendar', 'Effortless Planning', 'From routes to reservations, we manage the details for a seamless experience.'],
        ['photo', 'Moments That Matter', 'Sunset coastlines, vineyard tastings, and historic streets that stay with you.'],
        ['headset', '24/7 Support', 'Our travel specialists are available before, during, and after your journey.'],
    ];
@endphp
@if(($whyLayout ?? 'home') === 'about')
<section class="bg-white" aria-labelledby="why-choose-title">
    <div class="rounded-t-[4rem] bg-brand-navy px-4 py-16 sm:rounded-t-[6rem] sm:py-20">
        <div class="container-x">
            @include('partials.ep.title', ['title' => 'Why Choose Escapes Portugal?', 'id' => 'why-choose-title', 'dark' => true, 'serif' => true])
            <ul class="mx-auto mt-12 flex max-w-6xl flex-wrap justify-center gap-x-6 gap-y-10">
                @foreach($wcItems as $n => [$wcIcon, $wcTitle, $wcText])
                    <li class="w-[calc(50%-0.75rem)] text-center text-white lg:w-[calc(25%-1.15rem)]">
                        <img src="{{ asset('images/site/why-'.($n + 1).'.png') }}" alt="" width="40" height="40" loading="lazy" class="mx-auto size-10">
                        <h3 class="mt-4 font-serif text-lg font-bold text-white">{{ $wcTitle }}</h3>
                        <p class="mx-auto mt-2 max-w-[15rem] font-alt text-sm leading-snug text-white/90">{{ $wcText }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</section>
@else
<section class="relative isolate overflow-hidden py-16 sm:py-24" aria-labelledby="why-choose-title">
    @if($wcPhoto)<x-picture :path="$wcPhoto->path" alt="" sizes="100vw" class="absolute inset-0 -z-10 h-full w-full object-cover"/>@endif
    <div class="absolute inset-0 -z-10 bg-[#0b2d48]/80" aria-hidden="true"></div>
    <div class="container-x">
        @include('partials.ep.title', ['eyebrow' => 'Why travel with us', 'title' => 'Why Choose Escapes Portugal?', 'id' => 'why-choose-title', 'dark' => true,
            'intro' => 'Choosing the right travel company makes all the difference between an ordinary trip and a lifetime experience.'])
        <ul class="mt-12 flex snap-x snap-mandatory gap-5 overflow-x-auto pb-2 md:flex-wrap md:justify-center md:overflow-visible" data-carousel="sm" data-carousel-light>
            @foreach($wcItems as [$wcIcon, $wcTitle, $wcText])
                <li class="w-[80%] shrink-0 snap-start rounded-[1.4rem] bg-white p-6 shadow-sm sm:w-[46%] md:w-[calc(50%-0.7rem)] lg:w-[calc(25%-0.95rem)]">
                    <span class="grid size-[3.3rem] place-items-center rounded-xl bg-[#13284a]">
                        <x-icon :name="$wcIcon" class="size-6 text-brand-gold"/>
                    </span>
                    <h3 class="mt-5 font-ui text-xl font-semibold text-[#12263f]">{{ $wcTitle }}</h3>
                    <p class="mt-3 text-[0.95rem] leading-relaxed text-ink-soft">{{ $wcText }}</p>
                </li>
            @endforeach
        </ul>
    </div>
</section>
@endif
