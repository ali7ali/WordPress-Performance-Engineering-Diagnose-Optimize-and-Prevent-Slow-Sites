# Lesson 4 lab guide

[Follow the local setup and measurement steps](README.md). Use only your own disposable local store. The Capture Log below records the original tests. Names of captures and scripts identify the source of each measurement. The raw recordings and production tools stay private.

## 0. What you are proving and why it matters

The whole lesson rests on one claim:

> **Caching is not one switch. Each cache layer removes a different repeated cost, and caching can hide problems it does not solve.**

You prove it with four measurements on the same local site:

| # | Proof | What you change | What it proves |
| --- | --- | --- | --- |
| **M1** | Home page, page cache **off → on** | Turn on Hummingbird's page cache | Page cache removes the full page rebuild for a public page |
| **M2** | The **cart**, page cache still on | Nothing. Same cache, different page | Page cache never stores the cart, so the cart is as slow as an uncached page |
| **M3** | A result cache **miss → hit** | Store one expensive result (a transient) | Caching a result removes repeated database work that page cache never sees |
| **M4** | The **stale-price trap** | Change a product price, cache still on | The cache can show visitors an old price until it is cleared |

---

## 1. Software checklist

| Tool | Version used in this lab | Purpose |
| --- | --- | --- |
| **Local** (LocalWP) | 9.2.9 | Runs the local WordPress site |
| **WordPress** | 7.2 | The site under test (block theme) |
| **PHP / web server / database** | PHP 8.2.29, nginx 1.26.1, MySQL 8.0.35 | Local's site settings |
| **WooCommerce** | 11.4.1, with its own sample products | The store: cart, shop and product pages |
| **Hummingbird** (by WPMU DEV) | 4.1.0 | The page cache |
| **Query Monitor** | 4.0.6 | Page generation time and query count (M3) |
| **k6** (by Grafana) | 2.4.0 | The load test (M1, M2) |
| **Google Chrome** | 159.0.8154.108 | DevTools first byte, logged-out screenshots |
| **`cache-demo.php`** | 1.0 (in `demo-plugin/`) | The repeated database work for M3 |
| **`k6-loadtest.js`** | `load-test/` | The same rising-load test as Lesson 2 |

**k6:** the official Windows zip from Grafana's GitHub releases page (`k6-v2.4.0-windows-amd64.zip`, checksum checked against Grafana's list). It was unzipped to `tools\third-party\k6\`, and nothing was installed system-wide.

---

## 2. The demo site

The same site as Lesson 3: **Performance Demo**, `performance-demo.local`, folder `lab-sites\perf-demo\`. The address used for every capture is `https://performance-demo.local/`.

### 2a. WooCommerce and the sample products

1. **Plugins → Add New Plugin → WooCommerce → Install → Activate.** Skip the setup wizard.
2. **Products → Import** → choose WooCommerce's own `sample-data\sample_products.csv` (inside the plugin folder) → map columns automatically → **Run the importer**. This lab imported 14 products and 6 variations. The importer downloads the product photos from WooCommerce's own sample-image server.
3. **Turn off "Coming soon" mode.** A new WooCommerce store starts in "coming soon" mode: logged-out visitors see a placeholder instead of the cart, the shop and every product page. **WooCommerce → Settings → Site visibility → Live → Save.**

