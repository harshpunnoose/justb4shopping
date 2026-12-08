<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-56 · Festival hubs with countdown and campaign calendar

**Phase:** Phase 2c: festivals, SEO pages and channels (T-56 to T-60, about 2.5 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-56-festival-hubs-with-countdown`.
2. Start a fresh Claude Code session in the repo and set the model: `/model sonnet`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-56. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Sonnet · **Depends on:** T-44, T-52, T-53

```
UI follows docs/DESIGN.md (festival banner slot with fixed height, section 7 Home item 2).
Add festival and sale hubs (Diwali, Big Billion Days, Great Indian Festival, IPL, Republic Day,
End of Reason Sale and any I add):
- festivals (name, slug, year, store nullable, starts_at, ends_at, early_access_at, countdown
  target, banner images desktop/mobile, colour, intro, FAQ, SEO fields, status draft|scheduled|
  live|ended) and festival_items (morph: store, coupon, deal, bank_offer, product, ordered, pinned)
- evergreen URL per festival (/sale/big-billion-days) that keeps its rankings each year; the
  current year's edition shows, past editions are archived below
- page: countdown before start, "live now" with a timer to the end, best bank offers for that
  sale (T-53), top deals by clicks, price insight tags on products (T-46), "Remind me" button that
  watches the festival and sends festival_start through T-48
- scheduler: auto publish at starts_at minus N days (setting), switch hero banner on the home page
  during live dates, auto end and archive
- Filament: Festivals resource with item picker, a Campaign calendar page (month view of all
  festivals and their states), clone last year's festival
Feature key festivals. Tests for the scheduler states. Commit as "T-56 festivals".
```

**Admin controls:** Festivals (create, clone, schedule, pick items, banners), Campaign calendar, home banner takeover switch, festival reminder template.

**Acceptance:** a festival scheduled for tomorrow shows a countdown today, goes live on its own at the start time and shows in the calendar.
