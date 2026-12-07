<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-61 · Cashback ledger, rates and user wallet

**Phase:** Phase 2d: cashback and rewards (T-61 to T-62, about 1.5 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-61-cashback-ledger-rates-and`.
2. Start a fresh Claude Code session in the repo and set the model: `/model opus`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-61. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Opus · **Depends on:** T-27, T-32, T-44, T-25 · **Touches:** `app/Cashback/*`, `app/Models/{CashbackRate,LedgerEntry}.php`, `resources/views/account/cashback.blade.php`

**Goal:** an exact, append-only record of what each user has earned, tied to real network conversions.

```
Build cashback as a double-entry ledger. Plan it first; this is money logic.
- cashback_rates: store or network program, user share (percent of our commission, or flat
  rupees), valid from/to, is_active; a program-level flag cashback_allowed (default false) that I
  set after checking each network's terms; no cashback on programs where it is false
- clicks by logged-in users carry the user id; when T-27 imports a conversion for that click,
  create a pending ledger entry = our commission x user share (rounded down to the paisa)
- states follow the network: pending -> confirmed (after the network approves AND a hold period
  setting, default 30 days, passes) -> available; rejected or reversed conversions write a
  reversing entry, never an update or delete
- ledger_entries are append-only (DB trigger or model guard), balances computed from entries;
  accounts: user_pending, user_available, user_paid, company_cashback_expense
- bonuses: sign-up bonus and referral bonus (both off by default, amounts in settings), which
  only become available after the user's first confirmed cashback
- /account/cashback: balances, list of orders with store, date, status and expected date;
  "missing cashback" claim form (order id, date, amount, screenshot) into the approval queue
- Filament: Cashback rates, Ledger viewer per user, Missing cashback claims queue, a report of
  cashback paid vs commission earned per month (feeds T-33 P&L as an expense)
Feature key cashback (off by default). Property tests: balances always equal the sum of entries,
reversals restore balances. Commit as "T-61 cashback ledger".
```

**Admin controls:** Cashback rates per store or program, cashback\_allowed per program, hold period, bonus amounts, Missing cashback claims queue, ledger viewer, cashback vs commission report.

**Acceptance:** a test conversion for a logged-in click creates a pending entry; approving it in the network import and waiting the hold period (time-travel in the test) makes it available; a reversal brings the balance back.
