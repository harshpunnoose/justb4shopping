<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-01 · Create the Laravel project and GitHub repo

**Phase:** Phase 0: foundation (T-01 to T-05, about 1 week)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-01-create-the-laravel-project`.
2. Start a fresh Claude Code session in the repo and set the model: `/model sonnet`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-01. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Sonnet · **Depends on:** nothing · **Touches:** whole repo (new)

**Goal:** a fresh Laravel 12 app pushed to a private GitHub repo.

**Steps:** create app with Pest and Livewire starter off; set app name, timezone `Asia/Kolkata`, locale `en_IN`; add `.editorconfig`, `.gitignore`; first commit and push.

> **Note for this folder (not part of the prompt):** `D:\projects\justb4shopping` already holds `CLAUDE.md` and `docs/` (the spec and these task files), and `composer create-project` refuses a non-empty folder. Paste this line before the prompt:
> `The folder already contains CLAUDE.md and docs/. Create the Laravel app in a temporary folder, move its files in here, and keep the existing CLAUDE.md and docs/ (commit them too).`

```
Create a new Laravel 12 project named justb4shopping in the current folder using
Composer, with Pest as the test framework and no starter kit. Then:
- set APP_NAME=JustB4Shopping, APP_TIMEZONE=Asia/Kolkata, APP_LOCALE=en_IN in .env.example and config
- use MySQL as the default DB connection in .env.example (DB_CONNECTION=mysql, DB_DATABASE=justb4shopping,
  utf8mb4 / utf8mb4_unicode_ci)
- add a sensible .editorconfig and confirm .env is git-ignored
- create README.md with one paragraph describing the project (Indian price comparison,
  coupons and deals site with affiliate redirects)
- git init, commit "T-01 project skeleton", add remote <PASTE GITHUB REPO URL> and push main.
Show me the final git log and the output of php artisan about.
```

**Acceptance:** `php artisan about` shows Laravel 12 and the repo is visible on GitHub.
