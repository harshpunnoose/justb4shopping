<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-27 · Earnings import and click-to-sale matching

**Phase:** Phase 1 MVP: SEO, migration and finance (T-27 to T-34, about 2 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-27-earnings-import-and-click`.
2. Start a fresh Claude Code session in the repo and set the model: `/model opus`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-27. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Opus · **Depends on:** T-14, T-17 · **Touches:** `app/Jobs/ImportConversions.php`, `app/Http/Controllers/PostbackController.php`

```
Import affiliate earnings:
- job ImportConversions(network, from, to) uses driver->fetchConversions() and upserts on
  (network_id, external_id); status changes (pending -> approved/rejected) update the row and
  are logged
- postback endpoint /postback/{network}/{secret} for networks that support server-to-server
  postbacks; secret per network; IP allow-list setting; idempotent
- link each conversion to its click via sub_id = click uuid; unlinked ones still count for totals
- manual CSV upload in Filament for networks without an API (Cuelinks for now), with a column
  mapping preset per network
- schedule: daily for last 45 days (statuses change late)
- store amounts in paise and original currency
Tests incl. status change and duplicate postbacks. Commit as "T-27 earnings import".
```

**Acceptance:** a test conversion with a known sub\_id links to the right click and shows on that store's EPC after `app:recalculate-epc`.
