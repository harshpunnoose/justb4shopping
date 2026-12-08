<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-52 · Offer hubs: bus, cab, food delivery, recharge

**Phase:** Phase 2b: travel, offer hubs, cards and IPOs (T-51 to T-55, about 3 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-52-offer-hubs-bus-cab`.
2. Start a fresh Claude Code session in the repo and set the model: `/model haiku`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-52. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Haiku · **Depends on:** T-11, T-12, T-44

```
UI follows docs/DESIGN.md section 7 (Offer hubs) and section 6 cards.
Add a "vertical" field to stores and deals (shopping, travel, bus, cab, food, quick_commerce,
recharge, finance) and hub pages /offers/{vertical} reusing the existing store and coupon
components, with their own SEO templates and FAQ blocks. Add an EarnKaroDriver following
docs/affiliate.md (link conversion only if it has no offers API). Filament: filter by vertical,
hub settings (title, intro, order of stores, on/off per hub). Tests. Commit as "T-52 offer hubs".
```

**Admin controls:** each hub's switch, title, intro, FAQ and store order.

**Acceptance:** /offers/food lists Swiggy and Zomato coupons once those stores are tagged; switching the food hub off returns 404.
