# Content sources (escapesportugal.com)

Content mode 2 (copy an existing website). Source: https://escapesportugal.com/ (WordPress), read on 2026-12-15. Text is copied as written (only HTML entities, whitespace and page-builder markup were normalised). Photos and logos are reused because the owner confirmed the company holds the rights to the source content and images. No tracking codes, analytics IDs, API keys or third-party account details were copied.

Owner's instruction (2026-12-15): "copy what's in the source: contents and design, and layout". So the site has only what the source has: the three tour types, their packages, the inner pages and the blog. There are no destination or travel style pages (the features exist but stay hidden until the admin adds one).

## How it was copied
- Raw HTML of every page was saved and read section by section (scratch copies, not in the repo). Extracted data lives in `database/seeders/data/source/`: `packages.json` (by `scripts/source-import/extract-packages.mjs`), `posts.json`, `page-content.json` (Terms, Privacy, FAQs, team, reviews).
- `php artisan source:import` loads it and downloads each photo once (`src:YYYY/MM/file` refs -> Media library). Design photos (heroes, menu cards, intro and step photos) come from `scripts/source-import/fetch-design-images.php` into `database/seed-images/ep-*.jpg`; icons, logos, payment, trust and partner images are static files in `public/images/site/` and `public/images/partners/`.
- Page layouts were rebuilt in Blade to match the source (screenshots compared at 1440px and on phones).

## Pages
| Source URL | Here | Notes |
|---|---|---|
| https://escapesportugal.com/ | `/` | hero + survey, marquee, Explore Portugal, offer, Choose your pace, All-inclusive favourites, Why Choose, reviews, payments, partners, articles, quote band |
| https://escapesportugal.com/self-drive/ | `/tours/self-drive` (301) | |
| https://escapesportugal.com/chauffeur-driven/ | `/tours/chauffeur-driven` (301) | |
| https://escapesportugal.com/coach-tours/ | `/tours/coach-tours` (301) | incl. "Why Choose Our Coach Vacations?" and "Round-the-Clock Support" |
| https://escapesportugal.com/packages/ | `/packages` | the source page is a Go New Zealand template with $200 placeholder prices; ours lists the real packages with a Tour Type filter |
| https://escapesportugal.com/package/{slug}/ | `/packages/{slug}` (301 from `/package/{slug}`) | 30 packages, below |
| https://escapesportugal.com/about-us/ | `/about` (301) | |
| https://escapesportugal.com/why-us/ | `/why-us` | |
| https://escapesportugal.com/meet-our-team/ | `/meet-our-team` | 6 consultants; `/team/{name}` profile pages 301 to it |
| https://escapesportugal.com/testimonials/ | `/testimonials` | |
| https://escapesportugal.com/frequently-asked-questions/ | `/faqs` (301) | 22 questions in 5 groups |
| https://escapesportugal.com/contact-us/ | `/contact` (301) | |
| https://escapesportugal.com/terms-and-conditions/ | `/terms-and-conditions` | |
| https://escapesportugal.com/privacy-policy/ (also /privacy-policies/) | `/privacy-policy` | |
| https://escapesportugal.com/blog/ | `/blogs` (301) | |
| https://escapesportugal.com/{post-slug}/ and /YYYY/MM/DD/{post-slug}/ | `/blogs/{slug}` (301) | |
| https://escapesportugal.com/category/{slug}/, /YYYY/MM/DD/ | `/blogs` (301) | WordPress archives |
| https://escapesportugal.com/thank-you/ | `/thank-you` | our conversion page (dataLayer `enquiry_thank_you`) |
| /home/, /home-new-2/, /landing-page/ | `/` (301) | old copies of the home page |

Not copied: the newsletter "Stay Connected / Subscribe" boxes (this platform has no newsletter feature), the source's own forms and pop-ups (all forms are ours), the source's social links (they point to Go New Zealand Tours accounts), RSS feeds.

## Packages (30)
Prices, "% off" badges, "N Booked this month", card labels and the card inclusion lists come from the source's listing cards (the package pages show none).

