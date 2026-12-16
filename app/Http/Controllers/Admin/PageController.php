<?php

namespace App\Http\Controllers\Admin;

use App\Models\Page;
use Illuminate\Http\Request;

class PageController extends AdminController
{
    /** Editable home page text (key => [label, default shown when blank]). */
    public const HOME_TEXT = [
        // defaults = the escapesportugal.com home page (2026-12-15)
        'hero_eyebrow' => ['Hero line above the headline', '120+ Locations Across Portugal'],
        'hero_h1' => ['Hero headline (H1). Put *stars* around words to show them in gold italics', 'Discover Portugal, *your* way.'],
        'hero_sub' => ['Hero text', 'Guided, self-drive or private. Experience Portugal’s breathtaking coastlines, historic cities and vineyard valleys on expertly crafted journeys — designed around the way you like to travel.'],
        'explore_title' => ['"A world of discovery" title', 'Explore Portugal: A World Of Discovery Awaits'],
        'explore_text' => ['"A world of discovery" text', 'A journey through Portugal is more than a holiday; it’s a chance to immerse yourself in rich culture, coastal beauty, and unforgettable flavours. At Escapes Portugal, every trip is thoughtfully designed to feel personal, seamless, and inspiring — creating memories that last long after you return home.'],
        'pace_title' => ['Tour types title', 'The Perfect Way to Explore Portugal'],
        'pace_intro' => ['Tour types intro', 'At Escapes Portugal, we offer three exceptional ways to experience the beauty, culture, and coastal charm of Portugal — giving you the freedom to travel your way.'],
        'favourites_title' => ['Packages title', 'Top All-Inclusive Tours You’ll Love'],
        'favourites_intro' => ['Packages intro', 'Our tours include accommodation, select meals, transfers, and experiences. These Portugal favourites deliver comfort, convenience, and unforgettable moments.'],
    ];

    public function index()
    {
        return view('admin.pages.index', ['pages' => Page::whereNot('key', 'thank-you')->orderBy('id')->get()]);
    }

    public function edit(Page $page)
    {
        return view('admin.pages.edit', ['page' => $page, 'homeText' => self::HOME_TEXT]);
    }

    public function update(Request $request, Page $page)
    {
        $this->stripBrandFromSeoTitle($request);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'content' => ['nullable', 'string', 'max:100000'],
            'seo_title' => ['nullable', 'string', 'max:70'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'text' => ['nullable', 'array'],
            'text.*' => ['nullable', 'string', 'max:500'],
        ] + $this->imageRules('hero'));

        $pageData = $page->data ?? [];
        if ($page->key === 'home') {
            foreach (array_keys(self::HOME_TEXT) as $k) {
                $pageData[$k] = $data['text'][$k] ?? '';
            }
            $pageData['hero_image'] = $this->handleImage($request, 'hero', $pageData['hero_image'] ?? null);
        }

        $page->update([
            'title' => $data['title'],
            'content' => $page->key === 'home' ? null : $this->clean($data['content'] ?? null),
            'data' => $pageData,
            'seo_title' => $data['seo_title'] ?? null,
            'meta_description' => $data['meta_description'] ?? null,
            'noindex' => $request->boolean('noindex'),
        ]);

        return redirect()->route('admin.pages.edit', $page)->with('status', 'Page saved.');
    }
}
