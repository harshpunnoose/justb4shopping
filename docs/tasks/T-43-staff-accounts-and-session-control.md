<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-43 · Staff accounts and session control

**Phase:** Phase 2a: admin control center, coupons, price insight and alerts (T-43 to T-50, about 4 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-43-staff-accounts-and-session`.
2. Start a fresh Claude Code session in the repo and set the model: `/model sonnet`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-43. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Sonnet · **Depends on:** T-08 · Do this first if you hire anyone.

```
Add staff management for the admin: invite by email (signed link, forced 2FA setup), super_admin
can reset another user's 2FA after re-entering their own code, list and revoke active sessions
(database session driver for admin), optional IP allow-list per role, auto-lock after 30 days
inactive. Audit everything. Tests. Commit as "T-43 staff accounts".
```

**Acceptance:** an invited editor must set up 2FA and cannot see the Finance cluster.
