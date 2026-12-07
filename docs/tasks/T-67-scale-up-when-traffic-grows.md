<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-67 · Scale up when traffic grows

**Phase:** Phase 2e: API, browser extension, Hindi, second country and scale (T-63 to T-67, about 3.5 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-67-scale-up-when-traffic`.
2. Start a fresh Claude Code session in the repo and set the model: `/model sonnet`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-67. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Sonnet · **Depends on:** real traffic data

```
Traffic has grown (<PASTE GA AND SERVER NUMBERS>). Profile the app, then: move to Laravel Octane
(FrankenPHP) if it helps, add a read replica or move Meilisearch to its own small VPS if CPU-bound,
move notification and channel queues to their own worker, and write the new server layout in
docs/operations.md with monthly cost. Commit as "T-67 scale".
```

**Acceptance:** p95 stays under 400 ms at twice the current peak in a k6 run.

**Later, not planned yet:** native mobile app (Ionic + Capacitor on the T-63 API), more regional languages (Tamil, Telugu, Marathi, Bengali reuse T-65), ferry tickets (no affiliate programs found), and showing review text copied from other sites (legal risk).
