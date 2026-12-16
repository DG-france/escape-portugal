@extends('layouts.app')

{{-- /travel-styles: escapesportugal.com has no travel style pages, so this page 404s until a style is added in
     Admin > Travel styles. Then: survey hero, one tile per style, reviews, request-a-quote band. --}}
@section('content')
@include('partials.ep.survey-hero', ['heroPath' => $styles->first()?->image, 'heroStem' => 'ep-hero-blog', 'heroTitle' => 'Travel Styles',
    'heroText' => 'Choose how you like to travel and see the Portugal tours planned around it.', 'heroMode' => 'inner'])

<section class="bg-white py-16 sm:py-20" aria-labelledby="style-list">
    <div class="container-x">
        @include('partials.ep.title', ['eyebrow' => 'Travel styles', 'title' => 'How Would You Like to Travel?', 'id' => 'style-list'])
        <div class="mt-10">@include('partials.ep.tiles', ['tileItems' => $styles, 'tileRoute' => 'travel-styles.show'])</div>
    </div>
</section>

@include('partials.ep.reviews', ['reviewItems' => $testimonials])
@include('partials.ep.quote-band')
@endsection
