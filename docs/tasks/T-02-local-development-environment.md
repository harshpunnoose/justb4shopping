<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-02 · Local development environment

**Phase:** Phase 0: foundation (T-01 to T-05, about 1 week)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-02-local-development-environment`.
2. Start a fresh Claude Code session in the repo and set the model: `/model sonnet`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-02. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Sonnet · **Depends on:** T-01 · **Touches:** `compose.yaml`, `.env.example`, `config/scout.php`

**Goal:** one command starts MySQL 8.4, Redis and Meilisearch locally.

**Steps:** install Laravel Sail with mysql, redis, meilisearch, mailpit; pin the MySQL image to `mysql:8.4`; install Scout and Horizon; document start commands.

```
Set up local development with Laravel Sail for this project:
- services: mysql (pin image mysql:8.4), redis, meilisearch, mailpit; Meilisearch on a current
  v1.x image (vector store and /similar endpoint are needed in T-21 and T-26)
- install laravel/scout with the meilisearch driver, and laravel/horizon
- QUEUE_CONNECTION=redis, CACHE_STORE=redis, SESSION_DRIVER=redis in .env.example
- config/database.php mysql connection: charset utf8mb4, collation utf8mb4_unicode_ci, strict mode on,
  timezone +00:00 (store UTC)
- add a "Local setup" section to README.md with exact commands (sail up -d, migrate, npm run dev)
Run the containers, run migrations, and show me that /up returns 200 and that
Meilisearch health returns available. Commit as "T-02 local environment".
```

**Acceptance:** `sail up -d && sail artisan migrate` runs clean, `http://localhost` loads, Mailpit opens on port 8025.
