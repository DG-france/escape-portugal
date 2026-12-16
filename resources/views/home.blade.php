@extends('layouts.app')

{{-- Home page copied from escapesportugal.com (design, layout and text, 2026-12-15). Sections in the source order:
     hero (eyebrow, headline, counters, survey card), package-name marquee, Explore Portugal, offer band, Choose your
     pace (the three tour types), All-inclusive favourites (tabs + 6 cards a page), Why Choose, reviews, payments,
     partners, articles, request-a-quote band. Counters and review counts are the source's (CONTENT_TO_CONFIRM.md). --}}
@php
    $hmHero = \App\Models\Media::byStem('ep-home-hero') ?? \App\Models\Media::forPath($page->data['hero_image'] ?? null);
    $hmIntro = \App\Models\Media::byStem('ep-home-intro');
    $hmTypes = $tourTypes->keyBy('slug');
    $hmTypeCards = [
        'self-drive' => ['ep-type-self-drive', 24],
        'chauffeur-driven' => ['ep-type-chauffeur', 28],
        'coach-tours' => ['ep-type-coach', 25],
    ];
    // the marquee names, as written on the source
    $hmMarquee = ['Portugal’s Cultural Heart Grand Driving Adventure', 'Chauffeured Land of Charming Contrasts', 'An Elevated Coach Experience Through Historic Spain & Portugal', 'Portugal in Depth with Azores', 'Chauffeured Timeless Cities & Scenic Drives'];
    $hmByType = $packages->groupBy(fn ($p) => $p->tourType?->slug);
    $hmTabs = collect(array_keys($hmTypeCards))->filter(fn ($s) => $hmTypes->has($s) && $hmByType->has($s))->values();
    // texts editable in Admin > Pages > Home (blank = the source's wording, Admin\PageController::HOME_TEXT)
    $hmText = fn (string $k) => filled($page->data[$k] ?? null) ? $page->data[$k] : \App\Http\Controllers\Admin\PageController::HOME_TEXT[$k][1];
    $hmH1 = preg_replace('/\*(.+?)\*/', '<em class="font-normal text-brand-gold-light">$1</em>', e($hmText('hero_h1')));
@endphp

@if($hmHero)
    @push('head')
        <link rel="preload" as="image" href="{{ $hmHero->url(1280) }}" imagesrcset="{{ $hmHero->srcset() }}" imagesizes="100vw" fetchpriority="high">
    @endpush
@endif
@section('transparent_header', '1')

@section('content')
{{-- HERO --}}
<section class="relative isolate overflow-hidden pb-10 pt-28 text-white sm:pb-16 lg:min-h-[55rem] lg:pt-56" aria-labelledby="hero-title">
    @if($hmHero)<x-picture :path="$hmHero->path" priority hires sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover"/>@endif
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-[#0b2d48]/75 via-[#0b2d48]/45 to-[#0b2d48]/10" aria-hidden="true"></div>
    <div class="container-x grid items-center gap-8 lg:grid-cols-[1.2fr_1fr] lg:gap-10">
        <div>
            <p class="ep-eyebrow on-dark">{{ $hmText('hero_eyebrow') }}</p>
            <h1 id="hero-title" class="mt-4 font-display text-[2.6rem] font-medium leading-[1.05] text-white sm:text-6xl lg:text-[3.9rem] xl:text-[4.3rem]">{!! $hmH1 !!}</h1>
            <p class="mt-5 hidden max-w-xl text-lg leading-relaxed text-white/95 sm:block">{{ $hmText('hero_sub') }}</p>
            <dl class="mt-9 hidden max-w-xl grid-cols-4 gap-4 border-t border-white/25 pt-9 sm:grid">
                @foreach([[120, '+', 'Portugal Locations'], [89, '', 'Private Tours'], [15, '', 'Professional Guides'], [182, '+', 'Excellent Reviews']] as [$hmNum, $hmPlus, $hmLabel])
                    <div class="flex flex-col-reverse justify-end">
                        <dt class="mt-4 max-w-[7rem] font-mono text-xs uppercase leading-relaxed tracking-[0.1em] text-white/90">{{ $hmLabel }}</dt>
                        <dd class="font-display text-[2rem] font-medium leading-none"><span data-count-to="{{ $hmNum }}">{{ $hmNum }}</span>{{ $hmPlus }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
        <div><x-hero-survey variant="home"/></div>
    </div>
</section>

{{-- MARQUEE of tour names --}}
<div class="marquee bg-brand-navy-dark py-7" aria-label="Featured tours">
    <ul class="marquee-track items-center">
        @foreach([1, 2] as $hmRound)
            @foreach($hmMarquee as $hmName)
                <li class="flex shrink-0 items-center gap-10 pr-10 font-display text-[1.05rem] font-medium text-white/85" @if($hmRound === 2) aria-hidden="true" @endif>
                    {{ $hmName }}<span class="text-xs text-brand-orange" aria-hidden="true">◆</span>
                </li>
            @endforeach
        @endforeach
    </ul>
</div>

{{-- EXPLORE PORTUGAL --}}
<section class="bg-white py-16 sm:py-24" aria-labelledby="explore-title">
    <div class="container-x grid items-center gap-10 lg:grid-cols-2 lg:gap-20">
        @if($hmIntro)
            <x-picture :path="$hmIntro->path" :alt="$hmIntro->alt ?? ''" sizes="(min-width: 1024px) 45vw, 100vw" class="aspect-[605/367] w-full rounded-2xl object-cover shadow-[0_10px_24px_rgb(0_0_0/0.25)]"/>
        @endif
        <div class="mobile-center">
            @include('partials.ep.title', ['eyebrow' => 'A world of discovery awaits', 'title' => $hmText('explore_title'), 'id' => 'explore-title', 'align' => 'left'])
            <p class="mt-6 text-lg leading-relaxed text-ink-soft">{{ $hmText('explore_text') }}</p>
            <button type="button" class="btn btn-primary btn-lg mt-8" data-title="Request a quote" @click="$store.modal.show({form:'header_modal', ...$el.dataset})">Get Quote Now!</button>
        </div>
    </div>
</section>

@include('partials.ep.offer-band')

{{-- CHOOSE YOUR PACE: the three tour types --}}
<section class="bg-white py-16 sm:py-28" aria-labelledby="pace-title">
    <div class="container-x">
        @include('partials.ep.title', ['eyebrow' => 'Choose your pace', 'title' => $hmText('pace_title'), 'id' => 'pace-title',
            'intro' => $hmText('pace_intro')])
        <ul class="mt-14 grid gap-[1.9rem] md:grid-cols-3">
            @foreach($hmTypeCards as $hmSlug => [$hmStem, $hmReviews])
                @continue(! $hmTypes->has($hmSlug))
                @php $hmType = $hmTypes[$hmSlug]; $hmPhoto = \App\Models\Media::byStem($hmStem) ?? \App\Models\Media::forPath($hmType->image); @endphp
                <li class="flex flex-col bg-white shadow-[0_6px_20px_rgb(0_0_0/0.08)]">
                    <div class="relative">
                        @if($hmPhoto)<x-picture :path="$hmPhoto->path" alt="" sizes="(min-width: 768px) 30vw, 100vw" class="aspect-[410/220] w-full object-cover"/>@endif
                        @if($hmType->icon)
                            <span class="absolute -bottom-10 right-8 grid size-[6.5rem] place-items-center rounded-full border-4 border-white bg-brand-orange">
                                <img src="{{ $hmType->icon }}" alt="" width="56" height="56" loading="lazy" class="size-14">
                            </span>
                        @endif
                    </div>
                    <div class="flex flex-1 flex-col px-5 pb-5 pt-6">
                        <h3 class="font-display text-[1.6rem] font-semibold text-brand-gold-dark">{{ $hmType->name }}</h3>
                        <p class="mt-1 flex items-center gap-2 text-lg text-ink"><x-icon name="calendar" class="size-5 text-brand-orange"/>Custom Built Itinerary</p>
                        <p class="mt-2 flex items-center gap-3 text-sm text-brand-gold-dark"><span aria-label="5 out of 5 stars">★★★★★</span><span class="font-semibold text-ink-soft underline">{{ $hmReviews }} reviews</span></p>
                        <p class="mt-5 flex-1 border-t border-black/15 pt-5 text-[0.95rem] leading-relaxed text-ink-soft">{{ $hmType->summary }}</p>
                        <div class="mt-8 flex items-center justify-between gap-4">
                            <button type="button" class="btn btn-primary min-w-[13rem] max-sm:min-w-0 max-sm:flex-1" data-title="Get a quote" data-subtitle="{{ $hmType->name }}"
                                    @click="$store.modal.show({form:'header_modal', ...$el.dataset})">Get a Quote</button>
                            <a href="{{ route('tours.show', $hmType->slug) }}" class="font-alt font-semibold text-brand-orange-dark underline underline-offset-4 hover:text-brand-red">More Info<span class="sr-only">: {{ $hmType->name }}</span></a>
                        </div>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
</section>

{{-- ALL-INCLUSIVE FAVOURITES: a tab per tour type, six cards a page --}}
@if($hmTabs->isNotEmpty())
<section class="bg-white pb-16 sm:pb-28" aria-labelledby="favourites-title" x-data="{ tab: '{{ $hmTabs->first() }}', page: 1 }">
    <div class="container-x">
        @include('partials.ep.title', ['eyebrow' => 'All-inclusive favourites', 'title' => $hmText('favourites_title'), 'id' => 'favourites-title', 'align' => 'left'])
        <div class="mt-4 flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
            <p class="max-w-3xl text-lg leading-relaxed text-ink-soft">{{ $hmText('favourites_intro') }}</p>
            <div class="flex flex-wrap gap-2" role="tablist" aria-label="Tour type">
                @foreach($hmTabs as $hmSlug)
                    <button type="button" role="tab" id="tab-{{ $hmSlug }}" aria-controls="panel-{{ $hmSlug }}"
                            :aria-selected="tab === '{{ $hmSlug }}'" aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                            @click="tab = '{{ $hmSlug }}'; page = 1"
                            class="rounded-full px-4 py-2 font-ui font-semibold transition {{ $loop->first ? 'bg-brand-orange-dark text-white' : 'text-brand-orange-dark' }}"
                            :class="tab === '{{ $hmSlug }}' ? 'bg-brand-orange-dark text-white' : 'text-brand-orange-dark hover:bg-brand-sand'">
                        {{ $hmTypes[$hmSlug]->name }}
                    </button>
                @endforeach
            </div>
        </div>
        @foreach($hmTabs as $hmSlug)
            @php $hmPages = $hmByType[$hmSlug]->chunk(6); @endphp
            <div id="panel-{{ $hmSlug }}" role="tabpanel" aria-labelledby="tab-{{ $hmSlug }}" x-show="tab === '{{ $hmSlug }}'" @if(! $loop->first) style="display:none" @endif>
                @foreach($hmPages as $hmPage => $hmChunk)
                    <ul class="mt-10 grid gap-[1.9rem] sm:grid-cols-2 lg:grid-cols-3" x-show="page === {{ $hmPage + 1 }}" @if($hmPage > 0) style="display:none" @endif>
                        @foreach($hmChunk as $hmPackage)<li><x-package-card :package="$hmPackage"/></li>@endforeach
                    </ul>
                @endforeach
                @if($hmPages->count() > 1)
                    <nav class="mt-8 flex justify-center gap-3 font-ui" aria-label="{{ $hmTypes[$hmSlug]->name }} pages">
                        @foreach($hmPages as $hmPage => $hmChunk)
                            <button type="button" class="px-1 {{ $hmPage === 0 ? 'text-ink' : 'text-brand-red' }}" :class="page === {{ $hmPage + 1 }} ? 'text-ink' : 'text-brand-red hover:underline'"
                                    :aria-current="page === {{ $hmPage + 1 }} ? 'page' : null" @click="page = {{ $hmPage + 1 }}">
                                <span class="sr-only">Page </span>{{ $hmPage + 1 }}
                            </button>
                        @endforeach
                    </nav>
                @endif
            </div>
        @endforeach
    </div>
</section>
@endif

@include('partials.ep.why-choose')
@include('partials.ep.reviews', ['reviewItems' => $testimonials])
@include('partials.ep.payments', ['paymentsLayout' => 'home'])
@include('partials.ep.partners')
@include('partials.ep.articles')
@include('partials.ep.quote-band')
@endsection
