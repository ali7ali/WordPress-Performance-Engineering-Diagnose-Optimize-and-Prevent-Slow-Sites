# Lesson 11: lab guide and Capture Log

Start with the [viewer instructions](README.md). The file names in this log identify the tests I ran. The README lists the files included for you to use.

## State of the test site during the recordings
- Added: 50,000 made-up orders of 20,000 made-up customers (`lab-tools\make-orders.sh`, order numbers 500001 to 550000). Database: 246 MB.
- `WP_ENVIRONMENT_TYPE` is `production` (it was `local`).
- Not on it now: the small search plugin (used for the measurements and clips 42 and 43, removed again), the safety plugin, the search index.
- Way back: load the database dump, put wp-config.php back, then compare with the backup.

## Pilot observations in the dashboard

The pilot used two rounds without checking competing activity. Use the later repeated measurements for comparisons.

## Making the copy in Local (26 Dec 2026)
- Export: done and recorded (`recordings\raw-local-export.mkv`, only the Local window; "Dev" must be covered). `Performance Demo.zip`: 104 MB, 12,544 entries, the database dump is complete.
- Import: done and recorded (`recordings\raw-local-import.mkv`). Folder `lab-sites\shop-copy`, Local id `ICsq_sIYm`, PHP 8.2.29, nginx, MySQL 8.0.35, certificate trusted. Row counts are the same as on the original (50,000 orders, 53 tables).
- **Don't give an import time:** Local adds 902,221 rows one by one, 132 a second (almost 2 hours). For the import only, two settings of the copy's database were changed (saving to disk in groups) and put back.

## Runs that don't count
- `real-1-before.json`: the PC was too busy (36 % before, 44 % during). Rule as in Lesson 10: under 20 % before, at most 35 % during.

## Single observations in the recordings
These are individual observations. Use the repeated runs below to compare versions.
| Clip | Part | Shows | Seconds | State |
| --- | --- | --- | --- | --- |
| 14 | 3 | Local: export, choose the zip, name, import, trust. Cut from the two raw files with `lab-tools\cut-local.py`; waits are cut out, "Dev" is covered (checked twice per second) | 61 | good |
| 10 | 4, 7 | Kinsta: 2 PHP threads, page cache and OPcache off by default, emails on by default | 34 | good |
| 11 | 7, 10 | WPMU DEV: orders can be lost, no speed tests on staging | 22 | good |
| 12 | 3 | WP Toolkit guide: clone, and clones are hidden from search engines by default | 29 | good |
| 13 | 3, 10 | WP Toolkit guide: copy files, database or both; what is on the target is overwritten | 21 | good |
| 30 | 8 | The small search plugin in VS Code | 21 | good |
| 40 | 10 | Test site, "All": 2.93 s | 26 | good |
| 41 | 8, 10 | Test site, "Customer Email": 0.37 s | 23 | good |
| 42 | 10 | Plugin switched on, "All": 0.27 s | 41 | good |
| 43 | 10 | Plugin switched off, "All": 2.37 s | 45 | good |
| 20 | 4 | Copy, not protected: test order at the checkout | 13 | good |
| 21 | 4 | Mailpit: 2 emails, customer and shop owner | 9 | good |
| 22 | 4 | Dashboard opened, the due job ran: "started via Async Request" | 23 | good; cut the 9 s wait |
| 23 | 4 | wp-config.php: staging, cron off (only the last lines, no passwords) | 10 | good |
| 24 | 4 | The safety plugin in VS Code | 24 | good |
| 25 | 4 | Home page still has the old robots line (cached) | 9 | good |
| 26 | 4 | "COPY: staging" in the admin bar; Hummingbird, Clear cache | 17 | good |
| 27 | 4 | Second test order, protected: no messages in Mailpit | 5 | good |
| 28 | 4 | The due job is still waiting: only "action created" | 24 | good; cut the 9 s wait |
| 29 | 4 | After clearing: `noindex, nofollow` | 9 | good |
| 50 | 1, 5 | 100 orders, "All": 0.49 s, 1 order | 22 | good |
| 51 | 1, 5 | 50,000 orders, "All": 2.20 s, 3 orders | 23 | good |
| 52 | 5 | Rows read, 100 orders: 1,099 and 2 | 16 | good |
| 53 | 5 | Rows read, 50,000 orders: 599,973 and 4 | 18 | good |
| 60 | 6 | Before: anna.hartman41@example.com, 3 orders | 23 | good |
| 61 | 6 | hide-customers.php in VS Code | 14 | good |
| 62 | 6 | The script runs: 50,002 orders still there (50,000 and 2 test orders) | 45 | good; cut the wait; the copy had more database memory for this run |
| 63 | 6 | After: customer7160@example.com, the same 3 orders | 22 | good |
| 70 | 7 | Site Health, test site: OPcache and WP_CACHE enabled | 41 | good; folder paths visible for a moment |
| 71 | 7 | Site Health, copy with hosting-staging settings: both disabled | 41 | good; same |
| 72 | 7 | The two reports side by side: type, OPcache, page cache | 23 | good |
| 80 | 8 | "Alex Quince" without the index: 1.19 s, 250 orders | 26 | good |
| 81 | 8 | WooCommerce > Settings > Advanced > Features: index switched on | 42 | good |
| 82 | 8 | "Alex Quince" with the index: 1.24 s, 7,250 orders | 25 | good |
| 83 | 8 | Full email with the index: 0.79 s, 3 orders | 22 | good |
| 84 | 8 | Small plugin on the copy, full email: 0.54 s, the same 3 | 38 | good |
| 90 | 9 | Five visits, OPcache and page cache off: 647 to 719 ms; the first 719 ms, the last 672 ms | 15 | good |
| 91 | 9 | Five visits, both on: 14 to 62 ms; the first 27 ms, the last 38 ms | 12 | good |

