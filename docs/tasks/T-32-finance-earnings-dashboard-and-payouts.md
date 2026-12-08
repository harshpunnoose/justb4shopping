<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-32 · Finance: earnings dashboard and payouts

**Phase:** Phase 1 MVP: SEO, migration and finance (T-27 to T-34, about 2 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-32-finance-earnings-dashboard-and`.
2. Start a fresh Claude Code session in the repo and set the model: `/model sonnet`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-32. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Sonnet · **Depends on:** T-27, T-08 · **Touches:** `app/Filament/Finance/*` (a Finance cluster)

```
Create a Filament "Finance" cluster visible only to super_admin and finance roles:
- Earnings page: filters (date range, network, store, status); stats (clicks, conversions,
  conversion rate, pending, approved, rejected, paid commission, EPC); chart of daily commission;
  table by store and by network; drill down to conversions
- Payouts resource: network, period, amount, received date, bank reference, attached remittance
  file; mark conversions as paid when a payout is recorded; outstanding balance per network
- export any table to CSV/XLSX (filament export action)
- country filter on every page (default all countries); totals in INR, per-country rows in the
  country's currency with the INR value (INR only until T-66 adds exchange rates); Indian digit
  grouping for INR; dates in IST
Tests for the totals with known factory data. Commit as "T-32 finance earnings".
```

**Acceptance:** totals on the Earnings page match a hand count from a seeded dataset; CSV export opens in Excel.
