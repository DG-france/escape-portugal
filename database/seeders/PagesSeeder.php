<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Support\Html;
use Illuminate\Database\Seeder;

/**
 * The editable page texts (Admin > Pages), copied from escapesportugal.com on 2026-12-15.
 * content = the page's main editable text; the fixed sections around it are written in the views.
 * Terms and Privacy are the source's own text (database/seeders/data/source/page-content.json, "legal"):
 * listed for legal review in docs/reference/CONTENT_TO_CONFIRM.md. Existing pages are never overwritten.
 */
class PagesSeeder extends Seeder
{
    public function run(): void
    {
        $legal = json_decode((string) @file_get_contents(database_path('seeders/data/source/page-content.json')), true)['legal'] ?? [];
        $legalPage = fn (string $key, string $title, string $meta) => [
            'title' => $title, 'content' => Html::clean($legal[$key]['body'] ?? '<p>[CONFIRM: text]</p>'),
            'data' => ['updated' => $legal[$key]['updated'] ?? null, 'source' => $legal[$key]['url'] ?? null],
            'seo_title' => $title, 'meta_description' => $meta,
        ];

        $pages = [
            'home' => ['title' => 'Home', 'content' => null, 'data' => [],
                'seo_title' => 'Escapes Portugal | Self Drive, Chauffeur Driven and Coach Tours of Portugal',
                'meta_description' => 'Guided, self-drive or private. Experience Portugal’s breathtaking coastlines, historic cities and vineyard valleys on expertly crafted journeys, designed around the way you like to travel.'],
            'about' => ['title' => 'About Us',
                'content' => '<p>Escapes Portugal was created from a genuine passion for travel and a deep appreciation for Portugal’s culture, landscapes, and way of life. What began as sharing insider knowledge and favourite hidden spots has grown into a trusted travel company serving couples, families, and explorers from around the world.</p>'
                    .'<p>Over time, we’ve learned that travellers want freedom without the stress of planning. That’s why our journeys are built around flexibility, expert coordination, and dedicated support throughout your trip.</p>'
                    .'<p>Today, we’re proud to help guests experience Portugal in authentic, seamless, and truly meaningful ways.</p>',
                'data' => ['intro' => 'We\'re here to make your Portugal journey smooth, inspiring, and truly unforgettable.'],
                'seo_title' => 'About Us', 'meta_description' => 'Escapes Portugal creates self-drive, chauffeur-driven and coach journeys across Portugal: smooth, flexible and inspiring, with dedicated support throughout your trip.'],
            'why' => ['title' => 'Why Us?',
                'content' => '<p>Planning your Portugal escape? Don’t just visit — experience the country the way it’s meant to be. At Escapes Portugal, we go beyond the basics, crafting journeys filled with comfort, flexibility, and unforgettable moments you’ll cherish for years.</p>',
                'data' => ['intro' => 'Discover seamless Portugal travel with tailored itineraries, local expertise, and dedicated support designed to make your journey effortless and inspiring.'],
                'seo_title' => 'Why Us', 'meta_description' => 'Discover seamless Portugal travel with tailored itineraries, local expertise, and dedicated support designed to make your journey effortless and inspiring.'],
            'team' => ['title' => 'Meet Our Team', 'content' => null,
                'data' => ['intro' => 'Meet the passionate travel specialists who bring your Portugal journey to life with local expertise, thoughtful planning, and dedicated support.'],
                'seo_title' => 'Meet Our Team', 'meta_description' => 'Meet the passionate travel specialists who bring your Portugal journey to life with local expertise, thoughtful planning, and dedicated support.'],
            'contact' => ['title' => 'Contact Us',
                'content' => '<p>Have questions about one of our tours or need assistance with your booking? Our travel specialists are here to guide you every step of the way.</p>',
                'data' => ['intro' => 'Have questions or need help planning your trip? Our team is here to assist you every step of the way.'],
                'seo_title' => 'Contact Us', 'meta_description' => 'Have questions or need help planning your trip? Contact the Escapes Portugal travel specialists by phone, email or the form.'],
            'terms' => $legalPage('terms', 'Terms and Conditions', 'The Terms and Conditions for using the Escapes Portugal website, services and tour packages.'),
            'privacy' => $legalPage('privacy', 'Privacy Policy', 'How Escapes Portugal collects, uses and protects your personal information.'),
            'thank-you' => ['title' => 'Thank You', 'content' => null, 'data' => [], 'seo_title' => 'Thank you for your enquiry', 'meta_description' => '', 'noindex' => true],
        ];

        foreach ($pages as $key => $p) {
            Page::firstOrCreate(['key' => $key], $p);
        }
    }
}
