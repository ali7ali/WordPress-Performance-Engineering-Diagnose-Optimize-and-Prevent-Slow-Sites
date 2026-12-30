# Reproduce the Lesson 4 lab

🎬 **Watch the lesson:** https://youtu.be/dAc_d_T0ty0  
▶️ **Full playlist:** https://youtube.com/playlist?list=PLb08u3hzX6fmSB91z4Cxe8JXttkUqdqbM

---

In Lesson 4, a page cache lets a public page handle about 21 times more requests per second under load, and does nothing for the cart. Storing one result removes 255 repeated database queries. And the cache keeps showing an old price after it was changed. These files let you repeat all four measurements on your own local site.

**Local teaching lab only. Never install `cache-demo.php` on a live site.**

## What you need

- **Local** (LocalWP) with one WordPress site. The lesson used a site at `performance-demo.local`.
- From inside WordPress (Plugins → Add New Plugin): **WooCommerce**, **Hummingbird** (the page cache used in the lesson) and **Query Monitor**.
- **k6**, the load-test tool by Grafana (k6.io). The lesson used version 2.4.0.
- From this lesson's folder:
  - `load-test/k6-loadtest.js`: the same rising-load test as Lesson 2 (10 → 30 → 50 visitors, 1 minute 35 seconds).
  - `demo-plugin/cache-demo.php`: runs the same database query 250 times, then can store the result as a transient.

## Setup (10 minutes)

1. **Store:** activate WooCommerce. Import its sample products (Products → Import → the plugin's `sample-data/sample_products.csv`). Then **WooCommerce → Settings → Site visibility → Live**. A new store starts in "coming soon" mode, and logged-out visitors (and k6) only get a placeholder page. The lesson's first cart test fell into this trap.
2. **Page cache:** activate Hummingbird, then **Hummingbird → Caching → Page Caching → Activate**. To check it works, open the home page in a private window and view the source. The last lines should say the page was cached by Hummingbird.
3. **Cache demo:** copy `cache-demo.php` into `wp-content/mu-plugins/` (create the folder if needed). Make a page called **Cache Demo** with the content `[expensive_demo]`.
4. **On Windows, before load tests:** Local's PHP sometimes drops a connection under fast load, and nginx then blocks PHP for ten seconds, so most requests fail with error 502. Stop the site, open `conf/nginx/site.conf.hbs` in the site folder, and change `server {{this}};` to `server {{this}} max_fails=0;`. Start the site again. Keep a copy of the original file.

## Run the four checks

| Check | What to do | Where to look |
| --- | --- | --- |
| M1. Public page | Page cache off: `k6 run -e TARGET=https://your-site.local/ k6-loadtest.js`. Then cache on, load the page once, and run it again. | k6's summary: `http_reqs` (requests per second) and `p(95)` of `http_req_duration` |
| M2. The cart | Cache still on: the same command with `/cart/` | The same two numbers. Compare them with M1's "cache off" run |
| M3. Stored result | Logged in: open `/cache-demo/?fresh=1` (skips the stored result and does the work), then `/cache-demo/` (uses the stored result). `?clear=1` deletes the stored result | Query Monitor → Overview: Database Queries and Page Generation Time. The demo box prints its own time |
| M4. Stale price | Cache on. Load a product and the shop page logged out. Change the price in the product editor → Update. Load both again logged out | Which price each page shows. View source: a page with the Hummingbird comment came from the cache |

Leave about 20 seconds between load tests. Load each page several times and use a middle value, not the first load.

## How to read the results

- **Requests per second** is how many pages the server delivered each second under the rising load. Higher is better.
- **p95** means that 95 of 100 responses were faster than this. The rest took longer.
- **First byte** is from Chrome DevTools (Network tab, the page's own row, "Waiting for server response"), one load as a single visitor, with the network set to 10 Mbps down, 5 Mbps up and 40 ms delay.
- **`http_req_failed`** should be close to 0%. If it is high, check setup step 1 (coming soon) and step 4 (nginx).
- **A page from the cache** has Hummingbird's comment at the end of its source. The cart never has it.

## What you should see

The lesson's own numbers, from the run shown in the video (six-core Intel laptop, 32 GB, PHP 8.2, two PHP workers, 22 December 2026). One run or one load each:

| Check | Requests per second | 95% faster than (p95) | Other |
| --- | --- | --- | --- |
| M1. Home, cache off | 6.49 | 7.81 s | first byte 429.80 ms; 3.37% of requests failed (the nginx log shows closed connections; the timing alone does not show why) |
| M1. Home, cache on | 137.98 | 539.86 ms | first byte 49.87 ms; 1.21% of requests failed (the nginx log shows closed connections; the timing alone does not show why) |
| M2. Cart, cache on | 5.68 | 9.34 s | never served from the cache; 0% failed |
| M3. Result not stored → stored | — | — | 317 → 62 queries; demo work 51.3 → 0.5 ms; whole page 0.4655 → 0.2735 s |
| M4. Price $90 → $75 (Update), then $60 by code | — | — | after Update: product page $75, shop page $90; after the code change: still $75 and $90; after Clear cache: $60 on both |

Your numbers will differ. The direction of every result should not.

The full lab guide, with every number the lesson used and how it was measured: `lab-guide.md`.
