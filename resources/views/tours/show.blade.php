@extends('layouts.app')

{{-- Tour type pages copied from escapesportugal.com (/self-drive, /chauffeur-driven, /coach-tours; 2026-12-15): survey
     hero "FIND THE BEST VALUE <type> / TRIP TO PORTUGAL", the four feature icons, the pale-blue intro (tour type
     description: its <h2> is the title, the rest the text; photo ep-intro-<type>), every published package of the type,
     offer band, coach only: "Why Choose Our Coach Vacations?" + "Round-the-Clock Support", adventure counters, reviews,
     payments, partners, articles, request-a-quote band. --}}
@php
    $tsKey = ['self-drive' => 'self-drive', 'chauffeur-driven' => 'chauffeur', 'coach-tours' => 'coach'][$type->slug] ?? $type->slug;
    $tsHeroLine = ['self-drive' => 'Self Drive', 'chauffeur-driven' => 'Chauffeur-Driven', 'coach-tours' => 'Coach Tour'][$type->slug] ?? $type->name;
    $tsHero = \App\Models\Media::byStem('ep-hero-'.$tsKey) ?? \App\Models\Media::forPath($type->image);
    $tsIntroPhoto = \App\Models\Media::byStem('ep-intro-'.$tsKey);
    preg_match('~<h2[^>]*>(.*?)</h2>~is', (string) $type->description, $tsM);
    $tsIntroTitle = isset($tsM[1]) ? html_entity_decode(strip_tags($tsM[1])) : $type->name;
    $tsIntroBody = trim(preg_replace('~<h2[^>]*>.*?</h2>~is', '', (string) $type->description));
    $tsCoach = $type->slug === 'coach-tours';
@endphp

@section('content')
@include('partials.ep.survey-hero', ['heroPath' => $tsHero?->path, 'heroTitle' => "Find the best value\n".$tsHeroLine, 'heroMode' => 'type'])
@include('partials.ep.features', ['featuresLayout' => 'row'])

{{-- INTRO --}}
<section class="bg-brand-sky py-16 sm:py-20" aria-labelledby="type-intro-title">
    <div class="container-x grid items-center gap-10 lg:grid-cols-2 lg:gap-12">
        @if($tsIntroPhoto)
            <x-picture :path="$tsIntroPhoto->path" :alt="$tsIntroPhoto->alt ?? ''" sizes="(min-width: 1024px) 45vw, 100vw" class="aspect-[625/338] w-full rounded object-cover"/>
        @endif
        <div class="mobile-center">
            @include('partials.ep.title', ['title' => $tsIntroTitle, 'id' => 'type-intro-title', 'align' => 'left', 'serif' => true])
            <div class="ep-prose mt-6 font-alt text-[1.05rem] text-ink-soft">{!! $tsIntroBody !!}</div>
            <button type="button" class="btn btn-primary btn-square btn-lg mt-8 min-w-[17rem]" data-title="Request a quote" data-subtitle="{{ $type->name }}"
                    @click="$store.modal.show({form:'header_modal', ...$el.dataset})">Get Quote Now!</button>
        </div>
    </div>
</section>

{{-- PACKAGES --}}
<section class="bg-white py-16 sm:py-24" aria-labelledby="type-packages-title">
    <div class="container-x">
        <h2 id="type-packages-title" class="sr-only">{{ $type->name }} tours of Portugal</h2>
        @if($packages->isEmpty())
            <p class="text-center text-ink-soft">New {{ strtolower($type->name) }} tours are on the way. <button type="button" class="font-semibold text-brand-red underline" data-title="Request a quote" @click="$store.modal.show({form:'header_modal', ...$el.dataset})">Ask us for a quote</button>.</p>
        @else
            <ul class="grid gap-[1.9rem] sm:grid-cols-2 lg:grid-cols-3">
                @foreach($packages as $tsPackage)<li><x-package-card :package="$tsPackage"/></li>@endforeach
            </ul>
        @endif
    </div>
</section>

@include('partials.ep.offer-band')

