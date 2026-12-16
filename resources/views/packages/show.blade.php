@extends('layouts.app')

{{-- Package page copied from escapesportugal.com (/package/{slug}, 2026-12-15): photo hero (pin, title, intro, survey,
     trust badges), slate Duration / Price / People Going bar, "PACKAGE ITINERARY" with the tabs Itinerary Details
     (day timeline with photos) / Tour Highlights / Overnights / Package Includes / Map, ENQUIRE NOW form on a slate
     band (form_name package_quote), reviews, payments, partners, articles, request-a-quote band. Everything is edited
     in Admin > Packages. --}}
@php
    $pkIntro = trim(html_entity_decode(strip_tags((string) $package->description), ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?: $package->summary;
    $pkHighlights = $package->highlightItems();
    $pkOvernights = collect($package->overnights ?? []);
    $pkIncludes = array_values(array_filter((array) $package->inclusions));
    $pkMap = $package->map_image ? \App\Models\Media::forPath($package->map_image) : null;
    $pkMoney = fn ($v) => '$'.number_format((float) $v);
    $pkTabs = array_filter([
        'itinerary' => $package->itinerary ? 'Itinerary Details' : null,
        'highlights' => $pkHighlights ? 'Tour Highlights' : null,
        'overnights' => $pkOvernights->isNotEmpty() ? 'Overnights' : null,
        'includes' => $pkIncludes ? 'Package Includes' : null,
        'map' => $pkMap ? 'Map' : null,
    ]);
@endphp

@section('content')
@include('partials.ep.survey-hero', ['heroPath' => $package->heroPath(), 'heroTitle' => $package->title, 'heroMode' => 'package', 'heroText' => $pkIntro, 'heroTrust' => true])

{{-- DURATION / PRICE / PEOPLE GOING --}}
<section class="bg-brand-navy-soft text-white" aria-label="Tour facts">
    <dl class="container-x grid gap-8 py-10 text-center sm:grid-cols-3 sm:gap-0">
        @foreach([
            ['hourglass', 'Duration', $package->durationLabel()],
            ['price-tag', 'Price', $package->price_from ? ($package->hasSale() ? 'From '.$pkMoney($package->price_from) : $pkMoney($package->price_from)) : null],
            ['handshake', 'People Going', $package->booked],
        ] as $i => [$pkIcon, $pkLabel, $pkValue])
            <div class="relative flex flex-col items-center {{ $i > 0 ? 'sm:before:absolute sm:before:-left-0 sm:before:top-1/2 sm:before:h-24 sm:before:-translate-y-1/2 sm:before:rotate-[20deg] sm:before:border-l sm:before:border-dashed sm:before:border-white/50' : '' }}">
                <dt class="flex flex-col items-center font-ui text-lg uppercase"><img src="{{ asset('images/site/'.$pkIcon.'.png') }}" alt="" width="48" height="48" loading="lazy" class="mb-3 h-12 w-auto">{{ $pkLabel }}</dt>
                @if($pkValue)<dd class="mt-1 font-ui text-xl font-bold text-brand-gold-light">{{ $pkValue }}</dd>@endif
            </div>
        @endforeach
    </dl>
</section>

{{-- PACKAGE ITINERARY: tabs --}}
@if($pkTabs)
<section class="bg-white py-16 sm:py-20" aria-labelledby="itinerary-title" x-data="{ tab: '{{ array_key_first($pkTabs) }}' }">
    <div class="container-x">
        <h2 id="itinerary-title" class="text-center font-ui uppercase leading-tight text-[#555]"><span class="block text-xl">Package</span><span class="block text-4xl">Itinerary</span></h2>
        <div class="mt-14 flex flex-wrap gap-1.5" role="tablist" aria-label="Package details">
            @foreach($pkTabs as $pkKey => $pkTabLabel)
                <button type="button" role="tab" id="tab-{{ $pkKey }}" aria-controls="panel-{{ $pkKey }}" @click="tab = '{{ $pkKey }}'"
                        aria-selected="{{ $loop->first ? 'true' : 'false' }}" :aria-selected="tab === '{{ $pkKey }}'"
                        class="relative flex-1 px-4 py-3 font-ui text-sm uppercase text-white transition sm:flex-none sm:px-8 {{ $loop->first ? 'bg-brand-orange-dark' : 'bg-brand-navy-soft' }}"
                        :class="tab === '{{ $pkKey }}' ? 'bg-brand-orange-dark after:absolute after:left-1/2 after:top-full after:-translate-x-1/2 after:border-x-8 after:border-t-8 after:border-x-transparent after:border-t-brand-orange-dark' : 'bg-brand-navy-soft hover:bg-brand-navy'">
                    {{ $pkTabLabel }}
                </button>
            @endforeach
        </div>

        @if(isset($pkTabs['itinerary']))
            <div id="panel-itinerary" role="tabpanel" aria-labelledby="tab-itinerary" x-show="tab === 'itinerary'" class="mt-12">
                <h3 class="font-ui text-2xl text-ink">Itinerary Details</h3>
                <ol class="mt-8 border-l-2 border-ink sm:ml-4">
                    @foreach($package->itinerary as $d => $pkDay)
                        @php $pkDayImg = collect($pkDay['images'] ?? [])->first(); @endphp
                        <li class="relative grid gap-6 pb-8 pl-6 sm:pl-24 md:grid-cols-[minmax(0,26rem)_1fr]">
                            <span class="absolute left-0 top-6 flex items-center gap-2 font-ui text-sm text-[#555] sm:-left-px"><span class="hidden h-px w-4 bg-brand-orange sm:order-2 sm:block sm:w-8" aria-hidden="true"></span><span class="sm:-translate-x-[calc(100%+0.5rem)]">Day {{ $d + 1 }}</span></span>
                            @if($pkDayImg)<x-picture :path="$pkDayImg" alt="" sizes="(min-width: 768px) 26rem, 90vw" class="mt-8 aspect-[296/185] w-full object-cover sm:mt-0"/>@endif
                            <div class="{{ $pkDayImg ? '' : 'md:col-span-2' }}">
                                <h4 class="font-alt text-xl uppercase text-ink">{{ $pkDay['title'] ?? '' }}</h4>
                                <div class="mt-4 space-y-3 font-alt text-[0.95rem] leading-relaxed text-[#555]">
                                    @foreach(preg_split('/\R+/', trim((string) ($pkDay['body'] ?? ''))) as $pkPara)<p>{{ $pkPara }}</p>@endforeach
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
        @endif

        @if(isset($pkTabs['highlights']))
            <div id="panel-highlights" role="tabpanel" aria-labelledby="tab-highlights" x-show="tab === 'highlights'" style="display:none" class="mt-12">
                <h3 class="font-ui text-2xl text-ink">Tour Highlights</h3>
                <div class="mt-8 space-y-10">
                    @foreach($pkHighlights as $pkHl)
                        <div class="grid gap-6 md:grid-cols-[1fr_minmax(0,24rem)]">
                            <div>
                                @if($pkHl['title'])<h4 class="font-alt text-lg font-semibold text-ink">{{ $pkHl['title'] }}</h4>@endif
                                @if($pkHl['items'])
                                    <ul class="mt-3 space-y-1.5 font-alt text-[0.95rem] text-[#555]">@foreach($pkHl['items'] as $pkItem)<li class="flex gap-2"><x-icon name="check" class="mt-1 size-4 shrink-0 text-brand-orange"/>{{ $pkItem }}</li>@endforeach</ul>
                                @endif
                            </div>
                            @if($pkHl['images'])
                                <div class="grid grid-cols-2 gap-3">@foreach(array_slice($pkHl['images'], 0, 2) as $pkHlImg)<x-picture :path="$pkHlImg" alt="" sizes="12rem" class="aspect-[4/3] w-full object-cover"/>@endforeach</div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        @if(isset($pkTabs['overnights']))
            <div id="panel-overnights" role="tabpanel" aria-labelledby="tab-overnights" x-show="tab === 'overnights'" style="display:none" class="mt-12">
                <h3 class="font-ui text-2xl text-ink">Accommodations</h3>
                <ul class="mt-6 space-y-2 font-alt text-[#555]">
                    @foreach($pkOvernights->reject(fn ($o) => ! empty($o['note'])) as $pkNight)
                        <li class="flex gap-2"><x-icon name="bed" class="mt-0.5 size-5 shrink-0 text-brand-orange"/>{{ $pkNight['place'] }}@if(! empty($pkNight['nights'])) – {{ $pkNight['nights'] }} {{ $pkNight['nights'] == 1 ? 'Night' : 'Nights' }}@endif</li>
                    @endforeach
                </ul>
                @foreach($pkOvernights->filter(fn ($o) => ! empty($o['note'])) as $pkNote)<p class="mt-6 font-alt text-[#555]">{{ $pkNote['place'] }}</p>@endforeach
            </div>
        @endif

        @if(isset($pkTabs['includes']))
            <div id="panel-includes" role="tabpanel" aria-labelledby="tab-includes" x-show="tab === 'includes'" style="display:none" class="mt-12">
                <h3 class="font-ui text-2xl text-ink">Package Includes</h3>
                <div class="mt-6 font-alt text-[#555]">
                    @php $pkOpen = false; @endphp
                    @foreach($pkIncludes as $pkLine)
                        @if(str_ends_with($pkLine, ':'))
                            @if($pkOpen)</ul>@endif
                            <h4 class="mt-6 font-semibold text-ink first:mt-0">{{ $pkLine }}</h4><ul class="mt-2 space-y-1.5">
                            @php $pkOpen = true; @endphp
                        @else
                            @if(! $pkOpen)<ul class="space-y-1.5">@php $pkOpen = true; @endphp @endif
                            <li class="flex gap-2"><x-icon name="check" class="mt-1 size-4 shrink-0 text-brand-orange"/>{{ $pkLine }}</li>
                        @endif
                    @endforeach
                    @if($pkOpen)</ul>@endif
                </div>
            </div>
        @endif

        @if(isset($pkTabs['map']))
            <div id="panel-map" role="tabpanel" aria-labelledby="tab-map" x-show="tab === 'map'" style="display:none" class="mt-12">
                <h3 class="sr-only">Route map</h3>
                <x-picture :path="$pkMap->path" :alt="'Route map: '.$package->title" sizes="(min-width: 768px) 32rem, 90vw" class="mx-auto h-auto w-full max-w-lg"/>
            </div>
        @endif
    </div>
</section>
@endif

{{-- ENQUIRE NOW --}}
<section id="enquire" class="scroll-mt-24 bg-brand-navy-soft py-14 sm:py-16" aria-labelledby="enquire-title">
    <div class="container-x">
        <div class="mx-auto max-w-5xl bg-white px-5 py-12 sm:px-16 lg:px-40">
            <h2 id="enquire-title" class="text-center font-ui text-3xl uppercase text-ink">Enquire Now</h2>
            <p class="mt-2 text-center font-alt text-sm text-[#555]">Check availability and start your booking…</p>
            <div class="mt-8"><x-enquiry-form form-id="package-enquire" form-name="package_quote" :package="$package" :extras="true" submit-label="Submit Enquiry"/></div>
        </div>
    </div>
</section>

@include('partials.ep.reviews')
@include('partials.ep.payments', ['paymentsLayout' => 'cards'])
@include('partials.ep.partners')
@include('partials.ep.articles', ['articlesSerif' => true])
@include('partials.ep.quote-band')
@endsection
