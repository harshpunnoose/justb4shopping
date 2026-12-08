# JustB4Shopping: project spec

Version: 7 Dec 2026 (country subdirectories added the same day). Owner: Harsh (solo developer, builds with Claude Code).
This file pulls together the decisions in five planning docs. When they disagree, the build plan (28 Nov 2026) wins.

| Source doc | Link |
| --- | --- |
| Build plan, T-01 to T-67 (copy in [BUILD-PLAN.md](BUILD-PLAN.md)) | https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY |
| Tech stack | https://claude.ai/artifact/7MoAuJtSEB9iN96BaV9ALz |
| Feature list (public, admin, mobile) | https://claude.ai/artifact/N2BTDQttrQTDHvenUaACKJ |
| Product search plan v1 | https://claude.ai/artifact/MWVah76pofJJp6hRxEiZoY |
| India affiliate and price data sources | https://claude.ai/artifact/6KYu1G3NgPcQ3igrDM1sZ3 |

## 1. What we are building

www.justb4shopping.com is an Indian coupons and deals site, today on PHP CodeIgniter on shared hosting, with Cuelinks (no API turned on) and Admitad as affiliate networks. It is being rewritten from scratch on a VPS and turned into a "check here before you buy" site:

- Search a product and see every store's price, stock, the coupons and bank offers that apply, and the **final price after coupon and card offer** per store. This final price is the main hook against Smartprix, 91mobiles, BuyHatke, PriceHistory and DesiDime.
- Keep and rebuild the existing coupon and deal pages, keeping Google rankings through 301 redirects from every old URL.
- Every outbound click goes through our own `/go/` link, which picks the affiliate network that earns the most for that store.
- An AI review summary (pros, cons, verdict), own user reviews, and similar or cheaper alternatives.
- Verticals beyond shopping: food delivery and cab offers, credit card offers, flights, hotels, bus, IPOs; festival hubs; card and bank offers.
- A secure Filament admin that also runs the money side: clicks, earnings, payouts, expenses, monthly profit and loss.
- Later: alerts, cashback, PWA then mobile app, browser extension, Hindi, a second country.
- **Multi-country from day one** (decided 7 Dec 2026): every public page lives under a country subdirectory (`/in/`, later `/sg/`, `/ae/` ...). India is not the main site: the root `/` is a global entry that sends a human visitor to their detected country once (Cloudflare `CF-IPCountry`, remembered in a cookie) and shows a country chooser to crawlers and to visitors we cannot place or have not launched for. A country switcher is on every page. One app and one MySQL database serve every country (rows carry `country_id`), and one user login works in all countries. Currency, language, stores, affiliate networks, legal pages and sitemaps are per country and admin-controlled, with a launch checklist before a country goes live. Full rules: [COUNTRIES.md](COUNTRIES.md).

**Goals for the first 6 months (guesses, to be reset with real traffic):** search covers the top 50,000 products in mobiles, laptops, TVs and appliances, fashion and beauty; each product page shows at least 4 stores (Amazon, Flipkart plus 2 of Croma, Reliance Digital, Myntra, Nykaa, Tata CLiQ, Ajio); every outbound click earns; product pages rank for "<product> price" and "<product> coupon".

**MVP launch check:** 50,000 products matched across at least 2 stores each, prices no older than 24 hours, every outbound link tracked.

## 2. Tech stack (decided 25 Nov 2026: Laravel only, one codebase)

| Layer | Choice |
| --- | --- |
| App | Laravel 12 on PHP 8.3+/8.4, one codebase for public site, admin, jobs and API |
| Public UI | Blade + Livewire 3 + Alpine.js + Tailwind CSS 4 + Mary UI 2 (daisyUI 5), blade-icons, CSS scroll-snap rows (no Swiper), ApexCharts on product pages only; design in `docs/DESIGN.md` |
| Admin | Filament 4 (Shield for roles, built-in TOTP 2FA, import/export, widgets) |
| Database | MySQL 8.4 LTS (InnoDB, utf8mb4); decided 7 Dec 2026, replaces PostgreSQL |
| Search | Meilisearch via Laravel Scout |
| Cache, queues | Redis + Horizon + Laravel scheduler |
| Page speed | spatie/laravel-responsecache + Cloudflare edge cache, OPcache; Octane with FrankenPHP later |
| Site AI | Claude Haiku 5.5 (`claude-haiku-5-5`) via the Batch API for review summaries, matching, tagging; Sonnet 5.5 only for user-visible long content |
| Similar products | Open-source embeddings (multilingual-E5 small or BGE) stored and searched in Meilisearch (embedder + `/similar` endpoint); MySQL Community has no vector distance search |
| Hosting | Hostinger KVM 2 or Contabo (Mumbai), Ubuntu 24.04, Coolify, Cloudflare free plan; backups to Backblaze B2 or Cloudflare R2 |
| Email | Brevo or Amazon SES |
| Monitoring | Sentry free tier, UptimeRobot or Better Stack, Laravel Pulse, Horizon |
| Analytics | Google Search Console, GA4 or self-hosted Plausible/Umami |
| Building it | Claude Code: Sonnet 5.5 default, Opus 5.5 for schema, money logic, security, migration; Haiku 5.5 for small edits; Laravel Boost MCP |

