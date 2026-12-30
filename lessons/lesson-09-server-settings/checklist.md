# WordPress server settings: checklist

Change one thing at a time. Make a backup first, and check your site after each step.

- [ ] **Look first.** Tools > Site Health > Info > Server. Write down the PHP version, the memory limit, and what it says about "Opcode cache".
- [ ] **PHP version.** Is it still supported? See https://www.php.net/supported-versions.php . Take the newest version that WordPress and all your main plugins support.
- [ ] **Update PHP in this order.** Backup. Update WordPress, plugins and theme. Try the new PHP on a staging site. Change the real site. Check pages, forms and the cart. If something is broken, go back to the old version and look for the plugin.
- [ ] **OPcache.** On, and not full: change nothing. Off or full: ask your hosting company.
- [ ] **The hosting company's page cache.** Turn it on if your plan has one. Use only one page cache. In a store, check the cart again.
- [ ] **Object cache.** Look at Site Health. A small site with few posts may not need one.
- [ ] **Scheduled jobs.** Ask if the server already starts WordPress cron. If not:
  1. Add a cron job on the server, every 5 minutes: `*/5 * * * * wget --delete-after https://YOUR_SITE_URL/wp-cron.php`
  2. Only then, add this line to `wp-config.php`: `define( 'DISABLE_WP_CRON', true );`
  3. Check that a scheduled post comes out on time.
- [ ] **Memory limit and maximum execution time.** Raise them only when you see an error about memory or time, or when a plugin asks for more. They don't make a page faster.
