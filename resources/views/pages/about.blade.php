@extends('layouts.app')

{{-- About Us copied from escapesportugal.com/about-us (2026-12-15): survey hero (photo ep-intro-coach, as on the source),
     the four feature icons, "Our Story, Your Adventure" with three photos, "What Sets Us Apart" navy columns, Our Story
     (Admin > Pages > About text) with the framed photo, Why Choose (rounded navy band), reviews, adventure counters,
     payments, partners, articles, request-a-quote band. The source's newsletter box is not copied (no newsletter here). --}}
@php
    $abPhoto = fn (string $s) => \App\Models\Media::byStem($s);
    $abStory = $abPhoto('ep-about-story');
@endphp

@section('content')
@include('partials.ep.survey-hero', ['heroStem' => 'ep-intro-coach', 'heroTitle' => $page->title, 'heroText' => $page->data['intro'] ?? null, 'heroMode' => 'inner'])
@include('partials.ep.features', ['featuresLayout' => 'centered'])

{{-- OUR STORY, YOUR ADVENTURE --}}
<section class="bg-brand-sky py-16 sm:py-24" aria-labelledby="adventure-story-title">
    <div class="container-x grid items-center gap-10 lg:grid-cols-2 lg:gap-16">
        <div class="grid grid-cols-[1fr_1.1fr] gap-3">
            @if($p1 = $abPhoto('ep-about-1'))<x-picture :path="$p1->path" :alt="$p1->alt ?? ''" sizes="(min-width: 1024px) 20vw, 45vw" class="row-span-2 h-full w-full object-cover"/>@endif
            @if($p2 = $abPhoto('ep-about-2'))<x-picture :path="$p2->path" :alt="$p2->alt ?? ''" sizes="(min-width: 1024px) 22vw, 50vw" class="aspect-[4/3] w-full object-cover"/>@endif
            @if($p3 = $abPhoto('ep-about-3'))<x-picture :path="$p3->path" :alt="$p3->alt ?? ''" sizes="(min-width: 1024px) 22vw, 50vw" class="aspect-[4/3] w-full object-cover"/>@endif
        </div>
        <div class="mobile-center">
            @include('partials.ep.title', ['title' => 'Our Story, Your Adventure', 'id' => 'adventure-story-title', 'align' => 'left', 'serif' => true])
            <p class="mt-4 font-alt text-ink-soft">Your Adventure</p>
            <div class="mt-4 space-y-4 font-alt leading-relaxed text-ink-soft">
                <p>At Escapes Portugal, we specialise in creating meaningful journeys across one of Europe’s most captivating destinations. From dramatic Atlantic coastlines and vineyard valleys to historic cities and charming whitewashed villages, our tours capture the true spirit of Portugal.</p>
                <p>Whether you choose a self-drive adventure, a refined chauffeur-driven experience, or a seamless coach tour, every journey is thoughtfully designed to be smooth, flexible, and inspiring. Our mission is simple — to help you experience Portugal in a way that feels personal, effortless, and unforgettable.</p>
            </div>
            <button type="button" class="btn btn-primary btn-square mt-8" data-title="Request a quote" @click="$store.modal.show({form:'header_modal', ...$el.dataset})">Get Quote Now!</button>
        </div>
    </div>
</section>

{{-- WHAT SETS US APART --}}
@php $abApart = $abPhoto('ep-about-apart'); @endphp
<section class="grid bg-brand-navy text-white md:grid-cols-4" aria-labelledby="apart-title">
    <div class="relative isolate flex min-h-56 items-center px-10 py-12">
        @if($abApart)<x-picture :path="$abApart->path" alt="" sizes="(min-width: 768px) 25vw, 100vw" class="absolute inset-0 -z-10 h-full w-full object-cover"/>@endif
        <div class="absolute inset-0 -z-10 bg-[#0b2d48]/35" aria-hidden="true"></div>
        <h2 id="apart-title" class="max-w-[8rem] font-serif text-4xl font-bold leading-tight text-white">What Sets Us Apart</h2>
    </div>
    @foreach([
        ['Custom-Tailored Adventures', 'Personalised Portugal tours designed around your style — self-drive freedom, chauffeur comfort, or seamless coach travel.'],
        ['Stress-Free Travel', 'We manage the routes, stays, and experiences so you can simply enjoy Portugal.'],
        ['A Personal Touch', 'Every traveller is different, and each journey is thoughtfully crafted to match your pace and preferences.'],
    ] as [$abT, $abX])
        <div class="flex flex-col items-center border-white/10 px-8 py-12 text-center md:border-l">
            <h3 class="max-w-[10rem] font-serif text-2xl text-white">{{ $abT }}</h3>
            <p class="mt-3 max-w-[13rem] font-alt text-[0.95rem] leading-relaxed">{{ $abX }}</p>
            <button type="button" class="btn btn-primary btn-square mt-6" data-title="Request a quote" data-subtitle="{{ $abT }}" @click="$store.modal.show({form:'header_modal', ...$el.dataset})">Get Quote Now!</button>
        </div>
    @endforeach
</section>

{{-- OUR STORY (Admin > Pages > About) --}}
<section class="bg-white py-16 sm:py-24" aria-labelledby="our-story-title">
    <div class="container-x grid items-center gap-12 lg:grid-cols-2">
        <div class="mobile-center">
            @include('partials.ep.title', ['title' => 'Our Story', 'id' => 'our-story-title', 'align' => 'left', 'serif' => true])
            <div class="ep-prose mt-6 font-alt text-ink-soft">{!! $content !!}</div>
        </div>
        @if($abStory)
            <div class="relative pb-4 pr-4">
                <span class="absolute inset-0 left-8 top-8 bg-brand-navy" aria-hidden="true"></span>
                <x-picture :path="$abStory->path" :alt="$abStory->alt ?? ''" sizes="(min-width: 1024px) 40vw, 90vw" class="relative aspect-[4/3] w-full object-cover"/>
            </div>
        @endif
    </div>
</section>

@include('partials.ep.why-choose', ['whyLayout' => 'about'])
@include('partials.ep.reviews', ['reviewItems' => $testimonials])
@include('partials.ep.adventure-band', ['adventureTitle' => 'Start Your Next Adventure Book Your Dream Tour Today!'])
@include('partials.ep.payments', ['paymentsLayout' => 'cards'])
@include('partials.ep.partners')
@include('partials.ep.articles', ['articlesSerif' => true])
@include('partials.ep.quote-band')
@endsection