| Package | Source | Tour type | Length | Price (was / from) |
|---|---|---|---|---|
| Portugal's Cultural Heartland Road Journey | https://escapesportugal.com/package/portugals-cultural-heartland-road-journey/ | Self Drive | 12 days | none on source |
| Land of Charming Contrasts | https://escapesportugal.com/package/land-of-charming-contrasts/ | Self Drive | 11 days | none on source |
| Classical Portugal: Timeless Heritage & Scenic Landscapes | https://escapesportugal.com/package/classical-portugal-discovery/ | Self Drive | 8 days | none on source (no listing card) |
| Timeless Portugal Cities & Scenic Drives | https://escapesportugal.com/package/timeless-portugal-cities-scenic-drives/ | Self Drive | 8 days | none on source |
| Essentials Self-Drive Portugal | https://escapesportugal.com/package/essentials-self-drive-portugal/ | Self Drive | 8 days | none on source |
| Romantic Escapes of Portugal | https://escapesportugal.com/package/romantic-escapes-of-portugal/ | Self Drive | 8 days | $2,240 / $1,280 (43% off) |
| Grand Journey Through Central & Northern Portugal | https://escapesportugal.com/package/grand-journey-through-central-northern-portugal/ | Self Drive | 11 days | $4,265 / $2,687 (37% off) |
| The Ultimate Portugal Self-Drive Adventure | https://escapesportugal.com/package/the-ultimate-portugal-self-drive-adventure/ | Self Drive | 8 days | $2,870 / $1,842 (35% off) |
| Refined Portugal: A 10-Day Cultural Journey | https://escapesportugal.com/package/refined-portugal-a-10-day-cultural-journey/ | Self Drive | 10 days | $5,546 / $2,274 (59% off) |
| The Ultimate Portugal Road Journey | https://escapesportugal.com/package/the-ultimate-portugal-road-journey/ | Self Drive | 8 days | $2,498 / $1,874 (25% off) |
| Portugal Heritage & Cultural Discovery | https://escapesportugal.com/package/portugal-heritage-cultural-discovery/ | Chauffeur Driven | 8 days | none on source |
| Chauffeured Portugal’s Cultural Heart Driving Adventure | https://escapesportugal.com/package/chauffeured-portugals-cultural-heart-driving-adventure/ | Chauffeur Driven | 12 days | none on source |
| Chauffeured Land of Charming Contrasts | https://escapesportugal.com/package/chauffeured-land-of-charming-contrasts/ | Chauffeur Driven | 11 days | none on source |
| Grand Portugal Scenic Chauffeur Experience | https://escapesportugal.com/package/grand-portugal-scenic-chauffeur-experience/ | Chauffeur Driven | 8 days | none on source |
| Chauffeured Essentials of Portugal | https://escapesportugal.com/package/essentials-of-portugal/ | Chauffeur Driven | 8 days | none on source |
| Romantic Escapes of Portugal (chauffeured) | https://escapesportugal.com/package/romantic-escapes-of-portugal-2/ | Chauffeur Driven | 8 days | none on source |
| Timeless Portugal: Heritage of the Centre & North | https://escapesportugal.com/package/timeless-portugal-the-centre-north-2/ | Chauffeur Driven | 11 days | none on source |
| Portugal North and South, Chauffeur-Driven | https://escapesportugal.com/package/portugal-north-and-south-chauffeur-driven/ | Chauffeur Driven | 8 days | none on source |
| Elegant Portugal: Lisbon, Porto & Évora | https://escapesportugal.com/package/elegant-portugal-lisbon-porto-evora/ | Chauffeur Driven | 10 days | none on source |
| Portugal Discovery – Chauffeur-Driven from Lisbon | https://escapesportugal.com/package/portugal-discovery-chauffeur-driven-from-lisbon/ | Chauffeur Driven | 8 days | none on source |
| Portugal Uncovered: Historic Cities, Coastal Beauty & Local Traditions | https://escapesportugal.com/package/portugal-uncovered-historic-cities-coastal-beauty-local-traditions/ | Coach Tours | 11 days | none on source |
| The Sunny Side of Portugal | https://escapesportugal.com/package/the-sunny-side-of-portugal/ | Coach Tours | 9 days | none on source |
| Portugal Uncovered: Cities, Culture & Countryside | https://escapesportugal.com/package/portugal-uncovered-cities-culture-countryside/ | Coach Tours | 8 days | none on source |
| Portugal's Coastal & Cultural Treasures | https://escapesportugal.com/package/picturesque-portugal/ | Coach Tours | 7 days | none on source |
| An Elevated Coach Experience Through Historic Spain & Portugal | https://escapesportugal.com/package/an-elevated-coach-experience-through-historic-spain-portugal/ | Coach Tours | 13 days | none on source |
| Portugal & the Azores: A Journey Through Historic Cities and Volcanic Islands. | https://escapesportugal.com/package/portugal-the-azores-a-journey-through-historic-cities-and-volcanic-islands/ | Coach Tours | 15 days | none on source |
| Iberian Heritage Journey — From Barcelona’s Artistic Streets to Lisbon’s Atlantic Shores. | https://escapesportugal.com/package/iberian-heritage-journey-from-barcelonas-artistic-streets-to-lisbons-atlantic-shores/ | Coach Tours | 9 days | none on source |
| Portugal’s Northern Charms & Southern Icons | https://escapesportugal.com/package/portugals-northern-charms-southern-icons/ | Coach Tours | 8 days | none on source |
| Winter Escapes of Portugal | https://escapesportugal.com/package/winter-escapes-of-portugal/ | Coach Tours | 7 days | none on source |
| Portugal Uncovered: A Journey Beyond the Ordinary | https://escapesportugal.com/package/portugal-in-depth/ | Coach Tours | 11 days | none on source |

