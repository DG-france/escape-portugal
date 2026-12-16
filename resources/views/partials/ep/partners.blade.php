{{-- "Trusted Network / Our Partners", copied from escapesportugal.com: the sister-brand logos (public/images/partners,
     white on the dotted deep-navy band, thin dividers), in a scrolling row. --}}
@php
    $ptLogos = [
        'go-irish-tours' => 'Go Irish Tours', 'go-euro-golf' => 'Go Euro Golf', 'stagit' => 'STAGIT.ie',
        'go-scottish-tours' => 'Go Scottish Tours', 'go-iceland-tours' => 'Go Iceland Tours', 'henit' => 'HENIT.ie',
        'go-asian-tours' => 'Go Asian Tours', 'go-rail-travel' => 'Go Rail Travel', 'go-italia-trips' => 'Go Italia Trips',
    ];
@endphp
<section class="ep-dots py-16 sm:py-24" aria-labelledby="partners-title">
    <div class="container-x">
        @include('partials.ep.title', ['eyebrow' => 'Trusted Network', 'title' => 'Our Partners', 'id' => 'partners-title', 'dark' => true])
    </div>
    <div class="marquee mt-12" aria-label="Partner brands">
        <ul class="marquee-track flex w-max items-center">
            @foreach([1, 2] as $ptRound)
                @foreach($ptLogos as $ptFile => $ptName)
                    <li class="flex h-14 w-60 shrink-0 items-center justify-center border-r border-white/15 px-10" @if($ptRound === 2) aria-hidden="true" @endif>
                        <img src="{{ asset('images/partners/'.$ptFile.'.png') }}" alt="{{ $ptRound === 1 ? $ptName : '' }}" loading="lazy" class="max-h-14 w-auto max-w-full object-contain">
                    </li>
                @endforeach
            @endforeach
        </ul>
    </div>
</section>
