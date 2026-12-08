<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-39 · Backups and restore drill

**Phase:** Launch: hardening, backups, monitoring and go-live (T-35 to T-42, about 1.5 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-39-backups-and-restore-drill`.
2. Start a fresh Claude Code session in the repo and set the model: `/model sonnet`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-39. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Sonnet · **Depends on:** T-05, B2 bucket (manual) · **Touches:** `config/backup.php`, `docs/operations.md`

```
Set up backups with spatie/laravel-backup:
- nightly at 02:30 IST: MySQL dump (mysqldump --single-transaction) + storage/app/public (logos, uploads) to Backblaze B2
  (S3 driver), encrypted with a password from env
- keep 7 daily, 4 weekly, 6 monthly; health check emails me if the newest backup is older than
  26 hours or larger/smaller than expected
- also enable Coolify's own scheduled MySQL backup to the same bucket as a second copy
- write a restore runbook in docs/operations.md and a command app:restore-drill that restores the
  latest backup into a scratch database and counts rows in key tables
Run the drill on staging and show me the output. Commit as "T-39 backups".
```

**Acceptance:** the restore drill on staging prints row counts matching the live database.
