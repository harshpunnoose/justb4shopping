# JustB4Shopping GUI design (v2, approved 7 Dec 2026)

Status: **approved by Harsh on 7 Dec 2026 with the Festive palette** (section 3, Option A). v2 made the look bolder and more colourful after Harsh's feedback. Everything else here is the recommended default and can be built as written. Public UI tasks (T-09, T-12, T-22 to T-26, T-28, T-29 and the Phase 2 page tasks) must follow this file. If a task prompt and this file disagree on look and feel, this file wins; if they disagree on behaviour, the task wins.

## 1. Design direction in one paragraph

A bold, colourful, festive look that still reads as a serious price tool. A vivid brand gradient (indigo to violet to magenta) carries the hero, the promo strip, the buy box header, active tabs and key buttons. Saffron orange is the "buy / deal" colour, green always means savings or cheapest, and each category gets its own colour so the site feels lively without being messy. Big confident headings, prices as the largest numbers, Indian formatting (₹1,23,456). Everything colourful is done with CSS (gradients, tints, SVG icons), not images, so it costs almost nothing in page speed. It must feel as quick on a ₹10,000 Android phone on 4G as on a laptop.

Principles, in priority order:

1. **Speed is a feature.** Every page is server-rendered HTML first. Colour comes from CSS, never from heavy images. JavaScript only adds interaction.
2. **Answer first.** Product page: lowest price and where to buy above the fold. Store page: the best working coupon first.
3. **Colour has meaning.** Gradient = brand and primary navigation; saffron = buy or deal; green = savings; amber = expiring; red = expired. Never colour alone: every state also has text or an icon.
4. **Trust signals everywhere.** "Verified today", "Updated 12 min ago", "used today" counts, clear affiliate disclosure.
5. **Thumb-first mobile.** Bottom navigation with a raised gradient Search button, bottom sheets for filters, 44 px tap targets.
6. **One system.** Same cards, badges and buttons across coupons, deals, products, travel, cards and IPO pages.

## 2. Component library and front-end stack

| Need | Choice | Why |
| --- | --- | --- |
| CSS | Tailwind CSS 4 (CSS-first `@theme` tokens) | Smallest CSS, tokens in one file |
| Components | **Mary UI 2 (on daisyUI 5)** for interactive Livewire pieces: modal, drawer, bottom sheet, tabs, toast, dropdown, choices/select, range slider | Livewire-native Blade components, so output is plain server-rendered HTML; daisyUI themes give light and dark from CSS variables; no second JS framework |
| Own Blade components | `x-coupon-card`, `x-deal-card`, `x-product-row`, `x-price`, `x-store-logo`, `x-offer-table`, `x-badge`, `x-seo`, `x-breadcrumbs` | SEO-critical markup stays fully under our control |
| Interactivity | Livewire 3 + Alpine.js (bundled with Livewire) | No extra framework |
| Icons | Lucide or Heroicons via blade-icons, inline SVG | No icon font, no extra request |
| Carousels | CSS scroll-snap rows (no Swiper) | Zero JS, no layout shift. Replaces Swiper from the stack plan |
| Charts | ApexCharts loaded only on product and price-history pages, after the chart scrolls into view | Keeps it off every other page |
| Admin | Filament 4 with a custom theme (section 8) | Already decided |

Preline was the other candidate. Not chosen because it ships its own JS plugins that overlap with Alpine. If Mary UI blocks something later, fall back to plain Tailwind for that component rather than adding a second library. T-09 must confirm the current Mary UI and daisyUI versions support Tailwind 4 before installing.

## 3. Colour palette (Festive chosen, 7 Dec 2026)

Both options share every token name, so switching is a one-file change in `resources/css/app.css`. The preview has a Festive / Ocean switch.

### Option A, CHOSEN: "Festive" (indigo, violet, magenta + saffron)

