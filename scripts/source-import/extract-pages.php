<?php

/**
 * Builds database/seeders/data/source/page-content.json and posts.json from a dump of escapesportugal.com
 * (the owner's own site, copied 2026-12-15):
 *   - FAQs (/frequently-asked-questions/, five groups, numbered questions)
 *   - team cards (/meet-our-team/: name, text, photo)
 *   - reviews (the "What Travelers Are Saying" cards)
 *   - Terms and Privacy (heading + text widgets after "Last Updated")
 *   - blog posts (WordPress REST dump src/posts-1.json; photos inside the text become "src:YYYY/MM/file")
 *
 * Usage: php scripts/source-import/extract-pages.php <dump-dir> <out-dir>
 * The dump has html/pages/<slug>.html and src/*.json (see docs/reference/CONTENT_SOURCES.md).
 */

// the saved pages are 1.5 MB each: without these, preg_replace silently returns null
ini_set('pcre.backtrack_limit', '100000000');
ini_set('pcre.jit', '0');

[$dump, $out] = [$argv[1] ?? null, $argv[2] ?? null];
if (! $dump || ! $out || ! is_dir($dump)) {
    fwrite(STDERR, "Usage: php extract-pages.php <dump-dir> <out-dir>\n");
    exit(1);
}

function txt(string $html): string
{
    $t = html_entity_decode(strip_tags(preg_replace('~<br\s*/?>~i', ' ', $html)), ENT_QUOTES | ENT_HTML5, 'UTF-8');

    return trim(preg_replace('/\s+/u', ' ', str_replace("\u{a0}", ' ', $t)));
}

function dom(string $file): DOMXPath
{
    $d = new DOMDocument();
    libxml_use_internal_errors(true);
    $d->loadHTML('<?xml encoding="UTF-8">'.file_get_contents($file));

    return new DOMXPath($d);
}

function inner(DOMNode $n): string
{
    $h = '';
    foreach ($n->childNodes as $c) {
        $h .= $n->ownerDocument->saveHTML($c);
    }

    return $h;
}

/** "https://escapesportugal.com/wp-content/uploads/2026/02/x-1024x683.webp" -> "src:2026/02/x.webp" (full size). */
function ref(?string $url, bool $full = true): ?string
{
    if (! $url || ! preg_match('~wp-content/uploads/(.+)$~', $url, $m)) {
        return null;
    }
    $p = rawurldecode($m[1]);

    return 'src:'.($full ? preg_replace('/-\d+x\d+(\.\w+)$/', '$1', $p) : $p);
}

/** Keep only simple text markup: p, h2-h4, ul/ol/li, strong/em, a. */
function tidy(string $html): string
{
    $html = preg_replace('~<(script|style|svg)[^>]*>.*?</\1>~si', '', $html);
    $html = strip_tags($html, '<p><h2><h3><h4><ul><ol><li><strong><b><em><i><a><br><img>');
    $html = preg_replace('~<(p|h[2-4]|ul|ol|li|strong|b|em|i)\s[^>]*>~i', '<$1>', $html);
    $html = preg_replace('~<a\s[^>]*href="([^"]*)"[^>]*>~i', '<a href="$1">', $html);
    $html = str_replace("\u{a0}", ' ', $html);
    $html = preg_replace('~<p>\s*(&nbsp;|\s)*</p>~', '', $html);

    return trim(preg_replace("/\n\s*\n+/", "\n", $html));
}

$page = fn (string $slug) => "$dump/html/pages/$slug.html";

// ---------------------------------------------------------------- FAQs
$faqs = [];
$x = dom($page('frequently-asked-questions'));
$group = null;
foreach ($x->query("//*[contains(concat(' ', normalize-space(@class), ' '), ' elementor-widget-heading ') or contains(@class, 'e-n-accordion-item')][not(ancestor::details)]") as $n) {
    $cls = $n->getAttribute('class');
    if (str_contains($cls, 'elementor-widget-heading')) {
        $h = txt(inner($n));
        if (in_array(strtolower($h), ['general information', 'booking & payments', 'tours & itineraries', 'travel requirements', 'on tour'], true)) {
            $group = ucwords(strtolower($h));
        }

        continue;
    }
    if ($n->nodeName !== 'details' || ! $group) {
        continue;
    }
    $q = txt(inner($x->query(".//*[contains(@class, 'e-n-accordion-item-title-text')]", $n)->item(0)));
    $body = $x->query(".//*[@role='region']", $n)->item(0);
    $a = tidy(inner($body));
    $a = str_starts_with($a, '<') ? $a : '<p>'.$a.'</p>';
    $faqs[] = ['group' => $group, 'question' => preg_replace('/^\d+\.\s*/', '', $q), 'answer' => $a];
}

// ---------------------------------------------------------------- team
/** The page as trimmed, non-empty text lines. */
function lines(string $file): array
{
    $h = preg_replace('#<(script|style|svg|noscript)[^>]*>.*?</\1>#s', '', file_get_contents($file));
    $t = html_entity_decode(strip_tags(preg_replace('#<(br|/p|/h\d|/li|/div|/span|/a)[^>]*>#', "\n", $h)), ENT_QUOTES | ENT_HTML5, 'UTF-8');

    return array_values(array_filter(array_map(fn ($l) => trim(str_replace("\u{a0}", ' ', $l)), preg_split('/\R/u', $t)), fn ($l) => $l !== ''));
}

