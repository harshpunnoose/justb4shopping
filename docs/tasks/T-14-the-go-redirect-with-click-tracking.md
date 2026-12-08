<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-14 · The /go/ redirect with click tracking

**Phase:** Phase 1 MVP: affiliate engine (T-13 to T-17, about 1.5 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-14-the-go-redirect-with`.
2. Start a fresh Claude Code session in the repo and set the model: `/model opus`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-14. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Opus · **Depends on:** T-13 · **Touches:** `app/Http/Controllers/GoController.php`, `app/Actions/Affiliate/*`, `routes/web.php`

**Goal:** every outbound link is `/go/{type}/{id}`, logs a click in under 50 ms, and 302s to the affiliate link.

```
Implement the outbound redirect:
- routes /go/store/{store}, /go/coupon/{coupon}, /go/deal/{deal}, /go/offer/{offer}
- Action ResolveOutboundLink picks the NetworkProgram (for now: the first active one; ranking
  comes in T-15), builds the deeplink with a sub_id = click uuid, and returns the URL
- Action RecordClick writes the click via a queued job (do not slow the redirect): uuid, hashed IP
  (sha256 with app key salt), user agent, referrer, page URL, clickable morph, program, site country_id and visitor country (CF-IPCountry)
- 302 redirect with Cache-Control: no-store and X-Robots-Tag: noindex, nofollow; rel="nofollow
  sponsored" on every /go/ link in Blade (add a helper)
- bot filter: skip recording for known bot user agents but still redirect
- fallback: if no program, redirect to the store homepage and log a warning
- rate limit 60 per minute per IP
Tests: correct redirect URL, click row created, bot not recorded, missing program fallback.
Commit as "T-14 go redirect".
```

**Acceptance:** clicking "Show code" on staging opens the store through the network link; a row appears in `clicks` with the same uuid as the sub\_id.