| Token | Value (light) | Dark mode | Use |
| --- | --- | --- | --- |
| `brand-gradient` | `#4F46E5 → #7C3AED → #DB2777` (120°) | same | Promo strip, hero, store header band, buy box header, logo mark, active tab, newsletter band, raised Search button |
| `primary` | `#4F46E5` (hover `#4338CA`) | `#A5B4FC` text | Links, focus, secondary buttons |
| `accent` (saffron) | `#F97316 → #EA580C` | same | **Buy / Get deal** buttons, discount badges (`% OFF`), hero Search button, "Deal of the day" |
| `highlight` | `#FACC15` | same | Highlighted words in the hero headline only |
| `success` (savings) | `#047857` on `#D1FAE5` | `#34D399` on `#052E22` | "Save ₹X", cheapest row, price drop, verified, effective price |
| `warning` | `#B45309` on `#FFEDD5` | `#FBBF24` | Expiring soon, ratings |
| `danger` | `#BE123C` | `#FB7185` | Expired, price rise, dislikes |
| `bg` / `surface` | `#F5F7FB` / `#FFFFFF` | `#0A0F1E` / `#121A2E` | Page / cards |
| `border` | `#E4E8F1` | `#222C45` | Card borders |
| `text` / `muted` | `#0F172A` / `#526077` | `#EEF1F8` / `#A3ACC2` | Body / meta |
| Footer | `#0B1020` | same | Dark footer in both modes |

**Category colours** (chips, category tiles, deal image tints): Mobiles `#6366F1`, Laptops `#0EA5E9`, TVs `#8B5CF6`, Fashion `#EC4899`, Beauty `#F43F5E`, Travel `#14B8A6`, Food `#F97316`, Credit cards `#10B981`, IPO `#EAB308`. Stored per category in admin (a colour field), so new categories pick their own.

**Store colours:** each store gets a colour in admin, used for the coupon card's left block and the store tile's bottom stripe.

### Option B (not chosen): "Ocean" (blue, cyan, teal + saffron)

Gradient `#1D4ED8 → #0891B2 → #0D9488`, primary `#1D4ED8`, everything else as Option A. Cooler and more "finance and travel", less festive.

### Option C (not chosen): "Current logo colours"

Build the gradient from the existing JustB4Shopping logo colour (needs the logo file or its hex code), keep Option A's saffron, green and category colours.

**Contrast rules (WCAG 2.2 AA):** white text on the gradient is used only for large or bold text (headings, prices, button labels), which passes on every stop. White text on saffron is only for bold button labels and short badges at 12 px bold or larger; body text never sits on saffron. Small text on tints uses the dark token from the table.

## 4. Typography, spacing, shape

- **Fonts:** headings, prices and buttons in **Plus Jakarta Sans** (weights 600 to 800); body text in **Inter** (400 to 600). Both self-hosted, Latin subset, `woff2`, together about 80 to 100 KB, only the heading font `preload`ed, `font-display: swap`, with size-adjusted system fallbacks so the swap causes no layout shift. Prices use `font-variant-numeric: tabular-nums`. Hindi (T-65) adds Noto Sans Devanagari, loaded only on `/in/hi/` pages.
- **Type scale (mobile / desktop):** body 16 px; small 14; caption 12; h3 16/18; h2 21/27 (with a coloured gradient icon square); h1 24/36; home hero h1 30/52 extra-bold; price in cards 19 extra-bold; hero price on product page 32/42 extra-bold.
- **Spacing:** 4 px grid; card padding 12 px mobile, 16 px desktop; section gap 32 px mobile, 48 px desktop.
- **Shape:** radius 16 px for cards, 12 px buttons, 20 px for hero cards, full pill for chips, tabs and the search box. Shadows: a soft brand-tinted shadow on cards, a deep one on the Deal of the day card and overlays. Cards lift 3 px on hover (transform only).
- **Container:** max width 1280 px; product and article text at most 720 px wide.
- **Breakpoints:** Tailwind defaults; design mobile (360 px) first, then `md` 768, `lg` 1024.

## 5. Global layout

**Promo strip (admin-controlled, 32 px):** full-width brand gradient, one line of white bold text, e.g. "Year-end sale season: 1,240 live offers checked today · Updated every 15 min". Fixed height, can be switched off.

**Header (sticky, 58 px mobile / 66 px desktop, slightly translucent white with blur):** gradient logo mark + "JustB4" in ink and "Shopping" in gradient text; search box in the centre with a gradient **Search** button inside the pill (second row on mobile); right side: **country button** (flag + code, e.g. "🇮🇳 IN", 36 px pill, opens a small list of live countries with currency; bottom sheet on mobile), watchlist heart with an orange count bubble, sign-in avatar. Under it a row of **category chips**, each tinted with its category colour and a coloured dot.