> **We hit this trap.** The first cart test in this lab ran while the store was still "coming soon", so it measured the placeholder, not the cart. Those results are kept in `lab-results\run-2026-12-22\diagnostics\` and marked WRONG. Every number below was taken with the store set to Live.

### 2b. Hummingbird (the page cache)

1. **Plugins → Add New Plugin → Hummingbird → Install → Activate.**
2. **Hummingbird → Caching → Page Caching → Activate.** Hummingbird adds `define( 'WP_CACHE', true );` to `wp-config.php` and writes `wp-content\advanced-cache.php`.
3. Check it works. Open the home page **logged out** (a private window), reload, and view the page source. The last lines say `This page is cached by the Hummingbird Performance plugin` and `Hummingbird cache file was created in … seconds, on …`.

Hummingbird serves stored pages to logged-out visitors only. It never stores the cart, the checkout or the account pages.

### 2c. One Local setting for fast load tests on Windows

Under fast load, Local's PHP on Windows sometimes drops a connection. nginx then marks **both** PHP workers as down for ten seconds and answers every request with an error (502). In this lab's first cached test, 82% of the requests failed for that reason, while the cached page itself worked.

The fix used here is one word in the site's nginx template, so nginx keeps trying PHP instead of blocking it:

1. Stop the site in Local. Open `conf\nginx\site.conf.hbs` in the site folder. Save a backup before editing and restore it after the lab.
2. In the `upstream php` block, change `server {{this}};` to `server {{this}} max_fails=0;`.
3. Start the site again.

After the change, a short cached test failed 0.1% to 0.6% of its requests instead of 41% to 76%. The full cached test (M1) still failed **1.4%** of its requests (205 of 14,515). nginx's error log shows PHP connections closed under load (Section 8b). We did not repeat the test on another server, so report failed requests next to speed, and test your own server.

### 2d. The cache demo page (for M3)

1. Copy `cache-demo.php` into `wp-content\mu-plugins\` (create the folder if needed). Plugins in that folder load without activation.
2. **Pages → Add New:** title **Cache Demo**, content `[expensive_demo]`, **Publish**. Its address is `/cache-demo/`.
3. Logged in, open `/cache-demo/?clear=1`. The box says **COMPUTED FRESH — 250 expensive queries just ran**. Open `/cache-demo/`. It says **SERVED FROM CACHE (transient) — 0 expensive queries**.

The demo runs the same small database query (`SELECT COUNT(*)` of published posts) **250 times** and adds up the answers. Then it stores the result as a WordPress transient for five minutes. This site has no persistent object cache (Query Monitor says "Persistent object cache plugin not in use"), so the transient is stored in the database's options table. With Redis, the same WordPress cache functions would keep it in memory instead.

---

## 3. M1 — Home page, page cache OFF → ON

Run as a **logged-out visitor**, because that is who a page cache serves. Every load test in this lesson uses `k6-loadtest.js`: rising from **10 to 30 to 50 virtual visitors**, each loading the page again as soon as it arrives.

1. **Page cache off** (Hummingbird → Caching → Page Caching → Deactivate).
2. **First byte.** In Chrome DevTools, open Network and disable the browser cache. While signed out, load the local home page 10 times. Read the document wait in Timing. Use the median of loads 3 to 10.
3. **Load test.** From this lesson folder, run `k6 run -e TARGET=https://performance-demo.local/ load-test/k6-loadtest.js`. Replace the URL with your own local test site. Save the summary, including failures.
4. **Page cache on**, load the home page twice logged out to fill the cache, and repeat steps 2 and 3 as `M1-home-cache`.

## 4. M2 — The cart, page cache still ON

Do not turn anything off. Run the same two steps against `https://performance-demo.local/cart/` as `M2-cart-cache`. k6 visitors carry no cookies, so every request is a new visitor's empty cart page. Hummingbird does not store it: the page never has a cache comment.

The lab left 20 seconds between load tests.

## 5. M3 — The result cache, MISS → HIT

Logged in as admin, because Query Monitor shows only to admins.

1. **Miss:** Open `https://performance-demo.local/cache-demo/?clear=1` as a signed-in administrator. Every load deletes the stored result and runs the 250 queries again.
2. **Hit:** Open `https://performance-demo.local/cache-demo/` as a signed-in administrator. Every load reads the stored result.
3. The script records Query Monitor's page generation time and query count, and the demo box's own timer ("work took … ms").

## 6. M4 — The stale-price trap

Page cache **on**. Product: **Sunglasses** (price 90, no sale price, so the price change is easy to read). `lab-tools\run-lesson-04-stale-test.sh` runs these steps and, after each one, prints the price a logged-out visitor sees on the product page and on the shop page, and whether that page came from a cache file:

