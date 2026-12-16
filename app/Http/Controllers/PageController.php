<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Page;
use App\Models\Post;
use App\Models\Testimonial;
use App\Support\Seo;

/** About, Why Us, Team, Testimonials, FAQs, Contact, Terms, Privacy (copied from escapesportugal.com): text in Admin > Pages. */
class PageController extends Controller
{
    private function render(string $key, string $view, string $routeName, array $extra = [])
    {
        $page = Page::byKey($key);

        return view($view, $extra + [
            'page' => $page, 'content' => self::content($page),
            'seo' => Seo::make($page->seo_title ?: $page->title, $page->meta_description, [
                'image' => $page->og_image, 'noindex' => $page->noindex,
                'breadcrumbs' => [['name' => 'Home', 'url' => url('/')], ['name' => $page->title, 'url' => route($routeName)]],
            ]),
        ]);
    }

    /** Page rich text with {company} filled in and a leading heading that only repeats the page title removed. */
    public static function content(Page $page): string
    {
        $html = str_replace('{company}', e(\App\Models\Setting::get('company_name')), (string) $page->content);
        $title = preg_replace('/[^a-z]/', '', strtolower($page->title));

        return preg_replace_callback('~^\s*<h[1-3]>(.*?)</h[1-3]>~s', fn ($m) => preg_replace('/[^a-z]/', '', strtolower(strip_tags($m[1]))) === $title
            || in_array(preg_replace('/[^a-z]/', '', strtolower(strip_tags($m[1]))), ['aboutus', 'termsandconditions', 'privacypolicy'], true) ? '' : $m[0], $html);
    }

    public function about() { return $this->render('about', 'pages.about', 'about', ['testimonials' => Testimonial::forPage()]); }

    public function why() { return $this->render('why', 'pages.why', 'why', ['testimonials' => Testimonial::forPage()]); }

    /** Meet Our Team: consultant cards from Admin > Team, intro text from Admin > Pages. */
    public function team() { return $this->render('team', 'pages.team', 'team', ['members' => \App\Models\TeamMember::active()->get()]); }

    public function testimonials()
    {
        return view('pages.testimonials', [
            'testimonials' => Testimonial::active()->get(),
            'seo' => Seo::make('Testimonials', 'What travelers say about their self-drive, chauffeur-driven and coach tours of Portugal with Escapes Portugal.', [
                'canonical' => route('testimonials'),
                'breadcrumbs' => [['name' => 'Home', 'url' => url('/')], ['name' => 'Testimonials', 'url' => route('testimonials')]],
            ]),
        ]);
    }

    public function faqs()
    {
        $faqs = Faq::home()->get();

        return view('pages.faqs', [
            'faqs' => $faqs,
            'seo' => Seo::make('Frequently Asked Questions', 'Answers about our self-drive, chauffeur-driven and coach tours of Portugal: booking, payments, travel and planning.', [
                'canonical' => route('faqs'), 'schema' => array_values(array_filter([Seo::faqSchema($faqs)])),
                'breadcrumbs' => [['name' => 'Home', 'url' => url('/')], ['name' => 'FAQs', 'url' => route('faqs')]],
            ]),
        ]);
    }

    public function contact() { return $this->render('contact', 'pages.contact', 'contact', ['testimonials' => Testimonial::forPage()]); }

    public function terms() { return $this->render('terms', 'pages.legal', 'terms'); }

    public function privacy() { return $this->render('privacy', 'pages.legal', 'privacy'); }

    public function credits()
    {
        $credits = json_decode((string) @file_get_contents(base_path('database/seed-images/credits.json')), true) ?: [];

        return view('pages.credits', [
            'credits' => $credits,
            'seo' => Seo::make('Photo Credits', 'Photographers and licences for images used on this website.', ['canonical' => route('credits')]),
        ]);
    }

    /**
     * /{slug}: a content page made in Admin > Pages (pages.slug, template content). The source's articles lived at
     * escapesportugal.com/{slug}/, so a published post with that slug gets a 301 to /blogs/{slug}.
     */
    public function show(string $slug)
    {
        $page = Page::where('slug', $slug)->where('template', 'content')->first();
        if (! $page) {
            $post = Post::where('slug', $slug)->where('is_published', true)->first();
            abort_unless($post, 404);

            return redirect()->route('blog.show', $post, 301);
        }

        return view('pages.content', [
            'page' => $page, 'content' => self::content($page), 'h1' => $page->title,
            'seo' => Seo::make($page->seo_title ?: $page->title, $page->meta_description, [
                'image' => $page->og_image, 'noindex' => $page->noindex,
                'breadcrumbs' => [['name' => 'Home', 'url' => url('/')], ['name' => $page->title, 'url' => url($slug)]],
            ]),
        ]);
    }
}
