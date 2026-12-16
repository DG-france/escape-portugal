@extends('layouts.app')

{{-- Thank-you page copied from escapesportugal.com/thank-you (2026-12-15): photo band "THANK YOU", rooster icon, the
     source's line, "Back To Homepage", request-a-quote band. Every enquiry form lands here. --}}
@php $tyHero = \App\Models\Media::byStem('ep-hero-thanks'); @endphp

@section('content')
<section class="relative isolate overflow-hidden py-24 text-center text-white sm:py-32" aria-labelledby="hero-title">
    @if($tyHero)<x-picture :path="$tyHero->path" priority sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover"/>@endif
    <div class="absolute inset-0 -z-10 bg-[#1b2433]/50" aria-hidden="true"></div>
    <h1 id="hero-title" class="font-ui text-4xl font-bold uppercase text-white sm:text-5xl">Thank You</h1>
</section>

<section class="bg-white py-16 sm:py-20">
    <div class="container-x max-w-xl text-center">
        <img src="{{ asset('images/site/rooster.png') }}" alt="" width="96" height="96" class="mx-auto size-24">
        <p class="mt-6 font-ui text-xl leading-snug text-[#333] sm:text-2xl">Congratulations on taking your first step to your dream vacation to Portugal.</p>
        <a href="{{ route('home') }}" class="btn btn-primary btn-square mt-6">Back To Homepage</a>
    </div>
</section>

@include('partials.ep.quote-band')

{{-- Ads conversion hook: fires once, only straight after a real submission. Attach the Google Ads conversion to this event in GTM. --}}
@if(!empty($done) && !empty($done['id']))
    <script>
        window.dataLayer = window.dataLayer || [];
        window.dataLayer.push({ event: 'enquiry_thank_you', form_name: @json($done['form']), package_name: @json($done['package']), enquiry_id: @json($done['id']) });
    </script>
@endif
@endsection