**Recording time: 15:32** (38 clips), planned lesson length 21:05. Some seconds will be cut out (waits); count the share again in the final video.

"Rows read" (clips 52 and 53) is the sum of MySQL's `Handler_read%` counters: how many times the database was asked to read a row. The same row can count more than once.

Clips 40 to 43 show the same orders: 547160, 527160, 507160.
Clips 12 and 13 replace the cPanel article from 2021, whose own pictures are missing on its server (`recordings\not-used\`). WP Toolkit is made by the company behind Plesk; cPanel's article uses the same tool. The pages carry the Plesk name, so the voice must say "WP Toolkit guide", not "cPanel".

## The order search on the test site, 50,000 orders (part 10)
Middle of 8 page loads in the dashboard, Query Monitor on, one load at a time.
| Search | Page | The search query alone | Orders found | File |
| --- | --- | --- | --- | --- |
| Full email, "All", no plugin | 2,768 ms (2,620 to 2,908) | 2,357 ms | 3 | `real-2-before.json` (PC 8 % busy before, 29 % during: counts) |
| Full email, "Customer Email" | 348 ms (299 to 551) | 1 ms | the same 3 | same |
| Last name Hartman, "All" | 1,545 ms (1,400 to 1,628) | 1,047 ms | 100, first page of 20 checked | same |
| Order number, "All" | 2,763 ms (2,505 to 3,305) | 2,376 ms | 1 | same |

With the small plugin, and after switching it off (middle of 8 page loads each):
| Search | With the plugin | Switched off again |
| --- | --- | --- |
| Full email, "All" | 312 ms (258 to 473), the same 3 orders | 2,466 ms (2,336 to 2,720), the same 3 |
| Full email, "Customer Email" | 320 ms (290 to 529) | 456 ms (317 to 516) |
| Last name Hartman, "All" | 1,480 ms (1,362 to 1,627) | 1,442 ms (1,315 to 1,536) |
| Order number, "All" | 2,751 ms (2,519 to 2,894) | 2,527 ms (2,347 to 2,775) |

Files: `real-3-plugin.json`, `real-3-off-again.json`. Both waited for a quiet PC first (17 % and 14 %); 26 % and 23 % busy during the runs. The short check at the start of the plugin run showed 20 %, just at the limit.
**The plugin helps only with a full email address.** Names and order numbers in "All" stay slow. For order numbers there is the choice "Order ID" (not measured yet).
Don't count: `real-2-plugin.json`, `real-2-off-again.json` (no wait for a quiet PC, 21 % and 22 % before).

# Measurements on Shop Copy (26 Dec 2026, evening)
PC 5 to 15 % busy before and 13 to 21 % during all runs.

## Part 4: make it safe (tried without recording)
| Test | Not protected | Marked as staging, with the safety plugin |
| --- | --- | --- |
| One test order (cash on delivery) | 2 emails: customer and shop owner, caught by Mailpit | 0 emails |
| Cron off, one job due, dashboard opened once | the job ran; its log: "action started via Async Request" | the job stayed waiting |
| Home page, robots line | no noindex | `noindex, nofollow`, **but the cached page still has the old line: clear the page cache** |
More than 60 seconds between the two dashboard tests, because WooCommerce starts jobs this way at most once a minute.

## Parts 1 and 5: enough data (middle of 8 page loads, customer9999@example.com)
| | 100 orders | 50,000 orders |
| --- | --- | --- |
| "All": page | 515 ms (487 to 549), 1 order | 2,691 ms (2,364 to 2,877), 3 orders |
| "All": rows read | 1,193; in clip 52: 1,099 | about 550,000; in clip 53: 599,973 |
| "Customer Email": page | 499 ms (472 to 572) | 946 ms (584 to 1,120) |
| "Customer Email": rows read | 2 | 4 |
Files: `small-100-orders.json`, `full-50000-orders.json`, `rows-read.txt`.

## Part 6: hide the customers
50,000 orders, 20,000 customers, 300,000 details and 100,000 addresses before and after. Orders 507160, 527160 and 547160 still belong to one customer. No "Hartman" is left in addresses, search texts or emails.
Two finds: the script's list must take its column from the order table, otherwise MySQL can't use the index (first run 249 s); with 32 MB of database memory it takes minutes, so for preparing the copy gets more memory for a moment (`lab-tools\hide-customers.sh`). **No promise of a time in the lesson.**

Search in "All" before hiding (`fresh-names.json`, 8 loads, PC 5 % and 14 % busy): 2,508 ms (2,452 to 2,590), the 3 orders. After hiding, with other customers: 2,691 ms and 2,837 ms. The copy stays a slow shop, so it is still good for the test. This is not a before-and-after comparison of one search.

## Part 7: is the copy like the real site?
Site Health on both: PHP 8.2.29 and MySQL 8.0.35 are the same. Different with the hosting-staging settings: environment type, OPcache, page cache, and the search engine setting. **We set these differences ourselves** to show what a hosting staging can look like (Kinsta's page, clip 10); say so in the lesson. The report in clip 72 is shortened: no folder paths, no values that change all the time (`lab-tools\health-report.mjs`).

## Part 8: two fixes (2 loads each)
| Search in "All" | Without the index | With WooCommerce's search index |
| --- | --- | --- |
| customer7160@example.com | 2,837 ms, 3 orders | 837 ms, the same 3 |
| Alex Quince | 1,405 ms, **250 orders** | 1,200 ms, **7,250 orders** |
| Quince | 1,142 ms, 2,500 | 880 ms, 2,500 |
| uince (part of a name) | 1,293 ms, 2,500 | 646 ms, **0** |
| 507160 | 2,824 ms, 1 | 679 ms, 1 |
| Zzyzx | 2,963 ms, 0 | 612 ms, 0 |
"Order ID" for 507160: 710 ms without the index. Making the index took 17 s.
Small plugin: 12 of 12 emails find the same orders; 2,136 to 3,033 ms without it, 485 to 619 ms with it (one load each). Files: `try-index-*.json`, `emails-*.json`.

## Part 9: the same copy, other server settings (middle values)
| | Like the real site (OPcache and page cache on, 8 loads) | Like hosting staging (both off, 6 loads) |
| --- | --- | --- |
| Home page, visitor | 30 ms | 639 ms |
| Shop page, logged in | 621 ms, 91 queries | 1,122 ms, 91 queries |
| Search in "All" | 2,528 ms, database 2,064 ms | 2,994 ms, database 2,064 ms |
| Search in "Customer Email" | 628 ms, database 86 ms | 1,026 ms, database 85 ms |
The database time stays the same; PHP gets slower. Dashboard searches use 127 to 140 queries, it changes a little from load to load. Files: `settings-like-*.json`.

### Supplemental Capture Log · 29 December 2026

Lesson 11 demo/safe-copy/safe-copy.php. Source inspection only. No production data or messages used.