## Blog posts (7)
Category on the source = tour type. All at `https://escapesportugal.com/{slug}/` on the source and `/blogs/{slug}` here.
- How Self Drive Tours in Portugal Work: A Complete Overview (`how-self-drive-tours-in-portugal-work-a-complete-overview`)
- Self Drive vs Chauffeur-Driven Tours in Portugal: Which Is Right for You? (`self-drive-vs-chauffeur-driven-tours-in-portugal-which-is-right-for-you`)
- Why Choose a Guided Coach Tour in Portugal for Your First Visit (`why-choose-a-guided-coach-tour-in-portugal-for-your-first-visit`)
- What to Expect on a Self Drive Tour in Portugal (`what-to-expect-on-a-self-drive-tour-in-portugal`)
- What to Expect on a Chauffeur-Driven Tour in Portugal (`what-to-expect-on-a-chauffeur-driven-tour-in-portugal`)
- Who Are Chauffeur-Driven Tours in Portugal Best Suited For? (`who-are-chauffeur-driven-tours-in-portugal-best-suited-for`)
- What to Expect on a Coach Tour in Portugal (`what-to-expect-on-a-coach-tour-in-portugal`)

## People, reviews, FAQs
- Team (https://escapesportugal.com/meet-our-team/): Micheal Devaney, Shaun Liszek, Roman Shepley, Mike Connolly, Brian Reidy, Adam Smith (teaser + "See More" profile + photo). The source also has profile pages for Maria O'Connor and Shiela Lo that are not on its team page; not copied.
- Reviews (home and inner pages): Emily B. ("3 days ago"), Michael T. ("5 days ago"), Daniel C. ("7 days ago"), active and general.
- FAQs (https://escapesportugal.com/frequently-asked-questions/): 22 questions in General Information, Booking & Payments, Tours & Itineraries, Travel Requirements, On Tour.

## Images hosted elsewhere
The offer badge ("Get $1,000 Off") and the About page "Why Choose" white icons are loaded by escapesportugal.com from gonewzealandtours.com (`/wp-content/uploads/2025/09/store-new-badges-svgrepo-com-1-1.png` and the why icons); copied from there. Sister-brand logos in the partners strip are the ones the source shows.
