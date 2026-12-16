@extends('layouts.app')

{{-- /packages, laid out like escapesportugal.com/packages: grey title band, Tour Type filter on the left, card grid.
     The source page is an unfinished New Zealand template ("New Zealand's Best Tours", a placeholder "$200" on every
     card): its NZ wording is replaced with Portugal and no placeholder price is shown (CONTENT_TO_CONFIRM.md). --}}
@section('content')
<section class="bg-[#6f6f6f] py-16 text-center text-white sm:py-20" aria-labelledby="packages-title">
    <div class="container-x max-w-3xl">
        <h1 id="packages-title" class="font-ui text-3xl font-bold uppercase leading-tight text-white sm:text-[2.6rem]">Portugal’s Best Tours, Built for You</h1>
        <p class="mt-4 font-ui text-lg leading-snug">Have questions or need help planning your trip? Our team is here to assist you every step of the way.</p>
    </div>
</section>

<section class="bg-white py-14 sm:py-16" aria-labelledby="packages-intro">
    <div class="container-x">
        <h2 id="packages-intro" class="font-alt text-2xl font-semibold text-ink sm:text-3xl">Your Dream Trip to Portugal Starts Here</h2>
        <p class="mt-4 max-w-5xl font-alt leading-relaxed text-ink-soft">Explore Portugal’s most iconic routes on self-drive, chauffeur-driven and coach tours, with carefully curated itineraries, trusted accommodations, and seamless planning — everything needed for a remarkable Portugal journey.</p>

        <div class="mt-10 grid gap-8 lg:grid-cols-[13rem_1fr]">
            <nav aria-label="Filter by tour type" class="self-start rounded bg-white p-5 shadow-[0_4px_14px_rgb(0_0_0/0.1)]">
                <h3 class="font-alt font-semibold text-ink">Tour Type</h3>
                <ul class="mt-3 space-y-2 font-alt text-sm">
                    <li><a href="{{ route('packages.index') }}" @if(! $type) aria-current="page" @endif class="{{ ! $type ? 'font-semibold text-brand-red' : 'text-ink-soft hover:text-brand-red' }}">All tours</a></li>
                    @foreach($types as $pxType)
                        <li><a href="{{ route('packages.index', ['type' => $pxType->slug]) }}" @if($type?->id === $pxType->id) aria-current="page" @endif
                               class="{{ $type?->id === $pxType->id ? 'font-semibold text-brand-red' : 'text-ink-soft hover:text-brand-red' }}">{{ $pxType->name }}</a></li>
                    @endforeach
                </ul>
            </nav>
            <div>
                @if($packages->isEmpty())
                    <p class="text-ink-soft">No tours to show yet.</p>
                @else
                    <ul class="grid gap-[1.9rem] sm:grid-cols-2 xl:grid-cols-3">
                        @foreach($packages as $pxPackage)<li><x-package-card :package="$pxPackage"/></li>@endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>
</section>

@include('partials.ep.quote-band')
@endsection