**Country banner (slot under the header, deep pages only):** when the visitor's detected country is live and differs from the page's country, a one-line dismissible strip in `surface` with the flag: "Looks like you're in Singapore. **See Singapore prices →**" and a ✕. It is filled after load from `/geo` and shown as a fixed bar at the bottom of the screen (an overlay, so it causes no layout shift; bottom navigation moves up above it on mobile). Never shown to crawlers. Rules in `docs/COUNTRIES.md` section 3.

**Search box:** pill, 2 px border that turns `primary` on focus. Suggestions dropdown on desktop / full-screen sheet on mobile: products with thumbnail and lowest price, stores, categories, recent and trending searches. Keyboard navigable. Submits to `/{cc}/search?q=`.

**Mobile bottom navigation (62 px):** Home, Deals, **Search** (raised round gradient button in the centre), Coupons, Saved. Respects the iOS safe area.

**Footer (dark `#0B1020` in both modes):** a gradient newsletter band ("Get the best deals every morning" + email + saffron Subscribe), then a **"Country: 🇮🇳 India (INR) · Change"** line, About, Contact, and the current country's Privacy, Terms, Affiliate disclosure and Sitemap, popular searches and top stores link blocks.

**Affiliate disclosure:** one line on store, product and deal pages: "We may earn a commission when you buy through our links. Prices are the same for you." linked to the disclosure page.

## 6. Key components

**Section heading:** h2 with a 34 px rounded gradient square icon in front (each section its own gradient), "See all →" link on the right; flash sections add a live countdown (dark pills `06 : 42 : 18`).

**Coupon card (`x-coupon-card`), ticket style**
- Left block (108 px desktop / 88 px mobile) filled with the **store colour gradient**: offer in big white extra-bold type ("10% OFF", "FLAT ₹300"), store name below in small caps; a dashed "perforation" line on its right edge.
- Middle: title (bold, 2 lines max), badge row: "✓ Verified today" (green), "🔥 1,240 used today" (brand tint), "Ends in 2 days" (amber when under 3 days), Terms link that expands in place.
- Right (full width on mobile): **split Show code button**: gradient "Show code" flap on the left, last 3 characters of the code visible on the right inside a dashed saffron border. Click: opens `/go/coupon/{id}` in a new tab and shows a modal with a gradient header, the full code in a dashed saffron box, Copy (toast "Code copied") and "Did it work? 👍 / 👎" (T-45).
- Deals without a code show a saffron **Get deal** button.

**Deal card (`x-deal-card`)**
- Square image area with a soft radial tint of the category colour; saffron "35% OFF" pill top-left, heart (save) top-right, store chip bottom-left.
- Title (2 lines, bold), price row: big extra-bold price, struck MRP, green "Save ₹22,910".
- "▼ Lowest in 90 days" green pill when true (T-46), otherwise "Updated 18 min ago".
- Full-width saffron **Get deal** button. Card lifts on hover.
- Rows: horizontal scroll-snap; grids: 2 columns mobile, 4 `lg`, 5 `xl`.

**Deal of the day card:** white card on the hero, slight 1° tilt on desktop (none on mobile), "⚡ Deal of the day" saffron pill and live countdown, image, price, effective card price in green, saffron "Grab this deal" button. Admin picks the deal (or auto: best discount among top products).

**Category tile:** tinted card in the category colour, 52 px solid colour icon square with a coloured shadow, name and "2,140 deals" count.

**Bank / card offer card:** gradient in the bank's admin colour with a soft circle decoration, bank name, big offer ("10% off"), one line of conditions ("Up to ₹4,000 on Flipkart · Min ₹15,000").

**Store tile:** white tile (also in dark mode, for logos) with a 4 px bottom stripe in the store colour and a green one-line best offer ("Up to 70% off").

**Offer hub tile:** icon in a tinted circle of the hub's colour, label below.

**Product row in search (`x-product-row`):** 96 px tinted image, title, rating pill, key specs line, "**₹54,999** at 5 stores", best coupon chip, price-drop pill, heart.

