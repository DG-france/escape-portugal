@extends('layouts.app')

{{-- Terms and Conditions / Privacy Policy copied from escapesportugal.com (2026-12-15): photo hero with the Playfair
     title and "Last Updated" (pages.data.updated), then the text (Admin > Pages). Starter text: needs legal review. --}}
@php
    $lgKey = $page->key === 'privacy' ? 'privacy' : 'terms';
    $lgHero = \App\Models\Media::byStem('ep-hero-'.$lgKey);
@endphp

@section('content')
<section class="relative isolate overflow-hidden py-24 text-center text-white sm:py-32" aria-labelledby="hero-title">
    @if($lgHero)<x-picture :path="$lgHero->path" priority sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover"/>@endif
    <div class="absolute inset-0 -z-10 bg-[#1b2433]/50" aria-hidden="true"></div>
    <div class="container-x">
        <h1 id="hero-title" class="font-serif text-4xl font-bold text-white sm:text-6xl">{{ $page->title }}</h1>
        @if(! empty($page->data['updated']))<p class="mt-3 font-ui text-lg">Last Updated: {{ $page->data['updated'] }}</p>@endif
    </div>
</section>

<section class="bg-white py-14 sm:py-16">
    <div class="container-x">
        <div class="ep-prose max-w-none font-alt text-[0.95rem]">{!! $content !!}</div>
        <p class="mt-8 text-sm text-ink-soft">Version {{ \App\Models\Setting::get('terms_version', config('escapesportugal.terms_version')) }}</p>
    </div>
</section>
@endsection
