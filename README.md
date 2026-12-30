# WordPress Performance Engineering — Diagnose, Optimize, and Prevent Slow Sites

A free, measurement-first video course on making WordPress fast and _keeping_ it fast. Every lesson is built on the same principle: **don't guess, measure.** We find the slow layer with real tools, prove what's happening with numbers, then fix it — and the techniques transfer to any WordPress, WooCommerce, or LMS site.

This repository holds the companion materials for the course: lab guides, runnable load tests, checklists, and case studies. Each lesson lists the files you can use and the conditions of the original measurements.

▶️ **Watch the full playlist:** https://youtube.com/playlist?list=PLb08u3hzX6fmSB91z4Cxe8JXttkUqdqbM

---

## Who this is for

- WordPress developers and freelancers who want to stop guessing about performance
- WooCommerce and LMS site owners who need their sites to hold up under real traffic
- Anyone who has ever been told "just buy better hosting" and wanted to know _which_ number actually matters

You don't need to be a sysadmin. The tools are free, the labs run on a local site, and each lesson explains the _why_ before the _how_.

---

## Lessons

The course is complete: 15 lessons.

| # | Lesson | Video | Materials |
| --- | --- | --- | --- |
| 1 | How WordPress Actually Loads a Page | 🎬 [Watch](https://youtu.be/oojMMggCFGI) | — |
| 2 | Choosing WordPress Hosting: Why Storage Isn't the Number That Breaks | 🎬 [Watch](https://youtu.be/BQmJqJUNbYc) | [Materials](lessons/lesson-02-choosing-wordpress-hosting/) |
| 3 | Why Is My WordPress Site Slow? Find the Layer First | 🎬 [Watch](https://youtu.be/0gfMh1zYYh0) | [Materials](lessons/lesson-03-real-causes-of-slow-sites/) |
| 4 | WordPress Caching, Measured: What Each Layer Fixes | 🎬 [Watch](https://youtu.be/dAc_d_T0ty0) | [Materials](lessons/lesson-04-caching-done-properly/) |
| 5 | WordPress Database: The Query Count Is Not the Cost | 🎬 [Watch](https://youtu.be/_BSncAGW8Yc) | [Materials](lessons/lesson-05-database-performance/) |
| 6 | Too Many WordPress Plugins? I Measured Ten Against One | 🎬 [Watch](https://youtu.be/EI3imgk-yoY) | [Materials](lessons/lesson-06-plugins-and-themes/) |
| 7 | Core Web Vitals in WordPress: Fast on Desktop, Slow on Phone | 🎬 [Watch](https://youtu.be/LkprEuYzyOM) | [Materials](lessons/lesson-07-core-web-vitals/) |
| 8 | WooCommerce Performance: Keep Your Server Free for Buyers | 🎬 [Watch](https://youtu.be/fu02QbFNUZo) | [Materials](lessons/lesson-08-woocommerce-performance/) |
| 9 | WordPress Server Settings: What to Change, What to Leave Alone | 🎬 [Watch](https://youtu.be/vjIBrlvFawQ) | [Materials](lessons/lesson-09-server-settings/) |
| 10 | Your Cache Is On. Why Are Visitors Still Waiting? | 🎬 [Watch](https://youtu.be/15kGUSwnd50) | [Materials](lessons/lesson-10-cache-misses/) |
| 11 | Fast on Staging, Slow on the Real Site: Make a Copy You Can Trust | 🎬 [Watch](https://youtu.be/V6OUJ9kXxKg) | [Materials](lessons/lesson-11-staging-copy/) |
| 12 | Redis for WordPress: When It Helps, and When It Doesn't | 🎬 [Watch](https://youtu.be/MBigvoQP9N4) | [Materials](lessons/lesson-12-redis-object-cache/) |
| 13 | Third-Party Scripts in WordPress: Find, Fix and Test Them | 🎬 [Watch](https://youtu.be/4RXGhXi_8jw) | [Materials](lessons/lesson-13-third-party-scripts/) |
| 14 | WordPress Profiling: Find the PHP Code That Slows a Page | 🎬 [Watch](https://youtu.be/W_grJMDOoMg) | [Materials](lessons/lesson-14-profiling-php/) |
| 15 | Slow WooCommerce Cart After an Update: Find the Real Cause | 🎬 [Watch](https://youtu.be/1HkXWhXHpVU) | [Materials](lessons/lesson-15-slow-cart-audit/) |

---

## How to use this repo

Each published lesson lives under `lessons/` and is self-contained. Open the lesson's own `README.md` first — it links the video and explains what every file is for. Most lessons include a hands-on lab you run on a **local** WordPress site (the course uses the free [LocalWP](https://localwp.com)).

> ⚠️ **Run load tests against your own local site only** — never against a site you don't own or a live production server.

---

## What's inside Lesson 2

[Lesson 2](lessons/lesson-02-choosing-wordpress-hosting/) is the first lesson with a full materials pack:

- A **runnable k6 load test** that reproduces the exact experiment from the video — watch a cached page stay flat while the cart page climbs from ~0.1s to 10+ seconds under load.
- A **hosting comparison checklist** (PDF) for evaluating any plan by what actually matters: PHP workers, CPU, RAM, and database — not storage and "visits per month."
- Two worked **case studies** (PDF): sizing a WooCommerce + LMS site, and an enterprise-grade hosting review checklist.

---

## License

The materials in this repository are released under [CC BY 4.0](LICENSE) — you're free to use, adapt, and share them, including commercially, as long as you give credit. Please link back to the course.

## Author

Created by **Ali Ali** as part of the _WordPress Performance Engineering_ course.
Questions, corrections, and reproductions are welcome — open an issue or reply in the video comments.
