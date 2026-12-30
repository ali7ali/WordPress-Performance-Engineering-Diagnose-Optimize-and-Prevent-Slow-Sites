# Lesson 5 — Local Measurement Lab Guide (v4)

Start with the [viewer instructions](README.md). The file names in this log identify the tests I ran. The README lists the files included for you to use.

Every number in Lesson 5 comes from this lab: the local `perf-demo` site, 24 December 2026.

> **The one rule of this lab:** a number is used only if it was measured here. If you run the lab again, use your own numbers.

## 1. What the lab proves

> **The number of queries does not tell you the cost. Find which query costs, and why.**

| Test | The mistake | The fix |
| --- | --- | --- |
| **1. Many small queries** | A copied "speed tip" turns off the metadata cache, so a loop asks the database once per article | One line: `update_meta_cache()` before the loop |
| **2. One slow query** | The list is filtered by `meta_key` + `meta_value` | Filter by a taxonomy term |
| **3. Data nobody uses** | A 2.7 MB option loads on every page | Find it, check who reads it, turn autoload off |

## 2. The site

Local site **Performance Demo** (`https://performance-demo.local`), the same PC and site as Lessons 3 and 4:
Intel Core i7-10750H, 32 GB RAM, Windows 11 Pro, PHP 8.2.29, 2 PHP workers, nginx, MySQL 8.0.35 (32 MB buffer pool), WordPress 7.2, WooCommerce 11.4.1, Query Monitor 4.0.6. No Redis or other persistent object cache.

1. Back up the disposable site before changing anything.
2. Hummingbird off, so a stored page can't hide the database work.
3. My local dataset contained 10,000 test articles, each with 4 metadata rows (40,000 rows). 200 are "expert", 5,000 "beginner", 4,800 "intermediate". Each level is saved twice: as metadata and as a taxonomy term.
4. The demo plugin **Reading List** (`plugin-versions\1-original.php`) and two pages: `/newest-articles/` and `/expert-articles/`.
5. The default post "Hello world!" was given an old date, so it isn't in the newest 20.
6. `wp-content\db.php`: one line that loads Query Monitor's own `db.php`. Query Monitor normally makes a link to it, but Windows didn't allow that. Without it, Query Monitor can't show the component or the number of rows.

## 3. Test 1 — many small queries

1. Open **Newest Articles** logged in. Query Monitor → **Database Queries** → component **reading-list**, caller **update_meta_cache()**.
2. Twenty queries, the same except for the article number. The call stack names `reading_list_minutes()`.
3. Add `update_meta_cache( 'post', wp_list_pluck( $posts, 'ID' ) );` before the loop. Reload: one query, 80 rows.

**The simpler fix:** delete the "speed tip" line (`'update_post_meta_cache' => false`). WordPress then fetches the metadata together by itself (`plugin-versions\2b-tip-removed.php`, measured: no extra queries from the loop).

## 4. Test 2 — one slow query

In the following commands, replace `EXAMPLES` with the full path to `sql-and-scripts` and quote paths that contain spaces. Use a local test database. The input redirection examples use a Bash shell.

1. Open **Expert Articles**. In Query Monitor, look at the time of the `WP_Query->get_posts()` query.
2. Copy the query into a file with `EXPLAIN` in front, and run it in Local's site shell: `wp db query --vertical < EXAMPLES/slow-list.sql`.
3. `EXPLAIN ANALYZE` really runs the query and shows the real row counts: `wp db query --raw < EXAMPLES/slow-list-real.sql`.
4. Change the filter to `tax_query` (`plugin-versions\3-taxonomy-filter.php`) and run both again (`fixed-list.sql`, `fixed-list-real.sql`).

**Why:** `wp_postmeta` has an index on `meta_key`, but not on `meta_value`. MySQL finds every "level" row and then checks each one. `wp_term_relationships` has an index on the term, so MySQL goes straight to the 200 expert articles.

**On a real site** the articles need the term first. In this lab the seed script had already added it.

**On Windows:** `wp db query` in this lab needed `--defaults`, so that it reads Local's database port. The lab's shell adds it by itself.

## 5. Test 3 — autoloaded options

An **option** is a setting saved in the `wp_options` table. An **autoloaded** option is fetched on every page load, before WordPress knows if the page needs it.

Back up the site first. This demo replaces the `reading_list_import_log` option. Use a disposable site with no existing option of that name.

