<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-29 · Sitemaps and schema markup

**Phase:** Phase 1 MVP: SEO, migration and finance (T-27 to T-34, about 2 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-29-sitemaps-and-schema-markup`.
2. Start a fresh Claude Code session in the repo and set the model: `/model sonnet`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-29. Read docs/PROGRESS.md and git log -5 first.`

---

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
