# Lesson 14 · Find expensive work in a WordPress request

A shop needs a list of pickup locations. The training plugin reads synthetic locations when a shortcode renders. Keep the same first page, in the same order, even after an import. Decide what you would ship.

## Reproduce the investigation

Use an isolated local copy. These lab scripts target Performance Demo only. Never install the training plugin on a public site. The JSON files contain public, invented addresses. The lab uses a writable plugin directory and a file switch to compare implementations. For deployment, use an approved writable data store, a versioned import and a controlled switch to the validated version. Never rely on writing into deployed plugin code. Keep the last known good version until the new one passes checks.

1. Back up the database, plugin inventory, affected files and PHP settings. Copy [course-pickup](course-pickup/) into `wp-content/plugins/` and activate it. On the local test site make a page at `/pickup-list/` with the shortcode `[store_finder]` and a matching page at `/pickup-control/` without it. Start with A in `variant.txt`. The fixture adapts Lesson 6. It uses a named comparison function so it can be identified in a profile. Inspect [the plugin](course-pickup/finder.php) and [the importer](lab-tools/import.php). All versions use the same city-plus-street comparison and HTML escaping. The inherited sort is a byte comparison of concatenated strings. It is not a locale-aware address sort.
2. Compare /pickup-list/ with /pickup-control/. Look at the document in Network. Separately inspect Query Monitor when signed in. Identify what the database and HTTP panels explain. Leave page caching off while measuring PHP.
3. With the official profile package available, run the following in the site's shell. Save the output for each page separately.

```sh
wp profile stage --url=https://performance-demo.local/pickup-list/
wp profile stage --url=https://performance-demo.local/pickup-control/
wp profile stage template --url=https://performance-demo.local/pickup-list/ --spotlight
wp profile hook wp_head --url=https://performance-demo.local/pickup-list/
wp profile hook the_content --url=https://performance-demo.local/pickup-list/
```

4. On this copy only, set Xdebug mode to profile, start_with_request to trigger, and output_dir to a private folder outside the web root. Restart only this site. Confirm ordinary requests create no profile. Load /pickup-list/?XDEBUG_TRIGGER=lesson14 once. Match the response filename to the file on disk. A separate request creates a separate profile. Never share raw profiles or login data.
5. Inspect the caller, self cost, inclusive cost and call count. Self excludes recorded child calls. Inclusive includes them. Avoid adding overlapping costs or assigning every usort call to Store Finder. In Webgrind, expand `prepare` and check which calls belong to it.
6. Compare sorting at render (A), sorting during import while reading the full ordered file (B), and generating just the first page at import (C). Disable profiling for browser measurements. Reuse the same URL and change one version at a time. Check all rows and their order, then exercise a changed source and a rejected import. Use `php -n lab-tools/import.php ordered` for B and `php -n lab-tools/import.php first` for C after adapting the local path. Check that each import succeeded before switching `variant.txt`.
7. Restore the original PHP template and configuration, plugins, files and database after the recording check. On a staging deployment with page caching, warm the page before another import, purge affected URLs and compare anonymous cached and origin responses. This extra layer was outside the origin timing runs.

## Capture Log · Performance Demo · 27–28 December 2026

### Browser experiment

Seven warm-up requests preceded 12 interleaved blocks. Each block contained all four variants. No measured outlier was removed. The browser samples had 0.1 ms resolution before taking the median.

Chrome, logged out, HTTPS, browser cache disabled, service workers blocked, document requests only. The test blocked subresources and read the Navigation Timing difference responseStart minus requestStart. This interval excludes earlier navigation work. It measures neither total page load nor rendering. Hummingbird was deactivated. The Query Monitor plugin remained installed and active. No signed-in toolbar was used in the timing runs. Web Xdebug mode was off. All timed responses were HTTP 200 with distinct PHP request IDs. The training set contains 30,000 records. The list displays 12.

| Document | Samples | Median ms | Min ms | Max ms |
| --- | ---: | ---: | ---: | ---: |
| Control without shortcode | 12 | 200.25 | 151.5 | 276.1 |
| A · Sort on load | 12 | 381.50 | 305.2 | 476.1 |
| B · Pre-sorted full file | 12 | 256.40 | 202.7 | 1846.7 |
| C · First page only | 12 | 208.25 | 161.9 | 265.1 |

C beat A in all 12 matched blocks. B beat A in 11 and C beat B in 10. B had a large unexplained delay. All 36 list responses matched in order. The control uses a different URL and establishes scope only. Generated JSON is re-encoded during import. A versus B tests the whole change, without isolating the exact time spent inside usort.

### Diagnostic evidence

