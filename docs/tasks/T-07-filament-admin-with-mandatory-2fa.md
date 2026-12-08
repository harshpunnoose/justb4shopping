<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-07 · Filament admin with mandatory 2FA

**Phase:** Phase 1 MVP: core site and admin (T-06 to T-12, about 2 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-07-filament-admin-with-mandatory`.
2. Start a fresh Claude Code session in the repo and set the model: `/model opus`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-07. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Opus · **Depends on:** T-06 · **Touches:** `app/Providers/Filament/AdminPanelProvider.php`, `app/Models/User.php`, `config/*`

**Goal:** an admin panel on a hidden path that nobody can use without an authenticator app code.

**Steps:** install Filament 4; panel path from `ADMIN_PATH` env; enforce app-based (TOTP) multi-factor auth with recovery codes; only users with `is_admin` can enter; login rate limit; session timeout; strong password rule; artisan command to create the first admin.

```
Admin look: follow docs/DESIGN.md section 8 (Filament custom theme, palette, Inter, dark mode, nav groups).
Install Filament 4 and build the admin panel with security as the priority:
- panel path read from env ADMIN_PATH (e.g. a random word), not /admin; /admin returns 404
- enable Filament's built-in app authentication (TOTP) multi-factor auth and make it REQUIRED:
  a user without 2FA set up is forced to the setup page before anything else; recovery codes on
- canAccessPanel() only for users with is_admin = true and a verified email
- login throttling (5 tries per minute per IP and per email), session lifetime 120 min,
  passwords min 12 chars checked against pwned passwords
- artisan command app:create-admin that asks for name, email and password
- secure headers middleware for the panel (CSP basic, X-Frame-Options DENY)
Write Pest tests: non-admin is blocked, admin without 2FA is redirected to setup, wrong TOTP
fails, /admin is 404. Commit as "T-07 admin with 2FA".
```

**Acceptance:** on staging you create an admin, are forced to scan a QR code, and cannot reach the dashboard without a 6-digit code.
