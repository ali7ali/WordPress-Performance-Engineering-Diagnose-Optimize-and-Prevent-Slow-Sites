# Lesson 15 | A slow cart after an update

**Start with the [incident](exercise.md).** Compare your diagnosis with the [worked answer](report.md) after the exercise. This extension, the bad branches and the extra products were made for teaching. No live store or customer orders were involved.

## Capture Log · Performance Demo · 28–29 December 2026

All times in the comparison table are milliseconds measured in the lab. Edited footage is unsuitable for timing.

### Control the test

- Local PHP 8.2.29, WooCommerce 11.4.1, Hummingbird and Query Monitor active. Anonymous Chrome sessions with a block cart and checkout. Xdebug profiling was off.
- Beanie 43 had the gift tag and Belt 44 did not. One Beanie cost $18.00 and two cost $36.00. The disposable store started with 14 published products. Adding 240 published fixtures hidden from the catalogue brought the total to 254. A hidden product can still be public.

- The visible plugin version does not change. The release file switches between old, update, off, shared and fix. Old and fix take **the identical code path**. Fix is a rollback control. Off skips registration. Shared is the intentional cache bug. Only the local test plugin reads these switches.
- For a real update, compare the actual plugin packages on staging. Hold data, theme, cache state and test inputs constant. Check for database migrations and test the recovery path before rolling back. No third-party plugin is accused by this exercise.

### Which clock are you reading?

Document and POST waits run from requestStart to responseStart, excluding earlier navigation and later downloads. They include transport and server work. The cart action starts at the button click and ends when polling finds the expected footer text. This is a DOM observation, neither paint time nor INP. Resource start is a browser timestamp, not a packet capture. The early LCP samples may change. Do not present them as final vitals.

The recording uses live button clicks. The repeated test seeds the same basket with a session request so it does not time Add to cart. It checks HTTP status and path, item identity, quantity, API items total, final total and offer count. Checkout checks for an attached Beanie line and a visible matching amount. This is a smoke check, not proof of every checkout field, tax, shipping option or payment. No order was placed.

### Diagnose with tracing, decide without it

Catalog | Branch | Calls | IDs inspected | Measured region
---|---|---:|---:|---:
Original | old | 1 | 1 | 0.096
Original | update | 1 | 14 | 12.757
Scaled | old | 1 | 1 | 0.095
Scaled | update | 1 | 254 | 102.635
Scaled | fix | 1 | 1 | 0.112
Scaled repeat | update | 1 | 254 | 135.666

The off control had no wrap metric. Missing instrumentation is not a zero duration. The recorded Chrome takes are separate single requests. The update reported 115.093 ms for 254 inspections and the rollback reported 0.158 ms for one. Chrome displays these at lower precision. Read the wrap metric and the green wait separately. Never label their difference database time. The timer begins after reading the branch and includes the marker check. It excludes response serialization and header creation. Calls and product inspections do not count SQL queries.

The update loads published product objects without a limit and checks the gift tag on each ID. The original deduplicates parent IDs from the basket, checks the same tag, then adds matching quantities. The extra work is inside this region. These probes do not separate object hydration, term lookup and database costs or prove a linear scaling law. The equivalence test is limited to these simple published products. Define behavior for variations, unpublished products, bundles and mixed baskets before reuse.

### Release experiment

Warm each version once. Keep six unchanged observations for noise. Run all six orders twice for twelve interleaved rounds and 36 observations. Fresh contexts, local-only routing, same store. Playwright routing changes browser cache behavior. Server caches can persist. These results do not predict a visitor on a real phone or a production CDN.

Metric | Original median | Update median | Rollback median | Investigate above
---|---:|---:|---:|---:
Home | 14.900 | 15.600 | 19.100 | 54.900
Shop | 9.250 | 8.650 | 9.650 | 49.250
Beanie | 8.700 | 9.300 | 8.600 | 48.700
Cart | 283.050 | 415.800 | 290.300 | 325.508
Checkout | 260.900 | 390.200 | 252.300 | 300.900
Update POST | 305.780 | 396.262 | 288.130 | 351.648
Click to correct DOM | 2026.800 | 2025.400 | 2028.200 | 2330.820

