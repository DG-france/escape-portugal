<?php

/*
 * Downloads the escapesportugal.com design assets (copied 2026-12-15; the owner confirmed the rights to the source
 * content and images):
 *   - photos used by the home page, the tour type landing pages and the inner pages -> database/seed-images/{stem}.jpg
 *     (JPEG q92; ImageSeeder stores them as WebP in the media library, views pick them with Media::byStem()).
 *   - logos, icons and partner logos -> public/images/site/... and public/images/partners/... (kept as PNG).
 * Package, post and team photos are not here: `php artisan source:import` downloads those.
 * A few icons are hosted on the sister site gonewzealandtours.com, as on the source pages.
 * Re-running skips files that already exist (--force re-downloads the logos and icons) and rewrites
 * database/seed-images/credits.json (shown on /photo-credits).
 *
 * Usage: php scripts/source-import/fetch-design-images.php
 */

const EP = 'https://escapesportugal.com/wp-content/uploads/';
const NZ = 'https://gonewzealandtours.com/wp-content/uploads/';

$photos = [
    // home
    'ep-home-hero' => EP.'2026/08/esport-hero-scaled.webp',
    'ep-home-intro' => EP.'2026/03/pexels-julieaagaard-1368502-scaled-1.webp',
    'ep-type-self-drive' => EP.'2026/02/Self-Drive.webp',
    'ep-type-chauffeur' => EP.'2026/02/Chauffeur-Driven-scaled.webp',
    'ep-type-coach' => EP.'2026/02/Coach-Tour-scaled.webp',
    'ep-why-band' => EP.'2026/06/escape-portugal-hero-img-6a26bbaf526bd.webp',
    'ep-booking' => EP.'2026/08/escape-portugal-img-scaled.webp',
    'ep-offer' => EP.'2025/12/portugal-img-8.webp',
    // mega menu cards
    'ep-menu-1' => EP.'2025/10/Hero-Image-27-scaled.webp',
    'ep-menu-2' => EP.'2025/10/Hero-Image-28-scaled.webp',
    'ep-menu-3' => EP.'2025/10/hero-image-29-scaled.webp',
    'ep-menu-team' => EP.'2025/10/team-portugal.webp',
    'ep-menu-4' => EP.'2025/10/Hero-Image-34.webp',
    'ep-menu-why' => EP.'2025/10/hero-image-30.webp',
    'ep-menu-testimonials' => EP.'2025/10/hero-image-33.webp',
    // tour type landing pages
    'ep-hero-self-drive' => EP.'2026/02/Hero-Image-8-scaled.webp',
    'ep-intro-self-drive' => EP.'2026/02/Your-Portugal-Your-Way-scaled.webp',
    'ep-hero-chauffeur' => EP.'2026/02/Hero-Image-9-scaled.webp',
    'ep-intro-chauffeur' => EP.'2026/02/Travel-in-Luxury-and-Comfort-1-scaled.webp',
    'ep-hero-coach' => EP.'2026/02/hero-image-10-scaled.webp',
    'ep-intro-coach' => EP.'2026/02/pexels-diego-f-parra-33199-16922752-scaled.jpg',
    'ep-support-coach' => EP.'2026/01/pexels-nhp-co-456980180-15571617-scaled.jpg',
    'ep-band-adventure' => EP.'2025/12/Embark-on-Your-Next-Adventure%E2%80%A8Book-Your-Dream-Tour-Today.webp',
    // about
    'ep-about-1' => EP.'2026/02/pexels-imudruk-10191567-scaled.jpg',
    'ep-about-2' => EP.'2025/09/pexels-julieaagaard-1368502-scaled.jpg',
    'ep-about-3' => EP.'2026/02/pexels-timonreinhard-32782358-scaled.jpg',
    'ep-about-apart' => EP.'2026/02/What-Sets-Us-Apart-1.webp',
    'ep-about-story' => EP.'2026/02/Our-Story-1.webp',
    'ep-about-why' => EP.'2025/09/portugal-why-choose-scaled.png',
    // why us
    'ep-hero-why' => EP.'2026/02/hero-image-12.webp',
    'ep-why-details' => EP.'2026/02/The-Difference-Is-In-The-Details.webp',
    'ep-why-formula' => EP.'2026/02/Our-Simple-Travel-Formula.webp',
    'ep-why-step-1' => EP.'2026/02/Imagine-Portugal-1.webp',
    'ep-why-step-2' => EP.'2026/02/Plan-Your-Trip-1.webp',
    'ep-why-step-3' => EP.'2026/02/Confirm-Your-Booking.webp',
    'ep-why-step-4' => EP.'2026/02/Travel-With-Ease.webp',
    'ep-why-step-5' => EP.'2026/02/Experience-Portugal.webp',
    // inner page heroes
    'ep-hero-team' => EP.'2026/02/hero-image-13.webp',
    'ep-hero-testimonials' => EP.'2026/02/hero-image-14.webp',
    'ep-hero-faq' => EP.'2026/02/hero-image-11.webp',
    'ep-hero-blog' => EP.'2026/02/Hero-Image-15.webp',
    'ep-hero-terms' => EP.'2026/02/pexels-kelly-34431074-scaled.jpg',
    'ep-hero-privacy' => EP.'2026/01/pexels-pixels-elements-35568437-scaled.jpg',
    'ep-hero-thanks' => EP.'2026/01/portugal-img-4.png',
    'ep-hero-contact' => EP.'2026/02/pexels-timonreinhard-32782358-scaled.jpg',
    // About Us hero: the same photo as the coach tours intro (ep-intro-coach), as on the source
];

