# Blog

A modern, responsive multi-language blog application built with Laravel 13, Blade, Tailwind CSS 4, and Vite 8. It includes a public blog feed, comments, likes, contact form, and a complete admin dashboard.

## Features

### Public site
- Paginated feed of published posts with featured images, media badges, publish dates, like counts, and comment counts
- Full post page with optional image, local video player, or YouTube/Vimeo embed
- Toggle like for logged-in users (by user) or guests (by IP address)
- Comments for both logged-in users and guests (name required for guests), rate limited to 10 per minute
- Contact form with validation, honeypot spam protection, and rate limiting
- Dark/light theme toggle with persisted preference
- English and Hindi language support with a header language switcher

### Admin dashboard (`/admin`)
- Overview statistics: total posts, comments, likes, and unread messages
- Full post management with draft/publish toggles
- Featured image upload (JPG, JPEG, PNG, WEBP, GIF; max 5MB)
- Local video upload (MP4, WEBM, OGG; max 50MB) or external YouTube/Vimeo URL
- Automatic unique slug generation, media replacement/removal, and file cleanup on deletion
- Comment moderation and deletion
- Contact message inbox with mark-as-read and delete actions

## Tech Stack

- **Backend:** PHP 8.3+, Laravel 13
- **Frontend:** Blade, Tailwind CSS 4, Vite 8, vanilla JavaScript
- **Database:** MySQL (SQLite `:memory:` for tests)
- **Testing:** PHPUnit
- **Formatting:** Laravel Pint

## Requirements

- PHP 8.3 or newer with `pdo_mysql`, `fileinfo`, and `gd` extensions
- Composer
- Node.js and npm
- MySQL (XAMPP MySQL works)

## Installation

1. Create the MySQL database:

   ```sql
   CREATE DATABASE laravel_blog CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

2. Configure `.env`:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=laravel_blog
   DB_USERNAME=root
   DB_PASSWORD=
   ```

3. Install dependencies, migrate, seed, and build assets:

   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   php artisan migrate --seed
   npm install
   npm run build
   php artisan storage:link
   ```

   Or use the bundled setup script after creating the database:

   ```bash
   composer setup
   php artisan storage:link
   ```

### Windows / XAMPP note

If `php` or `composer` is not on your PATH, prepend the XAMPP directories in PowerShell:

```powershell
$env:Path = 'C:\xampp1\php;C:\ProgramData\ComposerSetup\bin;' + $env:Path
```

## Running the Application

Start all development processes (web server, queue listener, Vite):

```bash
composer dev
```

Or run services separately:

```bash
php artisan serve
npm run dev
```

Visit `http://localhost:8000`.

### Default Admin Account

After seeding:

- **Email:** `admin@example.com`
- **Password:** `password`

Log in at `/login` to access the admin dashboard at `/admin/dashboard`.

## Testing & Code Quality

Run the full test suite:

```bash
php artisan test
```

Run a single test file or filter:

```bash
php artisan test tests/Feature/BlogApplicationTest.php
php artisan test --filter=language
```

Format PHP code:

```bash
vendor/bin/pint
```

Tests use SQLite in-memory and require no external services.

## Routes Overview

| Method | URI | Description |
| --- | --- | --- |
| GET | `/` | Public blog feed |
| GET | `/blog/{post:slug}` | Post detail page |
| POST | `/blog/{post:slug}/like` | Toggle like |
| POST | `/blog/{post:slug}/comments` | Submit comment |
| GET / POST | `/contact` | Contact form |
| GET | `/language/{locale}` | Switch language (`en` / `hi`) |
| GET / POST | `/login` | Admin/user login |
| POST | `/logout` | Log out |
| GET | `/admin/dashboard` | Admin overview |
| Resource | `/admin/posts` | Manage posts |
| GET / DELETE | `/admin/comments` | Moderate comments |
| GET / PATCH / DELETE | `/admin/messages` | Manage contact messages |

## Project Structure

- `app/Http/Controllers/BlogController.php` — public blog, likes, comments
- `app/Http/Controllers/ContactController.php` — contact form
- `app/Http/Controllers/AuthController.php` — login/logout
- `app/Http/Controllers/Admin/` — dashboard, posts, comments, messages
- `app/Http/Middleware/EnsureUserIsAdmin.php` — admin access control
- `app/Http/Middleware/SetLocale.php` — English/Hindi locale middleware
- `app/Http/Requests/` — form validation requests
- `app/Models/` — `Post`, `Comment`, `Like`, `ContactMessage`, `User`
- `lang/en/ui.php`, `lang/hi/ui.php` — UI translations
- `resources/views/` — Blade layouts, public pages, auth, and admin views
- `resources/css/app.css`, `resources/js/app.js` — Tailwind theme and interactions
- `database/migrations/`, `database/seeders/` — schema and admin seed
- `tests/Feature/BlogApplicationTest.php` — feature test coverage

## Media Storage

Uploaded images and videos are stored on the `public` disk:

- Images: `storage/app/public/posts/images`
- Videos: `storage/app/public/posts/videos`

Run `php artisan storage:link` so files are accessible under `/storage/...`. Replacing, removing, or deleting a post removes its old media files automatically.

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
