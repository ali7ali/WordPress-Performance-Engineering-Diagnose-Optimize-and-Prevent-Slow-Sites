# Lesson 6 — Local Measurement Lab Guide (v4)

Start with the [viewer instructions](README.md). The file names in this log identify the tests I ran. The README lists the files included for you to use.

Every number in Lesson 6 comes from this lab: the local Performance Demo site, 24 December 2026.

> **The one rule of this lab:** a number is used only if it was measured here. If you run the lab again, use your own numbers.

## 1. What the lab proves
Keep only the plugins you need. Then find out what each one costs, because one heavy plugin can still slow down a site with a short list.

## 2. The site
The same PC and site as Lessons 3 to 5: Intel Core i7-10750H, 32 GB RAM, Windows 11 Pro, PHP 8.2.29, 2 PHP workers, nginx, MySQL 8.0.35, WordPress 7.2, WooCommerce 11.4.1, Query Monitor 4.0.6. No persistent object cache.

1. Back up the disposable site before changing anything.
2. Hummingbird off, so a stored page can't hide the work.
3. Ten small plugins from WordPress.org: Classic Editor 1.7.0, Classic Widgets 0.3, Easy Table of Contents 2.0.91, Hello Dolly 1.7.2, Regenerate Thumbnails 3.1.6, Safe SVG 2.5.2, User Switching 1.13.1, WordPress Importer 0.9.7, WP Crontrol 2.0.2, Yoast Duplicate Post 4.7.
4. Demo plugin **Store Finder** (`store-finder-versions/`), its file with 30,000 made-up pick-up points (3.0 MB), and the page `/pick-up-points/`.
5. Child theme **Ipsum Child** (`ipsum-child-versions/`) and the page `/shop-tour/` with a short video.
6. A test article, `/how-to-choose-a-bike/`, with headings, so Easy Table of Contents has something to do.
7. `wp-content\db.php`, one line that loads Query Monitor's own file (as in Lesson 5).

**These are chosen examples.** The ten were picked because they are small, single-job plugins. Store Finder and Ipsum Child were built with a mistake on purpose.

## 3. How it was measured
- **Page time (the ones to use):** `lab-tools\steady-times.mjs`. A logged-out visitor, time to first byte, 56 loads per version in 4 blocks that take turns, 5 warm-up loads after each change, median.
- **Queries and memory:** Query Monitor, logged in, 10 loads, median of loads 3 to 10 (`facts.mjs`). Its page times jump too much to compare and are not used for speed claims.
- **Files:** the CSS and JavaScript files Chrome downloads for a logged-out visitor, with their size over the network.

## 4. Capture Log (24 December 2026)

### Test 1 — the bike article: ten small or one heavy
| | No extra plugins | Ten small plugins | WooCommerce only |
| --- | --- | --- | --- |
| Page time, median of 56 | 117.7 ms (middle half 107–133) | 123.4 ms (103–137) | 218.2 ms (195–263) |
| Queries | 31 | 33 | 64 |
| Memory | 6.26 MB | 6.73 MB | 13.8 MB |
| CSS + JavaScript files | 1 + 5 | 2 + 11 | 9 + 19 |
| Their size | 28.8 KB | 72.9 KB | 133.8 KB |

**Honest result:** the ten small plugins make no clear difference to the page time here (the times overlap). They still use a little more of everything. WooCommerce adds about 100 ms. It is one plugin and it does far more work. All 7 extra files of the ten come from Easy Table of Contents or are the jQuery files it asks for.

### Test 1b — the short list (Easy Table of Contents, Safe SVG, Yoast Duplicate Post)
| | None | Three | Ten |
| --- | --- | --- | --- |
| Page time, median of 56 | 117.2 ms (102–129) | 128.2 ms (107–142) | 133.1 ms (113–143) |
| Memory | 6.26 MB | 6.56 MB | 6.73 MB |

**Honest result:** switching off seven saves about 0.17 MB of memory per page. The page times overlap: no clear speed gain. The reason to remove them is fewer things to run, update and check.

### Test 2 — Store Finder
| | Off | With the mistake | Fixed |
| --- | --- | --- | --- |
| Bike article, page time, median of 56 | 103.8 ms (97–122) | 300.1 ms (258–367) | 125.5 ms (111–144) |
| Bike article, memory | 6.26 MB | 27.87 MB | 6.24 MB |
| Bike article, queries from the plugin | – | 0 | 0 |
| Pick-up Points page, page time, median of 56 (run 2) | – | 268.3 ms (252–282) | 254.1 ms (240–277) |
| Pick-up Points page, memory | – | 27.87 MB | 29.41 MB |

**Honest result:** the article is clearly faster (about 175 ms). The Pick-up Points page still does the slow work; there is no clear gain there. Saving the sorted list (caching, Lesson 4) would be the next step and was not tested.

### Test 3 — the child theme
| | Parent theme | With the mistake | Fixed |
| --- | --- | --- | --- |
| Bike article, page time, median of 56 (run 2) | 116.8 ms (105–128) | 119.4 ms (106–131) | 119.9 ms (109–135) |
| Bike article, CSS + JavaScript files | 1 + 5 | 3 + 10 | 1 + 5 |
| Their size | 28.8 KB | 108.9 KB | 28.8 KB |
| Shop Tour page, files | 1 + 4 | 3 + 9 | 3 + 9 |

**Honest result:** no change in page time on the server. The mistake makes the browser download 7 more files, 80 KB, on a page without a video.

### Supplemental Capture Log · 29 December 2026

Installed WordPress wp-admin/includes/plugin.php, deactivate_plugins. Source inspection only.
