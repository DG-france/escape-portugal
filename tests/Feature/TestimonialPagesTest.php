<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use App\Models\Destination;
use App\Models\Testimonial;
use App\Models\TourType;
use App\Models\TravelStyle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Testimonials tied to a destination / tour type / travel style show on that page; everything else shows general ones. */
class TestimonialPagesTest extends TestCase
{
    use RefreshDatabase;

    private function review(string $quote, array $links = []): Testimonial
    {
        return Testimonial::forceCreate(['name' => 'Guest', 'quote' => $quote, 'is_active' => true, 'is_placeholder' => false, 'sort' => 0] + $links);
    }

    /** escapesportugal.com has no destination or style pages: the tests add their own to check the feature. */
    private function places(): array
    {
        return [
            Destination::create(['name' => 'Test Lisbon', 'slug' => 'test-lisbon', 'is_active' => true, 'sort' => 1]),
            Destination::create(['name' => 'Test Porto', 'slug' => 'test-porto', 'is_active' => true, 'sort' => 2]),
            TravelStyle::create(['name' => 'Coastal', 'slug' => 'coastal', 'is_active' => true, 'sort' => 1]),
        ];
    }

    public function test_each_page_shows_its_own_reviews_and_general_pages_show_general_ones(): void
    {
        $this->seedContent();
        Testimonial::query()->delete();
        [$lisbon, $porto, $style] = $this->places();
        $type = TourType::where('is_active', true)->firstOrFail();

        $this->review('General review text.');
        $this->review('Lisbon review text.', ['destination_id' => $lisbon->id]);
        $this->review('Tour type review text.', ['tour_type_id' => $type->id]);
        $this->review('Style review text.', ['travel_style_id' => $style->id]);

        $this->get('/destinations/test-lisbon')->assertOk()->assertSee('Lisbon review text.')->assertSee('What Travelers Say About Test Lisbon')
            ->assertDontSee('General review text.')->assertDontSee('Style review text.');
        $this->get(route('tours.show', $type->slug))->assertOk()->assertSee('Tour type review text.')->assertDontSee('General review text.')->assertDontSee('Lisbon review text.');
        $this->get(route('travel-styles.show', $style->slug))->assertOk()->assertSee('Style review text.')->assertDontSee('General review text.');

        foreach (['/', '/about', '/destinations'] as $url) {
            $this->get($url)->assertOk()->assertSee('General review text.')->assertDontSee('Lisbon review text.')->assertDontSee('Style review text.');
        }

        // the Testimonials page lists every active review
        $this->get('/testimonials')->assertOk()->assertSee('General review text.')->assertSee('Lisbon review text.')->assertSee('Style review text.');

        // A destination with no reviews of its own falls back to the general ones, with the normal heading.
        $this->get('/destinations/test-porto')->assertOk()->assertSee('General review text.')->assertDontSee('Lisbon review text.')
            ->assertDontSee('What Travelers Say About Test Porto');
    }

    public function test_general_pages_show_every_review_when_none_are_general(): void
    {
        $this->seedContent();
        Testimonial::query()->delete();
        [$lisbon] = $this->places();
        $this->review('Only a Lisbon review.', ['destination_id' => $lisbon->id]);

        $this->get('/')->assertOk()->assertSee('Only a Lisbon review.');
    }

    public function test_admin_can_tie_a_review_to_a_destination_tour_type_and_style(): void
    {
        $this->seedContent();
        $admin = AdminUser::create(['name' => 'A', 'email' => 'a@example.com', 'password' => 'correct-horse-battery']);
        [$skye] = $this->places();

        $this->actingAs($admin, 'admin')->get('/admin/testimonials/create')->assertOk()->assertSee('What is this review about?')->assertSee($skye->name);

        $this->actingAs($admin, 'admin')->post('/admin/testimonials', [
            'name' => 'Real Guest', 'quote' => 'Loved Lisbon.', 'destination_id' => $skye->id, 'tour_type_id' => '', 'travel_style_id' => '', 'is_active' => '1',
        ])->assertRedirect('/admin/testimonials');

        $t = Testimonial::where('name', 'Real Guest')->firstOrFail();
        $this->assertSame($skye->id, $t->destination_id);
        $this->assertNull($t->tour_type_id);
        $this->actingAs($admin, 'admin')->get('/admin/testimonials')->assertOk()->assertSee($skye->name);

        // Clearing the dropdown makes it general again.
        $this->actingAs($admin, 'admin')->put("/admin/testimonials/{$t->id}", ['name' => 'Real Guest', 'quote' => 'Loved Lisbon.', 'destination_id' => '', 'is_active' => '1'])->assertRedirect();
        $this->assertNull($t->fresh()->destination_id);

        $this->actingAs($admin, 'admin')->post('/admin/testimonials', ['name' => 'X', 'quote' => 'Y', 'destination_id' => 99999])->assertSessionHasErrors('destination_id');
    }
}
