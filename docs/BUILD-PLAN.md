<!-- Export of https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY on 7 Dec 2026. The online doc is the source; per-task copies are in docs/tasks/. Local changes after export: 7 Dec 2026 country subdirectories (docs/COUNTRIES.md) built into T-06, T-09, T-10, T-12, T-14, T-18, T-22, T-23, T-28 to T-32, T-34, T-35, T-37, T-41, T-44, T-50, T-63, T-65, T-66; the local files now win over the online doc for these. -->
# JustB4Shopping build plan: task-by-task Claude Code prompts

Nov 28, 2026 · @Harsh

## How to use this plan

Run the tasks in number order, one task per fresh Claude Code session, and tick each one off before starting the next. Each task is sized to finish in one session (roughly 30 to 90 minutes of agent work) and ends with a commit and a passing test run.

**Every session follows the same loop:**

1. Open a new Claude Code session in the repo, on `main`, after pulling.
2. Set the model named in the task (`/model sonnet`, `/model opus` or `/model haiku`).
3. Paste the task's prompt. Answer any questions it asks.
4. Run the acceptance check yourself (open the page, click the thing). Only then merge the pull request.
5. If a session runs out of context, start a new one with: `Continue task T-xx. Read docs/PROGRESS.md and git log -5 first.`

**Which model to use (to save tokens):**

| Model | Use for | Rough share of tasks |
| --- | --- | --- |
| Opus 5.5 | Architecture, database schema, money logic (redirect ranking, earnings), security, data migration | 15% |
| Sonnet 5.5 | Default for features: pages, Filament resources, integrations, tests | 70% |
| Haiku 5.5 | Config, copy edits, small fixes, docs, seeders, repeating a pattern already built | 15% |

**Conventions every prompt relies on** (set up in T-03, so prompts stay short):

- `CLAUDE.md` at the repo root holds the stack, coding rules and commands. Claude Code reads it automatically.
- `docs/PROGRESS.md` holds a one-line entry per finished task. Every prompt ends by updating it.
- Business logic lives in `app/Actions/*` classes so the website, admin and the later mobile API share it.
- Every task adds Pest tests and must leave `composer test` and `vendor/bin/pint --test` green.
- One branch and one pull request per task, named `task/T-xx-short-name`. GitHub Actions must pass before merge.
- Never paste real API keys into a prompt. Put them in `.env` (local) or Coolify secrets (server) and tell Claude the variable name.

