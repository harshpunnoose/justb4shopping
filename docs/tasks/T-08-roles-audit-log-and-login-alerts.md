<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-08 · Roles, audit log and login alerts

**Phase:** Phase 1 MVP: core site and admin (T-06 to T-12, about 2 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-08-roles-audit-log-and`.
2. Start a fresh Claude Code session in the repo and set the model: `/model sonnet`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-08. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Sonnet · **Depends on:** T-07 · **Touches:** `app/Policies/*`, Filament Shield config, `app/Listeners/*`

**Goal:** every admin change is recorded, and you get an email for every new admin login.

```
Add to the Filament admin:
- bezhansalleh/filament-shield with roles super_admin, editor (content only), finance (finance only)
- spatie/laravel-activitylog logging create/update/delete on all models (except clicks), with a
  read-only Filament "Audit log" page filterable by user, model and date
- a listener on successful admin login that emails the user: time (IST), IP, approximate location
  from Cloudflare CF-IPCountry header, user agent; and on failed 2FA attempts after 3 fails
- a "Login history" table and Filament page
Tests for each. Update docs/PROGRESS.md. Commit as "T-08 roles and audit".
```

**Acceptance:** editing a store shows an entry in Audit log; logging in sends an email to Mailpit.
