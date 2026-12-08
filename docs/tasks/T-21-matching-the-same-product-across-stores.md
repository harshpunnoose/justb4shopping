<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-21 · Matching the same product across stores

**Phase:** Phase 1 MVP: product search and price comparison (T-18 to T-26, about 3 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-21-matching-the-same-product`.
2. Start a fresh Claude Code session in the repo and set the model: `/model opus`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-21. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Opus · **Depends on:** T-19 · **Touches:** `app/Ingestion/Matching/*`, `app/Filament/Pages/MatchQueue.php`

**Goal:** one product page per real product, even when stores name it differently.

```
Implement product matching in steps, cheapest first:
1. exact identifier (EAN/GTIN, model number normalised, ASIN/FSN map)
2. rules: same brand + normalised model number + key variant attributes (storage, colour, size)
3. vector similarity on title embeddings held in Meilisearch (MySQL Community has no vector
   distance search, so Meilisearch is the vector store): configure an embedder on the products
   index (built-in huggingFace embedder with a small multilingual model such as
   multilingual-e5-small running on the VPS CPU, OR userProvided vectors from a small ONNX/HTTP
   service; pick the cheaper option for a single 8 GB VPS and explain why), then query with
   hybrid search / the /similar endpoint. MySQL keeps only the match decisions. Threshold: above 0.92 auto-match,
   0.80 to 0.92 goes to a review queue, below creates a new product
- Filament "Match queue" page: side-by-side candidates, Approve, Reject, Create new, with keyboard
  shortcuts so I can clear 100 items quickly
- matching decisions are stored and reused so the same item is never asked twice
Tests with tricky examples (iPhone 16 128GB Black vs iPhone 16 256GB). Commit as "T-21 matching".
```

**Acceptance:** the match queue shows pending pairs; approving one moves that store's price onto the existing product page.