Estimated running cost at launch: about Rs 1,000 to 2,100 a month (VPS Rs 600 to 1,000, backups Rs 100 to 200, AI Rs 200 to 800, domain), plus the Claude subscription while building. These are estimates.

**Rendering and caching per page type:** store, category and coupon pages are Blade with a 30 to 60 minute full-page cache cleared on admin edits; product pages cache 5 to 15 minutes with Livewire refreshing prices; search uses Livewire with URL query strings and `noindex` on deep filter combinations; navigation uses `wire:navigate`.

## 3. Engineering rules (also in CLAUDE.md)

- Business logic in single-purpose `app/Actions/*` classes shared by Livewire pages, Filament and the later `/api/v1` (Sanctum, Scribe docs). Thin controllers and components.
- Database: MySQL 8.4 LTS (decided 7 Dec 2026). `json` columns, generated columns instead of partial indexes, a UNIQUE index behind every upsert, `dateTime` for far-future dates. Trade-off vs the earlier Postgres plan: no in-database vectors, so similar-product search runs in Meilisearch, which was already in the stack.
- UI and SEO rules: `docs/DESIGN.md`.
- Country prefix `/{country}/` on every public route, country-scoped data and caches, links only through `route()`: [COUNTRIES.md](COUNTRIES.md).
- Money stored as integer minor units (paise for INR) with a currency code. Times stored UTC, shown in the country's timezone (Asia/Kolkata for India). India's locale `en_IN`.
- Every task adds Pest tests; `composer test`, `composer lint` (Pint) and `composer analyse` (Larastan level 6) stay green; Pest arch tests ban `dd`/`dump`.
- One branch and one pull request per task, `task/T-xx-short-name`. GitHub Actions must pass before merge.
- After each task append one line to `docs/PROGRESS.md`.
- No secrets in code or prompts: `.env` locally, Coolify secrets on the server.
- Never call the AI on a page view. Generate once, store, refresh when inputs change. Label AI text as AI generated.

## 4. Public site features

| Area | MVP | Phase 2 and later |
| --- | --- | --- |
| Search | Global search bar (products, stores, coupons, deals) with typo tolerance, autocomplete, results with filters (category, brand, price, store, discount) and sorts, category and brand landing pages, trending and top deals | AI natural-language search ("laptop for coding under 60k"); image or barcode search (app first) |
| Product page | Store price table (price, stock, delivery, Buy button, cheapest first), effective price after best coupon and bank offer, matching coupons, specs cleaned by AI in batch, Buy via `/go/`, AI review summary (T-24), own user reviews (T-25), similar products (T-26) | Price history 30/90/365 days and "good time to buy" tags (T-46), compare 2 to 4 products, card-aware price (T-54) |
| Coupons and deals | Store pages with expiry, coupon reveal and copy, deal listing with filters | "Worked / didn't work" votes and verified badge (T-45), bank and card offers (T-53), deal of the day and flash deals |
| Verticals | Food delivery and cab offers (Swiggy, Zomato, Uber, Ola, Rapido), curated by hand | Credit cards (vCommission), flights and hotels via Travelpayouts with fare watch (T-51), bus/cab/food/recharge offer hubs (T-52), IPO calendar, GMP, allotment links, broker offers (T-55), festival hubs (T-56). Ferry: no affiliate programs found, static info only |
| Users | Newsletter signup | Accounts (email + Google), watchlist (T-47), price-drop and coupon alerts by email, web push, WhatsApp (T-48, T-49), PWA (T-50), cashback wallet (T-61, T-62; off until network terms and tax are checked), browser extension (T-64) |
| Countries | `/{cc}/` prefix on every page, root country chooser with one-time redirect for detected humans, header and footer switcher, "Looks like you're in X" banner, per-country legal pages, sitemaps, currency and stores, self-canonicals and hreflang (India only live at launch), launch checklist | Second country (T-66) with exchange rates and a cross-country price view |
| SEO and trust | Clean URLs, meta and canonical tags, schema (Product, Offer, AggregateRating, Breadcrumb, FAQ), split XML sitemaps, robots.txt, 301s from old URLs, fast mobile-first pages, affiliate disclosure, privacy, terms, cookie notice | Blog and buying guides, "Best X under Rs Y" pages (T-57), AI content helpers (T-60), Hindi at `/in/hi/` (T-65), second country (T-66) |

