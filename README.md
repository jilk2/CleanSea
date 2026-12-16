# CleanSea

CleanSea is a donation platform for ocean clean-up projects. Visitors can read project updates, browse the FAQ and donate once or monthly. Donors with an account get an account page with their impact and donation streak, a "Fishdex" of fish they unlock by donating, their donation history with PDF receipts, monthly donation management, favourite updates, support tickets and newsletter settings. Administrators manage all content and answer support tickets in an admin dashboard.

This README is the handover document for the next development team. It describes the `Development` branch: how to get it running, how it is put together, and what is still open.
///regel 5 mag weg
// project structure mag helemaal weg

// de first-time setup mag iets korter of per lijn uitleg om het meer eigen te maken
// en commands mogen even worden gechecked, want je zou er makkelijk php artisan migrate --seed van maken ipv db:seed en composer run setup kan je vervangen naar     
   composer install en npm install
// voor laravel of herd informatie linken naar de huidge versie van larvel (13 geloof ik)
// bij logging in en dan adminuserseeder leg uit hoe ze daar zelf een admin account kunnen toevoegen of vermeld dat, laat niet de inlog gegevens daar zien, eventueel een melding geven dat het veranderd moet worden.
// het gedeelte over de Environment mag weg, wat alleen wel kan blijven staan is dat app_url en db_connection even vermelden

// day-to-day commands in korten met welke jij alleen hebt gebruikt (tests zowiezo weghalen)
//public and account features aanpassen/verkorten afbeeldingen
// admin dashboard overbodig mogelijk
// data modele korter benoemen
//images en mail weghalen, mail eventueel bij features benoemen alleen
// styling mag weg of een screenshot van onze styling guide ervoor plaatsen
// heel de testing mag weg
// git workflow mag weg
// know issues and open work: failing tests mag weg en code to cleanup mag weg maar features not built yet mag blijven staan
// ai tooling mag blijven staan, je zou eventueel nog contributers bij kunnen toevoegen
---

## Contents

