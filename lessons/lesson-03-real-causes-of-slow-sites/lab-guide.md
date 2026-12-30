# Lesson 3 lab guide

[Follow the local setup and measurement steps](demo-plugin/README.md). The Capture Log below records the original tests. Names of captures and scripts identify the source of each measurement. The raw recordings and production tools stay private.

## 0. What you are proving and why it matters

The whole lesson rests on one claim:

> **"Slow" is a symptom, not a diagnosis. The cause lives in a specific layer, and you can find it with evidence instead of changing things at random.**

You prove it by taking one normal local page, **adding one real problem**, and watching the right tool name the exact layer and the exact part of the code. Then you show a _second_ page that is "slow" for the opposite reason, so the same word points at a different layer and a different tool.

| Page under test | What you change | What it proves | The tool that names it |
| --- | --- | --- | --- |
| The home page — **baseline** | Nothing yet | This is "normal" for this machine | Query Monitor + DevTools |
| The same page — **server-slow** | Activate the `slow-cause` plugin (one blocking outside call) | Slow first byte → a **server-side** cause, named to one function | Query Monitor → **HTTP API Calls** |
| A **browser-slow** page | Add one oversized image | First byte is fine, the page still loads slowly → a **browser-side** cause | DevTools → **Network** |

> **Said in the video:** "I am adding these problems on purpose, one at a time, so you can see the tool point straight at the cause."

---

## 1. Software checklist

| Tool | Version used in this lab | Purpose |
| --- | --- | --- |
| **Local** (LocalWP) | 9.2.9 | Runs the local WordPress site |
| **WordPress** | 7.2 | The site under test (default theme) |
| **PHP / web server / database** | PHP 8.2.29, nginx 1.26.1, MySQL 8.0.35 | Local's site settings |
| **Query Monitor** | 4.0.6 | Page generation time, query count, and the **HTTP API Calls** panel |
| **Google Chrome** | 159.0.8154.108 | DevTools **Network** tab (first byte + file list) |
| **`slow-cause` plugin** | 1.0 (`demo-plugin/slow-cause.php`) | Adds one real server-side cause you can switch on and off |
| **Slow endpoint** | this folder: `demo-plugin/slow-endpoint/index.php` | A stand-in for a slow outside service. It waits 1 second. |

---

## 2. The demo site

The Lesson 2 `perf-demo` site was no longer on this PC, so a fresh one was made in Local with the same name and address:

- **Site name:** Performance Demo · **Domain:** `performance-demo.local` · **Folder:** `lab-sites\perf-demo\` (in the `WordPress Performance Course` folder)
- **Address used for every capture:** `http://performance-demo.local/` (plain `http`)
- Use your own local administrator account to view Query Monitor. Keep your login private.

> **About HTTPS.** Chrome can trust Local's certificate (Local → site → SSL → Trust). That only helps the browser. WordPress itself checks certificates against its own list, so it still rejects Local's self-signed certificate when it calls an `https://…local` address. We checked: the call fails in 0.25 seconds with `cURL error 60: SSL certificate problem: self-signed certificate`. That is why the slow endpoint below uses plain `http`.

---

## 3. Install Query Monitor

1. **WP Admin → Plugins → Add New Plugin** → search **Query Monitor** → **Install Now** → **Activate**.
2. Stay **logged in as admin** for the Query Monitor captures.
3. Open the home page. Query Monitor's readout sits in the top admin bar (for example `0.10s 5.7MB 0.01s 24Q`). Click it to open the panel. You use two areas:
   - **Overview:** Page Generation Time, Peak Memory, Database Queries, HTTP API Calls.
   - **HTTP API Calls:** every outside request WordPress made while building the page, with its address, time, and the function that made it. **This is the panel that names the cause.**

---

## 4. Capture A — the BASELINE (a normal page)

1. Make sure `slow-cause` is **not active**.
2. Use the **home page** for both the baseline and the server-slow capture.
3. **Query Monitor:** open the home page logged in → Query Monitor → **Overview**. Screenshot → `capture-A1-baseline-overview.png`. Then **HTTP API Calls** (it says "None") → `capture-A2-baseline-http.png`.
4. **DevTools:** Chrome → home page → **F12** → **Network** → tick **Disable cache** → pick the lab network limit (Section 7b) → reload. Click the first row (the page itself) → **Timing** → read **Waiting for server response**. Screenshot → `capture-A3-baseline-ttfb.png`.

---

## 5. Capture B — the SERVER-SLOW cause (add one problem, find it)

