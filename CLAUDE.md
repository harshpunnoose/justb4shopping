# JustB4Shopping

Price comparison, coupons and deals site (www.justb4shopping.com) with affiliate redirects, India first and built multi-country from day one (`/in/`, `/sg/` ... subdirectories; the root `/` is a global country chooser). Full rewrite of an old CodeIgniter site. Solo developer (Harsh) building with Claude Code, one task per session.

Read first: `docs/SPEC.md` (what and why), `docs/COUNTRIES.md` (country URLs, detection, SEO rules), `docs/TASKS.md` (task order and status), `docs/PROGRESS.md` (what is done). The prompt for each task is in `docs/tasks/T-xx-*.md`.

## Stack

Laravel 12 (PHP 8.3+), Blade + Livewire 3 + Alpine + Tailwind 4 for the public site, Filament 4 admin, MySQL 8.4 LTS (InnoDB, utf8mb4), Meilisearch via Scout (also the vector store for similar products), Redis + Horizon, Claude Haiku 5.5 via the Anthropic PHP SDK (Batch API) for site AI. Local dev with Sail. Deploy with Coolify on a Mumbai VPS behind Cloudflare.

## Rules

- Business logic in single-purpose `final` classes under `app/Actions`; controllers, Livewire components and Filament resources stay thin. The web, admin and later `/api/v1` share the same Actions.
- Database is MySQL 8.4 (utf8mb4_unicode_ci, strict mode). Use `json` columns, generated columns instead of partial indexes, a UNIQUE index behind every upsert, `dateTime` for far-future dates. Search, synonyms and similar-product vectors live in Meilisearch, never in SQL `LIKE` queries.
- Public UI follows `docs/DESIGN.md` (colours, type, components, page layouts, SEO and Core Web Vitals rules). Admin is Filament with the theme described there.
- Every public page lives under `/{country}/` (see `docs/COUNTRIES.md`). Build links with `route()` (URL defaults fill the country), never hard-code `/in/`. Country-scoped models use the `BelongsToCountry` scope; jobs and admin pass the country explicitly. Cache keys include the country.
- Money as integer minor units (paise for INR) plus a currency code, formatted with `Money::format()` for the current country. Store times in UTC, show in the country's timezone (Asia/Kolkata for India). India's locale is en_IN.
- Never redirect crawlers by location. Only the root `/` redirects, only humans, 302, remembered in the `jb_country` cookie. Country pages are self-canonical with hreflang.
- Every outbound store link goes through `/go/` (never a raw affiliate URL in a page), `rel="sponsored nofollow"`.
- Never call the AI on a page view: generate in jobs, store, refresh on change.
- Every feature gets Pest tests. Keep `composer test`, `composer lint` and `composer analyse` green. No `dd()`/`dump()`.
- No secrets in code, commits or prompts. Use `.env` (local) and Coolify secrets (server); refer to keys by variable name.
- Phase 2 features register with the admin control center (feature switch, settings group, templates, approval queue); see `docs/control-center.md` once T-44 exists.
- Follow standard Laravel folder conventions.

## Task workflow

- One branch and one pull request per task: `task/T-xx-short-name`. GitHub Actions must pass before merge.
- Commit messages start with the task id, for example `T-07 Filament admin with 2FA`.
- When a task is finished, append one line to `docs/PROGRESS.md` (`T-xx · date · what was done · notes`) and set its status in `docs/TASKS.md`.
- Resuming a task: read `docs/PROGRESS.md` and `git log -5` first.

## Commands

- `composer test`: Pest (unit, feature and arch suites). Tests use the MySQL `testing` database, so run them inside Sail (`./vendor/bin/sail test`) or with MySQL reachable.
- `composer lint`: Pint with the Laravel preset (`composer lint -- --test` only checks, as CI does).
- `composer analyse`: Larastan at level 6 (`phpstan.neon`).
- `./vendor/bin/sail up -d` / `./vendor/bin/sail down`: start or stop MySQL 8.4, Redis, Meilisearch and Mailpit (see README "Local setup").
- `npm run dev` / `npm run build`: Vite.
- After each task, append one line to `docs/PROGRESS.md`.
- CI (`.github/workflows/ci.yml`) runs lint, analyse, tests (MySQL 8.4 and Redis services) and the front-end build on every push and pull request.
- Arch tests (`tests/Arch/ArchTest.php`) fail the build on `dd`/`dump`/`var_dump`, non-final Actions, or the `DB` facade in controllers.

