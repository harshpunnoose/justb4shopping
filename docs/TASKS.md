# JustB4Shopping task list (T-01 to T-67)

Run the tasks in number order, one task per fresh Claude Code session. Open a task file, follow its "How to run" steps and paste its prompt. Change **Status** here as you go (Not started, In progress, Done).

- Detailed spec: [SPEC.md](SPEC.md)
- Things only you can do (accounts, VPS, affiliate sign-ups): [MANUAL-STEPS.md](MANUAL-STEPS.md)
- Full build plan, verbatim: [BUILD-PLAN.md](BUILD-PLAN.md) (online: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY)
- One line per finished task: [PROGRESS.md](PROGRESS.md)
- Country URLs, detection and SEO rules (every page lives under `/{country}/` from the MVP): [COUNTRIES.md](COUNTRIES.md)

Totals: 67 tasks (MVP and launch T-01 to T-42, about 11 weeks; Phase 2 T-43 to T-67, about 14 weeks). 18 Opus, 7 Haiku, 42 Sonnet.


## Phase 0: foundation (T-01 to T-05, about 1 week)

| # | Task | Model | Depends on | Status |
| --- | --- | --- | --- | --- |
| T-01 | [Create the Laravel project and GitHub repo](tasks/T-01-create-the-laravel-project-and-github-repo.md) | Sonnet | nothing | In progress |
| T-02 | [Local development environment](tasks/T-02-local-development-environment.md) | Sonnet | T-01 | Not started |
| T-03 | [Project rules, quality tools and CI](tasks/T-03-project-rules-quality-tools-and-ci.md) | Sonnet | T-02 | Not started |
| T-04 | [VPS hardening and Coolify install](tasks/T-04-vps-hardening-and-coolify-install.md) | Sonnet | VPS bought (manual) | Not started |
| T-05 | [Staging deploy through Coolify and Cloudflare](tasks/T-05-staging-deploy-through-coolify-and-cloudflare.md) | Sonnet | T-03, T-04 | Not started |

## Phase 1 MVP: core site and admin (T-06 to T-12, about 2 weeks)

| # | Task | Model | Depends on | Status |
| --- | --- | --- | --- | --- |
| T-06 | [Database schema for the whole MVP](tasks/T-06-database-schema-for-the-whole-mvp.md) | Opus | T-03 | Not started |
| T-07 | [Filament admin with mandatory 2FA](tasks/T-07-filament-admin-with-mandatory-2fa.md) | Opus | T-06 | Not started |
| T-08 | [Roles, audit log and login alerts](tasks/T-08-roles-audit-log-and-login-alerts.md) | Sonnet | T-07 | Not started |
| T-09 | [Public site layout and design system](tasks/T-09-public-site-layout-and-design-system.md) | Sonnet | T-03 | Not started |
| T-10 | [Admin: stores, categories, countries, networks](tasks/T-10-admin-stores-categories-countries-networks.md) | Sonnet | T-06, T-08 | Not started |
| T-11 | [Admin: coupons and deals](tasks/T-11-admin-coupons-and-deals.md) | Sonnet | T-10 | Not started |
| T-12 | [Public pages: home, stores, categories, coupons](tasks/T-12-public-pages-home-stores-categories-coupons.md) | Sonnet | T-09, T-11 | Not started |

## Phase 1 MVP: affiliate engine (T-13 to T-17, about 1.5 weeks)

| # | Task | Model | Depends on | Status |
| --- | --- | --- | --- | --- |
| T-13 | [Affiliate network driver layer](tasks/T-13-affiliate-network-driver-layer.md) | Opus | T-06, T-10 | Not started |
| T-14 | [The /go/ redirect with click tracking](tasks/T-14-the-go-redirect-with-click-tracking.md) | Opus | T-13 | Not started |
| T-15 | [Best-commission network selection](tasks/T-15-best-commission-network-selection.md) | Opus | T-14 | Not started |
| T-16 | [Automatic coupon and offer import (Admitad, Cuelinks)](tasks/T-16-automatic-coupon-and-offer-import-admitad-cuelinks.md) | Sonnet | T-13, T-11 | Not started |
| T-17 | [More networks: vCommission and INRDeals](tasks/T-17-more-networks-vcommission-and-inrdeals.md) | Haiku | T-16, approvals (manual) | Not started |

## Phase 1 MVP: product search and price comparison (T-18 to T-26, about 3 weeks)

