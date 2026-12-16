{{-- Package hero trust badges, copied from escapesportugal.com: "Trusted by 10,000+ Luxury Travelers", "Rated 4.9/5 on Google &
     Trip Advisor" (the rating from Admin > Site settings; hidden when the Google rating is switched off), "Tailored Adventure for
     Over 10 Years". Claims as shown on the source, listed in docs/reference/CONTENT_TO_CONFIRM.md. --}}
@php $rated = ($site['google_rating_enabled'] ?? '0') === '1' && filled($site['google_rating'] ?? null); @endphp
<ul class="mx-auto mt-10 grid max-w-[40rem] gap-3 text-left font-ui text-[0.72rem] font-bold leading-tight sm:grid-cols-3">
    <li class="flex items-center gap-3 rounded-md border border-white/40 bg-white/10 px-4 py-2.5 backdrop-blur-sm">
        <img src="{{ asset('images/site/trust-travelers.png') }}" alt="" width="44" height="22" class="h-5 w-auto"><span>Trusted by <span class="text-brand-gold-light">10,000+</span><br>Luxury Travelers</span></li>
    @if($rated)
        <li class="flex items-center gap-3 rounded-md border border-white/40 bg-white/10 px-4 py-2.5 backdrop-blur-sm">
            <img src="{{ asset('images/site/trust-rated.png') }}" alt="" width="22" height="22" class="h-5 w-auto">
            @if(filled($site['google_reviews_url'] ?? null))
                <a href="{{ $site['google_reviews_url'] }}" target="_blank" rel="noopener" class="hover:underline">Rated <span class="text-brand-gold-light">{{ $site['google_rating'] }}/5</span> on Google<br>&amp; Trip Advisor</a>
            @else
                <span>Rated <span class="text-brand-gold-light">{{ $site['google_rating'] }}/5</span> on Google<br>&amp; Trip Advisor</span>
            @endif
        </li>
    @endif
    <li class="flex items-center gap-3 rounded-md border border-white/40 bg-white/10 px-4 py-2.5 backdrop-blur-sm">
        <img src="{{ asset('images/site/trust-years.png') }}" alt="" width="22" height="22" class="h-5 w-auto"><span>Tailored Adventure<br>for Over <span class="text-brand-gold-light">10 Years</span></span></li>
</ul>
