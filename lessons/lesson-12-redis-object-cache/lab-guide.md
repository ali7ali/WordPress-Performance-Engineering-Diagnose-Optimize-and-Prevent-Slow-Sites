# Lesson 12: lab guide and Capture Log

Start with the [viewer instructions](README.md). The file names in this log identify the tests I ran. The README lists the files included for you to use.

## Set-up
- Site: Shop Copy (`https://shop-copy.local`), PHP 8.2.29, OPcache on, 50,000 made-up orders, WooCommerce 11.4.1, Hummingbird 4.1.0 (page cache on).
- Redis 7.0.15 in Ubuntu 24.04 (WSL2) on the same PC. Only this PC can reach it, 128 MB, nothing saved to disk, no automatic start (`lab-tools\redis-lesson.conf`). It must be started by hand: `wsl -d Ubuntu`, copy the file to `/tmp`, `redis-server /tmp/redis-lesson.conf`.
- Plugin Redis Object Cache 3.1.2 with its own client, Predis 2.4.1.
- **The PHP extension phpredis 6.4.0 doesn't load:** it asks for the function `smart_str_ferealloc`, which PHP 8.2.29 in Local doesn't offer (`lab-tools\dll-imports.py`). The line was taken out again. An older version was not in the approved downloads.
- Way to Redis from Windows: about 0.30 ms per question (middle of 2,000). Inside Linux: 0.09 ms. One small database query: 0.18 ms (middle of 500). So Redis has a small disadvantage here, compared with a server where both run on the same Linux.
- Made up: phone numbers 555-0142 and 555-0178, the page Contact, and the phone line in the products Beanie, Cap and Sunglasses.

## Results without speed numbers
| Part | Test | Result | Clip |
| --- | --- | --- | --- |
| 3 | Site Health, Performance Demo marked `production` | "You should use a persistent object cache". Reason: autoloaded options 108,312 bytes (limit 100,000). The advice comes and goes: after some use the same site had 80,522 bytes and got "not required" | 12 |
| 3 | WPMU DEV help page | On by default on dedicated sites, not on staging | 13 |
| 3 | Kinsta help page | $100 per month per site; generally no help for the load time of static blogs | 14 |
| 4 | Two lines in `wp-config.php`, then the button | Connected, prefix `shop-copy:`, database 1 | 21, 22 |
| 4 | `wp db export` before the change | Success (the file was deleted again after the clip) | 20 |
| 5 | Two visitors with Redis on | Beanie $18.00 and Belt $55.00, each only the own product | 32, 33 |
| 5 | Redis emptied | The cart is still there, same total | 34 |
| 7 | `wp search-replace` on `wp_posts` | Trial: 4 to be made. Real: 4 made, with the reminder to flush the object cache | 51, 52 |
| 7 | After it | Database: 4 times the new number. Page: old number, also after clearing the page cache | 53, 531, 54 |
| 7 | Narrow fix `clear-changed-pages.php` | 4 cleared. Visitors with a cart see the new number, visitors without one still get the old saved page | 55, 551, 56 |
| 7 | Then the page cache | New number everywhere | 57, 58, 59 |
| 7 | Editor trap | The editor shows the old number. One small edit and Save: the old number is back in the database | 5A, 5B |
| 8 | Names in Redis, without an own prefix | Both sites use the same name (Local gave both the same `WP_CACHE_KEY_SALT`). Database numbers were 1 and 2 all the time, so no data was shared | 60 |
| 8 | With an own prefix | `shop-copy:` and `performance-demo:` | 62 |
| 9 | Redis stopped | "Error establishing a Redis connection", status 500, also on the login page. Visitors without a cart still get saved pages (status 200) | 70 |
| 9 | `WP_REDIS_DISABLED` | Shop, cart and login work again with Redis still stopped | 71, 72 |

## Speed, one page at a time (07:20 to 07:25, quiet PC)

Four rounds alternated Redis off and on. The tables give medians, with the lowest and highest values in brackets.