The teaching limit adds the largest of 40 ms, 15% of the original median and twice the baseline median absolute deviation to the original median. MAD is the median distance from the baseline median. These are local triage choices. They do not establish statistical significance or a WordPress VIP target.

Update exceeded original within 12 of 12 rounds for cart and POST wait, 11 of 12 for checkout, and only 4 of 12 for click to DOM. The update gate exited 1 and the rollback gate exited 0. The gate reads already collected logs. It checks rounds, counts and tracing but does not run the tests, verify every baseline invariant or certify shopper isolation. The single phone pass per version is separate. Its DOM intervals were 2025.1, 2040.0 and 2026.9 in old, update and fix order. The video shows Chrome viewport emulation. The measured phone job uses the iPhone 16 preset.

### Why does the total still lag?

Old branch only. Four trials per preference in NRRNNRRN order. Each column is a separate median. The final column takes each observation's difference before computing its median.

Preference | Click to resource start | Click to response end | Click to DOM | Response end to DOM
---|---:|---:|---:|---:
No preference | 416.80 | 784.35 | 2039.30 | 1254.95
Reduced | 416.90 | 568.05 | 582.00 | 16.50

In the installed WooCommerce assets/client/blocks/wc-cart-checkout-base-frontend.js, module 8579 checks useReducedMotion and computes a remaining delay with Math.max(0,2e3-t). Inspect your installed version. The observed gap is consistent with a minimum loading state. Response times varied too. This experiment does not attribute every millisecond to a timer or imply that every cart waits two seconds. Respect the user's preference. Do not change accessibility settings for speed, edit the bundled file or count idle time as CPU work.

### A fast wrong answer blocks release

With A first, A returned 1, 1, 1 instead of 1, 2, 0 across initial, doubled and empty. B returned 1, 1, 1 instead of all zero. Delete only course15_units. With B first all results were zero, including A's eligible units. Delete the key again. On rollback A returned 1, 2, 0 and B returned 0, 0, 0 in both orders. Removing and restoring the product tag in one open session produced 1, 0, 1 on successive API reads. This does not show an already rendered page updating without a request.

This demonstrates a shared transient key error. It does not establish that Redis, persistent object caching or full-page caching caused it. A cached integer zero is a hit. Expiry is no correctness guarantee. Avoid storing a basket-derived answer globally. The rollback computes it from each current basket. No broad flush or global cache exclusion is needed.

### Reproduce and recover

Follow the [local setup and recovery steps](README.md). Two pilot runs were excluded. The first missed a URL with a query string. The second selected a hidden matching price. Match the pathname and use a visible checkout amount. No failed pilot was counted in the comparison.

### Technical references

- [WooCommerce cart extension contract](https://developer.woocommerce.com/docs/apis/store-api/extending-store-api/available-endpoints-to-extend/) and [cart operations](https://developer.woocommerce.com/docs/apis/store-api/resources-endpoints/cart/) explain the extension namespace and write requests.
- [WooCommerce product API](https://developer.woocommerce.com/docs/extensions/core-concepts/wc-get-products/) covers product retrieval. The unlimited branch is deliberate teaching code.
- [WordPress transients](https://developer.wordpress.org/apis/transients/) explains expiration and storage. [REST response filter](https://developer.wordpress.org/reference/hooks/rest_post_dispatch/) documents the reporting hook.
- [Chrome Network](https://developer.chrome.com/docs/devtools/network/reference/) and [emulated preferences](https://developer.chrome.com/docs/devtools/rendering/emulate-css/) explain the diagnostic controls. [Playwright routing](https://playwright.dev/docs/api/class-page#page-route) documents the browser cache caveat.

### Supplemental Capture Log · 29 December 2026

Fresh Chrome sessions using lab-tools/final-motion.mjs. Verified matchMedia false then true. Each update returned 200, quantity 2, units 2, $18.00 to $36.00. No checkout or payment. No new benchmark.
