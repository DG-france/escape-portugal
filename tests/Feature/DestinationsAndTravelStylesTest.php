<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use App\Models\Destination;
use App\Models\Package;
use App\Models\TravelStyle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * escapesportugal.com has no destination or travel style pages, so /destinations and /travel-styles 404 until the
 * admin adds one. These tests add their own rows (test data, not site content) to check the features still work.
 */
class DestinationsAndTravelStylesTest extends TestCase
{
    use RefreshDatabase;

    /** Two destinations and two styles, with the first two copied packages placed on them. */
    private function catalogue(): array
    {
        $this->seedContent();
        $lisbon = Destination::create(['name' => 'Test Lisbon', 'slug' => 'test-lisbon', 'tagline' => 'Hills, trams and tiles', 'places' => "Belem Tower: riverside fort\nAlfama: old quarter", 'is_active' => true, 'sort' => 1]);
        $porto = Destination::create(['name' => 'Test Porto', 'slug' => 'test-porto', 'is_active' => true, 'sort' => 2]);
        $wine = TravelStyle::create(['name' => 'Wine & Food', 'slug' => 'wine-food', 'is_active' => true, 'sort' => 1]);
        $coast = TravelStyle::create(['name' => 'Coastal', 'slug' => 'coastal', 'is_active' => true, 'sort' => 2]);
        [$a, $b] = Package::published()->orderBy('id')->take(2)->get()->all();
        $a->update(['destination_id' => $lisbon->id]);
        $b->update(['destination_id' => $porto->id]);
        $wine->packages()->attach($a->id);

        return [$lisbon, $porto, $wine, $coast, $a->fresh(), $b->fresh()];
    }

    public function test_the_pages_404_while_there_are_none_as_on_the_source(): void
    {
        $this->seedContent();
        $this->get('/destinations')->assertNotFound();
        $this->get('/travel-styles')->assertNotFound();
        $this->get('/sitemap.xml')->assertOk()->assertDontSee('/destinations')->assertDontSee('/travel-styles');
    }

    public function test_destinations_overview_and_page_show_places_and_packages(): void
    {
        [$lisbon, , , , $a] = $this->catalogue();

        $this->get('/destinations')->assertOk()->assertSee('Test Lisbon')->assertSee(route('destinations.show', 'test-lisbon'));
        $html = $this->get('/destinations/test-lisbon')->assertOk()->assertSee('Discover Test Lisbon')->assertSee('Belem Tower')
            ->assertSee('More Destinations')->assertSee($a->title)->getContent();
        $this->assertSame(1, preg_match_all('/<h1[\s>]/', $html));
        $this->assertStringNotContainsStringIgnoringCase('scotland', $html);
    }

    public function test_travel_style_pages_list_only_their_packages(): void
    {
        [, , $wine, , $a, $b] = $this->catalogue();

        $this->get('/travel-styles')->assertOk()->assertSee('Wine &amp; Food', false)->assertSee('Coastal');
        $this->get('/travel-styles/wine-food')->assertOk()->assertSee('Wine &amp; Food Tours of Portugal', false)->assertSee('Other Ways to See Portugal')
            ->assertDontSee('&amp;amp;', false)
            ->assertViewHas('packages', fn ($list) => $list->contains('id', $a->id) && ! $list->contains('id', $b->id));
        $this->get('/travel-styles/nope')->assertNotFound();
    }

    public function test_sitemap_links_the_pages_once_they_exist(): void
    {
        $this->catalogue();
        $this->get('/sitemap.xml')->assertOk()->assertSee(route('destinations.index'))->assertSee(route('destinations.show', 'test-lisbon'))
            ->assertSee(route('travel-styles.show', 'coastal'));
    }

