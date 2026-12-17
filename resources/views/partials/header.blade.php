@php
    // Header copied from escapesportugal.com (2026-12-15): logo, HOME, SELF DRIVE, CHAUFFEUR DRIVEN, COACH TOURS (mega menus:
    // photo panel + the first three packages of the type + View More Packages), FAQS, ABOUT US (Why Us, Meet Our Team,
    // Testimonials, Blogs) and CONTACT US. White bar on every page; the home page sets @section('transparent_header')
    // so it starts see-through with white text over the hero and turns white after scrolling.
    $m = fn (string $stem) => \App\Models\Media::byStem($stem)?->path;
    $byType = \App\Models\Package::published()->with(['images', 'tourType'])->get()->groupBy(fn ($p) => $p->tourType?->slug);
    $menus = [
        'self-drive' => ['Self Drive', 'ep-menu-1', 'Experience Portugal’s breathtaking coastlines, historic cities, and vineyard valleys with expertly crafted self-drive journeys designed for freedom and flexibility.', 'Discover More of Portugal with Our Exclusive Self-Drive Tours'],
        'chauffeur-driven' => ['Chauffeur Driven', 'ep-menu-2', 'Experience Portugal’s stunning coastlines, historic cities, and hidden gems with expertly crafted chauffeur-driven journeys designed for comfort and refinement.', 'Discover Portugal on Our Exclusive Chauffeur Driven Tours'],
        'coach-tours' => ['Coach Tours', 'ep-menu-3', 'Experience Portugal’s breathtaking coastlines, historic cities, and rich culture with expertly crafted coach journeys designed for comfort and ease.', 'Discover Portugal on Our Exclusive Coach Tours'],
    ];
    $about = [
        ['Why Us', route('why'), 'ep-menu-why', 'Choosing the right travel company makes all the difference between an ordinary trip and a lifetime experience.'],
        ['Meet Our Team', route('team'), 'ep-menu-team', 'Behind every unforgettable journey is a passionate team. Get to know the travel experts who turn your trip into a once-in-a-lifetime experience.'],
        ['Testimonials', route('testimonials'), 'ep-menu-testimonials', 'Hear from travelers whose ordinary trips became extraordinary experiences — all thanks to choosing the right travel company.'],
        ['Blogs', route('blog.index'), 'ep-menu-4', 'From insider tips to inspiring stories, our blog is your gateway to unforgettable travel. Discover how the right planning makes all the difference.'],
    ];
    $logo = \App\Models\Media::forPath($site['logo'] ?? null);
    $v = fn (string $f) => asset("images/site/$f").'?v='.@filemtime(public_path("images/site/$f"));
    $logoColor = $logo ? $logo->url(min(480, max($logo->widths))) : $v('logo-160.webp');   // 160px-tall copies of logo.webp / logo-white.webp (shown 56-74px tall)
    $logoWhite = $logo ? $logoColor : $v('logo-white-160.webp');
    $clear = \Illuminate\Support\Facades\View::hasSection('transparent_header');
    $phone = $site['phone'] ?? '';
    $active = fn (string ...$names) => request()->routeIs(...$names);
    $typeActive = fn (string $slug) => request()->is('tours/'.$slug) || (request()->routeIs('packages.show') && request()->route('package')?->tourType?->slug === $slug);
