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
Launch <COUNTRY> (code <cc>) on the multi-country foundation that already exists since the MVP
(docs/COUNTRIES.md: /{cc}/ prefix, root chooser and detection, switcher, hreflang, per-country
sitemaps, launch checklist). This task adds what a second live country needs:
- per-country stores, networks (add drivers for the networks that cover it, e.g. Admitad, Involve
  Asia, Impact, Awin, following docs/affiliate.md), legal pages and SEO defaults for <cc>
- exchange_rates filled daily from a free source; finance reports split by country and currency
  with INR conversion at the stored daily rate
- cross-country price view on product pages (docs/COUNTRIES.md section 7)
- per-country feature switches from T-44 reviewed for <cc>
- verify hreflang pairs between /in/ and /<cc>/ for stores and products that exist in both, and
  that the root sends visitors from <cc> to /<cc>/ once
Run the <cc> launch checklist before setting it live. Tests.
Commit as "T-66 multi-country".
```

**Admin controls:** Countries (on/off), per-country feature switches, per-country networks and stores, exchange rates.

**Acceptance:** /<cc>/ pages show local-currency prices and only that country's stores; hreflang pairs validate; a visitor from <cc> lands on /<cc>/ from the root; a feature switched off for <cc> stays on for India.
