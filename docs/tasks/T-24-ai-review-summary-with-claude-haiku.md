<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-24 · AI review summary with Claude Haiku

**Phase:** Phase 1 MVP: product search and price comparison (T-18 to T-26, about 3 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-24-ai-review-summary-with`.
2. Start a fresh Claude Code session in the repo and set the model: `/model sonnet`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-24. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Sonnet · **Depends on:** T-23, T-25 can come before or after · **Touches:** `app/AI/*` (new), `app/Jobs/SummariseReviews.php`, `config/services.php`

**Goal:** a short, honest "what buyers like / dislike" summary on product pages at low cost.

**Note:** scraped review text from Amazon or Flipkart is a legal risk and is skipped at launch. The summary uses your own users' reviews (T-25), the product's specs, and the rating count and average where a store API provides them.

```
Show the summary as the AI summary card in docs/DESIGN.md section 7, product page item 6.
Add AI review summaries using the Anthropic PHP SDK and the model claude-haiku-5-5:
- app/AI/ReviewSummariser builds a prompt from: product specs, up to 50 of our own approved
  reviews, and store rating averages if available; asks for JSON: summary (max 60 words),
  pros (max 5), cons (max 5), best_for (max 3), confidence (low/medium/high based on data
  amount). Never invent facts not in the input; if fewer than 3 reviews, summarise specs only
  and set confidence low
- use the Message Batches API for nightly bulk runs (half price) and a normal call only for
  admin "Regenerate" button; prompt caching on the fixed instructions
- store in review_summaries with input hash so unchanged products are skipped
- track tokens and cost per run in a table; monthly budget setting (default USD 10) stops jobs
  when reached and emails me
- show the summary on the product page with a label "AI summary of buyer reviews and specs"
Tests with a faked HTTP client. API key from ANTHROPIC_API_KEY. Commit as "T-24 ai summaries".
```

**Acceptance:** the nightly batch fills summaries for products with reviews; the admin cost page shows spend below the budget.
