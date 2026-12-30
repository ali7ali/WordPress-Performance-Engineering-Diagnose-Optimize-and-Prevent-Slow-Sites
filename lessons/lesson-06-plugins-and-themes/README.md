# Too Many WordPress Plugins? I Measured Ten Against One

🎬 **Watch the lesson:** https://youtu.be/EI3imgk-yoY  
▶️ **Full playlist:** https://youtube.com/playlist?list=PLb08u3hzX6fmSB91z4Cxe8JXttkUqdqbM

---

Find the plugin or theme that costs the most.

**Use a local test site only. The demo plugin and the child theme have a mistake on purpose.**

- **Store Finder:** copy `store-finder/` to `wp-content/plugins/`, and `store-finder-versions/1-original.php` into it as `store-finder.php`. Make a page with `[store_finder]`. `2-with-timer.php` has the timer, `3-fixed.php` is the fix. The 30,000 pick-up points are made up.
- **Ipsum Child:** copy `ipsum-child/` to `wp-content/themes/`, and `ipsum-child-versions/1-original.php` into it as `functions.php`. `2-fixed.php` is the fix. It is a child theme of my test theme Ipsum: for another parent theme, change `Template` in `style.css`.
- Query Monitor shows the queries, the memory and the timer.

The numbers of the lesson, and how they were measured: `lab-guide.md`. Your numbers will differ.
