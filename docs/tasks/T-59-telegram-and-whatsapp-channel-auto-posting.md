<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-59 · Telegram and WhatsApp channel auto-posting

**Phase:** Phase 2c: festivals, SEO pages and channels (T-56 to T-60, about 2.5 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-59-telegram-and-whatsapp-channel`.
2. Start a fresh Claude Code session in the repo and set the model: `/model sonnet`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-59. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Sonnet · **Depends on:** T-44, T-46, T-48 · **Touches:** `app/Channels/Posters/*`, `app/Jobs/DetectLootDeals.php`

```
Auto-post loot deals to my channels:
- channels table (type telegram|whatsapp_channel, name, chat id, bot token encrypted, active)
- DetectLootDeals runs every 15 minutes: offers whose price dropped >= L% (default 40%) or hit
  an all-time low, coupons newly verified with discount >= M%, and deals marked "loot" by an
  admin; filters from rules: stores, categories, min price, min discount, exclude list
- posting rules per channel: max posts per hour (default 6), quiet hours, no repeat of the same
  product within 24 hours, auto-post or "approve first" (goes to the T-44 approval queue)
- post template per channel with image, price, MRP, discount, price insight tag, coupon code and
  a short /go/ link with sub_id "telegram" or "whatsapp" so earnings per channel show in finance
- Telegram: post with the Bot API (sendPhoto with caption and button). WhatsApp Channels have
  no public posting API as far as I know (check the current Meta docs first and tell me): if
  that is still true, put WhatsApp posts in a "Ready to post" queue with copy-text and image
  download, and track the link clicks
- respects the global kill switch
Feature key channel_posting. Tests with a faked Telegram API. Commit as "T-59 channel posting".
```

**Admin controls:** Channels, Posting rules (thresholds, stores, categories, posts per hour, quiet hours, auto or approve), post templates, Post queue, earnings per channel.

**Acceptance:** a 50% price drop on a test product posts once to a test Telegram channel with a working link; with "approve first" it waits in the queue instead.