0. Price 90, clear the whole cache, load both pages twice to store them.
1. **In the lab I edited the product in WooCommerce**, entered 75 and pressed **Update** (`lab-tools\admin-price-update.mjs`, a real logged-in browser). Screenshot of the shop as a visitor sees it: `capture-M4-stale.png`.
2. **The price changes by code** to 60, with the same WooCommerce save that the product CSV importer and the WooCommerce REST API use (`$product->save()`).
3. **Clear the page cache** (Hummingbird's Clear cache). Screenshot: `capture-M4-purged.png`.
4. Put the sample product back to 90 and clear the cache.

**Why it behaves this way (checked in the code):**

- Hummingbird clears pages when WordPress reports a post update (the `edit_post` event). Then it clears that product's own page, its blog categories and tags, and the author page. It does **not** clear the shop page, product category pages, or the home page (`hummingbird-performance\core\modules\class-page-cache.php`, `purge_post_cache`).
- WooCommerce saves a price-only change without a WordPress post update (`woocommerce\includes\data-stores\class-wc-product-data-store-cpt.php`, line 347: the post is only updated when fields like the name or description change). So an import or an API price change clears nothing.

---

## 7. The test bench and how the numbers were taken

| Item | Value | Where it was read |
| --- | --- | --- |
| CPU | Intel Core i7-10750H (6 cores, 12 threads) | Windows system information |
| RAM | 32 GB (31.8 GB usable) | Windows system information |
| OS | Windows 11 Pro | Windows |
| Local | 9.2.9 | Local's log |
| PHP | 8.2.29, OPcache on | Query Monitor → Environment |
| PHP workers | 2 (`pm.max_children = 2`) | Local's PHP settings for the site |
| Web server / database | nginx 1.26.1 (with `max_fails=0`, Section 2c) / MySQL 8.0.35 | Local |
| WordPress / WooCommerce / Hummingbird | 7.2 / 11.4.1 / 4.1.0 | Plugins screen |

> **Same bench as Lesson 3, not the Lesson 2 machine.** Lesson 2's slides list an i7-9750H with PHP 8.5. Never compare these numbers with Lesson 2's. The lesson compares only numbers taken here, on the same day.

- **Network limit (first byte only):** Chrome's custom profile **"Lesson 4 lab: 10 Mbps"**: 10 Mbps down, 5 up, **40 ms added delay**. The 40 ms delay is the floor: a first byte can never be faster than about 40 ms here.
- **Repeats:** `measure-page.mjs` loads each page **10 times**. Loads 1 and 2 warm up PHP and the database and are left out. **Each first-byte and Query Monitor number is the median of loads 3 to 10.**
- **Load tests:** k6 numbers are for the whole run. "Requests per second" is k6's `http_reqs` rate. "95% faster than" is k6's p95 (`http_req_duration p(95)`): 95 out of 100 responses were faster than this, and the rest took longer.
- **k6 screenshots** (`capture-M1-…-k6.png`, `capture-M2-…-k6.png`) are k6's own end-of-run summary, copied from the saved output (`<label>-k6.txt`) by `lab-tools\k6-summary-shot.mjs`. Nothing is retyped.
- **DevTools screenshots** are one extra load each, in a brand-new Chrome profile, logged out, with the same network limit. A first visit from a brand-new browser was slower than the median every time we checked (the no-cache home page showed 592 ms against the 292 ms median). They are not used on the slides.

---

## 8. Capture Log — measured values

Measured 22 December 2026 on the bench above. Store set to Live; page cache as stated.

| ID | Measurement | Measured value | Slide |
| --- | --- | --- | --- |
| M1 | Home, cache OFF — requests per second (k6) | **6.2** | 5 |
| M1 | Home, cache OFF — 95% faster than (k6 p95) | **8,953 ms ≈ 9.0 s** (median response 4,343 ms) | 5 |
| M1 | Home, cache OFF — requests, failed | 624, **0 failed** | 5 (image) |
| M1 | Home, cache OFF — first byte (median) | **292 ms** (range 237–496 ms) | 5 |
| M1 | Home, cache ON — requests per second (k6) | **151.8** | 5 |
| M1 | Home, cache ON — 95% faster than (k6 p95) | **420 ms** (median response 131 ms) | 5 |
| M1 | Home, cache ON — requests, failed | 14,515, **205 failed (1.4%)** — Local on Windows, Section 2c | 5 (note) |
| M1 | Home, cache ON — first byte (median) | **40 ms** (all 8 loads 40 ms = the 40 ms network delay floor) | 5 |
| M1 | Home, cache ON — every measured load came from a cache file | yes, 8 of 8 | — |
| M1 | DevTools single first visit (not on slides) | off: 592 ms waiting · on: 69.8 ms waiting | — |
| M2 | Cart, cache ON — requests per second (k6) | **5.9** | 6 |
| M2 | Cart, cache ON — 95% faster than (k6 p95) | **8,275 ms ≈ 8.3 s** (median response 4,731 ms) | 6 |
| M2 | Cart, cache ON — requests, failed | 591, **0 failed** | 6 (image) |
| M2 | Cart, cache ON — first byte (median) | **415 ms** (range 263–434 ms) | 6 |
| M2 | Cart came from a cache file? | **never** (0 of 8 loads) | 6 |
| M3 | Miss — the demo box's own timer | **54.8 ms** | 7 |
| M3 | Miss — database queries (Query Monitor) | **318** | 7 |
| M3 | Miss — page generation time (Query Monitor, median) | **360 ms** (range 323–476 ms) | 7 |
| M3 | Hit — the demo box's own timer | **0.3 ms** | 7 |
| M3 | Hit — database queries | **62** | 7 |
| M3 | Hit — page generation time (median) | **281 ms** (range 253–439 ms) | 7 |
| M3 | Screenshots (one load each) | miss 0.3984 s, 318 queries · hit 0.3632 s, 62 queries | 7 (images) |
| M4 | Step 0 — visitor sees | product page $90, shop $90 (both from cache files) | 8 |
| M4 | Step 1 — after editor **Update** to 75 | product page **$75** (made fresh) · shop **$90** (old cache file) | 8 |
| M4 | Step 2 — after a code/import/API change to 60 | product page **$75** · shop **$90** — both from cache files, both wrong | 8 |
| M4 | Step 3 — after Clear cache | product page **$60** · shop **$60** (made fresh) | 8 |
| — | CPU · RAM · PHP | i7-10750H · 32 GB · PHP 8.2.29 | spoken, 4 |

> **What the numbers say:**
> - **M1:** with the page cache on, the home page served about **24 times** more requests per second (6.2 → 151.8). The time that 95% of the responses stayed under (p95) fell from about **9 seconds to 0.42 seconds**.
> - **M2:** the cart, with the same cache on, served **5.9** requests per second with a p95 of **8.3 seconds**, about what the home page did with no cache at all.
> - **M3:** storing the result removed **256 queries** (318 → 62), and the demo's own work fell from **54.8 ms to 0.3 ms**. The whole page only got about **80 ms** faster (360 → 281 ms), because the rest of a logged-in WooCommerce page has its own cost.
> - **M4:** pressing Update refreshed the product page but left the shop page showing the old price. A change by code refreshed nothing. Only clearing the cache fixed both.
>
> **Why the cached home page "only" reached 152 requests per second:** Hummingbird's page cache still starts P H P for every request; it skips WordPress, not P H P. With only two P H P workers on this laptop, that is the ceiling. A cache in front of P H P (nginx's own cache, or a CDN) would go further. That is the next layer up the stack.
>
> **Environment disclosure (said once on camera):** "These numbers are from my local machine: a six-core Intel laptop processor, thirty-two gigabytes of memory, P H P eight point two, and only two P H P workers. They are not benchmarks. They show behaviour."

