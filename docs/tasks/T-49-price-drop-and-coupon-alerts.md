<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-49 · Price-drop and coupon alerts

**Phase:** Phase 2a: admin control center, coupons, price insight and alerts (T-43 to T-50, about 4 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-49-price-drop-and-coupon`.
2. Start a fresh Claude Code session in the repo and set the model: `/model sonnet`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-49. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Sonnet · **Depends on:** T-46, T-48 · **Touches:** `app/Jobs/EvaluateAlerts.php`, `app/Actions/Alerts/*`

```
Turn the watchlist into alerts using the notification hub:
- after each ingestion run, EvaluateAlerts finds watched products where: lowest price <= target
  price, or dropped >= P% (default 10%) and >= Rs R (default 200) since the last alert, or got a
  "Good time to buy" tag; watched stores get a new verified coupon or a coupon with a higher
  discount than any current one
- cooldown per item (default 48 hours), instant or daily digest per user preference, channels
  allowed per alert type (setting)
- messages use templates price_drop and new_coupon with /go/ links carrying sub_id tag "alert"
  so earnings per alert show in finance
- Alert rules page in Filament (P, R, cooldown, allowed channels) and an Alert log with clicks
  and estimated earnings per alert type
Register feature key alerts. Tests for each trigger and the cooldown. Commit as "T-49 alerts".
```

**Admin controls:** Alert rules (thresholds, cooldown, channels per type), Alert log with clicks and earnings, templates price\_drop and new\_coupon.

**Acceptance:** lowering a test offer's price sends one alert on the user's chosen channel with the right product; a second drop within 48 hours sends nothing.
