<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-28 · SEO foundations

**Phase:** Phase 1 MVP: SEO, migration and finance (T-27 to T-34, about 2 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-28-seo-foundations`.
2. Start a fresh Claude Code session in the repo and set the model: `/model sonnet`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-28. Read docs/PROGRESS.md and git log -5 first.`

---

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
