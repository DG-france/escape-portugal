<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use App\Models\Destination;
use App\Models\Faq;
use App\Models\TravelStyle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Destination and travel style pages show their own FAQs, else the general ones; /faqs shows only the general ones.
 * escapesportugal.com has no destination or style pages, so the tests add their own.
 */
class PageFaqTest extends TestCase
{
    use RefreshDatabase;

    private Destination $lisbon;

    private TravelStyle $coastal;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedContent();
        $this->lisbon = Destination::create(['name' => 'Test Lisbon', 'slug' => 'test-lisbon', 'is_active' => true, 'sort' => 1]);
        $this->coastal = TravelStyle::create(['name' => 'Coastal', 'slug' => 'coastal', 'is_active' => true, 'sort' => 1]);
        Faq::create(['question' => 'How do we get around Lisbon?', 'answer' => '<p>By tram.</p>', 'destination_id' => $this->lisbon->id, 'is_active' => true, 'sort' => 1]);
        Faq::create(['question' => 'Which beaches can we visit?', 'answer' => '<p>Many.</p>', 'travel_style_id' => $this->coastal->id, 'is_active' => true, 'sort' => 1]);
    }

    public function test_pages_show_their_own_faqs_and_general_pages_do_not(): void
    {
        $this->get('/destinations/test-lisbon')->assertOk()->assertSee('Questions About Test Lisbon')->assertSee('How do we get around Lisbon?')
            ->assertDontSee('Which beaches can we visit?')->assertSee('"@type":"FAQPage"', false);
        $this->get('/travel-styles/coastal')->assertOk()->assertSee('Questions About Coastal Trips')->assertSee('Which beaches can we visit?');

        foreach (['/', '/faqs'] as $url) {
            $this->get($url)->assertOk()->assertDontSee('How do we get around Lisbon?')->assertDontSee('Which beaches can we visit?');
        }
    }

    public function test_a_page_without_its_own_faqs_falls_back_to_the_general_ones(): void
    {
        Faq::where('destination_id', $this->lisbon->id)->delete();
        $general = Faq::home()->firstOrFail();

        $this->get('/destinations/test-lisbon')->assertOk()->assertSee($general->question)->assertDontSee('Questions About Test Lisbon')
            ->assertDontSee('"@type":"FAQPage"', false);
    }

    public function test_admin_can_put_an_faq_on_a_destination_or_style_page(): void
    {
        $admin = AdminUser::create(['name' => 'A', 'email' => 'a@example.com', 'password' => 'correct-horse-battery']);
        $style = $this->coastal;

        $this->actingAs($admin, 'admin')->get('/admin/faqs/create')->assertOk()->assertSee('Destination: Test Lisbon')->assertSee('Travel style: Coastal');
        $this->actingAs($admin, 'admin')->get('/admin/faqs')->assertOk()->assertSee('Destination: Test Lisbon');

        $this->actingAs($admin, 'admin')->post('/admin/faqs', ['question' => 'Coast Q?', 'answer' => 'A.', 'place' => "travel_style_id:{$style->id}", 'is_active' => '1'])
            ->assertRedirect('/admin/faqs');
        $faq = Faq::where('question', 'Coast Q?')->firstOrFail();
        $this->assertSame($style->id, $faq->travel_style_id);
        $this->assertNull($faq->destination_id);
        $this->actingAs($admin, 'admin')->get("/admin/faqs/{$faq->id}/edit")->assertOk()->assertSee('value="travel_style_id:'.$style->id.'" selected', false);

        // Back to the general list.
        $this->actingAs($admin, 'admin')->put("/admin/faqs/{$faq->id}", ['question' => 'Coast Q?', 'answer' => 'A.', 'place' => '', 'is_active' => '1'])->assertRedirect();
        $this->assertNull($faq->fresh()->travel_style_id);

        $this->actingAs($admin, 'admin')->post('/admin/faqs', ['question' => 'X', 'answer' => 'Y', 'place' => 'destination_id:99999'])->assertSessionHasErrors('place');
    }
}
