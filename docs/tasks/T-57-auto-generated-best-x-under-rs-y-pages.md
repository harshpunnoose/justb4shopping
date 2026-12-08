<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-57 · Auto-generated "Best X under Rs Y" pages

**Phase:** Phase 2c: festivals, SEO pages and channels (T-56 to T-60, about 2.5 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-57-auto-generated-best-x`.
2. Start a fresh Claude Code session in the repo and set the model: `/model sonnet`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-57. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Sonnet · **Depends on:** T-46, T-28, T-29, T-24

```
UI follows docs/DESIGN.md sections 6, 7 and 10.
Generate SEO pages from price data:
- page_rules (category, price steps e.g. 10000,15000,20000,30000, filters json e.g. brand or
  spec, min products default 5, max products 10, ranking weights: rating, discount, price
  insight, popularity) -> generated_pages (rule, url /best/mobiles-under-20000, products snapshot,
  status, last_built_at, indexable)
- nightly build: pick products in stock with fresh prices under the step; rank by weights; write
  title and H1 from a template ("Best mobiles under Rs 20,000 in {month year}"); intro and FAQ
  drafted by the T-24 AI client into the approval queue (pages publish with a template intro
  until a draft is approved)
- quality guard: a page with fewer than min products is noindex and left out of the sitemap;
  pages that change less than 20% stay with the same lastmod
- page shows a comparison table, price insight tags, card price when known, "updated on" date,
  Product and ItemList schema, links between neighbouring price steps
- Filament: Page generator rules, Generated pages (preview, rebuild, noindex, delete, pin a
  product), report of clicks and earnings per page
Feature key best_pages. Tests for building, ranking and the noindex guard. Commit as "T-57 best pages".
```

**Admin controls:** generator rules (categories, steps, weights, minimums), generated pages (preview, rebuild, noindex, delete, pin), AI intro approvals.

**Acceptance:** a rule for mobiles with steps 15,000 and 20,000 builds two pages with at least 5 products each, both in the sitemap; a third step with 2 products is noindex.