@endphp
{{-- The starting look is in the HTML (the page script loads after the first paint); Alpine switches both ways from there. --}}
<header class="{{ $clear ? 'fixed inset-x-0 bg-transparent text-white' : 'sticky bg-white text-[#333] shadow-[0_2px_12px_rgb(0_0_0/0.08)]' }} top-0 z-40 transition-colors duration-300"
        x-data="{ mobile: false, menu: null, scrolled: {{ $clear ? 'false' : 'true' }},
                  hover(name) { if (window.matchMedia('(hover: hover)').matches) this.menu = name } }"
        @keydown.escape="mobile = false; menu = null" @click.outside="menu = null"
        @if($clear) x-init="scrolled = window.scrollY > 24" @scroll.window.passive="scrolled = window.scrollY > 24" @endif
        :class="{ 'bg-white text-[#333] shadow-[0_2px_12px_rgb(0_0_0/0.08)]': scrolled || mobile || menu, 'bg-transparent text-white': !(scrolled || mobile || menu) }">
    <div class="container-x flex items-center justify-between gap-4 transition-[padding] duration-300 {{ $clear ? 'py-3.5' : 'py-2' }}" :class="{ 'py-2': scrolled, 'py-3.5': !scrolled }">
        <a href="{{ route('home') }}" class="shrink-0" aria-label="{{ $site['brand_name'] }} home">
            @if($clear)
                <img src="{{ $logoWhite }}" alt="{{ $site['brand_name'] }}" width="178" height="160" class="h-16 w-auto lg:h-[4.6rem]" x-show="!(scrolled || mobile || menu)">
                <img src="{{ $logoColor }}" alt="{{ $site['brand_name'] }}" width="173" height="160" class="h-14 w-auto lg:h-16" x-show="scrolled || mobile || menu" x-cloak>
            @else
                <img src="{{ $logoColor }}" alt="{{ $site['brand_name'] }}" width="173" height="160" class="h-14 w-auto lg:h-16">
            @endif
        </a>

        <nav class="hidden items-center whitespace-nowrap font-ui text-[0.95rem] uppercase lg:flex xl:text-base" aria-label="Main">
            <a href="{{ route('home') }}" class="px-2.5 py-2 hover:text-brand-orange-dark xl:px-3 {{ $active('home') ? 'text-brand-orange-dark' : '' }}" @if($active('home')) aria-current="page" @endif>Home</a>
            @foreach($menus as $slug => [$label, $stem, $text, $heading])
                @php $cards = ($byType[$slug] ?? collect())->take(3); @endphp
                <div @mouseenter="hover('{{ $slug }}')" @mouseleave="menu === '{{ $slug }}' && (menu = null)">
                    <span class="inline-flex items-center {{ $typeActive($slug) ? 'text-brand-orange-dark' : '' }}" :class="menu === '{{ $slug }}' && 'text-brand-orange-dark'">
                        <a href="{{ route('tours.show', $slug) }}" class="py-2 pl-2.5 pr-1 hover:text-brand-orange-dark xl:pl-3">{{ $label }}</a>
                        <button type="button" class="py-2 pr-2.5 xl:pr-3" :aria-expanded="menu === '{{ $slug }}'" aria-controls="mega-{{ $slug }}" aria-label="Show the {{ $label }} menu"
                                @click="menu = menu === '{{ $slug }}' ? null : '{{ $slug }}'">
                            <svg class="size-3 transition" :class="menu === '{{ $slug }}' && 'rotate-180'" viewBox="0 0 10 6" fill="currentColor" aria-hidden="true"><path d="M0 0h10L5 6z"/></svg>
                        </button>
                    </span>
                    <div id="mega-{{ $slug }}" x-show="menu === '{{ $slug }}'" x-cloak x-transition.opacity.duration.200ms
                         class="absolute inset-x-0 top-full whitespace-normal normal-case before:absolute before:inset-x-0 before:-top-4 before:h-4">
                        <div class="container-x">
                            <div class="grid grid-cols-[22rem_1fr] overflow-hidden bg-white text-ink shadow-2xl">
                                <div class="relative isolate flex flex-col justify-end p-7 text-white">
                                    @if($p = $m($stem))<x-picture :path="$p" alt="" sizes="22rem" class="absolute inset-0 -z-10 h-full w-full object-cover"/>@endif
                                    <span class="absolute inset-0 -z-10 bg-gradient-to-t from-brand-navy-dark/90 via-brand-navy-dark/40 to-transparent"></span>
                                    <p class="font-serif text-2xl font-bold">Discover More of Portugal</p>
                                    <p class="mt-2 text-sm leading-relaxed text-white/90">{{ $text }}</p>
                                </div>
                                <div class="p-7">
                                    <p class="font-display text-xl font-semibold">{{ $heading }}</p>
                                    <div class="mt-5 grid grid-cols-3 gap-5">
                                        @foreach($cards as $pkg)
                                            <a href="{{ $pkg->url() }}" class="group block min-w-0" @click="menu = null">
                                                <span class="block aspect-[16/9] overflow-hidden bg-brand-sky">
                                                    @if($pkg->coverPath())<x-picture :path="$pkg->coverPath()" alt="" sizes="14rem" class="h-full w-full object-cover transition duration-700 group-hover:scale-105"/>@endif
                                                </span>
                                                <span class="mt-2.5 block font-display text-base font-semibold leading-snug group-hover:text-brand-red">{{ $pkg->title }}</span>
                                            </a>
                                        @endforeach
                                    </div>
                                    <a href="{{ route('tours.show', $slug) }}" class="btn btn-primary btn-sm mt-6" @click="menu = null">View More Packages</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
            <a href="{{ route('faqs') }}" class="px-2.5 py-2 hover:text-brand-orange-dark xl:px-3 {{ $active('faqs') ? 'text-brand-orange-dark' : '' }}" @if($active('faqs')) aria-current="page" @endif>FAQs</a>
            <div @mouseenter="hover('about')" @mouseleave="menu === 'about' && (menu = null)">
                <span class="inline-flex items-center {{ $active('about', 'why', 'team', 'testimonials', 'blog.*') ? 'text-brand-orange-dark' : '' }}" :class="menu === 'about' && 'text-brand-orange-dark'">
                    <a href="{{ route('about') }}" class="py-2 pl-2.5 pr-1 hover:text-brand-orange-dark xl:pl-3">About Us</a>
                    <button type="button" class="py-2 pr-2.5 xl:pr-3" :aria-expanded="menu === 'about'" aria-controls="mega-about" aria-label="Show the About Us menu"
                            @click="menu = menu === 'about' ? null : 'about'">
                        <svg class="size-3 transition" :class="menu === 'about' && 'rotate-180'" viewBox="0 0 10 6" fill="currentColor" aria-hidden="true"><path d="M0 0h10L5 6z"/></svg>
                    </button>
                </span>
                <div id="mega-about" x-show="menu === 'about'" x-cloak x-transition.opacity.duration.200ms
                     class="absolute inset-x-0 top-full whitespace-normal normal-case before:absolute before:inset-x-0 before:-top-4 before:h-4">
                    <div class="container-x">
                        <div class="grid grid-cols-4 gap-6 bg-white p-7 text-ink shadow-2xl">
                            @foreach($about as [$title, $url, $stem, $text])
                                <a href="{{ $url }}" class="group block min-w-0" @click="menu = null">
                                    <span class="block aspect-[16/9] overflow-hidden bg-brand-sky">
                                        @if($p = $m($stem))<x-picture :path="$p" alt="" sizes="18rem" class="h-full w-full object-cover transition duration-700 group-hover:scale-105"/>@endif
                                    </span>
                                    <span class="mt-3 block font-serif text-xl font-bold group-hover:text-brand-red">{{ $title }}</span>
                                    <span class="mt-1 block text-sm leading-snug text-ink-soft">{{ $text }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            <a href="{{ route('contact') }}" class="px-2.5 py-2 hover:text-brand-orange-dark xl:px-3 {{ $active('contact') ? 'text-brand-orange-dark' : '' }}" @if($active('contact')) aria-current="page" @endif>Contact Us</a>
        </nav>

        <button type="button" class="flex shrink-0 items-center gap-2 rounded-full border-2 border-current py-1.5 pl-4 pr-3 font-ui text-xs font-bold uppercase tracking-[0.14em] lg:hidden" :aria-expanded="mobile" aria-controls="mobile-menu" @click="mobile = !mobile">
            <span x-text="mobile ? 'Close' : 'Menu'">Menu</span>
            <x-icon name="menu" class="size-6" x-show="!mobile"/>
            <x-icon name="x" class="size-6" x-show="mobile" x-cloak/>
        </button>
    </div>

    {{-- Mobile menu (below lg): fills the screen under the bar and locks the page scroll. One accordion per tour type
         with its first three packages, the About Us pages, then contact details. --}}
    <nav id="mobile-menu" class="bg-white text-ink lg:hidden" x-show="mobile" x-cloak aria-label="Mobile"
         x-data="{ sec: null }" x-effect="document.documentElement.classList.toggle('overflow-hidden', mobile)"
         x-transition:enter="transition duration-200 ease-out" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
        <div class="flex h-[calc(100svh-4.5rem)] flex-col overflow-y-auto overscroll-contain">
            <div class="container-x grid grid-cols-2 gap-2 border-b border-brand-mist py-3">
                <button type="button" class="btn btn-primary btn-sm" @click="mobile = false; $store.modal.show()">Get a Quote</button>
                @if($phone)
                    <a class="btn btn-outline btn-sm" href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}"><x-icon name="phone" class="size-3.5"/> Call Us</a>
                @else
                    <a class="btn btn-outline btn-sm" href="{{ route('contact') }}">Contact Us</a>
                @endif
            </div>
            <div class="container-x py-1 font-ui">
                <a class="flex items-center justify-between border-b border-brand-mist py-3.5 font-semibold uppercase" href="{{ route('home') }}">Home</a>
                @foreach($menus as $slug => [$label])
                    <div class="border-b border-brand-mist">
                        <button type="button" class="flex w-full items-center justify-between py-3.5 font-semibold uppercase" :class="sec === '{{ $slug }}' && 'text-brand-orange-dark'"
                                :aria-expanded="sec === '{{ $slug }}'" aria-controls="m-{{ $slug }}" @click="sec = sec === '{{ $slug }}' ? null : '{{ $slug }}'">
                            {{ $label }}
                            <span class="grid size-7 place-items-center rounded-full bg-brand-mist transition" :class="sec === '{{ $slug }}' && 'rotate-180'"><x-icon name="chevron-down" class="size-4"/></span>
                        </button>
                        <div id="m-{{ $slug }}" x-show="sec === '{{ $slug }}'" x-cloak class="pb-4">
                            <ul class="space-y-2">
                                @foreach(($byType[$slug] ?? collect())->take(3) as $pkg)
                                    <li><a href="{{ $pkg->url() }}" class="flex items-center gap-3" @click="mobile = false">
                                        <span class="block h-14 w-20 shrink-0 overflow-hidden rounded bg-brand-sky">@if($pkg->coverPath())<x-picture :path="$pkg->coverPath()" alt="" sizes="5rem" class="h-full w-full object-cover"/>@endif</span>
                                        <span class="font-display text-[0.95rem] font-semibold leading-snug">{{ $pkg->title }}</span>
                                    </a></li>
                                @endforeach
                            </ul>
                            <a href="{{ route('tours.show', $slug) }}" class="mt-3 inline-flex items-center gap-1.5 text-sm font-bold uppercase tracking-wide text-brand-red" @click="mobile = false">View More Packages <x-icon name="arrow-right" class="size-3.5"/></a>
                        </div>
                    </div>
                @endforeach
                <a class="flex items-center justify-between border-b border-brand-mist py-3.5 font-semibold uppercase" href="{{ route('faqs') }}">FAQs</a>
                <div class="border-b border-brand-mist">
                    <button type="button" class="flex w-full items-center justify-between py-3.5 font-semibold uppercase" :class="sec === 'about' && 'text-brand-orange-dark'"
                            :aria-expanded="sec === 'about'" aria-controls="m-about" @click="sec = sec === 'about' ? null : 'about'">
                        About Us
                        <span class="grid size-7 place-items-center rounded-full bg-brand-mist transition" :class="sec === 'about' && 'rotate-180'"><x-icon name="chevron-down" class="size-4"/></span>
                    </button>
                    <div id="m-about" x-show="sec === 'about'" x-cloak class="grid gap-1 pb-4">
                        <a href="{{ route('about') }}" class="py-1.5" @click="mobile = false">About Us</a>
                        @foreach($about as [$title, $url])
                            <a href="{{ $url }}" class="py-1.5" @click="mobile = false">{{ $title }}</a>
                        @endforeach
                    </div>
                </div>
                <a class="flex items-center justify-between border-b border-brand-mist py-3.5 font-semibold uppercase" href="{{ route('contact') }}">Contact Us</a>
            </div>
            <div class="mt-auto bg-brand-sky">
                <div class="container-x space-y-2 py-4 text-sm">
                    @if($phone)<a class="flex items-center gap-3 py-1 font-semibold" href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}"><x-icon name="phone" class="size-4 text-brand-orange-dark"/>{{ $site['phone_display'] ?: $phone }}</a>@endif
                    @if($site['email'] ?? '')<a class="flex items-center gap-3 py-1 font-semibold" href="mailto:{{ $site['email'] }}"><x-icon name="mail" class="size-4 text-brand-orange-dark"/>{{ $site['email'] }}</a>@endif
                </div>
            </div>
        </div>
    </nav>
</header>
