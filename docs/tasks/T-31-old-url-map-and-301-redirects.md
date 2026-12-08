<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-31 · Old URL map and 301 redirects

**Phase:** Phase 1 MVP: SEO, migration and finance (T-27 to T-34, about 2 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-31-old-url-map-and`.
2. Start a fresh Claude Code session in the repo and set the model: `/model sonnet`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-31. Read docs/PROGRESS.md and git log -5 first.`

---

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
