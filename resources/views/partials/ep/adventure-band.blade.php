{{-- "Embark on Your Next Adventure / Book Your Dream Tour Today!" band of the tour type pages, copied from
     escapesportugal.com: tag icon, four outlined counters on the shaded grey photo, square "Get Quote Now!". The
     numbers are the source's (listed in CONTENT_TO_CONFIRM.md). $adventureTitle: About Us words it "Start Your Next Adventure ...". Photo under a dark shade (darker than the source) so the white text passes WCAG AA. --}}
@php $abPhoto = \App\Models\Media::byStem('ep-band-adventure'); @endphp
<section class="relative isolate overflow-hidden bg-[#5f6e7a] py-16 sm:py-24" aria-labelledby="adventure-title">
    @if($abPhoto)<x-picture :path="$abPhoto->path" alt="" sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover"/>@endif
    <div class="absolute inset-0 -z-10 bg-[#2d3a44]/60" aria-hidden="true"></div>
    <div class="container-x text-center text-white">
        <img src="{{ asset('images/site/tag.png') }}" alt="" width="51" height="64" loading="lazy" class="mx-auto h-16 w-auto">
        <h2 id="adventure-title" class="mx-auto mt-6 max-w-3xl font-serif text-3xl font-bold leading-tight text-white sm:text-[2.6rem]">{{ $adventureTitle ?? 'Embark on Your Next Adventure Book Your Dream Tour Today!' }}</h2>
        <ul class="mx-auto mt-12 grid max-w-3xl grid-cols-2 gap-5 sm:grid-cols-4">
            @foreach([[214, 'Portugal Locations'], [149, 'Private Tours'], [12, 'Personal Advisors'], [7, 'Days Support']] as [$abNum, $abLabel])
                <li class="rounded-xl border-2 border-white px-4 py-8">
                    <span class="block font-ui text-5xl font-bold" data-count-to="{{ $abNum }}">{{ $abNum }}</span>
                    <span class="mx-auto mt-6 block max-w-[7rem] font-ui text-lg uppercase leading-tight">{{ $abLabel }}</span>
                </li>
            @endforeach
        </ul>
        <button type="button" class="btn btn-primary btn-square btn-lg mt-10 min-w-[17rem]" data-title="Request a quote"
                @click="$store.modal.show({form:'header_modal', ...$el.dataset})">Get Quote Now!</button>
    </div>
</section>
