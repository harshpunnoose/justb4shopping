<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-54 · Card-aware final price ("price with your card")

**Phase:** Phase 2b: travel, offer hubs, cards and IPOs (T-51 to T-55, about 3 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-54-card-aware-final-price`.
2. Start a fresh Claude Code session in the repo and set the model: `/model opus`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-54. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Opus · **Depends on:** T-53, T-25 · **Touches:** `app/Actions/Pricing/EffectivePrice.php`, `app/Livewire/MyCards.php`, `app/Models/UserCard.php`

**Goal:** visitors pick the cards they own and every price shows what they will really pay after the best bank offer.

```
UI follows docs/DESIGN.md section 7 (product buy box effective price) and section 6 (x-price).
Extend EffectivePrice with cards:
- "My cards" picker: search the cards table and select cards (never ask for card numbers or any
  card data, only which product they hold); saved in user_cards for logged-in users, in a cookie
  for guests, and synced on login
- EffectivePrice(offer, cards) applies the best coupon (existing) then the best eligible bank
  offer for those cards: checks store, category, card filter, min order, max discount, day of
  week and dates; cashback and reward offers are shown as "effective" with a label, never mixed
  silently with instant discounts (setting: which benefit types count in the main price)
- product page: per-store row shows "Rs X with your HDFC Millennia" plus a breakdown popover;
  if the visitor has no cards, show the best card for this product and an apply link (switchable)
- search results and product cards sort by card-aware price when the visitor has cards
- unit tests with fixed offers for every rule, including two offers on the same card and expired
  offers; cache key includes a hash of the chosen cards
Feature key card_price, with a per-store exclude list in settings. Commit as "T-54 card price".
```

**Admin controls:** card price switch, benefit types that count, per-store exclude list, best-card hint on/off.

**Acceptance:** with an HDFC card selected, a product with a matching 10% offer (max Rs 1,500) shows the right final price and breakdown; without cards it shows the best-card hint.
