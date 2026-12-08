<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-30 · Migrate data from the CodeIgniter site

**Phase:** Phase 1 MVP: SEO, migration and finance (T-27 to T-34, about 2 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-30-migrate-data-from-the`.
2. Start a fresh Claude Code session in the repo and set the model: `/model opus`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-30. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Opus · **Depends on:** T-06, T-11; old site backup (manual) · **Touches:** `app/Console/Commands/Migrate/*`, `database/legacy/` (git-ignored), `docs/migration.md`

**Goal:** every store, category, coupon, page and user from the old MySQL database in the new MySQL 8.4 database, re-runnable as often as needed.

**Tip:** this can run earlier (right after T-11) if you want real data while building pages.

```
I have a MySQL dump of the old CodeIgniter site at database/legacy/old.sql (git-ignored, do
not commit). Steps:
1. Add a temporary "legacy" MySQL service to Sail, import the dump, and inspect its tables.
   Show me a mapping table: old table/column -> new table/column, and anything with no home.
   Wait for my OK before writing the importer.
2. Write idempotent artisan commands app:legacy-import {--only=stores,categories,coupons,
   pages,users} that map IDs (legacy_id columns), convert encodings to UTF-8, clean HTML,
   download and convert store logos to WebP, and keep old slugs.
   Everything imported belongs to India (country in).
3. Old admin users are NOT migrated as admins (they must be recreated with 2FA).
4. Produce a report: counts old vs new per entity and a list of failed rows.
Write docs/migration.md. Tests using a tiny SQLite fixture of legacy rows.
Commit as "T-30 legacy import".
```

**Acceptance:** report shows matching counts for stores and coupons; spot-check 10 stores against the live old site.