===

<laravel-boost-guidelines>
=== foundation rules ===

# Laravel Boost Guidelines

## Foundational Context

This application is a Laravel application running on PHP 8.3. Always use the APIs that match the installed major version of each package — do not assume a version.

Before relying on a package's API, confirm its installed version:
- PHP packages: run `composer show --direct` to list direct dependencies with versions, or `composer show <vendor/package>` for a single package.
- JS packages: check `package.json` for the installed versions.

## Conventions

- You must follow all existing code conventions used in this application. When creating or editing a file, check sibling files for the correct structure, approach, and naming.
- Use descriptive names for variables and methods. For example, `isRegisteredForDiscounts`, not `discount()`.
- Check for existing components to reuse before writing a new one.

## Verification Scripts

- Do not create verification scripts or tinker when tests cover that functionality and prove they work. Unit and feature tests are more important.

## Application Structure & Architecture

- Stick to existing directory structure; don't create new base folders without approval.
- Do not change the application's dependencies without approval.

## Frontend Bundling

- If a frontend change doesn't show in the UI or you get a "Unable to locate file in Vite manifest" error, run `npm run build` or ask the user to run `npm run dev` or `composer run dev`.

## Documentation Files

- You must only create documentation files if explicitly requested by the user.

=== boost rules ===

# Laravel Boost

## Tools

- Laravel Boost is an MCP server with tools designed specifically for this application. Prefer Boost tools over manual alternatives like shell commands or file reads.
- Use `database-query` to run read-only queries against the database instead of writing raw SQL in tinker.
- Use `database-schema` to inspect table structure before writing migrations or models.
- Use `get-absolute-url` to resolve the correct scheme, domain, and port for project URLs. Always use this before sharing a URL with the user.
- Use `browser-logs` to read browser logs, errors, and exceptions. Only recent logs are useful, ignore old entries.

## Searching Documentation (IMPORTANT)

- Use `search-docs` before changes that depend on Laravel ecosystem APIs, behavior, configuration, or version-specific syntax. Skip it for copy-only edits and other changes where package documentation is irrelevant. Reuse sufficient results already in context instead of searching again.
- Pass a `packages` array to scope results when you know which packages are relevant.
- Use multiple broad, topic-based queries: `['rate limiting', 'routing rate limiting', 'routing']`. Expect the most relevant results first.
- Do not add package names to queries because package info is already shared. Use `test resource table`, not `filament 4 test resource table`.

### Search Syntax

1. Use words for auto-stemmed AND logic: `rate limit` matches both "rate" AND "limit".
2. Use `"quoted phrases"` for exact position matching: `"infinite scroll"` requires adjacent words in order.
3. Combine words and phrases for mixed queries: `middleware "rate limit"`.
4. Use multiple queries for OR logic: `queries=["authentication", "middleware"]`.

## Project Rules

- This project contains committed, area-grouped rules in `.ai/rules` when that directory exists, including path-scoped framework guidelines under `.ai/rules/boost`. Before you enter plan mode or create/edit any file, you MUST first: open @.ai/rules/index.md (it maps file globs to rule files), read every rule file whose globs cover the path(s) in scope, and run `grep -rin 'keyword' .ai/rules` to catch what a path match alone misses. Do not write code until you have read and are following every matching rule. If `.ai/rules` does not exist, continue without it.

## Artisan

- Run Artisan commands directly via the command line (e.g., `php artisan route:list`). Use `php artisan list` to discover available commands and `php artisan [command] --help` to check parameters.
- Inspect routes with `php artisan route:list`. Filter with: `--method=GET`, `--name=users`, `--path=api`, `--except-vendor`, `--only-vendor`.
- Read configuration values using dot notation: `php artisan config:show app.name`, `php artisan config:show database.default`. Or read config files directly from the `config/` directory.

## Tinker

- Execute PHP in app context for debugging and testing code. Do not create models without user approval, prefer tests with factories instead. Prefer existing Artisan commands over custom tinker code.
- Always use single quotes to prevent shell expansion: `php artisan tinker --execute 'Your::code();'`
  - Double quotes for PHP strings inside: `php artisan tinker --execute 'User::where("active", true)->count();'`

