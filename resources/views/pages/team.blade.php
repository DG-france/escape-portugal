@extends('layouts.app')

{{-- Meet Our Team copied from escapesportugal.com/meet-our-team (2026-12-15): survey hero, consultant cards (photo,
     uppercase name, teaser, Facebook icon, "See More" profile pop-up), adventure counters, request-a-quote band.
     People: Admin > Team; hero text: Admin > Pages > Meet Our Team. --}}
@section('content')
@include('partials.ep.survey-hero', ['heroStem' => 'ep-hero-team', 'heroTitle' => $page->title, 'heroText' => $page->data['intro'] ?? null, 'heroMode' => 'inner'])

@if($members->isNotEmpty())
<section class="bg-white py-16 sm:py-20" aria-label="Our travel consultants">
    <div class="container-x" x-data="{ open: null }" @keydown.escape.window="open = null" x-effect="document.body.classList.toggle('overflow-hidden', open !== null)">
        <ul class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($members as $m)
                <li class="flex flex-col bg-white shadow-[0_6px_18px_-6px_rgb(0_0_0/0.25)]">
                    <div class="aspect-[4/3] overflow-hidden bg-brand-sky">
                        @if($m->image)<x-picture :path="$m->image" alt="" sizes="(min-width: 1024px) 18rem, (min-width: 640px) 45vw, 92vw" class="h-full w-full object-cover object-top"/>
                        @else<span class="grid h-full w-full place-items-center text-brand-navy-soft/60" aria-hidden="true"><x-icon name="users" class="h-16 w-16"/></span>@endif
                    </div>
                    <div class="flex flex-1 flex-col p-5">
                        <h2 class="font-serif text-base font-bold uppercase tracking-wide text-ink">{{ $m->name }}</h2>
                        @if($m->bio)<p class="mt-3 line-clamp-3 font-alt text-sm text-ink-soft">{{ $m->bio }}</p>@endif
                        <div class="mt-auto flex items-center justify-between pt-5">
                            @if(filled($site['facebook_url'] ?? null))
                                <a href="{{ $site['facebook_url'] }}" target="_blank" rel="noopener" class="grid size-8 place-items-center rounded-full bg-brand-navy-soft text-white hover:bg-brand-navy" aria-label="Escapes Portugal on Facebook"><x-icon name="facebook" class="size-4"/></a>
                            @else<span></span>@endif
                            <button type="button" class="btn btn-primary btn-square btn-sm" @click="open = {{ $m->id }}" aria-haspopup="dialog">See More <span class="sr-only">about {{ $m->name }}</span></button>
                        </div>
                    </div>
                </li>
            @endforeach
        </ul>

        @foreach($members as $m)
            @php $mProfile = trim((string) $m->profile); @endphp
            <div x-show="open === {{ $m->id }}" x-cloak x-transition.opacity class="fixed inset-0 z-[70] flex items-center justify-center bg-brand-navy-dark/80 p-4 backdrop-blur-sm" @click.self="open = null"
                 role="dialog" aria-modal="true" aria-labelledby="member-{{ $m->id }}-name">
                <div class="relative grid max-h-[90vh] w-full max-w-3xl overflow-y-auto bg-white shadow-2xl sm:grid-cols-[0.8fr_1.2fr]" @click.stop>
                    <button type="button" class="absolute right-3 top-3 z-10 grid size-10 place-items-center rounded-full bg-white/90 text-brand-navy shadow hover:bg-brand-sand" @click="open = null" aria-label="Close profile"><x-icon name="x" class="h-5 w-5"/></button>
                    <div class="relative min-h-56 bg-brand-sky sm:min-h-full">@if($m->image)<x-picture :path="$m->image" alt="" sizes="(min-width: 640px) 20rem, 92vw" class="absolute inset-0 h-full w-full object-cover object-top"/>@endif</div>
                    <div class="p-6 sm:p-8">
                        <h3 id="member-{{ $m->id }}-name" class="font-serif text-2xl font-bold text-ink">{{ $m->name }}</h3>
                        <div class="ep-prose mt-5 font-alt text-[0.95rem] text-ink-soft">
                            @if($mProfile !== '' && str_contains($mProfile, '<')){!! \App\Support\Html::clean($mProfile) !!}
                            @else<p>{{ $mProfile ?: $m->bio }}</p>@endif
                        </div>
                        <button type="button" class="btn btn-primary mt-7" data-title="Ask {{ $m->name }}" data-prefill="I would like to speak to {{ $m->name }}."
                                @click="open = null; $store.modal.show({form:'package_question', ...$el.dataset})">Ask {{ \Illuminate\Support\Str::before($m->name, ' ') }} a question</button>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endif

@include('partials.ep.adventure-band')
@include('partials.ep.quote-band')
@endsection
