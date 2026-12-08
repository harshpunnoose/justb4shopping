<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-41 · Production launch and DNS cutover

**Phase:** Launch: hardening, backups, monitoring and go-live (T-35 to T-42, about 1.5 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-41-production-launch-and-dns`.
2. Start a fresh Claude Code session in the repo and set the model: `/model opus`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-41. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Opus · **Depends on:** T-31, T-35 to T-40 · **Touches:** `docs/launch.md`, Coolify production app

**Goal:** switch justb4shopping.com to the new site with near-zero downtime and a rollback plan.

```
Write docs/launch.md as a minute-by-minute checklist for my launch night, then walk me through it
live. Include:
- T-7 days: lower Cloudflare DNS TTL; freeze coupon edits on the old site (or note to re-import)
- create the production Coolify app (separate DB from staging), set all production env values
  (APP_ENV=production, real keys), remove noindex/basic auth for production only
- run the India launch checklist (docs/COUNTRIES.md section 5) and set India to live
- final run of app:legacy-import on production, app:check-redirects against production host
  override, app:search-sync, sitemaps, create admin with 2FA
- switch the Cloudflare A record to the VPS; purge cache; run app:smoke on the live domain
- check the root behaviour on the live domain (from India you land on /in/ once; a crawler user
  agent gets the chooser), and that old URLs 301 to /in/ in one hop
- submit /sitemap.xml in Search Console and Bing, and add https://www.justb4shopping.com/in/ as
  a URL-prefix property; check robots.txt and a few URL inspections
- rollback: keep the old shared hosting live for 30 days; steps to point DNS back in 2 minutes
- first 48 hours watch list: 404 log, Sentry, /go/ click counts vs old site, network dashboards
Commit as "T-41 launch plan".
```

**Acceptance:** the live domain serves the new site, smoke test passes, clicks are recorded, and the old site is still reachable by its hosting URL for rollback.
