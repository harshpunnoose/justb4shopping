<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-12 · Public pages: home, stores, categories, coupons

**Phase:** Phase 1 MVP: core site and admin (T-06 to T-12, about 2 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-12-public-pages-home-stores`.
2. Start a fresh Claude Code session in the repo and set the model: `/model sonnet`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-12. Read docs/PROGRESS.md and git log -5 first.`

---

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