    public function test_admin_manages_travel_styles_and_ticks_packages_into_them(): void
    {
        [$lisbon, , $wine, , $a] = $this->catalogue();
        $editor = AdminUser::create(['name' => 'E', 'email' => 'e@example.com', 'password' => 'correct-horse-battery', 'role' => 'editor']);
        $this->actingAs($editor, 'admin');

        $this->get('/admin/travel-styles')->assertOk()->assertSee('Wine &amp; Food', false);
        $this->post('/admin/travel-styles', ['name' => 'Family', 'tagline' => 'All ages', 'highlights' => "Kid-friendly stops\nShorter drives", 'is_active' => '1'])
            ->assertRedirect('/admin/travel-styles');
        $family = TravelStyle::where('slug', 'family')->first();
        $this->assertSame('All ages', $family->tagline);

        $p = $a;
        $this->put("/admin/packages/{$p->id}", ['title' => $p->title, 'tour_type_id' => $p->tour_type_id, 'destination_id' => $p->destination_id,
            'nights' => $p->nights, 'currency' => 'USD', 'is_published' => '1', 'travel_styles' => [$family->id]])->assertSessionHasNoErrors();
        $this->assertSame([$family->id], $p->fresh()->travelStyles->pluck('id')->all());
        $this->get('/travel-styles/family')->assertOk()->assertSee($p->title);

        $this->put("/admin/destinations/{$lisbon->id}", ['name' => $lisbon->name, 'tagline' => 'New line', 'places' => 'Somewhere: nice', 'is_active' => '1'])->assertSessionHasNoErrors();
        $this->assertSame('New line', $lisbon->fresh()->tagline);

        $this->delete("/admin/travel-styles/{$family->id}")->assertRedirect('/admin/travel-styles');
        $this->assertNotNull($p->fresh());
        $this->assertCount(0, $p->fresh()->travelStyles);
    }

    public function test_a_package_can_be_featured_on_extra_destinations_from_the_package_form(): void
    {
        [$lisbon, $porto, $wine, , $p] = $this->catalogue();
        $admin = AdminUser::create(['name' => 'A', 'email' => 'a@example.com', 'password' => 'correct-horse-battery', 'role' => 'admin']);
        $this->actingAs($admin, 'admin');
        $base = ['title' => $p->title, 'tour_type_id' => $p->tour_type_id, 'destination_id' => $p->destination_id, 'nights' => $p->nights, 'currency' => 'USD', 'is_published' => '1'];

        $this->get("/admin/packages/{$p->id}/edit")->assertOk()->assertSee('Where this package is featured');
        // the main destination is ignored if ticked; only extra ones are stored
        $this->put("/admin/packages/{$p->id}", $base + ['featured_destinations' => [$lisbon->id, $porto->id], 'travel_styles' => [$wine->id]])->assertSessionHasNoErrors();
        $this->assertSame([$porto->id], $p->fresh()->featuredDestinations->pluck('id')->all());

        $this->get('/destinations/test-porto')->assertViewHas('packages', fn ($l) => $l->contains('id', $p->id));
        $this->get('/destinations')->assertViewHas('destinations', fn ($ds) => $ds->firstWhere('id', $porto->id)->packages_count === Package::published()->listedOn($porto)->count());

        // unticking removes it again
        $this->put("/admin/packages/{$p->id}", $base)->assertSessionHasNoErrors();
        $this->assertCount(0, $p->fresh()->featuredDestinations);
        $this->assertCount(0, $p->fresh()->travelStyles);
        $this->get('/destinations/test-porto')->assertViewHas('packages', fn ($l) => ! $l->contains('id', $p->id));
    }

    public function test_destination_and_travel_style_forms_tick_packages_in_and_out(): void
    {
        [$lisbon, , , $coast, $own, $extra] = $this->catalogue();
        $admin = AdminUser::create(['name' => 'A', 'email' => 'a@example.com', 'password' => 'correct-horse-battery', 'role' => 'admin']);
        $this->actingAs($admin, 'admin');

        // travel style: the ticks are exactly its packages
        $this->get("/admin/travel-styles/{$coast->id}/edit")->assertOk()->assertSee('Packages on this travel style')->assertSee($own->title);
        $this->put("/admin/travel-styles/{$coast->id}", ['name' => $coast->name, 'is_active' => '1', 'package_picker' => '1', 'package_ids' => [$own->id, $extra->id]])->assertSessionHasNoErrors();
        $this->assertEqualsCanonicalizing([$own->id, $extra->id], $coast->fresh()->packages->pluck('id')->all());
        $this->put("/admin/travel-styles/{$coast->id}", ['name' => $coast->name, 'is_active' => '1', 'package_picker' => '1'])->assertSessionHasNoErrors();
        $this->assertCount(0, $coast->fresh()->packages);

        // destination: own packages are always listed; only extra ones are stored as featured
        $this->get("/admin/destinations/{$lisbon->id}/edit")->assertOk()->assertSee('(main destination)');
        $this->put("/admin/destinations/{$lisbon->id}", ['name' => $lisbon->name, 'is_active' => '1', 'package_picker' => '1', 'package_ids' => [$own->id, $extra->id]])->assertSessionHasNoErrors();
        $this->assertSame([$extra->id], $lisbon->fresh()->featuredPackages->pluck('id')->all());
        $this->get('/destinations/test-lisbon')->assertViewHas('packages', fn ($l) => $l->contains('id', $extra->id) && $l->contains('id', $own->id));
    }
}
