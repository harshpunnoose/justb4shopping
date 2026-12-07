<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-66 · Second country

**Phase:** Phase 2e: API, browser extension, Hindi, second country and scale (T-63 to T-67, about 3.5 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-66-second-country`.
2. Start a fresh Claude Code session in the repo and set the model: `/model opus`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-66. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Opus · **Depends on:** T-65, T-29 · You choose the country first (the source map suggests UAE, Singapore, Malaysia or Indonesia).

```
Turn on multi-country for <COUNTRY>: URL scheme (subfolder /ae/ recommended for SEO, explain
the trade-off and how it combines with the /hi/ language prefix), country detection from
CF-IPCountry with a switcher (no forced redirects for bots), per-country stores, networks
(add drivers for the networks that cover it, e.g. Admitad, Involve Asia, Impact, Awin, following
docs/affiliate.md), currency formatting, hreflang alternates and per-country sitemaps,
country-scoped Meilisearch filter, per-country feature switches from T-44, finance reports split
by country and currency with INR conversion at a stored daily rate. Tests.
Commit as "T-66 multi-country".
```

**Admin controls:** Countries (on/off), per-country feature switches, per-country networks and stores, exchange rates.

**Acceptance:** /ae/ pages show AED prices and only UAE stores; hreflang pairs validate; a feature switched off for the UAE stays on for India.
