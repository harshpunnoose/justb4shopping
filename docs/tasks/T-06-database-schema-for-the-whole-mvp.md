<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-06 · Database schema for the whole MVP

**Phase:** Phase 1 MVP: core site and admin (T-06 to T-12, about 2 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-06-database-schema-for-the`.
2. Start a fresh Claude Code session in the repo and set the model: `/model opus`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-06. Read docs/PROGRESS.md and git log -5 first.`

---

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
