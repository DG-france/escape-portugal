# Content to confirm (Escape Portugal)

The site copies escapesportugal.com (text, photos, layout), with the owner's confirmation that the company holds the rights. Nothing here was invented: every claim below is shown **as written on the source**, and a person must confirm it is true (or change it) **before running Google Ads**. Search the code for `[CONFIRM` to find the remaining placeholders.

## Before launch: accounts and keys (enter in the admin, never in code)
| Item | Now | Where |
|---|---|---|
| reCAPTCHA keys for the new domain | Google's public test keys (the admin warns) | Admin > reCAPTCHA |
| GoHighLevel location + token | empty: integration off | Admin > GoHighLevel, then "Create missing custom fields" |
| Google Sheet + Apps Script token | not connected | Admin > Google Sheets |
| GTM container + Google Ads conversion on `enquiry_thank_you` | empty: no GTM | Admin > Site settings |
| Notification email(s) | empty: no staff email | Admin > Site settings |
| Domain, hosting, GitHub repository | not set up; `APP_URL` local | `.deploy.env`, DEPLOYMENT.md |
| Mail sending on the server (lock-out alerts, notifications) | not set up | `.env` on the server |
| Cookie banner / consent management for non-US visitors | not built | |

## Business details (Admin > Site settings)
| Item | Now (copied from escapesportugal.com) |
|---|---|
| Legal company name (used in the consent text) | "Escapes Portugal Tours", as in the source footer. [CONFIRM: registered legal name] |
| Phone | +1 978-951-2191 |
| Email | marketing@escapesportugal.com |
| Address | Kilroys House, Patrick Street, Mullingar, Co. Westmeath, N91 N6CW (an Irish address on a Portugal site: confirm it is the right office) |
| Operating hours | Mon-Fri 9:00 AM - 6:00 PM, Sat 10:00 AM - 4:00 PM, Sun closed (available via email). Time zone not stated on the source |
| Facebook / Instagram | empty. **The source links to Go New Zealand Tours accounts**, so they were not copied. Add the real Escapes Portugal profiles |
| Google rating badge | ON with 4.9 ("Rated 4.9/5 on Google & Trip Advisor", package pages). Confirm the real rating and add the reviews link |

## Claims copied from the source (confirm each before ads)
- **Home hero counters**: 120+ Portugal Locations, 89 Private Tours, 15 Professional Guides, 182+ Excellent Reviews; "★ Excellent 182+ verified reviews" on the survey card; "Fully Protected", "Trusted", "Real Support" under it.
- **Adventure band counters** (tour type, About, Why Us, Team, Testimonials, FAQs, Contact, Blogs pages): 214 Portugal Locations, 149 Private Tours, 12 Personal Advisors, 7 Days Support. These **disagree with the home counters** (120+ / 89 / 15) on the source too: pick one set.
- **Trust badges** (package pages): "Trusted by 10,000+ Luxury Travelers", "Rated 4.9/5 on Google & Trip Advisor", "Tailored Adventure for Over 10 Years".
- **Choose your pace** cards: 24 / 28 / 25 reviews (Self Drive / Chauffeur Driven / Coach Tours).
- **Offer band**: "Get $1,000 Off", "Save up to $1,000 on your 2026 autumn tour! Reserve by April 10th". Confirm the offer, who qualifies and the date (April 10th of which year).
- **Package cards**: prices, crossed-out prices and "% OFF" badges (up to 59% off: Refined Portugal $5,546 -> $2,274), "N Booked this month" pills, card labels and card inclusion lists, as on the source listing. Most packages have no price on the source; those show none.
- **Reviews**: Emily B., Michael T., Daniel C. with the source's "3/5/7 days ago" lines (fixed text, they never age). Confirm they are real, permissioned reviews.
- **Why Choose / Why Us / What Sets Us Apart / payments** wording ("Affordable Luxury In Europe", "Stress-Free Travel", flexible payment and deposit statements). Confirm the payment terms match the real booking terms.
- **Team**: six consultants with photos and bios from /meet-our-team (no job titles on the source). Confirm they are current staff and agree to be shown.

