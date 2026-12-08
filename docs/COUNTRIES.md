# Countries: URL scheme, detection and SEO rules

Decided 7 Dec 2026 by Harsh: **country subdirectories** (`justb4shopping.com/in/`, `/sg/`, `/ae/` ...), not subdomains, because SEO matters most. **India is not the main site**: the root `/` is a global entry. Every country, India included, lives under its own prefix from the first MVP release. All of it is controlled from the admin panel.

This file is the single source for multi-country rules. Tasks point here instead of repeating it.

## 1. URL scheme

| URL | What it is | Indexable |
| --- | --- | --- |
| `/` | Global entry: country chooser page (see section 3) | Yes, `x-default` |
| `/{cc}/` | Country home, e.g. `/in/` | Yes |
| `/{cc}/{store}-coupons`, `/{cc}/category/{slug}`, `/{cc}/p/{slug}`, `/{cc}/deals`, `/{cc}/coupons`, `/{cc}/stores` ... | Every public content page, prefixed | Yes |
| `/{cc}/search?q=` | Search | No (`noindex`) |
| `/{cc}/privacy`, `/{cc}/terms`, `/{cc}/affiliate-disclosure`, `/{cc}/cookies` | Legal pages per country (laws differ) | Yes |
| `/{cc}/sitemap.xml` | That country's sitemap index | n/a |
| `/{cc}/hi/...` | Later: a language inside a country (T-65). English has no language segment | Yes once translated |
| `/about`, `/contact` | Company pages, shared by all countries | Yes |
| `/go/...` | Outbound affiliate redirect (the target already belongs to one country) | No, blocked in robots.txt |
| `/switch-country/{cc}?to=` | Saves the visitor's choice in a cookie, then 302s to `to` | No, blocked in robots.txt |
| `/login`, `/account/...` | User accounts are global (one account, any country) | No |
| `/api/v1/...` | API; country passed as `?country=in` | No |
| `/sitemap.xml`, `/robots.txt` | Root sitemap index listing every launched country's sitemaps | n/a |

- `{cc}` is the ISO 3166-1 alpha-2 code in lower case. Routes use `Route::prefix('{country}')` with a `where` constraint built from the `countries` table (cached), so an unknown prefix is a normal 404.
- A country in status `draft` returns 404 to the public. In `admins_only` it renders for logged-in admins with `noindex` and a "Preview: not launched" bar. In `live` it is public.
- Slugs are unique per country, not globally (`amazon-coupons` can exist under `/in/` and `/ae/`).
- Trailing slash rule from T-28 applies inside the prefix (`/in` 301s to `/in/`).

## 2. Code rules

