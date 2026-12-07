<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-48 · Notification hub: email, web push and WhatsApp

**Phase:** Phase 2a: admin control center, coupons, price insight and alerts (T-43 to T-50, about 4 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-48-notification-hub-email-web`.
2. Start a fresh Claude Code session in the repo and set the model: `/model opus`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-48. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Opus · **Depends on:** T-44, T-47 · **Touches:** `app/Notifications/*`, `app/Messaging/Channels/*`, `public/sw.js`, `app/Filament/Pages/NotificationChannels.php`

**Goal:** one sending layer for all user messages, with consent, caps and a delivery log, so alerts, festival reminders and cashback updates never talk to providers directly.

```
Build the notification hub:
- channels: email (existing mailer), web push (minishlink/web-push, VAPID keys from env, a small
  service worker public/sw.js that only handles push and notificationclick), WhatsApp (driver
  interface with a WhatsApp Cloud API driver; template messages only, template names from
  message_templates)
- consent: notification_preferences per user and channel and per message type (price_drop,
  coupon, festival, cashback, newsletter); WhatsApp needs explicit opt-in with phone verification
  by OTP over WhatsApp; one-click unsubscribe per type in every message
- rules from settings: max messages per user per day per channel, quiet hours (default 22:00 to
  08:00 IST, queue until morning), digest grouping, per-channel on/off, kill switch from T-44
- delivery log: notification_deliveries (user, channel, type, template, status, provider id,
  error, cost estimate); WhatsApp delivery and read webhooks update status
- Filament: Channels page (status, provider keys masked, test send), Delivery log with filters,
  monthly WhatsApp cost estimate vs budget setting with an alert at 80%
- every sender goes through SendUserMessage(user, type, templateKey, data)
Register feature keys notify_email, notify_push, notify_whatsapp (WhatsApp off by default).
Tests with fakes for every channel, caps, quiet hours and consent. Commit as "T-48 notification hub".
```

**Admin controls:** Channels page (on/off, keys, test send), templates per channel (T-44), caps and quiet hours, WhatsApp budget, Delivery log.

**Acceptance:** a test user who opted in gets a push and a WhatsApp test message; a second message inside quiet hours waits until 08:00; the kill switch stops both.
