# WordPress Database: The Query Count Is Not the Cost

🎬 **Watch the lesson:** https://youtu.be/_BSncAGW8Yc  
▶️ **Full playlist:** https://youtube.com/playlist?list=PLb08u3hzX6fmSB91z4Cxe8JXttkUqdqbM

---

Three database mistakes, and how to find and fix them.

**Use a local test site only.**

- `plugin-versions/1-original.php`: the demo plugin Reading List with the mistakes. Copy it to `wp-content/plugins/reading-list/reading-list.php`.
- `2-one-line-fix.php` and `2b-tip-removed.php`: two ways to fix the repeated query.
- `3-taxonomy-filter.php`: the filter uses a taxonomy, not a custom field.
- `sql-and-scripts/`: the EXPLAIN queries, the list of the largest autoloaded options, and the script that adds the large option. The two `-real` files run EXPLAIN ANALYZE, which really runs the query.

The IDs and table names in the SQL files are from my test site. Copy the query from Query Monitor on your own site.

The numbers of the lesson, and how they were measured: `lab-guide.md`. Your numbers will differ.

## Set up a small example

Activate the original plugin on a disposable site. Create pages with the `[newest_articles]` and `[expert_articles]` shortcodes. Give your test posts a `reading_time` custom field. To compare filters, put the same posts in the `expert` term of `article_level` and set their `level` custom field to `expert`. The plugin registers the taxonomy. You can assign it in the site's shell using `wp post term add POST_ID article_level expert --by=slug` after creating the term. Substitute a test post ID. Back up the site first.

The full dataset and bulk importer are private. With a small set of posts, compare the results and query plans. Your timings and row counts will differ.
