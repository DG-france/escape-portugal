<?php

namespace App\Console\Commands;

use App\Models\Faq;
use App\Models\Media;
use App\Models\Package;
use App\Models\Page;
use App\Models\Post;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\TourType;
use App\Services\ImageService;
use App\Support\DeadLinks;
use App\Support\Html;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/**
 * Imports the content copied from escapesportugal.com (the owner's own site, copied 2026-12-15) from
 * database/seeders/data/source/*: the 30 packages (packages.json), Terms and Privacy, the 22 FAQs, the team,
 * the reviews (page-content.json) and the 7 blog posts (posts.json). Photos are downloaded once from
 * escapesportugal.com/wp-content/uploads (cached in storage/app/source-cache) and stored in the media library;
 * Media.original_name keeps the "src:YYYY/MM/file" reference.
 *
 * Idempotent: rows that already exist are left alone (admin edits survive) unless --refresh is given.
 * The JSON files are made by scripts/source-import/* (see docs/reference/CONTENT_SOURCES.md).
 */
class SourceImport extends Command
{
    protected $signature = 'source:import
        {--only= : Comma list of parts: packages,pages,faqs,team,testimonials,posts}
        {--refresh : Overwrite rows that already exist}
        {--no-images : Do not download photos (rows are imported without them)}';

    protected $description = 'Import the packages, pages, FAQs, team, reviews and blog posts copied from escapesportugal.com';

    private const SOURCE = 'https://escapesportugal.com/wp-content/uploads/';

    private const DATA = 'database/seeders/data/source/';

    /** Source URL slugs of the three tour type pages => our tour type slug (301s in routes/web.php). */
    public const TOUR_LANDINGS = ['self-drive' => 'self-drive', 'chauffeur-driven' => 'chauffeur-driven', 'coach-tours' => 'coach-tours'];

    private array $media = [];

    public function __construct(private ImageService $images)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        $only = array_filter(explode(',', (string) $this->option('only')));
        $run = fn (string $part) => ! $only || in_array($part, $only, true);

        // one import at a time (the first full run downloads ~600 photos)
        $lock = \Illuminate\Support\Facades\Cache::lock('source-import:'.implode(',', $only ?: ['all']), 3 * 3600);
        if (! $lock->get()) {
            $this->warn('An import of these parts is already running.');

            return self::SUCCESS;
        }

        try {
            $run('packages') && $this->packages();
            $run('pages') && $this->pages();
            $run('faqs') && $this->faqs();
            $run('team') && $this->team();
            $run('testimonials') && $this->testimonials();
            $run('posts') && $this->posts();
        } finally {
            $lock->release();
        }