| Page (later visits) | Without Redis | With Redis | Visits each | Queries without / with |
| --- | --- | --- | --- | --- |
| Cart, visitor with a product | 527.5 ms (470-663) | 586.5 ms (536-732) | 40 | - |
| Cart, logged in | 586 ms (516-758) | 629 ms (574-698) | 24 | 85 / 2, database time 22 / 1 ms |
| Shop page, product in the cart | 622.5 ms (563-762) | 681 ms (642-869) | 40 | - |
| Order list | 961 ms (834-1232) | 660.5 ms (594-775) | 24 | 139 / 69, database time 415.5 / 16 ms |
| Order search, second time (07:07) | 3,196 ms (3,132-3,287) | 2,276.5 ms (2,206-2,358) | 4 | 122 / 18, database time 2,560 / 1,690.5 ms |
| Shop page from the page cache | 15.5 ms (10-52) | 15 ms (12-46) | 40 | - |

First visit after switching (4 each, the search 2 each): cart 522.5 / 606.5 ms, order list 4,954.5 / 4,929 ms, order search 6,822.5 / 7,578 ms.

**Why the cart isn't faster:** its database time is only 22 of 586 ms. Redis can save no more than that small part of database work.
**Why it is a little slower here:** one cart page asks Redis about 228 questions (10 pages counted: 920 set, 790 get, 540 mget, 30 others). The way from Windows into Linux costs about 0.2 ms more per question, together about 50 ms. That is a calculation, not a measurement. So the lesson may say "not faster", but not "Redis makes carts slower".

## 50 visitors at the same time (07:31 to 07:43, quiet PC)

The k6 test used a separate cart per visitor. The load rose through 10, 30 and 50 visitors. PHP was restarted before each measured run. The recording used the cart test with additional failure logging.

| Run | Redis | Requests | 95 % faster than | Middle | Failed | Own product |
| --- | --- | --- | --- | --- | --- | --- |
| 1 | off | 352 | 15.24 s | 8.99 s | 0 | 100 % |
| 2 | on | 295 | 19.06 s | 10.02 s | 0 | 100 % |
| 3 | on | 319 | 17.67 s | 10.24 s | 0 | 100 % |
| 4 | off | 350 | 15.29 s | 9.09 s | 0 | 100 % |
| Clip 31 | off | 354 | 15.64 s | 8.71 s | 0 | 100 % |
| Clip 311 | on | 319 | 17.14 s | 10.17 s | 0 | 100 % |

Redis doesn't fix the crowded cart on this shop. The loss with Redis fits the longer way into Linux (see above), so it says nothing about a normal server.

## Numbers seen in the clips (Query Monitor, one visit each)
| Clip | Page | Redis | Time | Queries | Database time |
| --- | --- | --- | --- | --- | --- |
| 10 / 11 | Cart, one Beanie | off / on | 0.64 / 0.72 s | 85 / 2 | 0.02 / 0.00 s |
| 40 / 41 | Shop, one product in the cart | off / on | 0.77 / 0.89 s | 89 / 1 | 0.03 / 0.00 s |
| 42 / 43 | Order list | off / on | 0.90 / 0.71 s | 139 / 69 | 0.38 / 0.02 s |
| 44 / 45 | Order search | off / on | 2.80 / 2.31 s | 122 / 18 | 2.31 / 1.77 s |
| 46 | Cart, panel Object Cache | on | - | hit ratio 92.6 % | 3,406 hits, 271 misses |

Hits and misses also count answers that WordPress still had from the same page, not only answers from Redis (`object-cache.php` of the plugin).

The clips show one visit each. The table "one page at a time" has the reliable values; the lesson compares those.

## Excluded runs

The early runs used a busy PC or inconsistent PHP restart conditions. The first cart recordings also differed in cart contents. The final comparison used matching carts.

### Supplemental Capture Log · 29 December 2026

Lesson 12 lab-tools/cart-loadtest-log.js. Source inspection, not a new Redis run.
