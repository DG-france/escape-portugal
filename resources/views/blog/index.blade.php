@extends('layouts.app')

{{-- Blogs (/blogs) copied from escapesportugal.com/blog (2026-12-15): survey hero, every published post as a card
     (newest first, 12 a page), adventure counters, request-a-quote band. Posts: Admin > Posts. --}}
@section('content')
@include('partials.ep.survey-hero', ['heroStem' => 'ep-hero-blog', 'heroTitle' => 'Blogs', 'heroMode' => 'inner',
    'heroText' => 'Explore Travel Tips, Destination Guides, And Inspiration For Your Portugal Journey.'])

<section class="bg-white py-16 sm:py-20" aria-label="Articles">
    <div class="container-x">
        @if($posts->isEmpty())
            <p class="text-center text-ink-soft">New articles are on the way.</p>
        @else
            <ul class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($posts as $blPost)<li><x-post-card :post="$blPost"/></li>@endforeach
            </ul>
            <div class="mt-10">{{ $posts->links() }}</div>
        @endif
    </div>
</section>

@include('partials.ep.adventure-band')
@include('partials.ep.quote-band')
@endsection
