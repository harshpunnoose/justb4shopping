<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-05 · Staging deploy through Coolify and Cloudflare

**Phase:** Phase 0: foundation (T-01 to T-05, about 1 week)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-05-staging-deploy-through-coolify`.
2. Start a fresh Claude Code session in the repo and set the model: `/model sonnet`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-05. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Sonnet · **Depends on:** T-03, T-04 · **Touches:** `Dockerfile` or Nixpacks config, `ops/coolify.md`, `config/trustedproxy`

**Goal:** every push to `main` auto-deploys to `staging.justb4shopping.com`, protected by a password.

**Steps:** Coolify resources for Postgres (pgvector), Redis, Meilisearch; app from GitHub with build and release commands (`migrate --force`, caches); Horizon and scheduler as separate processes; Cloudflare DNS, Full (strict) SSL; trust Cloudflare proxies; basic-auth or Cloudflare Access on staging; `noindex` header on staging.

```
Prepare this app to deploy on Coolify behind Cloudflare and write ops/coolify.md with click-by-click
steps for me. Needed:
- a production Dockerfile (php 8.3 fpm + nginx, or FrankenPHP) with opcache on, assets built in
  a node stage, non-root user; health check on /up
- post-deploy commands: php artisan migrate --force, optimize, filament:optimize
- separate Coolify services for: web, horizon worker, scheduler (schedule:work)
- Postgres 17 with pgvector image, Redis, Meilisearch, all on the private network, no public ports
- trust Cloudflare proxy IPs so request()->ip() is the real visitor IP (CF-Connecting-IP)
- middleware that adds X-Robots-Tag: noindex when APP_ENV is not production
- list every environment variable Coolify needs, with which are secrets
Also give me the Cloudflare DNS and SSL settings (Full strict, Always HTTPS) and how to put
staging behind Cloudflare Access with my email. Commit as "T-05 deploy config".
```

**Acceptance:** pushing a change to `main` appears on staging within 5 minutes; staging asks for a login; `/up` returns 200; response headers include `noindex`.
