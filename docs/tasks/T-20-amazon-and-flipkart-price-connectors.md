<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-20 · Amazon and Flipkart price connectors

**Phase:** Phase 1 MVP: product search and price comparison (T-18 to T-26, about 3 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-20-amazon-and-flipkart-price`.
2. Start a fresh Claude Code session in the repo and set the model: `/model sonnet`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-20. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Sonnet · **Depends on:** T-19, Amazon and Flipkart approvals (manual) · **Touches:** `app/Ingestion/Sources/*`

```
Add two API sources to app/Ingestion:
- AmazonCreatorsSource using the Amazon Creators API (PA-API 5 is retired, do not use it):
  GetItems by ASIN for products we already track; obey the rate limit (start at 1 request per
  second, 8,640 per day) with a Redis token bucket; refresh popular products more often
- FlipkartSource using the Flipkart Affiliate API (product feed and search by FSN); first write a
  small artisan command app:flipkart-probe that calls one endpoint and prints the raw response,
  because the public docs are old and may differ
Both go through the same normalise/match/upsert pipeline from T-19. Credentials from the
AffiliateNetwork model. Fixtures and tests. Docs in docs/affiliate.md. Commit as "T-20 amazon flipkart".
```

**Acceptance:** for 10 tracked products, the product page shows Amazon and Flipkart prices updated within the last 24 hours.
