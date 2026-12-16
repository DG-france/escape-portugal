@extends('layouts.app')

{{-- FAQs copied from escapesportugal.com/frequently-asked-questions (2026-12-15): survey hero, the questions in their
     groups (faqs.group: General Information, Booking & Payments, ...) numbered straight through, one open at a time
     (the open one has the navy bar), then adventure counters, reviews, payments, partners, articles, quote band.
     Questions: Admin > FAQs. FAQPage schema from the controller. --}}
@php $fqGroups = $faqs->groupBy(fn ($f) => $f->group ?: 'General Information'); $fqN = 0; @endphp

@section('content')
@include('partials.ep.survey-hero', ['heroStem' => 'ep-hero-faq', 'heroTitle' => 'Frequently Asked Questions', 'heroMode' => 'inner',
    'heroText' => 'We’re here to make your Portugal journey smooth, inspiring, and truly unforgettable.'])

<section class="bg-brand-sky py-14 sm:py-20" aria-label="Questions and answers">
    <div class="container-x max-w-5xl" x-data="{ open: {{ $faqs->first()?->id ?? 'null' }} }">
        @foreach($fqGroups as $fqGroup => $fqItems)
            <h2 class="{{ $loop->first ? '' : 'mt-10' }} font-ui text-sm uppercase tracking-wide text-[#555]">{{ $fqGroup }}</h2>
            <ul class="mt-3 space-y-2">
                @foreach($fqItems as $fq)
                    @php $fqN++; @endphp
                    <li class="border border-[#d5e0ea] bg-white">
                        <h3>
                            <button type="button" id="faq-q-{{ $fq->id }}" aria-controls="faq-a-{{ $fq->id }}" :aria-expanded="open === {{ $fq->id }}" aria-expanded="{{ $loop->parent->first && $loop->first ? 'true' : 'false' }}"
                                    @click="open = open === {{ $fq->id }} ? null : {{ $fq->id }}"
                                    class="flex w-full items-center justify-between gap-4 px-4 py-3 text-left font-ui text-sm font-semibold transition"
                                    :class="open === {{ $fq->id }} ? 'bg-brand-navy-soft text-white' : 'text-ink hover:bg-brand-sky-light'">
                                <span>{{ $fqN }}. {{ $fq->question }}</span>
                                <x-icon name="chevron-down" class="size-4 shrink-0 transition" x-bind:class="open === {{ $fq->id }} ? 'rotate-180' : ''"/>
                            </button>
                        </h3>
                        <div id="faq-a-{{ $fq->id }}" role="region" aria-labelledby="faq-q-{{ $fq->id }}" x-show="open === {{ $fq->id }}" @if(! ($loop->parent->first && $loop->first)) style="display:none" @endif
                             class="ep-prose px-5 py-4 font-alt text-sm text-ink-soft">{!! $fq->answer !!}</div>
                    </li>
                @endforeach
            </ul>
        @endforeach
    </div>
</section>

@include('partials.ep.adventure-band')
@include('partials.ep.reviews')
@include('partials.ep.payments', ['paymentsLayout' => 'cards'])
@include('partials.ep.partners')
@include('partials.ep.articles', ['articlesSerif' => true])
@include('partials.ep.quote-band')
@endsection
