@extends('layouts.app')

{{-- Content pages made in Admin > Pages (/{slug}, template "content"): survey hero with the page title (photo: the
     page's og_image, else the blog hero), the text, request-a-quote band. --}}
@section('content')
@include('partials.ep.survey-hero', ['heroPath' => $page->og_image, 'heroStem' => 'ep-hero-blog', 'heroTitle' => $h1, 'heroMode' => 'inner'])

<section class="bg-white py-14 sm:py-16">
    <div class="container-x max-w-4xl">
        <div class="ep-prose font-alt">{!! $content !!}</div>
    </div>
</section>

@include('partials.ep.quote-band')
@endsection
