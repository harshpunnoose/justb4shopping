# What Harsh must do by hand

Claude Code cannot sign up for accounts, pay, or approve affiliate applications, so these are yours. Do the "Before T-01" items this week; the rest only need to be ready by the task that uses them, and affiliate approvals can take 1 to 3 weeks, so apply early.

**Before T-01 (week 1)**

- [ ] Install on your laptop: Git, PHP 8.3+, Composer, Node 22 LTS, Docker Desktop (or Laravel Herd), VS Code, Claude Code CLI.
- [ ] Subscribe to Claude Pro or Max (Max if you run several sessions a day).
- [ ] Create a GitHub account repo `justb4shopping` (private) and tell Claude Code its URL in T-01.
- [ ] Take a full backup of the current CodeIgniter site: files plus a MySQL dump (`.sql`). Keep it on your laptop and in Google Drive. Needed in T-30.

**Before T-04 (server)**

- [ ] Buy the VPS: Hostinger KVM 2 or Contabo (Mumbai or Singapore region), Ubuntu 24.04, 2 to 4 vCPU, 8 GB RAM.
- [ ] Create an SSH key (`ssh-keygen -t ed25519`) and add the public key in the VPS panel.
- [ ] Create a Cloudflare account and move the `justb4shopping.com` nameservers to Cloudflare (do not change the A record to the new server until T-41).
- [ ] Create a Backblaze B2 (or Cloudflare R2) bucket for backups and note the key and secret.

**Before T-07 (admin security)**

- [ ] Install an authenticator app (Google Authenticator, Authy or 1Password) on your phone for admin 2FA.
- [ ] Set up a transactional email sender: Brevo or Amazon SES free tier, verify the domain (SPF, DKIM records in Cloudflare).

**Before T-13 onward (affiliate networks)**

- [ ] Cuelinks: ask support to enable API access; get the API token (campaigns, offers, link conversion, transactions by sub\_id).
- [ ] Admitad: create an OAuth app in the publisher account; get client ID, client secret, base64 header. It is also the only aggregator with XML product feeds.
- [ ] Apply in this order, as in the [source map](https://claude.ai/artifact/6KYu1G3NgPcQ3igrDM1sZ3): 1 vCommission (cards, loans, demat, Myntra, Ajio, MakeMyTrip), 2 Amazon Associates India direct (the Creators API opens only after about 10 sales in 30 days), 3 Flipkart Affiliate direct (affiliate ID plus API token), 4 INRDeals (second coupon feed, food, cab, finance), 5 Travelpayouts (flights and hotels). Note each tracking ID and API key when approved.
- [ ] Later, when the task needs it: EarnKaro (fallback, food and quick commerce, T-52), Agoda Partners (hotels, T-51), Upstox developer app (IPO API, T-55) and demat partner programs for Upstox, Angel One, Groww and Zerodha (T-55), Booking.com Demand API once traffic grows, and Involve Asia, Impact and Awin for the second country (T-66).
- [ ] For each network, note the postback or report URL format if offered (used for earnings import), and whether its terms allow cashback sharing and browser extension traffic (needed for T-61 and T-64).

**Before T-24 (AI)**

- [ ] Create an Anthropic Console account, add billing (start with USD 10), set a monthly spend limit, create an API key named `justb4shopping-prod`.

**Before T-28 to T-29 (SEO)**

- [ ] Verify the domain in Google Search Console and Bing Webmaster Tools (DNS TXT record in Cloudflare). At launch also add `https://www.justb4shopping.com/in/` as a URL-prefix property, and one more per country later, for per-country reports.
- [ ] Cloudflare: keep IP geolocation on (Network settings), so the site gets the `CF-IPCountry` header for country detection.
- [ ] Create a Google Analytics 4 property (or self-host Plausible later) and note the measurement ID.

**Before launch (T-41)**

- [ ] Create an UptimeRobot (or Better Stack) free account for uptime alerts.
- [ ] Create a Sentry free account (Laravel project) and note the DSN.
- [ ] Pick a low-traffic launch window (late night IST) and tell regular partners if needed.

**Before Phase 2 features (only by the task that needs them)**

- [ ] T-48 web push: nothing to buy; Claude Code generates the VAPID keys.
- [ ] T-48 WhatsApp alerts: a Meta Business account, a WhatsApp Business phone number on the WhatsApp Cloud API (or a provider such as Gupshup, Interakt or AiSensy), and approved message templates. Meta charges per message, so set a monthly budget.
- [ ] T-59 channels: create a Telegram channel, create a bot with @BotFather, make the bot an admin of the channel. Create your WhatsApp Channel in the WhatsApp app.
- [ ] T-62 cashback payouts: a RazorpayX Payouts or Cashfree Payouts account for UPI and bank transfers. Ask your CA about TDS and GST on cashback paid to users before you switch cashback on.
- [ ] T-64 extension: a Chrome Web Store developer account (one-time USD 5 fee) and, optionally, a Firefox Add-ons account.
- [ ] T-65 Hindi: one person who reads Hindi well, to check the first round of translations.

**Keep a private secrets list** (a password manager, never the repo or a chat): every key above, the VPS root password, Coolify admin login, database password, B2 keys, 2FA recovery codes.
