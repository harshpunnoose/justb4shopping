<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-09 · Public site layout and design system

**Phase:** Phase 1 MVP: core site and admin (T-06 to T-12, about 2 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-09-public-site-layout-and`.
2. Start a fresh Claude Code session in the repo and set the model: `/model sonnet`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-09. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Sonnet · **Depends on:** T-03 · **Touches:** `resources/views/components/*`, `resources/css/app.css`, `tailwind` config

**Goal:** a fast, mobile-first shell (header, search box, menus, footer) used by every public page.

```
Follow docs/DESIGN.md (sections 2 to 6, 9 to 11) for tokens, palette, font, components and budgets.
Use Tailwind 4 @theme tokens + Mary UI 2/daisyUI 5 (confirm Tailwind 4 support first) for interactive
pieces; own Blade components for cards; add the mobile bottom navigation, the search box with
suggestions shell, dark mode without flash, and a fixed-size skeleton component.
Build the public site layout with Tailwind 4, Blade components and Alpine (no heavy JS):
- layouts/app.blade.php with header (logo, search box, Stores, Categories, Deals, Coupons),
  mobile menu, footer (about, contact, privacy, terms, affiliate disclosure), dark mode toggle
- reusable Blade components: x-card, x-coupon-card, x-deal-card, x-store-logo, x-badge,
  x-button, x-breadcrumbs, x-pagination, x-empty-state
- a <x-seo> component that sets title, meta description, canonical, Open Graph and Twitter tags
- Money::format() helper driven by the current country's currency and locale (Indian
  grouping ₹1,23,456 for INR); never hard-code ₹ in views
- country switcher in the header (flag + code button opening a list of live countries) and a
  "Country: India (INR) · Change" link in the footer, links built with route() so the
  {country} prefix is filled by URL defaults (docs/COUNTRIES.md section 3, DESIGN.md section 5)
- a reserved slot for the "Looks like you're in X" country banner (no layout shift)
- Lighthouse-friendly: system font stack or one self-hosted font, lazy images, no layout shift
Create a /styleguide route (local and staging only) that shows every component.
Commit as "T-09 layout".
```

**Acceptance:** `/styleguide` looks right on a phone and laptop; Lighthouse mobile performance 90+ on it.
