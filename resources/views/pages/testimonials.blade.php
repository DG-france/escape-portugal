@extends('layouts.app')

{{-- Testimonials copied from escapesportugal.com/testimonials (2026-12-15): survey hero, every active review (Admin >
     Testimonials), adventure counters, payments, partners. The source's newsletter box is not copied (no newsletter here). --}}
@section('content')
@include('partials.ep.survey-hero', ['heroStem' => 'ep-hero-testimonials', 'heroTitle' => 'Testimonials', 'heroMode' => 'inner',
    'heroText' => 'See What Travellers From Around The World Are Saying About Their Portugal Journeys With Escapes Portugal.'])

@if($testimonials->isNotEmpty())
    @include('partials.ep.reviews', ['reviewItems' => $testimonials])
@else
    <section class="bg-brand-mist py-16 text-center"><p class="text-ink-soft">Reviews from our travellers will appear here soon.</p></section>
@endif
@include('partials.ep.adventure-band')
@include('partials.ep.payments', ['paymentsLayout' => 'cards'])
@include('partials.ep.partners')
@include('partials.ep.quote-band')
@endsection
