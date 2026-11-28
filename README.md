# Lost and Found

<p align="center">
  <img src="docs/workflow.svg" width="100%"
       alt="How Lost and Found works: the finder posts a found phone with a photo, place and date; the app blocks spam and repeat posts and matches it with lost reports; the owner gets a match alert and claims it with proof; an admin approves and emails a QR code valid for 7 days; at the counter the admin scans the QR code and hands the phone back; the finder earns 15 points to swap for rewards">
</p>

The diagram runs on an 18-second loop. A found phone travels through three
lanes (the finder, the app and admin team, and the owner), and each step
lights up as it happens. The status row underneath fills in as the item moves
from reported to rewarded. For a 3D step-by-step walkthrough, open
[`docs/workflow.html`](docs/workflow.html) in a browser from a clone. GitHub
shows that file as source, and the page loads three.js from unpkg, so it needs
an internet connection.

A web app built with Laravel 12 for reporting, searching and claiming lost and found items. It has a user portal, an admin panel, an AI chatbot (Google Gemini) that can hand users over to a live admin chat, and a points-based reward system.

## Features

**Users**
- Report lost or found items with a photo. Duplicate posts are blocked, and new items are matched against existing ones so the right people get notified.
- Search with suggestions, advanced filters, saved bookmarks and export.
- Claim an item. Each claim gets a verification code / QR code that an admin checks before handover.
- Earn points and redeem them for reward items.
- File complaints and appeal blocks.
- Chat with the AI assistant, which escalates to a live admin chat when needed.
- Log in with an emailed OTP. Reset passwords with security questions.
- Notifications, including emergency broadcasts from admins.

**Admins** (`/admin/login`)
- Dashboard with stats, recent activity and audit logs (CSV / PDF export).
- Approve or reject items, and verify claims by QR code.
- Blacklist with automatic suspicious-activity detection, evidence uploads and appeals.
- Manage users, admins, rewards, complaints and feedback.
- Live chat: set availability, take sessions, edit escalation triggers, view reports.
- Email (SMTP) settings, with a test-send button.

## Tech stack

| | |
|---|---|
| Backend | PHP 8.2+, Laravel 12 |
| Database | MySQL 8 |
| AI chatbot | Google Gemini API |
| Libraries | dompdf (PDF reports), simple-qrcode, intervention/image, spatie/laravel-activitylog |
| Frontend | Blade templates, Bootstrap / Tailwind |

## Getting started

### Prerequisites
- PHP 8.2+ and Composer
- MySQL 8, either from Docker (`docker-compose.yml` is included) or from XAMPP
- Node.js (optional, see the note under step 4)

### 1. Clone and install

```bash
git clone <repo-url> lostandfound
cd lostandfound
composer install
cp .env.example .env
php artisan key:generate
```

### 2. Start the database

**Docker:**
```bash
docker compose up -d
```
This starts MySQL 8 on port `3306` with database `lostandfound`, user `laravel` and password `secret` (root password: `root`).

**XAMPP:** start MySQL in the XAMPP control panel and create a database called `lostandfound`.

Then put the connection details in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=lostandfound
DB_USERNAME=laravel     # "root" on XAMPP
DB_PASSWORD=secret      # empty on XAMPP
```

### 3. Configure services in `.env`

```env
# AI chatbot
GEMINI_API_KEY=your-key-here
GEMINI_MODEL=gemini-1.5-flash

# Email: login OTPs, email verification and reward verification are sent by mail
MAIL_MAILER=smtp        # use "log" to write emails to storage/logs/laravel.log instead
MAIL_HOST=
MAIL_PORT=
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_FROM_ADDRESS=
```

### 4. Migrate, seed and run

```bash
php artisan migrate
php artisan db:seed
php artisan serve
```

Open http://127.0.0.1:8000.

> `npm install && npm run build` is not needed to run the app. The pages load their CSS and JS directly, and only the unused `welcome.blade.php` view loads Vite assets.

## Seeded accounts (local only)

Change these before deploying anywhere public.

| Role | Email | Password |
|---|---|---|
| Admin | `admin@gmail.com` | `admin123` |
| Admin | `system@gmail.com` | `admin123` |
| User | `john@example.com`, `jane@example.com`, `ahmad@example.com`, `siti@example.com` | `password123` |

When `APP_ENV=local`, the user and admin login pages show a **Dev Mode Quick Login** that skips the OTP and the password. This route only exists in the local environment.

## Maintenance commands

```bash
php artisan otp:cleanup                   # delete expired OTPs
php artisan auth:cleanup-login-attempts   # delete old login attempts
php artisan blacklist:cleanup             # delete expired blacklist entries
php artisan rewards:cleanup-expired       # delete expired reward claims
php artisan bookmarks:fix-urls            # repair saved search bookmark URLs
php artisan system:maintenance            # general maintenance
```

## Tests

```bash
composer test
```

## Project layout

```
app/Http/Controllers/        User-facing controllers
app/Http/Controllers/Admin/  Admin panel controllers
app/Services/                Gemini chatbot, item matching, blacklist, claims, live chat, notifications
app/Console/Commands/        Maintenance commands
database/seeders/            Admin, user, item and reward seed data
resources/views/             Blade templates
routes/web.php               All web routes
```

## Developer handbook (start here)

New to this codebase, or preparing to explain it? Read the handbook. It comes in two editions with the same content:

- **[`docs/handbook/handbook.pdf`](docs/handbook/handbook.pdf).** Opens directly on GitHub. Use this to read online.
- **[`docs/handbook/handbook.html`](docs/handbook/handbook.html).** One self-contained page with a searchable table of contents and collapsible sections. Download it, or clone the repository, and open it in any browser; it works offline. GitHub shows `.html` files as source code, so use the PDF when browsing on GitHub.

It covers:

- the architecture and how a request flows through the app
- eight end-to-end flows, including how the claim QR code is generated and verified
- every file in the repository, explained
- known defects, ranked, with fixes
- an interview playbook

The handbook was generated from commit `74fb053`, and its line references point at that version.
