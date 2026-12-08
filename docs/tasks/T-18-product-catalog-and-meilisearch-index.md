<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-18 · Product catalog and Meilisearch index

**Phase:** Phase 1 MVP: product search and price comparison (T-18 to T-26, about 3 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-18-product-catalog-and-meilisearch`.
2. Start a fresh Claude Code session in the repo and set the model: `/model sonnet`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-18. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Sonnet · **Depends on:** T-06, T-10 · **Touches:** `app/Models/Product.php`, `app/Filament/Resources/ProductResource.php`, `config/scout.php`

```
Make products searchable and manageable:
- Product uses Laravel Scout (Meilisearch): index name, brand, model number, category path,
  key specs, lowest price, store count, rating; one document per product per country
  ({product_id}-{cc}, prices from that country's offers, docs/COUNTRIES.md section 2);
  filterable: category, brand, price, country;
  sortable: price, popularity; typo tolerance on; synonyms file (e.g. "phone" = "mobile",
  "tv" = "television") managed from a Filament settings page
- command app:search-sync to push index settings
- Filament ProductResource: specs as key/value repeater, images, identifiers relation manager,
  offers relation manager (read-only), merge-two-products action
- only products with at least one in-stock offer are indexed
Tests with Scout's collection driver. Commit as "T-18 products and search index".
```

**Acceptance:** searching "iphne 16" in tinker via `Product::search()` returns iPhone 16 from demo data.
