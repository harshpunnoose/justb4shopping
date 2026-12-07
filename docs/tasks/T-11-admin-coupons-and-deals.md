<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-11 · Admin: coupons and deals

**Phase:** Phase 1 MVP: core site and admin (T-06 to T-12, about 2 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-11-admin-coupons-and-deals`.
2. Start a fresh Claude Code session in the repo and set the model: `/model sonnet`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-11. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Sonnet · **Depends on:** T-10 · **Touches:** `app/Filament/Resources/CouponResource.php`, `DealResource.php`, `app/Console/Commands/*`

```
Create Filament resources for Coupon and Deal: form with store select (searchable), code,
discount, dates, verified/exclusive toggles, terms; table with filters (store, expired, source,
verified), bulk actions (verify, expire, delete), duplicate action, and a CSV import action
(columns documented in the modal). Add a scheduled command that marks coupons past expires_at as
expired daily at 00:05 IST. Show expiring-in-3-days count as a navigation badge. Tests.
Commit as "T-11 admin coupons".
```

**Acceptance:** a CSV of 50 coupons imports; expired ones disappear from the active filter after the command runs.
