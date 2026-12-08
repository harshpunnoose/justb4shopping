<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-44 · Admin control center: switches, settings, templates and approvals

**Phase:** Phase 2a: admin control center, coupons, price insight and alerts (T-43 to T-50, about 4 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-44-admin-control-center-switches`.
2. Start a fresh Claude Code session in the repo and set the model: `/model opus`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-44. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Opus · **Depends on:** T-08, T-36 · **Touches:** `app/Support/Features/*`, `app/Settings/*`, `app/Filament/Clusters/ControlCenter/*`, `app/Models/MessageTemplate.php`, `app/Models/ApprovalItem.php`

**Goal:** one place in Filament to switch any feature on or off, change its settings, edit message templates and approve queued items, so later tasks only register themselves.

```
Build the admin control center that every Phase 2 feature will plug into. Plan it first and show
me the design before coding.
- Feature switches with Laravel Pennant (database driver): states off / admins_only / on, optional
  per-country override (countries from the countries table, docs/COUNTRIES.md); a FeatureRegistry where each feature registers key, label, description,
  default state and the scheduled jobs it owns. Off hides routes/blocks (404 for routes) and makes
  its jobs skip with a log line. Blade directive @feature and middleware feature:{key}.
- Typed settings with spatie/laravel-settings: one settings class per feature (group), rendered on
  a Filament settings page with validation, help text and "reset to default".
- Message templates: table message_templates (key, channel email|whatsapp|telegram|push, locale,
  subject, body with {{variables}}, is_active); Filament editor with variable list, live preview
  with sample data and a "send test to me" action. A TemplateRenderer used by every sender.
- Approval inbox: approval_items (morph subject, queue name, status pending|approved|rejected,
  reason, reviewer, decided_at). One Filament page with a tab per queue and a count badge, bulk
  approve/reject, and an interface Approvable that features implement.
- Job schedule page: list every scheduled job from the registry with last run, next run, status
  and a pause/resume toggle stored in settings.
- Global kill switch "Pause all outbound messages" checked by every sender and poster.
- Permissions per cluster and per queue via Filament Shield; everything audited with Activitylog.
Seed the registry with the existing features (newsletter off). Tests for each state, per-country
override, template rendering and approval flow. Write docs/control-center.md explaining how a
new feature registers itself. Commit as "T-44 control center".
```

**Admin controls:** Control Center cluster with Feature switches, Settings, Templates, Approval inbox, Job schedule and the kill switch.

**Acceptance:** switching a test feature to "admins only" shows it to you and hides it in a private window; pausing a job makes its next run skip; a template preview renders with sample data.
