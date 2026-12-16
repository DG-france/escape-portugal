<?php

namespace Database\Seeders;

use App\Models\TourType;
use Illuminate\Database\Seeder;

/**
 * The three tour types of escapesportugal.com (copied 2026-12-15): Self Drive, Chauffeur Driven, Coach Tours.
 * summary = the text on the home page card, description = the intro block of the tour type page (its <h2> is the
 * block's title), image = the home page card photo. The site has no destinations or travel styles.
 * The packages come from `php artisan source:import`. Only creates rows whose slug does not exist yet,
 * so admin edits are never overwritten.
 */
class CatalogSeeder extends Seeder
{
    public const TYPES = [
        'self-drive' => [
            'Self Drive', 'type-self-drive',
            'For independent travellers, our self-drive tours offer total flexibility. Enjoy a personalised route, your own rental car, and handpicked stays for a seamless Portugal adventure.',
            'Your Portugal, Your Way',
            'Explore Portugal at your own pace with our self-drive tours. From dramatic coastlines to historic towns and vineyard valleys, discover the country on your schedule. With a rental car, personalised itinerary, and 24/7 support, you’ll enjoy total freedom with complete peace of mind.',
        ],
        'chauffeur-driven' => [
            'Chauffeur Driven', 'type-chauffeur',
            'For those who value comfort and ease, our chauffeur-driven tours deliver a refined way to explore Portugal. Relax while your private driver handles every detail.',
            'Travel in Luxury and Comfort',
            'Sit back, relax, and experience Portugal without the worry of driving. Our chauffeur-driven tours include a professional local driver who knows the most scenic routes, cultural highlights, and hidden gems. With premium vehicles, personalised itineraries, and 24/7 support, this is one of the most refined ways to explore Portugal.',
        ],
        'coach-tours' => [
            'Coach Tours', 'type-coach',
            'Ideal for travellers who prefer a structured experience. Discover Portugal’s highlights aboard modern coaches with expert guides leading the way.',
            'Explore Premium Coach Tours for All Groups',
            'Experience Portugal with ease and confidence. Our coach tours combine comfort, convenience, and cultural discovery in one seamless journey. Relax while expert guides and professional drivers lead you through Portugal’s historic cities, scenic coastlines, and vibrant local traditions.',
        ],
    ];

    public function run(): void
    {
        $i = 0;
        foreach (self::TYPES as $slug => [$name, $icon, $summary, $introTitle, $intro]) {
            TourType::firstOrCreate(['slug' => $slug], [
                'name' => $name, 'icon' => "/images/site/{$icon}.png", 'summary' => $summary,
                'description' => '<h2>'.e($introTitle).'</h2><p>'.e($intro).'</p>',
                'image' => ImageSeeder::path('ep-'.$icon), 'sort' => $i++, 'is_active' => true,
                'seo_title' => "{$name} Tours of Portugal",
                'meta_description' => $summary,
            ]);
        }
    }
}
