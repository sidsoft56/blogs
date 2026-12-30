# AGENTS.md

## Project

- Laravel 13 blog application (PHP `^8.3`, Blade + Tailwind 4 + Vite 8). All routes are in `routes/web.php`; there is no `routes/api.php` or Breeze/Inertia/Livewire. Auth is custom (`AuthController`): login/logout only, no registration.
- Public routes: `/` feed, `/blog/{post:slug}` post page, `POST` like/comments (comments throttled `10,1`), `/contact` GET/POST (throttled `5,1`, honeypot field `website`).
- Admin routes: `/admin/*` uses `auth` + `admin` middleware; alias `admin` -> `App\Http\Middleware\EnsureUserIsAdmin` is registered in `bootstrap/app.php`. Admin pages live in `app/Http/Controllers/Admin/` and `resources/views/admin/`.
- Models: `Post` (slug auto-generated/kept unique in `booted()` hooks; route key is `slug`; deleting removes media from the `public` disk), `Comment`, `Like`, `ContactMessage`. Validation is in `app/Http/Requests/`.
- Media is stored on the `public` disk under `posts/images` and `posts/videos`; run `php artisan storage:link` after checkout. `Admin\PostController` deletes replaced/removed files; `Post` deletion cleans up files.
- Admin account is seeded by `AdminUserSeeder` (`admin@example.com` / `password`, `is_admin = true`) and called from `DatabaseSeeder`. Laravel Boost is not installed; don't assume `boost:*` commands.
- Localization: UI strings live in `lang/en/ui.php` and `lang/hi/ui.php`; `SetLocale` middleware reads session `locale`, switched via `/language/{locale}` (`en`/`hi`). Theme uses class-based dark mode (`.dark` on `<html>`, `localStorage.theme`), toggled in `resources/js/app.js`; Tailwind dark variant is declared in `resources/css/app.css`.

## Local toolchain (Windows / XAMPP)

- `php` and `composer` are not on PATH in a fresh shell. Call `C:\xampp1\php\php.exe` directly or prepend:
  ```powershell
  $env:Path = 'C:\xampp1\php;C:\ProgramData\ComposerSetup\bin;' + $env:Path
  ```
  Composer fails if only `composer.bat` is called without PHP on PATH.
- Local `.env` targets MySQL (`DB_CONNECTION=mysql`, database `laravel_blog`, user `root`, empty password). XAMPP MySQL must be running and the database created before migrating; tests do not use MySQL.
- `config/session.php` hard-codes cookie path `'/'` on purpose: Git Bash/MSYS converts `SESSION_PATH=/` into `C:/Program Files/Git/` in child processes, which makes Symfony throw `The cookie path ... contains invalid characters`. Do not change it back to `env('SESSION_PATH')`.

## Commands

- Setup: `composer setup` (deps, `.env`, key, migrate, npm install, Vite build). Reset + seed local DB: `php artisan migrate:fresh --seed`.
- Dev processes: `composer dev` / `php artisan dev` starts HTTP server, queue listener, and Vite (`dev:list` lists them).
- Tests: `php artisan test` (or `composer test`, which clears config first). Single file: `php artisan test tests/Feature/BlogApplicationTest.php`; filter: `php artisan test --filter=...`. Tests need no external services: `phpunit.xml` forces SQLite `:memory:`, array session/cache, sync queue; upload tests use `Storage::fake('public')`.
- Formatting: `vendor/bin/pint`. No separate static analysis or CI workflow is configured.
- Frontend: `npm run dev` / `npm run build`; inputs are `resources/css/app.css` and `resources/js/app.js`; `.npmrc` sets `ignore-scripts=true`.
