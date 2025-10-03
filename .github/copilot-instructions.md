## Quick orientation for AI coding agents

This Laravel 12 application uses Inertia + Vue 3 (Vite) on the frontend with optional SSR, Laravel Fortify for authentication (2FA enabled), and Pest/phpunit for tests. The purpose of this file is to capture the concrete, discoverable patterns you need to be productive immediately.
This app will be a platform filled with a whatsapp bot to create appointments for a service.

### Big picture

- Backend: Laravel app/ controllers, models, providers. See `app/`, `routes/*.php`, `config/*.php`.
- Frontend: Inertia + Vue pages live under `resources/js/pages/*.vue` and are resolved by `resources/js/app.ts` using `resolvePageComponent`.
- Bundler: Vite configured in `vite.config.ts` (SSR configured via `resources/js/ssr.ts`).
- Auth: Fortify is configured in `config/fortify.php` and bootstrapped in `app/Providers/FortifyServiceProvider.php` (two-factor authentication enabled).

### Database

- First, we need to create a users table for the admins of the platform. This app will not be for customers, the customers can only interact via whatsapp.
- Then, we need a table for the different services we will provide.
- We need a branch table for the different branches of the bussines.
- Also we need a table for the agents that will execute the service.
- The mos important table, we will need a appointments table, with the customer whatsapp number provided by the whatsapp bot, the date and time, the branch, the service and the agent that will provide it.
- Finally, we need a payments table to record every payment and realte it to an appointment.
- That's all for the database.
- Also we need to create factories and seeders for this.

### Key files to reference when making changes

- `composer.json` — PHP dependencies, useful scripts (see `dev`, `test`, `dev:ssr`).
- `package.json` — frontend scripts: `dev`, `build`, `build:ssr`, `lint`, `format`.
- `vite.config.ts` — Vite plugins (wayfinder, Tailwind, Vue) and entry points.
- `resources/js/app.ts` — Inertia app bootstrap and page resolution (how pages are named/resolved).
- `routes/web.php`, `routes/auth.php`, `routes/settings.php` — primary route registration patterns.
- `app/Providers/FortifyServiceProvider.php` and `config/fortify.php` — Fortify views and rate-limiters.
- `phpunit.xml` and `tests/Pest.php` — test environment: in-memory SQLite, Pest setup.

### Run / build / test workflows (explicit)

- Full dev (recommended): composer script `composer dev` — runs PHP server, queue listener, pail (log tailing), and `npm run dev` concurrently.
- Frontend only: `npm run dev` (vite dev server).
- Backend only: `php artisan serve`.
- SSR build / dev: `npm run build:ssr` and `composer dev:ssr` which kicks off server + inertia:ssr runner.
- Tests: `composer test` or `php artisan test` (phpunit.xml uses in-memory sqlite and `QUEUE_CONNECTION=sync`).
- Lint/format: `npm run lint`, `npm run format`, and PHP Pint is available (`vendor/bin/pint`) via composer dev dependencies.

### Tests and environment details agents must respect

- `phpunit.xml` sets env overrides important for tests: DB_CONNECTION=sqlite and DB_DATABASE=:memory:; MAIL_MAILER=array; QUEUE_CONNECTION=sync. Use these when writing or running tests.
- Tests follow Pest conventions; shared helpers live in `tests/Pest.php` and `tests/TestCase.php`.

### Project-specific conventions

- Inertia pages are referenced by name in server code: e.g. `Inertia::render('Dashboard')` corresponds to `resources/js/pages/Dashboard.vue`.
- Route grouping: authentication routes are in `routes/auth.php`; add new auth controllers there to follow convention.
- Two-factor auth is enabled in Fortify features; expect TwoFactor-related views under `resources/js/pages/auth` and Fortify handlers in `app/Providers`.
- Use PSR-4 `App\` namespace; models under `app/Models`, factories under `database/factories`.

### Integrations & external dependencies to be careful with

- Google API (`google/apiclient`) and Guzzle (`guzzlehttp/guzzle`) are present — prefer using existing service classes if they exist.
- `laravel-vite-plugin-wayfinder` is used for form helpers and class variants; check `vite.config.ts` and `resources/js/composables` for helper usage.
- Queue work is expected in local dev (`php artisan queue:listen --tries=1`) and tests use sync queue.

### How to modify safely (practical rules)

- When adding a new Inertia page, add `resources/js/pages/MyPage.vue` and return it from the controller or route: `return Inertia::render('MyPage')`.
- When changing front-end imports, update `resources/js/app.ts` if page resolution changes; Vite entry is `resources/js/app.ts`.
- Migrations and seeds: place migrations in `database/migrations`, factories in `database/factories`, seeders in `database/seeders` (project already seeds users).

### Quick examples (path pointers)

- Auth flow endpoints: `routes/auth.php` and controllers in `app/Http/Controllers/Auth/` (register/login/password reset).
- Inertia bootstrap: `resources/js/app.ts` and page resolution via `resolvePageComponent('./pages/${name}.vue', import.meta.glob('./pages/**/*.vue'))`.

If anything here is unclear or you'd like more detail (example PRs, a short checklist for changes touching auth/SSO/queues, or a developer quickstart), tell me which area to expand and I'll iterate.
