<?php

namespace Tests\Feature;

use App\Models\Package;
use App\Models\Page;
use App\Models\Post;
use App\Models\TourType;
use App\Support\Html;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Pages copied from escapesportugal.com: content pages made in the admin, source URL redirects, packages, sanitiser. */
class SourcePagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_content_page_shows_its_title_and_text(): void
    {
        $this->seedContent();
        Page::create(['key' => 'src-algarve', 'slug' => 'algarve', 'template' => 'content', 'title' => 'Algarve Tours',
            'seo_title' => 'Algarve Tours', 'meta_description' => 'Tours of the Algarve coast, planned around you.',
            'content' => '<h2>Coastal Algarve Vacations</h2><p>Golden cliffs and quiet coves.</p>']);

        $html = $this->get('/algarve')->assertOk()->assertSee('Algarve Tours')->assertSee('Golden cliffs and quiet coves.')
            ->assertSee('Get Quote Now!')->getContent();
        $this->assertSame(1, preg_match_all('/<h1[\s>]/', $html));
        $this->get('/no-such-page')->assertNotFound();
        $this->get('/sitemap.xml')->assertOk()->assertSee(url('/algarve'));
    }

    public function test_source_urls_redirect_to_the_copied_pages(): void
    {
        $this->seedContent();
        $p = Package::published()->first();
        $post = Post::published()->first();

        $this->get('/about-us')->assertRedirect(route('about'))->assertStatus(301);
        $this->get('/contact-us')->assertRedirect(route('contact'));
        $this->get('/frequently-asked-questions')->assertRedirect(route('faqs'));
        $this->get('/privacy-policies')->assertRedirect(route('privacy'));
        $this->get('/team/'.'some-consultant')->assertRedirect(route('team'));
        $this->get('/blogs')->assertOk();
        $this->get('/coach-tours')->assertRedirect(route('tours.show', 'coach-tours'));
        $this->get('/package/'.$p->slug)->assertRedirect(route('packages.show', $p->slug));
        $this->get('/2026/02/05/'.$post->slug)->assertRedirect(route('blog.show', $post->slug));
        $this->get('/'.$post->slug)->assertStatus(301)->assertRedirect(route('blog.show', $post->slug));
        $this->get('/category/coach-tours')->assertStatus(301)->assertRedirect(route('blog.index'));
        $this->get('/2026/02/27')->assertStatus(301)->assertRedirect(route('blog.index'));
        $this->get('/admin')->assertRedirect(); // the /{slug} page route never shadows the admin
    }

    public function test_package_without_a_destination_renders(): void
    {
        $this->seedContent();
        $pkg = Package::create(['tour_type_id' => TourType::first()->id, 'destination_id' => null, 'title' => 'Test Douro Valley (6 Days)',
            'slug' => 'test-douro-valley', 'nights' => 5, 'is_published' => true, 'description' => '<p>Porto and the Douro.</p>',
            'itinerary' => [['title' => 'PORTO', 'body' => 'Riverside old town.', 'images' => []]],
            'overnights' => [['place' => 'Porto', 'nights' => 5]], 'inclusions' => ['Daily Breakfast']]);

        $this->get($pkg->url())->assertOk()->assertSee('Test Douro Valley (6 Days)')->assertSee('PORTO')
            ->assertSee('Porto')->assertSee('Daily Breakfast');
        $this->get('/packages')->assertOk()->assertSee('Test Douro Valley');
    }

    public function test_sanitiser_keeps_site_hosted_images_only(): void
    {
        $html = Html::clean('<figure><img src="/storage/media/x-1280.webp" alt="Lisbon" width="1280" height="720" onerror="alert(1)"></figure><img src="https://evil.example/x.png">');
        $this->assertStringContainsString('<img src="/storage/media/x-1280.webp" alt="Lisbon" width="1280" height="720">', $html);
        $this->assertStringNotContainsString('evil.example', $html);
        $this->assertStringNotContainsString('onerror', $html);
    }
}
