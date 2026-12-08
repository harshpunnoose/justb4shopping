<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-47 · Watchlist for products, coupons and stores

**Phase:** Phase 2a: admin control center, coupons, price insight and alerts (T-43 to T-50, about 4 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-47-watchlist-for-products-coupons`.
2. Start a fresh Claude Code session in the repo and set the model: `/model sonnet`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-47. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Sonnet · **Depends on:** T-44, T-25 · **Touches:** `app/Models/WatchlistItem.php`, `app/Livewire/WatchButton.php`, `resources/views/account/watchlist.blade.php`

```
UI follows docs/DESIGN.md (watchlist heart in header and cards, Saved tab in bottom nav).
Replace the simple wishlist idea with a general watchlist:
- watchlist_items (user, watchable morph: product, store, coupon category, later flight_route
  and hotel_city, target_price nullable, notify_on json, created_at); limit per user in settings
- heart/"Watch" button on product cards, product page, store page; guests are asked to log in,
  and the item is added after login
- /account/watchlist with tabs per type, current lowest price, change since added, price insight
  tag (T-46), target price editor and remove
- the watchable types are a registry, so travel (T-51) adds flight routes and hotel cities later
- Filament: Watchlists report (most watched products and stores) and a user's watchlist on the
  site user page
Register feature key watchlist. Tests. Commit as "T-47 watchlist".
```

**Admin controls:** Watchlist settings (item limit, enabled types), Most watched report.

**Acceptance:** a logged-in user can watch a product with a target price and see it on /account/watchlist; turning the "store" type off hides the Watch button on store pages.
