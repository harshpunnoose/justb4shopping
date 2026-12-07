<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-42 · First-week review

**Phase:** Launch: hardening, backups, monitoring and go-live (T-35 to T-42, about 1.5 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-42-first-week-review`.
2. Start a fresh Claude Code session in the repo and set the model: `/model haiku`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-42. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Haiku · **Depends on:** T-41 plus 7 days of traffic · **Touches:** redirects, small fixes

```
It has been a week since launch. Using the 404 log, redirect hit counts, zero-result searches,
Sentry issues and the failed jobs list, give me a prioritised list of fixes (top 10). Fix the
small ones now (missing redirects, copy, minor bugs) and list the rest as follow-up tasks in
docs/PROGRESS.md. Commit as "T-42 week one fixes".
```

**Acceptance:** fewer than 20 daily 404s on old URLs; no unresolved Sentry errors affecting the redirect.
