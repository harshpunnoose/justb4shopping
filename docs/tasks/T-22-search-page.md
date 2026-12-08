<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-22 · Search page

**Phase:** Phase 1 MVP: product search and price comparison (T-18 to T-26, about 3 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-22-search-page`.
2. Start a fresh Claude Code session in the repo and set the model: `/model sonnet`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-22. Read docs/PROGRESS.md and git log -5 first.`

---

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
