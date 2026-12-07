<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-64 · Browser extension for coupons and cheaper prices

**Phase:** Phase 2e: API, browser extension, Hindi, second country and scale (T-63 to T-67, about 3.5 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-64-browser-extension-for-coupons`.
2. Start a fresh Claude Code session in the repo and set the model: `/model sonnet`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-64. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Sonnet · **Depends on:** T-63, Chrome Web Store account (manual) · **Touches:** `extension/*` (new folder in the repo)

```
Build a Manifest V3 browser extension (Chrome first, Firefox build from the same code) in
extension/ with Vite and TypeScript:
- on supported store domains only (list fetched from /api/v1/extension/config, cached 6 hours),
  calls the lookup endpoint for the current product URL and shows a small badge: "3 coupons" or
  "Rs 1,200 cheaper on Flipkart"; a popup lists coupons (copy code) and cheaper offers
- never auto-applies codes, never rewrites links or sets affiliate cookies by itself; outbound
  links open only when the user clicks, through /go/ with sub_id "extension"
- the config respects a per-program flag extension_allowed (default false) so stores whose
  program bans extension traffic are skipped; also respects the extension feature switch
- no browsing history leaves the browser except the current URL on supported stores, said
  plainly in the privacy policy page and the store listing; optional login with the site account
  for watchlist and cashback
- build script producing zip files for the Chrome Web Store and Firefox Add-ons, and a
  docs/extension.md with the publishing steps I must do by hand
Tests for the content script logic with Vitest. Commit as "T-64 extension".
```

**Admin controls:** extension switch, supported stores list, extension\_allowed per program, badge and popup text, minimum saving to show "cheaper elsewhere".

**Acceptance:** on an Amazon product page in a test profile the badge shows the coupon count; clicking an offer goes through /go/ with sub\_id "extension"; a store with extension\_allowed off shows nothing.
