<?php

namespace Tests\Feature;

use App\Models\Destination;
use App\Models\Package;
use App\Models\TourType;
use App\Models\TravelStyle;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** The catalogue copied from escapesportugal.com: three tour types, 30 packages (source:import), no destinations or travel styles. */
class PackageContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalogue_has_the_tour_types_and_the_copied_packages(): void
    {
        $this->seedContent();

        $this->assertSame(['self-drive', 'chauffeur-driven', 'coach-tours'], TourType::orderBy('sort')->pluck('slug')->all());
        $this->assertSame(0, Destination::active()->count(), 'the source has no destination pages');
        $this->assertSame(0, TravelStyle::active()->count(), 'the source has no travel style pages');
        $this->assertSame(30, Package::count());

        foreach (Package::with('tourType')->get() as $p) {
            $this->assertNotNull($p->tourType, "{$p->slug} has a tour type");
            $this->assertFalse((bool) $p->is_sample, "{$p->slug} is copied, not a sample");
            $this->assertNotEmpty($p->itinerary, $p->slug);
            $this->assertNotEmpty($p->inclusions, $p->slug);
            foreach (['scotland', 'scottish', 'new zealand'] as $word) {
                $this->assertStringNotContainsStringIgnoringCase($word, json_encode($p->only(['title', 'subtitle', 'summary', 'intro'])), "{$p->slug}: {$word}");
            }
        }
    }

    public function test_package_page_shows_itinerary_overnights_and_inclusions(): void
    {
        $this->seedContent();
        $p = Package::where('slug', 'portugal-in-depth')->firstOrFail();

        $this->get($p->url())->assertOk()->assertSee($p->title)->assertSee('id="itinerary-title"', false)
            ->assertSee('Day 1: Lisbon')
            ->assertSee('Services of a professional tour manager/guide.')
            ->assertSee('Double Tree by Hilton Lisbon Fontana Park', false)
            ->assertSee('Enquire Now')->assertSee('id="package-enquire-consent"', false);
    }

    public function test_reseeding_never_overwrites_admin_edits(): void
    {
        $this->seedContent();
        $p = Package::firstOrFail();
        $p->update(['title' => 'Edited in the admin']);

        $this->seed(CatalogSeeder::class);
        $this->artisan('source:import', ['--only' => 'packages', '--no-images' => true])->assertSuccessful();
        $this->assertSame('Edited in the admin', $p->fresh()->title);
    }
}
