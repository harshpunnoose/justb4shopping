<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-38 · Security review

**Phase:** Launch: hardening, backups, monitoring and go-live (T-35 to T-42, about 1.5 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-38-security-review`.
2. Start a fresh Claude Code session in the repo and set the model: `/model opus`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-38. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Opus · **Depends on:** T-37 · **Touches:** whatever the review finds

```
Do a security review of the whole app as if you were attacking it, then fix what you find:
OWASP top 10, mass assignment, authorisation on every Filament resource and Livewire action,
open redirect in /go/ (only allow URLs from stored programs/offers), SSRF in feed URLs, file
upload types, XSS in imported coupon HTML (sanitise), CSRF, rate limits, secrets in logs,
security headers (CSP, HSTS), cookie flags, composer audit and npm audit, 2FA bypass paths,
backup file exposure. Write docs/security.md with findings, fixes, and anything left for me.
Commit as "T-38 security".
```

**Acceptance:** `docs/security.md` lists no open high-severity item; securityheaders.com gives A on staging.
