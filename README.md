# CleanSea

CleanSea is a donation platform for ocean clean-up projects. Visitors can read project updates, browse the FAQ and donate once or monthly. Donors with an account get an account page with their impact and donation streak, a "Fishdex" of fish they unlock by donating, their donation history with PDF receipts, monthly donation management, favourite updates, support tickets and newsletter settings. Administrators manage all content and answer support tickets in an admin dashboard.

---

## Contents

1. [Tech stack](#tech-stack)
2. [Getting started](#getting-started)
3. [Day-to-day commands](#day-to-day-commands)
4. [Features](#features)
5. [Data model](#data-model)
6. [Features not built yet](#features-not-built-yet)
7. [Known edge cases](#known-edge-cases)
8. [Deployment](#deployment)
9. [AI tooling in this repo](#ai-tooling-in-this-repo)
10. [Contributors](#contributors)

---

## Tech stack

| Layer            | Technology                                                                |
| ---------------- | ------------------------------------------------------------------------- |
| Language         | PHP 8.4 (minimum 8.3)                                                     |
| Framework        | [Laravel 13](https://laravel.com/docs/13.x)                               |
| Auth scaffolding | Laravel Breeze (Blade), adapted to a login/register modal                 |
| Frontend         | Blade templates, Alpine.js, Tailwind CSS 3, Font Awesome icons            |
| Build            | Vite 8                                                                    |
| PDF              | `barryvdh/laravel-dompdf` (donation receipts)                             |
| Database         | SQLite by default                                                         |
| Local hosting    | [Laravel Herd](https://herd.laravel.com/docs), at `https://cleansea.test` |

---

## Getting started

### Requirements

- PHP 8.3 or newer and Composer
- Node.js and npm
- [Laravel Herd](https://herd.laravel.com/docs).

### First-time setup

```bash
# Get the code and switch to the development branch
git clone <repo-url> CleanSea
cd CleanSea
git checkout Development
```

```bash
# Install the PHP and JavaScript packages
composer install
npm install
```

```bash
# Create the settings file and give the app its encryption key
cp .env.example .env
php artisan key:generate
```

```bash
# Build the database and fill it with demo content (projects, updates, FAQs, fish, quotes and an admin account)
php artisan migrate --seed
```

```bash
# Make uploaded files reachable at /storage
php artisan storage:link
```

```bash
# The Fishdex loads its fish images from storage, so copy them there
mkdir -p storage/app/public/images
cp -r public/images/fishdex storage/app/public/images/
```

```bash
# Build the CSS and JavaScript
npm run build
```

Two settings in `.env` matter for local development:

- `APP_URL` must match the address you setup for local development.
- `DB_CONNECTION` is `sqlite` by default. Change it if you want to use MySQL instead.

With Herd, link the folder and open `cleansea.test`.

### Admin account

The seeder (`database/seeders/AdminUserSeeder.php`) creates one administrator account. Its login details are in that file.
**They are publicly known, so change the email and password in the seeder before you seed a server that anyone else can reach.**

To make your own account an admin:

1. Register through the site.
2. Set the `admin` column of your user to `true`, for example:

```bash
php artisan tinker --execute 'App\Models\User::where("email", "you@example.com")->update(["admin" => true]);'
```

The admin dashboard is at `/admin`.

---

## Day-to-day commands

| Task                                   | Command                            |
| -------------------------------------- | ---------------------------------- |
| Start the Vite dev server (hot reload) | `npm run dev`                      |
| Reset the database with demo data      | `php artisan migrate:fresh --seed` |

If a page shows `Unable to locate file in Vite manifest`, run `npm run build` or keep `npm run dev` running.

---

## Features

- **Donating** (`/donate`): one-off or monthly donation to a project, with a live impact estimate. Payment is mocked. After payment the donor gets a confirmation email.
- **Donating without an account:** one-off donations don't need an account. The donation is saved under the donor's email, and the confirmation email holds a link to create an account that already contains those donations. Monthly donations need an account.
- **Account page** (`/account`): impact, donation streak, donation history with PDF receipts, and managing monthly donations (change amount, pause, stop).
- **Fishdex** (`/account/fishdex`): fish that donors unlock by donating. Up to three can be shown as badges on the profile.
- **CleanSea** (`/account` & `/`): display on the index and profile pages where you can see the fish you collected through the FishDex swim around.
- **Project updates** (`/updates`): news per project, with search. Logged-in users can save favourites.
- **FAQ** (`/faq`) and **support tickets** (`/tickets`): users ask questions, admins reply from the dashboard and the user gets an email.
- **Newsletter:** sign-up in the footer and in the privacy settings. Subscribers are only collected; nothing is sent yet.
- **Admin dashboard** (`/admin`): manage projects, updates, FAQs, fish, employee quotes and support tickets. Updates, FAQs and quotes can be archived to hide them from visitors.

---

## Data model

![Entity relationship diagram of the CleanSea database](database/erd.jpg)

- `users`: accounts, including admins and accounts for donors who haven't created an account yet (`guest`).
- `donations` (model `Donate`): one row per donation. Amounts are stored in cents. Business donations also store the company name, KvK number and/or VAT number.
- `projects` and `articles`: clean-up projects and their updates.
- `fish` and `fish_users`: the Fishdex and which user collected which fish.
- `faqs`, `quotes`, `support_tickets`, `support_ticket_replies`, `newsletter_subscribers`: the remaining content.

---

## Features not built yet

- Different payment options.
- A real payment provider (payment is mocked).
- Changing date for monthly billing.
- Actually charging monthly donations on their next payment date.
- Sending newsletters to subscribers, and an unsubscribe link in that mail.
- Managing admin rights from the dashboard.

---

## Known edge cases

These situations are rare, but not handled yet:

- **Donating in USD:** the currency is not saved with the donation, so $10 counts as €10 in the totals and for unlocking fish.
- **A project is completed while a donor is paying:** the project status is checked when the donor confirms their details, but not again at payment, so the donation still goes through.
- **Moving a monthly donation to a completed project:** the edit page also offers and accepts projects that have already reached their goal.
- **Newsletter subscribers from before the Rainbowfish was linked to the newsletter:** they don't get the fish right away, but only the next time fish are awarded, for example after their next donation.

---

## Deployment

These steps assume a server that already runs PHP, Composer, Node.js and a web server.

### First deployment

1. Get the code and install the packages:

```bash
git clone <repo-url> cleansea
cd cleansea
composer install
npm install
npm run build
```

2. Create the settings file and the encryption key:

```bash
cp .env.example .env
php artisan key:generate
```

3. Change these settings in `.env`:
   - `APP_ENV=production` and `APP_DEBUG=false`
   - `APP_URL`: the address of the live site
   - `MAIL_*`: the details of your mail server. By default, emails are only written to the log.

4. Change the admin login in `database/seeders/AdminUserSeeder.php`. Then fill the database and make the images reachable:

```bash
php artisan migrate --seed
```

The first time you run this command, Laravel asks if you are sure you want to run it in production. It then says that the SQLite database does not exist and asks if you want to create it. Answer **yes** to both questions.

```bash
php artisan storage:link
```

5. Point the web server to the `public` folder, and make sure it can write to `storage` and `database`.

### Deploying an update

Run this in the project folder on the server:

```bash
git pull
composer install
npm install
npm run build
php artisan migrate --force
```

Did the fish or their images change? Then also run:

```bash
php artisan db:seed --class=FishSeeder --force
```

---

## AI tooling in this repo

The project includes configuration for AI coding assistants. You can use it or ignore it:

- `CLAUDE.md` / `AGENTS.md` – project rules for AI agents (Laravel Boost guidelines: conventions, testing, Pint).
- `.mcp.json`, `boost.json` – the Laravel Boost MCP server (`laravel/boost`, dev dependency), which gives agents database schema access, docs search and log reading.
- `.claude/`, `.junie/` – editor-specific agent settings.

The conventions in `CLAUDE.md` apply to people too: follow the style of the existing code.

---

## Contributors

- BHR den Boer
- jilk2
- DianaLeli
- Haru
- Finn van Broekhoven
