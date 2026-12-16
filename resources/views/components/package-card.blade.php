@props(['package', 'level' => 3])
{{-- Package card, copied from escapesportugal.com: photo with "N People Booked This Month" pill and "N% OFF" badge,
     cream label pill ("Custom built itinerary"), Fraunces title, struck "From $was" + price (only when the card has a
     price, as on the source), "Package Inclusions:" two-column ticks, "More Info →" and GET FREE QUOTE. All fields are
     edited in Admin > Packages; the copied numbers are listed in CONTENT_TO_CONFIRM.md. --}}
@php
    $pcMoney = fn ($v) => ($package->currency === 'USD' || ! $package->currency ? '$' : $package->currency.' ').number_format((float) $v);
    $pcInclusions = array_values(array_filter((array) $package->card_inclusions));
@endphp
<article class="relative flex h-full flex-col bg-brand-card shadow-[0_6px_16px_rgb(0_0_0/0.12)]">
    <a href="{{ $package->url() }}" class="relative block aspect-[410/300] overflow-hidden bg-brand-sky" tabindex="-1" aria-hidden="true">
        <x-picture :path="$package->coverPath()" alt="" sizes="(min-width: 1024px) 26rem, (min-width: 640px) 45vw, 92vw" class="h-full w-full object-cover transition duration-500 hover:scale-105"/>
        @if($package->booked_month)
            <span class="absolute bottom-2.5 left-5 inline-flex items-center gap-1.5 rounded-full bg-black/60 px-3 py-1 font-ui text-[0.72rem] font-medium tracking-wide text-white">
                <span class="size-1.5 rounded-full bg-[#4ade80]"></span>{{ $package->booked_month }} People Booked This Month
            </span>
        @endif
        @if($package->discount_percent)
            <span class="absolute right-5 top-5 inline-flex items-center gap-2 rounded-full bg-brand-red px-3 py-1 font-ui text-[0.9rem] font-bold text-white">
                <x-icon name="tag" class="size-4"/>{{ $package->discount_percent }}% OFF
            </span>
        @endif
    </a>
    <div class="flex flex-1 flex-col px-5 pb-5 pt-2.5">
        @if($package->card_label)
            <p class="rounded-full bg-brand-cream px-2.5 py-1 font-mono text-[0.7rem] font-medium uppercase tracking-[0.12em] text-[#6b5a2e]">{{ $package->card_label }}</p>
        @endif
        <div class="mt-3 flex items-start justify-between gap-4">
            <h{{ $level }} class="max-w-[16rem] font-display text-[1.3rem] font-semibold leading-tight text-ink">
                <a href="{{ $package->url() }}" class="hover:underline">{{ $package->title }}</a>
            </h{{ $level }}>
            @if($package->price_from)
                <p class="shrink-0 text-right">
                    @if($package->hasSale())<s class="block font-ui text-sm text-ink-soft">From {{ $pcMoney($package->price_was) }}</s>@endif
                    <span class="font-display text-2xl font-bold text-ink">{{ $pcMoney($package->price_from) }}</span>
                </p>
            @endif
        </div>
        @if($pcInclusions)
            <p class="mt-2 font-ui font-semibold text-ink">Package Inclusions:</p>
            <ul class="mt-3 grid grid-cols-2 gap-x-4 gap-y-1.5 font-ui text-[0.9rem] text-[#444]">
                @foreach($pcInclusions as $pcItem)<li>✓ {{ $pcItem }}</li>@endforeach
            </ul>
        @endif
        <div class="mt-auto flex items-center justify-between gap-3 pt-6">
            <a href="{{ $package->url() }}" class="inline-flex items-center gap-1.5 font-ui text-[1.05rem] font-semibold text-brand-red-dark hover:text-brand-red">More Info<span class="sr-only">: {{ $package->title }}</span> <x-icon name="arrow-right" class="size-4"/></a>
            <button type="button" class="btn btn-primary btn-caps btn-sm" data-title="Get a free quote" data-subtitle="{{ $package->title }}"
                    @click="$store.modal.show({form:'package_quote', packageId: {{ $package->id }}, ...$el.dataset})">Get Free Quote</button>
        </div>
    </div>
</article>
