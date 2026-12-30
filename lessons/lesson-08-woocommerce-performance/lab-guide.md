# Lesson 8: lab guide and Capture Log

Start with the [viewer instructions](README.md). The file names in this log identify the tests I ran. The README lists the files included for you to use.

**The rule:** a number is used only if it was measured here. If you do this on your own store, use your own numbers.

## 1. The site
The same PC and site as Lessons 3 to 7: Windows 11 Pro, PHP 8.2.29, nginx, MySQL 8.0.35, WordPress 7.2, WooCommerce 11.4.1, Hummingbird 4.1.0, block theme Ipsum. No payment method is switched on, so an order can't be finished here.

1. Back up the local copy.
2. The small plugin **Store Files on Store Pages** (`store-files/store-files.php`).
3. One product in the cart of test visitors. No order, no saved setting, no download.

## 2. The small plugin
It works only on single blog posts. If the post shows a WooCommerce block or a product or cart shortcode, it changes nothing.
On other posts it removes WooCommerce's four general style files and two scripts. Files that only those scripts needed (blockUI, js-cookie, jQuery and jQuery Migrate) then don't load either.
It keeps the files of the header cart and account icon, and the two scripts that record where a sale came from.

## 3. How it was measured
- `lab-tools\measure.mjs`: real Chrome, the blog post `/hello-world/`, a first visit with nothing in the browser cache.
- The page came from Hummingbird's page cache in both versions, so the test compares only the files.
- 12 loads for each version and screen, in turns. Middle value, with the lowest and highest.
- The same limits as Lesson 7. Phone: 562.5 ms delay, 1,474.56 Kbps, processor 4 times slower. Desktop: 40 ms, 10,240 Kbps.
- 2 loads hung for 20 seconds (one before, one after, both desktop) and were done again. They are listed under `failed` in `post-full.json`. The cause is not known.

## 4. Capture Log

**The blog post** (`post-full.json`)

| | Before | After |
| --- | --- | --- |
| Style and script files | 28 | 18 |
| Their size | 131.2 KB | 67.4 KB |
| Phone: LCP | 2,472 ms (2,412–2,580) | 2,018 ms (1,928–2,084) |
| Phone: first text or picture (FCP) | 2,296 ms (2,252–2,400) | 1,856 ms (1,780–1,920) |
| Desktop: LCP | 452 ms (408–460) | 362 ms (316–388) |
| Desktop: FCP | 346 ms (308–356) | 276 ms (248–288) |

- The slowest load after the change was faster than the fastest load before it, on both screens.
- LCP is about 0.45 s earlier on the phone and about 0.09 s on the desktop. The desktop page was already fast.
- This page is short, with little on it. Another theme or page will give other numbers.

**What stayed the same** (`files-check.json`, plugin off and on): home page 26 files, shop 36, account 29, cart 123, checkout 119. The header cart showed 1 product and opened the same way. The cookies that record the source of a sale were still set. No errors.

**The cart rule in the page cache**

| Visitor | Last line of the blog post's source |
| --- | --- |
| Empty cart | Hummingbird's note: the saved page |
| One product in the cart | `</html>`, no note: WordPress built the page |

Hummingbird has `wp_woocommerce_session_` under Caching > Exclude cookies already.

**Other things read on screen**
- Checkout: 124 requests, 0 of them from another website.
- Scheduled Actions: 14 pending.
- `robots.txt`: two lines ask bots not to open add-to-cart links.
- WooCommerce > Status: every table uses InnoDB (53 of 53 checked in the database).
- Hostinger's plan page on 25 Dec 2026 (Web Single, Web Premium, Unlimited): CPU cores 1, 1, 2; RAM 1, 2, 3 GB; PHP workers 20, 40, 60. These can change.

**About the request counts in Chrome:** the Network panel counts everything (36 before, 26 after): also the page, fonts, pictures, the cart request and the site icon. The recorder stops the site icon request, but Chrome still counts it. The table above counts only styles and scripts.

### Supplemental Capture Log · 29 December 2026

Lesson 8 demo/store-files/store-files.php. Source inspection. No payment or template regression test was run.
