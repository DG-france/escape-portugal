{{-- Section title as on escapesportugal.com: optional eyebrow ("— CHOOSE YOUR PACE"), Fraunces title (Playfair with
     serif: true, as on the inner pages), optional intro. Vars: eyebrow, title, intro, align (center|left), dark, serif, tag, id.
     Use page-specific variable names in the including page: these names are read here. --}}
@php
    $tAlign = ($align ?? 'center') === 'left' ? 'text-left' : 'text-center mx-auto';
    $tTag = $tag ?? 'h2';
@endphp
<div class="{{ $tAlign }} {{ ($align ?? 'center') === 'left' ? '' : 'max-w-3xl' }}">
    @if(! empty($eyebrow))<p class="ep-eyebrow {{ ! empty($dark) ? 'on-dark' : '' }}">{{ $eyebrow }}</p>@endif
    <{{ $tTag }} @if(! empty($id)) id="{{ $id }}" @endif class="ep-h2 {{ ! empty($serif) ? 'serif' : '' }} {{ ! empty($dark) ? 'on-dark' : '' }} {{ ! empty($eyebrow) ? 'mt-3' : '' }}">{{ $title }}</{{ $tTag }}>
    @if(! empty($intro))<p class="mt-4 text-[1.05rem] leading-relaxed {{ ! empty($dark) ? 'text-white/90' : 'text-ink-soft' }}">{{ $intro }}</p>@endif
</div>