1. **Install the plugin:** in Local, right-click the site → **Reveal in Explorer** → `app\public\wp-content\plugins\` → make a folder `slow-cause` → put `slow-cause.php` in it. Leave it **inactive** for now.
2. **Start the slow endpoint as its own tiny server** (not inside the site):
   - In Local, right-click the site → **Open site shell**. Go to the folder that holds `slow-endpoint` and run:
     ```
     php -S 127.0.0.1:18930 -t slow-endpoint
     ```
   - Check it: open `http://127.0.0.1:18930/` in the browser. It shows `ok` after about 1 second.
   - Add this line to `wp-config.php`, above the "stop editing" comment:
     ```php
     define( 'SLOW_CAUSE_ENDPOINT', 'http://127.0.0.1:18930/' );
     ```
   - **Why a separate server:** Local gives this site only **2 PHP workers** (`pm.max_children = 2`). In a first trial the slow file was inside the site itself. Then the page and the slow file fought over those 2 workers, and the first two loads took 10 to 12 seconds instead of about 1. A separate server keeps the result clean: one call, one second.
   - If port 18930 is busy on your machine, pick any free port and use it in both places.
3. **Activate** the plugin: **Plugins → Slow Cause → Activate**.
4. **Measure the same home page again**, logged in:
   - **Query Monitor → Overview** → `capture-B1-slow-overview.png`.
   - **Query Monitor → HTTP API Calls:** one row — the call to `http://127.0.0.1:18930/`, its time, and the caller `slow_cause_make_remote_call()`, component **Plugin: slow-cause**. → `capture-B2-slow-http.png`. Query Monitor also marks it "Request to a non-HTTPS URL". That is expected here; the endpoint is local and plain `http` on purpose (Section 2).
   - **DevTools → Network → first row → Timing** → `capture-B3-slow-ttfb.png`.
5. **Reverse the one change:** **Plugins → Slow Cause → Deactivate**. Reload. The first byte returns to normal → `capture-B4-recovered-ttfb.png`.

> **If the HTTP API Calls panel is empty after activating:** check the plugin is active, that you loaded a **front-end** page (not wp-admin), and that `http://127.0.0.1:18930/` answers in the browser.

---

## 6. Capture C — the BROWSER-SLOW contrast (opposite layer, opposite tool)

1. **The image:** one 4800 × 3200 pixel JPEG, **7.42 MB** (7,420,313 bytes), made locally with `lab-tools\make-heavy-image.mjs` (a colour gradient with fine noise, so it compresses like a real photo). Any large phone photo does the same job.
2. **Upload it:** Media → Add New. WordPress 7.2 keeps the original and also makes a smaller "scaled" copy (2560 pixels wide, 0.88 MB) because the photo is larger than 2560 pixels.
3. **The page:** Pages → Add New → title `Heavy Image Test` → an Image block that points to the **original** file (`…/uploads/2026/12/heavy-test-photo.jpg`), the way a page builder or a pasted link often does → publish. Address: `http://performance-demo.local/heavy-image-test/`.
   - Keep `slow-cause` **deactivated**, so the server side is clean.
4. **DevTools:** Network → **Disable cache** → lab network limit → reload.
   - First row → **Timing** → the first byte is normal → `capture-C1-browser-ttfb.png`.
   - The file list: `heavy-test-photo.jpg`, 7,420 kB, takes most of the load time; the bottom bar shows the total **Load** time → `capture-C2-browser-waterfall.png`.
5. **Query Monitor on the same page:** Overview looks normal and HTTP API Calls says "None" → `capture-C3-browser-qm-clean.png` (and `capture-C3b-browser-qm-http.png`). The server tool sees nothing wrong. That is the point.

---

## 7. Capture D — the test bench

| Item | Value | Where it was read |
| --- | --- | --- |
| CPU | Intel Core i7-10750H (6 cores, 12 threads) | Windows system information |
| RAM | 32 GB (31.8 GB usable) | Windows system information |
| OS | Windows 11 Pro | Windows |
| Local | 9.2.9 | Local's log |
| PHP | 8.2.29, `memory_limit` 256 MB, OPcache on | Query Monitor → Environment |
| PHP workers | 2 (`pm.max_children = 2`) | Local's PHP settings for the site |
| Web server / database | nginx 1.26.1 / MySQL 8.0.35 | Query Monitor → Environment, Local |
| WordPress | 7.2, default theme | Query Monitor → Environment |

> Spoken version of the CPU: "a six-core Intel laptop processor." The exact model goes on the slide only.
>
> **This is not the Lesson 2 machine.** Lesson 2's slides list an i7-9750H with PHP 8.5. Lesson 3 was measured on an i7-10750H with PHP 8.2.29, the newest PHP that Local offers on this PC. Say the Lesson 3 bench out loud so the numbers are never mixed.

### 7b. How the numbers were taken

- **Network limit:** Chrome's network throttling with a custom profile, **10 Mbps down, 5 Mbps up, 40 ms added delay** (named "Lesson 3 lab: 10 Mbps" in DevTools). Without a limit, a local site downloads any file almost at once, and the browser-side cost cannot be seen. The limit is the same for every page.
- **Cache:** off ("Disable cache") for every load.
- **Repeats:** `lab-tools\measure-page.mjs` loads each page **10 times** in Chrome, logged in. Loads 1 and 2 warm up PHP and the database. They are kept in the files but left out. **Each number in Section 8 is the median (middle value) of loads 3 to 10.**
- **Where the numbers come from:** the first byte and the load time are read from Chrome's own timing for each load. Page generation time, query count and the outside call are read from Query Monitor's own data on the same page.
- **Screenshots:** Query Monitor captures are from the measured runs. DevTools captures (`lab-tools\devtools-capture.mjs`) are one extra load each, logged out like a normal visitor, with the same network limit and cache off, shown in Chrome's real DevTools panel. A single load differs a little from the median. The slides show the median and say so.
- **Whole run:** `lab-tools\run-lesson-03-lab.sh` runs A, B, B4 and C in order.