## 8b. Capture Log — recorded take (22 Dec 2026, evening)

The video uses the following recorded runs. Their request rates include failures. Check both the failure rate and the count.

| ID | Measurement | Recorded take | Clip |
| --- | --- | --- | --- |
| R1 | Home, cache OFF — req/s · p95 · median · failed | 6.487483/s · 7.81 s · 4.32 s · 3.37 % (22 of 652) | rec-05a-home-nocache-k6-summary |
| R1 | Home, cache OFF — first byte (one visit, Lab 10 Mbps / 40 ms) | 429.80 ms | rec-05b-home-nocache-firstbyte |
| R1 | Home, cache ON — stored? | yes: "Hummingbird cache file was created in 0.22 seconds" | rec-05c-home-cache-source |
| R1 | Home, cache ON — req/s · p95 · median · failed | 137.980425/s · 539.86 ms · 153.68 ms · 1.21 % (160 of 13,145) | rec-05d-home-cache-k6-summary |
| R1 | Home, cache ON — first byte | 49.87 ms | rec-05e-home-cache-firstbyte |
| R2 | Cart, cache ON — req/s · p95 · median · failed | 5.684492/s · 9.34 s · 5.14 s · 0.00 % (0 of 580) | rec-06a-cart-k6-summary |
| R2 | Cart stored? | no Hummingbird line (source ends `</html>`) | rec-06b-cart-source |
| R3 | Demo miss — own work · queries · page (QM) | 51.3 ms · 317 · 0.4655 s | rec-07a-demo-miss |
| R3 | Demo hit — own work · queries · page (QM) | 0.5 ms · 62 · 0.2735 s; OPcache in use | rec-07b-demo-hit |
| R4 | Stale price — shop / product | start 90/90 · after Update 90/75 · after code change to 60: 90/75 (admin list $60) · after Clear cache 60/60 | rec-08a … rec-08g |

The nginx log recorded closed connections under load in both R1 runs. The timings alone cannot identify the cause.

---
