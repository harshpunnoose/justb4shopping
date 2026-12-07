<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-35 · Performance and caching

**Phase:** Launch: hardening, backups, monitoring and go-live (T-35 to T-42, about 1.5 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-35-performance-and-caching`.
2. Start a fresh Claude Code session in the repo and set the model: `/model sonnet`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-35. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Sonnet · **Depends on:** T-23, T-31 · **Touches:** `config/responsecache.php`, `app/Http/Middleware/*`, `ops/cloudflare.md`

```
Make the site fast and cheap to serve on one 8 GB VPS:
- full-page cache for anonymous visitors (responsecache) with tag-based busting on model changes
- Cloudflare cache rules: cache HTML for anonymous users for 10 minutes at the edge on store,
  category and product pages (bypass when a session cookie exists), long cache for /build assets;
  write the exact rules in ops/cloudflare.md
- database: add missing indexes found by running the slow pages with query logging; fix N+1s
  (enable Model::preventLazyLoading in non-production)
- Postgres and PHP-FPM/OPcache tuning values for 8 GB RAM in ops/server-tuning.md
- load test with k6 script in ops/k6/ (100 virtual users, home/store/product/search/go mix)
Report before/after p95 times. Commit as "T-35 performance".
```

**Acceptance:** k6 run against staging shows p95 under 400 ms at 100 virtual users with no errors.
