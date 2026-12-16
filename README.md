# Escape Portugal

Google Ads landing-page site for the **Escapes Portugal** brand (GoTour family): self-drive, chauffeur-driven and coach tours of Portugal, copied from escapesportugal.com (content, design and layout) onto the GoTour platform. Laravel 12, Blade, Tailwind v4, Alpine, MySQL, custom admin at `/admin`. Targets US travelers (USD).

## Get it running (Windows + XAMPP)

Start **MySQL** in the XAMPP control panel, create an empty database `escape_portugal` (phpMyAdmin or `mysql -u root -e "CREATE DATABASE escape_portugal CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"`), then:

```powershell
composer setup          # installs PHP + JS deps, creates .env, key, migrates + seeds, links storage, builds assets
# edit .env: set ADMIN_SEED_EMAIL and ADMIN_SEED_PASSWORD, then run:  php artisan db:seed
php artisan source:import   # the packages, blog, team, FAQs and photos copied from escapesportugal.com (takes a while the first time)
php artisan serve       # http://127.0.0.1:8000   (admin: /admin)
```

Live-reload CSS/JS while editing: `npm run dev` in a second terminal.

Full local guide (php.ini extensions, virtual host, mail, queue, troubleshooting): [docs/reference/LOCAL_XAMPP.md](docs/reference/LOCAL_XAMPP.md).

## Docs

| File | What |
|---|---|
| [CLAUDE.md](CLAUDE.md) | Project map and the rules that are not obvious from the code |
| [docs/reference/CONTENT_SOURCES.md](docs/reference/CONTENT_SOURCES.md) | Every source URL and where it lives here (301s) |
| [docs/reference/CONTENT_TO_CONFIRM.md](docs/reference/CONTENT_TO_CONFIRM.md) | Claims, keys and details that need a real answer before ads |
| [docs/reference/LOCAL_XAMPP.md](docs/reference/LOCAL_XAMPP.md) | Run it locally |
| [docs/reference/DEPLOYMENT.md](docs/reference/DEPLOYMENT.md) | Deploy to Hostinger shared hosting |
| [docs/reference/ADMIN_GUIDE.md](docs/reference/ADMIN_GUIDE.md) | Plain-English guide for non-developers |
| [docs/reference/FORMS_AND_TRACKING.md](docs/reference/FORMS_AND_TRACKING.md) | Forms, consent, reCAPTCHA, UTMs, GTM |
| [docs/reference/GHL_INTEGRATION.md](docs/reference/GHL_INTEGRATION.md) | GoHighLevel setup and fields |
| [docs/reference/SEO_CHECKLIST.md](docs/reference/SEO_CHECKLIST.md) | Pre-launch checks |
| [docs/reference/DESIGN_SYSTEM.md](docs/reference/DESIGN_SYSTEM.md) | Tokens, components, re-skinning |
| [docs/reference/IMAGE_CREDITS.md](docs/reference/IMAGE_CREDITS.md) | Photo sources |

## Tests

`php artisan test` (in-memory SQLite; GoHighLevel credentials are force-blanked so tests can never reach the live CRM).
