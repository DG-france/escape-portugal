# Image credits

Every photo, icon and logo on this site comes from **escapesportugal.com**, reused because the owner confirmed the company holds the rights to the source content and images (2026-12-15). Nothing is hot-linked: files are downloaded once and served from this site.

- **Design photos** (heroes, menu cards, intro, step and section photos): 45 files in `database/seed-images/ep-*.jpg`, fetched by `scripts/source-import/fetch-design-images.php`. Alt text in `ImageSeeder::ALT`; the source file of each is in `database/seed-images/credits.json` (`"type": "owner"`) and listed on `/photo-credits`. The seeder converts them to responsive WebP in `storage/app/public/media`.
- **Package, itinerary, map and blog photos**: downloaded by `php artisan source:import` from the source's uploads (`media.original_name` keeps the source path).
- **Icons, logos, trust and payment icons**: static files in `public/images/site/` (logo, favicon, why/feature/type/pay icons, trust badges, offer badge). **Partner logos**: `public/images/partners/` (the nine sister brands the source shows).

To check before launch (also in CONTENT_TO_CONFIRM.md):
- Nine photos have stock-site file names (`pexels-...`): confirm the licence covers this site.
- Two photos are not of Portugal (`ep-intro-coach` shows Prague; `ep-hero-terms`), used that way on the source.
- The offer badge and the About "Why Choose" icons were taken from gonewzealandtours.com, where the source loads them from.

There are **no AI-generated images or videos**. If you add any, label them in `credits.json` (`"type": "ai"`, `"tool"`). Openly licensed photos need `"artist"`, `"license"`, `"license_url"` and `"page"`; `/photo-credits` shows the credit.
