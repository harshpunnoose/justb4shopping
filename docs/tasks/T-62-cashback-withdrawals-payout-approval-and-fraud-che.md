<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-62 · Cashback withdrawals, payout approval and fraud checks

**Phase:** Phase 2d: cashback and rewards (T-61 to T-62, about 1.5 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-62-cashback-withdrawals-payout-approval`.
2. Start a fresh Claude Code session in the repo and set the model: `/model opus`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-62. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Opus · **Depends on:** T-61, T-43, T-48 · **Touches:** `app/Cashback/Payouts/*`, `app/Cashback/Fraud/*`

```
Add withdrawals and fraud control:
- withdrawal request from available balance: minimum amount (setting, default Rs 250), methods
  UPI or bank transfer (RazorpayX Payouts or Cashfree Payouts driver, keys from env) and Amazon
  gift card as manual; verify the UPI id or bank account with the provider's validation call
- every withdrawal goes to the "Withdrawals" approval queue; nothing is paid automatically unless
  an auto-approve rule (off by default) matches: amount below Rs X and user risk score below Y
- approve -> payout API call -> ledger entry user_available -> user_paid; failures reverse and notify
- fraud checks that raise a risk score and add reasons: several accounts on one device
  fingerprint, UPI id or bank account; self-referral; clicks from data-centre IPs or VPN ranges;
  very high click-to-order ratio; orders cancelled after confirmation; new account withdrawing
  within N days; each rule has a weight and threshold in settings
- freeze account action (blocks withdrawals and new cashback, keeps the ledger), with reason, audit
- user messages for withdrawal requested, paid and failed through T-48 templates
- monthly export for your CA: withdrawals by user with PAN where collected (collect PAN above a
  yearly total set in settings)
Tests for every fraud rule, approval, failure reversal and freeze. Commit as "T-62 cashback payouts".
```

**Admin controls:** Withdrawals queue (approve, reject, hold), auto-approve rule, minimum withdrawal, payout methods on/off, fraud rule weights and thresholds, Fraud review list, freeze or unfreeze account, CA export.

**Acceptance:** a Rs 300 withdrawal appears in the queue with a risk score; approving it calls the faked payout API and moves the money to paid; a second account on the same UPI id is flagged.