- Query Monitor showed 0.8817 seconds generation, 57 queries taking 0.0187 seconds and no HTTP API calls on that logged-in request. This does not rule out other I/O.
- The full A profile counted 131 usort calls across PHP. Only one came directly from prepare. B and C had no such direct sort and no pickup comparison calls. A's prepare recorded 10,170.40 ms self and 11,616.03 ms inclusive. The profile does not establish why its self cost was so high. Never subtract these values from ordinary request timings or promise equivalent savings. Profiled values in the viewer are converted from 10 ns units and displayed to two decimal places.

The trace showed one preparation for a single shortcode and two for a duplicate, with 459,067 and 918,134 comparisons respectively. The control had no pickup preparation. A stale file showed the old first address. Rebuilding restored the expected order. An import missing a city was rejected and the last good list remained visible.

## Decision exercise

Which variant would you ship if visitors can filter by distance? What happens if an import fails or a cached response survives the update? Submit the URL, logged-in state, version, observed call path, repeated timing evidence, output checks and rollback. If the code belongs to a vendor, send a minimal reproduction and sanitized findings. Keep their plugin unchanged.

**Answer key.** For a fixed list, C is a candidate only after automating rebuilds, validating the new version and verifying purge and rollback. A single precomputed list would give the wrong result for a personal distance sort. Keep a queryable source for filtering or pagination. Remove an accidental duplicate block and recheck both layouts. If both lists are required, test request-local reuse with matching inputs before promising any improvement. Revert to the previous validated version on failure and flag the outdated source to the operator.

[WP-CLI stages](https://developer.wordpress.org/cli/commands/profile/stage/) · [Hook reports](https://developer.wordpress.org/cli/commands/profile/hook/) · [Xdebug profiler](https://xdebug.org/docs/profiler) · [WordPress escaping](https://developer.wordpress.org/apis/security/escaping/)

## Debugger observations

Performance Demo was running with course-pickup on variant A and Hummingbird off. The isolated Chrome profile showed a certificate warning for HTTPS, so this local-only anonymous exercise used http://performance-demo.local/pickup-list/ and http://performance-demo.local/local-xdebuginfo.php on the same PC. No login or trust override was used in Chrome. The prior HTTPS profiler capture is a separate exercise.

- Chrome showed Step Debugger enabled, Profiler disabled and client port 9003. The existing PHP Debug launch configuration specified 127.0.0.1 and port 9003. VS Code accepted the actual connection.
- Session 1 stopped in prepare() at finder.php line 27 with $points showing array(30000) and version A. Selecting show() showed the caller at line 34. F10 reached array_slice on line 29, then F5 let Chrome render.
- Session 3 stopped at line 35 immediately after prepare() returned. $points showed array(12). Element 0 had city Ashford and street Baker Street 1. The resumed browser displayed the same values first. This check does not verify every address. See the earlier automated order checks for that evidence.
- The listener stopped and the breakpoint was removed. Local restarted with Xdebug off. Refreshed Details showed Step Debugger and Profiler disabled. No listening socket remained on 9003 or 8091. The PHP template hash matched the original backup. No paused duration was used for performance claims.

## Profile and import checks

- Local and native editor capture shows the Off branch changed to profile, trigger, a private output directory, cachegrind.out.%p.%u and uncompressed output. Site and browser show restart and PHP Profiler enabled with Step Debugger disabled.
- Network A and Webgrind A match cachegrind.out.85040.1798421454.407441. The raw header identifies Xdebug 3.2.1, PHP 8.2.29, time units of 10 ns and memory in bytes. In the recorded percent view prepare ran once, 80.03% self and 90.55% inclusive. compare ran 459,067 times. The expanded row shows usort at line 27 and json_decode at line 22. Do not assign the unexplained self cost to sorting.
- Network C and Webgrind C match cachegrind.out.39888.1798421545.208492. prepare ran once, 0.00% self at display precision and 0.04% inclusive. These percentages have different denominators. Timing A 349.94 ms and Timing C 284.06 ms are separate ordinary document waits. One observation each.
- The local viewer used Webgrind 1.9.4 on 127.0.0.1 port 8091.
- Rebuild reported 173.484 ms on this run. Generated first.json matched the earlier file byte for byte. Two ordinary HTTP requests returned distinct IDs and matching markup for all 12 entries. [Comparison](full/compare.ps1) restored A. This does not test later invalidation.
In the expanded prepare row, Total Call Cost shows 10.28% for php::usort at line 27, 0.22% for php::json_decode at line 22 and 0.01% for php::file_get_contents on the same line. The parent self cost of 80.03% remains unresolved at statement level. The recording cannot establish how much of that is instrumentation overhead.

### Supplemental Capture Log · 29 December 2026

Isolated CLI replay in this folder. Copy of lab-tools/import.php with only the directory set to __DIR__. Initial record Ashford, update Dover, rejected missing city. Last good file still Dover. One synthetic record. No live import.