## Errors on the source (kept out, or kept and flagged)
- **Privacy Policy** says "At Go New Zealand Tours, your privacy ..." (copied as written). [CONFIRM: correct the company name; needs legal review anyway]
- `/packages` on the source is a Go New Zealand template with placeholder $200 prices: **not copied**; our page lists the real packages.
- About page on phones shows New Zealand "Why Choose" text on the source: we used the desktop (Portugal) text.
- The Contact page adventure band says "NZ LOCATIONS" on the source: we show "Portugal Locations" as on the other pages.
- Social links point to Go New Zealand Tours (see above).
- Inclusion lines with typos are copied as written (e.g. "Daily breakfast at hotels-Luxury air-conditioned coach transportation throughout the tour." in Portugal Uncovered: A Journey Beyond the Ordinary).
- "Classical Portugal: Timeless Heritage & Scenic Landscapes" has no listing card on the source, so it has no price, label or card inclusions.
- "An Elevated Coach Experience Through Historic Spain & Portugal" and "Iberian Heritage Journey" include Spain; "Portugal & the Azores" the Azores. Copied as published.

## Photos
- All 45 design photos and the package/blog photos come from escapesportugal.com (owner photos, listed on `/photo-credits`). Nine have stock-site file names (`pexels-...`: home intro, coach intro, coach support, the three About photos, Terms, Privacy and Contact heroes). [CONFIRM: the licence covers use on this site]
- **Not Portugal**: the coach intro / About hero photo (`ep-intro-coach`) shows Prague, and the Terms hero (`ep-hero-terms`) is not a Portugal scene; both are used that way on the source. Replace if wanted (Admin > Media, same stem).
- The offer badge and the About "Why Choose" icons are loaded by the source from gonewzealandtours.com; they were copied into this site.

## Legal
Terms and Conditions and Privacy Policy are the source's text (Last Updated dates as on the source). They need legal review for the company that trades as Escapes Portugal, including the New Zealand line above. The consent text is the fixed platform text: confirm it is approved for this company, and bump the terms version (Admin > Site settings) when anything changes.

## Not copied (no feature on this platform)
- The source's "Stay Connected / Subscribe" newsletter boxes.

## Speed (after the next deploy)
- [ ] [CONFIRM: re-run Lighthouse on the live home and package page after the 2026-12-17 speed fixes are deployed and `php artisan images:regenerate` has run on the server, and put the numbers in SEO_CHECKLIST.md (local copy: mobile 89, desktop 98).]

## Files to delete (left over from the Go Scottish Tours platform, used by nothing)
These could not be deleted automatically. Removing them changes nothing on the site; run `php artisan test` afterwards.
- Views: `resources/views/landing/` (whole folder), `resources/views/partials/gst/`, `resources/views/partials/sections/`, `resources/views/partials/home/`, `partials/collection-hero.blade.php`, `partials/collection-tiles.blade.php`, `partials/ready-band.blade.php`, `partials/page-header.blade.php`, `layouts/inner.blade.php`, `pages/country.blade.php`, `pages/chauffeur-country.blade.php`.
- Components (`resources/views/components/`): `discount-band`, `faq-item`, `google-rating`, `gst-package-card`, `gst-trip-card`, `hero-quiz`, `logo-mark`, `map-decor`, `review-text`, `scotland-map`, `section-heading`, `shield-saltire`, `stars`, `video-bg` (`.blade.php`).
- Code: `app/Support/CoachTrips.php`, `app/Support/ReviewClaims.php` with `tests/Feature/ReviewClaimsTest.php`, `database/seeders/TourTypeFaqSeeder.php`, `database/seeders/PageFaqSeeder.php`.
- Data: `database/seeders/data/scotland.php`, `database/seeders/data/page-faqs.php`, `database/seeders/data/source/pages.json`, `database/seeders/data/source/google-reviews.php`, `database/seeders/data/source/landings/`.
- Images: `public/images/site/blog-*.webp` (7), `public/images/site/flag-{england,scotland,wales}.png`, `public/images/site/saltire-x.svg`, `public/images/site/shield.png`, `public/images/logo/` (Go Scottish logos), `public/images/partners/partner-7.png`, `partner-8.png`, `partner-9.png`; in `database/seed-images/` every file not starting with `ep-` except `credits.json` (the Scottish photos: `band-*`, `banner-*`, `dest-*`, `gst-*`, `hero-*`, `hl-*`, ...).