**Price (`x-price`):** currency symbol and grouping of the current country through `Money::format()` (₹ with Indian grouping in India), extra-bold, MRP struck through, saffron % off pill, "Save ₹X" and effective price in green.

**Buttons:** saffron gradient = buy/deal action; brand gradient = search, copy, primary navigation; white with border = secondary. All 44 px min height, 12 px radius.

**Badges (pill shaped):** Verified (green), Exclusive (brand tint), Expiring (amber), Expired (red, card greyed), New, Bank offer, Price drop, Hot.

**Empty states:** icon + one helpful line + a link. **Skeletons:** fixed-size shimmer blocks, only for Livewire updates, never the first render.

## 7. Page layouts

All public URLs below sit under the country prefix (`/{cc}/`, e.g. `/in/`), see `docs/COUNTRIES.md`.

### Country chooser `/` (global root)
Shown to crawlers, to visitors we cannot place, to visitors from a country we have not launched, and at `/?choose=1`. Humans with a detected live country or a saved choice are sent to their country home instead.
1. Slim header: logo only, no search (search is per country).
2. **Gradient hero band** (same style as the country home): "Find the best price before you shop", one subtext line, and when we know the visitor's country but have not launched there: "We are not in 🇺🇸 United States yet" with a "Notify me when you launch" email box.
3. **Country grid**: one large tile per live country (flag, country name, currency, "12,400 live offers"), real `<a href="/in/">` links, 2 columns on mobile, 4 on desktop. A "Coming soon" row lists countries in preparation, without links.
4. Short global intro text (about 150 words, unique to this page) and the dark footer with About, Contact and the country list.
No arrival pop-up and no automatic modal: the page itself is the chooser.

### Country home `/{cc}/`
1. Promo strip and header (section 5).
2. **Gradient hero band** (full width, soft light glows in the corners, CSS only): extra-bold headline with two words in yellow highlight ("Never overpay again. Compare prices, coupons and bank offers in one search."), one-line subtext, a large white search box with a saffron Search button, 6 trending chips (glass style), and a stats line (stores, live coupons, products compared). Right side on desktop (below on mobile): the **Deal of the day** card. No image slider.
3. Admin festival banner slot (T-56), fixed height so it never shifts the page.
4. **⚡ Flash deals** with section countdown: scroll-snap row of deal cards.
5. **Shop by category**: coloured category tiles.
6. **Trending coupons** (ticket cards) with an **Offer hubs** panel beside it on desktop.
7. **Bank and card offers**: row of gradient bank cards.
8. **Popular stores**: store tiles with colour stripes and best offer.
9. **Price dropped today** product row (Phase 2).
10. Short SEO text block (visible, about 150 words, "Read more" expands content already in the HTML).
11. Newsletter band and footer.

### Search results `/{cc}/search?q=`
- Header line: "Results for **samsung tv**" and count. Above products: a small strip of matching stores and up to 3 coupons.
- Desktop: filter sidebar left (category, brand, price range slider, store, discount, rating), results right, sort dropdown top right.
- Mobile: sticky bar with **Filters (3)** and **Sort** buttons that open bottom sheets; active filters as removable chips.
- Results: product rows; "Load more" button backed by real `?page=2` links. URL keeps all filters. Page is `noindex`.
- Zero results: spelling suggestion, popular searches, related coupons.

### Product compare page `/{cc}/p/{slug}`
Mobile order (desktop puts gallery left and buy box right):
1. Breadcrumbs, title, rating, watchlist heart, share.
2. Gallery (swipeable, scroll-snap, first image is the LCP image with `fetchpriority="high"`).
3. **Buy box** with a brand-gradient header ("Lowest price today · 4 stores compared", big white price "at Flipkart") and a white body: effective price after the best coupon or card offer in green ("₹52,999 with HDFC card", T-54), large saffron **Buy at Flipkart →** button, "Compare 5 stores" anchor link, "Updated 12 min ago".
4. **Price comparison table** (`x-offer-table`): one row per store: logo, price, MRP and % off, stock, delivery note, coupon chip, effective price, **Buy** button. Cheapest row has a green tint, a green left border and "Cheapest" badge; its Buy button is saffron, the others brand gradient. On mobile each row becomes a compact card. Out-of-stock rows go to the bottom, greyed.
5. **Price history** chart (90 days, lowest per day, gradient line and gradient area fill), lowest ever and average, verdict chip "Good time to buy" or "Price is higher than usual".
6. **AI summary card** with a thin gradient border: "✨ What buyers say", summary sentence, two tinted columns "👍 Likes" (green) and "👎 Dislikes" (red), "Best for" chips, label "AI summary of buyer reviews and specs" and confidence.
7. **Reviews**: tabs "Positive (10)" and "Negative (10)", write a review button.
8. **Key specs** table (semantic `<table>`), full specs collapsible.
9. **Similar products** and **Cheaper alternatives** rows.
10. FAQ block, related coupons for the stores shown.