- **One application and one MySQL database** for all countries. Country-specific rows carry `country_id`; there are no per-country databases or deployments.
- **One login for all countries.** User accounts, watchlists, alerts and (later) cashback wallets are global; the profile stores a preferred country, used for emails, the API default and the root redirect when signed in. Login and account pages sit at the root (`/login`, `/account`), not under a country.
- `SetCountry` middleware on the `{country}` group: loads the `Country` model, stores it in a `CountryContext` singleton (`country()` helper), and calls `URL::defaults(['country' => $code])` so `route('store.show', $store)` fills the prefix by itself. Never hard-code `/in/` in Blade or PHP.
- Country-scoped models (stores, coupons, deals, offers, categories' country visibility, banners, pages, festivals, card offers, IPOs, cashback rates ...) use a `BelongsToCountry` trait with a global scope that applies only when `CountryContext` is set (public requests). Admin, jobs and commands pass the country explicitly.
- Products are global (one product per EAN/model across countries); `offers` carry `country_id`, so prices are always per country.
- Money is integer minor units plus a `currency` code. Formatting goes through one `Money::format()` helper that uses the country's locale (Indian grouping for INR, `en-SG` for SGD and so on). Times stored in UTC, shown in the country's timezone.
- Every query cache key, response-cache key and Meilisearch query includes the country code.
- Meilisearch: one document per product per country (`{product_id}-{cc}`) with that country's lowest price, store count and stock, filterable by `country`.
- Each country has its own settings in the `countries` table: code, name, flag emoji, currency, locale, timezone, default language, status (`draft`, `admins_only`, `live`), launched_at, SEO defaults, legal entity text. Admin controls all of it (T-10).
- Affiliate networks list the countries they serve; `network_programs` hang off country-scoped stores, so `/go/` ranking is naturally per country.
- Clicks record both the **site country** (from the page) and the **visitor country** (`CF-IPCountry`). Conversions and payouts keep the original currency plus an INR value at a stored daily rate (`exchange_rates` table, filled from T-66 on; INR only until then).

## 3. Country detection and the root page

Visitor country comes from Cloudflare's `CF-IPCountry` header (IP geolocation is on by default). Locally and in tests use `GEO_FAKE_COUNTRY` in `.env`. `XX` and `T1` (Tor) count as unknown.

**Root `/` decision (one request, no loops):**

1. Crawler (detected with `jaybizzle/crawler-detect`): always serve the chooser page, `200`, never redirect.
2. `?choose=1` in the URL: serve the chooser page (this is where "Change country" on the chooser links go).
3. `jb_country` cookie set and that country is `live`: `302` to `/{cookie}/`.
4. Detected country is `live`: `302` to `/{detected}/` and set the cookie (1 year, `SameSite=Lax`).
5. Otherwise (undetected, or a country we have not launched): serve the chooser page, with "We are not in {country} yet" when we know where they are, and a "Notify me when you launch" email box (stored per country, admin can export it).

The root response is `Cache-Control: private, no-store` (Cloudflare must not cache a redirect for everyone). Country pages stay cacheable because they are the same for every visitor.

**Chooser page (`/`):** real HTML with a link to every live country home (crawlable, so Google finds all countries from the root), the brand hero, a short global intro (about 150 words, unique, not a copy of `/in/`), company links. It carries `hreflang` alternates for every country home plus `x-default` pointing to itself.

**Deep pages are never redirected.** A visitor from Singapore opening `/in/p/iphone-17` stays there. If their detected country is live and different from the page's country, and they have no `jb_country` cookie or it differs, show a one-line dismissible banner under the header: "Looks like you're in Singapore. See prices for Singapore?" linking to the matching page if it exists (from the hreflang map), else to `/sg/`. Dismissing it sets the cookie to the current page's country. The banner is filled by a tiny uncached `GET /geo` JSON call after load (so the page itself stays edge-cached), uses a reserved-height slot or overlays at the bottom so it never causes layout shift, and is never shown to crawlers.

**Switcher:** every page header has a compact country button (flag + code, e.g. "🇮🇳 IN") and the footer has a full "Country: India (INR) · Change" link. Both open a list of live countries. Each entry links to `/switch-country/{cc}?to=<equivalent page or country home>`, which sets the cookie and 302s. Only explicit choices (switcher, chooser, banner) set the cookie; simply opening a `/sg/` link does not.

## 4. SEO rules

- Every country page is **self-canonical** (canonical = its own `/{cc}/...` URL). Never canonicalise one country to another.
- `hreflang` alternates (in `<head>` and in sitemaps) link a page to the same page in other live countries only when that equivalent exists and is indexable there (same store slug live in both, product with offers in both). Codes are language-country: `en-IN`, `en-SG`, `en-AE`, later `hi-IN` for `/in/hi/`. Every set includes the page itself.
- `x-default` is used on the home cluster only (`/`, `/in/`, `/sg/`, ... all point `x-default` to `/`). Deep pages have no `x-default`.
- Never redirect crawlers anywhere based on location. Only the root redirects, only humans, only with a 302.
- Sitemaps: each country has `/{cc}/sitemap.xml` (an index of its split sitemaps: stores, categories, products, deals, pages). The root `/sitemap.xml` is a sitemap index listing every live country's child sitemaps directly (sitemap indexes cannot nest). `robots.txt` lists `/sitemap.xml`.
- Search Console: add the domain property, plus one URL-prefix property per country folder (`https://www.justb4shopping.com/in/`) for per-country reports.
- A country in `admins_only` or `draft` is never in sitemaps or hreflang.
- Structured data uses the country's currency (`priceCurrency` INR, SGD ...).
- Old India URLs from the CodeIgniter site 301 to their `/in/` equivalents in one hop (T-31, checked again at launch in T-41). Safety net: if an unprefixed path is not in the redirect table but `/in/{path}` matches a route, 301 there (setting `legacy_default_country`, default `in`).

## 5. Country launch checklist (admin)

The Country edit page in Filament (T-10) shows a checklist. The status can move to `live` only when every item passes (a super admin can override with a reason, which is audited):

- currency, locale, timezone and flag set
- at least N active stores with logos (setting, default 20)
- at least one approved affiliate network program serving the country, and a `/go/` test click that resolves
- legal pages published for the country: privacy, terms, affiliate disclosure, cookies
- country home SEO title and description set
- sitemap generated for the country
- feature switches reviewed for the country (T-44, Phase 2)

India goes through the same checklist before launch (T-41).

## 6. Reports and analytics

- Admin dashboard, earnings, payouts, expenses and P&L (T-32 to T-34) have a country filter (default: all countries, totals in INR). Per-country numbers show in the country's currency with the INR equivalent.
- GA4 or Plausible gets a `site_country` custom dimension on every page view, so traffic splits by site country and visitor country.
- The admin top bar has a country selector that pre-filters Filament tables (stores, coupons, deals, offers).

## 7. Cross-country price view

On a product page, when the same product has offers in more than one live country, a small "Price in other countries" block shows each country's lowest price in its own currency, with an approximate conversion to the visitor's currency, linking to that country's product page. It is hidden while only one country is live. Built in T-66; the T-23 product page reserves nothing for it (it sits below the fold, after the price table).

## 8. What is in the MVP and what waits for T-66

**MVP (built from T-06 on):** the `/{cc}/` prefix on every public route, `CountryContext` and URL defaults, country-scoped data and caches, root chooser and redirect logic, header and footer switcher, deep-page suggestion banner, per-country legal pages, per-country sitemaps and the root sitemap index, self-canonicals, hreflang code paths (outputting only `en-IN` plus `x-default` on the home cluster while India is the only live country), launch checklist, country filter on reports, legacy 301s to `/in/`.

**T-66 (second country):** a second live country with its stores, networks, currency and legal text; exchange rates; INR conversion in finance; cross-country price view; per-country feature switches put to real use.

## 9. Decisions still open for Harsh

- Which second country first (T-66).
- The legal entity and contact details to show on non-India legal pages (may need local advice, for example GDPR for the EU/UK).
