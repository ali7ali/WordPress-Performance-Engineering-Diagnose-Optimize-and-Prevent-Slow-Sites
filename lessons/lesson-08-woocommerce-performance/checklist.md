# Checklist: a faster WooCommerce store

Make a backup first. Change one thing at a time, and test the store after each step.

1. **Power.** Find the PHP workers, CPU and RAM of your plan, or ask your hosting company. Saved pages are fast, but cart and checkout are slow at busy times? Then look at these three. Slow even with one visitor? Then look for a slow plugin or query first.
2. **Cache rules.** Cart, checkout and account pages are never saved. Visitors with the cookie `wp_woocommerce_session_` get fresh pages. Check it: open the source of a blog post with an empty cart, then with a product in the cart. With Hummingbird, the note at the end must be gone the second time.
3. **Store files.** Remove WooCommerce's general styles and scripts from blog posts without products: with the small plugin of this lesson, or with a plugin such as Asset CleanUp (not tested in the lesson). Keep the files of the header cart and the scripts that record where a sale comes from.
4. **Checkout.** In Chrome: F12, Network, load the checkout with a product in the cart, and type `-domain:your-site.com` in the filter. Who uses each line? Does it help somebody to pay? Leave the payment plugin's scripts alone.
5. **Quiet hours.** Move full backups, big stock imports and large reports to a time when your customers don't buy. WooCommerce > Status > Scheduled Actions shows the store's own small jobs. Leave those alone.
6. **Bots.** Limit bad bots in your hosting panel or a service like Cloudflare. Don't block Google or your payment company. Then check that new orders still come in as paid.
7. **Older stores.** WooCommerce > Settings > Advanced > Features: where are the orders stored? In the old place: make a backup, check that your plugins support the new one, turn on compatibility mode, wait until all orders are copied, then switch. WooCommerce > Status: does every table say InnoDB? Order Attribution: turn it off only if nobody uses it.

**At the end:** buy something from your own store as a normal visitor, once on a phone and once on a computer.

Sources: the list at the end of `lesson-08-master-script.md`.
