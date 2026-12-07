<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-45 · Coupon success votes and verified badge

**Phase:** Phase 2a: admin control center, coupons, price insight and alerts (T-43 to T-50, about 4 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-45-coupon-success-votes-and`.
2. Start a fresh Claude Code session in the repo and set the model: `/model sonnet`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-45. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Sonnet · **Depends on:** T-44, T-12, T-25 · **Touches:** `app/Livewire/CouponVote.php`, `app/Actions/Coupons/RecalculateCouponScore.php`, `app/Filament/Resources/CouponResource.php`

```
Add "Worked / Didn't work" voting on every coupon card and coupon page:
- coupon_votes (coupon, user nullable, session hash, ip hash, worked bool, reason nullable,
  created_at); one vote per coupon per user or session per 24 hours; rate limit per IP
- guests can vote; logged-in votes count double (weight in settings)
- RecalculateCouponScore: success rate over the last N days (setting, default 30), shown as
  "78% success, 23 votes"; last "worked" time ("Worked 2 hours ago")
- verified badge rule (settings): at least X votes (default 5) and success rate >= Y% (default
  70%) in the last 30 days, or manually verified by an admin; badge drops automatically when the
  rule fails, unless pinned by an admin
- auto-flag: success rate below Z% (default 30%) with at least X votes sends the coupon to the
  "Coupon reports" approval queue (T-44) with the reasons given; admin can expire, edit or keep it
- sort store pages by verified first, then success rate, then newest (switchable in settings)
Register feature key coupon_votes with its settings group. Tests for scoring, badge and flag.
Commit as "T-45 coupon votes".
```

**Admin controls:** Coupon votes settings (weights, thresholds, window), Coupon reports queue, manual verify/unverify and pin on the coupon edit page, votes report per store.

**Acceptance:** five "worked" votes on a coupon give it the verified badge; five "didn't work" votes move it into the Coupon reports queue.
