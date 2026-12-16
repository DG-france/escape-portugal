<?php

namespace Database\Seeders;

use App\Models\Media;
use App\Models\Page;
use App\Models\Setting;
use App\Services\ImageService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

/**
 * Imports the design photos in database/seed-images (downloaded from escapesportugal.com by
 * scripts/source-import/fetch-design-images.php; source of each in credits.json, shown on /photo-credits)
 * and sets the home hero / share image. Views pick them by stem with Media::byStem().
 * Only the stems listed here are imported. `php artisan images:import-seed` (run on every deploy) imports any
 * stem listed here that is not in the library yet.
 */
class ImageSeeder extends Seeder
{
    public const ALT = [
        // escapesportugal.com design photos (the company's own; reused with the owner's confirmation, 2026-12-15)
        'ep-home-hero' => 'Golden limestone cliffs above the Atlantic on the Algarve coast of Portugal',
        'ep-home-intro' => 'Kayaks and a boat in a turquoise cove between sea arches on the Algarve coast',
        'ep-type-self-drive' => 'A couple driving a rental car past a yellow tram on a Lisbon street',
        'ep-type-chauffeur' => 'A chauffeur-driven car on a coastal road above a whitewashed Algarve village',
        'ep-type-coach' => 'A touring coach on a riverside street in Porto with the Dom Luís I Bridge behind',
        'ep-why-band' => 'A sandy cove between golden cliffs on the Algarve coast',
        'ep-booking' => 'Lisbon’s Alfama rooftops at dusk with the river Tagus beyond',
        'ep-offer' => 'A picnic basket with wine and grapes on a beach in Portugal',
        'ep-menu-1' => 'A couple driving through Portugal, seen from the back seat',
        'ep-menu-2' => 'A chauffeur opening the car door on a cobbled street above the sea',
        'ep-menu-3' => 'A group of travellers walking beside their touring coach in Porto',
        'ep-menu-4' => 'Porto’s Ribeira and the Douro river at sunset',
        'ep-menu-team' => 'The Escapes Portugal team in branded shirts above Lisbon',
        'ep-menu-why' => 'Wooden steps down to a sandy cove and sea stacks on the Algarve coast at sunrise',
        'ep-menu-testimonials' => 'Porto’s Ribeira lit up at dusk beside the Douro river',
        'ep-hero-self-drive' => 'A couple driving through Portugal, seen from the back seat',
        'ep-intro-self-drive' => 'A smiling couple driving along the coast in Portugal',
        'ep-hero-chauffeur' => 'A chauffeur opening the car door on a cobbled street above the sea',
        'ep-intro-chauffeur' => 'A chauffeur-driven car on a coastal road above a whitewashed village',
        'ep-hero-coach' => 'A group of travellers walking beside their touring coach in Porto',
        'ep-intro-coach' => 'Red rooftops and church spires of a historic European old town',
        'ep-support-coach' => 'Passengers boarding a coach at a bus stop',
        'ep-band-adventure' => 'Sea stacks and cliffs on the Algarve coast at sunset',
        'ep-about-1' => 'A traveller standing on the rocks above the sea on the Portuguese coast',
        'ep-about-2' => 'Kayaks in a turquoise cove between sea arches on the Algarve coast',
        'ep-about-3' => 'A beach below green cliffs on the Algarve coast',
        'ep-about-apart' => 'Porto and the Dom Luís I Bridge lit up at dusk',
        'ep-about-story' => 'A traveller in a straw hat looking up at a tiled church in Porto',
        'ep-about-why' => 'Hand-drawn Portugal travel icons: trams, tiles, Porto and Lisbon landmarks',
        'ep-hero-why' => 'Wooden steps down to a beach and sea stacks on the Algarve coast at sunrise',
        'ep-why-details' => 'A traveller beside a yellow Lisbon tram',
        'ep-why-formula' => 'A smiling traveller in sunglasses above the rooftops of Lisbon',
        'ep-why-step-1' => 'A traveller in a straw hat outside a tiled church in Porto',
        'ep-why-step-2' => 'A road map of Portugal',
        'ep-why-step-3' => 'A traveller photographing Porto and the Douro river',
        'ep-why-step-4' => 'A traveller under the Rua Augusta Arch in Lisbon',
        'ep-why-step-5' => 'A traveller by the Douro river looking across to Porto',
        'ep-hero-team' => 'Porto’s riverside old town at sunset',
        'ep-hero-testimonials' => 'Porto’s Ribeira lit up at night beside the Douro river',
        'ep-hero-faq' => 'Porto and the Douro river at sunset',
        'ep-hero-blog' => 'A clifftop village above the Atlantic at sunset',
        'ep-hero-terms' => 'An old town of church spires and rooftops beside a wide river',
        'ep-hero-privacy' => 'The rooftops of Porto with the Clérigos Tower at sunrise',
        'ep-hero-thanks' => 'A seaside town with a marina below green hills in Portugal',
        'ep-hero-contact' => 'A busy beach below golden cliffs on the Algarve coast',
    ];

    public function run(): void
    {
        $dir = database_path('seed-images');
        if (! File::isDirectory($dir)) {
            return;
        }

        $svc = app(ImageService::class);
        foreach (self::ALT as $slug => $alt) {
            $file = "{$dir}/{$slug}.jpg";
            if (File::exists($file) && Media::where('original_name', "{$slug}.jpg")->doesntExist()) {
                $svc->store($file, $alt, "{$slug}.jpg");
            }
        }

        $hero = Media::where('original_name', 'ep-home-hero.jpg')->first();
        $home = Page::where('key', 'home')->first();
        if ($hero && $home && empty($home->data['hero_image'])) {
            $home->update(['data' => array_merge($home->data ?? [], ['hero_image' => $hero->path]), 'og_image' => $hero->path]);
            Setting::put('default_og_image', $hero->path);
        }
    }

    /** Stored path of a seeded photo, or null when it is not imported (e.g. in tests). */
    public static function path(?string $stem): ?string
    {
        return $stem ? Media::where('original_name', "{$stem}.jpg")->value('path') : null;
    }
}
