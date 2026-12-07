<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-53 · Card and bank offer database

**Phase:** Phase 2b: travel, offer hubs, cards and IPOs (T-51 to T-55, about 3 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-53-card-and-bank-offer`.
2. Start a fresh Claude Code session in the repo and set the model: `/model sonnet`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-53. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Sonnet · **Depends on:** T-44, T-23 · **Touches:** `app/Models/{Bank,Card,BankOffer}.php`, `app/Filament/Clusters/Cards/*`

**Goal:** a clean, admin-managed database of banks, cards and bank offers that the card-aware price (T-54), festival hubs and credit card pages all read from.

```
Add the card and bank offer database:
- banks (name, logo, slug), cards (bank, name, network visa/mastercard/rupay/amex, type
  credit/debit, variant, annual fee, joining fee, image, apply_program_id nullable for CPA via /go/)
- bank_offers: store (or "all stores"), category nullable, bank, card filter (all cards of the
  bank, a card type, a network, or listed cards), benefit type (instant_discount, cashback,
  no_cost_emi, reward_multiplier), percent or flat value, max discount, min order, valid days of
  week, starts_at, ends_at, usage limit text, terms, source url, status draft|live|expired
- Filament Cards cluster: Banks, Cards, Bank offers with CSV import and export (template file
  provided), duplicate detection, "expiring in 3 days" and "waiting for review" lists, one-click
  clone for next month's offer, auto-expire job
- public /credit-cards listing with filters (fee, network, bank), card pages with benefits and
  apply links through /go/, simple compare (2 to 3 cards), and bank offers shown on store pages
Feature keys bank_offers, credit_cards. Tests. Commit as "T-53 card database".
```

**Admin controls:** Banks, Cards, Bank offers (CRUD, CSV import, review queue, expiry list, clone), credit card page switches.

**Acceptance:** importing a 20-row CSV of offers creates them as drafts; publishing one shows it on the Amazon store page.