| # | Task | Model | Depends on | Status |
| --- | --- | --- | --- | --- |
| T-18 | [Product catalog and Meilisearch index](tasks/T-18-product-catalog-and-meilisearch-index.md) | Sonnet | T-06, T-10 | Not started |
| T-19 | [Price feed ingestion framework](tasks/T-19-price-feed-ingestion-framework.md) | Opus | T-18, T-13 | Not started |
| T-20 | [Amazon and Flipkart price connectors](tasks/T-20-amazon-and-flipkart-price-connectors.md) | Sonnet | T-19, Amazon and Flipkart approvals (manual) | Not started |
| T-21 | [Matching the same product across stores](tasks/T-21-matching-the-same-product-across-stores.md) | Opus | T-19 | Not started |
| T-22 | [Search page](tasks/T-22-search-page.md) | Sonnet | T-18, T-12 | Not started |
| T-23 | [Product page with price comparison](tasks/T-23-product-page-with-price-comparison.md) | Sonnet | T-21, T-15 | Not started |
| T-24 | [AI review summary with Claude Haiku](tasks/T-24-ai-review-summary-with-claude-haiku.md) | Sonnet | T-23, T-25 can come before or after | Not started |
| T-25 | [User reviews and moderation](tasks/T-25-user-reviews-and-moderation.md) | Sonnet | T-23 | Not started |
| T-26 | [Similar and alternative products](tasks/T-26-similar-and-alternative-products.md) | Sonnet | T-21 | Not started |

## Phase 1 MVP: SEO, migration and finance (T-27 to T-34, about 2 weeks)

| # | Task | Model | Depends on | Status |
| --- | --- | --- | --- | --- |
| T-27 | [Earnings import and click-to-sale matching](tasks/T-27-earnings-import-and-click-to-sale-matching.md) | Opus | T-14, T-17 | Not started |
| T-28 | [SEO foundations](tasks/T-28-seo-foundations.md) | Sonnet | T-12, T-23 | Not started |
| T-29 | [Sitemaps and schema markup](tasks/T-29-sitemaps-and-schema-markup.md) | Sonnet | T-28, T-25 | Not started |
| T-30 | [Migrate data from the CodeIgniter site](tasks/T-30-migrate-data-from-the-codeigniter-site.md) | Opus | T-06, T-11; old site backup (manual) | Not started |
| T-31 | [Old URL map and 301 redirects](tasks/T-31-old-url-map-and-301-redirects.md) | Sonnet | T-30, T-12 | Not started |
| T-32 | [Finance: earnings dashboard and payouts](tasks/T-32-finance-earnings-dashboard-and-payouts.md) | Sonnet | T-27, T-08 | Not started |
| T-33 | [Finance: expenses and monthly profit and loss](tasks/T-33-finance-expenses-and-monthly-profit-and-loss.md) | Sonnet | T-32 | Not started |
| T-34 | [Admin dashboard and daily report email](tasks/T-34-admin-dashboard-and-daily-report-email.md) | Haiku | T-32, T-22 | Not started |

## Launch: hardening, backups, monitoring and go-live (T-35 to T-42, about 1.5 weeks)

| # | Task | Model | Depends on | Status |
| --- | --- | --- | --- | --- |
| T-35 | [Performance and caching](tasks/T-35-performance-and-caching.md) | Sonnet | T-23, T-31 | Not started |
| T-36 | [Jobs, schedule and queue monitoring](tasks/T-36-jobs-schedule-and-queue-monitoring.md) | Haiku | T-34 | Not started |
| T-37 | [Test coverage and browser tests](tasks/T-37-test-coverage-and-browser-tests.md) | Sonnet | T-34 | Not started |
| T-38 | [Security review](tasks/T-38-security-review.md) | Opus | T-37 | Not started |
| T-39 | [Backups and restore drill](tasks/T-39-backups-and-restore-drill.md) | Sonnet | T-05, B2 bucket (manual) | Not started |
| T-40 | [Monitoring, logs and alerts](tasks/T-40-monitoring-logs-and-alerts.md) | Haiku | T-36, Sentry and UptimeRobot accounts (manual) | Not started |
| T-41 | [Production launch and DNS cutover](tasks/T-41-production-launch-and-dns-cutover.md) | Opus | T-31, T-35 to T-40 | Not started |
| T-42 | [First-week review](tasks/T-42-first-week-review.md) | Haiku | T-41 plus 7 days of traffic | Not started |

## Phase 2a: admin control center, coupons, price insight and alerts (T-43 to T-50, about 4 weeks)