$static = [
    // logos and favicon
    'images/site/logo.png' => EP.'2026/01/Escapes-Portugal-Logo.png',
    'images/site/logo-white.png' => EP.'2026/01/Escapes-Portugal-Logo-white.png',
    'images/site/favicon.png' => EP.'2026/01/Escapes-Portugal-Logo-150x150.png',
    // feature row on the tour type pages and About
    'images/site/feature-1.png' => EP.'2025/09/Go-Portugal-icon-1.png',
    'images/site/feature-2.png' => EP.'2025/09/Go-Portugal-icon-2.png',
    'images/site/feature-3.png' => EP.'2025/09/Go-Portugal-icon-3.png',
    'images/site/feature-4.png' => EP.'2025/09/Go-Portugal-icon-4.png',
    // home tour type card icons
    'images/site/type-self-drive.png' => EP.'2026/01/drive2.png',
    'images/site/type-chauffeur.png' => EP.'2026/01/chauffeur.png',
    'images/site/type-coach.png' => EP.'2026/01/bus.png',
    // special offer badge
    // shown on the source from its sister site gonewzealandtours.com
    'images/site/offer-badge.png' => NZ.'2025/09/store-new-badges-svgrepo-com-1-1.png',
    // counters band tag icon and payment card icons
    'images/site/tag.png' => NZ.'2025/09/Group.png',
    'images/site/pay-1.png' => EP.'2025/09/Group-130-2.png',
    'images/site/pay-2.png' => EP.'2025/09/Group-133.png',
    'images/site/pay-3.png' => EP.'2025/09/Group-134.png',
    'images/site/pay-4.png' => EP.'2025/09/Group-135.png',
    // About "Why Choose Escapes Portugal?" icons
    'images/site/why-1.png' => NZ.'2025/09/icon-1.png',
    'images/site/why-2.png' => NZ.'2025/09/icon-2.png',
    'images/site/why-3.png' => NZ.'2025/09/icon-3.png',
    'images/site/why-4.png' => NZ.'2025/09/icon-4.png',
    'images/site/why-5.png' => NZ.'2025/09/icon-5.png',
    'images/site/why-6.png' => NZ.'2025/09/icon-6.png',
    'images/site/why-7.png' => NZ.'2025/09/icon-7.png',
    // package page: location pin, duration / price / people going icons, separator, trust badges
    'images/site/pin.png' => NZ.'2025/10/Group-174.png',
    'images/site/hourglass.png' => NZ.'2025/10/bi_hourglass.png',
    'images/site/price-tag.png' => NZ.'2025/10/streamline-pixel_business-product-price-tag.png',
    'images/site/handshake.png' => NZ.'2025/10/Group.png',
    'images/site/separator.png' => NZ.'2025/10/separator.png',
    'images/site/trust-travelers.png' => NZ.'2025/09/Group-175-1.png',
    'images/site/trust-rated.png' => NZ.'2025/09/Vector-2.png',
    'images/site/trust-years.png' => NZ.'2025/09/Vector-1-1.png',
    // thank-you page rooster
    'images/site/rooster.png' => EP.'2025/09/Go-Portugal-icon-1.png',
    // partner logos (Our Partners strip, white on navy, in source order)
    'images/partners/go-irish-tours.png' => EP.'2026/08/Go-Irish-Tours-Logo-min-1-1-1-2-1-1.png',
    'images/partners/go-euro-golf.png' => EP.'2026/08/gold-logo-1-2-1.png',
    'images/partners/stagit.png' => EP.'2026/08/Go-Irish-Tours-Logo-min-1-1-1-2-2-1-1.png',
    'images/partners/go-scottish-tours.png' => EP.'2026/08/Go-Irish-Tours-Logo-min-1-1-1-2-3-1.png',
    'images/partners/go-iceland-tours.png' => EP.'2026/08/logo-1.png',
    'images/partners/henit.png' => EP.'2026/08/Go-Irish-Tours-Logo-min-1-1-1-2-3-1-1.png',
    'images/partners/go-asian-tours.png' => EP.'2026/08/Layer_1-3-1.png',
    'images/partners/go-rail-travel.png' => EP.'2026/08/grt-transparent-logo-white-1.png',
    'images/partners/go-italia-trips.png' => EP.'2026/08/main-logo-transparent-white.png',
];