---

## 8. Capture Log — measured values

Measured 21 December 2026 on the bench in Section 7. Median of 8 loads (loads 3 to 10 of 10). The range shows the lowest and highest of those 8.

| ID | Measurement | Measured value | Slide |
| --- | --- | --- | --- |
| A1 | Baseline — page generation time (Query Monitor) | **114 ms** | 5 |
| A1 | Baseline — database queries | **24** | 5 |
| A2 | Baseline — HTTP API Calls | **None** | 5 |
| A3 | Baseline — first byte (median) | **186 ms** (range 143–235 ms) | 5 |
| A3 | Baseline — first byte in the DevTools screenshot (one load) | 166 ms waiting for server response | 5 (image) |
| A | Baseline — full page load (median) | 0.76 s | — |
| B1 | Server-slow — page generation time | **1,144 ms** | 7 |
| B2 | Server-slow — the outside call's time (median of 8) | **1,014 ms** (the screenshot shows 1.0112 s) | 7 |
| B2 | Server-slow — address shown | `http://127.0.0.1:18930/` | 7 |
| B2 | Server-slow — caller named | `slow_cause_make_remote_call()`, component Plugin: slow-cause | 7 |
| B3 | Server-slow — first byte (median) | **1,207 ms ≈ 1.2 s** (range 1,182–1,261 ms) | 7 |
| B3 | Server-slow — first byte in the DevTools screenshot (one load) | 1.16 s waiting for server response | 7 (image) |
| B | Server-slow — full page load (median) | 1.80 s | — |
| B4 | Recovered — first byte after deactivating (median) | **177 ms** (range 141–192 ms) | spoken, 7 |
| B4 | Recovered — page generation time | 120 ms | — |
| C1 | Browser-slow — first byte (median) | **185 ms** (range 169–282 ms) | 8 |
| C1 | Browser-slow — first byte in the DevTools screenshot (one load) | 130 ms waiting for server response | 8 (image) |
| C2 | Browser-slow — the image | **7.42 MB**, 4800 × 3200 px | 8 |
| C2 | Browser-slow — the image's own download time (screenshot) | 6.67 s | 8 (image) |
| C2 | Browser-slow — full page load (median) | **7.20 s** (screenshot, one load: 6.82 s) | 8 |
| C3 | Browser-slow — Query Monitor | 134 ms generation, 23 queries, HTTP API Calls: None | 8 |
| D | CPU · RAM · PHP | i7-10750H · 32 GB · PHP 8.2.29 | 6 |

> **What the numbers say:** with the plugin on, the first byte grew by about **1,020 ms** (186 → 1,207 ms), and the one outside call took about **1,014 ms**. Almost all of the slowdown is that one call. On the image page, the first byte stayed normal (185 ms) while the full load took 7.2 seconds.
>
> **Environment disclosure (said once on camera):** "These numbers are from my local machine: a six-core Intel laptop processor, thirty-two gigabytes of memory, P H P eight point two. They are not benchmarks. They show behaviour."

---

### 8b. Recorded takes — the numbers spoken and on the slides (22 Dec 2026)

The recording shows single loads with DevTools open. Compare each with the repeated runs above.

| Clip | What | Recorded take | Median of 8 (above) |
| --- | --- | --- | --- |
| rec-05a-baseline | Page generation time | 0.1794 s | 114 ms |
| rec-05a-baseline | Database queries | 25 | 24 |
| rec-05a-baseline | First byte (Waiting for server response) | 246.34 ms | 186 ms |
| rec-07a-slow-load | Page time (admin bar) / first byte, plugin on | 1.14 s / 1.20 s | — / 1,207 ms |
| rec-07b-named-call | Outside call time (HTTP API Calls) | 1.0137 s | 1,014 ms |
| rec-07c-reverse | Page time (admin bar) / first byte, plugin off again | 0.14 s / 202.51 ms | — / 177 ms |
| rec-08-devtools | Page time (admin bar), heavy-image page | 0.20 s | — |
| rec-08-devtools | First byte, heavy-image page | 265.20 ms | 185 ms |
| rec-08-devtools | The image (Size) | 7,420 kB | 7.42 MB |
| rec-08-devtools | Load / Finish at 10 Mbps | 6.81 s / 6.87 s | 7.2 s |

Why they differ: one load each, with DevTools attached and every frame captured; 25 vs 24 queries
because the recording is logged in as admin. Slide 8's Query Monitor screenshot (C3, 134 ms) is
from the measuring run; the recording shows that page's time only in the admin bar.
