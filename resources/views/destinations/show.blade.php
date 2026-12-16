@extends('layouts.app')

{{-- One destination (Admin > Destinations; escapesportugal.com has none, so these pages only exist once one is added):
     survey hero, about text and places, the packages listed on it, more destinations, its own reviews (else the general
     ones), its own FAQs (else the general ones), request-a-quote band. --}}
@section('content')
@include('partials.ep.survey-hero', ['heroPath' => $destination->image, 'heroStem' => 'ep-hero-blog', 'heroTitle' => $destination->name,
    'heroText' => $destination->tagline ?: $destination->summary, 'heroMode' => 'inner'])
@php $dsPlaces = $destination->placeList(); @endphp

<section class="bg-white py-16 sm:py-20" aria-labelledby="about-dest">
    <div class="container-x max-w-3xl text-center">
        @include('partials.ep.title', ['eyebrow' => 'About '.$destination->name, 'title' => 'Discover '.$destination->name, 'id' => 'about-dest'])
        @if($destination->description)<div class="ep-prose mx-auto mt-6 text-left">{!! $destination->description !!}</div>
        @elseif($destination->summary)<p class="mt-6 text-lg text-ink-soft">{{ $destination->summary }}</p>@endif
        @if($dsPlaces)
            <ul class="mt-8 flex flex-wrap justify-center gap-2" aria-label="Places in {{ $destination->name }}">
                @foreach($dsPlaces as [$dsName, $dsNote])
                    <li class="rounded-full bg-brand-sky-light px-3.5 py-1.5 text-sm font-semibold text-brand-navy" @if($dsNote) title="{{ $dsNote }}" @endif>{{ $dsName }}</li>
                @endforeach
            </ul>
        @endif
        <button type="button" class="btn btn-primary btn-caps mt-8" data-title="Get a quote: {{ $destination->name }}" data-prefill="Interested in: {{ $destination->name }}."
                @click="$store.modal.show({form:'header_modal', ...$el.dataset})">Get Free Quote</button>
    </div>
</section>

<section class="bg-brand-mist py-16 sm:py-20" aria-labelledby="dest-pkgs">
    <div class="container-x">
        @include('partials.ep.title', ['title' => 'Tours That Visit '.$destination->name, 'id' => 'dest-pkgs'])
        @if($packages->isEmpty())<p class="mt-8 text-center text-ink-soft">No packages listed here yet. Ask us for a tailored trip.</p>
        @else<div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">@foreach($packages as $p)<x-package-card :package="$p"/>@endforeach</div>@endif
    </div>
</section>

@if($others->isNotEmpty())
<section class="bg-white py-16 sm:py-20" aria-labelledby="dest-more">
    <div class="container-x">
        @include('partials.ep.title', ['title' => 'More Destinations', 'id' => 'dest-more'])
        <div class="mt-10">@include('partials.ep.tiles', ['tileItems' => $others, 'tileRoute' => 'destinations.show'])</div>
    </div>
</section>
@endif

@include('partials.ep.reviews', ['reviewItems' => $testimonials, 'reviewsTitle' => $testimonials->first()?->destination_id === $destination->id ? 'What Travelers Say About '.$destination->name : null])
@include('partials.ep.faq-list', ['faqItems' => $faqs, 'faqHeading' => $ownFaqs ? 'Questions About '.$destination->name : 'Frequently Asked Questions'])
@include('partials.ep.quote-band')
@endsection
