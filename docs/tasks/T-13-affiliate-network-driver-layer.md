<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-13 · Affiliate network driver layer

**Phase:** Phase 1 MVP: affiliate engine (T-13 to T-17, about 1.5 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-13-affiliate-network-driver-layer`.
2. Start a fresh Claude Code session in the repo and set the model: `/model opus`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-13. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Opus · **Depends on:** T-06, T-10 · **Touches:** `app/Affiliate/*` (new), `config/affiliate.php`

**Goal:** one interface for all networks, so adding a network later is a single class.

```
Design app/Affiliate as a driver system (like Laravel's Manager pattern):
- interface AffiliateNetworkDriver with: buildDeeplink(NetworkProgram, string $targetUrl,
  string $subId): string; fetchPrograms(): iterable; fetchCoupons(): iterable;
  fetchConversions(Carbon $from, Carbon $to): iterable; supportsApi(): bool
- DTOs (readonly classes) ProgramData, CouponData, ConversionData
- drivers: CuelinksDriver (deeplink via linkredirect URL with subid; API methods behind the
  CUELINKS_API_KEY, gracefully returning nothing when the key is missing), AdmitadDriver
  (OAuth client credentials with token cached in Redis; deeplink generator API; sub_id param)
- a ManualDriver for programs joined directly (template string with {url} and {subid})
- credentials come from the AffiliateNetwork model (encrypted), not env, except as fallback
Use Http::fake in Pest tests with recorded sample JSON fixtures in tests/Fixtures. No real
API calls in tests. Write docs/affiliate.md explaining how to add a new network.
Commit as "T-13 affiliate drivers".
```

**Acceptance:** `php artisan tinker` can build a Cuelinks and an Admitad deeplink for a store; tests pass without network access.
