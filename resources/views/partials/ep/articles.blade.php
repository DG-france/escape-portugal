{{-- "Travel inspiration / Our Articles", copied from escapesportugal.com: the three latest published posts as cards
     (photo, slate panel: category | date, Fraunces title, rule, READ MORE). Home page: eyebrow + Fraunces title;
     inner pages ($articlesSerif): the Playfair title without the eyebrow. Hidden when there are no posts. --}}
@php
    $arPosts = \App\Models\Post::published()->limit(3)->get();
    $arInner = ! empty($articlesSerif);
@endphp
@if($arPosts->isNotEmpty())
<section class="bg-white py-16 sm:py-24" aria-labelledby="articles-title">
    <div class="container-x">
        @include('partials.ep.title', ['eyebrow' => $arInner ? null : 'Travel inspiration', 'title' => 'Our Articles', 'id' => 'articles-title', 'serif' => $arInner])
        <ul class="mt-12 flex snap-x snap-mandatory gap-[1.9rem] overflow-x-auto pb-2 md:grid md:grid-cols-3 md:overflow-visible" data-carousel="sm">
            @foreach($arPosts as $arPost)
                <li class="w-[85%] shrink-0 snap-start sm:w-[60%] md:w-auto"><x-post-card :post="$arPost"/></li>
            @endforeach
        </ul>
    </div>
</section>
@endif
