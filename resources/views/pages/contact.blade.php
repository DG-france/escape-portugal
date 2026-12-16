@extends('layouts.app')

{{-- Contact Us copied from escapesportugal.com/contact-us (2026-12-15): short photo hero (no survey, as on the source),
     "We're Here to Help You Explore Portugal" with the contact details and opening hours (Admin > Site settings),
     "Send Us a Message" sand card with the contact form (form_name contact; our fields and consent), then adventure
     counters, reviews, payments, partners, articles, quote band. The source's newsletter box is not copied. --}}
@php
    $ctHero = \App\Models\Media::byStem('ep-hero-contact');
    $ctHours = collect(preg_split('/\R/', trim((string) ($site['opening_hours'] ?? ''))))->filter()
        ->map(fn ($l) => str_contains($l, ':') && preg_match('/^([^:]+?):\s*(.+)$/u', $l, $m) && ! preg_match('/^\d/', $l) ? [$m[1].':', $m[2]] : [$l, null]);
    $ctTel = preg_replace('/[^\d+]/', '', (string) ($site['phone'] ?? ''));
@endphp
@if($ctHero)
    @push('head')<link rel="preload" as="image" href="{{ $ctHero->url(1280) }}" imagesrcset="{{ $ctHero->srcset() }}" imagesizes="100vw" fetchpriority="high">@endpush
@endif

@section('content')
<section class="relative isolate overflow-hidden py-20 text-center text-white sm:py-28" aria-labelledby="hero-title">
    @if($ctHero)<x-picture :path="$ctHero->path" priority sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover"/>@endif
    <div class="absolute inset-0 -z-10 bg-[#1b2433]/50" aria-hidden="true"></div>
    <div class="container-x max-w-3xl">
        <h1 id="hero-title" class="ep-hero-title">{{ $page->title }}</h1>
        @if(! empty($page->data['intro']))<p class="mx-auto mt-3 max-w-xl font-ui text-lg leading-snug sm:text-xl">{{ $page->data['intro'] }}</p>@endif
    </div>
</section>

<section class="bg-white py-16 sm:py-20" aria-labelledby="help-title">
    <div class="container-x grid gap-12 lg:grid-cols-[1fr_1.05fr]">
        <div>
            <h2 id="help-title" class="font-serif text-3xl font-bold text-ink">We’re Here to Help You Explore Portugal</h2>
            <p class="mt-4 max-w-lg font-alt leading-relaxed text-ink-soft">Have questions about one of our tours or need assistance with your booking? Our travel specialists are here to guide you every step of the way.</p>

            <h3 class="mt-10 font-serif text-2xl font-bold text-ink">Get in Touch with Us</h3>
            <dl class="mt-4 space-y-4 font-alt text-ink-soft">
                @if(filled($site['address'] ?? null))<div><dt class="font-semibold text-brand-navy-soft">Head Office</dt><dd>{{ $site['address'] }}</dd></div>@endif
                @if(filled($site['email'] ?? null))<div><dt class="font-semibold text-brand-navy-soft">Customer Support Email:</dt><dd><a href="mailto:{{ $site['email'] }}" class="hover:text-brand-red hover:underline">{{ $site['email'] }}</a></dd></div>@endif
                @if($ctTel)<div><dt class="font-semibold text-brand-navy-soft">Phone:</dt><dd><a href="tel:{{ $ctTel }}" class="underline hover:text-brand-red">{{ $site['phone_display'] ?? $site['phone'] }}</a></dd></div>@endif
            </dl>

            @if($ctHours->isNotEmpty())
                <h3 class="mt-10 font-serif text-2xl font-bold text-ink">Operating Hours:</h3>
                <dl class="mt-4 space-y-3 font-alt text-ink-soft">
                    @foreach($ctHours as [$ctDay, $ctTime])
                        <div>@if($ctTime)<dt class="font-semibold text-brand-navy-soft">{{ $ctDay }}</dt><dd>{{ $ctTime }}</dd>@else<dd>{{ $ctDay }}</dd>@endif</div>
                    @endforeach
                </dl>
            @endif

            @if(filled($site['facebook_url'] ?? null) || filled($site['instagram_url'] ?? null))
                <h3 class="mt-10 font-serif text-2xl font-bold text-ink">Connect with Us</h3>
                <p class="mt-4 flex gap-3 text-ink">
                    @if(filled($site['facebook_url'] ?? null))<a href="{{ $site['facebook_url'] }}" target="_blank" rel="noopener" aria-label="Facebook" class="hover:text-brand-red"><x-icon name="facebook" class="size-7"/></a>@endif
                    @if(filled($site['instagram_url'] ?? null))<a href="{{ $site['instagram_url'] }}" target="_blank" rel="noopener" aria-label="Instagram" class="hover:text-brand-red"><x-icon name="instagram" class="size-7"/></a>@endif
                </p>
            @endif
        </div>

        <div class="self-start bg-[#e3c3a8] px-6 py-10 sm:px-10">
            <h2 class="text-center font-ui text-3xl uppercase text-brand-navy">Send Us a Message</h2>
            <p class="mx-auto mt-3 max-w-md text-center font-alt text-sm text-[#3a2a1c]">Fill out the quick form below and one of our Travel Experts will respond within 24 hours.</p>
            <div class="mt-8 [&_.field-label]:text-[#2a1d12]"><x-enquiry-form form-id="contact-form" form-name="contact" submit-label="Submit"/></div>
        </div>
    </div>
</section>

@include('partials.ep.adventure-band')
@include('partials.ep.reviews', ['reviewItems' => $testimonials])
@include('partials.ep.payments', ['paymentsLayout' => 'cards'])
@include('partials.ep.partners')
@include('partials.ep.articles', ['articlesSerif' => true])
@include('partials.ep.quote-band')
@endsection
