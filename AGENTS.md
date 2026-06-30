# AGENTS.md — Portfolio (Laravel 12 + SQLite + Vite)

## Stack
- **PHP 8.2+ / Laravel 12** — `artisan` CLI everywhere
- **SQLite** — default DB (`database/database.sqlite` already exists)
- **Vite + Tailwind CSS v4** — Vite entry at `resources/css/app.css`, `resources/js/app.js`
- **Blade** — layout `layouts.app` (`@yield('content')`); the portfolio views use **custom CSS** (`public/css/style.css`, `public/js/script.js`), not Tailwind classes
- **Vercel** — deployed via `vercel.json` (PHP runtime `vercel-php@0.7.4`, output dir `public/`)

## Key commands
| Command | What it does |
|---|---|
| `composer setup` | Full first-time setup (composer install → .env → key → migrate → npm install → npm build) |
| `composer dev` | Runs `artisan serve` + `queue:listen` + `pail` + `npm run dev` via `concurrently` |
| `composer test` | Runs `artisan config:clear` then `artisan test` (PHPUnit, not Pest) |
| `npm run build` | Vite production build |
| `npm run dev` | Vite dev server (hot reload) |
| `./vendor/bin/pint` | Laravel code style fixer |

## Architecture
- **Routes** (`routes/web.php`): `GET /` → `ProjectController@home`, `GET /projects` → `ProjectController@index`
- **Controllers** (`app/Http/Controllers/ProjectController.php`): `home()` returns latest 3 projects; `index()` returns all
- **Model** (`App\Models\Project`): fillable: `title, description, image, url, tech_stack`
- **Views**: `home.blade.php` (hero, about, org, education, skills, featured projects, contact), `projects/index.blade.php` (all projects); both extend `layouts.app`
- **DB**: SQLite; migrations: users, cache, jobs, projects; seeder `ProjectSeeder` truncates then inserts 6 projects
- **Static assets**: `public/css/style.css`, `public/js/script.js`, `public/images/`, `public/js/vanilla-tilt.min.js` — not managed by Vite
- **Custom JS features**: particle canvas, cursor trail, scroll progress bar, theme toggle, back-to-top button, vanilla-tilt parallax
- **No CI workflows** exist (no `.github/` directory)

## Testing
- `composer test` runs `artisan config:clear` then `artisan test`
- Tests use SQLite `:memory:` (`phpunit.xml`)
- `RefreshDatabase` is **not** used — tests hitting DB routes need `RefreshDatabase` or migrations run beforehand
- Feature tests at `tests/Feature/`, Unit tests at `tests/Unit/`
- No project factory exists (only `UserFactory`)

## Vercel deployment quirks
- Cache/storage paths forced to `/tmp` (ephemeral)
- `SESSION_DRIVER=cookie` (stateless), `LOG_CHANNEL=stderr`
- Build: `npm install && npm run build`
- PHP entry: `api/index.php`
- Routes rewrite everything except `/build/*`, `/favicon.ico`, `/robots.txt`, `/css/*`, `/js/*`, `/images/*`

## Notes
- `.env` uses `DB_CONNECTION=sqlite` (no MySQL/Postgres needed)
- `SESSION_DRIVER=database`, `CACHE_STORE=database`, `QUEUE_CONNECTION=database` locally
- No auth routes — login/register links in `welcome.blade.php` are unreachable
- `welcome.blade.php` is unused (default Laravel page, no route points to it)
- `php artisan vendor:publish --tag=laravel-assets --ansi --force` runs on `composer update`

## Windows quirks
- `php artisan serve` spawns a foreground process — use `Start-Process` (PowerShell) to run in background, `Stop-Process -Name php` to kill
- `public/hot` (Vite dev indicator) may persist after Vercel deploy; delete it if Vite assets don't load in production
