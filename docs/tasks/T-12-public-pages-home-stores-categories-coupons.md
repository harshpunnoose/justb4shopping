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
Build the public pages using the T-09 components:
- / home: top deals, trending coupons, popular stores, categories grid
- /stores (A-Z index) and /{store-slug}-coupons (store page: coupons and deals, store info,
  FAQ block, related stores)
- /category/{slug} with child categories and coupons
- /deals and /coupons listing with filters (category, store, discount) via Livewire, paginated
- coupon "Show code" interaction: reveals code, copies it, and opens the store through
  /go/coupon/{id} in a new tab (route can be a stub until T-14)
- 404 page with search
All pages server-rendered, cached with spatie/laravel-responsecache (cleared when the model
changes). Feature tests for each route. Commit as "T-12 public pages".
```

**Acceptance:** with demo data, every page loads under 300 ms on staging and works on a phone.