| # | Task | Model | Depends on | Status |
| --- | --- | --- | --- | --- |
| T-43 | [Staff accounts and session control](tasks/T-43-staff-accounts-and-session-control.md) | Sonnet | T-08 | Not started |
| T-44 | [Admin control center: switches, settings, templates and approvals](tasks/T-44-admin-control-center-switches-settings-templates-a.md) | Opus | T-08, T-36 | Not started |
| T-45 | [Coupon success votes and verified badge](tasks/T-45-coupon-success-votes-and-verified-badge.md) | Sonnet | T-44, T-12, T-25 | Not started |
| T-46 | [Price history charts and "good time to buy" tags](tasks/T-46-price-history-charts-and-good-time-to-buy-tags.md) | Sonnet | T-44, T-23 | Not started |
| T-47 | [Watchlist for products, coupons and stores](tasks/T-47-watchlist-for-products-coupons-and-stores.md) | Sonnet | T-44, T-25 | Not started |
| T-48 | [Notification hub: email, web push and WhatsApp](tasks/T-48-notification-hub-email-web-push-and-whatsapp.md) | Opus | T-44, T-47 | Not started |
| T-49 | [Price-drop and coupon alerts](tasks/T-49-price-drop-and-coupon-alerts.md) | Sonnet | T-46, T-48 | Not started |
| T-50 | [Installable web app (PWA)](tasks/T-50-installable-web-app-pwa.md) | Sonnet | T-48 | Not started |

## Phase 2b: travel, offer hubs, cards and IPOs (T-51 to T-55, about 3 weeks)

| # | Task | Model | Depends on | Status |
| --- | --- | --- | --- | --- |
| T-51 | [Flights and hotels with fare watchlist](tasks/T-51-flights-and-hotels-with-fare-watchlist.md) | Sonnet | T-13, T-47, T-49, Travelpayouts approval (manual) | Not started |
| T-52 | [Offer hubs: bus, cab, food delivery, recharge](tasks/T-52-offer-hubs-bus-cab-food-delivery-recharge.md) | Haiku | T-11, T-12, T-44 | Not started |
| T-53 | [Card and bank offer database](tasks/T-53-card-and-bank-offer-database.md) | Sonnet | T-44, T-23 | Not started |
| T-54 | [Card-aware final price ("price with your card")](tasks/T-54-card-aware-final-price-price-with-your-card.md) | Opus | T-53, T-25 | Not started |
| T-55 | [IPO pages: calendar, GMP, allotment status and broker offers](tasks/T-55-ipo-pages-calendar-gmp-allotment-status-and-broker.md) | Sonnet | T-44, T-13, Upstox developer app (manual) | Not started |

## Phase 2c: festivals, SEO pages and channels (T-56 to T-60, about 2.5 weeks)

| # | Task | Model | Depends on | Status |
| --- | --- | --- | --- | --- |
| T-56 | [Festival hubs with countdown and campaign calendar](tasks/T-56-festival-hubs-with-countdown-and-campaign-calendar.md) | Sonnet | T-44, T-52, T-53 | Not started |
| T-57 | [Auto-generated "Best X under Rs Y" pages](tasks/T-57-auto-generated-best-x-under-rs-y-pages.md) | Sonnet | T-46, T-28, T-29, T-24 | Not started |
| T-58 | [Deal newsletter](tasks/T-58-deal-newsletter.md) | Haiku | T-48 | Not started |
| T-59 | [Telegram and WhatsApp channel auto-posting](tasks/T-59-telegram-and-whatsapp-channel-auto-posting.md) | Sonnet | T-44, T-46, T-48 | Not started |
| T-60 | [AI content helpers for SEO](tasks/T-60-ai-content-helpers-for-seo.md) | Sonnet | T-24, T-44 | Not started |

## Phase 2d: cashback and rewards (T-61 to T-62, about 1.5 weeks)

| # | Task | Model | Depends on | Status |
| --- | --- | --- | --- | --- |
| T-61 | [Cashback ledger, rates and user wallet](tasks/T-61-cashback-ledger-rates-and-user-wallet.md) | Opus | T-27, T-32, T-44, T-25 | Not started |
| T-62 | [Cashback withdrawals, payout approval and fraud checks](tasks/T-62-cashback-withdrawals-payout-approval-and-fraud-che.md) | Opus | T-61, T-43, T-48 | Not started |

## Phase 2e: API, browser extension, Hindi, second country and scale (T-63 to T-67, about 3.5 weeks)

| # | Task | Model | Depends on | Status |
| --- | --- | --- | --- | --- |
| T-63 | [Public API for the mobile app and extension](tasks/T-63-public-api-for-the-mobile-app-and-extension.md) | Sonnet | T-49, T-54, T-61 | Not started |
| T-64 | [Browser extension for coupons and cheaper prices](tasks/T-64-browser-extension-for-coupons-and-cheaper-prices.md) | Sonnet | T-63, Chrome Web Store account (manual) | Not started |
| T-65 | [Regional languages, starting with Hindi](tasks/T-65-regional-languages-starting-with-hindi.md) | Opus | T-28, T-44, T-60 | Not started |
| T-66 | [Second country](tasks/T-66-second-country.md) | Opus | T-65, T-29 | Not started |
| T-67 | [Scale up when traffic grows](tasks/T-67-scale-up-when-traffic-grows.md) | Sonnet | real traffic data | Not started |

## How every session works (from the build plan)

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