=== php rules ===

# PHP

- Always use curly braces for control structures, even for single-line bodies.
- Use PHP 8 constructor property promotion: `public function __construct(public GitHub $github) { }`. Do not leave empty zero-parameter `__construct()` methods unless the constructor is private.
- Use explicit return type declarations and type hints for all method parameters: `function isAccessible(User $user, ?string $path = null): bool`
- Use TitleCase for Enum keys: `FavoritePerson`, `BestLake`, `Monthly`.
- Prefer PHPDoc blocks over inline comments. Only add inline comments for exceptionally complex logic.
- Use array shape type definitions in PHPDoc blocks.

=== deployments rules ===

# Deployment

- Laravel can be deployed using [Laravel Cloud](https://cloud.laravel.com/), which is the fastest way to deploy and scale production Laravel applications.

=== tests rules ===

# Test Enforcement

- Add or update tests for behavior and logic changes when a test provides meaningful regression coverage.
- Pure copy, styling, and layout-only changes do not require new or updated tests.
- When test coverage applies, run the affected tests and ensure they pass.
- Test the changed behavior and its important failure modes, but do not add tests beyond them.
- Read the `testing-best-practices` skill before writing tests.

=== laravel/core rules ===

# Do Things the Laravel Way

- Use `php artisan make:` commands to create new files (i.e. migrations, controllers, models, etc.). You can list available Artisan commands using `php artisan list` and check their parameters with `php artisan [command] --help`.
- If you're creating a generic PHP class, use `php artisan make:class`.
- Pass `--no-interaction` to all Artisan commands to ensure they work without user input. You should also pass the correct `--options` to ensure correct behavior.

### Model Creation

- When creating new models, create useful factories and seeders for them too. Ask the user if they need any other things, using `php artisan make:model --help` to check the available options.

## APIs & Eloquent Resources

- For APIs, default to using Eloquent API Resources and API versioning unless existing API routes do not, then you should follow existing application convention.

## URL Generation

- When generating links to other pages, prefer named routes and the `route()` function.

## Testing

- When creating models for tests, use the factories for the models. Check if the factory has custom states that can be used before manually setting up the model.
- Faker: Use methods such as `$this->faker->word()` or `fake()->randomDigit()`. Follow existing conventions whether to use `$this->faker` or `fake()`.
- When creating tests, make use of `php artisan make:test [options] {name}` to create a feature test, and pass `--unit` to create a unit test. Most tests should be feature tests.

=== laravel/v12 rules ===

# Laravel 12

- CRITICAL: ALWAYS use `search-docs` tool for version-specific Laravel documentation and updated code examples.
- This project uses the streamlined Laravel 11+ structure: register middleware, exceptions, and routing in `bootstrap/app.php` and service providers in `bootstrap/providers.php`. There is no `app/Http/Kernel.php` or `app/Console/Kernel.php`, and commands in `app/Console/Commands/` auto-register.

## Database

- When modifying a column, the migration must include all of the attributes that were previously defined on the column. Otherwise, they will be dropped and lost.

- Laravel 12 allows limiting eagerly loaded records natively, without external packages: `$query->latest()->limit(10);`.

### Models

- Casts can and likely should be set in a `casts()` method on a model rather than the `$casts` property. Follow existing conventions from other models.

=== pint/core rules ===

# Laravel Pint Code Formatter

- If you have modified any PHP files, you must run `vendor/bin/pint --dirty --format agent` before finalizing changes to ensure your code matches the project's expected style.
- Do not run `vendor/bin/pint --test --format agent`, simply run `vendor/bin/pint --format agent` to fix any formatting issues.

=== pest/core rules ===

# Pest

- This project uses Pest. Create tests with `php artisan make:test --pest {name}`.
- Do not include the test suite directory in `{name}`. Use `SomeFeatureTest`, not `Feature/SomeFeatureTest`.
- Read the `testing-best-practices` skill for guidance on coverage, naming, structure, dependency isolation, and review.
- Do not delete tests or test files without approval. They are part of the application.

## Running Tests

- Run the narrowest set of tests that covers the change. Pass a file path or `--filter=testName` to `php artisan test --compact`.
- Rerun a test after each change to it.
- Run `vendor/bin/pest` to call the test runner directly. It accepts the same file path and `--filter=testName` arguments.

</laravel-boost-guidelines>
