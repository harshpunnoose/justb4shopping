<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-17 · More networks: vCommission and INRDeals

**Phase:** Phase 1 MVP: affiliate engine (T-13 to T-17, about 1.5 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-17-more-networks-vcommission-and`.
2. Start a fresh Claude Code session in the repo and set the model: `/model haiku`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-17. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Haiku (repeats T-13 pattern; switch to Sonnet if it struggles) · **Depends on:** T-16, approvals (manual) · **Touches:** `app/Affiliate/Drivers/*`

```
Read docs/affiliate.md and the AdmitadDriver. Add VCommissionDriver and InrDealsDriver following
exactly the same pattern: deeplink with sub_id, fetchCoupons, fetchConversions. API base URLs and
auth: <PASTE FROM EACH NETWORK'S API DOCS PAGE>. Add fixtures and tests like the Admitad ones,
register them in config/affiliate.php and seed the two networks. Commit as "T-17 more networks".
```

**Acceptance:** both networks appear in admin; their tests pass; a test deeplink opens the right store.
