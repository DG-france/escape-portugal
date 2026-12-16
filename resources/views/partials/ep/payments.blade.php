{{-- "Stress-Free Payments with Our Simple Online Booking System", copied from escapesportugal.com. paymentsLayout
     'home' (eyebrow, text + four ticked rows left, Lisbon photo right) or 'cards' (inner pages: centred title, four
     cards, the first navy, icons pay-1..4). The two versions are worded differently on the source. --}}
@php
    $pyHome = ($paymentsLayout ?? 'cards') === 'home';
    $pyPhoto = $pyHome ? \App\Models\Media::byStem('ep-booking') : null;
@endphp
<section class="bg-white py-16 sm:py-24" aria-labelledby="payments-title">
    <div class="container-x">
        @if($pyHome)
            <div class="grid items-center gap-10 lg:grid-cols-2 lg:gap-12">
                <div class="mobile-center">
                    @include('partials.ep.title', ['eyebrow' => 'Booking made simple', 'title' => 'Stress-Free Payments with Our Simple Online Booking System', 'id' => 'payments-title', 'align' => 'left',
                        'intro' => 'Choosing the right travel company makes all the difference between an ordinary trip and a lifetime experience.'])
                    <ul class="mt-8 space-y-6 text-left">
                        @foreach([
                            ['check', 'No more payment hassles', 'Each traveller pays individually online, so managing payments is easy and hassle-free.'],
                            ['lock', 'Fast & secure payments', 'Enjoy fast, safe, and secure transactions from anywhere with ease and confidence.'],
                            ['bolt', 'Instant booking confirmation', 'Once your group is ready, booking confirmations are sent instantly for your convenience.'],
                            ['dollar', 'Flexible payment options', 'Choose the best payment option for everyone, ensuring a smooth, flexible process.'],
                        ] as [$pyIcon, $pyTitle, $pyText])
                            <li class="flex gap-4">
                                <span class="grid size-8 shrink-0 place-items-center rounded-md bg-brand-sand text-[#8a5f17]"><x-icon :name="$pyIcon" class="size-3.5"/></span>
                                <div>
                                    <h3 class="font-ui text-[1.05rem] font-semibold text-[#111]">{{ $pyTitle }}</h3>
                                    <p class="mt-0.5 text-[0.95rem] leading-relaxed text-ink-soft">{{ $pyText }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
                @if($pyPhoto)
                    <x-picture :path="$pyPhoto->path" :alt="$pyPhoto->alt ?? ''" sizes="(min-width: 1024px) 45vw, 100vw"
                               class="aspect-[5/4] w-full rounded-2xl object-cover shadow-[0_10px_24px_rgb(0_0_0/0.25)] lg:aspect-[625/660]"/>
                @endif
            </div>
        @else
            @include('partials.ep.title', ['title' => 'Stress-Free Payments with Our Simple Online Booking System', 'id' => 'payments-title', 'serif' => true,
                'intro' => 'Planning a group trip should be fun, not stressful. Our easy-to-use payment system eliminates the hassle of chasing down payments from your group, making booking smooth and simple.'])
            <ul class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach([
                    ['No More Payment Hassles', 'Each traveler pays individually online, so managing payments is easy and hassle-free.'],
                    ['Fast & Secure Payments', 'Enjoy fast, safe, and secure transactions from anywhere with ease and confidence.'],
                    ['Instant Booking Confirmation', 'Once your group is ready, booking confirmations are sent instantly for your convenience.'],
                    ['Flexible Payment Options', 'Choose the best payment option for everyone, ensuring a smooth, flexible process.'],
                ] as $n => [$pyTitle, $pyText])
                    <li class="rounded-md border p-7 shadow-sm {{ $n === 0 ? 'border-[#1f3a5a] bg-[#1f3a5a] text-white' : 'border-[#1f3a5a] bg-white text-[#666]' }}">
                        <img src="{{ asset('images/site/pay-'.($n + 1).'.png') }}" alt="" width="56" height="56" loading="lazy" class="size-14">
                        <h3 class="mt-6 max-w-[12rem] font-ui text-xl font-semibold leading-snug {{ $n === 0 ? 'text-white' : 'text-[#111]' }}">{{ $pyTitle }}</h3>
                        <p class="mt-4 font-ui text-[1.05rem] leading-snug">{{ $pyText }}</p>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</section>