        return self::SUCCESS;
    }

    // ---------------------------------------------------------------- photos

    /** "src:2026/05/file.webp" -> media path (downloaded and stored once). Anything else is returned unchanged. */
    public function image(?string $ref, string $alt = ''): ?string
    {
        if (! $ref || ! str_starts_with($ref, 'src:')) {
            return $ref;
        }
        if (array_key_exists($ref, $this->media)) {
            return $this->media[$ref];
        }
        if ($m = Media::where('original_name', $ref)->first()) {
            return $this->media[$ref] = $m->path;
        }
        if ($this->option('no-images')) {
            return $this->media[$ref] = null;
        }

        $rel = substr($ref, 4);
        $local = storage_path('app/source-cache/'.$rel);
        if (! is_file($local) || ! filesize($local)) {
            // @mkdir: two imports running side by side can create the same folder at once
            is_dir(dirname($local)) || @mkdir(dirname($local), 0755, true) || is_dir(dirname($local));
            $url = self::SOURCE.implode('/', array_map('rawurlencode', explode('/', $rel)));
            try {
                $res = Http::timeout(90)->withHeaders(['User-Agent' => 'Mozilla/5.0 (content import)'])->sink($local)->get($url);
                clearstatcache(true, $local);
                if (! $res->successful() || ! filesize($local)) {
                    @unlink($local);
                    $this->warn("  photo missing on the source ({$res->status()}): $rel");

                    return $this->media[$ref] = null;
                }
            } catch (\Throwable $e) {
                @unlink($local);
                $this->warn("  photo download failed: $rel ({$e->getMessage()})");

                return $this->media[$ref] = null;
            }
        }

        try {
            $alt = $alt ?: Str::headline(preg_replace(['/-\d+x\d+$/', '/-scaled$/', '/[-_]\d+$/', '/[-_][a-f0-9]{13}$/'], '', pathinfo($rel, PATHINFO_FILENAME)));
            $m = $this->images->store($local, Str::limit($alt, 250, ''), $ref);
        } catch (\Throwable $e) {
            $this->warn("  photo not readable: $rel ({$e->getMessage()})");

            return $this->media[$ref] = null;
        }

        return $this->media[$ref] = $m->path;
    }

    /** Full upload URL -> "src:" reference. */
    private function ref(?string $url): ?string
    {
        return $url && preg_match('~wp-content/uploads/(.+)$~', $url, $m) ? 'src:'.rawurldecode($m[1]) : null;
    }

    /** Rich text: <img src="src:..."> -> site-hosted responsive image, then the usual sanitiser. */
    private function html(string $html): ?string
    {
        $html = preg_replace_callback('~<img src="(src:[^"]+)" alt="([^"]*)">~', function ($m) {
            $media = Media::where('path', $this->image($m[1], html_entity_decode($m[2])))->first();
            if (! $media) {
                return '';
            }
            $w = collect($media->widths)->filter(fn ($x) => $x <= 1280)->max() ?? min($media->widths);
            $h = (int) round($media->height * $w / $media->width);

            return '<img src="/storage/'.$media->path.'-'.$w.'.webp" alt="'.e($media->alt).'" width="'.$w.'" height="'.$h.'" loading="lazy">';
        }, $html);

        return Html::clean($html);
    }

    private function json(string $file): array
    {
        return json_decode(File::get(base_path(self::DATA.$file)), true);
    }

    // ---------------------------------------------------------------- packages

    private function packages(): void
    {
        $this->info('Packages');
        $types = TourType::pluck('id', 'slug');
        $created = 0;

        foreach ($this->json('packages.json') as $i => $p) {
            $existing = Package::withTrashed()->where('slug', $p['slug'])->first();
            if ($existing && ! $this->option('refresh')) {
                continue;
            }
            if (! isset($types[$p['tour_type']])) {
                $this->warn("  {$p['slug']}: unknown tour type {$p['tour_type']}");

                continue;
            }
            $card = $p['card'] ?? [];
            $img = fn (?string $url, string $alt) => $this->image($this->ref($url), $alt);

            $attrs = [
                'tour_type_id' => $types[$p['tour_type']], 'destination_id' => null, 'region' => 'portugal',
                'slug' => $p['slug'], 'title' => $p['title'],
                'nights' => max(1, (int) ($p['nights'] ?: count($p['itinerary']) - 1)), 'duration_text' => $p['duration'],
                'price_from' => $card['price'] ?? null, 'price_was' => $card['price_was'] ?? null, 'discount_percent' => $card['discount'] ?? null,
                'currency' => 'USD', 'review_count' => $card['reviews'] ?? null,
                'booked' => $p['booked'], 'booked_month' => $card['booked_month'] ?? null,
                'card_label' => $card['label'] ?? null, 'card_inclusions' => $card['inclusions'] ?? [],
                'summary' => Str::limit((string) $p['intro'], 495), 'description' => $p['intro'] ? '<p>'.e($p['intro']).'</p>' : null,
                'hero_image' => $img($p['hero_image'], $p['title']),
                'map_image' => $img($p['map'], "Route map of {$p['title']}"),
                // the highlight bullet points are kept one per line in `text`, as Admin > Packages edits them
                'highlights' => array_map(fn ($h) => [
                    'title' => $h['title'], 'text' => implode("\n", $h['items'] ?: array_filter([$h['text']])),
                    'image' => $img($h['images'][0] ?? null, $h['title']),
                    'images' => array_values(array_filter(array_map(fn ($u) => $img($u, $h['title']), $h['images'] ?? []))),
                ], $p['highlights']),
                'itinerary' => array_map(fn ($d) => [
                    'title' => $d['title'], 'body' => $d['body'],
                    'images' => array_values(array_filter([$img($d['image'], "{$p['title']}, day {$d['n']}: {$d['title']}")])),
                ], $p['itinerary']),
                'overnights' => array_map(fn ($o) => ['place' => $o['place'], 'nights' => $o['nights'], 'note' => ($o['text'] ?? null) === 'note'], $p['overnights']),
                'inclusions' => $p['includes'], 'exclusions' => [],
                'is_published' => true, 'is_sample' => false, 'is_featured' => false, 'sort' => $p['list_order'] ?? 100 + $i,
                'seo_title' => $p['title'], 'meta_description' => Str::limit((string) ($p['intro'] ?: $p['title']), 155),
                'source_url' => $p['url'],
            ];
            $pkg = $existing ?? new Package();
            $pkg->fill($attrs)->save();
            $existing?->trashed() && $existing->restore();

            // card photo first (the listing cards and share image use it), then one photo per day for the gallery
            $pkg->images()->delete();
            $photos = array_values(array_unique(array_filter([$this->ref($card['image'] ?? null) ?? $this->ref($p['cover']), ...array_map(fn ($d) => $this->ref($d['image']), $p['itinerary'])])));
            foreach (array_slice($photos, 0, 12) as $n => $ref) {
                if ($path = $this->image($ref, $p['title'])) {
                    $pkg->images()->create(['path' => $path, 'alt' => Media::where('path', $path)->value('alt') ?: $p['title'], 'sort' => $n]);
                }
            }
            $pkg->update(['og_image' => $pkg->images()->value('path')]);
            $created++;
            $this->line("  {$p['slug']}");
        }

        $hidden = Package::where('is_sample', true)->where('is_published', true)->update(['is_published' => false]);
        $this->info("  $created packages imported".($hidden ? ", $hidden sample packages unpublished" : ''));
    }

    // ---------------------------------------------------------------- pages

    /** Terms and Privacy: the source's text (PagesSeeder already seeds it; this refreshes it with --refresh). */
    private function pages(): void
    {
        $this->info('Terms and Privacy');
        foreach ($this->json('page-content.json')['legal'] as $key => $l) {
            $page = Page::where('key', $key)->first();
            if (! $page || (filled($page->content) && ! $this->option('refresh'))) {
                continue;
            }
            $page->update(['content' => Html::clean($l['body']), 'data' => array_merge($page->data ?? [], ['updated' => $l['updated'], 'source' => $l['url']])]);
            $this->line("  $key");
        }
    }

    private function faqs(): void
    {
        $this->info('FAQs (from /frequently-asked-questions)');
        $general = fn () => Faq::whereNull('package_id')->whereNull('tour_type_id')->whereNull('destination_id')->whereNull('travel_style_id');
        $faqs = $this->json('page-content.json')['faqs'];
        if ($general()->where('question', $faqs[0]['question'] ?? '')->exists() && ! $this->option('refresh')) {
            return;
        }
        $general()->update(['is_active' => false]);
        foreach ($faqs as $n => $f) {
            Faq::updateOrCreate(['question' => $f['question'], 'package_id' => null, 'tour_type_id' => null, 'destination_id' => null, 'travel_style_id' => null],
                ['answer' => Html::clean($f['answer']), 'group' => $f['group'], 'sort' => $n + 1, 'is_active' => true]);
        }
        $this->line('  '.count($faqs).' questions');
    }

    private function team(): void
    {
        $this->info('Team (from /meet-our-team)');
        foreach ($this->json('page-content.json')['team'] as $n => $t) {
            $member = TeamMember::where('name', $t['name'])->first();
            if ($member && $member->image && ! $this->option('refresh')) {
                continue;
            }
            $attrs = ['image' => $this->image($t['photo'], "{$t['name']}, travel consultant at Escapes Portugal")];
            if (! $member || $this->option('refresh')) {
                $attrs += ['role' => 'Travel Consultant', 'bio' => $t['bio'], 'profile' => '<p>'.e($t['bio']).'</p>', 'sort' => $n + 1, 'is_active' => true];
            }
            TeamMember::updateOrCreate(['name' => $t['name']], $attrs);
            $this->line("  {$t['name']}");
        }
    }

    private function testimonials(): void
    {
        $this->info('Reviews');
        $list = $this->json('page-content.json')['testimonials'];
        if (Testimonial::where('name', $list[0]['name'] ?? '')->exists() && ! $this->option('refresh')) {
            return;
        }
        Testimonial::where('is_placeholder', true)->update(['is_active' => false]);
        foreach ($list as $n => $t) {
            Testimonial::updateOrCreate(['name' => $t['name'], 'is_placeholder' => false], [
                'quote' => $t['text'], 'source' => $t['date'], 'sort' => $n + 1, 'is_active' => true,
            ]);
        }
        $this->line('  '.count($list).' reviews');
    }

    private function posts(): void
    {
        $this->info('Blog posts');
        $n = 0;
        foreach ($this->json('posts.json') as $p) {
            if (Post::where('slug', $p['slug'])->exists() && ! $this->option('refresh')) {
                continue;
            }
            Post::updateOrCreate(['slug' => $p['slug']], [
                'title' => $p['title'], 'excerpt' => Str::limit($p['excerpt'], 480), 'category' => $p['category'],
                'body' => DeadLinks::strip($this->html($p['body'])),
                'image' => $this->image($this->ref($p['image']['url'] ?? null), ($p['image']['alt'] ?? '') ?: $p['title']),
                'is_published' => true, 'published_at' => $p['date'], 'seo_title' => $p['title'],
                'meta_description' => Str::limit($p['excerpt'], 155), 'noindex' => false,
            ]);
            $n++;
            $this->line("  {$p['slug']}");
        }
        $this->line("  $n posts");
    }
}
