@extends('layouts.app')

{{-- /destinations: escapesportugal.com has no destination pages, so this page 404s until a destination is added in
     Admin > Destinations. Then: survey hero, one tile per destination, reviews, request-a-quote band. --}}
@section('content')
@include('partials.ep.survey-hero', ['heroPath' => $destinations->first()?->image, 'heroStem' => 'ep-hero-blog', 'heroTitle' => 'Portugal Destinations',
    'heroText' => 'Pick a place and see the tours that go there.', 'heroMode' => 'inner'])

<section class="bg-white py-16 sm:py-20" aria-labelledby="dest-list">
    <div class="container-x">
        @include('partials.ep.title', ['eyebrow' => 'Destinations', 'title' => 'Where Would You Like to Go?', 'id' => 'dest-list'])
        <div class="mt-10">@include('partials.ep.tiles', ['tileItems' => $destinations, 'tileRoute' => 'destinations.show'])</div>
    </div>
</section>

@include('partials.ep.reviews', ['reviewItems' => $testimonials])
@include('partials.ep.quote-band')
@endsection
