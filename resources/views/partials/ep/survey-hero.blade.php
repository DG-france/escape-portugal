{{-- Photo hero with the survey, as on the escapesportugal.com inner pages. Vars:
       heroPath (media path) or heroStem (design photo stem); heroTitle (the H1; may contain a line break as "\n");
       heroMode: 'type' (FIND THE BEST VALUE ... + orange "TRIP TO PORTUGAL" box), 'inner' (title, text, orange survey bar),
                 'package' (pin icon, title, intro, trust badges);
       heroText (optional line under the title); heroTrust (bool, package mode). --}}
@php
    $hMedia = \App\Models\Media::forPath($heroPath ?? null) ?? (isset($heroStem) ? \App\Models\Media::byStem($heroStem) : null);
    $hMode = $heroMode ?? 'inner';
    $hLines = explode("\n", (string) $heroTitle);
@endphp
@if($hMedia)
    @push('head')
        <link rel="preload" as="image" href="{{ $hMedia->url(1280) }}" imagesrcset="{{ $hMedia->srcset() }}" imagesizes="100vw" fetchpriority="high">
    @endpush
@endif
<section class="relative isolate overflow-hidden text-center text-white" aria-labelledby="hero-title">
    @if($hMedia)<x-picture :path="$hMedia->path" priority hires sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover"/>@endif
    <div class="absolute inset-0 -z-10 {{ $hMode === 'package' ? 'bg-[#0b1d33]/55' : 'bg-[#1b2433]/45' }}" aria-hidden="true"></div>
    <div class="container-x max-w-4xl {{ $hMode === 'package' ? 'pb-20 pt-14 sm:pt-20' : 'pb-16 pt-14 sm:pb-36 sm:pt-28' }}">
        @if($hMode === 'type')
            <h1 id="hero-title" class="ep-hero-title">@foreach($hLines as $l)<span class="block">{{ $l }}</span>@endforeach
                <span class="mx-auto mt-4 inline-block rounded bg-brand-orange px-4 py-1 font-ui text-3xl font-bold normal-case leading-tight sm:text-[2.6rem]">TRIP TO PORTUGAL</span>
            </h1>
            <p class="mx-auto mt-5 max-w-xl font-ui text-lg font-semibold capitalize leading-snug tracking-wide sm:text-[1.35rem]">Complete The Survey Below For Exclusive Access To Our Top Package Deals</p>
        @elseif($hMode === 'package')
            <img src="{{ asset('images/site/pin.png') }}" alt="" width="48" height="56" class="mx-auto h-12 w-auto">
            <h1 id="hero-title" class="mt-4 font-ui text-3xl font-bold leading-tight text-white sm:text-[2.75rem]">{{ $heroTitle }}</h1>
            @if(! empty($heroText))<p class="mx-auto mt-5 max-w-2xl font-ui text-[1.05rem] capitalize leading-relaxed tracking-tight sm:text-xl">{{ $heroText }}</p>@endif
        @else
            <h1 id="hero-title" class="ep-hero-title">{{ $heroTitle }}</h1>
            @if(! empty($heroText))<p class="mx-auto mt-3 max-w-2xl font-ui text-lg leading-snug sm:text-2xl">{{ $heroText }}</p>@endif
            <p class="mx-auto mt-7 max-w-[37rem] rounded-md bg-brand-orange-dark px-6 py-2.5 font-ui text-[0.95rem] font-bold uppercase leading-snug sm:text-[1.1rem]">Complete the Survey Below for Exclusive Access to Our Top Package Deals</p>
        @endif
        <div class="mx-auto mt-6 max-w-[42.5rem] text-left">
            <x-hero-survey/>
        </div>
        @if(! empty($heroTrust))
            @include('partials.ep.trust-badges')
        @endif
    </div>
</section>
