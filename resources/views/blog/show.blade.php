@extends('layouts.app')

{{-- Article copied from escapesportugal.com (2026-12-15): the cover photo across the container, Playfair title, date
     and time, the text (photos inside it are site-hosted, see SourceImport), request-a-quote band. --}}
@section('content')
<article class="bg-white pb-16 pt-6 sm:pb-20">
    <div class="container-x">
        @if($post->image)
            <x-picture :path="$post->image" :alt="$post->title" priority sizes="(min-width: 1280px) 76rem, 100vw" class="aspect-[1290/480] w-full object-cover"/>
        @endif
        <h1 class="mt-8 font-serif text-3xl font-bold leading-tight text-ink sm:text-4xl">{{ $post->title }}</h1>
        @if($post->published_at)
            <p class="mt-3 flex flex-wrap gap-x-4 font-alt text-sm text-brand-red-dark">
                <time datetime="{{ $post->published_at->toIso8601String() }}" class="inline-flex items-center gap-1.5"><x-icon name="calendar" class="size-4"/>{{ $post->published_at->format('F j, Y') }}</time>
                <span class="inline-flex items-center gap-1.5"><x-icon name="clock" class="size-4"/>{{ $post->published_at->format('g:i a') }}</span>
            </p>
        @endif
        <div class="ep-prose mt-8 max-w-none font-alt">{!! \App\Support\DeadLinks::strip((string) $post->body) !!}</div>
    </div>
</article>

@include('partials.ep.quote-band')
@endsection