1. [Tech stack](#tech-stack)
2. [Getting started](#getting-started)
3. [Day-to-day commands](#day-to-day-commands)
4. [Project structure](#project-structure)
5. [Public and account features](#public-and-account-features)
6. [Admin dashboard](#admin-dashboard)
7. [Data model](#data-model)
8. [Images and uploads](#images-and-uploads)
9. [Mail, scheduling and configuration](#mail-scheduling-and-configuration)
10. [Styling](#styling)
11. [Testing](#testing)
12. [Git workflow](#git-workflow)
13. [Known issues and open work](#known-issues-and-open-work)
14. [AI tooling in this repo](#ai-tooling-in-this-repo)

---

## Tech stack

| Layer | Technology |
|---|---|
| Language | PHP 8.4 (minimum 8.3) |
| Framework | Laravel 13 |
| Auth scaffolding | Laravel Breeze (Blade), adapted to a login/register modal |
| Frontend | Blade templates, Alpine.js, Tailwind CSS 3 (with `@tailwindcss/forms`), Font Awesome icons via CDN |
| Build | Vite 8 with `laravel-vite-plugin` |
| PDF | `barryvdh/laravel-dompdf` (donation receipts) |
| Database | SQLite by default (`database/database.sqlite`) |
| Tests | Pest 5 |
| Code style | Laravel Pint |
| Local hosting | Laravel Herd, at `https://cleansea.test` |

---

## Getting started

### Requirements

- PHP 8.3 or newer, Composer
- Node.js and npm
- [Laravel Herd](https://herd.laravel.com) (recommended; the app expects to be served at `https://cleansea.test`)

### First-time setup

```bash
git clone <repo-url> CleanSea
cd CleanSea
git checkout Development

# Installs PHP and JS dependencies, creates .env, generates the app key,
# runs migrations and builds the frontend
composer run setup

# Admin account, demo projects/articles/donations, FAQs, fish and quotes
php artisan db:seed

# Make the public storage disk reachable at /storage
php artisan storage:link

# The Fishdex loads fish images from storage (see "Images and uploads")
mkdir -p storage/app/public/images
cp -r public/images/fishdex storage/app/public/images/
```

If `composer run setup` complains about a missing database, create it first with `touch database/database.sqlite` (PowerShell: `New-Item database/database.sqlite`) and run the command again.

With Herd, link the folder (`herd link cleansea`) and open `https://cleansea.test`. Without Herd, use `php artisan serve` and change `APP_URL` in `.env` to match.

### Logging in

`AdminUserSeeder` creates an administrator:

| Email | Password |
|---|---|
| `admin@cleansea.com` | `admin123` |

Running the seeder again resets this account. **Change or remove it before anything goes to production.** To get a normal donor account, register through the site. The demo content belongs to `demo-content@cleansea.test`, which has a random password and is not meant for logging in.

### Environment

`.env.example` is the template. Settings worth knowing about:

| Key | Default | Notes |
|---|---|---|
| `APP_URL` | `https://cleansea.test` | Must match the URL you browse to. Tests also rely on it. |
| `APP_NAME` | `Laravel` | Change to `CleanSea`; it is used in mail. |
| `DB_CONNECTION` | `sqlite` | Switch to MySQL by uncommenting the `DB_*` lines. |
| `MAIL_MAILER` | `log` | Mail is written to `storage/logs/laravel.log`, not sent. |
| `QUEUE_CONNECTION` | `database` | Mail is sent synchronously, so no queue worker is needed yet. |
| `DONATIONS_ORGANISATION_*` | see `config/donations.php` | Name, address, email and KvK number shown in donation terms and mail. The defaults are placeholders. |

Never commit `.env`.

---

## Day-to-day commands

| Task | Command |
|---|---|
| Start Vite dev server (hot reload) | `npm run dev` |
| Run everything for development | `composer run dev` |
| Production build of CSS/JS | `npm run build` |
| Run all tests | `php artisan test --compact` |
| Run one test file | `php artisan test --compact tests/Feature/DonateControllerTest.php` |
| Format PHP code | `vendor/bin/pint --dirty` |
| Reset the database with demo data | `php artisan migrate:fresh --seed` |
| List routes | `php artisan route:list --except-vendor` |
| Refresh donation streaks by hand | `php artisan app:refresh-donation-streaks` |

If a page shows `Unable to locate file in Vite manifest`, run `npm run build` or keep `npm run dev` running. If `npm run dev` was stopped uncleanly and the site loads without styling, delete `public/hot`.

---

## Project structure

Only folders with project code are listed; the rest is standard Laravel.

```
app/
  Console/Commands/RefreshDonationStreaks.php   Monthly streak reset (scheduled)
  Enums/
    FishCriterion.php                 How a fish is unlocked (registered, donation count/total, country)
    SupportTicketCategory.php         Ticket categories
  Http/Controllers/
    HomeController.php                Home page (latest projects, recent donors, random quote)
    DonateController.php              Donation flow (form → confirm → pay → thank you)
    MonthlyDonationController.php     Edit / pause / stop monthly donations
    DonationHistoryController.php     Donation history + PDF receipts
    ProjectController.php             Public project updates (articles), with search
    ArticleFavoriteController.php     Favourite / unfavourite an update
    FishController.php                Fishdex + equipping fish as profile badges
    SupportTicketController.php       Users create and view support tickets
    NewsletterSubscriptionController  Public newsletter sign-up
    PrivacySettingsController.php     Newsletter opt-in/out in settings
    ProfileController.php             Profile, profile photo, account deletion
    Admin/                            Admin dashboard controllers (see Admin dashboard)
    Auth/                             Breeze auth controllers
  Http/Requests/Admin/                Validation for admin forms
  Mail/                               DonationConfirmed, SupportTicketReplied
  Models/                             User, Donate, Project, Article, Fish, Faq, Quote,
                                      SupportTicket, SupportTicketReply, NewsletterSubscriber
  Models/Concerns/Archivable.php      Archive/unarchive behaviour for content
  Providers/AppServiceProvider.php    Defines the `access-admin` gate
config/donations.php                  Organisation details and terms version
database/
  migrations/                         Schema (see Data model)
  seeders/                            AdminUser, DemoContent, Faq, Fish, Quote
  factories/                          Factories for all main models
resources/views/
  admin/                              Admin pages (articles, faqs, fish, projects, quotes, tickets)
  account/                            Account page, Fishdex, donations, PDF template
  settings/                           Settings hub (privacy, newsletter)
  updates/                            Public update list and detail pages
  tickets/                            User support tickets
  faq.blade.php                       FAQ page
  components/                         Reusable Blade components (incl. components/admin/*)
  partials/                           Navbar, auth modal, donation form pieces
  mail/                               donations/confirmed, tickets/replied
routes/
  web.php                             All app and admin routes
  auth.php                            Breeze auth routes
  console.php                         Schedule definition
tests/Feature/                        Pest feature tests
```

---

## Public and account features

### Donating (`DonateController`, `/donate`)

The flow runs over several requests and keeps its state in the **session**:

1. `GET /donate` – choose project, amount and one-off or monthly. `GET /donate/impact` returns a live impact estimate as JSON.
2. `POST /donate` – stores the choice in the session as `pending_donation`. Guests are asked to log in or register first.
3. `GET/POST /donate/confirm` – the donor confirms their details and, for monthly donations, accepts the terms (`/donate/terms`). A `Donate` row is saved with status `Pending`.
4. `POST /donate/payment` – **mock payment**. Marks the donation `Fulfilled`, sets `next_payment` for monthly donations, updates the streak and sends the `DonationConfirmed` mail.
5. `GET /donate/thank-you` – thank-you page built from `completed_donation` in the session.

There is **no real payment provider**. Connecting one (e.g. Mollie or Stripe) means replacing step 4.

Amounts are stored in **cents**. A monthly donation's next payment is 30 days later; if that lands after the 28th it moves to the 1st of the next month (`Donate::nextPaymentDate`).

### Monthly donations (`MonthlyDonationController`, `/account/donations/monthly`)

Donors can change the amount, pause (`paused_at`) or stop (`stopped_at`) a monthly donation. Nothing actually charges the next payment yet: `next_payment` is only stored and shown.

### Donation history and receipts (`DonationHistoryController`, `/account/donations`)

Lists paid donations and generates PDF receipts with dompdf, per donation or for a whole year.

### Streaks (`User::recordDonationForStreak`, `User::refreshStreak`)

A streak counts consecutive calendar months with at least one donation. An active monthly donation keeps the streak going by itself. The streak is checked when the account page loads, and the scheduled `app:refresh-donation-streaks` command resets streaks of users who missed a month.

### Fishdex (`FishController`, `/account/fishdex`)

Each fish has a criterion (`FishCriterion` enum) and a `criteria_value`, for example "make 3 donations" or "donate to Indonesia". A user collects every fish whose criterion they meet. Users can equip up to three collected fish as badges (`badge_slot` 1–3 on `fish_users`). Admins manage fish and their criteria.

### Project updates (`ProjectController`, `/updates`)

Articles per project, with search. Logged-in users can favourite articles (`articles_users` table). Archived articles are hidden from visitors.

### FAQ (`/faq`)

FAQs grouped by topic (`about`, `donations`, `account`). Archived FAQs are hidden. The route is a closure in `routes/web.php`.

### Support tickets (`SupportTicketController`, `/tickets`)

Logged-in users submit a question with a category and see their tickets and the replies. Admins reply from the dashboard, which emails the user (`SupportTicketReplied`).

### Newsletter (`NewsletterSubscriber`, `/newsletter`, `/settings/privacy`)

Anyone can sign up from the footer (`POST /newsletter`, rate-limited to 10 per minute). Logged-in users opt in or out under Settings → Privacy. Signing up twice keeps one row; an email that belongs to an account is linked to it. **Nothing sends newsletters yet**; this only collects subscribers.

### Home page (`HomeController`)

Shows the latest projects, the donors who most recently donated, recently unlocked fish, and a random non-archived employee quote.

### Accounts, profile and settings

Breeze auth, adjusted so login and register open in a modal (`partials/auth-modal.blade.php`). Users have a `name`, `surname`, optional `display_name` and profile photo. Profile, password, privacy and account deletion are collected in one settings hub (`components/settings-layout.blade.php`).

---

## Admin dashboard

URL: `/admin`. Every admin route uses the `auth` middleware and the `access-admin` gate, defined in `AppServiceProvider`. The gate lets a user in when the `admin` column on `users` is `true`. There is no screen to promote users to admin; set the column in the database or extend `AdminUserSeeder`.

| Page | Controller (`app/Http/Controllers/Admin/`) | What it does |
|---|---|---|
| Dashboard | `DashboardController` | Counts of articles, FAQs, projects, fish and quotes (active and archived) |
| Articles | `ArticleController`, `ArchivedArticleController` | Create, edit, delete, archive/unarchive updates; image upload |
| FAQs | `FaqController`, `ArchivedFaqController` | Create, edit, delete, archive/unarchive; topic per FAQ |
| Projects | `ProjectController` | Create, edit, delete projects; status `In Progress` / `Completed` |
| Fish | `FishController` | Create, edit, delete fish; image upload and unlock criterion |
| Quotes | `QuoteController`, `ArchivedQuoteController` | Employee quotes for the home page; photo upload; archive/unarchive |
| Tickets | `SupportTicketController`, `SupportTicketReplyController` | View tickets, change status (`Open`, `In progress`, `Resolved`), reply |

Validation lives in `app/Http/Requests/Admin/`. Shared form layout is in `resources/views/components/admin/` and `components/admin-layout.blade.php`.

**Archiving** (`Models/Concerns/Archivable.php`) applies to articles, FAQs and quotes. Archived content stays in the dashboard but is hidden from visitors through the `unarchived()` query scope. Remember to use that scope when you add new public queries.

---

## Data model

| Table | Model | Purpose |
|---|---|---|
| `users` | `User` | Accounts. Extra columns: `surname`, `display_name`, `image_path`, `admin`, `streak`, `streak_month`. |
| `donations` | `Donate` | One row per donation. `amount` in cents, `status` (`Pending`/`Fulfilled`), `monthly`, `next_payment`, `paused_at`, `stopped_at`, `terms_accepted_at`, `terms_version`, `confirmation_sent_at`. |
| `projects` | `Project` | Clean-up projects with `target_amount`, `progress`, `region`, `country`, `status`. |
| `articles` | `Article` | Project updates: belong to a project and an author (`user_id`); `archived_at`. |
| `articles_users` | – | Favourite articles per user. |
| `images`, `images_articles` | – | Extra images linked to articles (used by the demo seeder). |
| `fish` | `Fish` | Fishdex fish: name, image, `criteria` (enum) and `criteria_value`. |
| `fish_users` | – | Which user collected which fish, plus `badge_slot`. |
| `faqs` | `Faq` | Question, answer, topic, `archived_at`. |
| `quotes` | `Quote` | Employee quote, name, photo, `archived_at`. |
| `support_tickets` | `SupportTicket` | User question with category, subject, message, status. |
| `support_ticket_replies` | `SupportTicketReply` | Replies on a ticket. |
| `newsletter_subscribers` | `NewsletterSubscriber` | Email, optionally linked to a user. |

Note: the donation model is called `Donate`, but its table is `donations`.

---

## Images and uploads

There are two places images come from:

- **`public/images/`** (tracked in Git): logo, icons, update headers, employee photos and the fish GIFs in `public/images/fishdex`. Views load these with `asset('images/...')`.
- **The `public` storage disk** (`storage/app/public`, served at `/storage` after `php artisan storage:link`). Everything admins and users upload ends up here: article images (`articles/`), fish (`images/fish/uploads/`), quote photos (`images/employees/uploads/`) and profile photos (`profile-images/`). This folder is **gitignored**, so uploads made on one machine do not exist on another.

The Fishdex is the exception. `FishSeeder` stores paths like `images/fishdex/02_clownvis.gif`, and the Fishdex view loads them from `storage/`. The GIFs are only in Git under `public/images/fishdex`, which is why the setup steps copy them into `storage/app/public/images/fishdex`. See [Known issues](#known-issues-and-open-work).

---

## Mail, scheduling and configuration

| Mail | Sent when |
|---|---|
| `DonationConfirmed` | After every successful (mock) payment, one-off and monthly |
| `SupportTicketReplied` | When an admin replies to a ticket |

Mail uses the `log` mailer by default. For production, set the `MAIL_*` values in `.env` to a real SMTP server or mail service.

`routes/console.php` schedules `app:refresh-donation-streaks` on the 1st of every month at 00:05. Locally, run it with `php artisan schedule:work`. In production the server needs the standard Laravel cron entry:

```
* * * * * cd /path/to/CleanSea && php artisan schedule:run >> /dev/null 2>&1
```

`config/donations.php` holds the organisation details shown with the terms and in mail, and the version number of the monthly donation terms. Raise that version whenever the terms text changes; it is saved with every new monthly donation.

---

## Styling

Colours, fonts and corner radius follow the CleanSea style guide in Figma and are set in `tailwind.config.js`:

| Token | Value | Use |
|---|---|---|
| `ocean` / `ocean-dark` | `#003755` / `#02223E` | Secondary background, navigation buttons |
| `aqua` / `aqua-dark` | `#01CBE1` / `#00B4C7` | Tertiary background, donate buttons |
| `ink` / `ink-muted` | `#170812` / `#4A4453` | Text |
| `mist` | `#F4F4F6` | Page background, text on dark backgrounds |

Fonts are Fira Sans and Fira Mono. Every `rounded-*` class resolves to 5px; only `rounded-full` stays round. Use these tokens and the `btn-primary` / `btn-donate` classes instead of hard-coded colours. Some views (for example the footer) still contain hard-coded hex colours that could move to the tokens.

---

## Testing

Tests are Pest feature tests in `tests/Feature/`. They run against an in-memory SQLite database (see `phpunit.xml`), so they don't touch your local data.

```bash
php artisan test --compact
```

**Status at handover (16 December 2026, `Development` at `583d4eb`): 216 tests, 210 passing, 6 failing.** The failures are listed under known issues. All of them are tests that no longer match deliberate code changes; none points to a crash.

Covered: auth, donation flow, monthly donations, streaks, Fishdex, newsletter, FAQ page, support tickets, archiving, every admin section, profile and settings pages, the home page and the demo seeder. Not yet covered: donation history and PDF receipts.

When you change behaviour, add or update a test and run it. Run `vendor/bin/pint --dirty` before you commit PHP changes.

---

## Git workflow

- `main` is the stable branch. `Development` is the integration branch, and the most complete version of the app.
- Feature work happens on `feature/<name>` or `feature/story-<number>` branches (story numbers refer to the user stories in the team's backlog), merged into `Development` through pull requests.
- There are many remote feature branches, and most are already merged. Before starting work, check which ones still hold unmerged work: `git branch -r --no-merged origin/Development`.
- The branch `faeture/confirm-mail` is spelled wrong; it is not under `feature/`.

---

## Known issues and open work

### Failing tests

All six are tests that still describe older behaviour:

1. `DonateControllerTest` – *emails the terms to the donor after the first monthly payment*: expects the removed `MonthlyDonationStarted` mail. Payment now sends `DonationConfirmed`.
2. `DonateControllerTest` – *does not email subscription terms for a one-time donation*: expects no mail, but `DonationConfirmed` is now sent for one-off donations too (commit `78f2cb6`).
3. `MonthlyDonationControllerTest` – *cancels a monthly donation and emails the donor a confirmation*: expects the removed `MonthlyDonationStopped` mail. **Stopping a monthly donation currently sends no mail at all.** Decide whether that is intended; if not, add a mail back.
4. `HomePageTest` – *shows an employee quote from the database*: expects the text "Sofia, CleanSea employee", but the view now shows "- Sofia".
5. `ProfileTest` – *profile information can be updated*: the test does not send `surname`, which `ProfileUpdateRequest` now requires.
6. `ProfileTest` – *email verification status is unchanged when the email address is unchanged*: same cause as 5.

### Code to clean up

- **Fishdex images:** seeded fish are stored as `images/fishdex/...` but loaded from `storage/`, while the files are in `public/images/fishdex`. Either load seeded fish from `public/` and only uploads from `storage/`, or have the seeder copy the GIFs into the storage disk.
- **Logic in the routes file:** `/account` and `/faq` are closures in `routes/web.php`, and `/account` queries `DB::table('donations')` directly. Move them to controllers and use the `Donate` model.
- **Hard-coded impact factor:** `/ 100 * 53.1` on the account page turns donated euros into an impact figure. Put this number in one place (e.g. `config/donations.php`) and reuse it in `DonateController`.
- **Unused methods:** `DonationHistoryController` and `MonthlyDonationController` contain empty resource methods (`create`, `store`, `show`, `destroy`) with no routes.
- `/dashboard` is a Breeze leftover and probably unused (admins use `/admin`).
- `APP_NAME` is still `Laravel`, and `config/donations.php` contains placeholder organisation details (KvK `00000000`).
- The seeded admin account has a weak, publicly known password.

### Features not built yet

- A real payment provider (payment is mocked).
- Actually charging monthly donations on `next_payment`.
- Sending newsletters to subscribers, and an unsubscribe link in that mail.
- Managing admin rights from the dashboard.
- Tests for donation history and PDF receipts.

---

## AI tooling in this repo

The project includes configuration for AI coding assistants. You can use it or ignore it:

- `CLAUDE.md` / `AGENTS.md` – project rules for AI agents (Laravel Boost guidelines: conventions, testing, Pint).
- `.mcp.json`, `boost.json` – the Laravel Boost MCP server (`laravel/boost`, dev dependency), which gives agents database schema access, docs search and log reading.
- `.claude/`, `.junie/` – editor-specific agent settings.

The conventions in `CLAUDE.md` apply to people too: follow the style of the existing code, write a test for behaviour changes, and run Pint before you commit.