// each card: name, text, "Facebook", "See More"; photo = YYYY/MM/<name-slug>-<13 hex>.webp
$team = [];
$html = file_get_contents($page('meet-our-team'));
$lines = lines($page('meet-our-team'));
foreach ($lines as $i => $line) {
    if (($lines[$i + 2] ?? '') === 'Facebook' && ($lines[$i + 3] ?? '') === 'See More' && preg_match('/^[A-Z][a-z]+ [A-Z][a-z]+$/', $line)) {
        $slug = strtolower(str_replace(' ', '-', $line));
        preg_match('~wp-content/uploads/(\d{4}/\d{2}/'.preg_quote($slug, '~').'-[a-f0-9]{13})\.(webp|jpe?g|png)~', $html, $m);
        $team[] = ['name' => $line, 'bio' => $lines[$i + 1], 'photo' => $m ? "src:{$m[1]}.{$m[2]}" : null];
    }
}

// ---------------------------------------------------------------- reviews (the "What Travelers Are Saying" cards)
$reviews = [];
$plain = lines($page('testimonials'));
foreach ($plain as $i => $line) {
    if ($line === '★★★★★' && isset($plain[$i + 3]) && preg_match('/ago$/', $plain[$i + 3])) {
        $reviews[$plain[$i + 2]] = ['name' => $plain[$i + 2], 'text' => $plain[$i + 1], 'date' => $plain[$i + 3]];
    }
}
$reviews = array_values($reviews);

// ---------------------------------------------------------------- Terms and Privacy
$legal = [];
foreach (['terms-and-conditions' => 'terms', 'privacy-policy' => 'privacy'] as $slug => $key) {
    $x = dom($page($slug));
    $parts = [];
    $title = null;
    $updated = null;
    $on = false;
    foreach ($x->query("//*[contains(@class, 'elementor-widget-heading') or contains(@class, 'elementor-widget-text-editor')]") as $n) {
        $s = txt(inner($n));
        if (! $on) {
            if (preg_match('/^Last Updated:\s*(.+)$/', $s, $m)) {
                $updated = $m[1];
                $on = true;
            } elseif (str_contains($n->getAttribute('class'), 'elementor-widget-heading') && $s !== '') {
                $title = $s;
            }

            continue;
        }
        if (str_starts_with($s, 'Request your custom quote') || str_starts_with($s, 'Real Reviews')) {
            break;
        }
        if (str_contains($n->getAttribute('class'), 'elementor-widget-heading')) {
            $parts[] = '<h2>'.htmlspecialchars($s, ENT_NOQUOTES).'</h2>';
        } else {
            $body = tidy(inner($n));
            // lines separated by <br> inside one paragraph are separate statements on the source: one paragraph each
            $body = preg_replace('~<br\s*/?>\s*~i', "</p>\n<p>", $body);
            $parts[] = str_starts_with($body, '<') ? $body : '<p>'.$body.'</p>';
        }
    }
    $legal[$key] = ['title' => $title, 'updated' => $updated, 'body' => implode("\n", $parts), 'url' => "https://escapesportugal.com/$slug/"];
}

// ---------------------------------------------------------------- posts
$cats = [];
foreach (json_decode(file_get_contents("$dump/src/tax-categories-1.json"), true) as $c) {
    $cats[$c['id']] = html_entity_decode($c['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8');
}
$media = [];
foreach (json_decode(file_get_contents("$dump/src/media-1.json"), true) as $m) {
    $media[$m['id']] = ['url' => $m['source_url'], 'alt' => $m['alt_text'] ?? ''];
}
$posts = [];
foreach (json_decode(file_get_contents("$dump/src/posts-1.json"), true) as $p) {
    $body = $p['content']['rendered'];
    // photos inside the text: keep them as "src:" references (the importer downloads and re-hosts them)
    $body = preg_replace_callback('~<img\s[^>]*>~i', function ($m) {
        preg_match('~src="([^"]+)"~', $m[0], $s);
        preg_match('~alt="([^"]*)"~', $m[0], $a);
        $r = ref($s[1] ?? null);

        return $r ? '<img src="'.$r.'" alt="'.($a[1] ?? '').'">' : '';
    }, $body);
    $body = tidy($body);
    $img = $media[$p['featured_media']] ?? null;
    if (! $img) {
        // featured image missing from the media dump: take it from the saved post page (og:image)
        $f = "$dump/html/post/{$p['slug']}.html";
        if (is_file($f) && preg_match('~<meta property="og:image" content="([^"]+)"~', file_get_contents($f), $m)) {
            $img = ['url' => $m[1], 'alt' => ''];
        }
    }
    $posts[] = [
        'slug' => $p['slug'], 'title' => html_entity_decode($p['title']['rendered'], ENT_QUOTES | ENT_HTML5, 'UTF-8'),
        'date' => $p['date'], 'category' => $cats[$p['categories'][0] ?? 0] ?? null,
        'excerpt' => txt($p['excerpt']['rendered']), 'body' => $body,
        'image' => $img ? ['url' => $img['url'], 'alt' => $img['alt']] : null, 'url' => $p['link'],
    ];
}

$flags = JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE;
file_put_contents("$out/page-content.json", json_encode(['faqs' => $faqs, 'team' => $team, 'testimonials' => $reviews, 'legal' => $legal], $flags)."\n");
file_put_contents("$out/posts.json", json_encode($posts, $flags)."\n");
printf("%d FAQs, %d team, %d reviews, terms %d chars, privacy %d chars, %d posts (%d with photo)\n",
    count($faqs), count($team), count($reviews), strlen($legal['terms']['body']), strlen($legal['privacy']['body']), count($posts), count(array_filter(array_column($posts, 'image'))));
