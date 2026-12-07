<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-04 · VPS hardening and Coolify install

**Phase:** Phase 0: foundation (T-01 to T-05, about 1 week)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-04-vps-hardening-and-coolify`.
2. Start a fresh Claude Code session in the repo and set the model: `/model sonnet`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-04. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Sonnet · **Depends on:** VPS bought (manual) · **Touches:** `ops/server-setup.md`, `ops/harden.sh` (new)

**Goal:** a secured Ubuntu 24.04 server running Coolify. Claude writes the script; you run it over SSH.

**Steps:** create sudo user, key-only SSH, disable root login, UFW (22, 80, 443 only, 8000 only from your IP until Coolify is behind its own domain), fail2ban, unattended-upgrades, 4 GB swap, then install Coolify.

```
Write ops/harden.sh and ops/server-setup.md for a fresh Ubuntu 24.04 VPS (8 GB RAM).
The script must be idempotent and safe to re-run, and should:
- create a sudo user "deploy" with my SSH public key (read from a variable at the top)
- disable password auth and root SSH login, keep port 22
- enable UFW allowing 22, 80, 443 only (Coolify UI on 8000 allowed only from an IP variable)
- install fail2ban, unattended-upgrades, chrony; set timezone UTC; add 4 GB swap
- then install Coolify with its official install script
In server-setup.md list, step by step, exactly what I type: how to copy the script with scp,
how to run it, how to open Coolify the first time, create the admin user with 2FA, and add a
Cloudflare-proxied subdomain coolify.justb4shopping.com for it. Commit as "T-04 server setup".
```

**Acceptance:** you can SSH as `deploy` with your key, root login is refused, Coolify dashboard opens over HTTPS with 2FA.
