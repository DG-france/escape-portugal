{{-- Photo tiles linking to destination or travel style pages (shown only when the admin adds some; escapesportugal.com has none).
     Vars: $tileItems (models with name, slug, image, summary, packages_count), $tileRoute ('destinations.show' | 'travel-styles.show'). --}}
<ul class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
    @foreach($tileItems as $ti)
        <li>
            <a href="{{ route($tileRoute, $ti->slug) }}" class="group relative isolate flex aspect-[4/3] flex-col justify-end overflow-hidden rounded-2xl p-6 text-white">
                @if($ti->image)<x-picture :path="$ti->image" alt="" sizes="(min-width: 1024px) 24rem, (min-width: 640px) 45vw, 92vw" class="absolute inset-0 -z-20 h-full w-full object-cover transition duration-700 group-hover:scale-105"/>
                @else<span class="absolute inset-0 -z-20 bg-brand-navy-soft"></span>@endif
                <span class="absolute inset-0 -z-10 bg-gradient-to-t from-brand-navy-dark/85 via-brand-navy-dark/30 to-transparent" aria-hidden="true"></span>
                <span class="font-serif text-2xl font-bold">{{ $ti->name }}</span>
                <span class="mt-1 text-sm text-white/90">{{ (int) $ti->packages_count }} {{ \Illuminate\Support\Str::plural('package', (int) $ti->packages_count) }}</span>
            </a>
        </li>
    @endforeach
</ul>
