# Design system

Hand-built with Tailwind CSS v4. **Every brand-specific value lives in one place: the `@theme` block in `resources/css/app.css`.** Re-skinning = editing that block (plus the logo and the seeded copy).

## Tokens (`resources/css/app.css`)
| Token | Value | Use |
|---|---|---|
| `--color-brand-navy` | `#1f3a5a` (escapesportugal.com) | bands, dark cards, headings on light |
| `--color-brand-navy-dark` / `-soft` / `deep` | `#12263f` / `#3a5674` / `#0b2d48` | marquee; slate bars, article cards, footer bar; partners band |
| `--color-brand-red` / `-dark` | `#cd4a18` / `#a83a10` | CTA buttons (white text); small red text |
| `--color-brand-orange` / `-dark` | `#d4782a` / `#b05a18` | icons and large accents; behind small white text |
| `--color-brand-gold` / `-dark` / `-light` | `#c0872f` / `#8a5f17` / `#f0c66b` | accents; eyebrows on light; text on navy |
| `--color-brand-sky` / `-light`, `mist`, `sand`, `cream`, `card` | `#f2f7fc` / `#f7fafd`, `#eef1f0`, `#f7e8dc`, `#f0e9df`, `#f4f4f4` | pale sections, reviews, quote band, card label, package card |
| `--font-sans` | IBM Plex Sans | body text |
| `--font-display` / `--font-serif` | Fraunces / Playfair Display | home titles / inner-page titles |
| `--font-alt` / `--font-ui` / `--font-mono` | Montserrat / Inter / IBM Plex Mono | card text / menus, buttons, labels / eyebrows |

All fonts are self-hosted (latin subset, `font-display: swap`), as on the source. `app.css` loads trimmed copies from `resources/fonts` (only the weights the site uses, no hinting), made by `node scripts/subset-fonts.mjs`; widen a weight range there before using a new weight.
Utilities are generated automatically: `bg-brand-red`, `text-brand-navy`, `border-brand-orange`, `font-display`, etc.

## Component classes (`app.css`)
`.btn` + `.btn-primary` (red-orange CTA), `.btn-square` (square corners, as on the source), `.btn-caps`, `.btn-sm` / `.btn-lg`; `.field-label`, `.field-input`, `.field-error`; `.ep-eyebrow` (`on-dark`), `.ep-h2` (`serif`, `on-dark`), `.ep-hero-title`, `.ep-prose` (rich text), `.marquee` / `.marquee-track` (endless strip, static with reduced motion), `.ep-dots` (dotted band); `.container-x` (max-width + gutters).

## Blade components and partials
| Piece | Purpose |
|---|---|
| `partials/ep/title` | section title: optional eyebrow, Fraunces (or Playfair with `serif`) title, intro |
| `partials/ep/survey-hero` | photo hero with the survey; modes `type`, `inner`, `package` |
| `partials/ep/*` | the source's shared sections: features, why-choose, offer-band, adventure-band, reviews, payments, partners, articles, quote-band, trust-badges, faq-list, tiles |
| `<x-hero-survey variant>` | the data-driven survey card (`home` or `inner`) |
| `<x-enquiry-form form-id form-name :package :extras submit-label>` | the shared enquiry form (consent, reCAPTCHA, honeypot) |
| `<x-package-card :package>` | the source's listing card (booked pill, % off, label, inclusions, More Info, Get Free Quote) |
| `<x-post-card :post>` | blog card (photo, slate panel, category, date, READ MORE) |
| `<x-form-field>`, `<x-picture>`, `<x-icon>`, `<x-button>` | field, responsive WebP image, inline SVG icons, link/button |
| Modal | `partials/modal.blade.php`, opened with `$store.modal.show({form, packageId, title, subtitle, prefill})` |
| Admin | `<x-admin.field>`, `<x-admin.rich>` (Trix), `<x-admin.image>` |
## Heading scale (set once in `@layer base` of `app.css`; do not override per page)
| Level | Size (mobile / desktop) | Use |
|---|---|---|
| Home hero H1 | 36px / 72px, weight 500, last words gold italic + underline | only the home hero |
| Page H1 | 36px / 48px | inner pages, thank-you, 404 |
| Section H2 | 34px / 44px, weight 600, italic `emphasis` second line optional | every section (via `partials/ep/title`) |
| Card / feature H3 | 24px | cards, steps, feature blocks |
| Content H2 on tour/package/destination pages | `text-2xl sm:text-3xl`; card-title H2s use `text-2xl` | in-page subsections |
Avoid `!text-*` overrides on headings; change the base scale instead.

## Layout rules
Mobile first; sections use `py-16 sm:py-20`; content in `.container-x`; side gutters never below 16px; nothing wider than the viewport (verified at 360/768/1280). Motion respects `prefers-reduced-motion`. Focus ring is tangerine 3px on every focusable element.

## Re-skinning for another GoTour brand
1. Change the colour/font tokens in `@theme`. If you change fonts: `npm i @fontsource-variable/<font>`, add it to the list in `scripts/subset-fonts.mjs` and run `node scripts/subset-fonts.mjs`, then update the `@font-face` blocks (pointing at `resources/fonts`) and the preload list in `App\Support\Seo::fontPreloads()`.
2. Check contrast of text-on-colour pairs (AA 4.5:1 normal, 3:1 large). Keep one dark colour for text, one strong action colour for buttons.
3. Admin > Site settings: brand name, legal company name, logo, favicon, default SEO.
4. Change seeders (`CatalogSeeder`, `QuizSeeder`, `ContentSeeder`, `PagesSeeder`) and `config/escapesportugal.php` defaults; replace `database/seed-images/` + `credits.json`, update `ImageSeeder` mapping and the destinations in the hero quiz question.
5. The section partials in `resources/views/partials/ep/` copy escapesportugal.com's layout: rebuild them for another source site.
6. Run `npm run build` and `php artisan test`.
