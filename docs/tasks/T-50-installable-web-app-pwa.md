<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-50 · Installable web app (PWA)

**Phase:** Phase 2a: admin control center, coupons, price insight and alerts (T-43 to T-50, about 4 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-50-installable-web-app-pwa`.
2. Start a fresh Claude Code session in the repo and set the model: `/model sonnet`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-50. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Sonnet · **Depends on:** T-48

```
Use the palette and icons from docs/DESIGN.md for the manifest and splash.
Make the public site an installable PWA: manifest (start_url / so the country rules apply), icons, extend public/sw.js from T-48 with
Workbox: offline fallback page and stale-while-revalidate for listing pages, never caching /go/,
/account or admin. Install prompt shown after the second visit (setting). Lighthouse PWA checks
pass. Commit as "T-50 pwa".
```

**Admin controls:** PWA switch and install prompt setting.

**Acceptance:** "Add to home screen" works on Android Chrome, and the offline page shows with the network off.
