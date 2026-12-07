<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-03 · Project rules, quality tools and CI

**Phase:** Phase 0: foundation (T-01 to T-05, about 1 week)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-03-project-rules-quality-tools`.
2. Start a fresh Claude Code session in the repo and set the model: `/model sonnet`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-03. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Sonnet · **Depends on:** T-02 · **Touches:** `CLAUDE.md`, `docs/PROGRESS.md`, `.github/workflows/ci.yml`, `phpstan.neon`, `pint.json`

**Goal:** every later session follows the same rules, and GitHub blocks broken code.

**Steps:** write CLAUDE.md; add Pint, Larastan level 6, Pest arch tests; GitHub Actions running lint, static analysis and tests against Postgres and Redis services; install Laravel Boost MCP.

> **Note for this folder (not part of the prompt):** a starter `CLAUDE.md` and `docs/PROGRESS.md` already exist. Paste this line before the prompt:
> `CLAUDE.md and docs/PROGRESS.md already exist: extend them instead of replacing them, and keep the task workflow section in CLAUDE.md.`

```
Create the project rules and quality gates:
1. CLAUDE.md at the repo root with: stack (Laravel 12, Blade, Livewire 3, Alpine, Tailwind 4,
   Filament 4 admin, Postgres 17 + pgvector, Meilisearch via Scout, Redis + Horizon,
   Claude Haiku via the Anthropic PHP SDK); rules: business logic in app/Actions single-purpose
   classes, thin controllers and Livewire components, money stored as integer paise,
   all times stored UTC and shown in Asia/Kolkata, every feature has Pest tests,
   no secrets in code; commands for test, lint, analyse; "after each task append one line to
   docs/PROGRESS.md".
2. docs/PROGRESS.md with a header and an entry for T-01 to T-03.
3. Install laravel/pint (Laravel preset), larastan/larastan at level 6, and Pest arch tests
   (no dd/dump, Actions are final, controllers don't use DB facade).
4. composer scripts: test, lint, analyse.
5. .github/workflows/ci.yml: on push and pull_request, PHP 8.3, Postgres (pgvector image) and
   Redis services, run composer lint -- --test, composer analyse, composer test, npm ci && npm run build.
6. Install laravel/boost as a dev dependency and run its installer for Claude Code.
Make CI pass, commit as "T-03 rules and CI", push, and show me the Actions run result.
```

**Acceptance:** the GitHub Actions run on `main` is green; a deliberate `dd()` in a test branch makes it fail.
