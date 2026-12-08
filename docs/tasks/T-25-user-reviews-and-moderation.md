<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-25 · User reviews and moderation

**Phase:** Phase 1 MVP: product search and price comparison (T-18 to T-26, about 3 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-25-user-reviews-and-moderation`.
2. Start a fresh Claude Code session in the repo and set the model: `/model sonnet`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-25. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Sonnet · **Depends on:** T-23 · **Touches:** `app/Livewire/ReviewForm.php`, `app/Filament/Resources/ReviewResource.php`, `app/Models/User.php`

```
Reviews UI follows docs/DESIGN.md section 7, product page item 7.
Add visitor accounts and reviews:
- simple sign-up/login for visitors (email + password, Google login via Socialite), email
  verification; separate from admin access
- review form on product pages: rating 1 to 5, title, pros, cons, text, "verified purchase" off
- show the latest 10 positive (4-5 stars) and latest 10 negative (1-2 stars) reviews in two tabs,
  plus rating breakdown
- moderation queue in Filament (approve, reject with reason); spam check with honeypot and
  rate limit; profanity filter list in settings
- Review schema data used later by T-29
Tests. Commit as "T-25 reviews".
```

**Acceptance:** a review submitted on staging appears only after approval, in the correct positive or negative tab.
