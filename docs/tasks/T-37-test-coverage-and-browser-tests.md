<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-37 · Test coverage and browser tests

**Phase:** Launch: hardening, backups, monitoring and go-live (T-35 to T-42, about 1.5 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-37-test-coverage-and-browser`.
2. Start a fresh Claude Code session in the repo and set the model: `/model sonnet`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-37. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Sonnet · **Depends on:** T-34 · **Touches:** `tests/*`, `.github/workflows/ci.yml`

```
Raise confidence before launch:
- run coverage and list untested Actions; add tests until app/Actions coverage is 85%+
- Pest browser tests (Pest 4 browser plugin with Playwright) for the money paths: search ->
  product -> Buy -> /go/ redirect; store page -> Show code -> redirect; admin login with 2FA;
  coupon CSV import; finance P&L page loads
- a smoke test command app:smoke {url} that hits 20 key URLs (including /, /in/, /?choose=1,
  /sitemap.xml and /in/sitemap.xml) and checks status, title, canonical and hreflang; used after each deploy
- add browser tests to CI (separate job, can be slower)
Commit as "T-37 tests".
```

**Acceptance:** CI green including browser tests; `app:smoke https://staging...` passes.
