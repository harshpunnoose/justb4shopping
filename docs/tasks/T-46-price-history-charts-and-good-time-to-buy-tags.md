<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-46 · Price history charts and "good time to buy" tags

**Phase:** Phase 2a: admin control center, coupons, price insight and alerts (T-43 to T-50, about 4 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-46-price-history-charts-and`.
2. Start a fresh Claude Code session in the repo and set the model: `/model sonnet`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-46. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Sonnet · **Depends on:** T-44, T-23 · **Touches:** `app/Actions/Pricing/PriceInsight.php`, `app/Livewire/PriceHistoryChart.php`, `resources/views/components/buy-tag.blade.php`

```
UI follows docs/DESIGN.md (sections 6 badges, 7 product page item 5, 9 chart colours).
Extend the T-23 price history into a price insight feature:
- chart with 30 / 90 / 365-day and "all" ranges (ranges shown come from settings), lowest price
  per day across stores plus one line per store on toggle; mark all-time low, average and today
- Action PriceInsight(product) returns: lowest ever, 90-day average, 90-day low, days of history,
  sale cycles (repeated drops around the same dates, e.g. festival sales) and a tag:
  "Good time to buy" (today <= 90-day average minus A%, default 10%, or within B% of all-time low,
  default 3%), "Wait, price often drops" (a known sale cycle starts within C days, default 21),
  "Price just went up" (up more than D% in 7 days), or no tag
- no tag unless at least E days of history (default 30); tags never shown when prices are stale
  (older than the stale hours setting)
- store PriceInsight nightly in product_price_insights; show the tag on product cards, search
  results and the product page; add a Meilisearch filterable attribute "good_time_to_buy"
- admin can hide the tag per product or per category, and see a list of products per tag
Register feature key price_insight. Tests for each tag rule with fixed price series.
Commit as "T-46 price insight".
```

**Admin controls:** Price insight settings (A to E, stale hours, ranges), per-product and per-category hide toggle, "Products by tag" report.

**Acceptance:** a seeded product at 12% below its 90-day average shows "Good time to buy"; changing A to 15% in settings removes the tag after the nightly job (or a "Recalculate now" button).
