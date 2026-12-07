<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-40 · Monitoring, logs and alerts

**Phase:** Launch: hardening, backups, monitoring and go-live (T-35 to T-42, about 1.5 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-40-monitoring-logs-and-alerts`.
2. Start a fresh Claude Code session in the repo and set the model: `/model haiku`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-40. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Haiku · **Depends on:** T-36, Sentry and UptimeRobot accounts (manual) · **Touches:** `config/logging.php`, `config/sentry.php`, `routes/web.php`

```
Add monitoring:
- sentry/sentry-laravel with DSN from env, performance sampling 10%, PII scrubbing
- spatie/laravel-health checks: database, redis, meilisearch, queue running, schedule running,
  disk space (alert at 80%), backup age, failed jobs; JSON endpoint /health/{secret} for
  UptimeRobot and a Filament health page
- daily log rotation, 14 days kept; JSON logs in production
- write the UptimeRobot monitors I need to create (URLs, keywords, intervals) in docs/operations.md
Commit as "T-40 monitoring".
```

**Acceptance:** stopping Redis on staging triggers a failed health check and an alert email within 5 minutes.
