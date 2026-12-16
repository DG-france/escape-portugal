<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Support\Html;
use Illuminate\Database\Seeder;

/**
 * FAQs (22, in the source's five groups), reviews and team cards copied from escapesportugal.com (2026-12-15,
 * database/seeders/data/source/page-content.json; the owner confirmed rights to the content). Team photos and the
 * blog posts come from `php artisan source:import`. Only fills empty tables, so admin edits survive.
 */
class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $data = json_decode((string) @file_get_contents(database_path('seeders/data/source/page-content.json')), true) ?: [];

        if (! Faq::whereNull('package_id')->whereNull('tour_type_id')->whereNull('destination_id')->whereNull('travel_style_id')->exists()) {
            foreach ($data['faqs'] ?? [] as $i => $f) {
                Faq::create(['question' => $f['question'], 'answer' => Html::clean($f['answer']), 'group' => $f['group'], 'sort' => $i + 1, 'is_active' => true]);
            }
        }

        // "What Travelers Are Saying About Our Tours": the source shows "3 days ago" etc. under each name (kept in `source`)
        if (! Testimonial::exists()) {
            foreach ($data['testimonials'] ?? [] as $i => $t) {
                Testimonial::create(['name' => $t['name'], 'quote' => $t['text'], 'source' => $t['date'], 'is_placeholder' => false, 'is_active' => true, 'sort' => $i + 1]);
            }
        }

        if (! TeamMember::exists()) {
            foreach ($data['team'] ?? [] as $i => $t) {
                TeamMember::create(['name' => $t['name'], 'role' => null, 'bio' => $t['bio'], 'profile' => '<p>'.e($t['bio']).'</p>', 'sort' => $i + 1, 'is_active' => true]);
            }
        }
    }
}