A sticky bottom bar on mobile appears after scrolling past the buy box: lowest price + **Buy** button.

### Store page `/{cc}/{store}-coupons`
1. **Gradient store band** with rounded bottom corners: breadcrumbs, white logo tile with the store colour stripe, H1 "Amazon Coupons & Offers December 2026", line "✓ Verified today · 24 coupons · 58 deals · 6 bank offers", Watch store chip.
2. Pill tabs (active tab in brand gradient; links with anchors, all content in the HTML): All, Coupons, Deals, Bank offers.
3. Coupon cards list; expired coupons collapsed at the bottom ("Recently expired").
4. Sidebar (bottom on mobile): about the store, how to apply a coupon (numbered steps), store FAQ, related stores, categories.

### Category page `/{cc}/category/{slug}`
Child category chips, top deals grid, coupon list, popular products, SEO intro text.

### Deals `/{cc}/deals` and coupons `/{cc}/coupons` listings
Same filter pattern as search (sidebar desktop, bottom sheet mobile), grid of deal cards or list of coupon cards, real pagination links.

### Offer hubs, card offers, IPO, travel (Phase 2)
Reuse the same cards: offer hubs are coupon-card lists filtered by vertical; card and bank offers show a bank logo chip and "Min ₹5,000 · Max ₹1,500 off"; IPO pages use a table on desktop that collapses into cards on mobile, with status badges (Upcoming, Open, Closed, Listed); flight and hotel search uses a compact form card at the top and result rows with a Book button through `/go/`.

## 8. Admin panel (Filament 4)

- Custom theme (`php artisan make:filament-theme`) with the chosen palette's `primary`, Inter font, dark mode enabled and following the system by default.
- SPA mode on, collapsible sidebar on desktop, global search across stores, coupons, products.
- Navigation groups in this order: Dashboard, Catalog (stores, categories, countries), Coupons & Deals, Products & Prices, Affiliate (networks, programs, clicks, conversions), Finance, Growth (Phase 2 features), Content & SEO, Settings, System (jobs, logs, audit).
- Tables: compact density, sticky header, saved filters, bulk actions, status shown as coloured badges with the same meaning as the public site (green success, amber expiring, red expired).
- Dashboard widgets: clicks today, earnings this month, conversion rate, expiring coupons, failed jobs, zero-result searches.
- Brand logo and favicon in the panel, admin path hidden (from `ADMIN_PATH`).

## 9. Dark mode

- Default follows the system (`prefers-color-scheme`); toggle in the header saves the choice in `localStorage`.
- A tiny inline script in `<head>` sets the class before paint, so there is no flash.
- Store logos sit on white rounded tiles in both modes. Product images keep a white background tile.
- Charts read colours from CSS variables so they switch with the theme.

## 10. SEO and Core Web Vitals rules (mandatory)

