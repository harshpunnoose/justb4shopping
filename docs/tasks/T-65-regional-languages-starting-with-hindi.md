<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-65 · Regional languages, starting with Hindi

**Phase:** Phase 2e: API, browser extension, Hindi, second country and scale (T-63 to T-67, about 3.5 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-65-regional-languages-starting-with`.
2. Start a fresh Claude Code session in the repo and set the model: `/model opus`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-65. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Opus · **Depends on:** T-28, T-44, T-60

```
Fonts: docs/DESIGN.md section 4 (Noto Sans Devanagari only on /in/hi/ pages).
Add multi-language support with Hindi first. URL scheme: the language goes after the country,
/in/hi/... (English has no language segment, docs/COUNTRIES.md section 1); hreflang hi-IN next to
en-IN. Explain any SEO trade-off before coding.
- UI strings in lang/{locale}.json via __(); content fields (store description, category intro,
  page bodies, festival text, SEO fields, FAQ) translatable with spatie/laravel-translatable;
  product names stay as the store gives them
- languages table (code, name, native name, is_active, is_default); a language switcher; no
  forced redirect by browser language, only a one-time suggestion banner
- hreflang alternates and per-locale sitemaps; untranslated content pages fall back to English
  and are noindex in Hindi until translated (avoid thin duplicate pages)
- Filament Translations: list missing strings per locale, inline edit, import/export JSON, and
  "Draft with AI" for missing strings and content fields using the T-24 client in batch; drafts
  go to the "Translations" approval queue
- message templates (T-44) get a locale, and users can pick their message language
- Devanagari font subset loaded only on /in/hi/ pages; check Core Web Vitals stay green
Feature key locale_hi. Tests for routing, fallback, hreflang and the noindex rule.
Commit as "T-65 hindi".
```

**Admin controls:** Languages (on/off, default), Translations editor, missing strings list, AI translation drafts queue, per-locale templates.

**Acceptance:** /in/hi/ shows the home page in Hindi with hreflang pairs; an untranslated store page in Hindi is noindex; turning Hindi off removes the /in/hi/ routes and sitemap.
