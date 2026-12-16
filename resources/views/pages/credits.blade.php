@extends('layouts.app')

{{-- /photo-credits: the design photos (database/seed-images/credits.json). On this site they are the company's own
     escapesportugal.com images (type "owner"); openly licensed photos (artist + licence) and AI images are listed too
     if any are added. --}}
@section('content')
<section class="bg-brand-navy py-14 text-white sm:py-20">
    <div class="container-x max-w-4xl">
        <h1 class="font-serif text-4xl font-bold text-white sm:text-5xl">Photo Credits</h1>
        <p class="mt-4 max-w-2xl text-lg text-white/90">The photographs on this site belong to {{ $site['brand_name'] }} unless a photographer and licence are named below.</p>
    </div>
</section>

<section class="bg-white py-12 sm:py-16">
    <div class="container-x max-w-4xl">
        <ul class="grid gap-3 sm:grid-cols-2">
            @foreach($credits as $c)
                <li class="rounded-lg border border-black/10 p-4 text-sm">
                    <span class="block break-words font-semibold text-ink">{{ $c['title'] }}</span>
                    @switch($c['type'] ?? '')
                        @case('owner')
                            <span class="block text-ink-soft">{{ $c['artist'] ?? $site['brand_name'] }}</span>
                            @break
                        @case('ai')
                            <span class="block text-ink-soft">AI-generated illustration, made with {{ $c['tool'] ?? 'an image tool' }}. Not a photograph of a real trip.</span>
                            @break
                        @default
                            <span class="block text-ink-soft">By {{ $c['artist'] }} &middot; <a class="underline" href="{{ $c['license_url'] ?: $c['page'] }}" target="_blank" rel="noopener">{{ $c['license'] }}</a></span>
                    @endswitch
                </li>
            @endforeach
        </ul>
    </div>
</section>
@endsection
