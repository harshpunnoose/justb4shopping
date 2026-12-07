<!-- Copied verbatim from the build plan: https://claude.ai/artifact/95vbuYtWntEWjdnjRt7vPY -->
# T-19 · Price feed ingestion framework

**Phase:** Phase 1 MVP: product search and price comparison (T-18 to T-26, about 3 weeks)  
**Back to:** [task list](../TASKS.md) · [spec](../SPEC.md)

**How to run this task**

1. `git checkout main && git pull`, then `git checkout -b task/T-19-price-feed-ingestion-framework`.
2. Start a fresh Claude Code session in the repo and set the model: `/model opus`.
3. Paste the prompt in the code block below. Answer any questions it asks.
4. Check the **Acceptance** line yourself, then merge the pull request and set the status in `docs/TASKS.md` to Done.
5. Out of context mid-task? New session: `Continue task T-19. Read docs/PROGRESS.md and git log -5 first.`

---

**Model:** Opus · **Depends on:** T-18, T-13 · **Touches:** `app/Ingestion/*` (new), `app/Jobs/IngestFeed.php`

**Goal:** load product prices from any feed (CSV, XML, JSON API) into `offers` and `price_history`, safely and repeatably.

```
Build app/Ingestion:
- FeedSource model (store, network, type csv|xml|json|api, URL, field mapping JSON, schedule,
  last_run) with a Filament resource including a "test mapping" action that previews 10 rows
- streaming parsers (never load the whole file in memory) for CSV, XML (XMLReader) and JSON lines
- pipeline: parse -> normalise (price to paise, stock, URL, brand, title, EAN/model number) ->
  match to product (exact identifier match only for now; T-21 adds smart matching) or create an
  unmatched_items row -> upsert offer -> append price_history once per day per offer
- jobs chunked by 1,000 rows on a dedicated "ingest" Horizon queue; runs logged to import_runs
- first real source: Admitad product feeds (XML/CSV per advertiser)
- mark offers not seen in 48 hours as out of stock
Tests with small fixture feeds for each format. Commit as "T-19 feed ingestion".
```

**Acceptance:** a 50,000-row test feed ingests in under 10 minutes with memory under 256 MB; offers and today's price history rows exist.