Source decisions: [tech stack doc](https://claude.ai/artifact/7MoAuJtSEB9iN96BaV9ALz) and [feature list doc](https://claude.ai/artifact/N2BTDQttrQTDHvenUaACKJ).

## What Harsh must do by hand

Claude Code cannot sign up for accounts, pay, or approve affiliate applications, so these are yours. Do the "Before T-01" items this week; the rest only need to be ready by the task that uses them, and affiliate approvals can take 1 to 3 weeks, so apply early.

**Before T-01 (week 1)**

- [ ] Install on your laptop: Git, PHP 8.3+, Composer, Node 22 LTS, Docker Desktop (or Laravel Herd), VS Code, Claude Code CLI.
- [ ] Subscribe to Claude Pro or Max (Max if you run several sessions a day).
- [ ] Create a GitHub account repo `justb4shopping` (private) and tell Claude Code its URL in T-01.
- [ ] Take a full backup of the current CodeIgniter site: files plus a MySQL dump (`.sql`). Keep it on your laptop and in Google Drive. Needed in T-30.

**Before T-04 (server)**

- [ ] Buy the VPS: Hostinger KVM 2 or Contabo (Mumbai or Singapore region), Ubuntu 24.04, 2 to 4 vCPU, 8 GB RAM.
- [ ] Create an SSH key (`ssh-keygen -t ed25519`) and add the public key in the VPS panel.
- [ ] Create a Cloudflare account and move the `justb4shopping.com` nameservers to Cloudflare (do not change the A record to the new server until T-41).
- [ ] Create a Backblaze B2 (or Cloudflare R2) bucket for backups and note the key and secret.

**Before T-07 (admin security)**

- [ ] Install an authenticator app (Google Authenticator, Authy or 1Password) on your phone for admin 2FA.
- [ ] Set up a transactional email sender: Brevo or Amazon SES free tier, verify the domain (SPF, DKIM records in Cloudflare).

**Before T-13 onward (affiliate networks)**

- [ ] Cuelinks: ask support to enable API access; get the API token (campaigns, offers, link conversion, transactions by sub\_id).
- [ ] Admitad: create an OAuth app in the publisher account; get client ID, client secret, base64 header. It is also the only aggregator with XML product feeds.
- [ ] Apply in this order, as in the [source map](https://claude.ai/artifact/6KYu1G3NgPcQ3igrDM1sZ3): 1 vCommission (cards, loans, demat, Myntra, Ajio, MakeMyTrip), 2 Amazon Associates India direct (the Creators API opens only after about 10 sales in 30 days), 3 Flipkart Affiliate direct (affiliate ID plus API token), 4 INRDeals (second coupon feed, food, cab, finance), 5 Travelpayouts (flights and hotels). Note each tracking ID and API key when approved.
- [ ] Later, when the task needs it: EarnKaro (fallback, food and quick commerce, T-52), Agoda Partners (hotels, T-51), Upstox developer app (IPO API, T-55) and demat partner programs for Upstox, Angel One, Groww and Zerodha (T-55), Booking.com Demand API once traffic grows, and Involve Asia, Impact and Awin for the second country (T-66).
- [ ] For each network, note the postback or report URL format if offered (used for earnings import), and whether its terms allow cashback sharing and browser extension traffic (needed for T-61 and T-64).

**Before T-24 (AI)**

- [ ] Create an Anthropic Console account, add billing (start with USD 10), set a monthly spend limit, create an API key named `justb4shopping-prod`.

**Before T-28 to T-29 (SEO)**

- [ ] Verify the domain in Google Search Console and Bing Webmaster Tools (DNS TXT record in Cloudflare).
- [ ] Create a Google Analytics 4 property (or self-host Plausible later) and note the measurement ID.

**Before launch (T-41)**

- [ ] Create an UptimeRobot (or Better Stack) free account for uptime alerts.
- [ ] Create a Sentry free account (Laravel project) and note the DSN.
- [ ] Pick a low-traffic launch window (late night IST) and tell regular partners if needed.

**Before Phase 2 features (only by the task that needs them)**

- [ ] T-48 web push: nothing to buy; Claude Code generates the VAPID keys.
- [ ] T-48 WhatsApp alerts: a Meta Business account, a WhatsApp Business phone number on the WhatsApp Cloud API (or a provider such as Gupshup, Interakt or AiSensy), and approved message templates. Meta charges per message, so set a monthly budget.
- [ ] T-59 channels: create a Telegram channel, create a bot with @BotFather, make the bot an admin of the channel. Create your WhatsApp Channel in the WhatsApp app.
- [ ] T-62 cashback payouts: a RazorpayX Payouts or Cashfree Payouts account for UPI and bank transfers. Ask your CA about TDS and GST on cashback paid to users before you switch cashback on.
- [ ] T-64 extension: a Chrome Web Store developer account (one-time USD 5 fee) and, optionally, a Firefox Add-ons account.
- [ ] T-65 Hindi: one person who reads Hindi well, to check the first round of translations.

**Keep a private secrets list** (a password manager, never the repo or a chat): every key above, the VPS root password, Coolify admin login, database password, B2 keys, 2FA recovery codes.

## Admin control map

Every Phase 2 feature can be switched on or off and tuned from the admin panel, without a deploy. T-44 builds the shared control center first, and each later task plugs into it with its own switch, settings group, templates and queues.

**What T-44 gives every feature:**

- **Feature switch:** off, admins only (preview on the live site), or on; optionally per country. Off hides the feature and pauses its jobs.
- **Settings group:** typed fields with defaults, validation and help text, on one Filament settings page per feature.
- **Message templates:** email, WhatsApp, Telegram and push text with `{{variables}}`, a live preview and a test send.
- **Approval inbox:** one Filament page with a tab per queue (coupon reports, reviews, cashback claims, withdrawals, AI drafts, channel posts, translations).
- **Schedules:** start and end dates for campaigns, and a pause button on every scheduled job.
- **Kill switch:** one button pauses all outbound messages and channel posts at once.
- **Audit log:** every change to a switch, setting, rate or template is logged with before and after values (T-08).

| Feature | Task | Admin screens | What you control |
| --- | --- | --- | --- |
| Control center | T-44 | Feature switches, Settings, Templates, Approval inbox, Job schedule | Every switch, every setting, the kill switch, who can approve what |
| Coupon votes and verified badge | T-45 | Coupon votes report, Coupon reports queue | Votes needed for the badge, success-rate threshold, auto-hide threshold, vote rate limits, manual verify or unverify |
| Price history and "good time to buy" | T-46 | Price insight settings, Product price override | Chart ranges shown, tag rules (percent below 90-day average, near all-time low), minimum days of history, hide tag per product or category |
| Watchlist | T-47 | Watchlists report, Settings | Item limit per user, which item types can be watched (products, coupons, stores, flights, hotels) |
| Notification hub | T-48 | Channels, Templates, Delivery log, User preferences | Turn email, web push and WhatsApp on or off, daily cap per user, quiet hours, sender details, provider keys |
| Price-drop and coupon alerts | T-49 | Alert rules, Alert log | Minimum drop percent, minimum rupee drop, digest or instant, cooldown hours, channels allowed per alert type |
| Travel watchlist and fare alerts | T-51 | Routes, Cities, Fare alert rules | Popular routes and cities, fare drop threshold, how often fares refresh |
| Card and bank offers | T-53 | Banks, Cards, Bank offers, CSV import, Expiry queue | Add and edit cards and offers, bulk import, offers expiring soon, offers waiting for review |
| Card-aware final price | T-54 | Card price settings | Turn the "with your card" price on or off per store, which offer types count (instant, cashback, EMI), show or hide the best-card hint |
| IPO pages | T-55 | IPOs, GMP entries, Registrars, Broker offers | GMP on or off, GMP source (manual or feed), registrar allotment links, broker CPA offers and order, disclaimer text |
| Festival hubs | T-56 | Festivals, Campaign calendar | Name, dates, countdown target, banner, featured stores, deals and bank offers, auto publish and unpublish, SEO text |
| "Best X under Rs Y" pages | T-57 | Page generator rules, Generated pages | Categories, price steps, minimum products per page, ranking weights, refresh frequency, noindex or delete a page |
| Telegram and WhatsApp channel posts | T-59 | Channels, Posting rules, Post queue | Loot rules (minimum discount, stores, categories), posts per hour, quiet hours, auto-post or approve first, post template |
| Cashback | T-61, T-62 | Cashback rates, Ledger, Withdrawals, Fraud review | User share percent per store or network, confirmation delay, minimum withdrawal, payout methods, approve or reject each withdrawal, fraud rule thresholds, freeze an account |
| Browser extension | T-64 | Extension settings, Store rules | Extension on or off, which stores it activates on, exclude programs that ban extension traffic, message text |
| Hindi and other languages | T-65 | Languages, Translations, Translation queue | Turn a language on or off, edit any string, approve AI draft translations, see missing strings |

## Phase 0: foundation (T-01 to T-05, about 1 week)

Phase 0 ends with an empty Laravel app deployed to a staging URL on your VPS, with tests and CI running on every push.

### T-01 · Create the Laravel project and GitHub repo

**Model:** Sonnet · **Depends on:** nothing · **Touches:** whole repo (new)

**Goal:** a fresh Laravel 12 app pushed to a private GitHub repo.

**Steps:** create app with Pest and Livewire starter off; set app name, timezone `Asia/Kolkata`, locale `en_IN`; add `.editorconfig`, `.gitignore`; first commit and push.

```
Create a new Laravel 12 project named justb4shopping in the current folder using
Composer, with Pest as the test framework and no starter kit. Then:
- set APP_NAME=JustB4Shopping, APP_TIMEZONE=Asia/Kolkata, APP_LOCALE=en_IN in .env.example and config
- use MySQL as the default DB connection in .env.example (DB_CONNECTION=mysql, DB_DATABASE=justb4shopping,
  utf8mb4 / utf8mb4_unicode_ci)
- add a sensible .editorconfig and confirm .env is git-ignored
- create README.md with one paragraph describing the project (Indian price comparison,
  coupons and deals site with affiliate redirects)
- git init, commit "T-01 project skeleton", add remote <PASTE GITHUB REPO URL> and push main.
Show me the final git log and the output of php artisan about.
```

**Acceptance:** `php artisan about` shows Laravel 12 and the repo is visible on GitHub.

### T-02 · Local development environment

**Model:** Sonnet · **Depends on:** T-01 · **Touches:** `compose.yaml`, `.env.example`, `config/scout.php`

**Goal:** one command starts MySQL 8.4, Redis and Meilisearch locally.

**Steps:** install Laravel Sail with mysql, redis, meilisearch, mailpit; pin the MySQL image to `mysql:8.4`; install Scout and Horizon; document start commands.

```
Set up local development with Laravel Sail for this project:
- services: mysql (pin image mysql:8.4), redis, meilisearch, mailpit; Meilisearch on a current
  v1.x image (vector store and /similar endpoint are needed in T-21 and T-26)
- install laravel/scout with the meilisearch driver, and laravel/horizon
- QUEUE_CONNECTION=redis, CACHE_STORE=redis, SESSION_DRIVER=redis in .env.example
- config/database.php mysql connection: charset utf8mb4, collation utf8mb4_unicode_ci, strict mode on,
  timezone +00:00 (store UTC)
- add a "Local setup" section to README.md with exact commands (sail up -d, migrate, npm run dev)
Run the containers, run migrations, and show me that /up returns 200 and that
Meilisearch health returns available. Commit as "T-02 local environment".
```

**Acceptance:** `sail up -d && sail artisan migrate` runs clean, `http://localhost` loads, Mailpit opens on port 8025.

### T-03 · Project rules, quality tools and CI

**Model:** Sonnet · **Depends on:** T-02 · **Touches:** `CLAUDE.md`, `docs/PROGRESS.md`, `.github/workflows/ci.yml`, `phpstan.neon`, `pint.json`

**Goal:** every later session follows the same rules, and GitHub blocks broken code.

**Steps:** write CLAUDE.md; add Pint, Larastan level 6, Pest arch tests; GitHub Actions running lint, static analysis and tests against MySQL 8.4 and Redis services; install Laravel Boost MCP.

```
Create the project rules and quality gates:
1. CLAUDE.md at the repo root with: stack (Laravel 12, Blade, Livewire 3, Alpine, Tailwind 4,
   Filament 4 admin, MySQL 8.4 LTS, Meilisearch via Scout, Redis + Horizon,
   Claude Haiku via the Anthropic PHP SDK); rules: business logic in app/Actions single-purpose
   classes, thin controllers and Livewire components, money stored as integer paise,
   all times stored UTC and shown in Asia/Kolkata, every feature has Pest tests,
   no secrets in code; commands for test, lint, analyse; "after each task append one line to
   docs/PROGRESS.md".
2. docs/PROGRESS.md with a header and an entry for T-01 to T-03.
3. Install laravel/pint (Laravel preset), larastan/larastan at level 6, and Pest arch tests
   (no dd/dump, Actions are final, controllers don't use DB facade).
4. composer scripts: test, lint, analyse.
5. .github/workflows/ci.yml: on push and pull_request, PHP 8.3, MySQL 8.4 and
   Redis services, run composer lint -- --test, composer analyse, composer test, npm ci && npm run build.
6. Install laravel/boost as a dev dependency and run its installer for Claude Code.
Make CI pass, commit as "T-03 rules and CI", push, and show me the Actions run result.
```

**Acceptance:** the GitHub Actions run on `main` is green; a deliberate `dd()` in a test branch makes it fail.

### T-04 · VPS hardening and Coolify install

**Model:** Sonnet · **Depends on:** VPS bought (manual) · **Touches:** `ops/server-setup.md`, `ops/harden.sh` (new)

**Goal:** a secured Ubuntu 24.04 server running Coolify. Claude writes the script; you run it over SSH.

**Steps:** create sudo user, key-only SSH, disable root login, UFW (22, 80, 443 only, 8000 only from your IP until Coolify is behind its own domain), fail2ban, unattended-upgrades, 4 GB swap, then install Coolify.

```
Write ops/harden.sh and ops/server-setup.md for a fresh Ubuntu 24.04 VPS (8 GB RAM).
The script must be idempotent and safe to re-run, and should:
- create a sudo user "deploy" with my SSH public key (read from a variable at the top)
- disable password auth and root SSH login, keep port 22
- enable UFW allowing 22, 80, 443 only (Coolify UI on 8000 allowed only from an IP variable)
- install fail2ban, unattended-upgrades, chrony; set timezone UTC; add 4 GB swap
- then install Coolify with its official install script
In server-setup.md list, step by step, exactly what I type: how to copy the script with scp,
how to run it, how to open Coolify the first time, create the admin user with 2FA, and add a
Cloudflare-proxied subdomain coolify.justb4shopping.com for it. Commit as "T-04 server setup".
```

**Acceptance:** you can SSH as `deploy` with your key, root login is refused, Coolify dashboard opens over HTTPS with 2FA.

### T-05 · Staging deploy through Coolify and Cloudflare

**Model:** Sonnet · **Depends on:** T-03, T-04 · **Touches:** `Dockerfile` or Nixpacks config, `ops/coolify.md`, `config/trustedproxy`

**Goal:** every push to `main` auto-deploys to `staging.justb4shopping.com`, protected by a password.

**Steps:** Coolify resources for MySQL 8.4, Redis, Meilisearch; app from GitHub with build and release commands (`migrate --force`, caches); Horizon and scheduler as separate processes; Cloudflare DNS, Full (strict) SSL; trust Cloudflare proxies; basic-auth or Cloudflare Access on staging; `noindex` header on staging.

```
Prepare this app to deploy on Coolify behind Cloudflare and write ops/coolify.md with click-by-click
steps for me. Needed:
- a production Dockerfile (php 8.3 fpm + nginx, or FrankenPHP) with opcache on, assets built in
  a node stage, non-root user; health check on /up
- post-deploy commands: php artisan migrate --force, optimize, filament:optimize
- separate Coolify services for: web, horizon worker, scheduler (schedule:work)
- MySQL 8.4 (Coolify one-click database), Redis, Meilisearch, all on the private network, no public ports
- trust Cloudflare proxy IPs so request()->ip() is the real visitor IP (CF-Connecting-IP)
- middleware that adds X-Robots-Tag: noindex when APP_ENV is not production
- list every environment variable Coolify needs, with which are secrets
Also give me the Cloudflare DNS and SSL settings (Full strict, Always HTTPS) and how to put
staging behind Cloudflare Access with my email. Commit as "T-05 deploy config".
```

**Acceptance:** pushing a change to `main` appears on staging within 5 minutes; staging asks for a login; `/up` returns 200; response headers include `noindex`.

## Phase 1 MVP: core site and admin (T-06 to T-12, about 2 weeks)

This block ends with a secure admin panel where you manage stores, categories, coupons and deals, and public store and category pages showing them on staging.

### T-06 · Database schema for the whole MVP

**Model:** Opus · **Depends on:** T-03 · **Touches:** `database/migrations/*`, `app/Models/*`, `database/factories/*`, `docs/schema.md`

**Goal:** all core tables designed once, so later tasks only add columns.

**Steps:** design and migrate the tables below, with models, relationships, casts, factories and a demo seeder; write `docs/schema.md` with an ER summary.

Core tables: `countries`, `currencies`, `stores`, `categories` (nested), `affiliate_networks`, `network_programs` (store x network, commission rate, cookie days, status), `coupons`, `deals`, `products`, `product_identifiers` (EAN, model number, ASIN, FSN), `offers` (product x store price snapshot), `price_history`, `clicks`, `conversions`, `payouts`, `expenses`, `reviews`, `review_summaries`, `pages`, `redirects`, `settings`.

```
Design and implement the database schema for the JustB4Shopping MVP. Think it through first
and show me the plan before writing migrations. Requirements:
- multi-country from day one, following docs/COUNTRIES.md: countries table (code, name, flag,
  currency, locale, timezone, default language, status draft|admins_only|live, launched_at, SEO
  defaults, legal entity text); country_id on stores, coupons, deals, offers, pages, banners,
  redirects, clicks; slugs unique per country (UNIQUE country_id + slug); products stay global;
  currency code next to every money column; exchange_rates (date, currency, rate_to_inr), empty
  for now; country_launch_waitlist (country code, email, created_at); clicks store site
  country_id and visitor_country (CF-IPCountry)
- money as integer minor units (paise) with a currency code column
- MySQL 8.4 rules: utf8mb4; json columns (not jsonb); no partial indexes (use a generated
  column + index instead); every upsert target needs a real UNIQUE index (MySQL upserts use
  ON DUPLICATE KEY on any unique key); dateTime (not timestamp) for far-future dates such as
  expires_at to avoid the 2038 limit; uuid columns as char(36) or ULIDs
- stores: name, slug, logo, homepage URL, description, is_active, SEO fields
- categories: nested (parent_id), slug, SEO fields; pivot store_category
- affiliate_networks: name, code (cuelinks, admitad, vcommission, inrdeals, amazon, flipkart,
  travelpayouts, earnkaro, agoda, upstox; more can be added from admin), credentials stored encrypted (cast encrypted:array)
- network_programs: store_id, network_id, external_id, commission_type (percent/flat),
  commission_value, cookie_days, deeplink_template, status, epc_cache
- coupons and deals: store, title, code (nullable), description, terms, discount type/value,
  starts_at, expires_at, is_verified, is_exclusive, source (manual/import), external_id unique per source
- products, product_identifiers, offers (price, mrp, in_stock, url, fetched_at), price_history (daily)
- clicks: uuid, user/session hash, ip hash, user agent, referrer, clickable (morph: coupon,
  deal, offer, store), network_program_id, sub_id, created_at; index for reporting
- conversions: network_id, external_id unique, click uuid (sub_id), order amount, commission,
  status (pending/approved/rejected/paid), dates
- payouts, expenses (category, amount, date, note, attachment), reviews, review_summaries,
  pages (CMS, per country: privacy, terms, affiliate disclosure, cookies, plus global about and
  contact with country_id null), redirects (old_path, new_path, code), settings (key/value)
Add models with relationships and casts, factories for every model, a DemoSeeder with India live,
20 stores and 200 coupons, and docs/schema.md. Add Pest tests for key relationships. Commit as "T-06 schema".
```

**Acceptance:** `sail artisan migrate:fresh --seed` succeeds, `docs/schema.md` exists, tests pass.

### T-07 · Filament admin with mandatory 2FA

**Model:** Opus · **Depends on:** T-06 · **Touches:** `app/Providers/Filament/AdminPanelProvider.php`, `app/Models/User.php`, `config/*`

**Goal:** an admin panel on a hidden path that nobody can use without an authenticator app code.

**Steps:** install Filament 4; panel path from `ADMIN_PATH` env; enforce app-based (TOTP) multi-factor auth with recovery codes; only users with `is_admin` can enter; login rate limit; session timeout; strong password rule; artisan command to create the first admin.

```
Admin look: follow docs/DESIGN.md section 8 (Filament custom theme, palette, Inter, dark mode, nav groups).
Install Filament 4 and build the admin panel with security as the priority:
- panel path read from env ADMIN_PATH (e.g. a random word), not /admin; /admin returns 404
- enable Filament's built-in app authentication (TOTP) multi-factor auth and make it REQUIRED:
  a user without 2FA set up is forced to the setup page before anything else; recovery codes on
- canAccessPanel() only for users with is_admin = true and a verified email
- login throttling (5 tries per minute per IP and per email), session lifetime 120 min,
  passwords min 12 chars checked against pwned passwords
- artisan command app:create-admin that asks for name, email and password
- secure headers middleware for the panel (CSP basic, X-Frame-Options DENY)
Write Pest tests: non-admin is blocked, admin without 2FA is redirected to setup, wrong TOTP
fails, /admin is 404. Commit as "T-07 admin with 2FA".
```

**Acceptance:** on staging you create an admin, are forced to scan a QR code, and cannot reach the dashboard without a 6-digit code.

### T-08 · Roles, audit log and login alerts

**Model:** Sonnet · **Depends on:** T-07 · **Touches:** `app/Policies/*`, Filament Shield config, `app/Listeners/*`

**Goal:** every admin change is recorded, and you get an email for every new admin login.

```
Add to the Filament admin:
- bezhansalleh/filament-shield with roles super_admin, editor (content only), finance (finance only)
- spatie/laravel-activitylog logging create/update/delete on all models (except clicks), with a
  read-only Filament "Audit log" page filterable by user, model and date
- a listener on successful admin login that emails the user: time (IST), IP, approximate location
  from Cloudflare CF-IPCountry header, user agent; and on failed 2FA attempts after 3 fails
- a "Login history" table and Filament page
Tests for each. Update docs/PROGRESS.md. Commit as "T-08 roles and audit".
```

**Acceptance:** editing a store shows an entry in Audit log; logging in sends an email to Mailpit.

### T-09 · Public site layout and design system

**Model:** Sonnet · **Depends on:** T-03 · **Touches:** `resources/views/components/*`, `resources/css/app.css`, `tailwind` config

**Goal:** a fast, mobile-first shell (header, search box, menus, footer) used by every public page.

```
Follow docs/DESIGN.md (sections 2 to 6, 9 to 11) for tokens, palette, font, components and budgets.
Use Tailwind 4 @theme tokens + Mary UI 2/daisyUI 5 (confirm Tailwind 4 support first) for interactive
pieces; own Blade components for cards; add the mobile bottom navigation, the search box with
suggestions shell, dark mode without flash, and a fixed-size skeleton component.
Build the public site layout with Tailwind 4, Blade components and Alpine (no heavy JS):
- layouts/app.blade.php with header (logo, search box, Stores, Categories, Deals, Coupons),
  mobile menu, footer (about, contact, privacy, terms, affiliate disclosure), dark mode toggle
- reusable Blade components: x-card, x-coupon-card, x-deal-card, x-store-logo, x-badge,
  x-button, x-breadcrumbs, x-pagination, x-empty-state
- a <x-seo> component that sets title, meta description, canonical, Open Graph and Twitter tags
- Money::format() helper driven by the current country's currency and locale (Indian
  grouping ₹1,23,456 for INR); never hard-code ₹ in views
- country switcher in the header (flag + code button opening a list of live countries) and a
  "Country: India (INR) · Change" link in the footer, links built with route() so the
  {country} prefix is filled by URL defaults (docs/COUNTRIES.md section 3, DESIGN.md section 5)
- a reserved slot for the "Looks like you're in X" country banner (no layout shift)
- Lighthouse-friendly: system font stack or one self-hosted font, lazy images, no layout shift
Create a /styleguide route (local and staging only) that shows every component.
Commit as "T-09 layout".
```

**Acceptance:** `/styleguide` looks right on a phone and laptop; Lighthouse mobile performance 90+ on it.

### T-10 · Admin: stores, categories, countries, networks

**Model:** Sonnet · **Depends on:** T-06, T-08 · **Touches:** `app/Filament/Resources/*`

```
Add a brand colour field (hex, colour picker) to Store and Category, used by docs/DESIGN.md cards and tiles.
Follow docs/COUNTRIES.md sections 2, 5 and 6 for countries.
Country resource: code, name, flag, currency, locale, timezone, default language, status
(draft/admins_only/live), SEO defaults, legal entity text, and a launch checklist panel; status can
become live only when every checklist item passes (super admin override with a reason, audited).
Add a country selector in the admin top bar that pre-filters country-scoped tables.
AffiliateNetwork gets a "countries served" multi-select. Seed India (in, INR, en_IN, Asia/Kolkata).
Create Filament resources for Country, Store, Category (tree, drag to reorder), AffiliateNetwork
(credentials form with password fields, never shown back in full) and NetworkProgram (as a
relation manager on Store). Store form: logo upload (WebP conversion via spatie/laravel-medialibrary),
rich description, SEO tab, categories multi-select. Tables with search, filters (country,
active, network) and bulk activate/deactivate. Respect Shield permissions. Tests for create and
edit of each. Commit as "T-10 admin catalog".
```

**Acceptance:** you can add a store with a logo and two network programs, and edit a category tree; India cannot be set to live while its checklist has failing items.

### T-11 · Admin: coupons and deals

**Model:** Sonnet · **Depends on:** T-10 · **Touches:** `app/Filament/Resources/CouponResource.php`, `DealResource.php`, `app/Console/Commands/*`

```
Create Filament resources for Coupon and Deal: form with store select (searchable), code,
discount, dates, verified/exclusive toggles, terms; table with filters (store, expired, source,
verified), bulk actions (verify, expire, delete), duplicate action, and a CSV import action
(columns documented in the modal). Add a scheduled command that marks coupons past expires_at as
expired daily at 00:05 IST. Show expiring-in-3-days count as a navigation badge. Tests.
Commit as "T-11 admin coupons".
```

**Acceptance:** a CSV of 50 coupons imports; expired ones disappear from the active filter after the command runs.

### T-12 · Public pages: home, stores, categories, coupons

**Model:** Sonnet · **Depends on:** T-09, T-11 · **Touches:** `routes/web.php`, `app/Http/Controllers/*`, `resources/views/pages/*`

```
Follow docs/DESIGN.md section 7 (Home, Store, Category, Listings) and section 6 cards.
Follow docs/COUNTRIES.md sections 1 to 3 (country prefix, CountryContext, root page rules).
First build the country foundation:
- Route::prefix('{country}') group with a cached where-constraint from the countries table,
  SetCountry middleware (CountryContext singleton, country() helper, URL::defaults), draft = 404,
  admins_only = admins only with noindex and a preview bar; BelongsToCountry trait + global scope
- root / : crawler -> chooser page (200); ?choose=1 -> chooser; jb_country cookie for a live
  country -> 302 /{cc}/; detected live country (CF-IPCountry, GEO_FAKE_COUNTRY locally) -> 302
  and set cookie; else chooser with "not in {country} yet" and a notify-me email box; root is
  Cache-Control private, no-store
- /switch-country/{cc}?to= sets the cookie and 302s (only same-site paths allowed in to)
- GET /geo (no-store JSON: detected country, live or not, suggested URL) and the dismissible
  "Looks like you're in X" banner on deep pages, never shown to crawlers
- global /about and /contact; per-country /{cc}/privacy, /terms, /affiliate-disclosure, /cookies
  from the pages table
Then build the public pages using the T-09 components, all under /{country}/:
- /{cc}/ country home: top deals, trending coupons, popular stores, categories grid
- /{cc}/stores (A-Z index) and /{cc}/{store-slug}-coupons (store page: coupons and deals, store
  info, FAQ block, related stores)
- /{cc}/category/{slug} with child categories and coupons
- /{cc}/deals and /{cc}/coupons listing with filters (category, store, discount) via Livewire, paginated
- coupon "Show code" interaction: reveals code, copies it, and opens the store through
  /go/coupon/{id} in a new tab (route can be a stub until T-14)
- 404 page with search
All pages server-rendered, cached with spatie/laravel-responsecache (cleared when the model
changes). Response cache keys include the country. Feature tests for each route and for every root
decision branch (crawler, cookie, detected live, detected not live, unknown).
Commit as "T-12 public pages".
```

**Acceptance:** with demo data, every page loads under 300 ms on staging and works on a phone; `/` redirects you to `/in/` once and remembers it, `/?choose=1` shows the chooser, and a crawler user agent gets the chooser with no redirect.

## Phase 1 MVP: affiliate engine (T-13 to T-17, about 1.5 weeks)

This block ends with every outbound click going through your own `/go/` link, logged, and sent to the network that pays the most for that store, with coupons importing automatically.

### T-13 · Affiliate network driver layer

**Model:** Opus · **Depends on:** T-06, T-10 · **Touches:** `app/Affiliate/*` (new), `config/affiliate.php`

**Goal:** one interface for all networks, so adding a network later is a single class.

```
Design app/Affiliate as a driver system (like Laravel's Manager pattern):
- interface AffiliateNetworkDriver with: buildDeeplink(NetworkProgram, string $targetUrl,
  string $subId): string; fetchPrograms(): iterable; fetchCoupons(): iterable;
  fetchConversions(Carbon $from, Carbon $to): iterable; supportsApi(): bool
- DTOs (readonly classes) ProgramData, CouponData, ConversionData
- drivers: CuelinksDriver (deeplink via linkredirect URL with subid; API methods behind the
  CUELINKS_API_KEY, gracefully returning nothing when the key is missing), AdmitadDriver
  (OAuth client credentials with token cached in Redis; deeplink generator API; sub_id param)
- a ManualDriver for programs joined directly (template string with {url} and {subid})
- credentials come from the AffiliateNetwork model (encrypted), not env, except as fallback
Use Http::fake in Pest tests with recorded sample JSON fixtures in tests/Fixtures. No real
API calls in tests. Write docs/affiliate.md explaining how to add a new network.
Commit as "T-13 affiliate drivers".
```

**Acceptance:** `php artisan tinker` can build a Cuelinks and an Admitad deeplink for a store; tests pass without network access.

### T-14 · The /go/ redirect with click tracking

**Model:** Opus · **Depends on:** T-13 · **Touches:** `app/Http/Controllers/GoController.php`, `app/Actions/Affiliate/*`, `routes/web.php`

**Goal:** every outbound link is `/go/{type}/{id}`, logs a click in under 50 ms, and 302s to the affiliate link.

```
Implement the outbound redirect:
- routes /go/store/{store}, /go/coupon/{coupon}, /go/deal/{deal}, /go/offer/{offer}
- Action ResolveOutboundLink picks the NetworkProgram (for now: the first active one; ranking
  comes in T-15), builds the deeplink with a sub_id = click uuid, and returns the URL
- Action RecordClick writes the click via a queued job (do not slow the redirect): uuid, hashed IP
  (sha256 with app key salt), user agent, referrer, page URL, clickable morph, program, site country_id and visitor country (CF-IPCountry)
- 302 redirect with Cache-Control: no-store and X-Robots-Tag: noindex, nofollow; rel="nofollow
  sponsored" on every /go/ link in Blade (add a helper)
- bot filter: skip recording for known bot user agents but still redirect
- fallback: if no program, redirect to the store homepage and log a warning
- rate limit 60 per minute per IP
Tests: correct redirect URL, click row created, bot not recorded, missing program fallback.
Commit as "T-14 go redirect".
```

**Acceptance:** clicking "Show code" on staging opens the store through the network link; a row appears in `clicks` with the same uuid as the sub\_id.

### T-15 · Best-commission network selection

**Model:** Opus · **Depends on:** T-14 · **Touches:** `app/Actions/Affiliate/RankPrograms.php`, `app/Console/Commands/RecalculateEpc.php`

**Goal:** when a store is on several networks, send the click to the one expected to earn the most.

```
Implement program ranking for ResolveOutboundLink:
- score = own EPC (approved + pending commission / clicks, last 30 days) when the program has
  at least 100 clicks; otherwise estimated EPC = commission_value x assumed conversion rate
  (setting, default 2%) x average order value per store (setting, default Rs 1500)
- add a 10% exploration share: 1 in 10 clicks goes to the second-best program so EPC stays fresh
  (configurable, 0 disables)
- admin can pin a program per store (pinned_network_program_id) which overrides ranking
- nightly command app:recalculate-epc stores epc_cache on network_programs
- show the ranking and each program's EPC on the Store edit page in Filament
Write unit tests for the scoring with fixed numbers, including the tie and pinned cases.
Commit as "T-15 best commission".
```

**Acceptance:** with two programs for one store, test clicks go to the higher-EPC program about 90% of the time; pinning switches it at once.

### T-16 · Automatic coupon and offer import (Admitad, Cuelinks)

**Model:** Sonnet · **Depends on:** T-13, T-11 · **Touches:** `app/Jobs/ImportCoupons.php`, `app/Actions/Coupons/UpsertCoupon.php`

```
Import coupons and offers automatically:
- job ImportCoupons(network) calls driver->fetchCoupons() and UpsertCoupon for each, matched on
  (source, external_id); new stores are matched to existing stores by domain, and unmatched ones
  go to an "Unmatched merchants" Filament page where I can map or ignore them
- imported coupons start as is_verified=false; never overwrite fields I edited by hand
  (track a manually_edited_at column and skip those fields)
- schedule: every 6 hours per network with API enabled; log a summary row (imported, updated,
  skipped, failed) to an import_runs table with a Filament page
- Cuelinks has no API on my account yet: also support CSV upload from the Cuelinks dashboard
Tests with Http::fake fixtures. Commit as "T-16 coupon import".
```

**Acceptance:** running the job on staging imports Admitad coupons; the Import runs page shows the counts.

### T-17 · More networks: vCommission and INRDeals

**Model:** Haiku (repeats T-13 pattern; switch to Sonnet if it struggles) · **Depends on:** T-16, approvals (manual) · **Touches:** `app/Affiliate/Drivers/*`

```
Read docs/affiliate.md and the AdmitadDriver. Add VCommissionDriver and InrDealsDriver following
exactly the same pattern: deeplink with sub_id, fetchCoupons, fetchConversions. API base URLs and
auth: <PASTE FROM EACH NETWORK'S API DOCS PAGE>. Add fixtures and tests like the Admitad ones,
register them in config/affiliate.php and seed the two networks. Commit as "T-17 more networks".
```

**Acceptance:** both networks appear in admin; their tests pass; a test deeplink opens the right store.

## Phase 1 MVP: product search and price comparison (T-18 to T-26, about 3 weeks)

This block ends with a search box that finds a product and a product page listing its price in every store, the best coupon for each, price history, an AI review summary and similar products. Launch scope: India, 5 categories (mobiles, laptops, TVs and appliances, fashion, beauty), 4 to 6 stores.

### T-18 · Product catalog and Meilisearch index

**Model:** Sonnet · **Depends on:** T-06, T-10 · **Touches:** `app/Models/Product.php`, `app/Filament/Resources/ProductResource.php`, `config/scout.php`

```
Make products searchable and manageable:
- Product uses Laravel Scout (Meilisearch): index name, brand, model number, category path,
  key specs, lowest price, store count, rating; one document per product per country
  ({product_id}-{cc}, prices from that country's offers, docs/COUNTRIES.md section 2);
  filterable: category, brand, price, country;
  sortable: price, popularity; typo tolerance on; synonyms file (e.g. "phone" = "mobile",
  "tv" = "television") managed from a Filament settings page
- command app:search-sync to push index settings
- Filament ProductResource: specs as key/value repeater, images, identifiers relation manager,
  offers relation manager (read-only), merge-two-products action
- only products with at least one in-stock offer are indexed
Tests with Scout's collection driver. Commit as "T-18 products and search index".
```

**Acceptance:** searching "iphne 16" in tinker via `Product::search()` returns iPhone 16 from demo data.

### T-19 · Price feed ingestion framework

**Model:** Opus · **Depends on:** T-18, T-13 · **Touches:** `app/Ingestion/*` (new), `app/Jobs/IngestFeed.php`

**Goal:** load product prices from any feed (CSV, XML, JSON API) into `offers` and `price_history`, safely and repeatably.

```
Build app/Ingestion:
- FeedSource model (store, network, type csv|xml|json|api, URL, field mapping JSON, schedule,
  last_run) with a Filament resource including a "test mapping" action that previews 10 rows
- streaming parsers (never load the whole file in memory) for CSV, XML (XMLReader) and JSON lines
- pipeline: parse -> normalise (price to paise, stock, URL, brand, title, EAN/model number) ->
  match to product (exact identifier match only for now; T-21 adds smart matching) or create an
  unmatched_items row -> upsert offer -> append price_history once per day per offer
- jobs chunked by 1,000 rows on a dedicated "ingest" Horizon queue; runs logged to import_runs
- first real source: Admitad product feeds (XML/CSV per advertiser)
- mark offers not seen in 48 hours as out of stock
Tests with small fixture feeds for each format. Commit as "T-19 feed ingestion".
```

**Acceptance:** a 50,000-row test feed ingests in under 10 minutes with memory under 256 MB; offers and today's price history rows exist.

### T-20 · Amazon and Flipkart price connectors

**Model:** Sonnet · **Depends on:** T-19, Amazon and Flipkart approvals (manual) · **Touches:** `app/Ingestion/Sources/*`

```
Add two API sources to app/Ingestion:
- AmazonCreatorsSource using the Amazon Creators API (PA-API 5 is retired, do not use it):
  GetItems by ASIN for products we already track; obey the rate limit (start at 1 request per
  second, 8,640 per day) with a Redis token bucket; refresh popular products more often
- FlipkartSource using the Flipkart Affiliate API (product feed and search by FSN); first write a
  small artisan command app:flipkart-probe that calls one endpoint and prints the raw response,
  because the public docs are old and may differ
Both go through the same normalise/match/upsert pipeline from T-19. Credentials from the
AffiliateNetwork model. Fixtures and tests. Docs in docs/affiliate.md. Commit as "T-20 amazon flipkart".
```

**Acceptance:** for 10 tracked products, the product page shows Amazon and Flipkart prices updated within the last 24 hours.

### T-21 · Matching the same product across stores

**Model:** Opus · **Depends on:** T-19 · **Touches:** `app/Ingestion/Matching/*`, `app/Filament/Pages/MatchQueue.php`

**Goal:** one product page per real product, even when stores name it differently.

```
Implement product matching in steps, cheapest first:
1. exact identifier (EAN/GTIN, model number normalised, ASIN/FSN map)
2. rules: same brand + normalised model number + key variant attributes (storage, colour, size)
3. vector similarity on title embeddings held in Meilisearch (MySQL Community has no vector
   distance search, so Meilisearch is the vector store): configure an embedder on the products
   index (built-in huggingFace embedder with a small multilingual model such as
   multilingual-e5-small running on the VPS CPU, OR userProvided vectors from a small ONNX/HTTP
   service; pick the cheaper option for a single 8 GB VPS and explain why), then query with
   hybrid search / the /similar endpoint. MySQL keeps only the match decisions. Threshold: above 0.92 auto-match,
   0.80 to 0.92 goes to a review queue, below creates a new product
- Filament "Match queue" page: side-by-side candidates, Approve, Reject, Create new, with keyboard
  shortcuts so I can clear 100 items quickly
- matching decisions are stored and reused so the same item is never asked twice
Tests with tricky examples (iPhone 16 128GB Black vs iPhone 16 256GB). Commit as "T-21 matching".
```

**Acceptance:** the match queue shows pending pairs; approving one moves that store's price onto the existing product page.

### T-22 · Search page

**Model:** Sonnet · **Depends on:** T-18, T-12 · **Touches:** `app/Livewire/Search*.php`, `resources/views/pages/search.blade.php`

```
Follow docs/DESIGN.md section 5 (search box) and section 7 (Search results).
Build search:
- header search box with instant suggestions (products, stores, categories) via a small JSON
  endpoint and Alpine, debounced 200 ms, keyboard navigable
- /{cc}/search?q= page as a Livewire component (always filtered to the current country): results with image, lowest price, number of stores,
  best coupon badge; facets (category, brand, price range, store, discount); sort; infinite or
  paged results; URL keeps the filters (shareable)
- also show matching coupons and stores above the products
- log searches (query, results count) to a table; Filament report of top queries and zero-result
  queries so I know what to add
- /search pages are noindex
Tests. Commit as "T-22 search page".
```

**Acceptance:** typing "samsung tv" shows suggestions instantly; filters change results without full page reload; zero-result queries appear in admin.

### T-23 · Product page with price comparison

**Model:** Sonnet · **Depends on:** T-21, T-15 · **Touches:** `resources/views/pages/product.blade.php`, `app/Actions/Pricing/EffectivePrice.php`

```
Follow docs/DESIGN.md section 7 (Product compare page, incl. mobile sticky buy bar) and 6 (x-price).
Build /{cc}/p/{slug} product page (offers, coupons and prices from the current country only;
prices in its currency via Money::format):
- gallery, key specs, brand, category breadcrumbs
- price comparison table: store, price, MRP, discount %, stock, delivery note, best applicable
  coupon, "effective price" after coupon (Action EffectivePrice: apply coupon rules incl. minimum
  order and max discount), and a Buy button through /go/offer/{id}; cheapest row highlighted;
  "last updated" time per row
- price history chart (last 90 days, lowest price per day) with a light chart library loaded only
  on this page; show lowest ever and average price
- "Is this a good price?" one-line verdict from the history (rule based)
- related coupons for the stores shown
Server-rendered and cached for 30 minutes; cache busted when offers change. Tests for
EffectivePrice with several coupon types. Commit as "T-23 product page".
```

**Acceptance:** a product with 3 store offers shows the cheapest effective price first, and the chart renders on mobile.

### T-24 · AI review summary with Claude Haiku

**Model:** Sonnet · **Depends on:** T-23, T-25 can come before or after · **Touches:** `app/AI/*` (new), `app/Jobs/SummariseReviews.php`, `config/services.php`

**Goal:** a short, honest "what buyers like / dislike" summary on product pages at low cost.

**Note:** scraped review text from Amazon or Flipkart is a legal risk and is skipped at launch. The summary uses your own users' reviews (T-25), the product's specs, and the rating count and average where a store API provides them.

```
Show the summary as the AI summary card in docs/DESIGN.md section 7, product page item 6.
Add AI review summaries using the Anthropic PHP SDK and the model claude-haiku-5-5:
- app/AI/ReviewSummariser builds a prompt from: product specs, up to 50 of our own approved
  reviews, and store rating averages if available; asks for JSON: summary (max 60 words),
  pros (max 5), cons (max 5), best_for (max 3), confidence (low/medium/high based on data
  amount). Never invent facts not in the input; if fewer than 3 reviews, summarise specs only
  and set confidence low
- use the Message Batches API for nightly bulk runs (half price) and a normal call only for
  admin "Regenerate" button; prompt caching on the fixed instructions
- store in review_summaries with input hash so unchanged products are skipped
- track tokens and cost per run in a table; monthly budget setting (default USD 10) stops jobs
  when reached and emails me
- show the summary on the product page with a label "AI summary of buyer reviews and specs"
Tests with a faked HTTP client. API key from ANTHROPIC_API_KEY. Commit as "T-24 ai summaries".
```

**Acceptance:** the nightly batch fills summaries for products with reviews; the admin cost page shows spend below the budget.

### T-25 · User reviews and moderation

**Model:** Sonnet · **Depends on:** T-23 · **Touches:** `app/Livewire/ReviewForm.php`, `app/Filament/Resources/ReviewResource.php`, `app/Models/User.php`

```
Reviews UI follows docs/DESIGN.md section 7, product page item 7.
Add visitor accounts and reviews:
- simple sign-up/login for visitors (email + password, Google login via Socialite), email
  verification; separate from admin access
- review form on product pages: rating 1 to 5, title, pros, cons, text, "verified purchase" off
- show the latest 10 positive (4-5 stars) and latest 10 negative (1-2 stars) reviews in two tabs,
  plus rating breakdown
- moderation queue in Filament (approve, reject with reason); spam check with honeypot and
  rate limit; profanity filter list in settings
- Review schema data used later by T-29
Tests. Commit as "T-25 reviews".
```

**Acceptance:** a review submitted on staging appears only after approval, in the correct positive or negative tab.

### T-26 · Similar and alternative products

**Model:** Sonnet · **Depends on:** T-21 · **Touches:** `app/Actions/Products/SimilarProducts.php`

```
Blocks follow docs/DESIGN.md section 7, product page item 9 (scroll-snap rows, no JS carousel).
Add "Similar products" and "Cheaper alternatives" blocks to the product page:
- similar: same category, closest by the Meilisearch /similar endpoint on the embedder set up
  in T-21 (filter by category and country), excluding variants of the same product
- cheaper alternatives: same category, lowest price at least 10% lower, similar key specs
- computed nightly and cached per product; 6 items each, with lowest price and /go/ link
Tests. Commit as "T-26 similar products".
```

**Acceptance:** each product page shows 6 similar items that a human would agree are related.

## Phase 1 MVP: SEO, migration and finance (T-27 to T-34, about 2 weeks)

This block ends with the old site's stores, coupons and URLs moved over with 301 redirects, full SEO markup, and an admin finance area that shows clicks, earnings, expenses and monthly profit.

### T-27 · Earnings import and click-to-sale matching

**Model:** Opus · **Depends on:** T-14, T-17 · **Touches:** `app/Jobs/ImportConversions.php`, `app/Http/Controllers/PostbackController.php`

```
Import affiliate earnings:
- job ImportConversions(network, from, to) uses driver->fetchConversions() and upserts on
  (network_id, external_id); status changes (pending -> approved/rejected) update the row and
  are logged
- postback endpoint /postback/{network}/{secret} for networks that support server-to-server
  postbacks; secret per network; IP allow-list setting; idempotent
- link each conversion to its click via sub_id = click uuid; unlinked ones still count for totals
- manual CSV upload in Filament for networks without an API (Cuelinks for now), with a column
  mapping preset per network
- schedule: daily for last 45 days (statuses change late)
- store amounts in paise and original currency
Tests incl. status change and duplicate postbacks. Commit as "T-27 earnings import".
```

**Acceptance:** a test conversion with a known sub\_id links to the right click and shows on that store's EPC after `app:recalculate-epc`.

### T-28 · SEO foundations

**Model:** Sonnet · **Depends on:** T-12, T-23 · **Touches:** `app/Support/Seo/*`, `<x-seo>`, `routes/web.php`, `resources/views/pages/*`

```
Follow docs/DESIGN.md section 10 (rendering, semantic HTML, Core Web Vitals budgets).
Complete on-page SEO for all public pages:
- unique title and meta description templates per page type with admin overrides (SEO tab),
  e.g. "{Store} Coupons & Offers {Month Year}: Up to {max}% Off" with live month
- canonical URLs, pagination rel handling, noindex on search, filters, /go/, user pages, staging
- Open Graph and Twitter cards with an auto-generated OG image per store/product (simple template)
- breadcrumbs on every page
- robots.txt from a route (env aware), trailing-slash and lowercase URL normalisation with 301
- country rules from docs/COUNTRIES.md section 4: every /{cc}/ page self-canonical; an
  HreflangResolver that returns the same page in other live countries only when it exists and is
  indexable there (language-country codes, en-IN now); x-default to / on the home cluster only;
  the root chooser page indexable with its own title and text; /switch-country and /geo noindex
  and disallowed in robots.txt; GA4/Plausible gets a site_country dimension
- internal linking: related stores, categories, "popular searches" footer block
- check Core Web Vitals: preload logo/hero, image width/height, WebP/AVIF, defer non-critical JS
Tests asserting tags on each page type. Commit as "T-28 seo".
```

**Acceptance:** viewing source of a store page shows correct title, self-canonical `/in/` URL, `hreflang="en-IN"`, OG tags; `/` and `/in/` carry `x-default` to `/`; staging still has noindex.

### T-29 · Sitemaps and schema markup

**Model:** Sonnet · **Depends on:** T-28, T-25 · **Touches:** `app/Console/Commands/GenerateSitemaps.php`, `app/Support/Seo/Schema/*`

```
Follow docs/DESIGN.md section 10 (structured data rules).
Add:
- spatie/laravel-sitemap, per live country (docs/COUNTRIES.md section 4): /{cc}/sitemap.xml index
  + split sitemaps (stores, categories, products, pages, deals), max 10,000 URLs each, lastmod
  from updated_at, hreflang alternates inside the sitemap entries; the root /sitemap.xml is an
  index listing every live country's child sitemaps directly (indexes cannot nest); draft and
  admins_only countries are left out; regenerated nightly and stored on disk; ping not needed (Search Console reads it)
- JSON-LD via spatie/schema-org: Organization + WebSite with SearchAction (home), BreadcrumbList
  (all), Product with AggregateOffer (lowPrice, highPrice, offerCount, priceCurrency from the country) and AggregateRating and Review
  only from our own reviews (product), ItemList (category/listing), FAQPage (store FAQ block)
- no fake ratings: omit rating when there are no reviews
Validate a sample of each type against schema.org in tests (structure assertions).
Commit as "T-29 sitemaps and schema".
```

**Acceptance:** Google Rich Results Test on a staging product URL (use the URL inspection with a temporary public share or paste the HTML) shows Product with offers and no errors.

### T-30 · Migrate data from the CodeIgniter site

**Model:** Opus · **Depends on:** T-06, T-11; old site backup (manual) · **Touches:** `app/Console/Commands/Migrate/*`, `database/legacy/` (git-ignored), `docs/migration.md`

**Goal:** every store, category, coupon, page and user from the old MySQL database in the new MySQL 8.4 database, re-runnable as often as needed.

**Tip:** this can run earlier (right after T-11) if you want real data while building pages.

```
I have a MySQL dump of the old CodeIgniter site at database/legacy/old.sql (git-ignored, do
not commit). Steps:
1. Add a temporary "legacy" MySQL service to Sail, import the dump, and inspect its tables.
   Show me a mapping table: old table/column -> new table/column, and anything with no home.
   Wait for my OK before writing the importer.
2. Write idempotent artisan commands app:legacy-import {--only=stores,categories,coupons,
   pages,users} that map IDs (legacy_id columns), convert encodings to UTF-8, clean HTML,
   download and convert store logos to WebP, and keep old slugs.
   Everything imported belongs to India (country in).
3. Old admin users are NOT migrated as admins (they must be recreated with 2FA).
4. Produce a report: counts old vs new per entity and a list of failed rows.
Write docs/migration.md. Tests using a tiny SQLite fixture of legacy rows.
Commit as "T-30 legacy import".
```

**Acceptance:** report shows matching counts for stores and coupons; spot-check 10 stores against the live old site.

### T-31 · Old URL map and 301 redirects

**Model:** Sonnet · **Depends on:** T-30, T-12 · **Touches:** `app/Http/Middleware/LegacyRedirects.php`, `redirects` table, `app/Filament/Resources/RedirectResource.php`

```
Keep Google rankings during the move:
- crawl the old live site's sitemap (URL I give you: <OLD SITEMAP URL>) and the legacy DB to list
  every old URL; map each to its new India URL under /in/ (store, category, coupon, page; the old
  home page / is NOT redirected, it becomes the global chooser, see docs/COUNTRIES.md) and save
  in redirects
- safety net: an unprefixed path with no redirect row that matches a route under /in/ 301s there
  (setting legacy_default_country, default in)
- middleware that 301s old paths before routing (cached lookups), plus 410 for deleted coupons
- Filament RedirectResource with CSV import/export and hit counter; a 404 log page listing
  top missing URLs with a "create redirect" action
- a command app:check-redirects that requests every old URL against staging and reports any that
  do not end in a 200 page within one hop
Tests. Commit as "T-31 redirects".
```

**Acceptance:** `app:check-redirects` reports 100% of old URLs resolving in one 301 hop to an `/in/` page.

### T-32 · Finance: earnings dashboard and payouts

**Model:** Sonnet · **Depends on:** T-27, T-08 · **Touches:** `app/Filament/Finance/*` (a Finance cluster)

```
Create a Filament "Finance" cluster visible only to super_admin and finance roles:
- Earnings page: filters (date range, network, store, status); stats (clicks, conversions,
  conversion rate, pending, approved, rejected, paid commission, EPC); chart of daily commission;
  table by store and by network; drill down to conversions
- Payouts resource: network, period, amount, received date, bank reference, attached remittance
  file; mark conversions as paid when a payout is recorded; outstanding balance per network
- export any table to CSV/XLSX (filament export action)
- country filter on every page (default all countries); totals in INR, per-country rows in the
  country's currency with the INR value (INR only until T-66 adds exchange rates); Indian digit
  grouping for INR; dates in IST
Tests for the totals with known factory data. Commit as "T-32 finance earnings".
```

**Acceptance:** totals on the Earnings page match a hand count from a seeded dataset; CSV export opens in Excel.

### T-33 · Finance: expenses and monthly profit and loss

**Model:** Sonnet · **Depends on:** T-32 · **Touches:** `app/Filament/Finance/*`, `app/Actions/Finance/MonthlyPnl.php`

```
Add to the Finance cluster:
- Expenses resource: date, category (hosting, domain, AI API, marketing, freelancers, tools,
  tax, other; editable list), vendor, amount, GST amount, payment method, receipt upload,
  recurring flag (monthly/yearly) that auto-creates the next entry
- Monthly P&L page: per month, income (approved + paid commission by network), expenses by
  category, net profit, margin; year selector by Indian financial year (April to March);
  comparison with previous month
- downloadable P&L PDF per month and a year-end CSV for my accountant
- dashboard widget: this month's income vs expenses
Tests for MonthlyPnl with fixed numbers including the April year boundary. Commit as "T-33 pnl".
```

**Acceptance:** entering this month's VPS and domain cost shows the right net figure; FY switch shows April to March.

### T-34 · Admin dashboard and daily report email

**Model:** Haiku · **Depends on:** T-32, T-22 · **Touches:** `app/Filament/Widgets/*`, `app/Console/Commands/DailyReport.php`

```
Add Filament dashboard widgets using existing Actions only (no new business logic):
a country filter (default all), clicks today vs yesterday, top 10 stores by clicks (7 days), commission this month,
coupons expiring in 3 days, failed import runs, zero-result searches (7 days), AI spend this month.
Add a daily 8:00 IST email to admins with the same numbers. Tests for the command.
Commit as "T-34 dashboard".
```

**Acceptance:** dashboard loads in under 1 second; the email arrives in Mailpit with real numbers.

## Launch: hardening, backups, monitoring and go-live (T-35 to T-42, about 1.5 weeks)

This block ends with justb4shopping.com served by the new app, backed up nightly off the server, monitored, with a tested way back to the old site.

### T-35 · Performance and caching

**Model:** Sonnet · **Depends on:** T-23, T-31 · **Touches:** `config/responsecache.php`, `app/Http/Middleware/*`, `ops/cloudflare.md`

```
Targets: the performance budgets in docs/DESIGN.md section 10.
Make the site fast and cheap to serve on one 8 GB VPS:
- full-page cache for anonymous visitors (responsecache) with tag-based busting on model changes;
  cache keys include the country; the root / and /geo are never cached (docs/COUNTRIES.md)
- Cloudflare cache rules: cache HTML for anonymous users for 10 minutes at the edge on store,
  category and product pages (bypass when a session cookie exists), long cache for /build assets;
  write the exact rules in ops/cloudflare.md
- database: add missing indexes found by running the slow pages with query logging; fix N+1s
  (enable Model::preventLazyLoading in non-production)
- MySQL (innodb_buffer_pool_size, max_connections, slow query log) and PHP-FPM/OPcache tuning
  values for 8 GB RAM in ops/server-tuning.md
- load test with k6 script in ops/k6/ (100 virtual users, home/store/product/search/go mix)
Report before/after p95 times. Commit as "T-35 performance".
```

**Acceptance:** k6 run against staging shows p95 under 400 ms at 100 virtual users with no errors.

### T-36 · Jobs, schedule and queue monitoring

**Model:** Haiku · **Depends on:** T-34 · **Touches:** `routes/console.php`, `config/horizon.php`

```
Review every scheduled command and job added so far and put them in routes/console.php with
onOneServer, withoutOverlapping and sensible times in IST (imports spread out, heavy jobs at night).
Configure Horizon queues: default, ingest, ai, mail with memory and timeout limits for an 8 GB
server. Protect /horizon behind the admin 2FA guard. Notify me by email on failed jobs (throttled).
List the final schedule as a table in docs/operations.md. Commit as "T-36 schedule".
```

**Acceptance:** `php artisan schedule:list` matches docs/operations.md; Horizon opens only after admin login.

### T-37 · Test coverage and browser tests

**Model:** Sonnet · **Depends on:** T-34 · **Touches:** `tests/*`, `.github/workflows/ci.yml`

```
Raise confidence before launch:
- run coverage and list untested Actions; add tests until app/Actions coverage is 85%+
- Pest browser tests (Pest 4 browser plugin with Playwright) for the money paths: search ->
  product -> Buy -> /go/ redirect; store page -> Show code -> redirect; admin login with 2FA;
  coupon CSV import; finance P&L page loads
- a smoke test command app:smoke {url} that hits 20 key URLs (including /, /in/, /?choose=1,
  /sitemap.xml and /in/sitemap.xml) and checks status, title, canonical and hreflang; used after each deploy
- add browser tests to CI (separate job, can be slower)
Commit as "T-37 tests".
```

**Acceptance:** CI green including browser tests; `app:smoke https://staging...` passes.

### T-38 · Security review

**Model:** Opus · **Depends on:** T-37 · **Touches:** whatever the review finds

```
Do a security review of the whole app as if you were attacking it, then fix what you find:
OWASP top 10, mass assignment, authorisation on every Filament resource and Livewire action,
open redirect in /go/ (only allow URLs from stored programs/offers), SSRF in feed URLs, file
upload types, XSS in imported coupon HTML (sanitise), CSRF, rate limits, secrets in logs,
security headers (CSP, HSTS), cookie flags, composer audit and npm audit, 2FA bypass paths,
backup file exposure. Write docs/security.md with findings, fixes, and anything left for me.
Commit as "T-38 security".
```

**Acceptance:** `docs/security.md` lists no open high-severity item; securityheaders.com gives A on staging.

### T-39 · Backups and restore drill

**Model:** Sonnet · **Depends on:** T-05, B2 bucket (manual) · **Touches:** `config/backup.php`, `docs/operations.md`

```
Set up backups with spatie/laravel-backup:
- nightly at 02:30 IST: MySQL dump (mysqldump --single-transaction) + storage/app/public (logos, uploads) to Backblaze B2
  (S3 driver), encrypted with a password from env
- keep 7 daily, 4 weekly, 6 monthly; health check emails me if the newest backup is older than
  26 hours or larger/smaller than expected
- also enable Coolify's own scheduled MySQL backup to the same bucket as a second copy
- write a restore runbook in docs/operations.md and a command app:restore-drill that restores the
  latest backup into a scratch database and counts rows in key tables
Run the drill on staging and show me the output. Commit as "T-39 backups".
```

**Acceptance:** the restore drill on staging prints row counts matching the live database.

### T-40 · Monitoring, logs and alerts

**Model:** Haiku · **Depends on:** T-36, Sentry and UptimeRobot accounts (manual) · **Touches:** `config/logging.php`, `config/sentry.php`, `routes/web.php`

```
Add monitoring:
- sentry/sentry-laravel with DSN from env, performance sampling 10%, PII scrubbing
- spatie/laravel-health checks: database, redis, meilisearch, queue running, schedule running,
  disk space (alert at 80%), backup age, failed jobs; JSON endpoint /health/{secret} for
  UptimeRobot and a Filament health page
- daily log rotation, 14 days kept; JSON logs in production
- write the UptimeRobot monitors I need to create (URLs, keywords, intervals) in docs/operations.md
Commit as "T-40 monitoring".
```

**Acceptance:** stopping Redis on staging triggers a failed health check and an alert email within 5 minutes.

### T-41 · Production launch and DNS cutover

**Model:** Opus · **Depends on:** T-31, T-35 to T-40 · **Touches:** `docs/launch.md`, Coolify production app

**Goal:** switch justb4shopping.com to the new site with near-zero downtime and a rollback plan.

```
Write docs/launch.md as a minute-by-minute checklist for my launch night, then walk me through it
live. Include:
- T-7 days: lower Cloudflare DNS TTL; freeze coupon edits on the old site (or note to re-import)
- create the production Coolify app (separate DB from staging), set all production env values
  (APP_ENV=production, real keys), remove noindex/basic auth for production only
- run the India launch checklist (docs/COUNTRIES.md section 5) and set India to live
- final run of app:legacy-import on production, app:check-redirects against production host
  override, app:search-sync, sitemaps, create admin with 2FA
- switch the Cloudflare A record to the VPS; purge cache; run app:smoke on the live domain
- check the root behaviour on the live domain (from India you land on /in/ once; a crawler user
  agent gets the chooser), and that old URLs 301 to /in/ in one hop
- submit /sitemap.xml in Search Console and Bing, and add https://www.justb4shopping.com/in/ as
  a URL-prefix property; check robots.txt and a few URL inspections
- rollback: keep the old shared hosting live for 30 days; steps to point DNS back in 2 minutes
- first 48 hours watch list: 404 log, Sentry, /go/ click counts vs old site, network dashboards
Commit as "T-41 launch plan".
```

**Acceptance:** the live domain serves the new site, smoke test passes, clicks are recorded, and the old site is still reachable by its hosting URL for rollback.

### T-42 · First-week review

**Model:** Haiku · **Depends on:** T-41 plus 7 days of traffic · **Touches:** redirects, small fixes

```
It has been a week since launch. Using the 404 log, redirect hit counts, zero-result searches,
Sentry issues and the failed jobs list, give me a prioritised list of fixes (top 10). Fix the
small ones now (missing redirects, copy, minor bugs) and list the rest as follow-up tasks in
docs/PROGRESS.md. Commit as "T-42 week one fixes".
```

**Acceptance:** fewer than 20 daily 404s on old URLs; no unresolved Sentry errors affecting the redirect.

## Phase 2a: admin control center, coupons, price insight and alerts (T-43 to T-50, about 4 weeks)

Start Phase 2 only after T-42, when the MVP earns and is stable. Phase 2 was rewritten on 28 Nov 2026 to add 12 features, each controlled from the admin panel (see the Admin control map). Run T-44 before any other Phase 2 feature, because every later task plugs into it. Each task still runs as one session and adds an **Admin controls** line you can check in Filament.

### T-43 · Staff accounts and session control

**Model:** Sonnet · **Depends on:** T-08 · Do this first if you hire anyone.

```
Add staff management for the admin: invite by email (signed link, forced 2FA setup), super_admin
can reset another user's 2FA after re-entering their own code, list and revoke active sessions
(database session driver for admin), optional IP allow-list per role, auto-lock after 30 days
inactive. Audit everything. Tests. Commit as "T-43 staff accounts".
```

**Acceptance:** an invited editor must set up 2FA and cannot see the Finance cluster.

### T-44 · Admin control center: switches, settings, templates and approvals

**Model:** Opus · **Depends on:** T-08, T-36 · **Touches:** `app/Support/Features/*`, `app/Settings/*`, `app/Filament/Clusters/ControlCenter/*`, `app/Models/MessageTemplate.php`, `app/Models/ApprovalItem.php`

**Goal:** one place in Filament to switch any feature on or off, change its settings, edit message templates and approve queued items, so later tasks only register themselves.

```
Build the admin control center that every Phase 2 feature will plug into. Plan it first and show
me the design before coding.
- Feature switches with Laravel Pennant (database driver): states off / admins_only / on, optional
  per-country override (countries from the countries table, docs/COUNTRIES.md); a FeatureRegistry where each feature registers key, label, description,
  default state and the scheduled jobs it owns. Off hides routes/blocks (404 for routes) and makes
  its jobs skip with a log line. Blade directive @feature and middleware feature:{key}.
- Typed settings with spatie/laravel-settings: one settings class per feature (group), rendered on
  a Filament settings page with validation, help text and "reset to default".
- Message templates: table message_templates (key, channel email|whatsapp|telegram|push, locale,
  subject, body with {{variables}}, is_active); Filament editor with variable list, live preview
  with sample data and a "send test to me" action. A TemplateRenderer used by every sender.
- Approval inbox: approval_items (morph subject, queue name, status pending|approved|rejected,
  reason, reviewer, decided_at). One Filament page with a tab per queue and a count badge, bulk
  approve/reject, and an interface Approvable that features implement.
- Job schedule page: list every scheduled job from the registry with last run, next run, status
  and a pause/resume toggle stored in settings.
- Global kill switch "Pause all outbound messages" checked by every sender and poster.
- Permissions per cluster and per queue via Filament Shield; everything audited with Activitylog.
Seed the registry with the existing features (newsletter off). Tests for each state, per-country
override, template rendering and approval flow. Write docs/control-center.md explaining how a
new feature registers itself. Commit as "T-44 control center".
```

**Admin controls:** Control Center cluster with Feature switches, Settings, Templates, Approval inbox, Job schedule and the kill switch.

**Acceptance:** switching a test feature to "admins only" shows it to you and hides it in a private window; pausing a job makes its next run skip; a template preview renders with sample data.

### T-45 · Coupon success votes and verified badge

**Model:** Sonnet · **Depends on:** T-44, T-12, T-25 · **Touches:** `app/Livewire/CouponVote.php`, `app/Actions/Coupons/RecalculateCouponScore.php`, `app/Filament/Resources/CouponResource.php`

```
Add "Worked / Didn't work" voting on every coupon card and coupon page:
- coupon_votes (coupon, user nullable, session hash, ip hash, worked bool, reason nullable,
  created_at); one vote per coupon per user or session per 24 hours; rate limit per IP
- guests can vote; logged-in votes count double (weight in settings)
- RecalculateCouponScore: success rate over the last N days (setting, default 30), shown as
  "78% success, 23 votes"; last "worked" time ("Worked 2 hours ago")
- verified badge rule (settings): at least X votes (default 5) and success rate >= Y% (default
  70%) in the last 30 days, or manually verified by an admin; badge drops automatically when the
  rule fails, unless pinned by an admin
- auto-flag: success rate below Z% (default 30%) with at least X votes sends the coupon to the
  "Coupon reports" approval queue (T-44) with the reasons given; admin can expire, edit or keep it
- sort store pages by verified first, then success rate, then newest (switchable in settings)
Register feature key coupon_votes with its settings group. Tests for scoring, badge and flag.
Commit as "T-45 coupon votes".
```

**Admin controls:** Coupon votes settings (weights, thresholds, window), Coupon reports queue, manual verify/unverify and pin on the coupon edit page, votes report per store.

**Acceptance:** five "worked" votes on a coupon give it the verified badge; five "didn't work" votes move it into the Coupon reports queue.

### T-46 · Price history charts and "good time to buy" tags

**Model:** Sonnet · **Depends on:** T-44, T-23 · **Touches:** `app/Actions/Pricing/PriceInsight.php`, `app/Livewire/PriceHistoryChart.php`, `resources/views/components/buy-tag.blade.php`

```
UI follows docs/DESIGN.md (sections 6 badges, 7 product page item 5, 9 chart colours).
Extend the T-23 price history into a price insight feature:
- chart with 30 / 90 / 365-day and "all" ranges (ranges shown come from settings), lowest price
  per day across stores plus one line per store on toggle; mark all-time low, average and today
- Action PriceInsight(product) returns: lowest ever, 90-day average, 90-day low, days of history,
  sale cycles (repeated drops around the same dates, e.g. festival sales) and a tag:
  "Good time to buy" (today <= 90-day average minus A%, default 10%, or within B% of all-time low,
  default 3%), "Wait, price often drops" (a known sale cycle starts within C days, default 21),
  "Price just went up" (up more than D% in 7 days), or no tag
- no tag unless at least E days of history (default 30); tags never shown when prices are stale
  (older than the stale hours setting)
- store PriceInsight nightly in product_price_insights; show the tag on product cards, search
  results and the product page; add a Meilisearch filterable attribute "good_time_to_buy"
- admin can hide the tag per product or per category, and see a list of products per tag
Register feature key price_insight. Tests for each tag rule with fixed price series.
Commit as "T-46 price insight".
```

**Admin controls:** Price insight settings (A to E, stale hours, ranges), per-product and per-category hide toggle, "Products by tag" report.

**Acceptance:** a seeded product at 12% below its 90-day average shows "Good time to buy"; changing A to 15% in settings removes the tag after the nightly job (or a "Recalculate now" button).

### T-47 · Watchlist for products, coupons and stores

**Model:** Sonnet · **Depends on:** T-44, T-25 · **Touches:** `app/Models/WatchlistItem.php`, `app/Livewire/WatchButton.php`, `resources/views/account/watchlist.blade.php`

```
UI follows docs/DESIGN.md (watchlist heart in header and cards, Saved tab in bottom nav).
Replace the simple wishlist idea with a general watchlist:
- watchlist_items (user, watchable morph: product, store, coupon category, later flight_route
  and hotel_city, target_price nullable, notify_on json, created_at); limit per user in settings
- heart/"Watch" button on product cards, product page, store page; guests are asked to log in,
  and the item is added after login
- /account/watchlist with tabs per type, current lowest price, change since added, price insight
  tag (T-46), target price editor and remove
- the watchable types are a registry, so travel (T-51) adds flight routes and hotel cities later
- Filament: Watchlists report (most watched products and stores) and a user's watchlist on the
  site user page
Register feature key watchlist. Tests. Commit as "T-47 watchlist".
```

**Admin controls:** Watchlist settings (item limit, enabled types), Most watched report.

**Acceptance:** a logged-in user can watch a product with a target price and see it on /account/watchlist; turning the "store" type off hides the Watch button on store pages.

### T-48 · Notification hub: email, web push and WhatsApp

**Model:** Opus · **Depends on:** T-44, T-47 · **Touches:** `app/Notifications/*`, `app/Messaging/Channels/*`, `public/sw.js`, `app/Filament/Pages/NotificationChannels.php`

**Goal:** one sending layer for all user messages, with consent, caps and a delivery log, so alerts, festival reminders and cashback updates never talk to providers directly.

```
Build the notification hub:
- channels: email (existing mailer), web push (minishlink/web-push, VAPID keys from env, a small
  service worker public/sw.js that only handles push and notificationclick), WhatsApp (driver
  interface with a WhatsApp Cloud API driver; template messages only, template names from
  message_templates)
- consent: notification_preferences per user and channel and per message type (price_drop,
  coupon, festival, cashback, newsletter); WhatsApp needs explicit opt-in with phone verification
  by OTP over WhatsApp; one-click unsubscribe per type in every message
- rules from settings: max messages per user per day per channel, quiet hours (default 22:00 to
  08:00 IST, queue until morning), digest grouping, per-channel on/off, kill switch from T-44
- delivery log: notification_deliveries (user, channel, type, template, status, provider id,
  error, cost estimate); WhatsApp delivery and read webhooks update status
- Filament: Channels page (status, provider keys masked, test send), Delivery log with filters,
  monthly WhatsApp cost estimate vs budget setting with an alert at 80%
- every sender goes through SendUserMessage(user, type, templateKey, data)
Register feature keys notify_email, notify_push, notify_whatsapp (WhatsApp off by default).
Tests with fakes for every channel, caps, quiet hours and consent. Commit as "T-48 notification hub".
```

**Admin controls:** Channels page (on/off, keys, test send), templates per channel (T-44), caps and quiet hours, WhatsApp budget, Delivery log.

**Acceptance:** a test user who opted in gets a push and a WhatsApp test message; a second message inside quiet hours waits until 08:00; the kill switch stops both.

### T-49 · Price-drop and coupon alerts

**Model:** Sonnet · **Depends on:** T-46, T-48 · **Touches:** `app/Jobs/EvaluateAlerts.php`, `app/Actions/Alerts/*`

```
Turn the watchlist into alerts using the notification hub:
- after each ingestion run, EvaluateAlerts finds watched products where: lowest price <= target
  price, or dropped >= P% (default 10%) and >= Rs R (default 200) since the last alert, or got a
  "Good time to buy" tag; watched stores get a new verified coupon or a coupon with a higher
  discount than any current one
- cooldown per item (default 48 hours), instant or daily digest per user preference, channels
  allowed per alert type (setting)
- messages use templates price_drop and new_coupon with /go/ links carrying sub_id tag "alert"
  so earnings per alert show in finance
- Alert rules page in Filament (P, R, cooldown, allowed channels) and an Alert log with clicks
  and estimated earnings per alert type
Register feature key alerts. Tests for each trigger and the cooldown. Commit as "T-49 alerts".
```

**Admin controls:** Alert rules (thresholds, cooldown, channels per type), Alert log with clicks and earnings, templates price\_drop and new\_coupon.

**Acceptance:** lowering a test offer's price sends one alert on the user's chosen channel with the right product; a second drop within 48 hours sends nothing.

### T-50 · Installable web app (PWA)

**Model:** Sonnet · **Depends on:** T-48

```
Use the palette and icons from docs/DESIGN.md for the manifest and splash.
Make the public site an installable PWA: manifest (start_url / so the country rules apply), icons, extend public/sw.js from T-48 with
Workbox: offline fallback page and stale-while-revalidate for listing pages, never caching /go/,
/account or admin. Install prompt shown after the second visit (setting). Lighthouse PWA checks
pass. Commit as "T-50 pwa".
```

**Admin controls:** PWA switch and install prompt setting.

**Acceptance:** "Add to home screen" works on Android Chrome, and the offline page shows with the network off.

## Phase 2b: travel, offer hubs, cards and IPOs (T-51 to T-55, about 3 weeks)

This block adds travel with fare watching, the bus, cab and food hubs, a card and bank offer database with "price with your card", and full IPO pages.

### T-51 · Flights and hotels with fare watchlist

**Model:** Sonnet · **Depends on:** T-13, T-47, T-49, Travelpayouts approval (manual)

```
UI follows docs/DESIGN.md section 7 (Offer hubs, card offers, IPO, travel) and section 6 cards.
Add a TravelpayoutsDriver (deeplinks with marker and sub_id) and travel pages: /flights with a
search form (from, to, dates) that shows Travelpayouts results via their Data API (cached prices)
with Buy through /go/, popular route landing pages (e.g. /flights/delhi-to-mumbai) generated
from a routes table for SEO, and /hotels with city pages using their hotel widget or API.
Add an AgodaDriver for hotel links when the Agoda account exists (skip cleanly if not).
Register watchable types flight_route (with month and max fare) and hotel_city (with dates and
max nightly price) in the T-47 watchlist; a fare job refreshes watched routes every N hours
(setting) and sends fare_drop alerts through the T-49 rules. Travel coupons from existing
networks appear on these pages. Filament: Routes, Cities, Fare alert rules. Feature keys
travel_flights, travel_hotels. Tests with fixtures. Commit as "T-51 travel".
```

**Admin controls:** Routes and Cities (add, feature, noindex), fare refresh hours, fare drop threshold, travel switches.

**Acceptance:** /flights/delhi-to-mumbai shows cached fares and a working outbound link; watching the route and lowering a fixture fare sends a fare alert.

### T-52 · Offer hubs: bus, cab, food delivery, recharge

**Model:** Haiku · **Depends on:** T-11, T-12, T-44

```
UI follows docs/DESIGN.md section 7 (Offer hubs) and section 6 cards.
Add a "vertical" field to stores and deals (shopping, travel, bus, cab, food, quick_commerce,
recharge, finance) and hub pages /offers/{vertical} reusing the existing store and coupon
components, with their own SEO templates and FAQ blocks. Add an EarnKaroDriver following
docs/affiliate.md (link conversion only if it has no offers API). Filament: filter by vertical,
hub settings (title, intro, order of stores, on/off per hub). Tests. Commit as "T-52 offer hubs".
```

**Admin controls:** each hub's switch, title, intro, FAQ and store order.

**Acceptance:** /offers/food lists Swiggy and Zomato coupons once those stores are tagged; switching the food hub off returns 404.

### T-53 · Card and bank offer database

**Model:** Sonnet · **Depends on:** T-44, T-23 · **Touches:** `app/Models/{Bank,Card,BankOffer}.php`, `app/Filament/Clusters/Cards/*`

**Goal:** a clean, admin-managed database of banks, cards and bank offers that the card-aware price (T-54), festival hubs and credit card pages all read from.

```
Add the card and bank offer database:
- banks (name, logo, slug), cards (bank, name, network visa/mastercard/rupay/amex, type
  credit/debit, variant, annual fee, joining fee, image, apply_program_id nullable for CPA via /go/)
- bank_offers: store (or "all stores"), category nullable, bank, card filter (all cards of the
  bank, a card type, a network, or listed cards), benefit type (instant_discount, cashback,
  no_cost_emi, reward_multiplier), percent or flat value, max discount, min order, valid days of
  week, starts_at, ends_at, usage limit text, terms, source url, status draft|live|expired
- Filament Cards cluster: Banks, Cards, Bank offers with CSV import and export (template file
  provided), duplicate detection, "expiring in 3 days" and "waiting for review" lists, one-click
  clone for next month's offer, auto-expire job
- public /credit-cards listing with filters (fee, network, bank), card pages with benefits and
  apply links through /go/, simple compare (2 to 3 cards), and bank offers shown on store pages
Feature keys bank_offers, credit_cards. Tests. Commit as "T-53 card database".
```

**Admin controls:** Banks, Cards, Bank offers (CRUD, CSV import, review queue, expiry list, clone), credit card page switches.

**Acceptance:** importing a 20-row CSV of offers creates them as drafts; publishing one shows it on the Amazon store page.

### T-54 · Card-aware final price ("price with your card")

**Model:** Opus · **Depends on:** T-53, T-25 · **Touches:** `app/Actions/Pricing/EffectivePrice.php`, `app/Livewire/MyCards.php`, `app/Models/UserCard.php`

**Goal:** visitors pick the cards they own and every price shows what they will really pay after the best bank offer.

```
UI follows docs/DESIGN.md section 7 (product buy box effective price) and section 6 (x-price).
Extend EffectivePrice with cards:
- "My cards" picker: search the cards table and select cards (never ask for card numbers or any
  card data, only which product they hold); saved in user_cards for logged-in users, in a cookie
  for guests, and synced on login
- EffectivePrice(offer, cards) applies the best coupon (existing) then the best eligible bank
  offer for those cards: checks store, category, card filter, min order, max discount, day of
  week and dates; cashback and reward offers are shown as "effective" with a label, never mixed
  silently with instant discounts (setting: which benefit types count in the main price)
- product page: per-store row shows "Rs X with your HDFC Millennia" plus a breakdown popover;
  if the visitor has no cards, show the best card for this product and an apply link (switchable)
- search results and product cards sort by card-aware price when the visitor has cards
- unit tests with fixed offers for every rule, including two offers on the same card and expired
  offers; cache key includes a hash of the chosen cards
Feature key card_price, with a per-store exclude list in settings. Commit as "T-54 card price".
```

**Admin controls:** card price switch, benefit types that count, per-store exclude list, best-card hint on/off.

**Acceptance:** with an HDFC card selected, a product with a matching 10% offer (max Rs 1,500) shows the right final price and breakdown; without cards it shows the best-card hint.

### T-55 · IPO pages: calendar, GMP, allotment status and broker offers

**Model:** Sonnet · **Depends on:** T-44, T-13, Upstox developer app (manual)

```
UI follows docs/DESIGN.md section 7 (IPO: table on desktop, cards on mobile, status badges).
Add an IPO section using the Upstox IPO API (key from env): upcoming, open, closed and listed IPOs
(mainboard and SME) with dates, price band, lot size and live subscription where available; sync
job every 2 hours on open days, daily otherwise; pages /ipo and /ipo/{slug} with SEO and FAQ schema.
- GMP: ipo_gmp_entries (ipo, value, source, recorded_at) entered by admin or from an optional
  feed driver; shown only when the gmp switch is on, always labelled "unofficial grey market
  estimate, not advice" with the time of the last update; GMP history mini chart
- allotment status: registrars table (KFin Technologies, MUFG Intime (formerly Link Intime),
  Bigshare, Skyline and others) with their allotment check URL; admin picks the registrar per
  IPO and the page shows "Check allotment" with the date and the right link (no scraping of
  registrar sites)
- broker offers: demat programs (Upstox, Angel One, Groww, Zerodha) with benefits, order and
  "Open demat account" buttons through /go/, managed in Filament
- IPO alerts: users can watch an IPO (T-47) for "opens tomorrow", "allotment today", "listing
  today" messages through T-48
- disclaimer text from settings on every IPO page (facts only, no advice wording)
Feature keys ipo, ipo_gmp. Tests with fixtures. Commit as "T-55 ipo".
```

**Admin controls:** IPOs (edit, feature, hide), GMP entries and switch, Registrars, Broker offers and order, disclaimer text, IPO alert templates.

**Acceptance:** /ipo lists this week's IPOs with correct dates from the API; an IPO with a registrar set shows a working "Check allotment" link; turning GMP off hides it everywhere.

## Phase 2c: festivals, SEO pages and channels (T-56 to T-60, about 2.5 weeks)

This block turns the price and deal data into traffic: scheduled festival hubs, auto-built "Best X under Rs Y" pages, a newsletter and auto-posting to Telegram and WhatsApp.

### T-56 · Festival hubs with countdown and campaign calendar

**Model:** Sonnet · **Depends on:** T-44, T-52, T-53

```
UI follows docs/DESIGN.md (festival banner slot with fixed height, section 7 Home item 2).
Add festival and sale hubs (Diwali, Big Billion Days, Great Indian Festival, IPL, Republic Day,
End of Reason Sale and any I add):
- festivals (name, slug, year, store nullable, starts_at, ends_at, early_access_at, countdown
  target, banner images desktop/mobile, colour, intro, FAQ, SEO fields, status draft|scheduled|
  live|ended) and festival_items (morph: store, coupon, deal, bank_offer, product, ordered, pinned)
- evergreen URL per festival (/sale/big-billion-days) that keeps its rankings each year; the
  current year's edition shows, past editions are archived below
- page: countdown before start, "live now" with a timer to the end, best bank offers for that
  sale (T-53), top deals by clicks, price insight tags on products (T-46), "Remind me" button that
  watches the festival and sends festival_start through T-48
- scheduler: auto publish at starts_at minus N days (setting), switch hero banner on the home page
  during live dates, auto end and archive
- Filament: Festivals resource with item picker, a Campaign calendar page (month view of all
  festivals and their states), clone last year's festival
Feature key festivals. Tests for the scheduler states. Commit as "T-56 festivals".
```

**Admin controls:** Festivals (create, clone, schedule, pick items, banners), Campaign calendar, home banner takeover switch, festival reminder template.

**Acceptance:** a festival scheduled for tomorrow shows a countdown today, goes live on its own at the start time and shows in the calendar.

### T-57 · Auto-generated "Best X under Rs Y" pages

**Model:** Sonnet · **Depends on:** T-46, T-28, T-29, T-24

```
UI follows docs/DESIGN.md sections 6, 7 and 10.
Generate SEO pages from price data:
- page_rules (category, price steps e.g. 10000,15000,20000,30000, filters json e.g. brand or
  spec, min products default 5, max products 10, ranking weights: rating, discount, price
  insight, popularity) -> generated_pages (rule, url /best/mobiles-under-20000, products snapshot,
  status, last_built_at, indexable)
- nightly build: pick products in stock with fresh prices under the step; rank by weights; write
  title and H1 from a template ("Best mobiles under Rs 20,000 in {month year}"); intro and FAQ
  drafted by the T-24 AI client into the approval queue (pages publish with a template intro
  until a draft is approved)
- quality guard: a page with fewer than min products is noindex and left out of the sitemap;
  pages that change less than 20% stay with the same lastmod
- page shows a comparison table, price insight tags, card price when known, "updated on" date,
  Product and ItemList schema, links between neighbouring price steps
- Filament: Page generator rules, Generated pages (preview, rebuild, noindex, delete, pin a
  product), report of clicks and earnings per page
Feature key best_pages. Tests for building, ranking and the noindex guard. Commit as "T-57 best pages".
```

**Admin controls:** generator rules (categories, steps, weights, minimums), generated pages (preview, rebuild, noindex, delete, pin), AI intro approvals.

**Acceptance:** a rule for mobiles with steps 15,000 and 20,000 builds two pages with at least 5 products each, both in the sitemap; a third step with 2 products is noindex.

### T-58 · Deal newsletter

**Model:** Haiku · **Depends on:** T-48

```
Add a newsletter on the notification hub: subscribe form with double opt-in, weekly digest of
top deals and coupons (chosen by clicks and admin picks) sent as type "newsletter" in batches,
unsubscribe, open/click tracking through /go/ sub_id "newsletter". Filament page to pick items,
preview, schedule and send; template from T-44. Commit as "T-58 newsletter".
```

**Admin controls:** newsletter switch, send day and time, item picks, template, subscribers list.

**Acceptance:** a preview email renders and a scheduled test send reaches Mailpit.

### T-59 · Telegram and WhatsApp channel auto-posting

**Model:** Sonnet · **Depends on:** T-44, T-46, T-48 · **Touches:** `app/Channels/Posters/*`, `app/Jobs/DetectLootDeals.php`

```
Auto-post loot deals to my channels:
- channels table (type telegram|whatsapp_channel, name, chat id, bot token encrypted, active)
- DetectLootDeals runs every 15 minutes: offers whose price dropped >= L% (default 40%) or hit
  an all-time low, coupons newly verified with discount >= M%, and deals marked "loot" by an
  admin; filters from rules: stores, categories, min price, min discount, exclude list
- posting rules per channel: max posts per hour (default 6), quiet hours, no repeat of the same
  product within 24 hours, auto-post or "approve first" (goes to the T-44 approval queue)
- post template per channel with image, price, MRP, discount, price insight tag, coupon code and
  a short /go/ link with sub_id "telegram" or "whatsapp" so earnings per channel show in finance
- Telegram: post with the Bot API (sendPhoto with caption and button). WhatsApp Channels have
  no public posting API as far as I know (check the current Meta docs first and tell me): if
  that is still true, put WhatsApp posts in a "Ready to post" queue with copy-text and image
  download, and track the link clicks
- respects the global kill switch
Feature key channel_posting. Tests with a faked Telegram API. Commit as "T-59 channel posting".
```

**Admin controls:** Channels, Posting rules (thresholds, stores, categories, posts per hour, quiet hours, auto or approve), post templates, Post queue, earnings per channel.

**Acceptance:** a 50% price drop on a test product posts once to a test Telegram channel with a working link; with "approve first" it waits in the queue instead.

### T-60 · AI content helpers for SEO

**Model:** Sonnet · **Depends on:** T-24, T-44

```
Using the existing app/AI client (claude-haiku-5-5, Batch API), add Filament actions that draft
store descriptions, store FAQs, category intros, festival intros and deal titles from facts we
hold. Drafts go to the T-44 approval queue "AI drafts"; nothing publishes without my approval.
Same budget guard as T-24, with a monthly AI budget setting. Commit as "T-60 ai content".
```

**Admin controls:** AI drafts queue, monthly AI budget, which content types can be drafted.

**Acceptance:** 20 store FAQ drafts appear in the queue; approving one shows it with FAQ schema.

## Phase 2d: cashback and rewards (T-61 to T-62, about 1.5 weeks)

Cashback shares part of your confirmed commission with users. It brings repeat visits but adds money risk, so it is built as a ledger with admin approval at every payout, and it stays off until you have checked network terms and tax with your CA.

### T-61 · Cashback ledger, rates and user wallet

**Model:** Opus · **Depends on:** T-27, T-32, T-44, T-25 · **Touches:** `app/Cashback/*`, `app/Models/{CashbackRate,LedgerEntry}.php`, `resources/views/account/cashback.blade.php`

**Goal:** an exact, append-only record of what each user has earned, tied to real network conversions.

```
Build cashback as a double-entry ledger. Plan it first; this is money logic.
- cashback_rates: store or network program, user share (percent of our commission, or flat
  rupees), valid from/to, is_active; a program-level flag cashback_allowed (default false) that I
  set after checking each network's terms; no cashback on programs where it is false
- clicks by logged-in users carry the user id; when T-27 imports a conversion for that click,
  create a pending ledger entry = our commission x user share (rounded down to the paisa)
- states follow the network: pending -> confirmed (after the network approves AND a hold period
  setting, default 30 days, passes) -> available; rejected or reversed conversions write a
  reversing entry, never an update or delete
- ledger_entries are append-only (DB trigger or model guard), balances computed from entries;
  accounts: user_pending, user_available, user_paid, company_cashback_expense
- bonuses: sign-up bonus and referral bonus (both off by default, amounts in settings), which
  only become available after the user's first confirmed cashback
- /account/cashback: balances, list of orders with store, date, status and expected date;
  "missing cashback" claim form (order id, date, amount, screenshot) into the approval queue
- Filament: Cashback rates, Ledger viewer per user, Missing cashback claims queue, a report of
  cashback paid vs commission earned per month (feeds T-33 P&L as an expense)
Feature key cashback (off by default). Property tests: balances always equal the sum of entries,
reversals restore balances. Commit as "T-61 cashback ledger".
```

**Admin controls:** Cashback rates per store or program, cashback\_allowed per program, hold period, bonus amounts, Missing cashback claims queue, ledger viewer, cashback vs commission report.

**Acceptance:** a test conversion for a logged-in click creates a pending entry; approving it in the network import and waiting the hold period (time-travel in the test) makes it available; a reversal brings the balance back.

### T-62 · Cashback withdrawals, payout approval and fraud checks

**Model:** Opus · **Depends on:** T-61, T-43, T-48 · **Touches:** `app/Cashback/Payouts/*`, `app/Cashback/Fraud/*`

```
Add withdrawals and fraud control:
- withdrawal request from available balance: minimum amount (setting, default Rs 250), methods
  UPI or bank transfer (RazorpayX Payouts or Cashfree Payouts driver, keys from env) and Amazon
  gift card as manual; verify the UPI id or bank account with the provider's validation call
- every withdrawal goes to the "Withdrawals" approval queue; nothing is paid automatically unless
  an auto-approve rule (off by default) matches: amount below Rs X and user risk score below Y
- approve -> payout API call -> ledger entry user_available -> user_paid; failures reverse and notify
- fraud checks that raise a risk score and add reasons: several accounts on one device
  fingerprint, UPI id or bank account; self-referral; clicks from data-centre IPs or VPN ranges;
  very high click-to-order ratio; orders cancelled after confirmation; new account withdrawing
  within N days; each rule has a weight and threshold in settings
- freeze account action (blocks withdrawals and new cashback, keeps the ledger), with reason, audit
- user messages for withdrawal requested, paid and failed through T-48 templates
- monthly export for your CA: withdrawals by user with PAN where collected (collect PAN above a
  yearly total set in settings)
Tests for every fraud rule, approval, failure reversal and freeze. Commit as "T-62 cashback payouts".
```

**Admin controls:** Withdrawals queue (approve, reject, hold), auto-approve rule, minimum withdrawal, payout methods on/off, fraud rule weights and thresholds, Fraud review list, freeze or unfreeze account, CA export.

**Acceptance:** a Rs 300 withdrawal appears in the queue with a risk score; approving it calls the faked payout API and moves the money to paid; a second account on the same UPI id is flagged.

## Phase 2e: API, browser extension, Hindi, second country and scale (T-63 to T-67, about 3.5 weeks)

This block takes the site beyond the browser tab: a public API, a browser extension built on it, Hindi, then a second country.

### T-63 · Public API for the mobile app and extension

**Model:** Sonnet · **Depends on:** T-49, T-54, T-61

```
Create /api/v1 using the existing Actions (no duplicated logic): search, product (with price
insight and card price), offers, stores, coupons and votes, deals, categories, watchlist, alerts
and preferences, my cards, cashback balance and orders, festivals, IPOs, auth via Sanctum tokens.
Every content endpoint takes ?country= (default from the user's saved country, else in) and
returns money with its currency.
Add an endpoint for the extension: GET /api/v1/extension/lookup?url= that returns the store, the
best coupons and cheaper offers for a product URL. API Resources, rate limits, versioning, and
Scribe docs at /docs/api (admin only). Each endpoint respects its feature switch. Feature tests
per endpoint. Commit as "T-63 api".
```

**Admin controls:** API switch, rate limits per token type, list and revoke API tokens.

**Acceptance:** Scribe docs list every endpoint; turning a feature off makes its endpoint return 404.

### T-64 · Browser extension for coupons and cheaper prices

**Model:** Sonnet · **Depends on:** T-63, Chrome Web Store account (manual) · **Touches:** `extension/*` (new folder in the repo)

```
Build a Manifest V3 browser extension (Chrome first, Firefox build from the same code) in
extension/ with Vite and TypeScript:
- on supported store domains only (list fetched from /api/v1/extension/config, cached 6 hours),
  calls the lookup endpoint for the current product URL and shows a small badge: "3 coupons" or
  "Rs 1,200 cheaper on Flipkart"; a popup lists coupons (copy code) and cheaper offers
- never auto-applies codes, never rewrites links or sets affiliate cookies by itself; outbound
  links open only when the user clicks, through /go/ with sub_id "extension"
- the config respects a per-program flag extension_allowed (default false) so stores whose
  program bans extension traffic are skipped; also respects the extension feature switch
- no browsing history leaves the browser except the current URL on supported stores, said
  plainly in the privacy policy page and the store listing; optional login with the site account
  for watchlist and cashback
- build script producing zip files for the Chrome Web Store and Firefox Add-ons, and a
  docs/extension.md with the publishing steps I must do by hand
Tests for the content script logic with Vitest. Commit as "T-64 extension".
```

**Admin controls:** extension switch, supported stores list, extension\_allowed per program, badge and popup text, minimum saving to show "cheaper elsewhere".

**Acceptance:** on an Amazon product page in a test profile the badge shows the coupon count; clicking an offer goes through /go/ with sub\_id "extension"; a store with extension\_allowed off shows nothing.

### T-65 · Regional languages, starting with Hindi

**Model:** Opus · **Depends on:** T-28, T-44, T-60

```
Fonts: docs/DESIGN.md section 4 (Noto Sans Devanagari only on /in/hi/ pages).
Add multi-language support with Hindi first. URL scheme: the language goes after the country,
/in/hi/... (English has no language segment, docs/COUNTRIES.md section 1); hreflang hi-IN next to
en-IN. Explain any SEO trade-off before coding.
- UI strings in lang/{locale}.json via __(); content fields (store description, category intro,
  page bodies, festival text, SEO fields, FAQ) translatable with spatie/laravel-translatable;
  product names stay as the store gives them
- languages table (code, name, native name, is_active, is_default); a language switcher; no
  forced redirect by browser language, only a one-time suggestion banner
- hreflang alternates and per-locale sitemaps; untranslated content pages fall back to English
  and are noindex in Hindi until translated (avoid thin duplicate pages)
- Filament Translations: list missing strings per locale, inline edit, import/export JSON, and
  "Draft with AI" for missing strings and content fields using the T-24 client in batch; drafts
  go to the "Translations" approval queue
- message templates (T-44) get a locale, and users can pick their message language
- Devanagari font subset loaded only on /in/hi/ pages; check Core Web Vitals stay green
Feature key locale_hi. Tests for routing, fallback, hreflang and the noindex rule.
Commit as "T-65 hindi".
```

**Admin controls:** Languages (on/off, default), Translations editor, missing strings list, AI translation drafts queue, per-locale templates.

**Acceptance:** /in/hi/ shows the home page in Hindi with hreflang pairs; an untranslated store page in Hindi is noindex; turning Hindi off removes the /in/hi/ routes and sitemap.

### T-66 · Second country

**Model:** Opus · **Depends on:** T-65, T-29 · You choose the country first (the source map suggests UAE, Singapore, Malaysia or Indonesia).

```
Launch <COUNTRY> (code <cc>) on the multi-country foundation that already exists since the MVP
(docs/COUNTRIES.md: /{cc}/ prefix, root chooser and detection, switcher, hreflang, per-country
sitemaps, launch checklist). This task adds what a second live country needs:
- per-country stores, networks (add drivers for the networks that cover it, e.g. Admitad, Involve
  Asia, Impact, Awin, following docs/affiliate.md), legal pages and SEO defaults for <cc>
- exchange_rates filled daily from a free source; finance reports split by country and currency
  with INR conversion at the stored daily rate
- cross-country price view on product pages (docs/COUNTRIES.md section 7)
- per-country feature switches from T-44 reviewed for <cc>
- verify hreflang pairs between /in/ and /<cc>/ for stores and products that exist in both, and
  that the root sends visitors from <cc> to /<cc>/ once
Run the <cc> launch checklist before setting it live. Tests.
Commit as "T-66 multi-country".
```

**Admin controls:** Countries (on/off), per-country feature switches, per-country networks and stores, exchange rates.

**Acceptance:** /<cc>/ pages show local-currency prices and only that country's stores; hreflang pairs validate; a visitor from <cc> lands on /<cc>/ from the root; a feature switched off for <cc> stays on for India.

### T-67 · Scale up when traffic grows

**Model:** Sonnet · **Depends on:** real traffic data

```
Traffic has grown (<PASTE GA AND SERVER NUMBERS>). Profile the app, then: move to Laravel Octane
(FrankenPHP) if it helps, add a read replica or move Meilisearch to its own small VPS if CPU-bound,
move notification and channel queues to their own worker, and write the new server layout in
docs/operations.md with monthly cost. Commit as "T-67 scale".
```

**Acceptance:** p95 stays under 400 ms at twice the current peak in a k6 run.

**Later, not planned yet:** native mobile app (Ionic + Capacitor on the T-63 API), more regional languages (Tamil, Telugu, Marathi, Bengali reuse T-65), ferry tickets (no affiliate programs found), and showing review text copied from other sites (legal risk).

## Task tracker

The MVP is 42 tasks (about 11 weeks at roughly one task a day), and Phase 2 now has 25 (about 14 weeks), 67 in all. 18 tasks need Opus, 7 can run on Haiku, and the other 42 use Sonnet. Phase 2 was renumbered on 28 Nov 2026: old T-44 to T-54 moved to new numbers, so use this table and the headings above, not older copies. Change the Status as you go.

**MVP and launch (T-01 to T-42)**

| # | Task | Model | Depends on | Status |
| --- | --- | --- | --- | --- |
| T-01 | Create Laravel project and repo | Sonnet | none | Not started |
| T-02 | Local development environment | Sonnet | T-01 | Not started |
| T-03 | Project rules, quality tools, CI | Sonnet | T-02 | Not started |
| T-04 | VPS hardening and Coolify | Sonnet | VPS bought | Not started |
| T-05 | Staging deploy via Coolify and Cloudflare | Sonnet | T-03, T-04 | Not started |
| T-06 | Database schema | Opus | T-03 | Not started |
| T-07 | Filament admin with mandatory 2FA | Opus | T-06 | Not started |
| T-08 | Roles, audit log, login alerts | Sonnet | T-07 | Not started |
| T-09 | Public layout and components | Sonnet | T-03 | Not started |
| T-10 | Admin: stores, categories, networks | Sonnet | T-06, T-08 | Not started |
| T-11 | Admin: coupons and deals | Sonnet | T-10 | Not started |
| T-12 | Public pages | Sonnet | T-09, T-11 | Not started |
| T-13 | Affiliate network drivers | Opus | T-06, T-10 | Not started |
| T-14 | /go/ redirect and click tracking | Opus | T-13 | Not started |
| T-15 | Best-commission selection | Opus | T-14 | Not started |
| T-16 | Coupon import (Admitad, Cuelinks) | Sonnet | T-13, T-11 | Not started |
| T-17 | vCommission and INRDeals | Haiku | T-16 | Not started |
| T-18 | Product catalog and search index | Sonnet | T-06, T-10 | Not started |
| T-19 | Price feed ingestion | Opus | T-18, T-13 | Not started |
| T-20 | Amazon and Flipkart connectors | Sonnet | T-19 | Not started |
| T-21 | Product matching across stores | Opus | T-19 | Not started |
| T-22 | Search page | Sonnet | T-18, T-12 | Not started |
| T-23 | Product page with price comparison | Sonnet | T-21, T-15 | Not started |
| T-24 | AI review summary | Sonnet | T-23 | Not started |
| T-25 | User reviews and moderation | Sonnet | T-23 | Not started |
| T-26 | Similar products | Sonnet | T-21 | Not started |
| T-27 | Earnings import | Opus | T-14, T-17 | Not started |
| T-28 | SEO foundations | Sonnet | T-12, T-23 | Not started |
| T-29 | Sitemaps and schema markup | Sonnet | T-28, T-25 | Not started |
| T-30 | Migrate CodeIgniter data | Opus | T-06, T-11 | Not started |
| T-31 | Old URL 301 redirects | Sonnet | T-30, T-12 | Not started |
| T-32 | Finance: earnings and payouts | Sonnet | T-27, T-08 | Not started |
| T-33 | Finance: expenses and P&L | Sonnet | T-32 | Not started |
| T-34 | Admin dashboard and daily email | Haiku | T-32, T-22 | Not started |
| T-35 | Performance and caching | Sonnet | T-23, T-31 | Not started |
| T-36 | Jobs, schedule, Horizon | Haiku | T-34 | Not started |
| T-37 | Tests and browser tests | Sonnet | T-34 | Not started |
| T-38 | Security review | Opus | T-37 | Not started |
| T-39 | Backups and restore drill | Sonnet | T-05 | Not started |
| T-40 | Monitoring and alerts | Haiku | T-36 | Not started |
| T-41 | Production launch | Opus | T-31, T-35 to T-40 | Not started |
| T-42 | First-week review | Haiku | T-41 | Not started |

**Phase 2 (T-43 to T-67)**

| # | Task | Model | Depends on | Status |
| --- | --- | --- | --- | --- |
| T-43 | Staff accounts and sessions | Sonnet | T-08 | Not started |
| T-44 | Admin control center | Opus | T-08, T-36 | Not started |
| T-45 | Coupon votes and verified badge | Sonnet | T-44, T-12, T-25 | Not started |
| T-46 | Price history and good-time-to-buy tags | Sonnet | T-44, T-23 | Not started |
| T-47 | Watchlist | Sonnet | T-44, T-25 | Not started |
| T-48 | Notification hub (email, push, WhatsApp) | Opus | T-44, T-47 | Not started |
| T-49 | Price-drop and coupon alerts | Sonnet | T-46, T-48 | Not started |
| T-50 | PWA | Sonnet | T-48 | Not started |
| T-51 | Flights and hotels with fare watchlist | Sonnet | T-13, T-47, T-49 | Not started |
| T-52 | Bus, cab, food offer hubs | Haiku | T-11, T-12, T-44 | Not started |
| T-53 | Card and bank offer database | Sonnet | T-44, T-23 | Not started |
| T-54 | Card-aware final price | Opus | T-53, T-25 | Not started |
| T-55 | IPO pages: GMP, allotment, brokers | Sonnet | T-44, T-13 | Not started |
| T-56 | Festival hubs and campaign calendar | Sonnet | T-44, T-52, T-53 | Not started |
| T-57 | Best X under Rs Y pages | Sonnet | T-46, T-28, T-29, T-24 | Not started |
| T-58 | Deal newsletter | Haiku | T-48 | Not started |
| T-59 | Telegram and WhatsApp auto-posting | Sonnet | T-44, T-46, T-48 | Not started |
| T-60 | AI content helpers | Sonnet | T-24, T-44 | Not started |
| T-61 | Cashback ledger and rates | Opus | T-27, T-32, T-44, T-25 | Not started |
| T-62 | Cashback payouts and fraud checks | Opus | T-61, T-43, T-48 | Not started |
| T-63 | Public API v1 | Sonnet | T-49, T-54, T-61 | Not started |
| T-64 | Browser extension | Sonnet | T-63 | Not started |
| T-65 | Hindi and regional languages | Opus | T-28, T-44, T-60 | Not started |
| T-66 | Second country | Opus | T-65, T-29 | Not started |
| T-67 | Scale up | Sonnet | traffic data | Not started |
