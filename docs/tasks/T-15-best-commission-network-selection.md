<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-15 · Best-commission network selection

**Phase:** Phase 1 MVP: affiliate engine (T-13 to T-17, about 1.5 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-15-best-commission-network-selection`.
2. Start a fresh Claude Code session in the repo and set the model: `/model opus`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-15. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Opus · **Depends on:** T-14 · **Touches:** `app/Actions/Affiliate/RankPrograms.php`, `app/Console/Commands/RecalculateEpc.php`

**Goal:** when a store is on several networks, send the click to the one expected to earn the most.

```
Implement program ranking for ResolveOutboundLink:
- score = own EPC (approved + pending commission / clicks, last 30 days) when the program has
  at least 100 clicks; otherwise estimated EPC = commission_value x assumed conversion rate
  (setting, default 2%) x average order value per store (setting, default Rs 1500)
- add a 10% exploration share: 1 in 10 clicks goes to the second-best program so EPC stays fresh
  (configurable, 0 disables)
- admin can pin a program per store (pinned_network_program_id) which overrides ranking
- nightly command app:recalculate-epc stores epc_cache on network_programs
- show the ranking and each program's EPC on the Store edit page in Filament
Write unit tests for the scoring with fixed numbers, including the tie and pinned cases.
Commit as "T-15 best commission".
```

**Acceptance:** with two programs for one store, test clicks go to the higher-EPC program about 90% of the time; pinning switches it at once.
