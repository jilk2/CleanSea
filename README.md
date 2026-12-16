# CleanSea

CleanSea is a donation platform for ocean clean-up projects. Visitors can read project updates and donate once or monthly. Logged-in donors get an account page with their impact, a donation streak, a "Fishdex" collection, their donation history (with PDF receipts), monthly donation management and a newsletter subscription.

This README is the handover document for the next development team. It covers how to get the project running, how it is put together, and what is still unfinished.

---

## Contents

1. [Tech stack](#tech-stack)
2. [Getting started](#getting-started)
3. [Day-to-day commands](#day-to-day-commands)
4. [Project structure](#project-structure)
5. [Features and where they live](#features-and-where-they-live)
6. [Data model](#data-model)
7. [Scheduled tasks and mail](#scheduled-tasks-and-mail)
8. [Styling](#styling)
9. [Testing](#testing)
10. [Git workflow](#git-workflow)
11. [Known issues and open work](#known-issues-and-open-work)
12. [AI tooling in this repo](#ai-tooling-in-this-repo)

---

## Tech stack

| Layer | Technology |
|---|---|
| Language | PHP 8.4 (minimum 8.3) |
| Framework | Laravel 13 |
| Auth scaffolding | Laravel Breeze (Blade), adapted to a login/register modal |
| Frontend | Blade templates, Alpine.js, Tailwind CSS 3 (with `@tailwindcss/forms`) |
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

# Installs PHP and JS dependencies, creates .env, generates the app key,
# runs migrations and builds the frontend
composer run setup

# Fill the database with demo projects, articles, donations and fish
php artisan db:seed

# Make uploaded/public images reachable at /storage
php artisan storage:link
```

If `composer run setup` complains about a missing database, create it first with `touch database/database.sqlite` (or `New-Item database/database.sqlite` on Windows) and run the command again.

With Herd, link the folder (`herd link cleansea`) and open `https://cleansea.test`. Without Herd, use `php artisan serve` and change `APP_URL` in `.env` to match.

### Images that are not in Git

Some views load images from `storage/app/public/images`, and that folder is **gitignored**. A fresh clone will show broken images until you copy these in by hand (ask the previous team for the files):

- `storage/app/public/images/bottles.jpg` (account page)
- `storage/app/public/images/fish-question.png` (Fishdex placeholder)
- `storage/app/public/images/profile-placeholder.png` (profile layout)
- `storage/app/public/images/fishdex/*` (fish pictures referenced by `FishSeeder`)

Images under `public/images` (logo, icons) are tracked in Git and work without extra steps.

### Environment

`.env.example` is the template. Settings worth knowing about:

| Key | Default | Notes |
|---|---|---|
| `APP_URL` | `https://cleansea.test` | Must match the URL you browse to. Tests also rely on it. |
| `DB_CONNECTION` | `sqlite` | Switch to MySQL by uncommenting the `DB_*` lines. |
| `MAIL_MAILER` | `log` | Mail is written to `storage/logs/laravel.log`, not sent. |
| `QUEUE_CONNECTION` | `database` | Mail is currently sent synchronously, so no worker is needed yet. |
| `APP_NAME` | `Laravel` | Change to `CleanSea` so it shows correctly in mail and the page title. |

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
| Reset database with demo data | `php artisan migrate:fresh --seed` |
| List routes | `php artisan route:list --except-vendor` |
| Refresh donation streaks by hand | `php artisan app:refresh-donation-streaks` |

If a page shows `Unable to locate file in Vite manifest`, run `npm run build` or keep `npm run dev` running.

---

## Project structure

Only the folders that hold project code are listed; the rest is standard Laravel.

```
app/
  Console/Commands/RefreshDonationStreaks.php   Monthly streak reset (scheduled)
  Http/Controllers/
    HomeController.php                Home page
    DonateController.php              Full donation flow (form → confirm → pay → thank you)
    MonthlyDonationController.php     Edit / pause / stop monthly donations
    DonationHistoryController.php     Donation history + PDF receipts
    ProjectController.php             Project updates (articles), with search
    FishController.php                Fishdex
    NewsletterSubscriptionController  Public newsletter sign-up
    PrivacySettingsController.php     Newsletter opt-in/out in settings
    ProfileController.php             Profile edit/delete (Breeze)
    Auth/                             Breeze auth controllers
  Mail/                               MonthlyDonationStarted, MonthlyDonationStopped
  Models/                             User, Donate, Project, Article, NewsletterSubscriber
database/
  migrations/                         Schema (see Data model)
  seeders/                            DemoContentSeeder, FishSeeder
  factories/                          UserFactory, NewsletterSubscriberFactory
resources/
  views/                              Blade templates (see below)
  css/app.css, js/app.js              Vite entry points
routes/
  web.php                             All app routes
  auth.php                            Breeze auth routes
  console.php                         Schedule definition
tests/Feature/                        Pest feature tests
```

Main view folders:

- `resources/views/account/` – account page, Fishdex, donation history, monthly donations, PDF template
- `resources/views/settings/` – the settings hub (privacy, newsletter)
- `resources/views/updates/` – project update list and detail pages
- `resources/views/components/` – reusable Blade components (`layout`, `settings-layout`, `donate-button`, `donation-summary`, `modal`, …)
- `resources/views/partials/` – navbar, `auth-modal` (login/register popup), donation form pieces
- `resources/views/mail/donations/` – email templates

---

## Features and where they live

### Donating (`DonateController`, `routes/web.php` under `/donate`)

The flow runs over several requests and keeps its state in the **session**:

1. `GET /donate` – choose project, amount and one-off or monthly. `GET /donate/impact` returns a live impact estimate as JSON.
2. `POST /donate` – stores the choice in the session as `pending_donation`. Guests are asked to log in or register first.
3. `GET/POST /donate/confirm` – donor confirms details and accepts the terms (`/donate/terms`). A `Donate` row is saved with status `Pending`; the session gets `pending_payment`.
4. `POST /donate/payment` – **mock payment**. Marks the donation `Fulfilled`, sets `next_payment` for monthly donations, updates the streak, and sends `MonthlyDonationStarted` for monthly donations.
5. `GET /donate/thank-you` – thank-you page built from `completed_donation` in the session.

There is **no real payment provider**. Hooking one up (e.g. Mollie or Stripe) means replacing step 4.

Amounts are stored in **cents**. A monthly donation's next payment is 30 days later; if that lands after the 28th it moves to the 1st of the next month (`Donate::nextPaymentDate`).

### Monthly donations (`MonthlyDonationController`, `/account/donations/monthly`)

Donors can change the amount, pause (`paused_at`) or stop (`stopped_at`) a monthly donation. Stopping sends `MonthlyDonationStopped`. Nothing actually charges the next payment yet: `next_payment` is only stored and shown.

### Donation history and receipts (`DonationHistoryController`)

Lists fulfilled donations, and generates PDF receipts with dompdf, per donation (`/account/donations/pdf/{donation}`) or for a whole year (`/account/donations/pdf/year`).

### Streaks (`User::recordDonationForStreak`, `User::refreshStreak`)

A streak counts consecutive calendar months with at least one donation. An active monthly donation keeps the streak going by itself. The streak is checked when the account page loads, and the scheduled `app:refresh-donation-streaks` command resets streaks of users who missed a month.

### Fishdex (`FishController`, `/account/fishdex`)

A collection of fish a user has unlocked, from the `fish` and `fish_users` tables. Fish come from `FishSeeder`. There is no Eloquent model for fish; the controller uses the query builder.

### Project updates (`ProjectController`, `/updates`)

News articles per project, with search. Content comes from `DemoContentSeeder`; there is no admin interface for managing it yet (a `feature/Admin` branch exists, see [Git workflow](#git-workflow)).

### Newsletter (`NewsletterSubscriber`, `/newsletter`, `/settings/privacy`)

Anyone can sign up via `POST /newsletter` (rate-limited to 10 per minute). Logged-in users can opt in or out under Settings → Privacy. Signing up twice keeps one row, and a sign-up with an email that belongs to an account is linked to that account. **Nothing sends newsletters yet**; this only collects subscribers.

### Accounts and settings

Breeze auth, adjusted so login and register open as a modal (`partials/auth-modal.blade.php`). Profile, password, privacy and account deletion are collected in one settings hub (`components/settings-layout.blade.php`).

---

## Data model

| Table | Model | Purpose |
|---|---|---|
| `users` | `User` | Accounts. Extra columns: `surname`, `streak`, `streak_month`. |
| `donations` | `Donate` | One row per donation. `amount` in cents, `status` (`Pending`/`Fulfilled`), `monthly`, `next_payment`, `paused_at`, `stopped_at`, `terms_accepted_at`, `terms_version`, `confirmation_sent_at`. |
| `projects` | `Project` | Clean-up projects with `target_amount`, `progress`, `region`, `country`, `status`. |
| `articles` | `Article` | Project updates, belong to a project. |
| `images`, `images_articles` | – | Images linked to articles. |
| `fish`, `fish_users` | – | Fishdex fish and which user unlocked which. |
| `newsletter_subscribers` | `NewsletterSubscriber` | Email, optionally linked to a user. |

Note: the model for donations is called `Donate` but its table is `donations`.

---

## Scheduled tasks and mail

`routes/console.php` schedules `app:refresh-donation-streaks` on the 1st of every month at 00:05. Locally you can run it with `php artisan schedule:work`. In production the server needs the standard Laravel cron entry:

```
* * * * * cd /path/to/CleanSea && php artisan schedule:run >> /dev/null 2>&1
```

Mail (`MonthlyDonationStarted`, `MonthlyDonationStopped`) uses the `log` mailer by default. For production, set the `MAIL_*` values in `.env` to a real SMTP server or mail service.

---

## Styling

Colours, fonts and corner radius follow the CleanSea style guide in Figma and are set in `tailwind.config.js`:

| Token | Value | Use |
|---|---|---|
| `ocean` / `ocean-dark` | `#003755` / `#02223E` | Secondary background, navigation buttons |
| `aqua` / `aqua-dark` | `#01CBE1` / `#00B4C7` | Tertiary background, donate buttons |
| `ink` / `ink-muted` | `#170812` / `#4A4453` | Text |
| `mist` | `#F4F4F6` | Page background, text on dark backgrounds |

Fonts are Fira Sans and Fira Mono. Every `rounded-*` class resolves to 5px; only `rounded-full` stays round. Use these tokens instead of hard-coded colours.

---

## Testing

Tests are Pest feature tests in `tests/Feature/` and run against an in-memory SQLite database (see `phpunit.xml`), so they do not touch your local data.

```bash
php artisan test --compact
```

**Status at handover (16 December 2026, branch `feature/Newsletter`): 106 tests, 103 passing, 3 failing.** The failures are listed under known issues below.

Covered: auth, the donation flow, monthly donations, streaks, the newsletter, profile and settings pages, the home page and the demo seeder. Not yet covered: the Fishdex, donation history/PDFs and project updates.

When you change behaviour, add or update a test and run it. Run `vendor/bin/pint --dirty` before you commit PHP changes.

---

## Git workflow

- `main` is the stable branch. `Development` is the integration branch.
- Feature work happens on `feature/<name>` or `feature/story-<number>` branches (story numbers refer to the user stories in the team's backlog), merged through pull requests.
- At handover the current branch is `feature/Newsletter` (newsletter sign-up, latest commit).
- There are many remote feature branches. Before starting work, check which ones are already merged into `Development`/`main` and which still hold unfinished work: `git branch -r --no-merged origin/main`. In particular, `feature/Admin` may contain a start on content management.
- Note the branch `faeture/confirm-mail` is spelled wrong; it is not a feature branch under `feature/`.

---

## Known issues and open work

### Failing tests

1. `AuthenticationTest` – *the login modal opens on the home page when the visitor came from a page that needs an account*: the redirect goes to `/account` instead of the home page.
2. `AuthenticationTest` – *users go to the page that needed an account after logging in*: `/account` sends guests to `/register`, the test expects `/login`. Decide which is intended and fix either the route or the test.
3. `DemoContentSeederTest` – expects 4 projects but finds 16. The seeder was extended to 16 demo projects and still upserts correctly when run twice, so the test is out of date: update the expected counts in `tests/Feature/Database/Seeders/DemoContentSeederTest.php`.

### Code to clean up

- **Duplicate routes:** `account.donations.history` is defined twice in `routes/web.php`; the second one, near the bottom, has **no `auth` middleware**. The same goes for `/account/donations/pdf`. Remove the bottom two routes.
- **Logic in the routes file:** the `/account` route is a closure with database queries. Move it to a controller (e.g. `AccountController`) and use the `Donate` model instead of `DB::table('donations')`.
- **Hard-coded impact factor:** `/ 100 * 53.1` on the account page converts donated euros into an impact figure. Put this number in one place (config or a model constant) and reuse it in `DonateController`.
- **Unused resource methods:** `DonationHistoryController` and `MonthlyDonationController` contain empty `create`, `store`, `show`, `destroy` methods with no routes. Remove them.
- `Project` and `Article` lack return types, PHPDoc and up-to-date `$fillable` lists (e.g. `Article` is missing `summary`, `user_id` and `project_id`).
- `/dashboard` is a Breeze leftover and probably unused.
- `APP_NAME` is still `Laravel`.

### Features not built yet

- Real payment provider (payment is mocked).
- Charging monthly donations on `next_payment`.
- Sending newsletters to subscribers, and an unsubscribe link in the mail.
- An admin interface for projects, articles and fish.
- Tests for the Fishdex, donation history/PDFs and project updates.

---

## AI tooling in this repo

The project includes configuration for AI coding assistants. You can use it or ignore it:

- `CLAUDE.md` / `AGENTS.md` – project rules for AI agents (Laravel Boost guidelines: conventions, testing, Pint).
- `.mcp.json`, `boost.json` – the Laravel Boost MCP server (`laravel/boost`, dev dependency), which gives agents database schema access, docs search and log reading.
- `.claude/`, `.junie/` – editor-specific agent settings.

The conventions in `CLAUDE.md` apply to people too: follow the style of the existing code, write a test for behaviour changes, and run Pint before you commit.
