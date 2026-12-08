<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-10 · Admin: stores, categories, countries, networks

**Phase:** Phase 1 MVP: core site and admin (T-06 to T-12, about 2 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-10-admin-stores-categories-countries`.
2. Start a fresh Claude Code session in the repo and set the model: `/model sonnet`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-10. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Sonnet · **Depends on:** T-06, T-08 · **Touches:** `app/Filament/Resources/*`

```
Add a brand colour field (hex, colour picker) to Store and Category, used by docs/DESIGN.md cards and tiles.
Follow docs/COUNTRIES.md sections 2, 5 and 6 for countries.
Country resource: code, name, flag, currency, locale, timezone, default language, status
(draft/admins_only/live), SEO defaults, legal entity text, and a launch checklist panel; status can
become live only when every checklist item passes (super admin override with a reason, audited).
Add a country selector in the admin top bar that pre-filters country-scoped tables.
AffiliateNetwork gets a "countries served" multi-select. Seed India (in, INR, en_IN, Asia/Kolkata).
Create Filament resources for Country, Store, Category (tree, drag to reorder), AffiliateNetwork
(credentials form with password fields, never shown back in full) and NetworkProgram (as a
relation manager on Store). Store form: logo upload (WebP conversion via spatie/laravel-medialibrary),
rich description, SEO tab, categories multi-select. Tables with search, filters (country,
active, network) and bulk activate/deactivate. Respect Shield permissions. Tests for create and
edit of each. Commit as "T-10 admin catalog".
```

**Acceptance:** you can add a store with a logo and two network programs, and edit a category tree; India cannot be set to live while its checklist has failing items.
