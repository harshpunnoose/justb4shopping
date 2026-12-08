<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-51 · Flights and hotels with fare watchlist

**Phase:** Phase 2b: travel, offer hubs, cards and IPOs (T-51 to T-55, about 3 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-51-flights-and-hotels-with`.
2. Start a fresh Claude Code session in the repo and set the model: `/model sonnet`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-51. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Sonnet · **Depends on:** T-13, T-47, T-49, Travelpayouts approval (manual)

```
UI follows docs/DESIGN.md section 7 (Offer hubs, card offers, IPO, travel) and section 6 cards.
Add a TravelpayoutsDriver (deeplinks with marker and sub_id) and travel pages: /flights with a
search form (from, to, dates) that shows Travelpayouts results via their Data API (cached prices)
with Buy through /go/, popular route landing pages (e.g. /flights/delhi-to-mumbai) generated
from a routes table for SEO, and /hotels with city pages using their hotel widget or API.
Add an AgodaDriver for hotel links when the Agoda account exists (skip cleanly if not).
Register watchable types flight_route (with month and max fare) and hotel_city (with dates and
max nightly price) in the T-47 watchlist; a fare job refreshes watched routes every N hours
(setting) and sends fare_drop alerts through the T-49 rules. Travel coupons from existing
networks appear on these pages. Filament: Routes, Cities, Fare alert rules. Feature keys
travel_flights, travel_hotels. Tests with fixtures. Commit as "T-51 travel".
```

**Admin controls:** Routes and Cities (add, feature, noindex), fare refresh hours, fare drop threshold, travel switches.

**Acceptance:** /flights/delhi-to-mumbai shows cached fares and a working outbound link; watching the route and lowering a fixture fare sends a fare alert.
