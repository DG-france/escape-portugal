{{-- Footer copied from escapesportugal.com (2026-12-15): white; Call Now / Email / Address, Quick Links, Pages, logo + text
     (Admin > Site settings), then a slate bar "©YEAR Escapes Portugal Tours. All rights reserved" with Facebook and Instagram. --}}
@php
    $tel = preg_replace('/[^+\d]/', '', $site['phone'] ?? '');
    $logoSrc = asset('images/site/logo.webp').'?v='.@filemtime(public_path('images/site/logo.webp'));
    $head = 'font-serif text-2xl font-bold text-ink';
    $link = 'hover:text-brand-red';
@endphp
<footer class="bg-white font-alt text-[#444]">
    <div class="container-x grid grid-cols-2 gap-x-6 gap-y-10 py-14 sm:gap-10 lg:grid-cols-[1.3fr_0.8fr_0.85fr_1.3fr] lg:py-20">
        <ul class="col-span-2 space-y-7 sm:col-span-1">
            @if($tel)
                <li class="flex gap-3"><x-icon name="phone" class="mt-1.5 size-5 shrink-0 text-ink"/>
                    <span><span class="{{ $head }} block">Call Now</span><a class="{{ $link }} text-[1.05rem]" href="tel:{{ $tel }}">{{ $site['phone_display'] ?: $site['phone'] }}</a></span></li>
            @endif
            @if(!empty($site['email']))
                <li class="flex gap-3"><x-icon name="mail" class="mt-1.5 size-5 shrink-0 text-ink"/>
                    <span class="min-w-0"><span class="{{ $head }} block">Email</span><a class="{{ $link }} break-words text-[1.05rem]" href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a></span></li>
            @endif
            @if(!empty($site['address']))
                <li class="flex gap-3"><x-icon name="pin" class="mt-1.5 size-5 shrink-0 text-ink"/>
                    <span><span class="{{ $head }} block">Address</span><span class="block max-w-[16rem] text-[1.05rem] leading-snug">{{ $site['address'] }}</span></span></li>
            @endif
        </ul>
        <nav aria-label="Quick links">
            <p class="{{ $head }}">Quick Links</p>
            <ul class="mt-4 space-y-2 text-[1.05rem]">
                <li><a class="{{ $link }}" href="{{ route('tours.show', 'self-drive') }}">Self Drive</a></li>
                <li><a class="{{ $link }}" href="{{ route('tours.show', 'coach-tours') }}">Coach Tours</a></li>
                <li><a class="{{ $link }}" href="{{ route('tours.show', 'chauffeur-driven') }}">Chauffeur Driven</a></li>
                <li><a class="{{ $link }}" href="{{ route('contact') }}">Contact Us</a></li>
            </ul>
        </nav>
        <nav aria-label="Pages">
            <p class="{{ $head }}">Pages</p>
            <ul class="mt-4 space-y-2 text-[1.05rem]">
                <li><a class="{{ $link }}" href="{{ route('about') }}">About Us</a></li>
                <li><a class="{{ $link }}" href="{{ route('blog.index') }}">Blog</a></li>
                <li><a class="{{ $link }}" href="{{ route('contact') }}">Contact Us</a></li>
                <li><a class="{{ $link }}" href="{{ route('terms') }}">Terms and Conditions</a></li>
                <li><a class="{{ $link }}" href="{{ route('privacy') }}">Privacy Policy</a></li>
                <li><a class="{{ $link }}" href="{{ route('faqs') }}">FAQs</a></li>
            </ul>
        </nav>
        <div class="col-span-2 text-center sm:col-span-1 sm:text-left">
            <img src="{{ $logoSrc }}" alt="{{ $site['brand_name'] }}" width="360" height="332" class="mx-auto h-20 w-auto sm:mx-0" loading="lazy">
            <p class="mx-auto mt-4 max-w-sm text-[1.05rem] leading-snug text-[#222] sm:mx-0">{{ $site['footer_text'] }}</p>
        </div>
    </div>
    <div class="bg-brand-navy-soft text-white">
        <div class="container-x flex flex-wrap items-center justify-center gap-3 py-4 text-center sm:justify-between sm:text-left">
            <p class="text-[1.05rem]">&copy;{{ date('Y') }} {{ $site['company_name'] ?: $site['brand_name'] }}. All rights reserved <span class="mx-1 opacity-50">·</span> <a href="{{ route('credits') }}" class="text-sm underline-offset-2 hover:underline">Photo credits</a></p>
            <ul class="flex gap-4">
                @if(!empty($site['facebook_url']))<li><a class="block hover:text-brand-gold-light" href="{{ $site['facebook_url'] }}" target="_blank" rel="noopener" aria-label="Facebook"><x-icon name="facebook" class="size-7"/></a></li>@endif
                @if(!empty($site['instagram_url']))<li><a class="block hover:text-brand-gold-light" href="{{ $site['instagram_url'] }}" target="_blank" rel="noopener" aria-label="Instagram"><x-icon name="instagram" class="size-7"/></a></li>@endif
            </ul>
        </div>
    </div>
</footer>