@if($tsCoach)
    {{-- WHY CHOOSE OUR COACH VACATIONS? --}}
    <section class="bg-white py-16 sm:py-24" aria-labelledby="coach-why-title">
        <div class="container-x">
            <h2 id="coach-why-title" class="text-center font-ui text-3xl font-semibold text-[#555] sm:text-[2.6rem]">Why Choose Our Coach Vacations?</h2>
            <ul class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach([
                    ['24/7 Support', 'Reliable customer support available anytime, giving you peace of mind throughout your entire trip.'],
                    ['Seamless Travel', 'Expert itineraries planned with care to ensure your journey stays smooth, organized, and stress-free.'],
                    ['Travel with Adventurers', 'Meet fellow travelers who share your love for exploring new places and enjoying meaningful moments.'],
                    ['Comfort & Safety', 'Spacious coaches and skilled drivers ensure comfort and safety from the start of your trip to the end.'],
                ] as [$tsCardTitle, $tsCardText])
                    <li class="rounded-md bg-brand-navy-soft px-8 py-10 text-white shadow-sm">
                        <h3 class="max-w-[10rem] font-ui text-[1.75rem] font-semibold leading-tight text-white">{{ $tsCardTitle }}</h3>
                        <p class="mt-6 font-ui text-[1.05rem] leading-snug">{{ $tsCardText }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- ROUND-THE-CLOCK SUPPORT --}}
    @php $tsSupport = \App\Models\Media::byStem('ep-support-coach'); @endphp
    <section class="bg-brand-sky py-16 sm:py-24" aria-labelledby="coach-support-title">
        <div class="container-x grid items-center gap-10 lg:grid-cols-2 lg:gap-12">
            <div class="mobile-center">
                @include('partials.ep.title', ['title' => 'Enjoy Our Coach Tours With Round-the-Clock Support', 'id' => 'coach-support-title', 'align' => 'left', 'serif' => true])
                <p class="mt-8 font-alt text-[1.05rem] leading-relaxed text-ink-soft">Travel should be about discovery and enjoyment — not managing logistics. Our Portugal coach tours with round-the-clock support are designed to give you complete confidence from arrival to departure.</p>
                <h3 class="mt-10 font-alt text-[1.05rem] font-semibold text-ink">What Round-the-Clock Support Means for You:</h3>
                <ul class="mt-6 space-y-3 text-left text-[1.05rem] leading-relaxed text-ink-soft">
                    @foreach([
                        ['24/7 Support', 'Assistance available at any time, wherever you are in Portugal.'],
                        ['Reliable Service', 'Modern, well-maintained coaches focused on comfort and safety.'],
                        ['Seamless Itineraries', 'Carefully organised routes with stays, select meals, and experiences arranged.'],
                        ['Peace of Mind', 'Flexible coordination if plans change along the way.'],
                        ['Local Expertise', 'Experienced guides and support teams who truly know Portugal.'],
                    ] as [$tsPoint, $tsPointText])
                        <li class="flex gap-3"><span class="mt-[0.6rem] size-2 shrink-0 rounded-full border-2 border-ink" aria-hidden="true"></span><span><strong class="font-semibold text-[#555]">{{ $tsPoint }}</strong> – {{ $tsPointText }}</span></li>
                    @endforeach
                </ul>
                <button type="button" class="btn btn-primary btn-square btn-lg mt-8 min-w-[17rem]" data-title="Request a quote" data-subtitle="{{ $type->name }}"
                        @click="$store.modal.show({form:'header_modal', ...$el.dataset})">Get Quote Now!</button>
            </div>
            @if($tsSupport)
                <x-picture :path="$tsSupport->path" :alt="$tsSupport->alt ?? ''" sizes="(min-width: 1024px) 45vw, 100vw" class="aspect-[4/3] w-full rounded object-cover"/>
            @endif
        </div>
    </section>
@endif

@include('partials.ep.adventure-band')
@include('partials.ep.reviews', ['reviewItems' => $testimonials])
@include('partials.ep.payments', ['paymentsLayout' => 'cards'])
@include('partials.ep.partners')
@include('partials.ep.articles', ['articlesSerif' => true])
@include('partials.ep.quote-band')
@endsection
