# Festival web app (Evolution of the Dream)

A **Laravel** web platform for the festival: public information, **artist applications** (no login), and an **admin** area for organizers to review submissions and trigger **email notifications**.

---

## Specification (brief)

### Design & assets

| Resource | Link |
|----------|------|
| **Site map** | [Figma — node 1-5](https://www.figma.com/design/EYJDJyiMNXqGjA4rcYFM1X/Evolucija-na-sonot---Team-1?node-id=1-5&p=f&t=3yk7XAXKXdZQ1HdM-0) |
| **Design** | [Figma — node 142-101](https://www.figma.com/design/EYJDJyiMNXqGjA4rcYFM1X/Evolucija-na-sonot---Team-1?node-id=142-101&p=f&t=3yk7XAXKXdZQ1HdM-0) |
| **User flow** | [Figma — node 1-4](https://www.figma.com/design/EYJDJyiMNXqGjA4rcYFM1X/Evolucija-na-sonot---Team-1?node-id=1-4&p=f&t=3yk7XAXKXdZQ1HdM-0) |
| **Icons** | [Google Fonts — Material Symbols](https://fonts.google.com/icons); export additional icons from Figma as **SVG** where needed |
| **Fonts** | [Fira Sans](https://fonts.google.com/specimen/Fira_Sans) (plus project usage of Montserrat where configured) |
| **Photos, colors, typography** | Defined in **Figma** |

### Product overview

Single system that combines:

- **Public site** — festival story, Art City, blog, program, gallery, artists, event map, and **Work with us** application form.
- **Applications** — artists apply online; no user account is required.
- **Admin panel** — organizers sign in, see pending vs approved applications, open a submission, set **approve / reject**, add an **admin message**, and save; the applicant is notified by **email**.

### User roles (conceptual)

| Role | Access | Auth |
|------|--------|------|
| **Visitor** | All public pages (home, Art City, blog, map, program, artists, gallery, apply) | None |
| **Artist (applicant)** | Same as visitor; submits the application form | None — identity is only the data on the form |
| **Admin** | `/admin` — dashboard, application list/search, detail/review, profile | **Required** — email + password; only users with `is_admin` may log in |

The `/admin` URL is intentionally **not** linked in the public navigation.

### Core features (aligned with build)

- **Admin auth:** Laravel session login (email), forgot password / reset flow under `/admin`.
- **Profile:** Admin can edit personal info (and related fields supported by the profile form).
- **Application form:** name, surname, email, phone, social link, message, portfolio file (as implemented in the app).
- **Email:** confirmation when an application is **submitted**; notification when an application is **approved** or **rejected** (configure `MAIL_*` in `.env`; locally mail often goes to the `log` driver).
- **Admin UX:** dashboard with **pending** count and **approved applications grouped by year**; application list with **search** (name, surname, email, phone) and **status** filter; **view** one application; **review** form (status + message).

### User flows (short)

1. **Artist:** open Work with us → fill form → submit → (email) confirmation if mail is configured.
2. **Admin:** `/admin/login` → dashboard → open applications → filter/search → open one → choose approve/reject, enter message → submit → applicant receives email.

### UI / technical notes

- **Mobile-first** responsive layout.
- **Bottom navigation** on small screens (home, Art City, blog, work with us).
- **Google Map** embedded where the festival map is shown (per design phase).
- Forms, buttons, alerts for status/flash messages; admin uses separate layout from the public site.

---

## Authorization & security (how it works)

- **Public routes** have **no** authentication. Anyone can browse and submit **one application per form submission** (throttling limits abuse on the apply endpoint).
- **Admin routes** use middleware: user must be **logged in** and **`is_admin` must be true**. Non-admin users cannot use the admin panel (login is rejected for organizer-only accounts).
- **Sessions:** standard Laravel session guard for admins; CSRF on forms; password hashing for users.
- **Robots:** `robots.txt` disallows `/admin` for crawlers; sitemap lists public URLs only.

---

## Implemented extras (beyond the core spec)

- SEO basics (meta, Open Graph), **`/blog/feed.xml`**, **`/sitemap.xml`**, dynamic **`robots.txt`**, branded **404** page, skip link for accessibility.

---

## Requirements

- PHP **8.3+**, [Composer](https://getcomposer.org/), [Node.js](https://nodejs.org/) (Vite).

## Quick start

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
npm install
npm run dev
```

In another terminal:

```bash
php artisan serve
```

Open **http://127.0.0.1:8000**. Use **`npm run build`** instead of `npm run dev` when you want compiled assets without the Vite dev server.

Configure **`MAIL_*`** (and **`APP_URL`**) so application emails are actually delivered in non-local environments. Use **`php artisan storage:link`** if you rely on public disk URLs for uploads.

## Default admin user (after `db:seed`)

| Field    | Value |
|----------|--------|
| URL      | `/admin/login` |
| Email    | `admin@festival.test` |
| Password | `password` |

Replace with secure credentials in production.

## Project scripts

- `composer run setup` — installs dependencies, prepares `.env`, migrates, installs npm, runs `npm run build` (see `composer.json`).
