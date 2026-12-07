<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-33 · Finance: expenses and monthly profit and loss

**Phase:** Phase 1 MVP: SEO, migration and finance (T-27 to T-34, about 2 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-33-finance-expenses-and-monthly`.
2. Start a fresh Claude Code session in the repo and set the model: `/model sonnet`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-33. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Sonnet · **Depends on:** T-32 · **Touches:** `app/Filament/Finance/*`, `app/Actions/Finance/MonthlyPnl.php`

```
Add to the Finance cluster:
- Expenses resource: date, category (hosting, domain, AI API, marketing, freelancers, tools,
  tax, other; editable list), vendor, amount, GST amount, payment method, receipt upload,
  recurring flag (monthly/yearly) that auto-creates the next entry
- Monthly P&L page: per month, income (approved + paid commission by network), expenses by
  category, net profit, margin; year selector by Indian financial year (April to March);
  comparison with previous month
- downloadable P&L PDF per month and a year-end CSV for my accountant
- dashboard widget: this month's income vs expenses
Tests for MonthlyPnl with fixed numbers including the April year boundary. Commit as "T-33 pnl".
```

**Acceptance:** entering this month's VPS and domain cost shows the right net figure; FY switch shows April to March.
