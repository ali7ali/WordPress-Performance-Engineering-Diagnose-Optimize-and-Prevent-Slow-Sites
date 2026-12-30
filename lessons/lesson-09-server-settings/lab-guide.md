# Lesson 9: lab guide and Capture Log

Start with the [viewer instructions](README.md). The file names in this log identify the tests I ran. The README lists the files included for you to use.

Test site: Performance Demo on this PC (Local, nginx 1.26.1, MySQL 8.0.35, WordPress 7.2, WooCommerce 11.4.1, theme Ipsum). Measured on 25 Dec 2026.

## 1. How the server time was measured
- Tool: `lab-tools\bench.mjs`. It starts its own web server and PHP on the same site files and the same database, so the versions take turns without restarting the site.
- Time = from sending the request until the first byte of the page arrives. A visitor who is not logged in, one request at a time.
- Page cache off (Hummingbird). Scheduled jobs off during the test. Both PHP versions use the same settings (Local's settings file for 8.2; only the folder of the extensions differs).
- The first 4 loads of each page, and the first load of every block, don't count. The number is the median: half of the loads were faster, half were slower.
- The PC was checked for load before and after each test (`lab-tools\when-quiet.ps1`).

## 2. Capture Log: PHP 8.2.29 against PHP 8.4.28 (48 loads each, 8 rounds)
| Page | PHP 8.2 | PHP 8.4 | Difference |
| --- | --- | --- | --- |
| Home | 287.8 ms | 273.1 ms | 14.7 ms (5 %) |
| Shop | 397.1 ms | 364.9 ms | 32.2 ms (8 %) |
| Cart, one product | 305.2 ms | 287.4 ms | 17.8 ms (6 %) |

The PHP versions had overlapping timings. The small difference here does not predict a visible change on another site.

## 3. Capture Log: OPcache on and off, PHP 8.4.28 (24 loads each, 4 rounds)
| Page | OPcache on | OPcache off | Off is slower by |
| --- | --- | --- | --- |
| Home | 259.9 ms | 1,099.9 ms | 4.2 times |
| Shop | 345.5 ms | 1,149.4 ms | 3.3 times |
| Cart, one product | 280.4 ms | 1,126.2 ms | 4.0 times |

Don't mix the tables: compare numbers only inside one table (PHP 8.4 home is 273.1 ms in one test and 259.9 ms in the other).

OPcache was on before the comparison. It was disabled deliberately for this test.

## 4. Seen on screen (home page, real test site, page cache off)
| Clip | Five loads, in seconds |
| --- | --- |
| 10a, on | 0.501, 0.261, 0.254, 0.301, 0.262 |
| 10c, off | 1.119, 1.007, 1.011, 1.113, 1.028 |
| 10e, on again | 0.531, 0.262, 0.268, 0.293, 0.251 |

| Site Health | PHP 8.2 (clips 01, 02) | PHP 8.4 (clips 08, 09) |
| --- | --- | --- |
| PHP message | "Your site is running on an older version of PHP (8.2.29), which should be updated" | "Your site is running a recommended version of PHP (8.4.28)" |
| Opcode cache | Enabled, 90 MB of 128 MB | Enabled, 86 MB of 128 MB |
| Hit rate | 99.73 % | 95.65 % (soon after a restart) |
| Full? | No | No |
| Interned strings | 100 % of 8 MB | 100 % of 8 MB |
| Memory limit | 256M | 256M |

With OPcache off, Site Health says "Disabled by configuration" (clip 11). Interned strings are full on this site; the effect of that was not measured, so the lesson makes no claim about it.

### Supplemental Capture Log · 29 December 2026

Installed WordPress wp-includes/cron.php, _wp_cron. No jobs were scheduled.
