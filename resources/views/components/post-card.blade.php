@props(['post'])
{{-- Article card, copied from escapesportugal.com: cover photo, slate panel with category | date, Fraunces title, rule,
     READ MORE. Used in partials/ep/articles and on /blogs. --}}
<article {{ $attributes->merge(['class' => 'relative flex h-full flex-col bg-white shadow-[0_6px_16px_rgb(0_0_0/0.08)]']) }}>
    <a href="{{ route('blog.show', $post) }}" class="block aspect-[410/230] overflow-hidden bg-brand-mist" tabindex="-1" aria-hidden="true">
        @if($post->image)<x-picture :path="$post->image" alt="" sizes="(min-width: 768px) 30vw, 85vw" class="h-full w-full object-cover transition duration-500 hover:scale-105"/>@endif
    </a>
    <div class="flex flex-1 flex-col bg-brand-navy-soft px-[1.9rem] py-7 text-white">
        <p class="flex flex-wrap items-center gap-x-3 gap-y-1 font-alt text-sm text-brand-gold-light">
            @if($post->category)<span class="inline-flex items-center gap-1.5"><x-icon name="tag" class="size-3.5"/>{{ $post->category }}</span><span aria-hidden="true">|</span>@endif
            @if($post->published_at)<time datetime="{{ $post->published_at->toDateString() }}" class="inline-flex items-center gap-1.5"><x-icon name="calendar" class="size-3.5"/>{{ $post->published_at->format('F j, Y') }}</time>@endif
        </p>
        <h3 class="mt-4 flex-1 font-display text-[1.3rem] font-semibold leading-snug text-white">
            <a href="{{ route('blog.show', $post) }}" class="hover:underline">{{ $post->title }}</a>
        </h3>
        <span class="mt-8 block h-px w-3/5 bg-white/80" aria-hidden="true"></span>
        <a href="{{ route('blog.show', $post) }}" class="mt-6 inline-flex items-center gap-2 font-ui text-[1.05rem] font-bold uppercase text-brand-gold-light hover:text-white">
            Read More<span class="sr-only">: {{ $post->title }}</span> <x-icon name="arrow-right" class="size-4"/>
        </a>
    </div>
</article>
