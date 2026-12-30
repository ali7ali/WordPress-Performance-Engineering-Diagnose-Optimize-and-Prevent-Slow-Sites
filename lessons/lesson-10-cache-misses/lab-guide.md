# Lesson 10: lab guide and Capture Log

Start with the [viewer instructions](README.md). The file names in this log identify the tests I ran. The README lists the files included for you to use.

Test site: Performance Demo on this PC (Local, nginx 1.26.1, 2 PHP workers, PHP 8.2.29, MySQL 8.0.35, WordPress 7.2, WooCommerce 11.4.1, Hummingbird 4.1.0). Measured 26 Dec 2026.

**Rule for times:** a run counts only if the PC was quiet before it (under 20 %) and at most 35 % busy during it. Other programs disturbed some runs; they are listed, not used. The limit was set after the first four runs, and it removed one "before" and one "after" run.

## 1. The log
nginx writes one line for each request that reaches PHP. Fields: time, method, address, status, saved copy (`Served` = from Hummingbird's cache, `-` = built by WordPress), time in PHP, time in all, who asked.
**The time includes waiting in line for a free PHP worker.** So look at "built by WP" first, then at the time.

## 2. The same traffic, before and after the three fixes
`lab-tools\traffic.mjs`, about 60 seconds. **Made-up traffic, say this in the lesson:** 116 visits (89 pages, 22 campaign links on 4 addresses, 5 cart pages), one every half second, plus one bot that starts at the shop and obeys robots.txt. After 25 seconds a price changes.
- **Before:** no fixes; the whole cache is cleared after the price change.
- **After:** only the chosen tags are saved, robots.txt asks bots to skip filter addresses, and only the changed pages are cleared.

| Run | PC busy | Built by WordPress | Total server time | Visits over 1 s | Slowest visit | Filter addresses opened | Used? |
| --- | --- | --- | --- | --- | --- | --- | --- |
| Before 1 | 50 % | 78 | 80.6 s | 13 | 3.6 s | 18 | no, disturbed |
| Before 2 | 26 % | 86 | 57.7 s | 8 | 3.3 s | 25 | **yes** (clip 24) |
| Before 3 | 100 % | 59 | 876.3 s | 105 | 20 s | 8 | no, disturbed |
| Before 4 | 27 % | 83 | 49.9 s | 8 | 2.7 s | 23 | **yes** |
| After 1 | 27 % | 31 | 14.2 s | 0 | 0.7 s | 0 | **yes** (clip 50) |
| After 2 | 66 % | 31 | 84.2 s | 23 | 4.0 s | 0 | no, disturbed |
| After 3 | 26 % | 30 | 16.1 s | 1 | 1.6 s | 0 | **yes** |

Normal pages built by WordPress, from the logs: Before 2: 30 (15 for the bot; 15 for visitors, all after the cache was cleared). After 1: 17 (14 for the bot; 3 for visitors: the product, its category and the shop page).
Campaign links built by WordPress: 22 of 22 before, 6 of 22 after (4 addresses, and some again after the price change).
Limit: the three fixes were switched on together. This test doesn't show how much each one gives.

## 3. Which addresses are saved

The narrow rule saved addresses with only UTM tags. Sorting, search, `gclid` and unknown parameters stayed out. The 60 invented addresses left no extra files under this rule and 60 when all queries were saved.

## 4. Filter addresses
| Test | Result |
| --- | --- |
| Bot from the shop page, at most 60 addresses, no robots.txt lines | 57 of 60 were filter addresses, 139 more were waiting (`crawl-before.json`; shop links only) |
| The same bot with the four lines | opens the shop page, skips all 8 filter links (`crawl-after.json`) |

The shop has 5 colours and 3 sizes. The filter is WooCommerce's own "layered nav" list, put on the page by a demo plugin.
Hummingbird's default list "Exclude user agent" contains `bot`, `crawl`, `spider`: a bot never gets a saved page (seen: Googlebot's name got a built page 3 of 3 times, a normal browser a saved one 3 of 3 times).

## 5. What a price change clears
| How the price is saved | Product page | Category | Shop page | Home, another product, a post |
| --- | --- | --- | --- | --- |
| By code, as an import does | stays old | stays old | stays old | kept |
| Like the editor | cleared | stays old | stays old | kept |
| Both ways, with the small plugin | cleared | cleared | cleared | kept |

## 6. Just after clearing the whole cache

The test sent 40 visits in 5 seconds across 18 pages, for 3 rounds.
| | Full cache | Just cleared |
| --- | --- | --- |
| Middle visit | 22 ms | 823 ms |
| Over 1 second | 0 of 120 | 48 of 120 |

On screen, one run each: full cache 24 ms, slowest 47 ms, 0 of 40 over 1 s (clip 45); just cleared 713 ms, slowest 1,837 ms, 13 of 40 (clip 47).
Refilling all 46 page copies (23 pages, computer and phone), one after another: 19 seconds (clip 44). Clip 46 shows the clear button; for clip 47 the cache was cleared by script just before the visits.

## 7. Server time with the narrow rule

Each result is the middle of 16 loads. The PC was quiet before the run. Its load during the test was not recorded. Seven dropped loads were repeated.
| Page | No tag | With tag, before | With tag, narrow rule |
| --- | --- | --- | --- |
| Home, desktop | 16 ms | 472 ms | 17 ms |
| Home, phone version | 16 ms | 462 ms | 15 ms |
| Shop, desktop | 12 ms | 645 ms | 16 ms |
| Shop, phone version | 12 ms | 675 ms | 13 ms |

Saved copies: 0 of 64 tagged loads before, 64 of 64 after.
This is server time, not the full loading time. "Phone version" is not a slow phone connection.

## 8. Seen on screen (one load each, Chrome with its Network panel)
| Clip | Waiting for server response |
| --- | --- |
| 01 no tag | 56.78 ms |
| 02 tag, before | 426.38 ms |
| 06 tag, after | 62.32 ms |
| 09 phone version, tag, before | 562.21 ms |
| 10 phone version, tag, after | 57.19 ms |

Clips 36 and 37, the test bot (at most 40 pages, shop and product links): before 40 opened, 25 of them filter addresses, 80 waiting; after 14 opened, 0 filter addresses, 8 refused.
Clips 40 and 42: sale price changed from 18 to 15 in the editor. Without the plugin the shop still shows 18; with it 15. A blog post stayed saved both times.

### Supplemental Capture Log · 29 December 2026

Lesson 10 demo/tools/read-log.sh. Grouping and sum inspected. No load rerun.
