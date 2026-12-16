@extends('layouts.app')

{{-- One travel style (Admin > Travel styles; escapesportugal.com has none, so these pages only exist once one is added):
     survey hero, about text, its packages, other styles, its own reviews (else the general ones), its own FAQs (else the
     general ones), request-a-quote band. --}}
@section('content')
@include('partials.ep.survey-hero', ['heroPath' => $style->image, 'heroStem' => 'ep-hero-blog', 'heroTitle' => $style->name.' Tours of Portugal',
    'heroText' => $style->summary, 'heroMode' => 'inner'])

@if($style->description)
<section class="bg-white py-16 sm:py-20" aria-labelledby="about-style">
    <div class="container-x max-w-3xl">
        @include('partials.ep.title', ['eyebrow' => $style->name, 'title' => 'Portugal for '.$style->name.' Travelers', 'id' => 'about-style'])
        <div class="ep-prose mx-auto mt-6">{!! $style->description !!}</div>
    </div>
</section>
@endif

<section class="bg-brand-mist py-16 sm:py-20" aria-labelledby="style-pkgs">
    <div class="container-x">
        @include('partials.ep.title', ['title' => $style->name.' Packages', 'id' => 'style-pkgs'])
        @if($packages->isEmpty())<p class="mt-8 text-center text-ink-soft">No packages listed here yet. Ask us for a tailored trip.</p>
        @else<div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">@foreach($packages as $p)<x-package-card :package="$p"/>@endforeach</div>@endif
    </div>
</section>

@if($others->isNotEmpty())
<section class="bg-white py-16 sm:py-20" aria-labelledby="style-more">
    <div class="container-x">
        @include('partials.ep.title', ['title' => 'Other Ways to See Portugal', 'id' => 'style-more'])
        <div class="mt-10">@include('partials.ep.tiles', ['tileItems' => $others, 'tileRoute' => 'travel-styles.show'])</div>
    </div>
</section>
@endif

@include('partials.ep.reviews', ['reviewItems' => $testimonials, 'reviewsTitle' => $testimonials->first()?->travel_style_id === $style->id ? 'What Travelers Say About '.$style->name.' Trips' : null])
@include('partials.ep.faq-list', ['faqItems' => $faqs, 'faqHeading' => $ownFaqs ? 'Questions About '.$style->name.' Trips' : 'Frequently Asked Questions'])
@include('partials.ep.quote-band')
@endsection
