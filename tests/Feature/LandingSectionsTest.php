<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Old source links and survey icons. (The name is kept from the platform this site was built from; escapesportugal.com
 * has no section-built landing pages, so that feature is not used here.)
 */
class LandingSectionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_old_addresses_redirect_and_dead_links_are_unwrapped(): void
    {
        $this->get('/self-drive')->assertStatus(301)->assertRedirect(route('tours.show', 'self-drive'));
        $this->get('/chauffeur-driven')->assertStatus(301)->assertRedirect(route('tours.show', 'chauffeur-driven'));
        $this->get('/meet-the-team')->assertRedirect(route('team'));
        // links back to escapesportugal.com become local paths; links to its uploaded files keep only the words
        $this->assertSame(
            '<p><a href="/self-drive">Self drive</a> and our brochure</p>',
            \App\Support\DeadLinks::strip('<p><a href="https://escapesportugal.com/self-drive">Self drive</a> and <a href="https://www.escapesportugal.com/wp-content/uploads/x.pdf">our brochure</a></p>'),
        );
    }

    public function test_survey_image_icons_are_shown_as_images_not_as_text(): void
    {
        $step = \App\Models\QuizStep::create(['key' => 'region', 'question' => 'Where?', 'type' => 'tiles', 'sort' => 1, 'is_active' => true]);
        $step->options()->create(['label' => 'Lisbon', 'icon' => '/images/site/pin.png', 'sort' => 1, 'is_active' => true]);

        $view = $this->blade('<x-hero-survey/>');

        $view->assertSee('<img src="/images/site/pin.png"', false);
        $view->assertDontSee('>/images/site/pin.png<', false);
    }
}
