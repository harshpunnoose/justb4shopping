<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-16 · Automatic coupon and offer import (Admitad, Cuelinks)

**Phase:** Phase 1 MVP: affiliate engine (T-13 to T-17, about 1.5 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-16-automatic-coupon-and-offer`.
2. Start a fresh Claude Code session in the repo and set the model: `/model sonnet`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-16. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Sonnet · **Depends on:** T-13, T-11 · **Touches:** `app/Jobs/ImportCoupons.php`, `app/Actions/Coupons/UpsertCoupon.php`

```
Import coupons and offers automatically:
- job ImportCoupons(network) calls driver->fetchCoupons() and UpsertCoupon for each, matched on
  (source, external_id); new stores are matched to existing stores by domain, and unmatched ones
  go to an "Unmatched merchants" Filament page where I can map or ignore them
- imported coupons start as is_verified=false; never overwrite fields I edited by hand
  (track a manually_edited_at column and skip those fields)
- schedule: every 6 hours per network with API enabled; log a summary row (imported, updated,
  skipped, failed) to an import_runs table with a Filament page
- Cuelinks has no API on my account yet: also support CSV upload from the Cuelinks dashboard
Tests with Http::fake fixtures. Commit as "T-16 coupon import".
```

**Acceptance:** running the job on staging imports Admitad coupons; the Import runs page shows the counts.
