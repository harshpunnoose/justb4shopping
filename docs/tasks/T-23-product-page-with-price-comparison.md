<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-23 · Product page with price comparison

**Phase:** Phase 1 MVP: product search and price comparison (T-18 to T-26, about 3 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-23-product-page-with-price`.
2. Start a fresh Claude Code session in the repo and set the model: `/model sonnet`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-23. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Sonnet · **Depends on:** T-21, T-15 · **Touches:** `resources/views/pages/product.blade.php`, `app/Actions/Pricing/EffectivePrice.php`

```
Follow docs/DESIGN.md section 7 (Product compare page, incl. mobile sticky buy bar) and 6 (x-price).
Build /{cc}/p/{slug} product page (offers, coupons and prices from the current country only;
prices in its currency via Money::format):
- gallery, key specs, brand, category breadcrumbs
- price comparison table: store, price, MRP, discount %, stock, delivery note, best applicable
  coupon, "effective price" after coupon (Action EffectivePrice: apply coupon rules incl. minimum
  order and max discount), and a Buy button through /go/offer/{id}; cheapest row highlighted;
  "last updated" time per row
- price history chart (last 90 days, lowest price per day) with a light chart library loaded only
  on this page; show lowest ever and average price
- "Is this a good price?" one-line verdict from the history (rule based)
- related coupons for the stores shown
Server-rendered and cached for 30 minutes; cache busted when offers change. Tests for
EffectivePrice with several coupon types. Commit as "T-23 product page".
```

**Acceptance:** a product with 3 store offers shows the cheapest effective price first, and the chart renders on mobile.
