@extends('layouts.app')

{{-- Why Us copied from escapesportugal.com/why-us (2026-12-15): survey hero, "The Difference Is In The Details" (Admin >
     Pages > Why Us text), "Our Simple Travel Formula", the navy 01-05 strip, five steps (photo framed in pale blue,
     alternating sides), adventure counters, reviews, payments, partners, articles, request-a-quote band. --}}
@php
    $wyPhoto = fn (string $s) => \App\Models\Media::byStem($s);
    $wySteps = [
        ['Imagine Portugal', 'Your journey begins with inspiration. As you explore our tours, you’ll discover self-drive escapes, refined chauffeur experiences, and seamless coach adventures. Picture golden coastlines, historic cities, vineyard valleys, and sunset dinners by the sea. We provide the ideas — you bring your Portugal dream to life.'],
        ['Plan Your Trip', 'Once you share your travel dates, interests, and must-see highlights, we begin crafting a personalised Portugal itinerary to match your pace and style. Whether you’re dreaming of coastal drives, vineyard tastings, or historic city strolls — this is where your journey starts to take shape.'],
        ['Confirm Your Booking', 'Once your personalised plan is ready, confirming is simple. You’ll receive a detailed itinerary outlining your stays, experiences, and inclusions. Review, approve, and we take care of the rest. You’ll also receive a complete travel pack with maps, vouchers, and helpful local tips.'],
        ['Travel With Ease', 'From the moment you arrive, everything is arranged. Your rental car, private driver, or coach journey is ready to go. With 24/7 support and expert assistance throughout your trip, all that’s left for you to do is relax and enjoy Portugal.'],
        ['Experience Portugal', 'This is where your journey comes to life. Embrace coastal beauty, historic charm, and vibrant local culture at every turn. From vineyard valleys to golden beaches and cobbled city streets — each moment becomes part of your Portugal story.'],
    ];
    $wyDetails = $wyPhoto('ep-why-details');
    $wyFormula = $wyPhoto('ep-why-formula');
@endphp

@section('content')
@include('partials.ep.survey-hero', ['heroStem' => 'ep-hero-why', 'heroTitle' => $page->title, 'heroText' => $page->data['intro'] ?? null, 'heroMode' => 'inner'])

<section class="bg-white py-16 sm:py-24" aria-labelledby="details-title">
    <div class="container-x space-y-6">
        <div class="grid items-center gap-8 lg:grid-cols-2 lg:gap-14">
            <div class="mobile-center">
                @include('partials.ep.title', ['title' => 'The Difference Is In The Details', 'id' => 'details-title', 'align' => 'left', 'serif' => true])
                <div class="ep-prose mt-5 font-alt text-ink-soft">{!! $content !!}</div>
            </div>
            @if($wyDetails)<x-picture :path="$wyDetails->path" :alt="$wyDetails->alt ?? ''" sizes="(min-width: 1024px) 45vw, 100vw" class="aspect-[315/200] w-full object-cover"/>@endif
        </div>
        <div class="grid items-center gap-8 lg:grid-cols-2 lg:gap-14">
            @if($wyFormula)<x-picture :path="$wyFormula->path" :alt="$wyFormula->alt ?? ''" sizes="(min-width: 1024px) 45vw, 100vw" class="aspect-[315/200] w-full object-cover max-lg:order-2"/>@endif
            <div class="mobile-center">
                @include('partials.ep.title', ['title' => 'Our Simple Travel Formula', 'id' => 'formula-title', 'align' => 'left', 'serif' => true])
                <div class="mt-5 space-y-4 font-alt leading-relaxed text-ink-soft">
                    <p>We make exploring Portugal effortless, enriching, and completely stress-free. Our streamlined approach gives you the freedom to enjoy the journey while we handle the planning behind the scenes.</p>
                    <p>From romantic escapes to group adventures, every trip is personalised, organised, and expertly managed from start to finish.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- YOUR JOURNEY, MADE SEAMLESS --}}
<section class="bg-brand-navy py-12 text-white" aria-labelledby="seamless-title">
    <div class="container-x">
        <h2 id="seamless-title" class="text-center font-serif text-2xl font-bold uppercase text-white">Your Journey, Made Seamless</h2>
        <ol class="mt-8 flex flex-wrap justify-center gap-x-10 gap-y-5">
            @foreach($wySteps as $n => [$wyT])
                <li class="flex items-center gap-3"><span class="font-alt text-5xl font-light text-brand-orange">{{ sprintf('%02d', $n + 1) }}</span><span class="max-w-[6rem] font-alt text-sm leading-tight">{{ $wyT }}</span></li>
            @endforeach
        </ol>
    </div>
</section>

{{-- THE FIVE STEPS --}}
@foreach($wySteps as $n => [$wyT, $wyX])
    @php $wyImg = $wyPhoto('ep-why-step-'.($n + 1)); $wyFlip = $n % 2 === 1; @endphp
    <section class="{{ $wyFlip ? 'bg-brand-sky' : 'bg-white' }} py-14 sm:py-20" aria-labelledby="step-{{ $n + 1 }}">
        <div class="container-x grid items-center gap-10 lg:grid-cols-2 lg:gap-14">
            <div class="mobile-center {{ $wyFlip ? 'lg:order-2' : '' }}">
                <p class="font-serif text-lg italic text-brand-red-dark">Step {{ $n + 1 }}</p>
                <h2 id="step-{{ $n + 1 }}" class="mt-1 font-serif text-3xl font-bold text-ink">{{ $wyT }}</h2>
                <p class="mt-5 font-alt leading-relaxed text-ink-soft">{{ $wyX }}</p>
            </div>
            @if($wyImg)
                <div class="relative {{ $wyFlip ? 'pb-3 pl-3' : 'pr-3 pt-3' }}">
                    <span class="absolute {{ $wyFlip ? 'bottom-0 left-0 right-6 top-6 bg-brand-navy-soft' : 'bottom-6 left-6 right-0 top-0 bg-[#c9dcec]' }}" aria-hidden="true"></span>
                    <x-picture :path="$wyImg->path" :alt="$wyImg->alt ?? ''" sizes="(min-width: 1024px) 45vw, 100vw" class="relative aspect-[315/175] w-full object-cover"/>
                </div>
            @endif
        </div>
    </section>
@endforeach

@include('partials.ep.adventure-band')
@include('partials.ep.reviews', ['reviewItems' => $testimonials])
@include('partials.ep.payments', ['paymentsLayout' => 'cards'])
@include('partials.ep.partners')
@include('partials.ep.articles', ['articlesSerif' => true])
@include('partials.ep.quote-band')
@endsection
