<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-63 · Public API for the mobile app and extension

**Phase:** Phase 2e: API, browser extension, Hindi, second country and scale (T-63 to T-67, about 3.5 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-63-public-api-for-the`.
2. Start a fresh Claude Code session in the repo and set the model: `/model sonnet`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-63. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Sonnet · **Depends on:** T-49, T-54, T-61

```
Create /api/v1 using the existing Actions (no duplicated logic): search, product (with price
insight and card price), offers, stores, coupons and votes, deals, categories, watchlist, alerts
and preferences, my cards, cashback balance and orders, festivals, IPOs, auth via Sanctum tokens.
Every content endpoint takes ?country= (default from the user's saved country, else in) and
returns money with its currency.
Add an endpoint for the extension: GET /api/v1/extension/lookup?url= that returns the store, the
best coupons and cheaper offers for a product URL. API Resources, rate limits, versioning, and
Scribe docs at /docs/api (admin only). Each endpoint respects its feature switch. Feature tests
per endpoint. Commit as "T-63 api".
```

**Admin controls:** API switch, rate limits per token type, list and revoke API tokens.

**Acceptance:** Scribe docs list every endpoint; turning a feature off makes its endpoint return 404.
