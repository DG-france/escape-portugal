# SEO and launch checklist

## Built in (verify, don't rebuild)
- Fully server-rendered HTML, one `<h1>` per page (a test enforces it), semantic landmarks (`header`, `nav`, `main`, `footer`), skip link, descriptive link text.
- Unique `<title>` and meta description per page (edit in Admin), canonical URL, Open Graph + Twitter cards, per-page `noindex` toggle.
- JSON-LD: `TravelAgency` (all pages), `BreadcrumbList`, `FAQPage` (tour type, destination and travel style pages when they have FAQs of their own, `/faqs` and packages with FAQs; the home page shows no FAQs so it has none), `TouristTrip` (packages; **no price Offer is emitted while a package is flagged Sample**), `Article` (guides).
- `/sitemap.xml` auto-generated (excludes drafts, noindex, thank-you, admin); `/robots.txt` blocks `/admin`, `/thank-you`, `/enquiry` and lists the sitemap. Filtered package listings (`?type=`/`?destination=`) are `noindex`.
- Images: WebP, `srcset`, width/height set (no layout shift), lazy below the fold, hero preloaded, alt text mandatory in admin. Fonts self-hosted and trimmed to the weights the site uses (`resources/fonts`, made by `scripts/subset-fonts.mjs`), `font-display: swap`, the two first-screen ones preloaded. CSS inlined; the page script (about 33 KB gzipped, Alpine) is fetched after the first paint. Photos WebP quality 75. reCAPTCHA loads only when a form is used.
- Security headers, HTTPS HSTS header when served over HTTPS, `.htaccess` compression and long caching for `/build`.

## Lighthouse
**Escape Portugal, 2026-12-17** (Lighthouse 12; mobile = the default phone emulation with simulated slow 4G, desktop = `--preset=desktop`). Home `/` and package `/packages/portugals-cultural-heartland-road-journey`. Accessibility, Best practices and SEO are **100** on every run below; only mobile Performance was under 90.

| Page | Size | Live before the fixes | **Live after the fixes** | Local before / after |
|---|---|---|---|---|
| `/` | Mobile | 83-85 (FCP 2.6 s, LCP 3.3-3.4 s, TBT 170 ms) | **93-94** (FCP 1.9-2.1 s, LCP 2.8 s, TBT 40-100 ms, CLS 0) | 80-81 / 89 |
| package | Mobile | 86-87 (FCP 2.3-2.4 s, LCP 3.3 s, TBT 110-160 ms) | **95-96** (FCP 1.7-2.0 s, LCP 2.6-2.7 s, TBT 20-30 ms, CLS 0) | 78-79 / 89 |
| `/` | Desktop | 99 (LCP 0.7 s) | **99** (LCP 0.6 s) | 97 / 98 |
| package | Desktop | 99 (LCP 0.9 s) | **99** (LCP 0.7 s) | 97 / 98 |

Other live pages after the fixes (mobile, one run each): About 94, Why Us 96, Meet Our Team 97, Testimonials 97, FAQs 97, Contact 98, Packages 97, Blogs 97, an article 100, Self Drive 96, Privacy 99. They lost points elsewhere in two places, both fixed the same day: the badge in the adventure band (`tag.png`, 114x142) was squeezed into a 64x64 square (Best practices 96 on Testimonials, FAQs, Contact; now 64 px tall at its own proportions), and the consent text on the contact form's peach background was 3.84:1 (Accessibility 96 on Contact; now `text-ink`, 5.88:1).

Live = https://final-lawngreen-alligator-75.hostingersite.com/ measured with the Lighthouse CLI from a Windows PC, three mobile runs each, after `php artisan images:regenerate --copied` had re-encoded the 923 copied photos on the server (the deploy's `images:import-seed` re-encodes the design photos). "Local" is the copy behind the proxy with `LH_DELAY_HTML=600`; it scores a few points **below** the live site.

