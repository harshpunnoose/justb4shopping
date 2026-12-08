<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-26 · Similar and alternative products

**Phase:** Phase 1 MVP: product search and price comparison (T-18 to T-26, about 3 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-26-similar-and-alternative-products`.
2. Start a fresh Claude Code session in the repo and set the model: `/model sonnet`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-26. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Sonnet · **Depends on:** T-21 · **Touches:** `app/Actions/Products/SimilarProducts.php`

```
Blocks follow docs/DESIGN.md section 7, product page item 9 (scroll-snap rows, no JS carousel).
Add "Similar products" and "Cheaper alternatives" blocks to the product page:
- similar: same category, closest by the Meilisearch /similar endpoint on the embedder set up
  in T-21 (filter by category and country), excluding variants of the same product
- cheaper alternatives: same category, lowest price at least 10% lower, similar key specs
- computed nightly and cached per product; 6 items each, with lowest price and /go/ link
Tests. Commit as "T-26 similar products".
```

**Acceptance:** each product page shows 6 similar items that a human would agree are related.
