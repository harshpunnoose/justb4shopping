<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-55 · IPO pages: calendar, GMP, allotment status and broker offers

**Phase:** Phase 2b: travel, offer hubs, cards and IPOs (T-51 to T-55, about 3 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-55-ipo-pages-calendar-gmp`.
2. Start a fresh Claude Code session in the repo and set the model: `/model sonnet`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-55. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Sonnet · **Depends on:** T-44, T-13, Upstox developer app (manual)

```
UI follows docs/DESIGN.md section 7 (IPO: table on desktop, cards on mobile, status badges).
Add an IPO section using the Upstox IPO API (key from env): upcoming, open, closed and listed IPOs
(mainboard and SME) with dates, price band, lot size and live subscription where available; sync
job every 2 hours on open days, daily otherwise; pages /ipo and /ipo/{slug} with SEO and FAQ schema.
- GMP: ipo_gmp_entries (ipo, value, source, recorded_at) entered by admin or from an optional
  feed driver; shown only when the gmp switch is on, always labelled "unofficial grey market
  estimate, not advice" with the time of the last update; GMP history mini chart
- allotment status: registrars table (KFin Technologies, MUFG Intime (formerly Link Intime),
  Bigshare, Skyline and others) with their allotment check URL; admin picks the registrar per
  IPO and the page shows "Check allotment" with the date and the right link (no scraping of
  registrar sites)
- broker offers: demat programs (Upstox, Angel One, Groww, Zerodha) with benefits, order and
  "Open demat account" buttons through /go/, managed in Filament
- IPO alerts: users can watch an IPO (T-47) for "opens tomorrow", "allotment today", "listing
  today" messages through T-48
- disclaimer text from settings on every IPO page (facts only, no advice wording)
Feature keys ipo, ipo_gmp. Tests with fixtures. Commit as "T-55 ipo".
```

**Admin controls:** IPOs (edit, feature, hide), GMP entries and switch, Registrars, Broker offers and order, disclaimer text, IPO alert templates.

**Acceptance:** /ipo lists this week's IPOs with correct dates from the API; an IPO with a registrar set shows a working "Check allotment" link; turning GMP off hides it everywhere.