1. `wp eval-file EXAMPLES/add-log.php`: the script saves a 2.7 MB log and lets WordPress decide. WordPress marks it `auto-off`, because it is over 150,000 bytes.
2. `wp eval-file EXAMPLES/add-log.php ask`: the script asks for autoload. WordPress obeys and marks it `on`.
3. Find the largest: `wp db query --table < EXAMPLES/largest-options.sql`. The four values `yes`, `on`, `auto` and `auto-on` all mean "autoloaded". (`wp option list --autoload=on` misses the ones marked `auto`.)
4. **Before turning one off, ask:** Who made it? Who reads it? Is it needed on most pages?
   - `findstr /s /n reading_list_import_log wp-content\plugins\*.php` shows who reads it. Here it is only the **Tools → Import Log** screen.
   - Leave WordPress's own options alone (`rewrite_rules`, `wp_user_roles`, `cron`).
   - `wphb_settings` belongs to Hummingbird, which is installed but switched off. It is small, so leave it.
5. `wp option set-autoload reading_list_import_log off`. Nothing is deleted. `on` puts it back.
6. Check the screen that uses it still works.

## 6. How the times were taken

- **Query counts, rows and plans:** `lab-tools\probe.php`, once per plugin version.
- **Page times (the ones to use):** `lab-tools\steady-times.mjs`. A logged-out visitor, time to first byte, 56 loads per version in 8 blocks that take turns (before, after, after, before, …), 4 warm-up loads after each change, median.
- **Older page times:** `page-times.mjs` and `option-page-times.mjs`, 10 loads per version, logged in. They move too much from run to run to prove a small difference. They are kept, but not used for speed claims.

## 7. Capture Log (24 December 2026)

### Test 1 — Newest Articles

| | Before | After |
| --- | --- | --- |
| Queries for the reading times (20 articles) | 20 | 1 |
| The same with 5 / 50 articles | 5 / 50 | 1 / 1 |
| Queries on the whole page (without `db.php`) | 81 | 62 |
| Page time, median of 56 | 204.4 ms (middle half 190–214) | 197.7 ms (middle half 181–212) |

**Honest result:** 19 fewer queries, but the page times overlap. No clear speed gain on this PC.

### Test 2 — Expert Articles (same 20 articles both times)

| | Metadata filter | Taxonomy filter |
| --- | --- | --- |
| Rows MySQL expects to read (`EXPLAIN`) | 17,770 | 200 |
| Rows it really read (`EXPLAIN ANALYZE`) | 10,000 | 200 |
| The query alone, median, terminal | 14.96 ms | 1.17 ms |
| Queries on the whole page (without `db.php`) | 62 | 64 |
| Page time, median of 56 | 187.4 ms (middle half 180–202) | 166.8 ms (middle half 163–178) |

**Honest result:** two **more** queries, and the page is faster: 20.6 ms, in every pair of blocks.

### Test 3 — the option `reading_list_import_log` (2,707,794 bytes)

| | Autoload on | Autoload off |
| --- | --- | --- |
| Autoloaded options | 306 | 305 |
| Their total size | 2,802,684 bytes | 94,890 bytes |
| Site Health | Critical, "3 MB" | Good, "93 KB" |
| Time to load all autoloaded options | 4.13 ms | 1.19 ms |
| Page memory (Query Monitor) | 17.19 MB | 13.15 MB |
| Queries to read the log by name | 0 | 1 |
| Page time, median of 56 | 182.1 ms (middle half 171–204) | 178.8 ms (middle half 168–193) |

**Honest result:** every page uses about 4 MB less memory, and loading the options is about 3 ms faster. The page times overlap, so there is no clear page speed gain on this PC.

### Largest autoloaded options

| Option | Autoload | Bytes |
| --- | --- | --- |
| reading_list_import_log | on | 2,707,794 |
| _transient_wp_styles_for_blocks | on | 27,471 |
| _transient_wp_core_block_css_files | on | 24,384 |
| rewrite_rules | on | 18,675 |
| wp_user_roles | on | 7,811 |
| wphb_settings | auto | 7,212 |
| cron | on | 3,329 |
| widget_block | auto | 890 |
| woocommerce_paypal_settings | on | 874 |
| _transient_wc_attribute_taxonomies | on | 464 |

## Query counts in the video

With Query Monitor’s `db.php` in place, the recorded whole-page counts were 82, 63, 63 and 65. Each was one higher than in the earlier runs. Repeating the tests after moving the default post out of the list gave the same counts. The recorded query plans showed the same row counts as the table.

### Supplemental Capture Log · 29 December 2026

Installed WordPress wp-includes/option.php, wp_load_alloptions. No cache-hit ratio or query timing inferred.
