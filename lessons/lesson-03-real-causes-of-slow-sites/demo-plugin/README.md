# Reproduce the Lesson 3 lab

In Lesson 3 one WordPress page is made slow on purpose, and Query Monitor names the cause. Then a second page is slow for the opposite reason, and only the browser's DevTools can see it. These files let you repeat both on your own local site.

**Local teaching lab only. Never install `slow-cause.php` on a live site.**

## What you need

- **Local** (LocalWP) with one WordPress site. The lesson used a site at `performance-demo.local`.
- **Query Monitor**, installed from inside WordPress (Plugins → Add New Plugin).
- **Google Chrome** (DevTools, Network tab).
- From this folder:
  - `slow-cause.php`: the demo plugin. It makes one outside request on every front-end page.
  - `slow-endpoint/index.php`: a tiny stand-in for a slow outside service. It waits 1 second, then answers `ok`.
  - [Diagnostic worksheet](../resources/slow-site-diagnostic-worksheet.pdf) from the lesson.
- One large photo (a phone photo of 4 MB or more works).

## Setup (5 minutes)

1. **Plugin:** in Local, right-click the site → **Reveal in Explorer** → `app\public\wp-content\plugins\` → make a folder `slow-cause` → put `slow-cause.php` inside. Leave it **inactive**.
2. **Slow endpoint:** in Local, right-click the site → **Open site shell**. Go to this folder and run:
   ```
   php -S 127.0.0.1:18930 -t slow-endpoint
   ```
   Keep that window open. Check `http://127.0.0.1:18930/` in your browser: it shows `ok` after about one second.
3. **Point the plugin at it:** add this line to `wp-config.php`, above the "stop editing" comment:
   ```php
   define( 'SLOW_CAUSE_ENDPOINT', 'http://127.0.0.1:18930/' );
   ```
   Why plain `http` and a separate little server? WordPress rejects Local's self-signed `https` certificate when it calls itself, so the request would fail at once and nothing would slow down. And Local gives a site only two PHP workers, so a slow file inside the same site makes the timings messy.
4. **Image page:** upload your large photo, make a page called `Heavy Image Test`, and add the photo using its **original** file address (the one without `-scaled` in the name).
5. **DevTools settings for every load:** Network tab → tick **Disable cache**. To see the image cost on a local site, add a custom network limit (the lesson used 10 Mbps down, 5 Mbps up, 40 ms delay) and select it.

## Run the four checks

| Check | What to do | Where to look |
| --- | --- | --- |
| A. Baseline | Plugin off. Load the home page logged in. | Query Monitor → Overview and HTTP API Calls. DevTools → first row → Timing. |
| B. Server-slow | Activate **Slow Cause**. Load the same page. | Query Monitor → **HTTP API Calls** shows one row and the caller `slow_cause_make_remote_call()`. DevTools Timing: "Waiting for server response" grows by about one second. |
| B4. Undo | Deactivate the plugin. Load again. | The first byte returns to the baseline. |
| C. Browser-slow | Plugin off. Load the Heavy Image Test page. | DevTools: the first byte is normal, the photo takes most of the load. Query Monitor sees nothing wrong. |

Load each page several times and use a middle value, not the first load.

## How to read the results

- **"Waiting for server response"** (DevTools → Timing) is one trip over the network plus the server's own work. DNS lookup and the connection have their own lines in the same tab, and a redirect can add time before it.
- **Page Generation Time** (Query Monitor) is how long WordPress took to build the page.
- **HTTP API Calls** (Query Monitor) lists every outside request WordPress made, how long it took, and which function made it. Query Monitor also marks the lab call "Request to a non-HTTPS URL". That is expected here, because the endpoint is local and plain `http` on purpose.

## What you should see

The lesson's own numbers (median of 8 loads; six-core Intel laptop, 32 GB, PHP 8.2, 10 Mbps limit):

| Check | First byte | Page build (Query Monitor) | Outside calls | Full load |
| --- | --- | --- | --- | --- |
| A. Baseline | 186 ms | 114 ms | None | 0.76 s |
| B. Server-slow | 1,207 ms | 1,144 ms | 1 call, 1,014 ms | 1.80 s |
| B4. Undo | 177 ms | 120 ms | None | 0.75 s |
| C. Browser-slow (7.42 MB photo) | 185 ms | 134 ms | None | 7.20 s |

Your numbers will differ. The shape should not: in B the first byte grows by about the endpoint's delay, and the HTTP API Calls panel names the plugin. In C the first byte stays normal while the full load grows.

License: CC BY 4.0. Author: Ali Ali.