**What was changed (2026-12-17):**
- **Fonts**: `scripts/subset-fonts.mjs` writes trimmed copies of the @fontsource files to `resources/fonts` (what `app.css` loads): full latin character set, but only the weights measured on every public page, the default OpenType features and no hinting. 285 KB -> 210 KB; Fraunces italic (one word on the home page) 45 -> 20 KB. Using a new weight: widen its range in the script, run it, `npm run build`.
- **Page script after the first paint**: the layout fetches `app.js` (Alpine) just after the first frame instead of in `<head>`, and the start-up code that measures the layout (carousels, footer tone, eyebrows, tint) runs after the first paint (`afterFirstPaint` in `app.js`). This removed the long script task before the first paint and took 33 KB out of the hero photo's way. So nothing moves when it arrives, the header and the quiz's first question are drawn by the server in their final look (header colour and padding as static classes that Alpine switches both ways; the quiz copy uses `flow-root`, `text-wrap` and the same empty line as the live step). Checked on nine pages at 412 and 1350 px with the script blocked: header, hero, headings and quiz in the same place. Trade-off: on a slow phone the menus and quiz respond a fraction of a second after the page shows.
- **Photos**: `ImageService::QUALITY` 85 -> 75 (about 18% lighter: the local media folder went 500 -> 410 MB; the package hero 82 -> 66 KB). `php artisan images:regenerate` re-encodes in place from the originals (copied photos from `storage/app/source-cache`, design photos from `database/seed-images`; `--copied` for the first group only); files are overwritten, never deleted first.
- **Favicon** 48 px copy (28 -> 4 KB; fetched early), **header logos** 160 px tall copies (31 / 19 -> 11 / 8 KB).

**Tried and dropped:** `content-visibility: auto` on below-the-fold sections (blocking time rose to 270-400 ms, first paint unchanged); no font preloads (first paint 2.3 -> 2.7 s and some layout shift); cheaper photo URL building (no measurable server gain).

**What still costs time on phones:** the HTML (about 450 KB, 40 KB compressed: header menus with photos, the quiz, 30 package cards on the home page), about 0.3 s for the shared server to build a page (0.15-0.2 s locally; 66 `<x-picture>` and 77 `<x-icon>` components are most of it), and six font families (the look copied from the source). The largest element on phones is the hero photo.

**How to measure.** Lighthouse now works on the live site (the Hostinger CDN no longer answers it with 403): `npx lighthouse <url>` (add `--preset=desktop`). For a local copy, run the PHP server from `public/` with `APP_URL` pointing at the proxy (no `.env` edit needed) and the proxy with the live server's delay:
```
cd public && APP_URL=http://127.0.0.1:8001 php -S 127.0.0.1:8000 ../vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php   # terminal 1
LH_DELAY_HTML=600 node scripts/lighthouse-proxy.mjs                                                                                       # terminal 2 (project root)
npx lighthouse http://127.0.0.1:8001/ --view                                                                                               # add --preset=desktop
```
The proxy serves `public/` files directly with brotli and production cache headers and keeps the Host header, so every link and preload is same-origin. MySQL must be running (XAMPP). Run each mobile test two or three times and ignore a first run straight after editing a Blade file.

**Earlier fixes (2026-12-15):** `<dl>` order on the "Itineraries" and counter blocks (`<dt>` then `<dd>`); descriptive link text ("Explore Self Drive", "View details"); header logo link text; carousel image `sizes`; package page gallery preload; contrast of "More Info" and the active menu item. Gotcha: do **not** put `sr-only` (absolutely positioned) text inside the home page carousels: Chrome reported an off-screen card photo as the LCP element.

## Before launch
- [ ] Replace every `[CONFIRM: ...]`, SAMPLE and PLACEHOLDER item (CONTENT_TO_CONFIRM.md).
- [ ] Real **reCAPTCHA keys** (domain registered), test keys removed.
- [ ] Legal company name confirmed (default "Escape Portugal"; it appears in the consent text).
- [ ] Terms and Privacy **reviewed by a lawyer**; bump the terms version.
- [ ] Phone/email/address set; notification emails set and a real enquiry email received.
- [ ] GTM ID set; conversion fires once on `/thank-you` (Tag Assistant). GHL: `ghl:setup`, `ghl:test`, one live enquiry appears with UTMs.
- [ ] `APP_ENV=production`, `APP_DEBUG=false`, HTTPS forced, `www`/non-www redirect chosen, canonical host matches.
- [ ] Search Console: verify domain, submit `sitemap.xml`; check Coverage/Enhancements for structured data.
- [ ] Rich Results Test on `/faqs` (FAQ) and one package.
- [ ] Titles <= 60-70 chars, descriptions 120-160 chars, unique; share image set; favicon set.
- [ ] Every image has meaningful alt text; photo credits page still linked (CC BY).
- [ ] Mobile check at 360, 768, 1280: no horizontal scroll, tap targets, sticky header, modal, quiz.
- [ ] Keyboard-only pass through the quiz and forms (focus visible); contrast AA (palette is checked: tangerine is never used for small text on white).
- [ ] Google Ads: message match (H1/sub-heading edited per campaign in Admin > Pages > Home), click-to-call number shown, final URL with UTM suffix, auto-tagging on.
- [ ] 404 page, `/robots.txt`, `/sitemap.xml` open on the live domain.
- [ ] Cookie/consent banner needs for your target markets reviewed (US ads only is lighter; EU/UK visitors need more). Not built.