**Reviews rule:** no copied review text from Amazon or Flipkart (copyright and terms risk). The "10 positive and 10 negative" lists come from our own user reviews or sources that allow it; the AI summary links out to full reviews on each store.

## 5. Admin panel (Filament) features

- **Security (MVP):** mandatory TOTP 2FA forced on first login, recovery codes, strong passwords and login rate limiting, roles (Super admin, Finance, Content editor, SEO) via Filament Shield, audit log with before and after values (Spatie Activitylog), login history and new-device email alerts, hidden admin URL with optional Cloudflare Access or IP allowlist. Phase 2: active sessions, staff 2FA reset (T-43). Later: passkeys.
- **Earnings (MVP):** network accounts (Cuelinks, Admitad, vCommission, Amazon, Flipkart, Travelpayouts, INRDeals), conversion import by API or CSV, commission status (pending, approved, rejected, paid), click log for every `/go/` click, click-to-sale matching by sub-ID, commission rate table. Phase 2: EPC and conversion rate reports, redirect rule overrides and A/B.
- **Payouts and money (MVP):** payout records (gross, TDS, fees, net, bank reference), expenses with categories, recurring expenses and receipts, monthly profit and loss, CSV/Excel export. Phase 2: reconciliation, overdue payout alerts, TDS/GST summary, USD payouts at actual INR, AI cost tracking.
- **Reports (MVP):** home dashboard (today's clicks, estimated earnings, pending vs approved, top stores and pages), earnings report, daily report email (T-34).
- **Countries (MVP):** country settings (currency, locale, timezone, status draft/admins only/live), launch checklist, countries served per network, a country selector that filters admin tables, country filter on every report (T-10, T-32, T-34).
- **Content (MVP):** stores, coupons and deals (bulk import, auto-expire, featured), offer feed import with review queue, products and prices with manual merge of duplicates, categories and brands, home blocks and banners, food and cab offers.
- **SEO (MVP):** meta templates per page type with overrides, redirect manager with old URL map import, 404 log, sitemap controls.
- **System (MVP):** settings with encrypted API keys, Horizon, backups (Spatie Backup), Sentry, cache clear and reindex buttons.
- **Phase 2 control center (T-44):** every Phase 2 feature is switched, tuned and moderated from the admin panel without a deploy (section 8).

## 6. Affiliate networks and data sources

**Order to join:** (current) Cuelinks and Admitad; then 1 vCommission (cards, loans, demat, Myntra, Ajio, MakeMyTrip), 2 Amazon Associates India direct, 3 Flipkart Affiliate direct, 4 INRDeals (second coupon feed, food, cab, finance), 5 Travelpayouts (flights, hotels). Later: EarnKaro (fallback, food, quick commerce), Agoda, Upstox developer app (IPO API) and demat partner programs (Upstox, Angel One, Groww, Zerodha), Booking.com Demand API once traffic grows, Involve Asia, Impact and Awin for the second country.

| Data | Source | Notes |
| --- | --- | --- |
| Coupons and offers | Cuelinks API (ask support to enable it), Admitad, INRDeals, vCommission | Aggregators give offers and link conversion, not live product prices |
| Product feeds | Admitad XML feeds | The only aggregator with product feeds |
| Amazon prices | Amazon Creators API | PA-API 5.0 is deprecated (returns 403). Creators API needs about 10 qualified sales in 30 days, starts at 1 request/sec and 8,640/day, cut after 30 days with no sales. Plan a fallback |
| Flipkart prices | Flipkart Affiliate API (affiliate ID + token, 20 calls/sec) | Docs last updated 2016: test live before relying on it |
| Other stores' prices, reviews | No official API | Scraping providers (Apify, Bright Data, Oxylabs, ScrapingBee) only if Harsh accepts the terms risk; never scrape review text for display |
| Flights and hotels | Travelpayouts first; Agoda, Booking.com later | Query live, do not store fares |
| Bank and card offers | No API | Curated by hand or CSV import (T-53) |
| IPOs | Upstox IPO API (live since 23 May 2026) | GMP is unofficial: label it clearly, facts only, no advice wording (SEBI/RBI) |
| Food, cab | Cuelinks, INRDeals, EarnKaro | Low per-order payouts, campaigns pause often: treat as coupon content |
| Ferry | None found | Static info pages only |

Highest earners per action: credit card CPA (roughly Rs 500 to 2,500 per approved card, guess) and demat CPA.

## 7. The `/go/` best-commission redirect

1. Every outbound link on the site, app and extension is `/go/...` on our domain; raw affiliate links never appear in pages, so networks can change without editing content.
2. Match the target to a store. Each store has a list of network programs: network, campaign ID, link template, payout, cookie days, status.
3. Drop programs that are paused, expired, not approved, excluded for that category, or that ban coupon, cashback or extension traffic.
4. Rank by **expected earnings per click** from our own last 30 days of reports (commission x measured conversion and approval), not the headline rate. Use the advertised rate only until a network has enough clicks. Send a small share (about 10%) to the second-best network so its EPC stays measured.
5. Build the deep link through the network API or link template, adding our click ID as sub-ID.
6. Log the click (store, product, network, page, device) and return a 302, cached in Redis so the redirect stays well under 100 ms.
7. A nightly job imports transactions by sub-ID, recomputes EPC and updates the ranking. Admin can see and override the chosen network per store; Cuelinks rates are manual while its API is off.
8. `/go/` links are `rel="sponsored nofollow"` and blocked in robots.txt.

Tasks: T-13 driver layer, T-14 redirect and click tracking, T-15 best-commission selection, T-27 earnings import and click-to-sale matching.

## 8. Admin control map (Phase 2)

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

## 9. Phases and timeline

| Phase | Tasks | Rough time | Ends with |
| --- | --- | --- | --- |
| Phase 0: foundation | T-01 to T-05 | 1 week | Empty Laravel app on a staging URL with tests and CI |
| MVP: core site and admin | T-06 to T-12 | 2 weeks | Schema, secure admin, stores, coupons, public pages |
| MVP: affiliate engine | T-13 to T-17 | 1.5 weeks | `/go/` redirect, best-commission ranking, coupon imports |
| MVP: product search and price comparison | T-18 to T-26 | 3 weeks | Catalog, feeds, Amazon/Flipkart, matching, search, product page, AI summary, reviews, similar products |
| MVP: SEO, migration and finance | T-27 to T-34 | 2 weeks | Earnings import, SEO, sitemaps, CodeIgniter data migration, 301s, finance, dashboard |
| Launch | T-35 to T-42 | 1.5 weeks | Caching, jobs, tests, security review, backups, monitoring, production launch (T-41), first-week review |
| Phase 2a | T-43 to T-50 | 4 weeks | Staff sessions, control center, coupon votes, price insight, watchlist, notification hub, alerts, PWA |
| Phase 2b | T-51 to T-55 | 3 weeks | Travel, offer hubs, card and bank offers, card-aware price, IPO pages |
| Phase 2c | T-56 to T-60 | 2.5 weeks | Festival hubs, Best X under Rs Y, newsletter, Telegram/WhatsApp posting, AI content |
| Phase 2d | T-61 to T-62 | 1.5 weeks | Cashback ledger, withdrawals, fraud checks |
| Phase 2e | T-63 to T-67 | 3.5 weeks | Public API, browser extension, Hindi, second country, scale up |

MVP and launch: about 11 weeks at roughly one task a day. Phase 2: about 14 weeks. Not planned yet: native mobile app (Ionic + Capacitor with Vue on the T-63 API; PWA comes first), more regional languages, ferry tickets, copied review text.

**Mobile:** PWA first (T-50), then Ionic + Capacitor (Vue); Flutter is the second choice; native skipped. Admin stays web only. Backend is API-first from day one through shared Action classes.

**Multi-country:** built in from the MVP with country subdirectories (see [COUNTRIES.md](COUNTRIES.md)); India is the only country live at launch. Same engine per country; what changes is networks (Admitad, Awin, Impact, Involve Asia, Amazon per marketplace), currency, language, and data and disclosure rules (GDPR in EU/UK, FTC in the US). Candidates: UAE, Singapore, Malaysia, Indonesia, US/UK. Pick where current non-India traffic already comes from.

## 10. Legal and compliance notes (not legal advice)

- Visible affiliate disclosure on product pages (ASCI guidelines, Consumer Protection (E-Commerce) Rules 2020).
- DPDP Act 2023: consent for alerts and reviews, data deletion requests.
- No scraped review text; scraping prices only where terms allow, never bypassing logins or CAPTCHAs (IT Act 2000 s.43).
- IPO and card pages: facts only, no investment advice; GMP labelled unofficial.
- Cashback (T-61, T-62): check each network's terms and ask a CA about TDS and GST before switching it on.

## 11. Open questions

- Current monthly traffic (decides VPS size; Booking.com and some banks approve based on it).
- Amazon India sales today (the Creators API needs ongoing sales).
- Comfort with scraped prices for stores with no API.
- Which second country first.
- Legal entity and contact details for non-India legal pages.
- Hiring staff or freelancers (would move 2FA reset and active sessions into the MVP).