$root = dirname(__DIR__, 2);
$ctx = stream_context_create(['http' => ['header' => "User-Agent: Mozilla/5.0 (content import)\r\n", 'timeout' => 90]]);
$fetch = fn (string $url) => @file_get_contents(str_replace(' ', '%20', $url), false, $ctx);

foreach ($photos as $stem => $url) {
    $out = "$root/database/seed-images/$stem.jpg";
    if (is_file($out)) {
        continue;
    }
    $bytes = $fetch($url);
    $img = $bytes ? @imagecreatefromstring($bytes) : false;
    if (! $img) {
        fwrite(STDERR, "FAILED $stem ($url)\n");

        continue;
    }
    // flatten transparency onto white
    $w = imagesx($img);
    $h = imagesy($img);
    $flat = imagecreatetruecolor($w, $h);
    imagefill($flat, 0, 0, imagecolorallocate($flat, 255, 255, 255));
    imagecopy($flat, $img, 0, 0, 0, 0, $w, $h);
    imagejpeg($flat, $out, 92);
    echo "$stem {$w}x{$h}\n";
}

foreach ($static as $rel => $url) {
    $out = "$root/public/$rel";
    if (is_file($out) && ! in_array("--force", $argv, true)) {
        continue;
    }
    is_dir(dirname($out)) || mkdir(dirname($out), 0755, true);
    $bytes = $fetch($url);
    if (! $bytes) {
        fwrite(STDERR, "FAILED $rel ($url)\n");

        continue;
    }
    file_put_contents($out, $bytes);
    echo "$rel ".strlen($bytes)." bytes\n";
}

// Photo credits (/photo-credits): every design photo is the company's own, copied from its site
$credits = [];
foreach ($photos as $stem => $url) {
    $credits[] = [
        'slug' => $stem, 'type' => 'owner', 'title' => rawurldecode(basename($url)), 'page' => $url,
        'artist' => 'Escapes Portugal', 'license' => "Owned by Escapes Portugal (used with the owner's confirmation)", 'license_url' => '',
    ];
}
file_put_contents("$root/database/seed-images/credits.json", json_encode($credits, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)."\n");
echo count($credits)." photo credits written\n";
