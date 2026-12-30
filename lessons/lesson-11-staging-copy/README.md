# Fast on Staging, Slow on the Real Site: Make a Copy You Can Trust

🎬 **Watch the lesson:** https://youtu.be/V6OUJ9kXxKg  
▶️ **Full playlist:** https://youtube.com/playlist?list=PLb08u3hzX6fmSB91z4Cxe8JXttkUqdqbM

---

- `safe-copy/`: put `safe-copy.php` in `wp-content/mu-plugins` on the copy. It works only if the environment type is not `production`. It is a second layer: restrict access and outgoing traffic first. It does not stop every email service, system cron or command-line worker.
- `fast-email-order-search/`: a small plugin. When you search in All for a full email address, it uses the Customer Email search of WooCommerce. All other searches stay the same.
- `scripts/hide-customers.php`: gives the customers of a copy made-up names. **It changes every order. Use it only on a copy, after a backup.** It knows only WordPress and WooCommerce, so also check notes, files, logs and other plugins.
- `scripts/rows-read.php`: counts the read requests of the order search.
- `scripts/five-visits.sh`: visits a page five times.

The numbers of the lesson, and how they were measured: `lab-guide.md`. Your numbers will differ.
