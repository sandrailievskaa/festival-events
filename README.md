# Evolution of the Dream — Festival web app

Laravel site for a music festival: public pages (story, program, blog, gallery, map), a **Work with us** application flow without user accounts, and an **admin** area where organizers review submissions and send **approve / reject** emails.

## Tech stack

- **Backend:** PHP 8.3+, Laravel 13
- **Frontend:** Vite, Bootstrap 5, Axios
- **Tooling:** Composer, npm, PHPUnit

## Key features

- Public festival site with responsive layout (mobile-first; bottom nav on small screens)
- Artist application form (contact fields, message, portfolio upload) — no login required
- Admin dashboard: pending count, applications grouped by year, search and status filters
- Per-application review: approve or reject, optional message to the applicant
- Email: confirmation on submit; notification on decision (configure `MAIL_*` in `.env`)
- Session-based admin login (forgot-password flow); `/admin` not linked in public navigation

## Highlights

- **Access model:** public routes are open; admin routes require login and `is_admin`. Apply endpoint is throttled to limit abuse.
- **SEO / ops:** meta and Open Graph, `/blog/feed.xml`, `/sitemap.xml`, dynamic `robots.txt` (admin disallowed for crawlers), accessible skip link, custom 404.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
npm install
npm run dev
```

In another terminal: `php artisan serve` — then open [http://127.0.0.1:8000](http://127.0.0.1:8000). Use `npm run build` for production assets. Set `MAIL_*` and `APP_URL` for real email; run `php artisan storage:link` if you serve uploads from the public disk.

**Optional:** `composer run setup` runs install, env, migrate, npm install, and `npm run build`.

**Seed admin (development only):** `/admin/login` — `admin@festival.test` / `password` — change in production.
