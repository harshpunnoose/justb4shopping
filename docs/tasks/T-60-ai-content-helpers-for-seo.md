<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-60 · AI content helpers for SEO

**Phase:** Phase 2c: festivals, SEO pages and channels (T-56 to T-60, about 2.5 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-60-ai-content-helpers-for`.
2. Start a fresh Claude Code session in the repo and set the model: `/model sonnet`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-60. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Sonnet · **Depends on:** T-24, T-44

```
Using the existing app/AI client (claude-haiku-5-5, Batch API), add Filament actions that draft
store descriptions, store FAQs, category intros, festival intros and deal titles from facts we
hold. Drafts go to the T-44 approval queue "AI drafts"; nothing publishes without my approval.
Same budget guard as T-24, with a monthly AI budget setting. Commit as "T-60 ai content".
```

**Admin controls:** AI drafts queue, monthly AI budget, which content types can be drafted.

**Acceptance:** 20 store FAQ drafts appear in the queue; approving one shows it with FAQ schema.