**Rendering**
- Every indexable page is complete HTML from the server (Blade, plus Livewire's first render). Nothing that should rank is loaded by JavaScript after the page opens.
- Navigation uses real `<a href>` links. `wire:navigate` is fine because the links are still real.
- Pagination uses real URLs (`?page=2`), never only infinite scroll.

**Semantic HTML**
- One `<h1>` per page; headings in order; landmarks `<header>`, `<nav>`, `<main>`, `<aside>`, `<footer>`.
- Lists of coupons and deals are `<ul>`/`<li>`; spec and price tables are real `<table>` elements with `<th scope>`.
- Breadcrumbs on every page except home.
- Every outbound store link goes through `/go/` with `rel="sponsored nofollow"` and opens in a new tab.

**Countries**
- Every country page is self-canonical with `hreflang` alternates to the same page in other live countries; `x-default` points to `/` on the home cluster. Crawlers are never redirected by location. Full rules: `docs/COUNTRIES.md` section 4.

**Structured data (JSON-LD)**
- Site-wide: `Organization` and `WebSite`.
- Product pages: `Product` with `AggregateOffer` (lowPrice, highPrice, offerCount, priceCurrency of the country, INR for `/in/`) and `aggregateRating` only when there are real reviews.
- Listing pages: `ItemList`. Every page: `BreadcrumbList`.
- `FAQPage` markup may be added for content, but do not count on FAQ rich results.
- Validated in T-29 with Google's Rich Results Test.

**Performance budgets (measured on a mid-range Android over 4G)**
- LCP under 2.0 s, INP under 200 ms, CLS under 0.05 (Google's "good" thresholds are 2.5 s, 200 ms, 0.1).
- CSS under 30 KB gzipped. JavaScript under 70 KB gzipped on pages other than product and search.
- Images: WebP or AVIF responsive `srcset` from spatie/laravel-medialibrary; every `<img>` has `width` and `height`; `loading="lazy"` except the LCP image, which gets `fetchpriority="high"` and is preloaded.
- One font file, preloaded. Logo as inline SVG.
- No carousel auto-play, no arrival pop-ups or interstitials, banners and ad slots have reserved heights.
- Below-the-fold sections use `content-visibility: auto`.
- Third-party scripts (analytics) load deferred; no tag managers at launch.
- Lighthouse mobile performance 90+ and accessibility 95+ on home, store, search and product pages is the acceptance bar.

**Keeping the colourful design fast and SEO-safe**
- All gradients, glows, tints, ticket shapes and icons are CSS or inline SVG: no background images, no decorative image downloads.
- The home hero has no image, so its LCP element is the headline text, which paints with the HTML.
- Countdowns and "used today" counts are rendered on the server as text, then Alpine updates them; they never change layout size.
- The Deal of the day card and the promo strip have fixed sizes; nothing pushes content down after load.
- Hover lifts and transitions animate only `transform` and `opacity`; no animated gradients, no autoplay, no parallax.
- Emojis in badges are decorative, with the meaning also in the text.

**Accessibility (WCAG 2.2 AA)**
- Contrast as in section 3, visible focus ring (`primary`, 2 px), tap targets at least 44 px, labels on all inputs, modals trap focus and close on Escape, `prefers-reduced-motion` turns off transitions.

## 11. Motion

Small and quick: 150 to 200 ms ease-out for hovers, sheet and modal open, toast in. Copy-code shows a short tick animation. Page changes with `wire:navigate` can use the View Transitions API where the browser supports it.

## 12. Which tasks use what

| Task | Sections to follow |
| --- | --- |
| T-07 Filament admin | 8 |
| T-09 Layout and design system | 2, 3, 4, 5, 6, 9, 10, 11 (build tokens, header, footer, bottom nav, every component, `/styleguide`) |
| T-12 Home, stores, categories, coupons | 7 Country chooser, Country home, Store, Category, Listings; 5 country button and banner; 6 coupon and deal cards |
| T-22 Search | 5 search box, 7 Search results |
| T-23 Product page | 7 Product compare page, 6 Price |
| T-24, T-25 AI summary and reviews | 7 Product page items 6 and 7 |
| T-26 Similar products | 7 Product page item 9 |
| T-28, T-29 SEO and schema | 10 |
| T-35 Performance | 10 budgets |
| T-46, T-47, T-50 Price history, watchlist, PWA | 6, 7, 9 |
| T-51 to T-57 Travel, offer hubs, cards, IPO, festivals, Best X pages | 7 Offer hubs; 6 cards |
| T-65 Hindi | 4 font rule |

A visual preview of this proposal v2 (home, store and product page, Festive and Ocean palettes, light and dark) is at https://claude.ai/artifact/1X2bsjJ5Tp5KvDRudGg1Va. It is a mock-up for approval, not production code.
