<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-34 · Admin dashboard and daily report email

**Phase:** Phase 1 MVP: SEO, migration and finance (T-27 to T-34, about 2 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-34-admin-dashboard-and-daily`.
2. Start a fresh Claude Code session in the repo and set the model: `/model haiku`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-34. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Haiku · **Depends on:** T-32, T-22 · **Touches:** `app/Filament/Widgets/*`, `app/Console/Commands/DailyReport.php`

```
Add Filament dashboard widgets using existing Actions only (no new business logic):
a country filter (default all), clicks today vs yesterday, top 10 stores by clicks (7 days), commission this month,
coupons expiring in 3 days, failed import runs, zero-result searches (7 days), AI spend this month.
Add a daily 8:00 IST email to admins with the same numbers. Tests for the command.
Commit as "T-34 dashboard".
```

**Acceptance:** dashboard loads in under 1 second; the email arrives in Mailpit with real numbers.
