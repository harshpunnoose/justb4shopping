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

(T-03 fills these in.) Expected: `composer test`, `composer lint`, `composer analyse`, `./vendor/bin/sail up -d`, `npm run dev`.
