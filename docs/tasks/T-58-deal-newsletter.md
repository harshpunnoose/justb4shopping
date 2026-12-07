<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-58 · Deal newsletter

**Phase:** Phase 2c: festivals, SEO pages and channels (T-56 to T-60, about 2.5 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-58-deal-newsletter`.
2. Start a fresh Claude Code session in the repo and set the model: `/model haiku`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-58. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Haiku · **Depends on:** T-48

```
Add a newsletter on the notification hub: subscribe form with double opt-in, weekly digest of
top deals and coupons (chosen by clicks and admin picks) sent as type "newsletter" in batches,
unsubscribe, open/click tracking through /go/ sub_id "newsletter". Filament page to pick items,
preview, schedule and send; template from T-44. Commit as "T-58 newsletter".
```

**Admin controls:** newsletter switch, send day and time, item picks, template, subscribers list.

**Acceptance:** a preview email renders and a scheduled test send reaches Mailpit.
