# Redis for WordPress: When It Helps, and When It Doesn't

🎬 **Watch the lesson:** https://youtu.be/MBigvoQP9N4  
▶️ **Full playlist:** https://youtube.com/playlist?list=PLb08u3hzX6fmSB91z4Cxe8JXttkUqdqbM

---

- `cart-loadtest.js`: a k6 test with up to 50 visitors, each with their own cart. It checks only the status and the first product of the cart. It can miss wrong quantities and extra items. **Use it only on your own test site.**
- `clear-changed-pages.php`: finds published pages with a text and clears their saved copies in the object cache. It can miss custom fields, so write down the changed IDs before you replace a text.
- `redis-names.sh`: shows how a site names its settings in Redis. Two sites must not use the same name.

The numbers of the lesson, and how they were measured: `lab-guide.md`. Your numbers will differ.
