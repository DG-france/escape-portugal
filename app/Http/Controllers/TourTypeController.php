<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use App\Models\TourType;
use App\Support\Seo;

class TourTypeController extends Controller
{
    /** /tours/{slug}: the self-drive, chauffeur-driven and coach-tours pages (escapesportugal.com /self-drive etc. 301 here). */
    public function show(string $slug)
    {
        $type = TourType::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $packages = $type->packages()->published()->with(['tourType', 'images'])->get();

        return view('tours.show', [
            'type' => $type, 'packages' => $packages, 'testimonials' => Testimonial::forPage('tour_type_id', $type->id),
            'seo' => Seo::make($type->seo_title ?: "{$type->name} Tours of Portugal", $type->meta_description ?: $type->summary, [
                'image' => $type->image,
                'breadcrumbs' => [['name' => 'Home', 'url' => url('/')], ['name' => $type->name, 'url' => route('tours.show', $type->slug)]],
            ]),
        ]);
    }
}
