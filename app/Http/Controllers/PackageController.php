<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\Testimonial;
use App\Models\TourType;
use App\Support\Seo;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    /** /packages: every published package, filterable by tour type (?type=self-drive). Filtered views are noindex. */
    public function index(Request $request)
    {
        $types = TourType::active()->get();
        $query = Package::published()->with(['tourType', 'images']);
        $type = $types->firstWhere('slug', $request->query('type'));
        $type && $query->where('tour_type_id', $type->id);

        return view('packages.index', [
            'testimonials' => Testimonial::forPage(),
            'packages' => $query->get(), 'types' => $types, 'type' => $type,
            'seo' => Seo::make('Portugal Tour Packages: Self Drive, Chauffeur Driven and Coach Tours',
                'Browse our Portugal tour packages: self-drive, chauffeur-driven and coach tours through Lisbon, Porto, the Algarve and beyond. Request a free quote.',
                ['canonical' => route('packages.index'), 'noindex' => (bool) $type,
                    'breadcrumbs' => [['name' => 'Home', 'url' => url('/')], ['name' => 'Packages', 'url' => route('packages.index')]]]),
        ]);
    }

    public function show(Package $package)
    {
        abort_unless($package->is_published, 404);
        $package->load(['tourType', 'images']);

        $schema = [
            '@context' => 'https://schema.org', '@type' => 'TouristTrip',
            'name' => $package->title, 'description' => $package->summary,
            'touristType' => $package->tourType->name,
            'itinerary' => ['@type' => 'ItemList', 'itemListElement' => collect($package->itinerary ?? [])->values()->map(fn ($d, $i) => [
                '@type' => 'ListItem', 'position' => $i + 1, 'name' => $d['title'] ?? '', 'description' => $d['body'] ?? '',
            ])->all()],
        ];

        return view('packages.show', [
            'package' => $package,
            'seo' => Seo::make($package->seo_title ?: $package->title, $package->meta_description ?: $package->summary, [
                'image' => $package->og_image ?: $package->coverPath(), 'noindex' => $package->noindex, 'type' => 'article',
                'breadcrumbs' => [['name' => 'Home', 'url' => url('/')], ['name' => $package->tourType->name, 'url' => route('tours.show', $package->tourType->slug)], ['name' => $package->title, 'url' => $package->url()]],
                'schema' => [$schema],
            ]),
        ]);
    }
}
